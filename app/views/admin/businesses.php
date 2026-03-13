<?php use App\Helpers\Helper; ?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">Business Approvals</h5>
        <p class="text-muted small mb-0">Review and manage all registered businesses</p>
    </div>
    <div class="d-flex gap-2">
        <a href="?status=pending" class="btn btn-sm <?= ($activeStatus??'pending')==='pending' ? 'btn-warning' : 'btn-outline-secondary' ?> rounded-3 fw-semibold">Pending</a>
        <a href="?status=approved" class="btn btn-sm <?= ($activeStatus??'')==='approved' ? 'btn-success' : 'btn-outline-secondary' ?> rounded-3 fw-semibold">Approved</a>
        <a href="?status=all" class="btn btn-sm <?= ($activeStatus??'')==='all' ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-3 fw-semibold">All</a>
    </div>
</div>

<?php if (empty($businesses)): ?>
<div class="card border-0 shadow-sm rounded-4 text-center py-5">
    <i class="bi bi-shop text-muted fs-1 d-block mb-3"></i>
    <h5 class="fw-bold text-muted">No businesses found</h5>
    <p class="text-muted">There are no businesses matching the selected filter.</p>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($businesses as $biz): ?>
    <div class="col-lg-6 col-xl-4" id="biz-card-<?= $biz['id'] ?>">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div style="height:80px;background:linear-gradient(135deg,#1e3a5f,#2563eb);position:relative;">
                <?php if (!empty($biz['banner'])): ?>
                <img src="<?= Helper::baseUrl('uploads/businesses/'.$biz['banner']) ?>"
                     style="width:100%;height:100%;object-fit:cover;opacity:.6;">
                <?php endif; ?>
                <div class="position-absolute top-0 end-0 p-2">
                    <?php if ($biz['approved']): ?>
                    <span class="badge bg-success rounded-pill">Approved</span>
                    <?php else: ?>
                    <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-start gap-3 mb-3" style="margin-top:-28px;">
                    <div class="rounded-3 border border-3 border-white shadow-sm d-flex align-items-center justify-content-center fw-bold"
                         style="width:50px;height:50px;background:#1e3a5f;color:#f59e0b;font-size:16px;flex-shrink:0;">
                        <?= strtoupper(substr($biz['business_name'], 0, 1)) ?>
                    </div>
                    <div class="flex-1 mt-4">
                        <h6 class="fw-bold mb-0"><?= htmlspecialchars($biz['business_name']) ?></h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary small rounded-pill">
                            <?= htmlspecialchars(ucfirst($biz['category'] ?? 'General')) ?>
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 mb-3 p-2 bg-light rounded-3">
                    <i class="bi bi-person-circle text-muted small"></i>
                    <div>
                        <div class="fw-semibold" style="font-size:13px;"><?= htmlspecialchars($biz['owner_name'] ?? '—') ?></div>
                        <div class="text-muted" style="font-size:11px;"><?= htmlspecialchars($biz['owner_email'] ?? '') ?></div>
                    </div>
                </div>

                <?php if ($biz['description']): ?>
                <p class="text-muted small mb-3"><?= htmlspecialchars(Helper::truncate($biz['description'], 80)) ?></p>
                <?php endif; ?>

                <?php if (!$biz['approved']): ?>
                <div class="d-flex gap-2 mt-auto">
                    <button class="btn btn-success fw-bold flex-fill rounded-3 btn-sm"
                            onclick="actBusiness(<?= $biz['id'] ?>, 'approve')">
                        <i class="bi bi-check-lg me-1"></i>Approve
                    </button>
                    <button class="btn btn-outline-danger rounded-3 btn-sm px-3"
                            onclick="actBusiness(<?= $biz['id'] ?>, 'reject')">
                        <i class="bi bi-x-lg me-1"></i>Reject
                    </button>
                </div>
                <?php else: ?>
                <button class="btn btn-outline-secondary btn-sm rounded-3 w-100"
                        onclick="actBusiness(<?= $biz['id'] ?>, 'revoke')">
                    <i class="bi bi-slash-circle me-1"></i>Revoke Approval
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
function actBusiness(id, action) {
    const labels = { approve: 'Approve', reject: 'Reject', revoke: 'Revoke approval for' };
    if (!confirm(`${labels[action]} this business?`)) return;

    const card = document.getElementById(`biz-card-${id}`);
    card.querySelectorAll('button').forEach(b => b.disabled = true);

    axios.post(`<?= Helper::baseUrl('admin/businesses') ?>/${id}/approve`, { action })
        .then(res => {
            if (res.data.success) {
                showToast(res.data.message || `Business ${action}d!`, 'success');
                setTimeout(() => location.reload(), 800);
            }
        })
        .catch(() => {
            card.querySelectorAll('button').forEach(b => b.disabled = false);
            showToast('Error. Please try again.', 'error');
        });
}
</script>
