<?php use App\Helpers\Helper; ?>
<div class="container py-5" style="max-width:760px;">
    <div class="d-flex align-items-center gap-3 mb-5">
        <a href="<?= Helper::baseUrl('seller/products') ?>" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="fw-bold mb-0"><?= $title ?></h2>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-5">
        <form method="POST"
              action="<?= !empty($product['id']) ? Helper::baseUrl('seller/products/' . $product['id'] . '/update') : Helper::baseUrl('seller/products/store') ?>"
              enctype="multipart/form-data">
            <input type="hidden" name="_token" value="<?= $csrf ?>">

            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label fw-semibold text-muted small">PRODUCT TITLE *</label>
                    <input type="text" name="title" class="form-control rounded-3"
                           placeholder="e.g. Jollof Rice (Large Portion)" required
                           value="<?= htmlspecialchars($product['title'] ?? '') ?>">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold text-muted small">DESCRIPTION</label>
                    <textarea name="description" class="form-control rounded-3" rows="4"
                              placeholder="Describe your product in detail..."><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted small">PRICE (₦) *</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">₦</span>
                        <input type="number" name="price" class="form-control rounded-end-3"
                               step="0.01" min="0" required
                               value="<?= $product['price'] ?? '' ?>" placeholder="0.00">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted small">STOCK QUANTITY *</label>
                    <input type="number" name="stock" class="form-control rounded-3"
                           min="0" required value="<?= $product['stock'] ?? 0 ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted small">CATEGORY</label>
                    <select name="category" class="form-select rounded-3">
                        <option value="">Select category</option>
                        <?php
                        $categories = ['food', 'fashion', 'tech', 'services', 'beauty', 'books', 'art', 'crafts', 'other'];
                        foreach ($categories as $cat):
                        ?>
                        <option value="<?= $cat ?>" <?= ($product['category'] ?? '') === $cat ? 'selected' : '' ?>>
                            <?= ucfirst($cat) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Existing images -->
                <?php if (!empty($product['images'])): ?>
                <div class="col-12">
                    <label class="form-label fw-semibold text-muted small">CURRENT IMAGES</label>
                    <div class="d-flex flex-wrap gap-3">
                        <?php foreach ($product['images'] as $img): ?>
                        <div class="rounded-3 overflow-hidden" style="width:80px;height:80px;">
                            <img src="<?= Helper::baseUrl('uploads/products/' . $img) ?>"
                                 class="w-100 h-100 object-fit-cover" alt="">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="col-12">
                    <label class="form-label fw-semibold text-muted small">
                        <?= !empty($product['id']) ? 'ADD MORE IMAGES' : 'PRODUCT IMAGES' ?>
                    </label>
                    <input type="file" name="images[]" class="form-control rounded-3"
                           multiple accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-text">Upload up to 5 images. First image is the main display.</div>
                </div>

                <?php if (!empty($product['id'])): ?>
                <div class="col-12">
                    <label class="form-label fw-semibold text-muted small">STATUS</label>
                    <select name="is_active" class="form-select rounded-3" style="width:auto;">
                        <option value="1" <?= ($product['is_active'] ?? 1) ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= !($product['is_active'] ?? 1) ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <?php endif; ?>

                <div class="col-12 d-flex gap-3 pt-2">
                    <button type="submit" class="btn btn-primary fw-bold px-5 rounded-3">
                        <i class="bi bi-check-circle me-2"></i><?= !empty($product['id']) ? 'Update Product' : 'Add Product' ?>
                    </button>
                    <a href="<?= Helper::baseUrl('seller/products') ?>" class="btn btn-outline-secondary rounded-3">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
