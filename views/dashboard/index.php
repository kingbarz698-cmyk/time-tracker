<?php
$pageTitle = 'Dashboard';
$extraJs   = ['dashboard.js'];
require __DIR__ . '/../partials/header.php';
?>

<meta name="csrf-token" content="<?= csrf_token() ?>">

<!-- Stat Cards -->
<div class="dash-stats">
    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div class="stat-icon" style="background:var(--blue-dim);color:var(--blue)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <span class="stat-sub"><?= date('d M') ?></span>
        </div>
        <div>
            <div class="stat-label">Jadwal Hari Ini</div>
            <div class="stat-value"><?= count($todaySchedules) ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div class="stat-icon" style="background:var(--green-dim);color:var(--green)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
        </div>
        <div>
            <div class="stat-label">Jam Kerja Hari Ini</div>
            <div class="stat-value"><?= format_duration($todayWorkSeconds) ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div class="stat-icon" style="background:var(--accent-dim);color:var(--accent)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
        </div>
        <div>
            <div class="stat-label">Task Pending</div>
            <div class="stat-value"><?= $taskCounts['pending'] + $taskCounts['in_progress'] ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div class="stat-icon" style="background:var(--amber-dim);color:var(--amber)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
        </div>
        <div>
            <div class="stat-label">Produktivitas</div>
            <div class="stat-value"><?= $productivityPct ?>%</div>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="width:<?= $productivityPct ?>%;background:var(--amber)"></div>
        </div>
    </div>
</div>

<!-- Active Timer Banner -->
<?php if ($activeTimer): ?>
<div class="alert" style="background:var(--accent-dim);border-color:rgba(108,140,255,0.3);color:var(--accent);margin-bottom:20px;justify-content:space-between">
    <div style="display:flex;align-items:center;gap:10px">
        <span style="width:8px;height:8px;border-radius:50%;background:var(--accent);animation:pulse 1.5s infinite"></span>
        <strong>Timer Berjalan:</strong>
        <?= sanitize($activeTimer['activity']) ?>
        <span class="cat-badge cat-<?= $activeTimer['category_name'] ?>"><?= $activeTimer['category_label'] ?></span>
    </div>
    <a href="?page=tracker" class="btn btn-sm" style="background:var(--accent);color:white">Lihat Timer</a>
</div>
<style>@keyframes pulse{0%,100%{opacity:1}50%{opacity:0.4}}</style>
<?php endif; ?>

