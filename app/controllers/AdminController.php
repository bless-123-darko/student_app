<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Business;
use App\Models\Order;
use App\Models\Dispute;
use App\Models\Notification;
use App\Models\Chat;
use App\Services\EscrowService;
use App\Helpers\Helper;
use App\Helpers\Database;

class AdminController extends Controller
{
    private User          $userModel;
    private Business      $businessModel;
    private Order         $orderModel;
    private Dispute       $disputeModel;
    private Notification  $notifModel;
    private Chat          $chatModel;
    private EscrowService $escrow;

    public function __construct()
    {
        $this->userModel     = new User();
        $this->businessModel = new Business();
        $this->orderModel    = new Order();
        $this->disputeModel  = new Dispute();
        $this->notifModel    = new Notification();
        $this->chatModel     = new Chat();
        $this->escrow        = new EscrowService();
    }

    // ── Dashboard ────────────────────────────────────────────────────

    public function dashboard(): void
    {
        $this->requireRole('admin');

        $userStats       = $this->userModel->getStats();
        $orderStats      = $this->orderModel->getRevenueStats();
        $disputes        = $this->disputeModel->getAll('open', 5);
        $recentOrders    = $this->orderModel->getAllAdmin(5);
        $pendingSellers  = $this->userModel->getPendingSellers();
        $pendingBusinesses = $this->fetchPendingBusinesses();

        $this->view('admin.dashboard', [
            'title'             => 'Admin Dashboard',
            'userStats'         => $userStats,
            'orderStats'        => $orderStats,
            'disputes'          => $disputes,
            'recentOrders'      => $recentOrders,
            'pendingSellers'    => array_slice($pendingSellers, 0, 5),
            'pendingBusinesses' => array_slice($pendingBusinesses, 0, 5),
            'pendingSellerCount'   => count($pendingSellers),
            'pendingBusinessCount' => count($pendingBusinesses),
        ], 'admin');
    }

    // ── Approvals (unified view) ──────────────────────────────────────

    public function approvals(): void
    {
        $this->requireRole('admin');

        $pendingSellers    = $this->userModel->getPendingSellers();
        $pendingBusinesses = $this->fetchPendingBusinesses();

        $this->view('admin.approvals', [
            'title'             => 'Pending Approvals',
            'pendingSellers'    => $pendingSellers,
            'pendingBusinesses' => $pendingBusinesses,
            'pendingSellerCount'   => count($pendingSellers),
            'pendingBusinessCount' => count($pendingBusinesses),
        ], 'admin');
    }

    // ── User management ──────────────────────────────────────────────

    public function users(): void
    {
        $this->requireRole('admin');
        $page  = max(1, (int) $this->get('page', 1));
        $role  = $this->get('role', '');
        $users = $this->userModel->getAllUsers(20, ($page - 1) * 20);
        $total = $this->userModel->count($role ? "role = '{$role}'" : '');

        $this->view('admin.users', [
            'title' => 'Manage Users',
            'users' => $users,
            'pager' => Helper::paginate($total, 20, $page),
            'role'  => $role,
        ], 'admin');
    }

    public function pendingSellers(): void
    {
        $this->requireRole('admin');
        $sellers = $this->userModel->getPendingSellers();
        $this->view('admin.pending_sellers', [
            'title'   => 'Pending Seller Verifications',
            'sellers' => $sellers,
            'pendingSellerCount'   => count($sellers),
            'pendingBusinessCount' => count($this->fetchPendingBusinesses()),
        ], 'admin');
    }

    /** Message sellers: broadcast and individual links. */
    public function messages(): void
    {
        $this->requireRole('admin');
        $sellers = $this->userModel->getAllSellers();
        $this->view('admin.messages', [
            'title'   => 'Message Sellers',
            'sellers' => $sellers,
            'csrf'    => Helper::generateCsrfToken(),
        ], 'admin');
    }

