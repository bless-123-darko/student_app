<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$authUser         = $_SESSION['user'] ?? null;
$isHomePage       = !empty($isHomepage);
$headerCategories = array_slice($categories ?? [], 0, 4);
$currentSearch    = $_GET['q'] ?? '';
$currentCategory  = $_GET['category'] ?? '';
$cartCount        = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$flash            = $_SESSION['flash'] ?? null;
$userFirstName    = $authUser ? explode(' ', trim($authUser['name']))[0] : '';
$notifModel       = $authUser ? new \App\Models\Notification() : null;
$unread           = $notifModel ? $notifModel->countUnread($authUser['id']) : 0;
$notifs           = $notifModel ? $notifModel->getForUser($authUser['id'], 8) : [];

if ($flash) {
    unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'UniMarket') ?> | UniMarket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="<?= \App\Helpers\Helper::baseUrl('assets/css/app.css') ?>" rel="stylesheet">
<?php $globalCsrfToken = \App\Helpers\Helper::generateCsrfToken(); ?>
    <meta name="csrf-token" content="<?= $globalCsrfToken ?>">

    <script>
        tailwind.config = {
            corePlugins: { preflight: false },
            prefix: 'tw-',
        }
    </script>
</head>
<body class="um-body<?= $isHomePage ? ' um-homepage' : '' ?>" style="font-family:'Inter',sans-serif;">
<header class="um-site-header sticky-top">
    <div class="um-topbar">
        <div class="container">
            <div class="um-topbar-inner">
                <a class="um-brand" href="<?= \App\Helpers\Helper::baseUrl() ?>">
                    <span class="um-brand-mark">
                        <i class="bi bi-shop-window"></i>
                    </span>
                    <span>
                        <strong>UniMarket</strong>
                        <small>Campus marketplace</small>
                    </span>
                </a>

                <div class="um-campus-tag d-none d-xl-flex">
                    <i class="bi bi-geo-alt"></i>
                    <div>
                        <span>Deliver to</span>
                        <strong>Verified students on your campus</strong>
                    </div>
                </div>

                <form class="um-header-search" action="<?= \App\Helpers\Helper::baseUrl('products') ?>" method="GET">
                    <div class="um-search-shell">
                        <?php if (!empty($headerCategories)): ?>
                        <select class="form-select um-search-select" name="category" aria-label="Browse category">
                            <option value="">All</option>
                            <?php foreach ($headerCategories as $headerCategory): ?>
                            <option value="<?= htmlspecialchars($headerCategory['category']) ?>" <?= $currentCategory === $headerCategory['category'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars(ucfirst($headerCategory['category'])) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php endif; ?>

                        <input class="form-control um-search-input" type="search" name="q"
                               placeholder="Search UniMarket" value="<?= htmlspecialchars($currentSearch) ?>">

                        <button class="btn um-search-button" type="submit" aria-label="Search UniMarket">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <div class="um-header-actions">
                    <?php if ($authUser): ?>
                    <a class="um-icon-link d-none d-md-inline-flex" href="<?= \App\Helpers\Helper::baseUrl('chat') ?>" title="Messages">
                        <i class="bi bi-chat-dots"></i>
                    </a>

                    <a class="um-icon-link position-relative" href="<?= \App\Helpers\Helper::baseUrl('cart') ?>" title="Cart">
                        <i class="bi bi-cart3"></i>
                        <?php if ($cartCount > 0): ?>
                        <span class="um-badge-counter" id="cart-badge"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>

                    <div class="dropdown">
                        <a class="um-icon-link position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                            <i class="bi bi-bell"></i>
                            <?php if ($unread > 0): ?>
                            <span class="um-badge-counter"><?= $unread ?></span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm um-dropdown-panel">
                            <?php if ($notifs): ?>
                                <?php foreach ($notifs as $n): ?>
                                <li>
                                    <a class="dropdown-item rounded-3 py-2 <?= $n['is_read'] ? '' : 'fw-semibold bg-light' ?>" href="#">
                                        <div class="small fw-bold"><?= htmlspecialchars($n['title']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($n['message']) ?></div>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                            <li><span class="dropdown-item text-muted small">No notifications yet</span></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="dropdown">
                        <a class="um-user-chip" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="um-user-avatar"><?= strtoupper(substr($authUser['name'], 0, 1)) ?></span>
                            <span class="d-none d-lg-flex flex-column text-start">
                                <small>Hello</small>
                                <strong><?= htmlspecialchars($userFirstName) ?></strong>
                            </span>
                            <i class="bi bi-chevron-down small"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm um-dropdown-panel um-dropdown-panel-sm">
                            <li><h6 class="dropdown-header"><?= htmlspecialchars($authUser['name']) ?></h6></li>
                            <li><span class="dropdown-item-text text-muted small"><?= ucfirst($authUser['role']) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item rounded-3" href="<?= \App\Helpers\Helper::baseUrl('dashboard') ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <?php if ($authUser['role'] === 'seller'): ?>
                            <li><a class="dropdown-item rounded-3" href="<?= \App\Helpers\Helper::baseUrl('seller/products') ?>"><i class="bi bi-box-seam me-2"></i>My Products</a></li>
                            <li><a class="dropdown-item rounded-3" href="<?= \App\Helpers\Helper::baseUrl('seller/wallet') ?>"><i class="bi bi-wallet2 me-2"></i>Wallet</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item rounded-3" href="<?= \App\Helpers\Helper::baseUrl('chat') ?>"><i class="bi bi-chat-dots me-2"></i>Messages</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item rounded-3 text-danger" href="<?= \App\Helpers\Helper::baseUrl('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                    <?php else: ?>
                    <a class="um-login-link" href="<?= \App\Helpers\Helper::baseUrl('login') ?>">Login</a>
                    <a class="um-header-cta" href="<?= \App\Helpers\Helper::baseUrl('register') ?>">Start Selling</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($isHomePage): ?>
    <div class="um-subnav">
        <div class="container">
            <div class="um-subnav-inner">
                <div class="um-subnav-links">
                    <a class="um-subnav-link" href="<?= \App\Helpers\Helper::baseUrl('products') ?>">
                        <i class="bi bi-list"></i>All
                    </a>
                    <a class="um-subnav-link" href="<?= \App\Helpers\Helper::baseUrl() ?>#community">
                        <i class="bi bi-people"></i>Meet Schoolmates
                    </a>
                    <a class="um-subnav-link" href="<?= \App\Helpers\Helper::baseUrl('register') ?>">
                        <i class="bi bi-shop"></i>Sell
                    </a>
                    <?php foreach ($headerCategories as $headerCategory): ?>
                    <a class="um-subnav-link" href="<?= \App\Helpers\Helper::baseUrl('products?category=' . urlencode($headerCategory['category'])) ?>">
                        <?= htmlspecialchars(ucfirst($headerCategory['category'])) ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <a class="um-subnav-link um-subnav-highlight" href="<?= \App\Helpers\Helper::baseUrl() ?>#latest-products">For You</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</header>

<?php if ($flash): ?>
<div class="container mt-4">
    <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show shadow-sm rounded-4 border-0" role="alert">
        <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'error' ? 'exclamation-triangle' : 'info-circle') ?> me-2"></i>
        <?= $flash['message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<main class="um-main-content">
    <?= $content ?>
</main>

<footer class="um-footer mt-5 py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="text-white fw-bold mb-3"><i class="bi bi-shop-window me-2"></i>UniMarket</h5>
                <p class="small mb-0">The trusted marketplace for university students to buy, sell, and grow with confidence on campus.</p>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="text-white fw-semibold mb-3">Browse</h6>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><a href="<?= \App\Helpers\Helper::baseUrl('products') ?>" class="um-footer-link">All Products</a></li>
                    <li class="mb-2"><a href="<?= \App\Helpers\Helper::baseUrl() ?>#latest-products" class="um-footer-link">Trending Picks</a></li>
                    <li><a href="<?= \App\Helpers\Helper::baseUrl() ?>#community" class="um-footer-link">Top Sellers</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="text-white fw-semibold mb-3">Sell</h6>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><a href="<?= \App\Helpers\Helper::baseUrl('register') ?>" class="um-footer-link">Start Selling</a></li>
                    <li class="mb-2"><a href="<?= \App\Helpers\Helper::baseUrl('seller/dashboard') ?>" class="um-footer-link">Seller Dashboard</a></li>
                    <li><a href="<?= \App\Helpers\Helper::baseUrl('chat') ?>" class="um-footer-link">Student Chat</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="text-white fw-semibold mb-3">Student-First Trust</h6>
                <div class="d-flex gap-3 flex-wrap">
                    <span class="badge um-footer-badge"><i class="bi bi-patch-check me-1"></i>Verified Accounts</span>
                    <span class="badge um-footer-badge"><i class="bi bi-chat-dots me-1"></i>Direct Chat</span>
                    <span class="badge um-footer-badge"><i class="bi bi-shield-check me-1"></i>Protected Checkout</span>
                </div>
            </div>
        </div>
        <hr class="my-4 um-footer-divider">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <p class="small mb-0">© <?= date('Y') ?> UniMarket. All rights reserved.</p>
            <p class="small mb-0">Built for student entrepreneurs.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="<?= \App\Helpers\Helper::baseUrl('assets/js/app.js') ?>"></script>
</body>
</html>
