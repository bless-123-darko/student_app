<?php use App\Helpers\Helper; ?>
<div class="col-lg-3 col-md-4 col-sm-6">
    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-card">
        <a href="<?= Helper::baseUrl('products/' . $product['id']) ?>" class="text-decoration-none">
            <div class="position-relative overflow-hidden" style="height:200px;background:#f1f5f9;">
                <?php $imgs = is_array($product['images']) ? $product['images'] : json_decode($product['images'] ?? '[]', true); ?>
                <?php if ($imgs): ?>
                <img src="<?= Helper::baseUrl('uploads/products/' . $imgs[0]) ?>"
                     class="w-100 h-100 object-fit-cover product-img-zoom" alt="<?= htmlspecialchars($product['title']) ?>">
                <?php else: ?>
                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                    <i class="bi bi-image fs-1"></i>
                </div>
                <?php endif; ?>
                <?php if (($product['stock'] ?? 0) === 0): ?>
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                     style="background:rgba(0,0,0,0.5);">
                    <span class="badge bg-dark px-3 py-2">Out of Stock</span>
                </div>
                <?php endif; ?>
                <?php if ($product['is_featured'] ?? false): ?>
                <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark small">
                    <i class="bi bi-lightning-fill"></i> Featured
                </span>
                <?php endif; ?>
            </div>
        </a>
        <div class="card-body p-3">
            <div class="small text-muted mb-1"><?= htmlspecialchars($product['business_name'] ?? '') ?></div>
            <a href="<?= Helper::baseUrl('products/' . $product['id']) ?>" class="text-decoration-none text-dark">
                <h6 class="fw-semibold mb-2 lh-sm"><?= htmlspecialchars(Helper::truncate($product['title'], 50)) ?></h6>
            </a>
            <!-- Stars -->
            <div class="d-flex align-items-center gap-1 mb-2">
                <?php $avg = round($product['avg_rating'] ?? 0); for ($s = 1; $s <= 5; $s++): ?>
                <i class="bi bi-star<?= $s <= $avg ? '-fill' : '' ?> text-warning small"></i>
                <?php endfor; ?>
                <span class="text-muted small">(<?= $product['review_count'] ?? 0 ?>)</span>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="fw-bold text-primary fs-6"><?= Helper::formatCurrency((float) $product['price']) ?></span>
                <?php if (($product['stock'] ?? 0) > 0): ?>
                <button class="btn btn-primary btn-sm rounded-pill px-3 add-to-cart"
                        data-id="<?= $product['id'] ?>"
                        data-name="<?= htmlspecialchars($product['title']) ?>">
                    <i class="bi bi-cart-plus me-1"></i>Add
                </button>
                <?php else: ?>
                <span class="text-muted small">Unavailable</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
