<?php use App\Helpers\Helper;
$authUser = $_SESSION['user'] ?? null;
$isBuyer  = $authUser['id'] === $order['buyer_id'];
$isSeller = $authUser['id'] === $order['seller_id'];

$statusColors = [
    'pending'     => 'secondary',
    'paid'        => 'primary',
    'in_progress' => 'info',
    'delivered'   => 'success',
    'disputed'    => 'danger',
    'refunded'    => 'warning',
    'cancelled'   => 'dark',
];
$statusColor = $statusColors[$order['status']] ?? 'secondary';
?>
<div class="container py-5">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Order #<?= $order['id'] ?></h2>
            <p class="text-muted mb-0">Placed <?= Helper::timeAgo($order['created_at']) ?></p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-<?= $statusColor ?> fs-6 px-3 py-2 rounded-pill text-capitalize">
                <?= str_replace('_', ' ', $order['status']) ?>
            </span>
            <?php if ($order['escrow_status'] !== 'none'): ?>
            <span class="badge bg-<?= $order['escrow_status'] === 'held' ? 'warning text-dark' : ($order['escrow_status'] === 'released' ? 'success' : 'danger') ?> px-3 py-2 rounded-pill">
                <i class="bi bi-shield-<?= $order['escrow_status'] === 'released' ? 'check' : 'lock' ?> me-1"></i>
                Escrow: <?= ucfirst($order['escrow_status']) ?>
            </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Order items -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-4">Order Items</h5>
                <?php foreach ($items as $item): ?>
                <div class="d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">
                    <div class="rounded-3 overflow-hidden flex-shrink-0" style="width:72px;height:72px;background:#f1f5f9;">
                        <?php $imgs = json_decode($item['images'] ?? '[]', true); ?>
                        <?php if ($imgs): ?>
                        <img src="<?= Helper::baseUrl('uploads/products/' . $imgs[0]) ?>"
                             class="w-100 h-100 object-fit-cover" alt="">
                        <?php else: ?>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                            <i class="bi bi-image"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <div class="fw-semibold"><?= htmlspecialchars($item['title']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($item['business_name']) ?></div>
                        <div class="text-muted small">Qty: <?= $item['quantity'] ?> × <?= Helper::formatCurrency($item['price']) ?></div>
                    </div>
                    <span class="fw-bold"><?= Helper::formatCurrency($item['price'] * $item['quantity']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Actions -->
            <?php if ($isBuyer && $order['status'] === 'paid'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Confirm Delivery</h5>
                <p class="text-muted small mb-3">Once you confirm receipt, funds will be released to the seller.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <button class="btn btn-success fw-bold rounded-3 px-4" onclick="confirmDelivery()">
                        <i class="bi bi-check-circle me-2"></i>I Received My Order
                    </button>
                    <?php if (!$dispute): ?>
                    <button class="btn btn-outline-danger fw-bold rounded-3 px-4"
                            data-bs-toggle="modal" data-bs-target="#disputeModal">
                        <i class="bi bi-exclamation-triangle me-2"></i>Raise Dispute
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($canReview): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Leave a Review</h5>
                <?php foreach ($items as $item): ?>
                <div class="mb-3">
                    <div class="fw-semibold small mb-2"><?= htmlspecialchars($item['title']) ?></div>
                    <div class="d-flex gap-2 mb-2" id="stars-<?= $item['product_id'] ?>">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                        <i class="bi bi-star fs-4 text-warning" style="cursor:pointer;"
                           onclick="setRating(<?= $item['product_id'] ?>, <?= $s ?>)"
                           data-val="<?= $s ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <textarea class="form-control rounded-3 mb-2" id="comment-<?= $item['product_id'] ?>"
                              placeholder="Share your experience..." rows="2"></textarea>
                    <button class="btn btn-sm btn-primary rounded-3"
                            onclick="submitReview(<?= $order['id'] ?>, <?= $item['product_id'] ?>)">
                        Submit Review
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Dispute status -->
            <?php if ($dispute): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 border-start border-danger border-3">
                <h5 class="fw-bold mb-3 text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Active Dispute</h5>
                <div class="mb-2">
                    <span class="badge bg-<?= $dispute['status'] === 'open' ? 'danger' : 'warning text-dark' ?> rounded-pill">
                        <?= ucfirst($dispute['status']) ?>
                    </span>
                </div>
                <p class="text-muted small mb-2"><strong>Reason:</strong> <?= htmlspecialchars($dispute['reason']) ?></p>
                <?php if ($dispute['resolution_note']): ?>
                <p class="text-muted small"><strong>Resolution:</strong> <?= htmlspecialchars($dispute['resolution_note']) ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Seller actions -->
            <?php if ($isSeller && in_array($order['status'], ['paid', 'in_progress'])): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Update Order Status</h5>
                <div class="d-flex gap-2">
                    <?php if ($order['status'] === 'paid'): ?>
                    <button class="btn btn-info text-white fw-semibold rounded-3"
                            onclick="updateStatus(<?= $order['id'] ?>, 'in_progress')">
                        <i class="bi bi-hourglass-split me-1"></i>Mark In Progress
                    </button>
                    <?php endif; ?>
                    <button class="btn btn-success fw-semibold rounded-3"
                            onclick="updateStatus(<?= $order['id'] ?>, 'delivered')">
                        <i class="bi bi-check2-all me-1"></i>Mark Delivered
                    </button>
                    <a href="<?= Helper::baseUrl('chat/' . $order['buyer_id']) ?>"
                       class="btn btn-outline-primary fw-semibold rounded-3">
                        <i class="bi bi-chat-dots me-1"></i>Message Buyer
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-3">Payment Summary</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Subtotal</span>
                    <span class="fw-semibold"><?= Helper::formatCurrency($order['total_amount'] - $order['delivery_fee']) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Delivery</span>
                    <span class="fw-semibold"><?= Helper::formatCurrency($order['delivery_fee']) ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold text-primary"><?= Helper::formatCurrency($order['total_amount']) ?></span>
                </div>
                <?php if ($order['transaction_reference']): ?>
                <div class="mt-3 pt-3 border-top">
                    <div class="text-muted small">Reference: <span class="fw-mono"><?= $order['transaction_reference'] ?></span></div>
                    <div class="text-muted small">Payment: <span class="badge bg-<?= $order['payment_status'] === 'success' ? 'success' : 'secondary' ?> rounded-pill"><?= ucfirst($order['payment_status'] ?? 'pending') ?></span></div>
                </div>
                <?php endif; ?>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-3">Parties</h6>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white small"
                         style="width:32px;height:32px;background:#1e3a5f;">
                        <?= strtoupper(substr($order['buyer_name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div class="small fw-semibold"><?= htmlspecialchars($order['buyer_name']) ?></div>
                        <div class="text-muted" style="font-size:11px;">Buyer</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white small"
                         style="width:32px;height:32px;background:#2d6a9f;">
                        <?= strtoupper(substr($order['seller_name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div class="small fw-semibold"><?= htmlspecialchars($order['seller_name']) ?></div>
                        <div class="text-muted" style="font-size:11px;">Seller</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3">Delivery</h6>
                <div class="small">
                    <div class="text-muted mb-1">Method:</div>
                    <div class="fw-semibold mb-2">
                        <?= $order['delivery_option'] === 'app' ? '<i class="bi bi-bicycle me-1"></i>Platform Delivery' : '<i class="bi bi-person-circle me-1"></i>Seller Delivery' ?>
                    </div>
                    <?php if ($order['delivery_address']): ?>
                    <div class="text-muted mb-1">Address:</div>
                    <div><?= nl2br(htmlspecialchars($order['delivery_address'])) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dispute Modal -->
<div class="modal fade" id="disputeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Raise Dispute</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-4">Describe your issue. Funds will be frozen until admin resolves the dispute.</p>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">REASON FOR DISPUTE</label>
                    <textarea class="form-control rounded-3" id="disputeReason" rows="4"
                              placeholder="e.g. Item not received, Wrong item sent, Item damaged..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">EVIDENCE (optional)</label>
                    <input type="file" class="form-control rounded-3" id="disputeEvidence" multiple accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger fw-bold rounded-3" onclick="submitDispute()">
                    <i class="bi bi-exclamation-triangle me-2"></i>Submit Dispute
                </button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="csrfToken" value="<?= $csrf ?>">

<script>
const ratings = {};

function setRating(productId, val) {
    ratings[productId] = val;
    document.querySelectorAll(`#stars-${productId} i`).forEach(function(star, idx) {
        star.className = idx < val ? 'bi bi-star-fill fs-4 text-warning' : 'bi bi-star fs-4 text-warning';
        star.style.cursor = 'pointer';
    });
}

function submitReview(orderId, productId) {
    const rating  = ratings[productId];
    const comment = document.getElementById('comment-' + productId).value;
    if (!rating) { alert('Please select a star rating.'); return; }
    axios.post(`<?= Helper::baseUrl('orders') ?>/${orderId}/review`, {
        product_id: productId, rating, comment,
        _token: document.getElementById('csrfToken').value
    }).then(res => {
        if (res.data.success) showToast('Review submitted!', 'success');
    });
}

function confirmDelivery() {
    if (!confirm('Confirm you have received your order? Funds will be released to the seller.')) return;
    axios.post(`<?= Helper::baseUrl('orders/' . $order['id'] . '/confirm') ?>`, {
        _token: document.getElementById('csrfToken').value
    }).then(res => {
        if (res.data.success) { showToast('Delivery confirmed!', 'success'); setTimeout(() => location.reload(), 1500); }
    });
}

function submitDispute() {
    const reason = document.getElementById('disputeReason').value.trim();
    if (!reason) { alert('Please describe the issue.'); return; }

    const formData = new FormData();
    formData.append('reason', reason);
    formData.append('_token', document.getElementById('csrfToken').value);
    const files = document.getElementById('disputeEvidence').files;
    for (let f of files) formData.append('evidence[]', f);

    axios.post(`<?= Helper::baseUrl('orders/' . $order['id'] . '/dispute') ?>`, formData).then(res => {
        if (res.data.success) { location.reload(); }
        else alert(res.data.error);
    });
}

function updateStatus(orderId, status) {
    axios.post(`<?= Helper::baseUrl('seller/orders') ?>/${orderId}/status`, {
        status, _token: document.getElementById('csrfToken').value
    }).then(res => {
        if (res.data.success) { showToast('Status updated!', 'success'); setTimeout(() => location.reload(), 1000); }
    });
}
</script>
