<?php use App\Helpers\Helper; ?>
<div class="container py-5" style="max-width:860px;">
    <h2 class="fw-bold mb-5"><i class="bi bi-wallet2 me-2"></i>My Wallet</h2>

    <!-- Balance cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 rounded-4 p-4 text-white" style="background:linear-gradient(135deg,#1e3a5f,#2d6a9f);">
                <div class="small opacity-75 mb-1">AVAILABLE BALANCE</div>
                <div class="display-6 fw-black text-warning"><?= Helper::formatCurrency((float)$wallet['balance']) ?></div>
                <button class="btn btn-warning mt-3 fw-semibold rounded-3 btn-sm" disabled>
                    <i class="bi bi-arrow-up me-1"></i>Withdraw (Coming Soon)
                </button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="small text-muted mb-1">PENDING (Escrow)</div>
                <div class="fs-3 fw-black text-warning"><?= Helper::formatCurrency((float)$wallet['pending_balance']) ?></div>
                <div class="text-muted small mt-1">Released when buyers confirm delivery</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="small text-muted mb-1">TOTAL EARNED</div>
                <div class="fs-3 fw-black text-success"><?= Helper::formatCurrency((float)$wallet['total_earned']) ?></div>
                <div class="text-muted small mt-1">All time earnings</div>
            </div>
        </div>
    </div>

    <!-- Transaction history -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-0 py-4 px-4">
            <h5 class="fw-bold mb-0">Transaction History</h5>
        </div>
        <?php if (empty($transactions)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-receipt d-block fs-2 mb-2 opacity-25"></i>
            No transactions yet.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-semibold">DATE</th>
                        <th class="py-3 text-muted small fw-semibold">DESCRIPTION</th>
                        <th class="py-3 text-muted small fw-semibold">ORDER</th>
                        <th class="py-3 text-muted small fw-semibold">AMOUNT</th>
                        <th class="py-3 text-muted small fw-semibold">TYPE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $txn):
                        $typeColors = ['credit'=>'success','debit'=>'danger','hold'=>'warning','release'=>'primary','refund'=>'info'];
                        $col = $typeColors[$txn['type']] ?? 'secondary';
                    ?>
                    <tr>
                        <td class="ps-4 py-3 text-muted small"><?= date('M j, Y', strtotime($txn['created_at'])) ?></td>
                        <td class="py-3"><?= htmlspecialchars($txn['description']) ?></td>
                        <td class="py-3">
                            <?php if ($txn['order_id']): ?>
                            <a href="<?= Helper::baseUrl('orders/' . $txn['order_id']) ?>" class="text-primary text-decoration-none small">
                                #<?= $txn['order_id'] ?>
                            </a>
                            <?php else: ?>
                            <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 fw-bold <?= in_array($txn['type'], ['credit','release']) ? 'text-success' : 'text-danger' ?>">
                            <?= in_array($txn['type'], ['credit','release']) ? '+' : '-' ?><?= Helper::formatCurrency($txn['amount']) ?>
                        </td>
                        <td class="py-3">
                            <span class="badge bg-<?= $col ?> rounded-pill text-capitalize"><?= $txn['type'] ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
