<?php use App\Helpers\Helper; ?>
<div class="min-vh-100 d-flex align-items-center py-5" style="background:linear-gradient(135deg,#f0f4ff,#e8f4fd);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="text-center mb-4">
                    <a href="<?= Helper::baseUrl() ?>" class="text-decoration-none">
                        <h2 class="fw-black" style="color:#1e3a5f;"><i class="bi bi-shop me-2 text-warning"></i>UniMarket</h2>
                    </a>
                    <p class="text-muted">Create your account and join the campus marketplace</p>
                </div>

                <!-- Role Toggle -->
                <div class="d-flex gap-2 mb-4 p-1 bg-white rounded-3 shadow-sm">
                    <label class="flex-1 text-center py-2 rounded-2 cursor-pointer role-btn active-role" id="buyerLabel"
                           style="cursor:pointer;background:#1e3a5f;color:white;transition:.2s;">
                        <input type="radio" name="roleToggle" value="buyer" class="d-none" checked>
                        <i class="bi bi-person me-1"></i>I want to Buy
                    </label>
                    <label class="flex-1 text-center py-2 rounded-2 cursor-pointer role-btn" id="sellerLabel"
                           style="cursor:pointer;color:#6b7280;transition:.2s;">
                        <input type="radio" name="roleToggle" value="seller" class="d-none">
                        <i class="bi bi-shop me-1"></i>I want to Sell
                    </label>
                </div>

                <div class="card border-0 shadow-lg rounded-4 p-4">
                    <form method="POST" action="<?= Helper::baseUrl('register') ?>"
                          enctype="multipart/form-data" id="registerForm">
                        <input type="hidden" name="_token" value="<?= $csrf ?>">
                        <input type="hidden" name="role" id="roleInput" value="buyer">

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold text-muted small">FULL NAME</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                    <input type="text" name="name" class="form-control border-start-0 ps-0"
                                           placeholder="Your full name" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold text-muted small">EMAIL ADDRESS</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control border-start-0 ps-0"
                                           placeholder="your.name@university.edu.ng" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">PASSWORD</label>
                                <input type="password" name="password" class="form-control"
                                       placeholder="Min. 8 characters" required minlength="8">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">CONFIRM PASSWORD</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                       placeholder="Repeat password" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">PHONE (optional)</label>
                                <input type="tel" name="phone" class="form-control" placeholder="+234 ...">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">UNIVERSITY</label>
                                <select name="university_id" class="form-select">
                                    <option value="">Select university</option>
                                    <?php foreach ($universities as $uni): ?>
                                    <option value="<?= $uni['id'] ?>"><?= htmlspecialchars($uni['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Seller-only fields -->
                            <div class="col-12 seller-field d-none">
                                <div class="rounded-3 p-3 border border-warning bg-warning bg-opacity-10">
                                    <div class="fw-semibold mb-2"><i class="bi bi-info-circle me-1"></i>Seller Verification Required</div>
                                    <p class="small text-muted mb-3">Upload your valid student ID for admin verification. You'll be able to sell once approved.</p>
                                    <label class="form-label fw-semibold text-muted small">STUDENT ID DOCUMENT</label>
                                    <input type="file" name="student_id_document" class="form-control"
                                           accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="form-text">Accepted: PDF, JPG, PNG (max 5MB)</div>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3">
                                    <i class="bi bi-person-plus me-2"></i>Create Account
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <span class="text-muted small">Already have an account?</span>
                        <a href="<?= Helper::baseUrl('login') ?>" class="fw-semibold text-decoration-none ms-1">Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="roleToggle"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.getElementById('roleInput').value = this.value;
        const isSeller = this.value === 'seller';
        document.querySelectorAll('.seller-field').forEach(function(el) {
            el.classList.toggle('d-none', !isSeller);
        });
        document.getElementById('sellerLabel').style.background = isSeller ? '#1e3a5f' : '';
        document.getElementById('sellerLabel').style.color      = isSeller ? 'white' : '#6b7280';
        document.getElementById('buyerLabel').style.background  = isSeller ? '' : '#1e3a5f';
        document.getElementById('buyerLabel').style.color       = isSeller ? '#6b7280' : 'white';
    });
});
document.querySelectorAll('.role-btn').forEach(function(label) {
    label.addEventListener('click', function() {
        this.querySelector('input').dispatchEvent(new Event('change'));
    });
});
</script>
