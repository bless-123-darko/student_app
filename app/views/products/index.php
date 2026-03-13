<?php use App\Helpers\Helper; ?>
<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar filters -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top:80px;">
                <h6 class="fw-bold mb-4"><i class="bi bi-funnel me-2"></i>Filters</h6>
                <form method="GET" action="<?= Helper::baseUrl('products') ?>" id="filterForm">

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-muted">SEARCH</label>
                        <input type="text" name="q" class="form-control rounded-3"
                               placeholder="Search products..." value="<?= htmlspecialchars($filters['search']) ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-muted">CATEGORY</label>
                        <div class="d-flex flex-column gap-2">
                            <a href="<?= Helper::baseUrl('products') ?>"
                               class="text-decoration-none small <?= empty($filters['category']) ? 'fw-bold text-primary' : 'text-muted' ?>">
                                <i class="bi bi-grid me-1"></i>All Categories
                            </a>
                            <?php foreach ($categories as $cat): ?>
                            <a href="?category=<?= urlencode($cat['category']) ?>"
                               class="text-decoration-none small <?= $filters['category'] === $cat['category'] ? 'fw-bold text-primary' : 'text-muted' ?>">
                                <i class="bi bi-tag me-1"></i><?= htmlspecialchars(ucfirst($cat['category'])) ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-muted">PRICE RANGE</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control form-control-sm"
                                       placeholder="Min ₦" value="<?= htmlspecialchars($filters['min_price'] ?? '') ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control form-control-sm"
                                       placeholder="Max ₦" value="<?= htmlspecialchars($filters['max_price'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold">Apply Filters</button>
                    <a href="<?= Helper::baseUrl('products') ?>" class="btn btn-outline-secondary w-100 rounded-3 mt-2 small">Clear All</a>
                </form>
            </div>
        </div>

        <!-- Products grid -->
        <div class="col-lg-9">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold mb-0">
                        <?= empty($filters['category']) ? 'All Products' : ucfirst($filters['category']) ?>
                    </h4>
                    <span class="text-muted small"><?= $pager['total'] ?> products found</span>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <span class="text-muted small">Sort:</span>
                    <select class="form-select form-select-sm w-auto rounded-3">
                        <option>Newest</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Most Popular</option>
                    </select>
                </div>
            </div>

            <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="bi bi-search fs-1 text-muted opacity-50 d-block mb-3"></i>
                <h5 class="text-muted">No products found</h5>
                <p class="text-muted small">Try different filters or search terms</p>
                <a href="<?= Helper::baseUrl('products') ?>" class="btn btn-primary rounded-pill">View All Products</a>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                <?php include BASE_PATH . '/app/views/products/_card.php'; ?>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pager['pages'] > 1): ?>
            <nav class="mt-5 d-flex justify-content-center">
                <ul class="pagination pagination-sm gap-1">
                    <?php if ($pager['has_prev']): ?>
                    <li class="page-item">
                        <a class="page-link rounded-3" href="?<?= http_build_query(array_merge($filters, ['page' => $pager['prev']])) ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php for ($p = max(1, $pager['current'] - 2); $p <= min($pager['pages'], $pager['current'] + 2); $p++): ?>
                    <li class="page-item <?= $p === $pager['current'] ? 'active' : '' ?>">
                        <a class="page-link rounded-3" href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                    <?php endfor; ?>
                    <?php if ($pager['has_next']): ?>
                    <li class="page-item">
                        <a class="page-link rounded-3" href="?<?= http_build_query(array_merge($filters, ['page' => $pager['next']])) ?>">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