<div class="dash-grid">
    <!-- Today's Schedule -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Jadwal Hari Ini</span>
            <div style="display:flex;gap:8px;align-items:center">
                <span style="font-size:0.75rem;color:var(--text-muted)"><?= format_date(date('Y-m-d'), 'l, d M Y') ?></span>
                <a href="?page=schedule" class="btn btn-sm btn-secondary">Semua</a>
            </div>
        </div>
        <div class="card-body" style="padding:8px 20px">
            <?php if (empty($todaySchedules)): ?>
                <div class="empty-state" style="padding:32px 0">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <h3>Tidak ada jadwal</h3>
                    <p>Hari ini bebas! Mau tambah jadwal?</p>
                </div>
            <?php else: ?>
                <?php foreach ($todaySchedules as $s): ?>
                <div class="timeline-item">
                    <div class="timeline-time">
                        <?= format_time($s['start_time']) ?><br>
                        <span style="font-size:0.68rem">— <?= format_time($s['end_time']) ?></span>
                    </div>
                    <div class="timeline-dot" style="background:<?= sanitize($s['color']) ?>"></div>
                    <div class="timeline-content">
                        <div class="timeline-title"><?= sanitize($s['title']) ?></div>
                        <div class="timeline-meta">
                            <span class="cat-badge cat-<?= $s['category_name'] ?>"><?= $s['category_label'] ?></span>
                            <?php if ($s['location']): ?>
                                <span>· <?= sanitize($s['location']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="card-footer">
            <a href="?page=schedule&action=add" class="btn btn-primary btn-sm" onclick="TMS.modal.open('modalAddSchedule');return false">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Jadwal
            </a>
        </div>
    </div>

    <!-- Pending Tasks -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Tasks Prioritas</span>
            <a href="?page=tasks" class="btn btn-sm btn-secondary">Semua</a>
        </div>
        <div class="card-body" style="padding:8px 20px">
            <?php if (empty($pendingTasks)): ?>
                <div class="empty-state" style="padding:32px 0">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    <h3>Semua task selesai!</h3>
                    <p>Kerja bagus 🎉</p>
                </div>
            <?php else: ?>
                <?php foreach ($pendingTasks as $t): ?>
                <div class="task-item">
                    <div class="task-check <?= $t['status'] === 'done' ? 'checked' : '' ?>"
                         data-id="<?= $t['id'] ?>"
                         data-status="<?= $t['status'] ?>"
                         onclick="toggleTaskStatus(this)">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" style="display:<?= $t['status'] === 'done' ? 'block' : 'none' ?>"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="task-body">
                        <div class="task-title <?= $t['status'] === 'done' ? 'done' : '' ?>"><?= sanitize($t['title']) ?></div>
                        <div class="task-meta">
                            <?= priority_badge($t['priority']) ?>
                            <span class="cat-badge cat-<?= $t['category_name'] ?>"><?= $t['category_label'] ?></span>
                            <?php if ($t['deadline']): ?>
                                <span><?= format_date($t['deadline'], 'd M') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary btn-sm" onclick="TMS.modal.open('modalDashTask')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Task
            </button>
        </div>
    </div>
</div>

<!-- Bottom Row: Upcoming & Productivity -->
<div class="dash-grid-3">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Jadwal Mendatang</span>
            <a href="?page=calendar" class="btn btn-sm btn-secondary">Kalender</a>
        </div>
        <div class="card-body" style="padding:8px 20px">
            <?php if (empty($upcomingScheds)): ?>
                <div class="empty-state" style="padding:24px 0">
                    <p>Tidak ada jadwal mendatang</p>
                </div>
            <?php else: ?>
                <?php foreach ($upcomingScheds as $s): ?>
                <div class="timeline-item">
                    <div class="timeline-time">
                        <?= format_date($s['date'], 'd M') ?><br>
                        <span style="font-size:0.68rem"><?= format_time($s['start_time']) ?></span>
                    </div>
                    <div class="timeline-dot" style="background:<?= sanitize($s['color']) ?>"></div>
                    <div class="timeline-content">
                        <div class="timeline-title"><?= sanitize($s['title']) ?></div>
                        <div class="timeline-meta">
                            <span class="cat-badge cat-<?= $s['category_name'] ?>"><?= $s['category_label'] ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px">
        <!-- Task stats -->
        <div class="card">
            <div class="card-header"><span class="card-title">Status Tasks</span></div>
            <div class="card-body">
                <?php
                $totalT = array_sum($taskCounts);
                $items  = [
                    ['label' => 'Pending',     'count' => $taskCounts['pending'],     'color' => 'var(--text-muted)'],
                    ['label' => 'In Progress', 'count' => $taskCounts['in_progress'], 'color' => 'var(--blue)'],
                    ['label' => 'Selesai',     'count' => $taskCounts['done'],        'color' => 'var(--green)'],
                ];
                foreach ($items as $item):
                    $pct = $totalT > 0 ? round(($item['count'] / $totalT) * 100) : 0;
                ?>
                <div style="margin-bottom:14px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:5px">
                        <span style="font-size:0.78rem;color:var(--text-secondary)"><?= $item['label'] ?></span>
                        <span style="font-size:0.78rem;color:var(--text-muted)"><?= $item['count'] ?></span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:<?= $pct ?>%;background:<?= $item['color'] ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Today time breakdown -->
        <div class="card">
            <div class="card-header"><span class="card-title">Waktu Hari Ini</span></div>
            <div class="card-body">
                <?php if (empty($todayTimeLogs)): ?>
                    <div style="text-align:center;padding:12px 0;font-size:0.8rem;color:var(--text-muted)">
                        Belum ada sesi waktu<br>
                        <a href="?page=tracker" style="color:var(--accent);margin-top:6px;display:inline-block">Start Timer →</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($todayTimeLogs as $log): ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
                        <div style="display:flex;align-items:center;gap:8px">
                            <span style="width:8px;height:8px;border-radius:50%;background:<?= sanitize($log['color']) ?>;flex-shrink:0"></span>
                            <span style="font-size:0.82rem;color:var(--text-secondary)"><?= sanitize($log['label']) ?></span>
                        </div>
                        <span style="font-size:0.82rem;font-weight:600;color:var(--text-primary);font-family:var(--font-display)"><?= format_duration((int)$log['total_seconds']) ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Add Schedule Modal -->
<div class="modal" id="modalAddSchedule">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">Tambah Jadwal</span>
            <button class="modal-close" data-modal-close="modalAddSchedule">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="formAddSchedule">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <div class="form-group">
                    <label>Judul Jadwal</label>
                    <input type="text" name="title" placeholder="Contoh: Kuliah Pemrograman Web" required>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= sanitize($cat['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Jam Mulai</label>
                        <input type="time" name="start_time" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Selesai</label>
                        <input type="time" name="end_time" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Lokasi / Link</label>
                    <input type="text" name="location" placeholder="Gedung A / https://meet.google.com/...">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-modal-close="modalAddSchedule">Batal</button>
            <button class="btn btn-primary" onclick="submitSchedule()">Simpan Jadwal</button>
        </div>
    </div>
</div>

<!-- Full Task Modal (identik dengan halaman Tasks) -->
<div class="modal" id="modalDashTask">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">Tambah Task Baru</span>
            <button class="modal-close" data-modal-close="modalDashTask">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="formDashTask">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <div class="form-group">
                    <label>Judul Task <span style="color:var(--red)">*</span></label>
                    <input type="text" name="title" id="dashTaskTitle" placeholder="Apa yang harus dikerjakan?" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" id="dashTaskDesc" rows="2" placeholder="Detail, referensi, atau catatan tambahan..."></textarea>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id" id="dashTaskCategory">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= sanitize($cat['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Prioritas</label>
                        <select name="priority" id="dashTaskPriority">
                            <option value="high">Tinggi</option>
                            <option value="medium" selected>Sedang</option>
                            <option value="low">Rendah</option>
                        </select>
                    </div>
                </div>
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="datetime-local" name="deadline" id="dashTaskDeadline">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="dashTaskStatus">
                            <option value="pending" selected>Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="done">Selesai</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-modal-close="modalDashTask">Batal</button>
            <button class="btn btn-primary" onclick="saveDashTask()">Simpan Task</button>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
