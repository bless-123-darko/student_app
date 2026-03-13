<?php use App\Helpers\Helper; ?>
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">My Products</h2>
            <p class="text-muted mb-0"><?= count($products) ?> products listed</p>
        </div>
        <a href="<?= Helper::baseUrl('seller/products/create') ?>" class="btn btn-primary fw-bold rounded-3">
            <i class="bi bi-plus-circle me-2"></i>Add Product
        </a>
    </div>

    <?php if (empty($products)): ?>
    <div class="text-center py-5 bg-light rounded-4">
        <i class="bi bi-box-seam display-4 text-muted opacity-25 d-block mb-3"></i>
        <h5 class="text-muted">No products yet</h5>
        <a href="<?= Helper::baseUrl('seller/products/create') ?>" class="btn btn-primary rounded-3 mt-3">
            <i class="bi bi-plus me-1"></i>Add Your First Product
        </a>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-semibold">PRODUCT</th>
                        <th class="py-3 text-muted small fw-semibold">PRICE</th>
                        <th class="py-3 text-muted small fw-semibold">STOCK</th>
                        <th class="py-3 text-muted small fw-semibold">RATING</th>
                        <th class="py-3 text-muted small fw-semibold">STATUS</th>
                        <th class="py-3 text-muted small fw-semibold">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 overflow-hidden flex-shrink-0" style="width:48px;height:48px;background:#f1f5f9;">
                                    <?php $imgs = is_array($product['images']) ? $product['images'] : json_decode($product['images'] ?? '[]', true); ?>
                                    <?php if ($imgs): ?>
                                    <img src="<?= Helper::baseUrl('uploads/products/' . $imgs[0]) ?>"
                                         class="w-100 h-100 object-fit-cover" alt="">
                                    <?php else: ?>
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                        <i class="bi bi-image small"></i>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="fw-semibold"><?= htmlspecialchars(Helper::truncate($product['title'], 40)) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars(ucfirst($product['category'] ?? '')) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 fw-bold"><?= Helper::formatCurrency((float)$product['price']) ?></td>
                        <td class="py-3">
                            <span class="badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger' ?> bg-opacity-10 text-<?= $product['stock'] > 0 ? 'success' : 'danger' ?> rounded-pill px-2">
                                <?= $product['stock'] ?>
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="d-flex align-items-center gap-1">
                                <i class="bi bi-star-fill text-warning small"></i>
                                <span class="small"><?= number_format($product['avg_rating'] ?? 0, 1) ?></span>
                                <span class="text-muted small">(<?= $product['review_count'] ?? 0 ?>)</span>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="badge rounded-pill bg-<?= $product['is_active'] ? 'success' : 'secondary' ?>">
                                <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="d-flex gap-2">
                                <a href="<?= Helper::baseUrl('products/' . $product['id']) ?>"
                                   class="btn btn-sm btn-outline-secondary rounded-3" target="_blank">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= Helper::baseUrl('seller/products/' . $product['id'] . '/edit') ?>"
                                   class="btn btn-sm btn-outline-primary rounded-3">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="<?= Helper::baseUrl('seller/products/' . $product['id'] . '/delete') ?>"
                                      onsubmit="return confirm('Delete this product?')">
                                    <input type="hidden" name="_token" value="<?= \App\Helpers\Helper::generateCsrfToken() ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
