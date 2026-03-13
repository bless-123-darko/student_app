<?php use App\Helpers\Helper; ?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">Dispute Management</h5>
        <p class="text-muted small mb-0"><?= count($disputes) ?> dispute(s)</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php foreach (['open', 'under_review', 'resolved_seller', 'resolved_buyer'] as $s): ?>
        <a href="?status=<?= $s ?>"
           class="btn btn-sm <?= $status === $s ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-3 text-capitalize fw-semibold">
            <?= str_replace('_', ' ', $s) ?>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<?php if (empty($disputes)): ?>
<div class="card border-0 shadow-sm rounded-4 text-center py-5">
    <i class="bi bi-check-circle text-success fs-1 d-block mb-3"></i>
    <h5 class="fw-bold text-muted">No disputes in this category</h5>
    <p class="text-muted">All caught up!</p>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($disputes as $d): ?>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 hover-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <a href="<?= Helper::baseUrl('admin/disputes/'.$d['id']) ?>"
                       class="fw-bold text-decoration-none text-dark">Dispute #<?= $d['id'] ?></a>
                    <div class="text-muted small">Order #<?= $d['order_id'] ?></div>
                </div>
                <div class="d-flex flex-column align-items-end gap-1">
                    <span class="badge bg-danger rounded-pill"><?= ucfirst(str_replace('_',' ',$d['status'])) ?></span>
                    <span class="text-muted" style="font-size:11px;"><?= Helper::timeAgo($d['created_at']) ?></span>
                </div>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="bg-light rounded-3 p-2">
                        <div class="text-muted" style="font-size:11px;">BUYER</div>
                        <div class="fw-semibold small"><?= htmlspecialchars($d['buyer_name']) ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-light rounded-3 p-2">
                        <div class="text-muted" style="font-size:11px;">SELLER</div>
                        <div class="fw-semibold small"><?= htmlspecialchars($d['seller_name']) ?></div>
                    </div>
                </div>
            </div>
            <p class="text-muted small mb-3"><?= htmlspecialchars(Helper::truncate($d['reason'], 80)) ?></p>
            <div class="d-flex align-items-center justify-content-between">
                <span class="fw-bold text-danger"><?= Helper::formatCurrency($d['total_amount']) ?></span>
                <a href="<?= Helper::baseUrl('admin/disputes/'.$d['id']) ?>"
                   class="btn btn-sm btn-primary rounded-3 px-3 fw-semibold">Review</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
