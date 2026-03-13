<?php use App\Helpers\Helper; ?>
<div class="container py-5">
    <h2 class="fw-bold mb-5"><i class="bi bi-bag me-2"></i>My Orders</h2>

    <?php if (empty($orders)): ?>
    <div class="text-center py-5 bg-light rounded-4">
        <i class="bi bi-bag display-4 text-muted opacity-25 d-block mb-3"></i>
        <h5 class="text-muted">No orders received yet</h5>
        <p class="text-muted small">Orders will appear here once customers purchase your products.</p>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-semibold">ORDER</th>
                        <th class="py-3 text-muted small fw-semibold">BUYER</th>
                        <th class="py-3 text-muted small fw-semibold">ITEMS</th>
                        <th class="py-3 text-muted small fw-semibold">AMOUNT</th>
                        <th class="py-3 text-muted small fw-semibold">STATUS</th>
                        <th class="py-3 text-muted small fw-semibold">DATE</th>
                        <th class="py-3 text-muted small fw-semibold">ACTION</th>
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
                        <td class="py-3 small"><?= htmlspecialchars($order['buyer_name']) ?></td>
                        <td class="py-3 small text-muted"><?= $order['item_count'] ?> item(s)</td>
                        <td class="py-3 fw-semibold"><?= Helper::formatCurrency($order['total_amount']) ?></td>
                        <td class="py-3">
                            <span class="badge bg-<?= $c ?> rounded-pill text-capitalize">
                                <?= str_replace('_',' ',$order['status']) ?>
                            </span>
                        </td>
                        <td class="py-3 text-muted small"><?= Helper::timeAgo($order['created_at']) ?></td>
                        <td class="py-3">
                            <a href="<?= Helper::baseUrl('orders/' . $order['id']) ?>"
                               class="btn btn-sm btn-outline-secondary rounded-3">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($pager['pages'] > 1): ?>
    <nav class="mt-4 d-flex justify-content-center">
        <ul class="pagination gap-1">
            <?php for ($p = 1; $p <= $pager['pages']; $p++): ?>
            <li class="page-item <?= $p === $pager['current'] ? 'active' : '' ?>">
                <a class="page-link rounded-3" href="?page=<?= $p ?>"><?= $p ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>
