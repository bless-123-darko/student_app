/* ============================================================
   UniMarket – Global JS
   ============================================================ */

// ── Toast notification ─────────────────────────────────────
function showToast(message, type = 'success') {
    let container = document.querySelector('.um-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'um-toast-container';
        document.body.appendChild(container);
    }
    const toast = document.createElement('div');
    toast.className = `um-toast ${type}`;
    const icons = { success: '✓', error: '✕', warning: '⚠' };
    toast.innerHTML = `<span style="margin-right:8px;font-weight:700;">${icons[type] || '•'}</span>${message}`;
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.animation = 'slideIn .3s ease reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// ── Add to cart ────────────────────────────────────────────
function addToCart(productId, name, qty = 1) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
        || document.getElementById('csrfToken')?.value
        || '';

    axios.post('/Student App/public/cart/add', {
        product_id: productId,
        quantity:   qty,
        _token:     csrfToken,
    }).then(res => {
        if (res.data.success) {
            showToast(res.data.message || `"${name}" added to cart!`, 'success');
            // Update badge
            const badge = document.getElementById('cart-badge');
            if (badge) {
                badge.textContent = res.data.cart_count;
                badge.style.display = 'inline';
            } else {
                const cartLink = document.querySelector('a[href*="/cart"]');
                if (cartLink) {
                    const newBadge = document.createElement('span');
                    newBadge.id = 'cart-badge';
                    newBadge.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark';
                    newBadge.textContent = res.data.cart_count;
                    cartLink.style.position = 'relative';
                    cartLink.appendChild(newBadge);
                }
            }
        } else {
            showToast(res.data.message || 'Could not add to cart.', 'error');
        }
    }).catch(() => showToast('Please log in to add items to cart.', 'warning'));
}

// ── Delegate add-to-cart button clicks ─────────────────────
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.add-to-cart');
    if (!btn) return;
    const id   = btn.dataset.id;
    const name = btn.dataset.name;
    if (!id) return;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    addToCart(id, name);
    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cart-plus me-1"></i>Add';
    }, 1200);
});

// ── Axios defaults ─────────────────────────────────────────
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept']           = 'application/json';

// Automatically attach CSRF token from meta tag to every Axios request
const _csrfMeta = document.querySelector('meta[name="csrf-token"]');
if (_csrfMeta) {
    const _csrfToken = _csrfMeta.getAttribute('content');
    axios.defaults.headers.common['X-CSRF-TOKEN'] = _csrfToken;

    // Also make it available globally for inline scripts that use document.getElementById('csrfToken')
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('input[id="csrfToken"]').forEach(function (el) {
            el.value = _csrfToken;
        });
    });
}

// ── Auto-dismiss flash alerts ──────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });
});

// ── Confirm delete forms ────────────────────────────────────
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form.dataset.confirm) {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    }
});

// ── Mobile search toggle ────────────────────────────────────
const searchInput = document.querySelector('input[name="q"]');
if (searchInput) {
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') e.target.closest('form').submit();
    });
}
