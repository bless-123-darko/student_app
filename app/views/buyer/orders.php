<?php use App\Helpers\Helper; ?>
<div class="container py-5">
    <h2 class="fw-bold mb-5"><i class="bi bi-bag me-2"></i>My Orders</h2>

    <?php if (empty($orders)): ?>
    <div class="text-center py-5 bg-light rounded-4">
        <i class="bi bi-bag display-4 text-muted opacity-25 d-block mb-3"></i>
        <h5 class="text-muted">No orders yet</h5>
        <a href="<?= Helper::baseUrl('products') ?>" class="btn btn-primary rounded-3 mt-3">Start Shopping</a>
    </div>
    <?php else: ?>
    <div class="d-flex flex-column gap-4">
        <?php foreach ($orders as $order):
            $statusColors = ['pending'=>'secondary','paid'=>'primary','in_progress'=>'info','delivered'=>'success','disputed'=>'danger','refunded'=>'warning'];
            $color = $statusColors[$order['status']] ?? 'secondary';
        ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 hover-card">
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                <div>
                    <a href="<?= Helper::baseUrl('orders/' . $order['id']) ?>"
                       class="h6 fw-bold text-decoration-none text-dark">Order #<?= $order['id'] ?></a>
                    <div class="text-muted small"><?= Helper::timeAgo($order['created_at']) ?></div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-<?= $color ?> rounded-pill text-capitalize px-3 py-2">
                        <?= str_replace('_', ' ', $order['status']) ?>
                    </span>
                    <span class="fw-bold text-primary"><?= Helper::formatCurrency($order['total_amount']) ?></span>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="text-muted small">
                    <i class="bi bi-shop me-1"></i><?= htmlspecialchars($order['seller_name']) ?>
                    <span class="mx-2">•</span>
                    <i class="bi bi-box-seam me-1"></i><?= $order['item_count'] ?> item(s)
                </div>
                <a href="<?= Helper::baseUrl('orders/' . $order['id']) ?>"
                   class="btn btn-sm btn-outline-primary rounded-3 px-3">View Order</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pager['pages'] > 1): ?>
    <nav class="mt-5 d-flex justify-content-center">
        <ul class="pagination gap-1">
            <?php if ($pager['has_prev']): ?>
            <li class="page-item">
                <a class="page-link rounded-3" href="?page=<?= $pager['prev'] ?>"><i class="bi bi-chevron-left"></i></a>
            </li>
            <?php endif; ?>
            <?php for ($p = 1; $p <= $pager['pages']; $p++): ?>
            <li class="page-item <?= $p === $pager['current'] ? 'active' : '' ?>">
                <a class="page-link rounded-3" href="?page=<?= $p ?>"><?= $p ?></a>
            </li>
            <?php endfor; ?>
            <?php if ($pager['has_next']): ?>
            <li class="page-item">
                <a class="page-link rounded-3" href="?page=<?= $pager['next'] ?>"><i class="bi bi-chevron-right"></i></a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>
