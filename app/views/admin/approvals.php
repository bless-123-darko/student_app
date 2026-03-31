<?php use App\Helpers\Helper; ?>

<!-- Tabs -->
<ul class="nav nav-pills mb-4 gap-2" id="approvalTabs">
    <li class="nav-item">
        <a class="nav-link active fw-semibold rounded-3" data-bs-toggle="pill" href="#tab-sellers">
            <i class="bi bi-person-check me-2"></i>Seller Verifications
            <?php if (!empty($pendingSellers)): ?>
            <span class="badge bg-danger rounded-pill ms-1"><?= count($pendingSellers) ?></span>
            <?php endif; ?>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link fw-semibold rounded-3" data-bs-toggle="pill" href="#tab-businesses">
            <i class="bi bi-shop me-2"></i>Business Approvals
            <?php if (!empty($pendingBusinesses)): ?>
            <span class="badge bg-danger rounded-pill ms-1"><?= count($pendingBusinesses) ?></span>
            <?php endif; ?>
        </a>
    </li>
</ul>

<div class="tab-content">
    <!-- Sellers Tab -->
    <div class="tab-pane fade show active" id="tab-sellers">
        <?php if (empty($pendingSellers)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <i class="bi bi-check-circle text-success fs-1 d-block mb-3"></i>
            <h5 class="fw-bold text-muted">All sellers have been reviewed!</h5>
            <p class="text-muted">No pending seller verifications at this time.</p>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($pendingSellers as $seller): ?>
            <?php $hasDocument = !empty($seller['student_id_document']); ?>
            <div class="col-lg-6" id="seller-card-<?= $seller['id'] ?>">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                 style="width:52px;height:52px;background:#1e3a5f;font-size:18px;">
                                <?= strtoupper(substr($seller['name'], 0, 1)) ?>
                            </div>
                            <div class="flex-1">
                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($seller['name']) ?></h6>
                                <div class="text-muted small"><?= htmlspecialchars($seller['email']) ?></div>
                                <div class="text-muted" style="font-size:11px;">Registered <?= Helper::timeAgo($seller['created_at']) ?></div>
                            </div>
                            <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                        </div>

                        <?php if ($seller['student_id_document']): ?>
                        <a href="<?= Helper::baseUrl('uploads/documents/' . $seller['student_id_document']) ?>"
                           target="_blank"
                           class="btn btn-light border rounded-3 w-100 mb-3 text-start fw-semibold small">
                            <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                            View Student ID Document
                            <i class="bi bi-box-arrow-up-right ms-auto float-end mt-1"></i>
                        </a>
                        <?php else: ?>
                        <div class="rounded-3 bg-light p-3 mb-3 text-muted small text-center">
                            <i class="bi bi-file-earmark-x me-2"></i>No document uploaded
                        </div>
                        <?php endif; ?>

                        <div class="d-flex gap-2">
                            <button class="btn btn-success fw-bold flex-fill rounded-3"
                                    onclick="approveSeller(<?= $seller['id'] ?>, 'approve')"
                                    <?= $hasDocument ? '' : 'disabled title="Student ID document is required before approval."' ?>>
                                <i class="bi bi-check-lg me-1"></i>Approve Seller
                            </button>
                            <button class="btn btn-outline-danger fw-semibold rounded-3 px-4"
                                    onclick="approveSeller(<?= $seller['id'] ?>, 'reject')">
                                <i class="bi bi-x-lg me-1"></i>Reject
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Businesses Tab -->
    <div class="tab-pane fade" id="tab-businesses">
        <?php if (empty($pendingBusinesses)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <i class="bi bi-check-circle text-success fs-1 d-block mb-3"></i>
            <h5 class="fw-bold text-muted">All businesses have been reviewed!</h5>
            <p class="text-muted">No pending business approvals at this time.</p>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($pendingBusinesses as $biz): ?>
            <div class="col-lg-6" id="biz-card-<?= $biz['id'] ?>">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <?php if (!empty($biz['banner'])): ?>
                    <div style="height:100px;background:linear-gradient(135deg,#1e3a5f,#2563eb);position:relative;overflow:hidden;">
                        <img src="<?= Helper::baseUrl('uploads/businesses/'.$biz['banner']) ?>"
                             style="width:100%;height:100%;object-fit:cover;opacity:.6;">
                    </div>
                    <?php else: ?>
                    <div style="height:80px;background:linear-gradient(135deg,#1e3a5f,#2563eb);"></div>
                    <?php endif; ?>

                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3 mb-3" style="margin-top:-28px;">
                            <div class="rounded-3 border border-3 border-white shadow-sm d-flex align-items-center justify-content-center fw-bold"
                                 style="width:52px;height:52px;background:#1e3a5f;color:#f59e0b;font-size:18px;flex-shrink:0;">
                                <?= strtoupper(substr($biz['business_name'], 0, 1)) ?>
                            </div>
                            <div class="flex-1 mt-4">
                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($biz['business_name']) ?></h6>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill small">
                                    <?= htmlspecialchars(ucfirst($biz['category'] ?? 'General')) ?>
                                </span>
                            </div>
                            <span class="badge bg-warning text-dark rounded-pill mt-4">Pending</span>
                        </div>

                        <!-- Owner info -->
                        <div class="d-flex align-items-center gap-2 mb-3 p-3 bg-light rounded-3">
                            <i class="bi bi-person-circle text-muted"></i>
                            <div>
                                <div class="fw-semibold small"><?= htmlspecialchars($biz['owner_name'] ?? 'Unknown') ?></div>
                                <div class="text-muted" style="font-size:11px;"><?= htmlspecialchars($biz['owner_email'] ?? '') ?></div>
                            </div>
                        </div>

                        <?php if ($biz['description']): ?>
                        <p class="text-muted small mb-3"><?= htmlspecialchars($biz['description']) ?></p>
                        <?php endif; ?>


                        <div class="d-flex gap-2">
                            <button class="btn btn-success fw-bold flex-fill rounded-3"
                                    onclick="approveBusiness(<?= $biz['id'] ?>, 'approve')">
                                <i class="bi bi-check-lg me-1"></i>Approve Business
                            </button>
                            <button class="btn btn-outline-danger fw-semibold rounded-3 px-4"
                                    onclick="approveBusiness(<?= $biz['id'] ?>, 'reject')">
                                <i class="bi bi-x-lg me-1"></i>Reject
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function approveSeller(id, action) {
    const label = action === 'approve' ? 'Approve' : 'Reject';
    if (!confirm(`${label} this seller?`)) return;

    const card = document.getElementById(`seller-card-${id}`);
    const btns = card.querySelectorAll('button');
    btns.forEach(b => { b.disabled = true; });

    axios.post(`<?= Helper::baseUrl('admin/sellers') ?>/${id}/verify`, { action })
        .then(res => {
            if (res.data.success) {
                card.innerHTML = `
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 text-center py-5">
                            <i class="bi bi-${action === 'approve' ? 'check-circle text-success' : 'x-circle text-danger'} fs-2 mb-2 d-block"></i>
                            <p class="fw-bold mb-0">Seller ${action}d</p>
                        </div>
                    </div>`;
                showToast(`Seller ${action}d successfully!`, action === 'approve' ? 'success' : 'warning');
            }
        })
        .catch((error) => {
            btns.forEach(b => { b.disabled = false; });
            showToast(error.response?.data?.error || 'Error. Please try again.', 'error');
        });
}

function approveBusiness(id, action) {
    const label = action === 'approve' ? 'Approve' : 'Reject';
    if (!confirm(`${label} this business?`)) return;

    const card = document.getElementById(`biz-card-${id}`);
    const btns = card.querySelectorAll('button');
    btns.forEach(b => { b.disabled = true; });

    axios.post(`<?= Helper::baseUrl('admin/businesses') ?>/${id}/approve`, { action })
        .then(res => {
            if (res.data.success) {
                card.innerHTML = `
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 text-center py-5">
                            <i class="bi bi-${action === 'approve' ? 'check-circle text-success' : 'x-circle text-danger'} fs-2 mb-2 d-block"></i>
                            <p class="fw-bold mb-0">Business ${action}d</p>
                        </div>
                    </div>`;
                showToast(`Business ${action}d successfully!`, action === 'approve' ? 'success' : 'warning');
            }
        })
        .catch((error) => {
            btns.forEach(b => { b.disabled = false; });
            showToast(error.response?.data?.error || 'Error. Please try again.', 'error');
        });
}
</script>