    /** POST: send one chat message to every seller (admin broadcast). */
    public function broadcastToSellers(): void
    {
        $this->requireRole('admin');
        $user    = $this->auth();
        $message = trim(Helper::sanitize($this->post('message', '')));

        if ($message === '') {
            $this->json(['error' => 'Message is required.'], 422);
            return;
        }
        if (strlen($message) > 2000) {
            $this->json(['error' => 'Message is too long.'], 422);
            return;
        }

        $sellers = $this->userModel->getAllSellers();
        $count   = 0;
        foreach ($sellers as $seller) {
            if ((int) $seller['id'] === (int) $user['id']) {
                continue;
            }
            $this->chatModel->create([
                'sender_id'   => $user['id'],
                'receiver_id' => $seller['id'],
                'message'     => $message,
                'order_id'    => null,
            ]);
            $count++;
        }

        $this->json(['success' => true, 'message' => "Message sent to {$count} seller(s).", 'count' => $count]);
        return;
    }

    public function verifySeller(array $params): void
    {
        $this->requireRole('admin');
        $userId = (int) $params['id'];
        $action = $this->post('action', '');

        if (!in_array($action, ['approve', 'reject'])) {
            $this->json(['error' => 'Invalid action.'], 422);
        }

        $user = $this->userModel->find($userId);
        if (!$user || $user['role'] !== 'seller') {
            $this->json(['error' => 'Seller account not found.'], 404);
        }

        if ($action === 'approve' && empty($user['student_id_document'])) {
            $this->json(['error' => 'Cannot approve a seller without a student ID document.'], 422);
        }

        $status = $action === 'approve' ? 'approved' : 'rejected';
        $this->userModel->update($userId, ['verification_status' => $status]);

        $message = $action === 'approve'
            ? 'Your seller account has been approved! You can now set up your business.'
            : 'Your seller verification was rejected. Please contact support.';

        $this->notifModel->send(
            $userId,
            "seller_{$action}d",
            $action === 'approve' ? 'Account Approved!' : 'Verification Rejected',
            $message
        );

        $this->json(['success' => true, 'status' => $status]);
    }

    public function toggleUser(array $params): void
    {
        $this->requireRole('admin');
        $user = $this->userModel->find((int) $params['id']);
        if (!$user) $this->json(['error' => 'User not found.'], 404);

        $newStatus = $user['is_active'] ? 0 : 1;
        $this->userModel->update($user['id'], ['is_active' => $newStatus]);
        $this->json(['success' => true, 'is_active' => $newStatus]);
    }

    // ── Business management ──────────────────────────────────────────

    public function businesses(): void
    {
        $this->requireRole('admin');
        $status = $this->get('status', 'pending');

        $businesses = $this->fetchBusinessesWithOwners($status);

        $this->view('admin.businesses', [
            'title'      => 'Business Approvals',
            'businesses' => $businesses,
            'activeStatus' => $status,
            'pendingSellerCount'   => count($this->userModel->getPendingSellers()),
            'pendingBusinessCount' => count($this->fetchPendingBusinesses()),
        ], 'admin');
    }

    public function approveBusiness(array $params): void
    {
        $this->requireRole('admin');
        $businessId = (int) $params['id'];
        $action     = $this->post('action', 'approve');

        if (!in_array($action, ['approve', 'reject', 'revoke'])) {
            $this->json(['error' => 'Invalid action.'], 422);
        }

        $approved = $action === 'approve' ? 1 : 0;
        $this->businessModel->update($businessId, ['approved' => $approved]);

        $business = $this->businessModel->find($businessId);
        if ($business) {
            $notifTitle   = match($action) {
                'approve' => 'Business Approved!',
                'reject'  => 'Business Rejected',
                'revoke'  => 'Business Approval Revoked',
                default   => 'Business Update',
            };
            $notifMessage = match($action) {
                'approve' => "Your business '{$business['business_name']}' has been approved. You can now list products!",
                'reject'  => "Your business '{$business['business_name']}' was not approved. Contact support.",
                'revoke'  => "Your business '{$business['business_name']}' approval has been revoked.",
                default   => '',
            };

            $this->notifModel->send($business['user_id'], "business_{$action}d", $notifTitle, $notifMessage);
        }

        $this->json([
            'success' => true,
            'message' => match($action) {
                'approve' => 'Business approved successfully!',
                'reject'  => 'Business rejected.',
                'revoke'  => 'Business approval revoked.',
                default   => 'Done.',
            },
        ]);
    }

