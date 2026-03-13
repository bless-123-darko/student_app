<?php use App\Helpers\Helper; ?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">Manage Users</h5>
        <p class="text-muted small mb-0">All registered users</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php foreach ([''=>'All','admin'=>'Admin','seller'=>'Sellers','buyer'=>'Buyers'] as $r => $label): ?>
        <a href="?role=<?= $r ?>"
           class="btn btn-sm <?= $role === $r ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-3 fw-semibold">
            <?= $label ?>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-muted small fw-semibold">USER</th>
                    <th class="py-3 text-muted small fw-semibold">ROLE</th>
                    <th class="py-3 text-muted small fw-semibold">UNIVERSITY</th>
                    <th class="py-3 text-muted small fw-semibold">VERIFICATION</th>
                    <th class="py-3 text-muted small fw-semibold">JOINED</th>
                    <th class="py-3 text-muted small fw-semibold">STATUS</th>
                    <th class="py-3 text-muted small fw-semibold">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                <tr><td colspan="7" class="text-center py-5 text-muted">No users found.</td></tr>
                <?php else: ?>
                <?php foreach ($users as $user): ?>
                <tr id="user-row-<?= $user['id'] ?>">
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white small"
                                 style="width:36px;height:36px;background:#1e3a5f;flex-shrink:0;">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="fw-semibold small"><?= htmlspecialchars($user['name']) ?></div>
                                <div class="text-muted" style="font-size:11px;"><?= htmlspecialchars($user['email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3">
                        <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'seller' ? 'primary' : 'success') ?> rounded-pill text-capitalize">
                            <?= $user['role'] ?>
                        </span>
                    </td>
                    <td class="py-3 text-muted small"><?= htmlspecialchars($user['university_name'] ?? '—') ?></td>
                    <td class="py-3">
                        <?php if ($user['role'] === 'seller'): ?>
                        <span class="badge bg-<?= $user['verification_status'] === 'approved' ? 'success' : ($user['verification_status'] === 'pending' ? 'warning text-dark' : 'danger') ?> rounded-pill text-capitalize">
                            <?= $user['verification_status'] ?>
                        </span>
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 text-muted small"><?= Helper::timeAgo($user['created_at']) ?></td>
                    <td class="py-3">
                        <span class="status-badge-<?= $user['id'] ?> badge rounded-pill bg-<?= $user['is_active'] ? 'success' : 'secondary' ?>">
                            <?= $user['is_active'] ? 'Active' : 'Suspended' ?>
                        </span>
                    </td>
                    <td class="py-3">
                        <?php if ($user['role'] !== 'admin'): ?>
                        <button class="btn btn-sm <?= $user['is_active'] ? 'btn-outline-danger' : 'btn-outline-success' ?> rounded-3"
                                onclick="toggleUser(<?= $user['id'] ?>, this)">
                            <?= $user['is_active'] ? 'Suspend' : 'Activate' ?>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pager['pages'] > 1): ?>
<nav class="d-flex justify-content-center">
    <ul class="pagination gap-1">
        <?php for ($p = 1; $p <= $pager['pages']; $p++): ?>
        <li class="page-item <?= $p === $pager['current'] ? 'active' : '' ?>">
            <a class="page-link rounded-3" href="?role=<?= $role ?>&page=<?= $p ?>"><?= $p ?></a>
        </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<script>
function toggleUser(userId, btn) {
    axios.post(`<?= Helper::baseUrl('admin/users') ?>/${userId}/toggle`, {})
    .then(res => {
        if (res.data.success) {
            const isActive = res.data.is_active;
            btn.className   = `btn btn-sm ${isActive ? 'btn-outline-danger' : 'btn-outline-success'} rounded-3`;
            btn.textContent = isActive ? 'Suspend' : 'Activate';
            const badge = document.querySelector(`.status-badge-${userId}`);
            if (badge) {
                badge.className   = `status-badge-${userId} badge rounded-pill bg-${isActive ? 'success' : 'secondary'}`;
                badge.textContent = isActive ? 'Active' : 'Suspended';
            }
        }
    });
}
</script>
