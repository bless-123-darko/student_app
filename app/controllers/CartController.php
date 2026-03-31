<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Helpers\Helper;

class CartController extends Controller
{
    private Product $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    }

    public function index(): void
    {
        $this->requireAuth();
        $cartItems = $this->getCartWithDetails();

        $this->view('buyer.cart', [
            'title'     => 'Shopping Cart',
            'cartItems' => $cartItems,
            'total'     => $this->cartTotal($cartItems),
            'csrf'      => Helper::generateCsrfToken(),
        ]);
    }

    public function add(): void
    {
        $this->requireAuth();
        $productId = (int) $this->post('product_id', 0);
        $qty       = max(1, (int) $this->post('quantity', 1));

        $product = $this->productModel->getWithBusiness($productId);
        if (!$product || !$product['is_active']) {
            $this->json(['success' => false, 'message' => 'Product unavailable.']);
            return;
        }
        if ($product['stock'] < $qty) {
            $this->json(['success' => false, 'message' => 'Insufficient stock.']);
            return;
        }

        // Single-seller cart: only one seller per cart (matches checkout rule)
        if (!empty($_SESSION['cart'])) {
            $existingProductId = (int) array_key_first($_SESSION['cart']);
            $existing = $this->productModel->getWithBusiness($existingProductId);
            if ($existing && (int) $existing['seller_id'] !== (int) $product['seller_id']) {
                $this->json(['success' => false, 'message' => 'You can only have items from one seller. Clear your cart or complete checkout first.']);
                return;
            }
        }

        $qty = min($qty, (int) $product['stock']);
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] = min(
                $_SESSION['cart'][$productId]['quantity'] + $qty,
                (int) $product['stock']
            );
        } else {
            $_SESSION['cart'][$productId] = ['product_id' => $productId, 'quantity' => $qty];
        }

        $count = array_sum(array_column($_SESSION['cart'], 'quantity'));
        $this->json(['success' => true, 'message' => 'Added to cart!', 'cart_count' => $count]);
    }

    public function update(): void
    {
        $this->requireAuth();
        $productId = (int) $this->post('product_id', 0);
        $qty       = (int) $this->post('quantity', 1);

        if ($qty <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            if (!isset($_SESSION['cart'][$productId])) {
                $this->json(['success' => false, 'message' => 'Item not in cart.']);
                return;
            }
            $product = $this->productModel->find($productId);
            if (!$product || !$product['is_active'] || $product['stock'] < $qty) {
                $this->json(['success' => false, 'message' => 'Insufficient stock.']);
                return;
            }
            $_SESSION['cart'][$productId]['quantity'] = min($qty, (int) $product['stock']);
        }

        $cartItems = $this->getCartWithDetails();
        $this->json([
            'success'    => true,
            'cart_count' => array_sum(array_column($_SESSION['cart'], 'quantity')),
            'total'      => Helper::formatCurrency($this->cartTotal($cartItems)),
        ]);
    }

    public function remove(): void
    {
        $this->requireAuth();
        $productId = (int) $this->post('product_id', 0);
        unset($_SESSION['cart'][$productId]);

        $cartItems = $this->getCartWithDetails();
        $this->json([
            'success'    => true,
            'cart_count' => array_sum(array_column($_SESSION['cart'], 'quantity')),
            'total'      => Helper::formatCurrency($this->cartTotal($cartItems)),
        ]);
    }

    public function clear(): void
    {
        $this->requireAuth();
        $_SESSION['cart'] = [];
        $this->json(['success' => true]);
    }

    private function getCartWithDetails(): array
    {
        $items = [];
        foreach ($_SESSION['cart'] as $productId => $cartItem) {
            $product = $this->productModel->getWithBusiness($productId);
            if ($product) {
                $items[] = [
                    ...$product,
                    'quantity'  => $cartItem['quantity'],
                    'subtotal'  => $product['price'] * $cartItem['quantity'],
                ];
            }
        }
        return $items;
    }

    private function cartTotal(array $items): float
    {
        return array_sum(array_column($items, 'subtotal'));
    }
}
