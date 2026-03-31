<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Dispute;
use App\Services\EscrowService;
use App\Services\PaystackService;
use App\Helpers\Helper;

class OrderController extends Controller
{
    private Order          $orderModel;
    private Product        $productModel;
    private Payment        $paymentModel;
    private Review         $reviewModel;
    private Dispute        $disputeModel;
    private EscrowService  $escrow;
    private PaystackService $paystack;

    public function __construct()
    {
        $this->orderModel   = new Order();
        $this->productModel = new Product();
        $this->paymentModel = new Payment();
        $this->reviewModel  = new Review();
        $this->disputeModel = new Dispute();
        $this->escrow       = new EscrowService();
        $this->paystack     = new PaystackService();
    }

    public function checkout(): void
    {
        $this->requireAuth();
        if (session_status() === PHP_SESSION_NONE) session_start();

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $this->setFlash('error', 'Your cart is empty.');
            $this->redirect(Helper::baseUrl('cart'));
        }

        $cartItems = [];
        $total     = 0;
        $sellerId  = null;

        foreach ($cart as $productId => $item) {
            $product = $this->productModel->getWithBusiness($productId);
            if (!$product || $product['stock'] < $item['quantity']) {
                $name = $product ? $product['title'] : 'A product';
                $this->setFlash('error', "'" . htmlspecialchars($name) . "' is no longer available in the requested quantity.");
                $this->redirect(Helper::baseUrl('cart'));
            }
            if ($sellerId && $sellerId !== $product['seller_id']) {
                $this->setFlash('error', 'You can only checkout products from one seller at a time.');
                $this->redirect(Helper::baseUrl('cart'));
            }
            $sellerId    = $product['seller_id'];
            $subtotal    = $product['price'] * $item['quantity'];
            $total      += $subtotal;
            $cartItems[] = [...$product, 'quantity' => $item['quantity'], 'subtotal' => $subtotal];
        }

