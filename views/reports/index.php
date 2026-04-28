<?php
$pageTitle = 'Laporan & Analitik';
$extraJs   = ['reports.js'];
require __DIR__ . '/../partials/header.php';

$monthNames = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

// Build weekly chart data
$weekDates = [];
$weekData  = ['kuliah' => [], 'kerja' => [], 'pribadi' => []];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-{$i} days"));
    $weekDates[] = date('D d/m', strtotime($d));
    $weekData['kuliah'][]  = 0;
    $weekData['kerja'][]   = 0;
    $weekData['pribadi'][] = 0;
}

foreach ($weeklyStats as $stat) {
    $dayLabel = date('D d/m', strtotime($stat['log_date']));
    $idx      = array_search($dayLabel, $weekDates);
    if ($idx !== false) {
        $cat = $stat['category_name'];
        if (isset($weekData[$cat][$idx])) {
            $weekData[$cat][$idx] = round($stat['total_seconds'] / 3600, 2);
        }
    }
}

// Monthly totals
$monthlyTotal = 0;
foreach ($monthlyStats as $ms) $monthlyTotal += (int)$ms['total_seconds'];

$totalTasks = array_sum($taskCounts);
$taskDone   = $taskCounts['done'] ?? 0;
$prodPct    = $totalTasks > 0 ? round(($taskDone / $totalTasks) * 100) : 0;
?>

<div class="page-header">
    <div class="page-header-left">
        <h2>Laporan</h2>
        <p>Analisis penggunaan waktu dan produktivitas kamu</p>
    </div>
    <form method="GET" style="display:flex;gap:8px;align-items:center">
        <input type="hidden" name="page" value="reports">
        <select name="month" style="width:auto" onchange="this.form.submit()">
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?= $m ?>" <?= $m == $month ? 'selected' : '' ?>><?= $monthNames[$m] ?></option>
            <?php endfor; ?>
        </select>
        <select name="year" style="width:auto" onchange="this.form.submit()">
            <?php for ($y = date('Y') - 1; $y <= date('Y') + 1; $y++): ?>
                <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
    </form>
</div>

<!-- Top Summary Stats -->
<div class="dash-stats" style="margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--blue-dim);color:var(--blue)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <div class="stat-label">Total Waktu Bulan Ini</div>
            <div class="stat-value"><?= format_duration($monthlyTotal) ?></div>
        </div>
    </div>

    <?php foreach ($monthlyStats as $ms): ?>
    <div class="stat-card">
        <div class="stat-icon" style="background:<?= sanitize($ms['color']) ?>22;color:<?= sanitize($ms['color']) ?>">
            <?php if ($ms['category_name'] === 'kuliah'): ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            <?php elseif ($ms['category_name'] === 'kerja'): ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            <?php else: ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <?php endif; ?>
        </div>
        <div>
            <div class="stat-label"><?= sanitize($ms['label']) ?> – <?= $monthNames[$month] ?></div>
            <div class="stat-value" style="font-size:1.3rem"><?= format_duration((int)$ms['total_seconds']) ?></div>
            <div class="stat-sub"><?= $ms['session_count'] ?> sesi</div>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="stat-card">
        <div class="stat-icon" style="background:var(--amber-dim);color:var(--amber)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div>
            <div class="stat-label">Produktivitas Task</div>
            <div class="stat-value"><?= $prodPct ?>%</div>
            <div class="stat-sub"><?= $taskDone ?> dari <?= $totalTasks ?> task selesai</div>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="width:<?= $prodPct ?>%;background:var(--amber)"></div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="dash-grid">
    <!-- Weekly Bar Chart -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Aktivitas 7 Hari Terakhir</span>
            <span style="font-size:0.75rem;color:var(--text-muted)">dalam jam</span>
        </div>
        <div class="card-body">
            <canvas id="weeklyChart" height="220"></canvas>
        </div>
    </div>

    <!-- Monthly Donut -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Distribusi Waktu</span>
            <span style="font-size:0.75rem;color:var(--text-muted)"><?= $monthNames[$month] ?> <?= $year ?></span>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;align-items:center;gap:20px">
            <canvas id="donutChart" width="200" height="200" style="max-width:200px"></canvas>
            <div style="width:100%">
                <?php foreach ($monthlyStats as $ms):
                    $pct = $monthlyTotal > 0 ? round(($ms['total_seconds'] / $monthlyTotal) * 100) : 0;
                ?>
                <div style="display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border-subtle)">
                    <div style="display:flex;align-items:center;gap:8px">
                        <span style="width:10px;height:10px;border-radius:50%;background:<?= sanitize($ms['color']) ?>"></span>
                        <span style="font-size:0.82rem;color:var(--text-secondary)"><?= sanitize($ms['label']) ?></span>
                    </div>
                    <div style="display:flex;gap:12px">
                        <span style="font-size:0.82rem;color:var(--text-muted)"><?= $pct ?>%</span>
                        <span style="font-size:0.82rem;font-weight:600;color:var(--text-primary);font-family:var(--font-display)"><?= format_duration((int)$ms['total_seconds']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Task Breakdown -->
<div class="card" style="margin-top:20px">
    <div class="card-header">
        <span class="card-title">Ringkasan Tasks</span>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
            <?php
            $taskItems = [
                ['label' => 'Total Tasks',  'value' => $totalTasks,            'color' => 'var(--text-primary)'],
                ['label' => 'Selesai',      'value' => $taskCounts['done'],     'color' => 'var(--green)'],
                ['label' => 'Belum Selesai','value' => $totalTasks - $taskDone, 'color' => 'var(--amber)'],
            ];
            foreach ($taskItems as $ti): ?>
            <div style="text-align:center;padding:16px;background:var(--bg-elevated);border-radius:var(--radius-md)">
                <div style="font-family:var(--font-display);font-size:2rem;font-weight:800;color:<?= $ti['color'] ?>"><?= $ti['value'] ?></div>
                <div style="font-size:0.78rem;color:var(--text-muted);margin-top:4px"><?= $ti['label'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
window.chartData = {
    labels: <?= json_encode($weekDates) ?>,
    kuliah:  <?= json_encode($weekData['kuliah']) ?>,
    kerja:   <?= json_encode($weekData['kerja']) ?>,
    pribadi: <?= json_encode($weekData['pribadi']) ?>,
    monthly: {
        labels: <?= json_encode(array_column($monthlyStats, 'label')) ?>,
        values: <?= json_encode(array_map(fn($r) => round($r['total_seconds']/3600, 2), $monthlyStats)) ?>,
        colors: <?= json_encode(array_column($monthlyStats, 'color')) ?>
    }
};
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
