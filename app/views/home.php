<?php
use App\Helpers\Helper;

$categoryMeta = [
    'books'       => ['icon' => 'bi-book',        'color' => '#2563eb', 'label' => 'Textbooks'],
    'textbooks'   => ['icon' => 'bi-book',        'color' => '#2563eb', 'label' => 'Textbooks'],
    'electronics' => ['icon' => 'bi-laptop',      'color' => '#0f172a', 'label' => 'Electronics'],
    'tech'        => ['icon' => 'bi-laptop',      'color' => '#0f172a', 'label' => 'Electronics'],
    'fashion'     => ['icon' => 'bi-bag',         'color' => '#ec4899', 'label' => 'Fashion'],
    'food'        => ['icon' => 'bi-cup-hot',     'color' => '#f59e0b', 'label' => 'Food'],
    'services'    => ['icon' => 'bi-tools',       'color' => '#10b981', 'label' => 'Services'],
    'beauty'      => ['icon' => 'bi-heart',       'color' => '#ef4444', 'label' => 'Beauty'],
    'art'         => ['icon' => 'bi-palette',     'color' => '#f97316', 'label' => 'Art'],
    'crafts'      => ['icon' => 'bi-scissors',    'color' => '#06b6d4', 'label' => 'Crafts'],
];

$formatCompact = static function (int $value): string {
    if ($value >= 1000) {
        return rtrim(rtrim(number_format($value / 1000, 1), '0'), '.') . 'k';
    }

    return number_format($value);
};

$sortedCategories = $categories ?? [];
usort($sortedCategories, static fn(array $a, array $b): int => (int) ($b['total'] ?? 0) <=> (int) ($a['total'] ?? 0));

$heroCategories = array_slice($sortedCategories, 0, 4);
$topCategories  = array_slice($sortedCategories, 0, 8);

if (empty($heroCategories)) {
    $heroCategories = [
        ['category' => 'textbooks',   'total' => 0],
        ['category' => 'electronics', 'total' => 0],
        ['category' => 'fashion',     'total' => 0],
        ['category' => 'services',    'total' => 0],
    ];
}

$totalProducts = array_sum(array_map(static fn(array $category): int => (int) ($category['total'] ?? 0), $categories ?? []));
$studentTotal  = (int) ($communityStats['total'] ?? 0);
$sellerTotal   = max((int) ($communityStats['sellers'] ?? 0), (int) ($approvedBusinesses ?? 0));
$buyerTotal    = (int) ($communityStats['buyers'] ?? 0);
$steps         = [
    ['icon' => 'bi-person-plus', 'color' => '#2563eb', 'title' => 'Create your account', 'desc' => 'Join as a buyer or seller and set up your campus profile in minutes.'],
    ['icon' => 'bi-search',      'color' => '#7c3aed', 'title' => 'Browse trusted listings', 'desc' => 'Search categories, compare offers, and message students directly before you buy.'],
    ['icon' => 'bi-bag-check',   'color' => '#10b981', 'title' => 'Buy or sell with confidence', 'desc' => 'Manage orders, payments, and delivery updates from one student-first marketplace.'],
];
?>

<section class="pt-4">
    <div class="container">
        <div class="um-home-banner">
            <div class="d-flex align-items-start gap-3">
                <div class="um-home-banner-icon">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark mb-1">Find the best campus deals from verified student sellers</div>
                    <p class="text-muted small mb-0">Browse trusted listings, compare prices, and chat directly before you buy.</p>
                </div>
            </div>
            <a href="<?= Helper::baseUrl('products') ?>" class="btn um-banner-btn">
                Browse Now <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<section class="py-3">
    <div class="container">
        <div class="um-feature-strip">
            <div class="um-feature-item">
                <i class="bi bi-patch-check"></i>
                <span>Verified Student Accounts</span>
            </div>
            <div class="um-feature-item">
                <i class="bi bi-geo-alt"></i>
                <span>Meet On Campus</span>
            </div>
            <div class="um-feature-item">
                <i class="bi bi-chat-dots"></i>
                <span>Direct Student Chat</span>
            </div>
        </div>
    </div>