        $this->view('buyer.checkout', [
            'title'     => 'Checkout',
            'cartItems' => $cartItems,
            'total'     => $total,
            'sellerId'  => $sellerId,
            'csrf'      => Helper::generateCsrfToken(),
        ]);
    }

    public function placeOrder(): void
    {
        $this->requireAuth();
        if (session_status() === PHP_SESSION_NONE) session_start();

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $this->json(['error' => 'Cart is empty.'], 400);
            return;
        }

        $user            = $this->auth();
        $deliveryOption  = $this->post('delivery_option', 'seller');
        $deliveryAddress = Helper::sanitize((string) $this->post('delivery_address', ''));
        $deliveryLat     = (float) $this->post('delivery_lat', 0);
        $deliveryLng     = (float) $this->post('delivery_lng', 0);
        $notes           = Helper::sanitize((string) $this->post('notes', ''));

        if (!in_array($deliveryOption, ['seller', 'app'], true)) {
            $deliveryOption = 'seller';
        }

        $items    = [];
        $total    = 0;
        $sellerId = null;

        $this->orderModel->beginTransaction();
        try {
            foreach ($cart as $productId => $item) {
                $product = $this->productModel->getWithBusiness($productId);
                if (!$product || $product['stock'] < $item['quantity']) {
                    $name = $product ? $product['title'] : 'Product';
                    throw new \Exception("'" . $name . "' is out of stock or unavailable.");
                }
                if ($sellerId !== null && (int) $product['seller_id'] !== (int) $sellerId) {
                    throw new \Exception('Cart must contain items from one seller only.');
                }
                $sellerId    = $product['seller_id'];
                $subtotal    = $product['price'] * $item['quantity'];
                $total      += $subtotal;
                $items[]     = [
                    'product_id' => $productId,
                    'quantity'   => $item['quantity'],
                    'price'      => $product['price'],
                ];
                $this->productModel->decrementStock($productId, $item['quantity']);
            }

            $deliveryFee = ($deliveryOption === 'app') ? 5 : 0; // GH₵5 platform delivery fee
            $orderId = $this->orderModel->create([
                'buyer_id'        => $user['id'],
                'seller_id'       => $sellerId,
                'total_amount'    => $total + $deliveryFee,
                'status'          => 'pending',
                'delivery_option' => $deliveryOption,
                'delivery_address'=> $deliveryAddress,
                'delivery_lat'    => $deliveryLat ?: null,
                'delivery_lng'    => $deliveryLng ?: null,
                'notes'           => $notes ?: null,
                'delivery_fee'    => $deliveryFee,
                'escrow_status'   => 'none',
            ]);
            $this->orderModel->addItems($orderId, $items);

            // Create Paystack transaction (amount in pesewas: 1 GHS = 100 pesewas)
            $ref           = Helper::generateOrderRef();
            $amountPesewas = (int) (($total + $deliveryFee) * 100);

            $paystackRes = $this->paystack->initializeTransaction(
                $user['email'],
                $amountPesewas,
                $ref,
                ['order_id' => $orderId, 'buyer_id' => $user['id']]
            );

            if (!($paystackRes['status'] ?? false)) {
                throw new \Exception('Payment initialization failed: ' . ($paystackRes['message'] ?? 'Unknown error'));
            }

            $this->paymentModel->create([
                'order_id'              => $orderId,
                'transaction_reference' => $ref,
                'payment_provider'      => 'paystack',
                'amount'                => $total + $deliveryFee,
            ]);

            $this->orderModel->commit();
            $_SESSION['cart'] = [];

            $this->json([
                'success'        => true,
                'order_id'       => $orderId,
                'payment_url'    => $paystackRes['data']['authorization_url'],
            ]);
        } catch (\Exception $e) {
            $this->orderModel->rollBack();
            $this->json(['error' => $e->getMessage()], 400);
        }
    }

    public function paystackCallback(): void
    {
        $ref = $this->get('reference', '');
        if (!$ref) {
            $this->setFlash('error', 'Invalid payment reference.');
            $this->redirect(Helper::baseUrl('buyer/orders'));
        }

        $verification = $this->paystack->verifyTransaction($ref);

        if (($verification['status'] ?? false) && $verification['data']['status'] === 'success') {
            $payment = $this->paymentModel->findByRef($ref);
            if ($payment && $payment['status'] === 'pending') {
                $this->paymentModel->markSuccess($payment['id'], $verification['data']);
                $this->escrow->hold($payment['order_id']);
                $this->setFlash('success', 'Payment successful! Your order is confirmed.');
                $this->redirect(Helper::baseUrl('orders/' . $payment['order_id']));
            }
        } else {
            $this->setFlash('error', 'Payment verification failed.');
            $this->redirect(Helper::baseUrl('buyer/orders'));
        }
    }

    public function paystackWebhook(): void
    {
        $payload   = file_get_contents('php://input');
        $signature = $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ?? '';

        if (!$this->paystack->verifyWebhook($payload, $signature)) {
            http_response_code(400);
            exit;
        }

        $event = json_decode($payload, true);
        if (($event['event'] ?? '') === 'charge.success') {
            $ref     = $event['data']['reference'];
            $payment = $this->paymentModel->findByRef($ref);
            if ($payment && $payment['status'] === 'pending') {
                $this->paymentModel->markSuccess($payment['id'], $event['data']);
                $this->escrow->hold($payment['order_id']);
            }
        }

        http_response_code(200);
        echo 'OK';
    }

    public function show(array $params): void
    {
        $this->requireAuth();
        $user  = $this->auth();
        $order = $this->orderModel->getDetailed((int) $params['id']);

        if (!$order) {
            http_response_code(404); $this->view('errors.404'); return;
        }

        if (!in_array($user['id'], [$order['buyer_id'], $order['seller_id']]) && $user['role'] !== 'admin') {
            http_response_code(403); $this->view('errors.403'); return;
        }

        $items   = $this->orderModel->getItems($order['id']);
        $dispute = $this->disputeModel->findBy('order_id', $order['id']);

        $canReview = false;
        if ($order['status'] === 'delivered' && $user['id'] === $order['buyer_id']) {
            foreach ($items as $item) {
                if (!$this->reviewModel->hasReviewed($user['id'], $order['id'], $item['product_id'])) {
                    $canReview = true;
                    break;
                }
            }
        }

        $this->view('orders.show', [
            'title'     => "Order #" . $order['id'],
            'order'     => $order,
            'items'     => $items,
            'dispute'   => $dispute,
            'canReview' => $canReview,
            'csrf'      => Helper::generateCsrfToken(),
        ]);
    }

    public function confirmDelivery(array $params): void
    {
        $this->requireAuth();
        $user  = $this->auth();
        $order = $this->orderModel->find((int) $params['id']);

        if (!$order || $order['buyer_id'] !== $user['id'] || $order['status'] !== 'paid') {
            $this->json(['error' => 'Cannot confirm this order.'], 400);
            return;
        }

        $success = $this->escrow->release($order['id'], $user['id']);
        $this->json(['success' => $success, 'message' => $success ? 'Delivery confirmed. Funds released to seller.' : 'Failed.']);
        return;
    }

    public function raiseDispute(array $params): void
    {
        $this->requireAuth();
        $user  = $this->auth();
        $order = $this->orderModel->find((int) $params['id']);

        if (!$order || $order['buyer_id'] !== $user['id'] || !in_array($order['status'], ['paid', 'in_progress'], true)) {
            $this->json(['error' => 'Cannot raise dispute on this order.'], 400);
            return;
        }

        if ($this->disputeModel->findBy('order_id', $order['id'])) {
            $this->json(['error' => 'Dispute already exists for this order.'], 400);
            return;
        }

        $reason = Helper::sanitize($this->post('reason', ''));
        if (strlen($reason) < 10) {
            $this->json(['error' => 'Please provide a reason (at least 10 characters).'], 422);
            return;
        }

        $evidenceFiles = [];
        if (!empty($_FILES['evidence']['name'][0])) {
            $evidenceFiles = Helper::uploadMultiple($_FILES['evidence'], 'doc');
        }

        $this->disputeModel->create([
            'order_id'       => $order['id'],
            'raised_by'      => $user['id'],
            'reason'         => $reason,
            'evidence_files' => json_encode($evidenceFiles),
        ]);

        $this->escrow->freeze($order['id']);
        $this->json(['success' => true, 'message' => 'Dispute raised. Admin will review shortly.']);
    }

    public function buyerOrders(): void
    {
        $this->requireRole('buyer', 'seller', 'admin');
        $user   = $this->auth();
        $page   = max(1, (int) $this->get('page', 1));
        $orders = $this->orderModel->getForBuyer($user['id'], 10, ($page - 1) * 10);
        $total  = $this->orderModel->count('buyer_id = ?', [$user['id']]);

        $this->view('buyer.orders', [
            'title'  => 'My Orders',
            'orders' => $orders,
            'pager'  => Helper::paginate($total, 10, $page),
        ]);
    }

    public function sellerOrders(): void
    {
        $this->requireRole('seller');
        $user   = $this->auth();
        $page   = max(1, (int) $this->get('page', 1));
        $orders = $this->orderModel->getForSeller($user['id'], 10, ($page - 1) * 10);
        $total  = $this->orderModel->count('seller_id = ?', [$user['id']]);

        $this->view('seller.orders', [
            'title'  => 'My Orders',
            'orders' => $orders,
            'pager'  => Helper::paginate($total, 10, $page),
        ]);
    }

    public function updateStatus(array $params): void
    {
        $this->requireRole('seller');
        $user   = $this->auth();
        $order  = $this->orderModel->find((int) $params['id']);
        $status = $this->post('status', '');

        if (!$order || $order['seller_id'] !== $user['id']) {
            $this->json(['error' => 'Unauthorized.'], 403);
            return;
        }

        $allowed = ['in_progress', 'delivered'];
        if (!in_array($status, $allowed, true)) {
            $this->json(['error' => 'Invalid status.'], 422);
            return;
        }

        // Enforce status flow: paid -> in_progress -> delivered
        $current = $order['status'];
        if ($status === 'in_progress' && $current !== 'paid') {
            $this->json(['error' => 'Order must be paid before marking in progress.'], 422);
            return;
        }
        if ($status === 'delivered' && $current !== 'in_progress') {
            $this->json(['error' => 'Order must be in progress before marking delivered.'], 422);
            return;
        }

        $this->orderModel->updateStatus($order['id'], $status);
        $this->json(['success' => true]);
        return;
    }

    public function leaveReview(array $params): void
    {
        $this->requireAuth();
        $user      = $this->auth();
        $order     = $this->orderModel->find((int) $params['id']);
        $productId = (int) $this->post('product_id', 0);
        $rating    = (int) $this->post('rating', 0);
        $comment   = Helper::sanitize($this->post('comment', ''));

        if (!$order || $order['buyer_id'] !== $user['id'] || $order['status'] !== 'delivered') {
            $this->json(['error' => 'Cannot review this order.'], 400);
            return;
        }

        if ($rating < 1 || $rating > 5) {
            $this->json(['error' => 'Rating must be between 1 and 5.'], 422);
            return;
        }

        $orderItemIds = array_column($this->orderModel->getItems($order['id']), 'product_id');
        if (!in_array($productId, $orderItemIds, true)) {
            $this->json(['error' => 'Product is not part of this order.'], 400);
            return;
        }

        if ($this->reviewModel->hasReviewed($user['id'], $order['id'], $productId)) {
            $this->json(['error' => 'Already reviewed.'], 400);
            return;
        }

        $this->reviewModel->create([
            'product_id' => $productId,
            'buyer_id'   => $user['id'],
            'order_id'   => $order['id'],
            'rating'     => $rating,
            'comment'    => $comment,
        ]);

        $this->json(['success' => true, 'message' => 'Review submitted!']);
        return;
    }
}
