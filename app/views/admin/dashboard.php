<?php use App\Helpers\Helper; ?>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <?php
    $cards = [
        ['icon'=>'bi-people',       'color'=>'#3b82f6','bg'=>'#eff6ff','label'=>'Total Users',    'value'=>$userStats['total'] ?? 0,        'link'=>'admin/users'],
        ['icon'=>'bi-shop',         'color'=>'#f59e0b','bg'=>'#fffbeb','label'=>'Sellers',         'value'=>$userStats['sellers'] ?? 0,      'link'=>'admin/users?role=seller'],
        ['icon'=>'bi-cart3',        'color'=>'#10b981','bg'=>'#ecfdf5','label'=>'Total Orders',    'value'=>$orderStats['total_orders'] ?? 0,'link'=>'admin/orders'],
        ['icon'=>'bi-cash-stack',   'color'=>'#8b5cf6','bg'=>'#f5f3ff','label'=>'Revenue',         'value'=>Helper::formatCurrency((float)($orderStats['total_revenue'] ?? 0)),  'link'=>'admin/analytics'],
        ['icon'=>'bi-shield-lock',  'color'=>'#ec4899','bg'=>'#fdf2f8','label'=>'Held in Escrow',  'value'=>Helper::formatCurrency((float)($orderStats['held_escrow'] ?? 0)),     'link'=>'admin/orders?status=paid'],
        ['icon'=>'bi-exclamation-triangle','color'=>'#ef4444','bg'=>'#fef2f2','label'=>'Open Disputes','value'=>$orderStats['disputed_orders'] ?? 0,'link'=>'admin/disputes'],
    ];
    foreach ($cards as $card):
    ?>
    <div class="col-xl-2 col-lg-4 col-sm-6">
        <a href="<?= Helper::baseUrl($card['link']) ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 hover-card">
                <div class="rounded-3 d-inline-flex p-2 mb-3" style="background:<?= $card['bg'] ?>;">
                    <i class="bi <?= $card['icon'] ?> fs-5" style="color:<?= $card['color'] ?>;"></i>
                </div>
                <div class="fw-black fs-4" style="color:<?= $card['color'] ?>;"><?= $card['value'] ?></div>
                <div class="text-muted small"><?= $card['label'] ?></div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- Pending Approvals Alert Banner -->