</section>

<section class="um-home-hero">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-xl-6">
                <span class="um-hero-badge">
                    <span class="um-hero-badge-dot"></span>
                    <?= $studentTotal > 0 ? number_format($studentTotal) . ' Active Students' : 'Verified Student Marketplace' ?>
                </span>
                <h1 class="um-hero-title">Buy &amp; Sell with <span>Your Classmates</span></h1>
                <p class="um-hero-copy">
                    The trusted marketplace for university students. Trade textbooks, electronics,
                    fashion, and more with verified classmates on your campus.
                </p>
                <div class="um-hero-actions">
                    <a href="<?= Helper::baseUrl('products') ?>" class="btn um-primary-btn">
                        <i class="bi bi-grid me-2"></i>Browse Marketplace
                    </a>
                    <a href="<?= Helper::baseUrl('register') ?>" class="btn um-secondary-btn">
                        <i class="bi bi-shop me-2"></i>Start Selling
                    </a>
                </div>

                <div class="um-hero-stats">
                    <div class="um-stat-card">
                        <strong><?= number_format($totalProducts) ?></strong>
                        <span>Live products</span>
                    </div>
                    <div class="um-stat-card">
                        <strong><?= number_format($sellerTotal) ?></strong>
                        <span>Student sellers</span>
                    </div>
                    <div class="um-stat-card">
                        <strong><?= number_format($buyerTotal) ?></strong>
                        <span>Campus buyers</span>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="um-hero-grid">
                    <?php foreach ($heroCategories as $heroCategory): ?>
                    <?php
                    $key  = strtolower($heroCategory['category']);
                    $meta = $categoryMeta[$key] ?? [
                        'icon' => 'bi-grid',
                        'color' => '#2563eb',
                        'label' => ucwords($heroCategory['category']),
                    ];
                    ?>
                    <a class="um-category-card" href="<?= Helper::baseUrl('products?category=' . urlencode($heroCategory['category'])) ?>">
                        <div class="um-category-icon" style="background:<?= $meta['color'] ?>15;color:<?= $meta['color'] ?>;">
                            <i class="bi <?= $meta['icon'] ?>"></i>
                        </div>
                        <div class="um-category-copy">
                            <h3><?= htmlspecialchars($meta['label']) ?></h3>
                            <p><?= $formatCompact((int) ($heroCategory['total'] ?? 0)) ?> items</p>
                        </div>
                        <span class="um-category-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($topCategories): ?>
<section class="pb-4">
    <div class="container">
        <div class="um-surface-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <div class="um-section-heading mb-0">
                    <span class="um-section-label">Popular Categories</span>
                    <h2>Shop what students actually need</h2>
                </div>
                <a href="<?= Helper::baseUrl('products') ?>" class="btn um-outline-blue-btn">
                    Explore All Categories
                </a>
            </div>

            <div class="um-category-pills">
                <?php foreach ($topCategories as $category): ?>
                <?php
                $key  = strtolower($category['category']);
                $meta = $categoryMeta[$key] ?? [
                    'icon' => 'bi-tag',
                    'color' => '#475569',
                    'label' => ucwords($category['category']),
                ];
                ?>
                <a class="um-pill-link" href="<?= Helper::baseUrl('products?category=' . urlencode($category['category'])) ?>">
                    <i class="bi <?= $meta['icon'] ?>" style="color:<?= $meta['color'] ?>;"></i>
                    <span><?= htmlspecialchars($meta['label']) ?></span>
                    <small><?= number_format((int) ($category['total'] ?? 0)) ?></small>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($featured): ?>
