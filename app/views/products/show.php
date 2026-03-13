<?php use App\Helpers\Helper; ?>
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= Helper::baseUrl() ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= Helper::baseUrl('products') ?>">Products</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars(Helper::truncate($product['title'], 40)) ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product images -->
        <div class="col-lg-6">
            <div class="sticky-top" style="top:80px;">
                <div id="mainImage" class="rounded-4 overflow-hidden mb-3 shadow-sm bg-light"
                     style="aspect-ratio:1;">
                    <?php $imgs = $product['images'] ?? []; ?>
                    <?php if ($imgs): ?>
                    <img src="<?= Helper::baseUrl('uploads/products/' . $imgs[0]) ?>"
                         id="mainImg" class="w-100 h-100 object-fit-contain p-3" alt="<?= htmlspecialchars($product['title']) ?>">
                    <?php else: ?>
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if (count($imgs) > 1): ?>
                <div class="d-flex gap-2">
                    <?php foreach ($imgs as $img): ?>
                    <div class="rounded-3 overflow-hidden border-2 cursor-pointer thumb-img"
                         style="width:72px;height:72px;cursor:pointer;"
                         onclick="document.getElementById('mainImg').src='<?= Helper::baseUrl('uploads/products/' . $img) ?>'">
                        <img src="<?= Helper::baseUrl('uploads/products/' . $img) ?>"
                             class="w-100 h-100 object-fit-cover" alt="">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product info -->
        <div class="col-lg-6">
            <div class="mb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary"><?= htmlspecialchars($product['category'] ?? 'General') ?></span>
                <?php if ($product['stock'] > 0): ?>
                <span class="badge bg-success bg-opacity-10 text-success ms-2">
                    <i class="bi bi-check-circle me-1"></i>In Stock (<?= $product['stock'] ?>)
                </span>
                <?php else: ?>
                <span class="badge bg-danger bg-opacity-10 text-danger ms-2">Out of Stock</span>
                <?php endif; ?>
            </div>

            <h1 class="fw-bold h3 mb-2"><?= htmlspecialchars($product['title']) ?></h1>

            <!-- Rating -->
            <div class="d-flex align-items-center gap-2 mb-3">
                <?php for ($s = 1; $s <= 5; $s++): ?>
                <i class="bi bi-star<?= $s <= round($product['avg_rating']) ? '-fill' : '' ?> text-warning"></i>
                <?php endfor; ?>
                <span class="fw-semibold"><?= number_format($product['avg_rating'], 1) ?></span>
                <span class="text-muted small">(<?= $product['review_count'] ?> reviews)</span>
            </div>

            <div class="display-6 fw-black text-primary mb-4"><?= Helper::formatCurrency((float) $product['price']) ?></div>

            <p class="text-muted mb-4"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

            <!-- Seller info -->
            <div class="card border-0 bg-light rounded-4 p-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                         style="width:44px;height:44px;background:#1e3a5f;color:#f59e0b;">
                        <?= strtoupper(substr($product['seller_name'], 0, 1)) ?>
                    </div>
                    <div class="flex-1">
                        <div class="fw-semibold"><?= htmlspecialchars($product['business_name']) ?></div>
                        <div class="text-muted small">by <?= htmlspecialchars($product['seller_name']) ?></div>
                    </div>
                    <?php $authUser = $_SESSION['user'] ?? null; ?>
                    <?php if ($authUser && $authUser['id'] !== $product['seller_id']): ?>
                    <a href="<?= Helper::baseUrl('chat/' . $product['seller_id']) ?>"
                       class="btn btn-outline-primary btn-sm rounded-pill">
                        <i class="bi bi-chat-dots me-1"></i>Message
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Add to cart -->
            <?php if ($product['stock'] > 0): ?>
            <div class="d-flex gap-3 align-items-center mb-4">
                <div class="input-group" style="max-width:140px;">
                    <button class="btn btn-outline-secondary" type="button" id="decreaseQty">
                        <i class="bi bi-dash"></i>
                    </button>
                    <input type="number" class="form-control text-center fw-bold" id="qty" value="1" min="1" max="<?= $product['stock'] ?>">
                    <button class="btn btn-outline-secondary" type="button" id="increaseQty">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
                <button class="btn btn-primary flex-1 fw-bold py-2 rounded-3 add-to-cart"
                        data-id="<?= $product['id'] ?>"
                        data-name="<?= htmlspecialchars($product['title']) ?>"
                        id="addToCartBtn">
                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                </button>
            </div>
            <?php else: ?>
            <button class="btn btn-secondary w-100 fw-bold py-2 rounded-3 mb-4" disabled>
                <i class="bi bi-x-circle me-2"></i>Out of Stock
            </button>
            <?php endif; ?>

            <!-- Guarantees -->
            <div class="d-flex gap-3 flex-wrap">
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <i class="bi bi-shield-check text-success"></i> Escrow Protected
                </div>
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <i class="bi bi-arrow-repeat text-primary"></i> Dispute Support
                </div>
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <i class="bi bi-patch-check text-warning"></i> Verified Seller
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews -->
    <div class="row mt-5">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4">Customer Reviews</h4>

            <?php if (empty($reviews)): ?>
            <div class="text-center py-5 bg-light rounded-4">
                <i class="bi bi-star fs-2 text-muted opacity-50 d-block mb-2"></i>
                <p class="text-muted">No reviews yet. Be the first!</p>
            </div>
            <?php else: ?>
            <div class="d-flex flex-column gap-4">
                <?php foreach ($reviews as $review): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                             style="width:40px;height:40px;background:#1e3a5f;flex-shrink:0;">
                            <?= strtoupper(substr($review['buyer_name'], 0, 1)) ?>
                        </div>
                        <div class="flex-1">
                            <div class="fw-semibold"><?= htmlspecialchars($review['buyer_name']) ?></div>
                            <div class="d-flex gap-1">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="bi bi-star<?= $s <= $review['rating'] ? '-fill' : '' ?> text-warning small"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <span class="text-muted small"><?= Helper::timeAgo($review['created_at']) ?></span>
                    </div>
                    <?php if ($review['comment']): ?>
                    <p class="mb-0 text-muted"><?= htmlspecialchars($review['comment']) ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Related Products -->
    <?php if ($related): ?>
    <div class="mt-5">
        <h4 class="fw-bold mb-4">Related Products</h4>
        <div class="row g-4">
            <?php foreach ($related as $product): ?>
            <?php include BASE_PATH . '/app/views/products/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('decreaseQty')?.addEventListener('click', function() {
    const input = document.getElementById('qty');
    if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
});
document.getElementById('increaseQty')?.addEventListener('click', function() {
    const input = document.getElementById('qty');
    const max   = parseInt(input.max);
    if (parseInt(input.value) < max) input.value = parseInt(input.value) + 1;
});

document.getElementById('addToCartBtn')?.addEventListener('click', function() {
    const qty = parseInt(document.getElementById('qty').value);
    addToCart(<?= $product['id'] ?>, '<?= addslashes($product['title']) ?>', qty);
});
</script>