<?php if (($pendingSellerCount + $pendingBusinessCount) > 0): ?>
<div class="card border-0 rounded-4 p-4 mb-4" style="background:linear-gradient(135deg,#fef3c7,#fffbeb);border-left:4px solid #f59e0b!important;">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:48px;height:48px;background:#f59e0b20;">
                <i class="bi bi-bell-fill text-warning fs-5"></i>
            </div>
            <div>
                <div class="fw-bold">Action Required</div>
                <div class="text-muted small">
                    <?php if ($pendingSellerCount > 0): ?>
                        <span class="badge bg-warning text-dark me-2"><?= $pendingSellerCount ?> seller verification<?= $pendingSellerCount > 1 ? 's' : '' ?></span>
                    <?php endif; ?>
                    <?php if ($pendingBusinessCount > 0): ?>
                        <span class="badge bg-primary me-2"><?= $pendingBusinessCount ?> business approval<?= $pendingBusinessCount > 1 ? 's' : '' ?></span>
                    <?php endif; ?>
                    awaiting your review
                </div>
            </div>
        </div>
        <a href="<?= Helper::baseUrl('admin/approvals') ?>" class="btn btn-warning fw-bold rounded-3 px-4">
            <i class="bi bi-patch-check me-2"></i>Review Now
        </a>
    </div>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Pending Sellers inline -->
    <?php if (!empty($pendingSellers)): ?>
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-check me-2 text-warning"></i>Pending Seller Verifications</h6>
                <a href="<?= Helper::baseUrl('admin/sellers/pending') ?>" class="btn btn-sm btn-outline-warning rounded-3">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-semibold">SELLER</th>
                            <th class="py-3 text-muted small fw-semibold">EMAIL</th>
                            <th class="py-3 text-muted small fw-semibold">DOCUMENT</th>
                            <th class="py-3 text-muted small fw-semibold">REGISTERED</th>
                            <th class="py-3 text-muted small fw-semibold">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingSellers as $seller): ?>
                        <?php $hasDocument = !empty($seller['student_id_document']); ?>
                        <tr id="seller-row-<?= $seller['id'] ?>">
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                         style="width:36px;height:36px;background:#1e3a5f;font-size:13px;flex-shrink:0;">
                                        <?= strtoupper(substr($seller['name'], 0, 1)) ?>
                                    </div>
                                    <span class="fw-semibold"><?= htmlspecialchars($seller['name']) ?></span>
                                </div>
                            </td>
                            <td class="py-3 text-muted small"><?= htmlspecialchars($seller['email']) ?></td>
                            <td class="py-3">
                                <?php if ($seller['student_id_document']): ?>
                                <a href="<?= Helper::baseUrl('uploads/documents/' . $seller['student_id_document']) ?>"
                                   target="_blank" class="btn btn-xs btn-outline-primary rounded-3" style="font-size:12px;padding:3px 10px;">
                                    <i class="bi bi-eye me-1"></i>View ID
                                </a>
                                <?php else: ?>
                                <span class="text-muted small">No document</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 text-muted small"><?= Helper::timeAgo($seller['created_at']) ?></td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success btn-sm rounded-3 fw-semibold"
                                            onclick="quickApprove(<?= $seller['id'] ?>, 'approve', 'seller', this)"
                                            <?= $hasDocument ? '' : 'disabled title="Student ID document is required before approval."' ?>>
                                        <i class="bi bi-check me-1"></i>Approve
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm rounded-3"
                                            onclick="quickApprove(<?= $seller['id'] ?>, 'reject', 'seller', this)">
                                        <i class="bi bi-x me-1"></i>Reject
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Pending Businesses inline -->
    <?php if (!empty($pendingBusinesses)): ?>
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0"><i class="bi bi-shop me-2 text-primary"></i>Pending Business Approvals</h6>
                <a href="<?= Helper::baseUrl('admin/businesses') ?>" class="btn btn-sm btn-outline-primary rounded-3">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-semibold">BUSINESS</th>
                            <th class="py-3 text-muted small fw-semibold">OWNER</th>
                            <th class="py-3 text-muted small fw-semibold">CATEGORY</th>
                            <th class="py-3 text-muted small fw-semibold">DESCRIPTION</th>
                            <th class="py-3 text-muted small fw-semibold">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingBusinesses as $biz): ?>
                        <tr id="biz-row-<?= $biz['id'] ?>">
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-2 d-flex align-items-center justify-content-center fw-bold"
                                         style="width:36px;height:36px;background:#1e3a5f;color:#f59e0b;font-size:14px;flex-shrink:0;">
                                        <?= strtoupper(substr($biz['business_name'], 0, 1)) ?>
                                    </div>
                                    <span class="fw-semibold"><?= htmlspecialchars($biz['business_name']) ?></span>
                                </div>
                            </td>
                            <td class="py-3 text-muted small"><?= htmlspecialchars($biz['owner_name'] ?? '—') ?></td>
                            <td class="py-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">
                                    <?= htmlspecialchars(ucfirst($biz['category'] ?? 'General')) ?>
                                </span>
                            </td>
                            <td class="py-3 text-muted small"><?= htmlspecialchars(Helper::truncate($biz['description'] ?? '', 60)) ?></td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success btn-sm rounded-3 fw-semibold"
                                            onclick="quickApprove(<?= $biz['id'] ?>, 'approve', 'business', this)">
                                        <i class="bi bi-check me-1"></i>Approve
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm rounded-3"
                                            onclick="quickApprove(<?= $biz['id'] ?>, 'reject', 'business', this)">
                                        <i class="bi bi-x me-1"></i>Reject
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Orders -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0"><i class="bi bi-bag me-2"></i>Recent Orders</h6>
                <a href="<?= Helper::baseUrl('admin/orders') ?>" class="btn btn-sm btn-outline-primary rounded-3">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-semibold">ORDER</th>
                            <th class="py-3 text-muted small fw-semibold">BUYER</th>
                            <th class="py-3 text-muted small fw-semibold">AMOUNT</th>
                            <th class="py-3 text-muted small fw-semibold">STATUS</th>
                            <th class="py-3 text-muted small fw-semibold">DATE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No orders yet.</td></tr>
                        <?php else: ?>
                        <?php foreach ($recentOrders as $order):
                            $sc = ['pending'=>'secondary','paid'=>'primary','in_progress'=>'info','delivered'=>'success','disputed'=>'danger'];
                            $c  = $sc[$order['status']] ?? 'secondary';
                        ?>
                        <tr>
                            <td class="ps-4 py-3">
                                <a href="<?= Helper::baseUrl('orders/'.$order['id']) ?>" class="fw-semibold text-primary text-decoration-none">#<?= $order['id'] ?></a>
                            </td>
                            <td class="py-3 small"><?= htmlspecialchars($order['buyer_name']) ?></td>
                            <td class="py-3 fw-semibold"><?= Helper::formatCurrency($order['total_amount']) ?></td>
                            <td class="py-3"><span class="badge bg-<?= $c ?> rounded-pill text-capitalize"><?= str_replace('_',' ',$order['status']) ?></span></td>
                            <td class="py-3 text-muted small"><?= Helper::timeAgo($order['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Disputes -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Open Disputes</h6>
                <a href="<?= Helper::baseUrl('admin/disputes') ?>" class="btn btn-sm btn-outline-danger rounded-3">View All</a>
            </div>
            <div class="card-body p-4">
                <?php if (empty($disputes)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>
                    <p class="text-muted small mb-0">No open disputes!</p>
                </div>
                <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($disputes as $d): ?>
                    <a href="<?= Helper::baseUrl('admin/disputes/'.$d['id']) ?>" class="text-decoration-none">
                        <div class="rounded-3 bg-danger bg-opacity-10 p-3 hover-card">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold small text-dark">#<?= $d['id'] ?> — Order #<?= $d['order_id'] ?></span>
                                <span class="text-muted" style="font-size:11px;"><?= Helper::timeAgo($d['created_at']) ?></span>
                            </div>
                            <div class="text-muted small"><?= htmlspecialchars(Helper::truncate($d['reason'], 55)) ?></div>
                            <div class="mt-1 fw-bold text-danger small"><?= Helper::formatCurrency($d['total_amount']) ?></div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function quickApprove(id, action, type, btn) {
    const label = action === 'approve' ? 'approve' : 'reject';
    if (!confirm(`${label.charAt(0).toUpperCase() + label.slice(1)} this ${type}?`)) return;

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const url = type === 'seller'
        ? `<?= Helper::baseUrl('admin/sellers') ?>/${id}/verify`
        : `<?= Helper::baseUrl('admin/businesses') ?>/${id}/approve`;

    axios.post(url, { action }).then(res => {
        if (res.data.success) {
            const row = document.getElementById(`${type === 'seller' ? 'seller' : 'biz'}-row-${id}`);
            if (row) {
                row.style.background = action === 'approve' ? '#f0fdf4' : '#fff1f2';
                row.querySelector('td:last-child').innerHTML =
                    `<span class="badge bg-${action === 'approve' ? 'success' : 'danger'} rounded-pill text-capitalize px-3 py-2">
                        <i class="bi bi-${action === 'approve' ? 'check-circle' : 'x-circle'} me-1"></i>${action}d
                    </span>`;
            }
            showToast(`${type.charAt(0).toUpperCase() + type.slice(1)} ${action}d successfully!`, 'success');
        }
    }).catch((error) => {
        btn.disabled = false;
        btn.innerHTML = action === 'approve' ? '<i class="bi bi-check me-1"></i>Approve' : '<i class="bi bi-x me-1"></i>Reject';
        showToast(error.response?.data?.error || 'Something went wrong. Please try again.', 'error');
    });
}
</script>
