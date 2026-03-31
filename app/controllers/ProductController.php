<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Business;
use App\Models\Review;
use App\Helpers\Helper;

class ProductController extends Controller
{
    private Product  $productModel;
    private Business $businessModel;
    private Review   $reviewModel;

    public function __construct()
    {
        $this->productModel  = new Product();
        $this->businessModel = new Business();
        $this->reviewModel   = new Review();
    }

    public function index(): void
    {
        $page     = max(1, (int) $this->get('page', 1));
        $config   = require BASE_PATH . '/config/app.php';
        $perPage  = $config['pagination']['per_page'];

        $filters = [
            'category'   => $this->get('category', ''),
            'search'     => $this->get('q', ''),
            'min_price'  => $this->get('min_price', ''),
            'max_price'  => $this->get('max_price', ''),
        ];

        $total    = $this->productModel->countListing($filters);
        $pager    = Helper::paginate($total, $perPage, $page);
        $products = $this->productModel->getListing($perPage, $pager['offset'], $filters);
        $cats     = $this->productModel->getCategories();

        $this->view('products.index', [
            'title'      => 'Browse Products',
            'products'   => $products,
            'categories' => $cats,
            'filters'    => $filters,
            'pager'      => $pager,
        ]);
    }

    public function show(array $params): void
    {
        $product = $this->productModel->getWithBusiness((int) $params['id']);
        if (!$product) {
            http_response_code(404);
            $this->view('errors.404');
            return;
        }

        $this->productModel->incrementViews($product['id']);
        $reviews = $this->reviewModel->getForProduct($product['id']);

        // Related products
        $related = $this->productModel->getListing(4, 0, ['category' => $product['category']]);
        $related = array_filter($related, fn($p) => $p['id'] !== $product['id']);

        $this->view('products.show', [
            'title'   => $product['title'],
            'product' => $product,
            'reviews' => $reviews,
            'related' => array_values($related),
            'csrf'    => Helper::generateCsrfToken(),
        ]);
    }

    // ── Seller product management ──────────────────────────────────────

    public function create(): void
    {
        $this->requireRole('seller');
        $user     = $this->auth();
        $business = $this->businessModel->getByUser($user['id']);

        if (!$business || !$business['approved']) {
            $this->setFlash('error', 'Your business must be approved before adding products.');
            $this->redirect(Helper::baseUrl('seller/dashboard'));
        }

        $product = isset($_SESSION['product_old']) ? $_SESSION['product_old'] : null;
        unset($_SESSION['product_old']);
        if ($product !== null) {
            $product['images'] = [];
        }

        $this->view('seller.product_form', [
            'title'    => 'Add Product',
            'product'  => $product,
            'business' => $business,
            'csrf'     => Helper::generateCsrfToken(),
        ]);
    }

    public function store(): void
    {
        $this->requireRole('seller');
        $user     = $this->auth();
        $business = $this->businessModel->getByUser($user['id']);

        if (!$business || !$business['approved']) {
            $this->json(['error' => 'Not authorized.'], 403);
        }

        $data   = [
            'title'       => Helper::sanitize($this->post('title', '')),
            'description' => Helper::sanitize($this->post('description', '')),
            'price'       => (float) $this->post('price', 0),
            'stock'       => (int)   $this->post('stock', 0),
            'category'    => Helper::sanitize($this->post('category', '')),
            'business_id' => $business['id'],
            'images'      => [],
        ];

        $errors = $this->validate($data, [
            'title' => 'required|max:255',
            'price' => 'required|numeric',
        ]);
        if ($data['price'] < 0) {
            $errors[] = 'Price cannot be negative.';
        }
        if ($data['stock'] < 0) {
            $errors[] = 'Stock cannot be negative.';
        }
        if ($errors) {
            $_SESSION['product_old'] = $data;
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect(Helper::baseUrl('seller/products/create'));
        }

        if (!empty($_FILES['images']['name'][0])) {
            $uploaded = Helper::uploadMultiple($_FILES['images'], 'image');
            $data['images'] = $uploaded;
        }

        $this->productModel->create($data);
        $this->setFlash('success', 'Product added successfully!');
        $this->redirect(Helper::baseUrl('seller/products'));
    }

    public function edit(array $params): void
    {
        $this->requireRole('seller');
        $user    = $this->auth();
        $product = $this->productModel->find((int) $params['id']);

        if (!$product) {
            $this->redirect(Helper::baseUrl('seller/products'));
        }

        $business = $this->businessModel->find($product['business_id']);
        if (!$business || $business['user_id'] !== $user['id']) {
            $this->redirect(Helper::baseUrl('seller/products'));
        }

        $product['images'] = json_decode($product['images'] ?? '[]', true);

        $this->view('seller.product_form', [
            'title'    => 'Edit Product',
            'product'  => $product,
            'business' => $business,
            'csrf'     => Helper::generateCsrfToken(),
        ]);
    }

    public function update(array $params): void
    {
        $this->requireRole('seller');
        $user    = $this->auth();
        $product = $this->productModel->find((int) $params['id']);

        if (!$product) $this->json(['error' => 'Not found.'], 404);

        $business = $this->businessModel->find($product['business_id']);
        if (!$business || $business['user_id'] !== $user['id']) {
            $this->json(['error' => 'Unauthorized.'], 403);
        }

        $data = [
            'title'       => Helper::sanitize($this->post('title', '')),
            'description' => Helper::sanitize($this->post('description', '')),
            'price'       => (float) $this->post('price', 0),
            'stock'       => (int)   $this->post('stock', 0),
            'category'    => Helper::sanitize($this->post('category', '')),
            'is_active'   => (int) $this->post('is_active', 1),
        ];

        $updateErrors = [];
        if ($data['price'] < 0) {
            $updateErrors[] = 'Price cannot be negative.';
        }
        if ($data['stock'] < 0) {
            $updateErrors[] = 'Stock cannot be negative.';
        }
        if ($updateErrors) {
            $this->setFlash('error', implode('<br>', $updateErrors));
            $this->redirect(Helper::baseUrl('seller/products/' . $product['id'] . '/edit'));
        }

        $existingImages = json_decode($product['images'] ?? '[]', true);

        if (!empty($_FILES['images']['name'][0])) {
            $newImages      = Helper::uploadMultiple($_FILES['images'], 'image');
            $existingImages = array_merge($existingImages, $newImages);
        }
        $data['images'] = $existingImages;

        $this->productModel->update($product['id'], $data);
        $this->setFlash('success', 'Product updated successfully!');
        $this->redirect(Helper::baseUrl('seller/products'));
    }

    public function destroy(array $params): void
    {
        $this->requireRole('seller');
        $user    = $this->auth();
        $product = $this->productModel->find((int) $params['id']);

        if (!$product) $this->json(['error' => 'Not found.'], 404);

        $business = $this->businessModel->find($product['business_id']);
        if (!$business || $business['user_id'] !== $user['id']) {
            $this->json(['error' => 'Unauthorized.'], 403);
        }

        $this->productModel->delete($product['id']);
        $this->setFlash('success', 'Product deleted.');
        $this->redirect(Helper::baseUrl('seller/products'));
    }

    public function sellerList(): void
    {
        $this->requireRole('seller');
        $user     = $this->auth();
        $business = $this->businessModel->getByUser($user['id']);

        $products = $business
            ? $this->productModel->getListing(50, 0, ['business_id' => $business['id']])
            : [];

        $this->view('seller.products', [
            'title'    => 'My Products',
            'products' => $products,
            'business' => $business,
        ]);
    }
}
