<?php use App\Helpers\Helper; ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Shopping Cart</h2>

    <?php if (empty($cartItems)): ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x display-4 text-muted d-block mb-4"></i>
        <h4 class="text-muted">Your cart is empty</h4>
        <p class="text-muted">Browse products and add items to get started.</p>
        <a href="<?= Helper::baseUrl('products') ?>" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-grid me-2"></i>Browse Products
        </a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <?php foreach ($cartItems as $item): ?>
                    <div class="d-flex gap-4 align-items-center py-3 border-bottom cart-item" data-id="<?= $item['id'] ?>">
                        <div class="rounded-3 overflow-hidden flex-shrink-0" style="width:80px;height:80px;background:#f1f5f9;">
                            <?php $imgs = $item['images'] ?? []; ?>
                            <?php if ($imgs): ?>
                            <img src="<?= Helper::baseUrl('uploads/products/' . $imgs[0]) ?>"
                                 class="w-100 h-100 object-fit-cover" alt="">
                            <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                <i class="bi bi-image fs-3"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <h6 class="fw-semibold mb-1">
                                <a href="<?= Helper::baseUrl('products/' . $item['id']) ?>"
                                   class="text-decoration-none text-dark"><?= htmlspecialchars($item['title']) ?></a>
                            </h6>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($item['business_name']) ?></p>
                            <span class="fw-bold text-primary"><?= Helper::formatCurrency((float) $item['price']) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="input-group input-group-sm" style="width:120px;">
                                <button class="btn btn-outline-secondary" type="button"
                                        onclick="updateCart(<?= $item['id'] ?>, <?= $item['quantity'] - 1 ?>)">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" class="form-control text-center" value="<?= $item['quantity'] ?>"
                                       min="1" max="<?= $item['stock'] ?>"
                                       onchange="updateCart(<?= $item['id'] ?>, this.value)">
                                <button class="btn btn-outline-secondary" type="button"
                                        onclick="updateCart(<?= $item['id'] ?>, <?= $item['quantity'] + 1 ?>)">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <span class="fw-bold" style="min-width:80px;text-align:right;">
                                <?= Helper::formatCurrency((float) $item['subtotal']) ?>
                            </span>
                            <button class="btn btn-sm btn-outline-danger rounded-circle"
                                    onclick="removeFromCart(<?= $item['id'] ?>)">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div class="d-flex justify-content-between align-items-center pt-3">
                        <a href="<?= Helper::baseUrl('products') ?>" class="btn btn-outline-secondary rounded-pill small">
                            <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                        </a>
                        <button onclick="clearCart()" class="btn btn-outline-danger btn-sm rounded-pill">
                            <i class="bi bi-trash me-1"></i>Clear Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top:80px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold" id="cartTotal"><?= Helper::formatCurrency($total) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Delivery fee</span>
                        <span class="text-muted small">Calculated at checkout</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-6">Total</span>
                        <span class="fw-bold fs-5 text-primary" id="cartTotalDisplay"><?= Helper::formatCurrency($total) ?></span>
                    </div>

                    <!-- Escrow badge -->
                    <div class="bg-success bg-opacity-10 rounded-3 p-3 mb-4 d-flex gap-2 align-items-start">
                        <i class="bi bi-shield-check text-success fs-5 mt-1"></i>
                        <div>
                            <div class="fw-semibold small text-success">Escrow Protected</div>
                            <div class="small text-muted">Your payment is held safely until you confirm delivery.</div>
                        </div>
                    </div>

                    <a href="<?= Helper::baseUrl('checkout') ?>"
                       class="btn btn-primary w-100 fw-bold py-3 rounded-3">
                        <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<input type="hidden" id="csrfToken" value="<?= $csrf ?>">
<script>
function updateCart(productId, qty) {
    axios.post('<?= Helper::baseUrl('cart/update') ?>', {
        product_id: productId,
        quantity:   qty,
        _token:     document.getElementById('csrfToken').value
    }).then(res => {
        if (res.data.success) {
            const badge = document.getElementById('cart-badge');
            if (badge) badge.textContent = res.data.cart_count;
            document.getElementById('cartTotal').textContent = res.data.total;
            document.getElementById('cartTotalDisplay').textContent = res.data.total;
            if (qty <= 0) location.reload();
        } else {
            showToast(res.data.message || 'Update failed.', 'error');
            location.reload();
        }
    }).catch(function(err) {
        showToast(err.response?.data?.message || 'Could not update cart.', 'error');
        location.reload();
    });
}
function removeFromCart(productId) {
    axios.post('<?= Helper::baseUrl('cart/remove') ?>', {
        product_id: productId,
        _token:     document.getElementById('csrfToken').value
    }).then(() => location.reload()).catch(function() { location.reload(); });
}
function clearCart() {
    if (!confirm('Clear all items from cart?')) return;
    axios.post('<?= Helper::baseUrl('cart/clear') ?>', {
        _token: document.getElementById('csrfToken').value
    }).then(() => location.reload()).catch(function() { location.reload(); });
}
</script>
