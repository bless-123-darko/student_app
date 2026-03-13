<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Business;
use App\Models\Product;
use App\Models\User;
use App\Helpers\Helper;

class HomeController extends Controller
{
    public function index(): void
    {
        $businessModel = new Business();
        $productModel  = new Product();
        $userModel     = new User();

        $featured        = $businessModel->getApproved(6, 0);
        $products        = $productModel->getListing(8);
        $categories      = $productModel->getCategories();
        $communityStats  = $userModel->getStats() ?: [
            'total' => 0,
            'sellers' => 0,
            'buyers' => 0,
            'pending_sellers' => 0,
        ];

        $this->view('home', [
            'title'               => 'UniMarket – Buy & Sell on Campus',
            'featured'            => $featured,
            'products'            => $products,
            'categories'          => $categories,
            'communityStats'      => $communityStats,
            'approvedBusinesses'  => $businessModel->countApproved(),
            'isHomepage'          => true,
        ]);
    }

    public function dashboard(): void
    {
        $this->requireAuth();
        $user = $this->auth();
        $url  = match ($user['role']) {
            'admin'  => Helper::baseUrl('admin/dashboard'),
            'seller' => Helper::baseUrl('seller/dashboard'),
            default  => Helper::baseUrl('buyer/dashboard'),
        };
        $this->redirect($url);
    }

    public function buyerDashboard(): void
    {
        $this->requireRole('buyer', 'seller', 'admin');
        $user          = $this->auth();
        $orderModel    = new \App\Models\Order();
        $notifModel    = new \App\Models\Notification();

        $orders        = $orderModel->getForBuyer($user['id'], 5);
        $notifications = $notifModel->getForUser($user['id']);

        $this->view('buyer.dashboard', [
            'title'         => 'My Dashboard',
            'user'          => $user,
            'orders'        => $orders,
            'notifications' => $notifications,
        ]);
    }
}
