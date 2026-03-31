<?php use App\Helpers\Helper; ?>
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">Message Sellers</h5>
        <p class="text-muted small mb-0">Send an alert to all sellers or message them individually.</p>
    </div>
</div>

<!-- Broadcast to all sellers -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-megaphone me-2 text-primary"></i>Send message to all sellers</h6>
        <p class="text-muted small mb-3">Every seller will receive this message in their chat inbox.</p>
        <form id="broadcastForm">
            <input type="hidden" name="_token" value="<?= $csrf ?>">
            <textarea name="message" class="form-control rounded-3 mb-3" rows="4" maxlength="2000"
                      placeholder="Type your message to all sellers..." required></textarea>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="text-muted small"><span id="broadcastCharCount">0</span> / 2000</span>
                <button type="submit" class="btn btn-primary fw-bold rounded-3 px-4" id="broadcastBtn">
                    <i class="bi bi-send me-1"></i>Send to all sellers
                </button>
            </div>
        </form>
    </div>
</div>

<!-- List sellers: message individually -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-chat-dots me-2 text-primary"></i>Message sellers individually</h6>
        <p class="text-muted small mb-4">Open a conversation with any seller to send them a direct message.</p>

        <?php if (empty($sellers)): ?>
        <p class="text-muted mb-0">No sellers registered yet.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Seller</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sellers as $seller): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white small"
                                     style="width:36px;height:36px;background:#1e3a5f;">
                                    <?= strtoupper(substr($seller['name'] ?? '?', 0, 1)) ?>
                                </div>
                                <?= htmlspecialchars($seller['name']) ?>
                            </div>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($seller['email']) ?></td>
                        <td>
                            <?php
                            $status = $seller['verification_status'] ?? 'pending';
                            $badge  = $status === 'approved' ? 'success' : ($status === 'rejected' ? 'danger' : 'warning');
                            ?>
                            <span class="badge bg-<?= $badge ?> rounded-pill"><?= htmlspecialchars($status) ?></span>
                        </td>
                        <td class="text-end">
                            <a href="<?= Helper::baseUrl('chat/' . (int) $seller['id']) ?>"
                               class="btn btn-sm btn-outline-primary rounded-3">
                                <i class="bi bi-chat-left-text me-1"></i>Message
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
(function() {
    var form = document.getElementById('broadcastForm');
    var ta = form.querySelector('textarea[name="message"]');
    var countEl = document.getElementById('broadcastCharCount');
    var btn = document.getElementById('broadcastBtn');

    function updateCount() {
        countEl.textContent = (ta.value || '').length;
    }
    ta.addEventListener('input', updateCount);
    updateCount();

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!ta.value.trim()) return;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Sending...';

        axios.post('<?= Helper::baseUrl('admin/messages/broadcast') ?>', {
            message: ta.value.trim(),
            _token: form.querySelector('input[name="_token"]').value
        }).then(function(res) {
            if (res.data.success) {
                showToast(res.data.message || 'Sent.', 'success');
                ta.value = '';
                updateCount();
            } else {
                showToast(res.data.error || 'Failed.', 'error');
            }
        }).catch(function(err) {
            showToast(err.response?.data?.error || 'Could not send message.', 'error');
        }).finally(function() {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send me-1"></i>Send to all sellers';
        });
    });
})();
</script>
