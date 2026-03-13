<?php use App\Helpers\Helper; ?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">All Orders</h5>
        <p class="text-muted small mb-0">Platform-wide order management</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php foreach ([''=>'All','pending'=>'Pending','paid'=>'Paid','in_progress'=>'In Progress','delivered'=>'Delivered','disputed'=>'Disputed','refunded'=>'Refunded'] as $s => $label): ?>
        <a href="?status=<?= $s ?>"
           class="btn btn-sm <?= $status === $s ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-3 fw-semibold">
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
                    <th class="ps-4 py-3 text-muted small fw-semibold">ORDER</th>
                    <th class="py-3 text-muted small fw-semibold">BUYER</th>
                    <th class="py-3 text-muted small fw-semibold">SELLER</th>
                    <th class="py-3 text-muted small fw-semibold">AMOUNT</th>
                    <th class="py-3 text-muted small fw-semibold">STATUS</th>
                    <th class="py-3 text-muted small fw-semibold">ESCROW</th>
                    <th class="py-3 text-muted small fw-semibold">DATE</th>
                    <th class="py-3 text-muted small fw-semibold">ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="text-center py-5 text-muted">No orders found.</td></tr>
                <?php else: ?>
                <?php foreach ($orders as $order):
                    $sc  = ['pending'=>'secondary','paid'=>'primary','in_progress'=>'info','delivered'=>'success','disputed'=>'danger','refunded'=>'warning'];
                    $ec  = ['held'=>'warning text-dark','released'=>'success','frozen'=>'danger','refunded'=>'warning text-dark'];
                    $c   = $sc[$order['status']] ?? 'secondary';
                    $ec2 = $ec[$order['escrow_status']] ?? 'secondary';
                ?>
                <tr>
                    <td class="ps-4 py-3">
                        <a href="<?= Helper::baseUrl('orders/'.$order['id']) ?>"
                           class="fw-semibold text-primary text-decoration-none">#<?= $order['id'] ?></a>
                    </td>
                    <td class="py-3 small"><?= htmlspecialchars($order['buyer_name']) ?></td>
                    <td class="py-3 small"><?= htmlspecialchars($order['seller_name']) ?></td>
                    <td class="py-3 fw-semibold"><?= Helper::formatCurrency($order['total_amount']) ?></td>
                    <td class="py-3">
                        <span class="badge bg-<?= $c ?> rounded-pill text-capitalize">
                            <?= str_replace('_',' ',$order['status']) ?>
                        </span>
                    </td>
                    <td class="py-3">
                        <?php if ($order['escrow_status'] !== 'none'): ?>
                        <span class="badge bg-<?= $ec2 ?> rounded-pill text-capitalize">
                            <?= $order['escrow_status'] ?>
                        </span>
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 text-muted small"><?= Helper::timeAgo($order['created_at']) ?></td>
                    <td class="py-3">
                        <a href="<?= Helper::baseUrl('orders/'.$order['id']) ?>"
                           class="btn btn-sm btn-outline-secondary rounded-3">View</a>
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
            <a class="page-link rounded-3" href="?status=<?= $status ?>&page=<?= $p ?>"><?= $p ?></a>
        </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>
