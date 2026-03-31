<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Admin') ?> | UniMarket Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="<?= \App\Helpers\Helper::baseUrl('assets/css/app.css') ?>" rel="stylesheet">
    <?php $globalCsrfToken = \App\Helpers\Helper::generateCsrfToken(); ?>
    <meta name="csrf-token" content="<?= $globalCsrfToken ?>">
    <style>
        body { font-family:'Inter',sans-serif; background:#f1f5f9; }
        .admin-sidebar {
            width: 260px; min-height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000;
            background: linear-gradient(180deg,#1e3a5f 0%,#0f2035 100%);
            display: flex; flex-direction: column; overflow-y: auto;
        }
        .admin-main { margin-left: 260px; min-height: 100vh; }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,.7); border-radius: 10px; padding: 10px 16px;
            margin-bottom: 2px; font-size: 14px; font-weight: 500; transition: .15s;
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active { background: rgba(255,255,255,.12); color: #fff; }
        .sidebar-nav .nav-link .badge { font-size: 10px; margin-left: auto; }
        .sidebar-section { font-size: 10px; text-transform: uppercase; letter-spacing: .08em;
            color: rgba(255,255,255,.35); padding: 16px 16px 6px; font-weight: 700; }
        .admin-topbar { background: #fff; border-bottom: 1px solid #e2e8f0;
            padding: 12px 28px; display: flex; align-items: center; justify-content: space-between; }
        @media(max-width:991px) {
            .admin-sidebar { transform: translateX(-100%); transition: .25s; }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
        }
    </style>
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$authUser = $_SESSION['user'] ?? null;
$currentUrl = $_SERVER['REQUEST_URI'] ?? '';

// Fetch pending counts for sidebar badges
$pendingSellerCount   = 0;
$pendingBusinessCount = 0;
$openDisputeCount     = 0;
try {
    $db = \App\Helpers\Database::getInstance();
    $pendingSellerCount   = (int) $db->query("SELECT COUNT(*) FROM users WHERE role='seller' AND verification_status='pending'")->fetchColumn();
    $pendingBusinessCount = (int) $db->query("SELECT COUNT(*) FROM businesses WHERE approved=0")->fetchColumn();
    $openDisputeCount     = (int) $db->query("SELECT COUNT(*) FROM disputes WHERE status='open'")->fetchColumn();
} catch (\Throwable $e) {}

function isActive(string $path, string $current): string {
    return str_contains($current, $path) ? 'active' : '';
}
?>

<!-- Sidebar -->
<div class="admin-sidebar" id="adminSidebar">
    <div class="p-4 border-bottom" style="border-color:rgba(255,255,255,.1)!important;">
        <a href="<?= \App\Helpers\Helper::baseUrl() ?>" class="text-decoration-none d-flex align-items-center gap-2">
            <div class="rounded-2 d-flex align-items-center justify-content-center"
                 style="width:36px;height:36px;background:#f59e0b;">
                <i class="bi bi-shop text-dark fw-bold"></i>
            </div>
            <div>
                <div class="text-white fw-bold">UniMarket</div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);">Admin Panel</div>
            </div>
        </a>
    </div>

    <nav class="sidebar-nav p-3 flex-1">
        <div class="sidebar-section">Overview</div>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/dashboard') ?>"
           class="nav-link <?= isActive('admin/dashboard', $currentUrl) ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/analytics') ?>"
           class="nav-link <?= isActive('admin/analytics', $currentUrl) ?>">
            <i class="bi bi-graph-up"></i> Analytics
        </a>

        <div class="sidebar-section mt-2">Approvals</div>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/approvals') ?>"
           class="nav-link <?= isActive('admin/approvals', $currentUrl) ?>">
            <i class="bi bi-patch-check"></i> All Approvals
            <?php if (($pendingSellerCount + $pendingBusinessCount) > 0): ?>
            <span class="badge bg-warning text-dark rounded-pill">
                <?= $pendingSellerCount + $pendingBusinessCount ?>
            </span>
            <?php endif; ?>
        </a>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/sellers/pending') ?>"
           class="nav-link <?= isActive('sellers/pending', $currentUrl) ?>">
            <i class="bi bi-person-check"></i> Seller Verifications
            <?php if ($pendingSellerCount > 0): ?>
            <span class="badge bg-danger rounded-pill"><?= $pendingSellerCount ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/businesses') ?>"
           class="nav-link <?= isActive('admin/businesses', $currentUrl) ?>">
            <i class="bi bi-shop"></i> Business Approvals
            <?php if ($pendingBusinessCount > 0): ?>
            <span class="badge bg-danger rounded-pill"><?= $pendingBusinessCount ?></span>
            <?php endif; ?>
        </a>

        <div class="sidebar-section mt-2">Management</div>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/users') ?>"
           class="nav-link <?= isActive('admin/users', $currentUrl) ?>">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/messages') ?>"
           class="nav-link <?= isActive('admin/messages', $currentUrl) ?>">
            <i class="bi bi-chat-dots"></i> Message Sellers
        </a>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/orders') ?>"
           class="nav-link <?= isActive('admin/orders', $currentUrl) ?>">
            <i class="bi bi-bag"></i> Orders
        </a>
        <a href="<?= \App\Helpers\Helper::baseUrl('admin/disputes') ?>"
           class="nav-link <?= isActive('admin/disputes', $currentUrl) ?>">
            <i class="bi bi-exclamation-triangle"></i> Disputes
            <?php if ($openDisputeCount > 0): ?>
            <span class="badge bg-danger rounded-pill"><?= $openDisputeCount ?></span>
            <?php endif; ?>
        </a>

        <div class="sidebar-section mt-2">Other</div>
        <a href="<?= \App\Helpers\Helper::baseUrl() ?>" class="nav-link" target="_blank">
            <i class="bi bi-box-arrow-up-right"></i> View Site
        </a>
        <a href="<?= \App\Helpers\Helper::baseUrl('logout') ?>" class="nav-link text-danger" style="color:#f87171!important;">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>

    <!-- Admin user info -->
    <div class="p-3 border-top" style="border-color:rgba(255,255,255,.1)!important;">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                 style="width:36px;height:36px;background:#f59e0b;color:#1e3a5f;flex-shrink:0;">
                <?= strtoupper(substr($authUser['name'] ?? 'A', 0, 1)) ?>
            </div>
            <div style="min-width:0;">
                <div class="text-white fw-semibold small text-truncate"><?= htmlspecialchars($authUser['name'] ?? '') ?></div>
                <div style="font-size:11px;color:rgba(255,255,255,.45);">Administrator</div>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="admin-main">
    <!-- Top bar -->
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h6 class="fw-bold mb-0 text-muted"><?= htmlspecialchars($title ?? 'Dashboard') ?></h6>
        </div>
        <div class="d-flex align-items-center gap-3">
            <?php if (($pendingSellerCount + $pendingBusinessCount) > 0): ?>
            <a href="<?= \App\Helpers\Helper::baseUrl('admin/approvals') ?>"
               class="btn btn-warning btn-sm fw-semibold rounded-3">
                <i class="bi bi-bell-fill me-1"></i>
                <?= $pendingSellerCount + $pendingBusinessCount ?> Pending Approval<?= ($pendingSellerCount + $pendingBusinessCount) > 1 ? 's' : '' ?>
            </a>
            <?php endif; ?>
            <span class="text-muted small"><?= date('D, M j Y') ?></span>
        </div>
    </div>

    <!-- Flash messages -->
    <?php
    $flash = null;
    if (!empty($_SESSION['flash'])) { $flash = $_SESSION['flash']; unset($_SESSION['flash']); }
    ?>
    <?php if ($flash): ?>
    <div class="mx-4 mt-3">
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show rounded-3 shadow-sm">
            <?= $flash['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Page content -->
    <div class="p-4">
        <?= $content ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="<?= \App\Helpers\Helper::baseUrl('assets/js/app.js') ?>"></script>
</body>
</html>
