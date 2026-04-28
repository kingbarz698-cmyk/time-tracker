<?php
$pageTitle = 'Time Tracker';
$extraJs   = ['tracker.js'];
require __DIR__ . '/../partials/header.php';
?>

<meta name="csrf-token" content="<?= csrf_token() ?>">

<div class="page-header">
    <div class="page-header-left">
        <h2>Time Tracker</h2>
        <p>Catat dan pantau durasi aktivitas belajar & kerja kamu</p>
    </div>
</div>

<div class="tracker-grid">

    <!-- Timer Control -->
    <div class="card <?= $activeTimer ? 'timer-running' : '' ?>" id="timerCard">
        <div class="card-header">
            <span class="card-title">Timer Aktif</span>
            <?php if ($activeTimer): ?>
                <span style="display:flex;align-items:center;gap:6px;font-size:0.75rem;color:var(--green)">
                    <span style="width:6px;height:6px;border-radius:50%;background:var(--green);animation:pulse 1.5s infinite"></span>
                    Berjalan
                </span>
            <?php endif; ?>
        </div>
        <div class="card-body" style="text-align:center;padding:32px 20px">
            <div class="timer-display" id="timerDisplay">
                <?php if ($activeTimer):
                    $elapsed = time() - strtotime($activeTimer['started_at']);
                    $h = floor($elapsed / 3600);
                    $m = floor(($elapsed % 3600) / 60);
                    $s = $elapsed % 60;
                    echo sprintf('%02d:%02d:%02d', $h, $m, $s);
                else: ?>
                    00:00:00
                <?php endif; ?>
            </div>

            <?php if ($activeTimer): ?>
                <div style="margin:14px 0">
                    <div style="font-weight:500;font-size:0.95rem;color:var(--text-primary)"><?= sanitize($activeTimer['activity']) ?></div>
                    <span class="cat-badge cat-<?= $activeTimer['category_name'] ?>" style="margin-top:6px;display:inline-flex"><?= $activeTimer['category_label'] ?></span>
                </div>
                <input type="hidden" id="activeTimerId" value="<?= (int)$activeTimer['id'] ?>">
                <?php
                    // Pastikan timestamp dalam milliseconds dari database UNIX_TIMESTAMP
                    $startedAtMs = 0;
                    if (isset($activeTimer['started_at_unix']) && $activeTimer['started_at_unix'] > 0) {
                        $startedAtMs = (int)$activeTimer['started_at_unix'] * 1000;
                    } else if (!empty($activeTimer['started_at'])) {
                        $ts = strtotime($activeTimer['started_at']);
                        if ($ts > 0) {
                            $startedAtMs = (int)($ts * 1000);
                        }
                    }
                ?>
                <input type="hidden" id="activeStartedAt" value="<?= $startedAtMs ?>">
                <button class="btn btn-danger btn-lg" onclick="stopTimer()" style="margin-top:8px">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                    Stop Timer
                </button>
            <?php else: ?>
                <p style="font-size:0.82rem;color:var(--text-muted);margin:14px 0 20px">Timer belum berjalan. Pilih aktivitas dan mulai.</p>
                <div id="startForm">
                    <div class="form-group" style="text-align:left">
                        <label>Nama Aktivitas</label>
                        <input type="text" id="activityInput" placeholder="Contoh: Belajar Pemrograman Web" style="margin-bottom:10px">
                        <label>Kategori</label>
                        <select id="categoryInput">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= sanitize($cat['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="btn btn-success btn-lg" onclick="startTimer()" style="width:100%;justify-content:center;margin-top:4px">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        Mulai Timer
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Today Stats -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Rekap Hari Ini</span>
            <span style="font-size:0.75rem;color:var(--text-muted)"><?= date('d M Y') ?></span>
        </div>
        <div class="card-body">
            <?php if (empty($todayStats)): ?>
                <div class="empty-state" style="padding:28px 0">
                    <p>Belum ada sesi hari ini</p>
                </div>
            <?php else: ?>
                <?php
                $totalSecs = array_sum(array_column($todayStats, 'total_seconds'));
                foreach ($todayStats as $stat):
                    $pct = $totalSecs > 0 ? round(($stat['total_seconds'] / $totalSecs) * 100) : 0;
                ?>
                <div style="margin-bottom:18px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;align-items:center">
                        <div style="display:flex;align-items:center;gap:8px">
                            <span style="width:10px;height:10px;border-radius:50%;background:<?= sanitize($stat['color']) ?>"></span>
                            <span style="font-size:0.85rem;color:var(--text-secondary)"><?= sanitize($stat['label']) ?></span>
                        </div>
                        <span style="font-family:var(--font-display);font-weight:600;font-size:0.9rem;color:var(--text-primary)"><?= format_duration((int)$stat['total_seconds']) ?></span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:<?= $pct ?>%;background:<?= sanitize($stat['color']) ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <div style="border-top:1px solid var(--border);padding-top:14px;display:flex;justify-content:space-between">
                    <span style="font-size:0.82rem;color:var(--text-muted)">Total Hari Ini</span>
                    <span style="font-family:var(--font-display);font-weight:700;color:var(--text-primary)"><?= format_duration($totalSecs) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Logs -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Riwayat Aktivitas</span>
        <span style="font-size:0.75rem;color:var(--text-muted)"><?= count($recentLogs) ?> sesi terakhir</span>
    </div>

    <?php if (empty($recentLogs)): ?>
        <div class="empty-state">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <h3>Belum ada riwayat</h3>
            <p>Mulai timer pertama kamu di atas</p>
        </div>
    <?php else: ?>
        <div style="padding:0 20px">
            <?php foreach ($recentLogs as $log): ?>
            <div class="log-item">
                <div class="log-dot" style="background:<?= sanitize($log['color']) ?>"></div>
                <div class="log-body">
                    <div class="log-name"><?= sanitize($log['activity']) ?></div>
                    <div class="log-meta">
                        <span class="cat-badge cat-<?= $log['category_name'] ?>"><?= $log['category_label'] ?></span>
                        &nbsp;<?= format_date($log['started_at'], 'd M') ?>,
                        <?= date('H:i', strtotime($log['started_at'])) ?> – <?= date('H:i', strtotime($log['ended_at'])) ?>
                    </div>
                </div>
                <div class="log-duration"><?= format_duration((int)$log['duration']) ?></div>
                <button class="btn btn-danger btn-icon btn-sm" style="margin-left:8px" onclick="deleteLog(<?= $log['id'] ?>)" title="Hapus">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>@keyframes pulse{0%,100%{opacity:1}50%{opacity:0.4}}</style>

<?php require __DIR__ . '/../partials/footer.php'; ?>
