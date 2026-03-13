<?php use App\Helpers\Helper; ?>
<div class="container py-5">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <h2 class="fw-black mb-1">Seller Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($user['name']) ?></p>
        </div>
        <?php if ($user['verification_status'] === 'approved'): ?>
        <a href="<?= Helper::baseUrl('seller/products/create') ?>" class="btn btn-primary fw-bold rounded-3 px-4">
            <i class="bi bi-plus-circle me-2"></i>Add Product
        </a>
        <?php endif; ?>
    </div>

    <!-- Verification Banner -->
    <?php if ($user['verification_status'] === 'pending'): ?>
    <div class="alert alert-warning border-0 rounded-4 shadow-sm p-4 mb-4 d-flex gap-3 align-items-start">
        <i class="bi bi-hourglass-split fs-3 text-warning"></i>
        <div>
            <h5 class="fw-bold mb-1">Verification Pending</h5>
            <p class="mb-0 text-muted">Your seller account is under review. You'll be notified once approved. This usually takes 24-48 hours.</p>
        </div>
    </div>
    <?php elseif ($user['verification_status'] === 'rejected'): ?>
    <div class="alert alert-danger border-0 rounded-4 shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-1">Verification Rejected</h5>
        <p class="mb-0">Your verification was rejected. Please contact support for assistance.</p>
    </div>
    <?php endif; ?>

    <!-- No business -->
    <?php if (!$business && $user['verification_status'] === 'approved'): ?>
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center mb-4">
        <i class="bi bi-shop display-4 text-muted d-block mb-3"></i>
        <h4 class="fw-bold mb-2">Set Up Your Business</h4>
        <p class="text-muted mb-4">Create your business profile to start listing products.</p>
        <a href="<?= Helper::baseUrl('seller/business/create') ?>" class="btn btn-primary rounded-3 px-4 fw-bold">
            <i class="bi bi-plus-circle me-2"></i>Create Business
        </a>
    </div>
    <?php elseif ($business): ?>

    <!-- Business info + wallet -->
    <div class="row g-4 mb-4">
        <!-- Business Card -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="rounded-3 overflow-hidden" style="width:56px;height:56px;background:#e5e7eb;flex-shrink:0;">
                        <?php if ($business['logo']): ?>
                        <img src="<?= Helper::baseUrl('uploads/products/' . $business['logo']) ?>"
                             class="w-100 h-100 object-fit-cover" alt="">
                        <?php else: ?>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center fw-bold"
                             style="background:#1e3a5f;color:#f59e0b;font-size:22px;">
                            <?= strtoupper(substr($business['business_name'], 0, 1)) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <h5 class="fw-bold mb-1"><?= htmlspecialchars($business['business_name']) ?></h5>
                        <span class="badge bg-<?= $business['approved'] ? 'success' : 'warning text-dark' ?> rounded-pill">
                            <?= $business['approved'] ? 'Approved' : 'Pending Approval' ?>
                        </span>
                    </div>
                    <a href="<?= Helper::baseUrl('seller/business/edit') ?>" class="btn btn-sm btn-outline-secondary rounded-3">
                        <i class="bi bi-pencil"></i>
                    </a>
                </div>
                <p class="text-muted small mb-3"><?= htmlspecialchars(Helper::truncate($business['description'] ?? '', 100)) ?></p>
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <div class="fw-bold fs-5"><?= $business['product_count'] ?? 0 ?></div>
                            <div class="text-muted small">Products</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <div class="fw-bold fs-5"><?= $business['order_count'] ?? 0 ?></div>
                            <div class="text-muted small">Orders</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wallet Card -->
        <div class="col-lg-7">
            <div class="card border-0 rounded-4 p-4 h-100" style="background:linear-gradient(135deg,#1e3a5f,#2d6a9f);">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="text-white">
                        <div class="small opacity-75">AVAILABLE BALANCE</div>
                        <div class="display-6 fw-black text-warning">
                            <?= Helper::formatCurrency((float)($wallet['balance'] ?? 0)) ?>
                        </div>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-10 d-flex align-items-center justify-content-center"
                         style="width:56px;height:56px;">
                        <i class="bi bi-wallet2 text-white fs-4"></i>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3 text-white">
                            <div class="small opacity-75">Pending</div>
                            <div class="fw-bold"><?= Helper::formatCurrency((float)($wallet['pending_balance'] ?? 0)) ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3 text-white">
                            <div class="small opacity-75">Total Earned</div>
                            <div class="fw-bold"><?= Helper::formatCurrency((float)($wallet['total_earned'] ?? 0)) ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <a href="<?= Helper::baseUrl('seller/wallet') ?>"
                           class="d-flex align-items-center justify-content-center bg-warning text-dark rounded-3 p-3 h-100 text-decoration-none fw-bold">
                            <i class="bi bi-arrow-up-right me-1"></i>Wallet
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-0 py-4 px-4 d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0">Recent Orders</h5>
            <a href="<?= Helper::baseUrl('seller/orders') ?>" class="btn btn-sm btn-outline-primary rounded-3">View All</a>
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
                        <th class="py-3 text-muted small fw-semibold">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">No orders yet.</td></tr>
                    <?php else: ?>
                    <?php foreach ($orders as $order):
                        $sc = ['pending'=>'secondary','paid'=>'primary','in_progress'=>'info','delivered'=>'success','disputed'=>'danger'];
                        $c = $sc[$order['status']] ?? 'secondary';
                    ?>
                    <tr>
                        <td class="ps-4 py-3 fw-semibold">
                            <a href="<?= Helper::baseUrl('orders/' . $order['id']) ?>" class="text-primary text-decoration-none">#<?= $order['id'] ?></a>
                        </td>
                        <td class="py-3"><?= htmlspecialchars($order['buyer_name']) ?></td>
                        <td class="py-3 fw-semibold"><?= Helper::formatCurrency($order['total_amount']) ?></td>
                        <td class="py-3">
                            <span class="badge bg-<?= $c ?> rounded-pill text-capitalize">
                                <?= str_replace('_',' ',$order['status']) ?>
                            </span>
                        </td>
                        <td class="py-3 text-muted small"><?= Helper::timeAgo($order['created_at']) ?></td>
                        <td class="py-3">
                            <a href="<?= Helper::baseUrl('orders/' . $order['id']) ?>" class="btn btn-sm btn-outline-secondary rounded-3">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
