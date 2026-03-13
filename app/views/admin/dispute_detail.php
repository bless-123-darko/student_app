<?php use App\Helpers\Helper; ?>
<div style="max-width:900px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= Helper::baseUrl('admin/disputes') ?>" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold mb-0">Dispute #<?= $dispute['id'] ?></h2>
            <p class="text-muted mb-0">Order #<?= $dispute['order_id'] ?> — <?= Helper::formatCurrency($dispute['total_amount']) ?></p>
        </div>
        <span class="badge bg-danger rounded-pill px-3 py-2 ms-auto"><?= ucfirst($dispute['status']) ?></span>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <!-- Dispute details -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-4">Dispute Details</h5>
                <div class="mb-3">
                    <label class="small fw-semibold text-muted">RAISED BY</label>
                    <p class="mb-0"><?= htmlspecialchars($dispute['raised_by_name']) ?> (<?= htmlspecialchars($dispute['raised_by_email']) ?>)</p>
                </div>
                <div class="mb-3">
                    <label class="small fw-semibold text-muted">REASON</label>
                    <div class="bg-light rounded-3 p-3"><?= nl2br(htmlspecialchars($dispute['reason'])) ?></div>
                </div>
                <?php if ($dispute['evidence_files']): ?>
                <?php $evidence = json_decode($dispute['evidence_files'], true); ?>
                <?php if ($evidence): ?>
                <div class="mb-3">
                    <label class="small fw-semibold text-muted">EVIDENCE FILES</label>
                    <div class="d-flex flex-wrap gap-2 mt-1">
                        <?php foreach ($evidence as $file): ?>
                        <a href="<?= Helper::baseUrl('uploads/documents/' . $file) ?>"
                           target="_blank" class="btn btn-sm btn-outline-primary rounded-3">
                            <i class="bi bi-file-earmark me-1"></i>View File
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php endif; ?>
                <div>
                    <label class="small fw-semibold text-muted">SUBMITTED</label>
                    <p class="mb-0"><?= date('F j, Y g:i A', strtotime($dispute['created_at'])) ?></p>
                </div>
            </div>

            <!-- Parties -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-4">Involved Parties</h5>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <div class="small text-muted mb-1">BUYER</div>
                            <div class="fw-semibold"><?= htmlspecialchars($dispute['buyer_name']) ?></div>
                            <div class="mt-2 d-flex gap-2">
                                <a href="<?= Helper::baseUrl('chat/' . $dispute['buyer_id']) ?>"
                                   class="btn btn-sm btn-outline-primary rounded-3">
                                    <i class="bi bi-chat-dots me-1"></i>Chat
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <div class="small text-muted mb-1">SELLER</div>
                            <div class="fw-semibold"><?= htmlspecialchars($dispute['seller_name']) ?></div>
                            <div class="mt-2 d-flex gap-2">
                                <a href="<?= Helper::baseUrl('chat/' . $dispute['seller_id']) ?>"
                                   class="btn btn-sm btn-outline-primary rounded-3">
                                    <i class="bi bi-chat-dots me-1"></i>Chat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <!-- Resolution -->
            <?php if (in_array($dispute['status'], ['open', 'under_review'])): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 border-top border-warning border-3">
                <h5 class="fw-bold mb-4"><i class="bi bi-gavel me-2"></i>Resolve Dispute</h5>

                <div class="mb-4">
                    <label class="form-label fw-semibold small text-muted">RESOLUTION NOTE</label>
                    <textarea class="form-control rounded-3" id="resolutionNote" rows="4"
                              placeholder="Explain your decision..."></textarea>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div class="card border-success rounded-4 p-3" style="cursor:pointer;" onclick="selectResolution('release_to_seller')" id="sellerRes">
                        <div class="d-flex gap-2 align-items-start">
                            <input type="radio" name="resolution" value="release_to_seller" class="mt-1">
                            <div>
                                <div class="fw-bold text-success">Release to Seller</div>
                                <div class="text-muted small">Seller fulfilled their obligation. Release <?= Helper::formatCurrency($dispute['total_amount']) ?> to seller.</div>
                            </div>
                        </div>
                    </div>
                    <div class="card border-danger rounded-4 p-3" style="cursor:pointer;" onclick="selectResolution('refund_buyer')" id="buyerRes">
                        <div class="d-flex gap-2 align-items-start">
                            <input type="radio" name="resolution" value="refund_buyer" class="mt-1">
                            <div>
                                <div class="fw-bold text-danger">Refund Buyer</div>
                                <div class="text-muted small">Seller failed to deliver. Refund <?= Helper::formatCurrency($dispute['total_amount']) ?> to buyer.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary fw-bold w-100 rounded-3 mt-4 py-2" onclick="submitResolution()">
                    <i class="bi bi-gavel me-2"></i>Submit Resolution
                </button>
            </div>
            <?php elseif ($dispute['resolved_by']): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-check-circle me-2"></i>Resolved</h5>
                <p class="text-muted small mb-2"><strong>Outcome:</strong> <?= str_replace('_', ' ', $dispute['status']) ?></p>
                <p class="text-muted small mb-2"><strong>Resolved by:</strong> <?= htmlspecialchars($dispute['resolved_by_name']) ?></p>
                <?php if ($dispute['resolution_note']): ?>
                <div class="bg-light rounded-3 p-3 mt-3">
                    <p class="small mb-0"><?= nl2br(htmlspecialchars($dispute['resolution_note'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<script>
let selectedResolution = null;

function selectResolution(val) {
    selectedResolution = val;
    document.querySelectorAll('input[name="resolution"]').forEach(r => {
        r.checked = r.value === val;
    });
    document.getElementById('sellerRes').style.background = val === 'release_to_seller' ? '#f0fdf4' : '';
    document.getElementById('buyerRes').style.background  = val === 'refund_buyer' ? '#fff1f2' : '';
}

function submitResolution() {
    if (!selectedResolution) { alert('Please select a resolution.'); return; }
    const note = document.getElementById('resolutionNote').value.trim();
    if (!note) { alert('Please provide a resolution note.'); return; }

    if (!confirm('Submit this resolution? This action cannot be undone.')) return;

    axios.post(`<?= Helper::baseUrl('admin/disputes/' . $dispute['id'] . '/resolve') ?>`, {
        resolution: selectedResolution,
        note:       note,
    }).then(res => {
        if (res.data.success) { showToast('Dispute resolved!', 'success'); setTimeout(() => window.location.href = '<?= Helper::baseUrl('admin/disputes') ?>', 1500); }
        else alert(res.data.error);
    });
}
</script>