<section id="community" class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div class="um-section-heading mb-0">
                <span class="um-section-label">Seller Spotlight</span>
                <h2>Featured student businesses</h2>
                <p>Top campus entrepreneurs building trusted shops on UniMarket.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($featured as $business): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden um-business-card">
                    <div class="position-relative um-business-cover">
                        <?php if ($business['banner']): ?>
                        <img src="<?= Helper::baseUrl('uploads/products/' . $business['banner']) ?>"
                             class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($business['business_name']) ?>">
                        <?php endif; ?>
                        <?php if ($business['is_featured']): ?>
                        <span class="position-absolute top-0 end-0 m-3 badge text-dark bg-warning px-3 py-2 rounded-pill">
                            <i class="bi bi-star-fill me-1"></i>Featured
                        </span>
                        <?php endif; ?>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="rounded-4 overflow-hidden flex-shrink-0 shadow-sm um-business-logo">
                                <?php if ($business['logo']): ?>
                                <img src="<?= Helper::baseUrl('uploads/products/' . $business['logo']) ?>"
                                     class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($business['business_name']) ?>">
                                <?php else: ?>
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center fw-bold fs-5">
                                    <?= strtoupper(substr($business['business_name'], 0, 1)) ?>
                                </div>
                                <?php endif; ?>
                            </div>

                            <div class="min-width-0">
                                <h6 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($business['business_name']) ?></h6>
                                <div class="small text-muted">by <?= htmlspecialchars($business['owner_name']) ?></div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="um-meta-pill">
                                <i class="bi bi-tag me-1"></i><?= htmlspecialchars($business['category'] ?? 'General') ?>
                            </span>
                            <span class="um-meta-pill">
                                <i class="bi bi-box-seam me-1"></i><?= (int) $business['product_count'] ?> listings
                            </span>
                        </div>

                        <p class="text-muted small mb-4"><?= htmlspecialchars(Helper::truncate($business['description'] ?? '', 90)) ?></p>

                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <span class="small text-muted">
                                <i class="bi bi-patch-check me-1 text-primary"></i>Campus-approved seller
                            </span>
                            <a href="<?= Helper::baseUrl('products?business_id=' . $business['id']) ?>" class="btn um-outline-blue-btn btn-sm">
                                Visit Shop
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section id="latest-products" class="pb-5">
    <div class="container">
        <div class="um-surface-card">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <div class="um-section-heading mb-0">
                    <span class="um-section-label">Fresh Listings</span>
                    <h2>Latest products from campus sellers</h2>
                    <p>New deals, quick finds, and student offers updated in real time.</p>
                </div>
                <a href="<?= Helper::baseUrl('products') ?>" class="btn um-outline-blue-btn">
                    View All <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                <?php include BASE_PATH . '/app/views/products/_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="um-section-heading text-center mb-5">
            <span class="um-section-label">How It Works</span>
            <h2>Fast, safe, and student-first</h2>
            <p>Everything you need to buy or sell on campus with confidence.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($steps as $index => $step): ?>
            <div class="col-lg-4 col-md-6">
                <div class="um-step-card h-100">
                    <div class="um-step-icon" style="background:<?= $step['color'] ?>15;color:<?= $step['color'] ?>;">
                        <i class="bi <?= $step['icon'] ?>"></i>
                    </div>
                    <div class="small fw-bold text-primary mb-2">STEP <?= $index + 1 ?></div>
                    <h5 class="fw-bold mb-2"><?= $step['title'] ?></h5>
                    <p class="text-muted small mb-0"><?= $step['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="um-cta-panel">
            <div>
                <span class="um-section-label um-section-label-light">Start Selling</span>
                <h2>Turn your campus hustle into a real storefront.</h2>
                <p class="mb-0">Launch in minutes, reach verified buyers, and manage everything from one simple dashboard.</p>
            </div>
            <a href="<?= Helper::baseUrl('register') ?>" class="btn um-cta-btn">
                <i class="bi bi-rocket-takeoff me-2"></i>Create Free Account
            </a>
        </div>
    </div>
</section>
