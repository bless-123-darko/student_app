<?php
use App\Helpers\Helper;

if (session_status() === PHP_SESSION_NONE) session_start();
$old = $_SESSION['auth_old'] ?? [];
unset($_SESSION['auth_old']);
?>
<div class="min-vh-100 d-flex align-items-center py-5" style="background:linear-gradient(135deg,#f0f4ff,#e8f4fd);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <a href="<?= Helper::baseUrl() ?>" class="text-decoration-none">
                        <h2 class="fw-black" style="color:#1e3a5f;"><i class="bi bi-shop me-2 text-warning"></i>UniMarket</h2>
                    </a>
                    <p class="text-muted">Sign in to your account</p>
                </div>

                <div class="card border-0 shadow-lg rounded-4 p-4">
                    <form method="POST" action="<?= Helper::baseUrl('login') ?>" id="loginForm">
                        <input type="hidden" name="_token" value="<?= $csrf ?>">

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small">EMAIL ADDRESS</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 ps-0"
                                       placeholder="you@university.edu.ng"
                                       value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                                       required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label class="form-label fw-semibold text-muted small">PASSWORD</label>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" id="passwordInput"
                                       class="form-control border-start-0 border-end-0 ps-0"
                                       placeholder="Your password" required>
                                <button class="btn btn-light border border-start-0" type="button"
                                        onclick="togglePassword()">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3" id="loginBtn">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <span class="text-muted small">Don't have an account?</span>
                        <a href="<?= Helper::baseUrl('register') ?>" class="fw-semibold text-decoration-none ms-1">Register</a>
                    </div>
                </div>

                <!-- Demo credentials -->
                <div class="card border-0 bg-light rounded-3 p-3 mt-3">
                    <p class="fw-semibold small mb-2 text-muted"><i class="bi bi-info-circle me-1"></i>Demo Credentials</p>
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-sm btn-outline-secondary rounded-pill"
                                onclick="fillDemo('admin@unimarket.com','password')">Admin</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
function fillDemo(email, password) {
    document.querySelector('input[name="email"]').value    = email;
    document.querySelector('input[name="password"]').value = password;
}
</script>
