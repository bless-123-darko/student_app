<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Business;
use App\Models\Order;
use App\Models\Wallet;
use App\Helpers\Helper;

class SellerController extends Controller
{
    private Business $businessModel;
    private Order    $orderModel;
    private Wallet   $walletModel;

    public function __construct()
    {
        $this->businessModel = new Business();
        $this->orderModel    = new Order();
        $this->walletModel   = new Wallet();
    }

    public function dashboard(): void
    {
        $this->requireRole('seller');
        $user     = $this->auth();
        $business = $this->businessModel->getByUser($user['id']);
        $wallet   = $this->walletModel->ensureExists($user['id']);
        $orders   = $this->orderModel->getForSeller($user['id'], 5);

        $this->view('seller.dashboard', [
            'title'    => 'Seller Dashboard',
            'user'     => $user,
            'business' => $business,
            'wallet'   => $wallet,
            'orders'   => $orders,
        ]);
    }

    public function createBusiness(): void
    {
        $this->requireRole('seller');
        $user = $this->auth();

        if ($user['verification_status'] !== 'approved') {
            $this->setFlash('error', 'Your account must be verified before creating a business.');
            $this->redirect(Helper::baseUrl('seller/dashboard'));
        }

        if ($this->businessModel->getByUser($user['id'])) {
            $this->setFlash('info', 'You already have a business registered.');
            $this->redirect(Helper::baseUrl('seller/dashboard'));
        }

        $business = isset($_SESSION['business_old']) ? $_SESSION['business_old'] : [];
        unset($_SESSION['business_old']);

        $this->view('seller.business_form', [
            'title'    => 'Create Business',
            'business' => $business,
            'csrf'     => Helper::generateCsrfToken(),
        ]);
    }

    public function storeBusiness(): void
    {
        $this->requireRole('seller');
        $user = $this->auth();

        $data = [
            'business_name' => Helper::sanitize($this->post('business_name', '')),
            'description'   => Helper::sanitize($this->post('description', '')),
            'category'      => Helper::sanitize($this->post('category', '')),
            'user_id'       => $user['id'],
            'approved'      => 0,
        ];

        $errors = $this->validate($data, [
            'business_name' => 'required|min:2|max:200',
            'category'      => 'required',
        ]);
        if ($errors) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect(Helper::baseUrl('seller/business/create'));
        }

        if (!empty($_FILES['logo']['name'])) {
            $logo = Helper::uploadFile($_FILES['logo'], 'image');
            if ($logo) $data['logo'] = $logo;
        }
        if (!empty($_FILES['banner']['name'])) {
            $banner = Helper::uploadFile($_FILES['banner'], 'image');
            if ($banner) $data['banner'] = $banner;
        }

        $this->businessModel->create($data);
        $this->setFlash('success', 'Business submitted for admin approval!');
        $this->redirect(Helper::baseUrl('seller/dashboard'));
    }

    public function editBusiness(): void
    {
        $this->requireRole('seller');
        $user     = $this->auth();
        $business = $this->businessModel->getByUser($user['id']);

        if (!$business) $this->redirect(Helper::baseUrl('seller/business/create'));

        $this->view('seller.business_form', [
            'title'    => 'Edit Business',
            'business' => $business,
            'csrf'     => Helper::generateCsrfToken(),
        ]);
    }

    public function updateBusiness(): void
    {
        $this->requireRole('seller');
        $user     = $this->auth();
        $business = $this->businessModel->getByUser($user['id']);

        if (!$business) {
            $this->setFlash('error', 'Business not found.');
            $this->redirect(Helper::baseUrl('seller/dashboard'));
        }

        $data = [
            'business_name' => Helper::sanitize($this->post('business_name', '')),
            'description'   => Helper::sanitize($this->post('description', '')),
            'category'      => Helper::sanitize($this->post('category', '')),
        ];

        if (!empty($_FILES['logo']['name'])) {
            $logo = Helper::uploadFile($_FILES['logo'], 'image');
            if ($logo) $data['logo'] = $logo;
        }
        if (!empty($_FILES['banner']['name'])) {
            $banner = Helper::uploadFile($_FILES['banner'], 'image');
            if ($banner) $data['banner'] = $banner;
        }

        $this->businessModel->update($business['id'], $data);
        $this->setFlash('success', 'Business updated successfully!');
        $this->redirect(Helper::baseUrl('seller/dashboard'));
    }

    public function wallet(): void
    {
        $this->requireRole('seller');
        $user         = $this->auth();
        $wallet       = $this->walletModel->ensureExists($user['id']);
        $transactions = $this->walletModel->getTransactions($user['id']);

        $this->view('seller.wallet', [
            'title'        => 'My Wallet',
            'wallet'       => $wallet,
            'transactions' => $transactions,
        ]);
    }
}
