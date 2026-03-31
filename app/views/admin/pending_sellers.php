<?php use App\Helpers\Helper; ?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">Seller Verifications</h5>
        <p class="text-muted small mb-0"><?= count($sellers) ?> seller(s) awaiting approval</p>
    </div>
    <a href="<?= Helper::baseUrl('admin/approvals') ?>" class="btn btn-outline-secondary btn-sm rounded-3">
        <i class="bi bi-arrow-left me-1"></i>All Approvals
    </a>
</div>

<?php if (empty($sellers)): ?>
<div class="card border-0 shadow-sm rounded-4 text-center py-5">
    <i class="bi bi-person-check text-success fs-1 d-block mb-3"></i>
    <h5 class="fw-bold text-muted">All caught up!</h5>
    <p class="text-muted">No pending seller verifications at this time.</p>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($sellers as $seller): ?>
    <?php $hasDocument = !empty($seller['student_id_document']); ?>
    <div class="col-lg-6" id="seller-card-<?= $seller['id'] ?>">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex align-items-start gap-3 mb-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white fs-5"
                     style="width:52px;height:52px;background:#1e3a5f;flex-shrink:0;">
                    <?= strtoupper(substr($seller['name'], 0, 1)) ?>
                </div>
                <div class="flex-1">
                    <h6 class="fw-bold mb-0"><?= htmlspecialchars($seller['name']) ?></h6>
                    <div class="text-muted small"><?= htmlspecialchars($seller['email']) ?></div>
                    <div class="text-muted small mt-1">Registered <?= Helper::timeAgo($seller['created_at']) ?></div>
                </div>
                <span class="badge bg-warning text-dark rounded-pill">Pending</span>
            </div>

            <?php if ($seller['student_id_document']): ?>
            <a href="<?= Helper::baseUrl('uploads/documents/' . $seller['student_id_document']) ?>"
               target="_blank"
               class="btn btn-light border rounded-3 w-100 mb-4 text-start fw-semibold small">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>View Student ID Document
                <i class="bi bi-box-arrow-up-right float-end mt-1"></i>
            </a>
            <?php else: ?>
            <div class="bg-warning bg-opacity-10 rounded-3 p-3 mb-4 small text-warning">
                <i class="bi bi-exclamation-triangle me-1"></i>No document uploaded
            </div>
            <?php endif; ?>

            <div class="d-flex gap-2">
                <button class="btn btn-success fw-bold flex-fill rounded-3"
                        onclick="verifySeller(<?= $seller['id'] ?>, 'approve', this)"
                        <?= $hasDocument ? '' : 'disabled title="Student ID document is required before approval."' ?>>
                    <i class="bi bi-check-lg me-1"></i>Approve
                </button>
                <button class="btn btn-outline-danger fw-semibold rounded-3 px-4"
                        onclick="verifySeller(<?= $seller['id'] ?>, 'reject', this)">
                    <i class="bi bi-x-lg me-1"></i>Reject
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
function verifySeller(id, action, btn) {
    if (!confirm(`${action === 'approve' ? 'Approve' : 'Reject'} this seller?`)) return;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    axios.post(`<?= Helper::baseUrl('admin/sellers') ?>/${id}/verify`, { action })
        .then(res => {
            if (res.data.success) {
                const card = document.getElementById(`seller-card-${id}`);
                card.innerHTML = `
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-center py-5">
                        <i class="bi bi-${action === 'approve' ? 'check-circle text-success' : 'x-circle text-danger'} fs-2 d-block mb-2"></i>
                        <p class="fw-bold mb-0">Seller ${action}d successfully</p>
                    </div>`;
                showToast(`Seller ${action}d!`, action === 'approve' ? 'success' : 'warning');
            }
        })
        .catch((error) => {
            btn.disabled = false;
            btn.innerHTML = action === 'approve' ? '<i class="bi bi-check-lg me-1"></i>Approve' : '<i class="bi bi-x-lg me-1"></i>Reject';
            showToast(error.response?.data?.error || 'Error. Please try again.', 'error');
        });
}
</script>
