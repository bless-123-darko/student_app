<?php use App\Helpers\Helper; ?>
<h5 class="fw-bold mb-4"><i class="bi bi-graph-up me-2"></i>Analytics Overview</h5>

    <div class="row g-4 mb-5">
        <?php
        $metrics = [
            ['label' => 'Total Orders',    'value' => $stats['total_orders']    ?? 0,   'icon' => 'bi-bag',         'color' => '#3b82f6'],
            ['label' => 'Total Revenue',   'value' => Helper::formatCurrency((float)($stats['total_revenue']   ?? 0)), 'icon' => 'bi-cash',   'color' => '#10b981'],
            ['label' => 'Commission Earned','value' => Helper::formatCurrency((float)($stats['total_commission']?? 0)), 'icon' => 'bi-percent','color' => '#8b5cf6'],
            ['label' => 'Held in Escrow',  'value' => Helper::formatCurrency((float)($stats['held_escrow']    ?? 0)), 'icon' => 'bi-shield-lock','color' => '#f59e0b'],
            ['label' => 'Open Disputes',   'value' => $stats['disputed_orders'] ?? 0,   'icon' => 'bi-exclamation-triangle','color' => '#ef4444'],
            ['label' => 'Total Users',     'value' => $users['total']           ?? 0,   'icon' => 'bi-people',      'color' => '#06b6d4'],
            ['label' => 'Active Sellers',  'value' => $users['sellers']         ?? 0,   'icon' => 'bi-shop',        'color' => '#ec4899'],
            ['label' => 'Buyers',          'value' => $users['buyers']          ?? 0,   'icon' => 'bi-person',      'color' => '#84cc16'],
        ];
        foreach ($metrics as $m):
        ?>
        <div class="col-lg-3 col-md-4 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="rounded-3 d-inline-flex align-items-center justify-content-center mb-3 p-2"
                     style="background:<?= $m['color'] ?>20;">
                    <i class="bi <?= $m['icon'] ?> fs-5" style="color:<?= $m['color'] ?>;"></i>
                </div>
                <div class="fw-black fs-4" style="color:<?= $m['color'] ?>;"><?= $m['value'] ?></div>
                <div class="text-muted small"><?= $m['label'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <i class="bi bi-graph-up display-3 text-muted opacity-25 d-block mb-4"></i>
        <h5 class="fw-bold mb-2">Charts Coming Soon</h5>
        <p class="text-muted">Revenue trends, top sellers, and category performance charts will be displayed here.</p>
        <p class="text-muted small">Integrate with Chart.js or ApexCharts for detailed visualizations.</p>
    </div>