    // ── Order management ─────────────────────────────────────────────

    public function orders(): void
    {
        $this->requireRole('admin');
        $page   = max(1, (int) $this->get('page', 1));
        $status = $this->get('status', '');
        $orders = $this->orderModel->getAllAdmin(20, ($page - 1) * 20, $status);
        $total  = $this->orderModel->count($status ? "status = '{$status}'" : '');

        $this->view('admin.orders', [
            'title'  => 'All Orders',
            'orders' => $orders,
            'status' => $status,
            'pager'  => Helper::paginate($total, 20, $page),
            'pendingSellerCount'   => 0,
            'pendingBusinessCount' => 0,
        ], 'admin');
    }

    // ── Dispute management ───────────────────────────────────────────

    public function disputes(): void
    {
        $this->requireRole('admin');
        $status   = $this->get('status', 'open');
        $disputes = $this->disputeModel->getAll($status, 20);

        $this->view('admin.disputes', [
            'title'    => 'Dispute Management',
            'disputes' => $disputes,
            'status'   => $status,
            'pendingSellerCount'   => 0,
            'pendingBusinessCount' => 0,
        ], 'admin');
    }

    public function disputeDetail(array $params): void
    {
        $this->requireRole('admin');
        $dispute = $this->disputeModel->getDetailed((int) $params['id']);
        if (!$dispute) { http_response_code(404); $this->view('errors.404'); return; }

        $this->view('admin.dispute_detail', [
            'title'   => "Dispute #{$dispute['id']}",
            'dispute' => $dispute,
            'pendingSellerCount'   => 0,
            'pendingBusinessCount' => 0,
        ], 'admin');
    }

    public function resolveDispute(array $params): void
    {
        $this->requireRole('admin');
        $admin   = $this->auth();
        $dispute = $this->disputeModel->getDetailed((int) $params['id']);

        if (!$dispute || !in_array($dispute['status'], ['open', 'under_review'])) {
            $this->json(['error' => 'Cannot resolve this dispute.'], 400);
        }

        $resolution = $this->post('resolution', '');
        $note       = Helper::sanitize($this->post('note', ''));

        if (!in_array($resolution, ['release_to_seller', 'refund_buyer'])) {
            $this->json(['error' => 'Invalid resolution.'], 422);
        }

        if ($resolution === 'release_to_seller') {
            $success       = $this->escrow->releaseToSeller($dispute['order_id'], $admin['id']);
            $disputeStatus = 'resolved_seller';
        } else {
            $success       = $this->escrow->refundBuyer($dispute['order_id'], $admin['id']);
            $disputeStatus = 'resolved_buyer';
        }

        if ($success) {
            $this->disputeModel->resolve($dispute['id'], $disputeStatus, $note, $admin['id']);
            $this->json(['success' => true, 'message' => 'Dispute resolved.']);
        } else {
            $this->json(['error' => 'Resolution failed. Please try again.'], 500);
        }
    }

    // ── Analytics ────────────────────────────────────────────────────

    public function analytics(): void
    {
        $this->requireRole('admin');
        $stats = $this->orderModel->getRevenueStats();
        $users = $this->userModel->getStats();

        $this->view('admin.analytics', [
            'title' => 'Analytics',
            'stats' => $stats,
            'users' => $users,
            'pendingSellerCount'   => 0,
            'pendingBusinessCount' => 0,
        ], 'admin');
    }

    // ── Private helpers ──────────────────────────────────────────────

    private function fetchPendingBusinesses(): array
    {
        return $this->fetchBusinessesWithOwners('pending');
    }

    private function fetchBusinessesWithOwners(string $status = 'pending'): array
    {
        $db = Database::getInstance();
        $where = match($status) {
            'pending'  => 'b.approved = 0',
            'approved' => 'b.approved = 1',
            default    => '1=1',
        };

        $sql = "SELECT b.*, u.name AS owner_name, u.email AS owner_email
                FROM businesses b
                JOIN users u ON b.user_id = u.id
                WHERE {$where}
                ORDER BY b.created_at DESC";

        return $db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }
}
