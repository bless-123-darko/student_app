<?php use App\Helpers\Helper;
$authUser = $_SESSION['user'] ?? null;
?>
<div class="container py-5" style="max-width:760px;">
    <h2 class="fw-bold mb-4"><i class="bi bi-chat-dots me-2"></i>Messages</h2>

    <?php if (empty($threads)): ?>
    <div class="text-center py-5 bg-light rounded-4">
        <i class="bi bi-chat display-4 text-muted opacity-25 d-block mb-3"></i>
        <h5 class="text-muted">No conversations yet</h5>
        <p class="text-muted small">Start a conversation by messaging a seller from their product page.</p>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <?php foreach ($threads as $thread): ?>
        <a href="<?= Helper::baseUrl('chat/' . $thread['other_user_id']) ?>"
           class="text-decoration-none">
            <div class="d-flex align-items-center gap-4 p-4 border-bottom hover-thread"
                 style="transition:.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                     style="width:48px;height:48px;background:#1e3a5f;font-size:18px;">
                    <?= strtoupper(substr($thread['other_user_name'], 0, 1)) ?>
                </div>
                <div class="flex-1 min-width-0">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold <?= $thread['unread_count'] > 0 ? 'text-primary' : 'text-dark' ?>">
                            <?= htmlspecialchars($thread['other_user_name']) ?>
                        </span>
                        <span class="text-muted" style="font-size:12px;">
                            <?= $thread['last_at'] ? Helper::timeAgo($thread['last_at']) : '' ?>
                        </span>
                    </div>
                    <div class="text-muted small text-truncate">
                        <?= htmlspecialchars(Helper::truncate($thread['last_message'] ?? '', 60)) ?>
                    </div>
                </div>
                <?php if ($thread['unread_count'] > 0): ?>
                <span class="badge bg-primary rounded-pill"><?= $thread['unread_count'] ?></span>
                <?php endif; ?>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
