<?php use App\Helpers\Helper; ?>
<div class="container py-5" style="max-width:760px;">
    <div class="d-flex align-items-center gap-3 mb-5">
        <a href="<?= Helper::baseUrl('seller/dashboard') ?>" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="fw-bold mb-0"><?= $title ?></h2>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-5">
        <form method="POST"
              action="<?= isset($business) ? Helper::baseUrl('seller/business/update') : Helper::baseUrl('seller/business/store') ?>"
              enctype="multipart/form-data">
            <input type="hidden" name="_token" value="<?= $csrf ?>">

            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label fw-semibold text-muted small">BUSINESS NAME *</label>
                    <input type="text" name="business_name" class="form-control rounded-3"
                           placeholder="e.g. Mama Cooks Kitchen" required
                           value="<?= htmlspecialchars($business['business_name'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted small">CATEGORY *</label>
                    <select name="category" class="form-select rounded-3" required>
                        <option value="">Select category</option>
                        <?php foreach (['food', 'fashion', 'tech', 'services', 'beauty', 'books', 'art', 'crafts', 'other'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= ($business['category'] ?? '') === $cat ? 'selected' : '' ?>>
                            <?= ucfirst($cat) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted small">BUSINESS LOGO</label>
                    <input type="file" name="logo" class="form-control rounded-3" accept=".jpg,.jpeg,.png,.webp">
                    <?php if (!empty($business['logo'])): ?>
                    <div class="mt-2">
                        <img src="<?= Helper::baseUrl('uploads/products/' . $business['logo']) ?>"
                             class="rounded-3" style="width:64px;height:64px;object-fit:cover;" alt="">
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold text-muted small">BANNER IMAGE</label>
                    <input type="file" name="banner" class="form-control rounded-3" accept=".jpg,.jpeg,.png,.webp">
                    <?php if (!empty($business['banner'])): ?>
                    <div class="mt-2 rounded-4 overflow-hidden" style="height:80px;">
                        <img src="<?= Helper::baseUrl('uploads/products/' . $business['banner']) ?>"
                             class="w-100 h-100 object-fit-cover" alt="">
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold text-muted small">DESCRIPTION</label>
                    <textarea name="description" class="form-control rounded-3" rows="4"
                              placeholder="Tell customers about your business..."><?= htmlspecialchars($business['description'] ?? '') ?></textarea>
                </div>

                <div class="col-12 d-flex gap-3 pt-2">
                    <button type="submit" class="btn btn-primary fw-bold px-5 rounded-3">
                        <i class="bi bi-check-circle me-2"></i><?= isset($business) ? 'Update Business' : 'Submit for Approval' ?>
                    </button>
                    <a href="<?= Helper::baseUrl('seller/dashboard') ?>" class="btn btn-outline-secondary rounded-3">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
