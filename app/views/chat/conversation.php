<?php use App\Helpers\Helper;
$authUser = $_SESSION['user'] ?? null;
?>
<div class="container py-4" style="max-width:860px;">
    <div class="card border-0 shadow rounded-4 overflow-hidden" style="height:75vh;display:flex;flex-direction:column;">
        <!-- Chat header -->
        <div class="card-header border-0 p-4 d-flex align-items-center gap-3"
             style="background:linear-gradient(135deg,#1e3a5f,#2d6a9f);">
            <a href="<?= Helper::baseUrl('chat') ?>" class="btn btn-sm btn-light btn-light rounded-circle">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                 style="width:44px;height:44px;background:#f59e0b;flex-shrink:0;">
                <?= strtoupper(substr($otherUser['name'], 0, 1)) ?>
            </div>
            <div class="flex-1">
                <div class="fw-bold text-white"><?= htmlspecialchars($otherUser['name']) ?></div>
                <div class="small text-white opacity-75"><?= ucfirst($otherUser['role'] ?? 'User') ?></div>
            </div>
            <div class="badge bg-success rounded-pill">Online</div>
        </div>

        <!-- Messages -->
        <div id="messageContainer" class="flex-1 overflow-auto p-4 bg-light" style="flex:1;overflow-y:auto;">
            <?php if (empty($messages)): ?>
            <div class="text-center text-muted py-5">
                <i class="bi bi-chat-dots display-4 d-block mb-3 opacity-25"></i>
                <p>Start the conversation with <?= htmlspecialchars($otherUser['name']) ?>!</p>
            </div>
            <?php else: ?>
            <?php foreach ($messages as $msg): ?>
            <?php $isMe = $msg['sender_id'] == $authUser['id']; ?>
            <div class="d-flex mb-3 <?= $isMe ? 'justify-content-end' : 'justify-content-start' ?>">
                <?php if (!$isMe): ?>
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white me-2 flex-shrink-0"
                     style="width:32px;height:32px;background:#1e3a5f;font-size:12px;align-self:flex-end;">
                    <?= strtoupper(substr($msg['sender_name'], 0, 1)) ?>
                </div>
                <?php endif; ?>
                <div style="max-width:70%;">
                    <div class="rounded-4 px-4 py-3 shadow-sm"
                         style="background:<?= $isMe ? '#1e3a5f' : 'white' ?>;color:<?= $isMe ? 'white' : '#374151' ?>;">
                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                    </div>
                    <div class="small text-muted mt-1 <?= $isMe ? 'text-end' : '' ?>" style="font-size:11px;">
                        <?= Helper::timeAgo($msg['timestamp']) ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Message input -->
        <div class="card-footer border-0 bg-white p-4">
            <div class="input-group">
                <input type="text" id="messageInput" class="form-control border-0 bg-light rounded-start-4"
                       placeholder="Type a message..." style="padding:14px 20px;" autocomplete="off">
                <button class="btn btn-primary rounded-end-4 px-4 fw-semibold" id="sendBtn" onclick="sendMessage()">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="csrfToken" value="<?= $csrf ?>">
<input type="hidden" id="receiverId" value="<?= $otherUser['id'] ?>">
<input type="hidden" id="lastMsgId" value="<?= !empty($messages) ? end($messages)['id'] : 0 ?>">

<script>
const container = document.getElementById('messageContainer');
container.scrollTop = container.scrollHeight;

document.getElementById('messageInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
});

function sendMessage() {
    const input    = document.getElementById('messageInput');
    const message  = input.value.trim();
    if (!message) return;

    input.value = '';
    axios.post('<?= Helper::baseUrl('chat/send') ?>', {
        receiver_id: document.getElementById('receiverId').value,
        message:     message,
        _token:      document.getElementById('csrfToken').value
    }).then(res => {
        if (res.data.success) {
            appendMessage(res.data.message, true);
            document.getElementById('lastMsgId').value = res.data.message.id;
        }
    });
}

function appendMessage(msg, isMe) {
    const d = document.createElement('div');
    d.className = 'd-flex mb-3 ' + (isMe ? 'justify-content-end' : 'justify-content-start');
    d.innerHTML = `
        ${!isMe ? `<div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white me-2 flex-shrink-0"
            style="width:32px;height:32px;background:#1e3a5f;font-size:12px;align-self:flex-end;">
            ${msg.sender_name.charAt(0).toUpperCase()}</div>` : ''}
        <div style="max-width:70%;">
            <div class="rounded-4 px-4 py-3 shadow-sm"
                 style="background:${isMe ? '#1e3a5f' : 'white'};color:${isMe ? 'white' : '#374151'};">
                ${msg.message.replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>')}
            </div>
            <div class="small text-muted mt-1 ${isMe ? 'text-end' : ''}" style="font-size:11px;">just now</div>
        </div>
    `;
    container.appendChild(d);
    container.scrollTop = container.scrollHeight;
}

// Poll for new messages every 3 seconds
setInterval(function() {
    const afterId   = document.getElementById('lastMsgId').value;
    const otherId   = document.getElementById('receiverId').value;
    axios.get(`<?= Helper::baseUrl('chat') ?>/${otherId}/poll?after=${afterId}`)
    .then(res => {
        if (res.data.messages && res.data.messages.length > 0) {
            res.data.messages.forEach(msg => {
                appendMessage(msg, false);
                document.getElementById('lastMsgId').value = msg.id;
            });
        }
    });
}, 3000);
</script>
