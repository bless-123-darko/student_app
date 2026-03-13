<?php use App\Helpers\Helper; ?>
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <h2 class="fw-black mb-1">My Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($user['name']) ?></p>
        </div>
        <a href="<?= Helper::baseUrl('products') ?>" class="btn btn-primary fw-bold rounded-3 px-4">
            <i class="bi bi-grid me-2"></i>Browse Products
        </a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10">
                        <i class="bi bi-bag text-primary fs-4"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-black text-primary"><?= count($orders) ?>+</div>
                        <div class="text-muted small">Total Orders</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-success bg-opacity-10">
                        <i class="bi bi-check-circle text-success fs-4"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-black text-success">
                            <?= count(array_filter($orders, fn($o) => $o['status'] === 'delivered')) ?>
                        </div>
                        <div class="text-muted small">Delivered</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                        <i class="bi bi-bell text-warning fs-4"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-black text-warning"><?= count($notifications) ?></div>
                        <div class="text-muted small">Notifications</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 py-4 px-4 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0">Recent Orders</h5>
                    <a href="<?= Helper::baseUrl('buyer/orders') ?>" class="btn btn-sm btn-outline-primary rounded-3">View All</a>
                </div>
                <?php if (empty($orders)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-bag d-block fs-2 mb-2 opacity-25"></i>
                    <p>No orders yet. Start shopping!</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small fw-semibold">ORDER</th>
                                <th class="py-3 text-muted small fw-semibold">SELLER</th>
                                <th class="py-3 text-muted small fw-semibold">AMOUNT</th>
                                <th class="py-3 text-muted small fw-semibold">STATUS</th>
                                <th class="py-3 text-muted small fw-semibold">DATE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order):
                                $sc = ['pending'=>'secondary','paid'=>'primary','in_progress'=>'info','delivered'=>'success','disputed'=>'danger'];
                                $c  = $sc[$order['status']] ?? 'secondary';
                            ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="<?= Helper::baseUrl('orders/' . $order['id']) ?>"
                                       class="fw-semibold text-primary text-decoration-none">#<?= $order['id'] ?></a>
                                </td>
                                <td class="py-3"><?= htmlspecialchars($order['seller_name']) ?></td>
                                <td class="py-3 fw-semibold"><?= Helper::formatCurrency($order['total_amount']) ?></td>
                                <td class="py-3">
                                    <span class="badge bg-<?= $c ?> rounded-pill text-capitalize">
                                        <?= str_replace('_', ' ', $order['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 text-muted small"><?= Helper::timeAgo($order['created_at']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 py-4 px-4">
                    <h5 class="fw-bold mb-0">Notifications</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($notifications)): ?>
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-bell d-block fs-3 mb-2 opacity-25"></i>
                        No notifications yet.
                    </div>
                    <?php else: ?>
                    <?php foreach (array_slice($notifications, 0, 6) as $notif): ?>
                    <div class="d-flex gap-3 p-3 border-bottom <?= $notif['is_read'] ? '' : 'bg-light' ?>">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;background:#1e3a5f;color:#f59e0b;">
                            <i class="bi bi-bell small"></i>
                        </div>
                        <div>
                            <div class="fw-semibold small"><?= htmlspecialchars($notif['title']) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars(Helper::truncate($notif['message'], 60)) ?></div>
                            <div class="text-muted" style="font-size:11px;"><?= Helper::timeAgo($notif['created_at']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
