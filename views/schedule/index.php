<?php
$pageTitle = 'Manajemen Jadwal';
$extraJs   = ['schedule.js'];
require __DIR__ . '/../partials/header.php';
?>

<meta name="csrf-token" content="<?= csrf_token() ?>">

<div class="page-header">
    <div class="page-header-left">
        <h2>Jadwal</h2>
        <p>Kelola jadwal kuliah, kerja, dan kegiatan pribadi</p>
    </div>
    <button class="btn btn-primary" onclick="TMS.modal.open('modalSchedule')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Jadwal
    </button>
</div>

<!-- Date Navigator -->
<div class="filter-bar" style="justify-content:space-between">
    <div style="display:flex;align-items:center;gap:10px">
        <?php
        $prevDate = date('Y-m-d', strtotime($date . ' -1 day'));
        $nextDate = date('Y-m-d', strtotime($date . ' +1 day'));
        $isToday  = $date === date('Y-m-d');
        ?>
        <a href="?page=schedule&date=<?= $prevDate ?>" class="btn btn-secondary btn-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <input type="date" id="dateInput" value="<?= $date ?>" style="width:auto" onchange="location.href='?page=schedule&date='+this.value">
        <a href="?page=schedule&date=<?= $nextDate ?>" class="btn btn-secondary btn-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
        <?php if (!$isToday): ?>
            <a href="?page=schedule" class="btn btn-secondary btn-sm">Hari Ini</a>
        <?php endif; ?>
    </div>
    <div style="display:flex;gap:8px">
        <?php $cats = [
            ['id' => 1, 'name' => 'kuliah',  'label' => 'Kuliah',  'color' => 'var(--blue)'],
            ['id' => 2, 'name' => 'kerja',   'label' => 'Kerja',   'color' => 'var(--green)'],
            ['id' => 3, 'name' => 'pribadi', 'label' => 'Pribadi', 'color' => 'var(--amber)'],
        ];
        foreach ($cats as $c): ?>
            <span class="cat-badge cat-<?= $c['name'] ?>"><?= $c['label'] ?></span>
        <?php endforeach; ?>
    </div>
</div>

<!-- Schedule List -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><?= format_date($date, 'l, d F Y') ?></span>
        <span style="font-size:0.78rem;color:var(--text-muted)"><?= count($schedules) ?> jadwal</span>
    </div>

    <?php if (empty($schedules)): ?>
        <div class="empty-state">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <h3>Tidak ada jadwal untuk tanggal ini</h3>
            <p>Klik tombol "Tambah Jadwal" untuk membuat jadwal baru</p>
        </div>
    <?php else: ?>
        <div class="table-wrap table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kegiatan</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Durasi</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $s):
                        $startTs  = strtotime($s['date'] . ' ' . $s['start_time']);
                        $endTs    = strtotime($s['date'] . ' ' . $s['end_time']);
                        $duration = $endTs - $startTs;
                        $now      = time();
                        $isActive = $now >= $startTs && $now <= $endTs;
                    ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:7px">
                                <?php if ($isActive): ?>
                                    <span style="width:6px;height:6px;border-radius:50%;background:var(--green);animation:pulse 1.5s infinite;flex-shrink:0"></span>
                                <?php else: ?>
                                    <span style="width:6px;height:6px;border-radius:50%;background:<?= sanitize($s['color']) ?>;flex-shrink:0"></span>
                                <?php endif; ?>
                                <span style="font-variant-numeric:tabular-nums;font-size:0.85rem">
                                    <?= format_time($s['start_time']) ?> – <?= format_time($s['end_time']) ?>
                                </span>
                            </div>
                        </td>
                        <td>
                            <span style="font-weight:500;color:var(--text-primary)"><?= sanitize($s['title']) ?></span>
                            <?php if ($s['notes']): ?>
                                <br><small style="color:var(--text-muted)"><?= sanitize(substr($s['notes'], 0, 60)) ?><?= strlen($s['notes']) > 60 ? '...' : '' ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="cat-badge cat-<?= $s['category_name'] ?>"><?= $s['category_label'] ?></span></td>
                        <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            <?= $s['location'] ? sanitize($s['location']) : '<span style="color:var(--text-muted)">—</span>' ?>
                        </td>
                        <td style="font-variant-numeric:tabular-nums"><?= format_duration($duration) ?></td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <button class="btn btn-sm btn-secondary btn-icon" title="Edit" onclick="editSchedule(<?= $s['id'] ?>)">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                                <button class="btn btn-sm btn-danger btn-icon" title="Hapus" onclick="deleteSchedule(<?= $s['id'] ?>)">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Add/Edit Modal -->
<div class="modal" id="modalSchedule">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title" id="modalScheduleTitle">Tambah Jadwal</span>
            <button class="modal-close" data-modal-close="modalSchedule">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="formSchedule">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="id" id="scheduleId">

                <div class="form-group">
                    <label>Judul Kegiatan</label>
                    <input type="text" name="title" id="schedTitle" placeholder="Contoh: Kuliah Basis Data" required>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id" id="schedCategory">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= sanitize($cat['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="date" id="schedDate" value="<?= $date ?>" required>
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Jam Mulai</label>
                        <input type="time" name="start_time" id="schedStart" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Selesai</label>
                        <input type="time" name="end_time" id="schedEnd" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Lokasi / Link Meeting</label>
                    <input type="text" name="location" id="schedLocation" placeholder="Gedung A Lt.3 / https://zoom.us/...">
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="notes" id="schedNotes" placeholder="Bawa buku, persiapan materi, dll." rows="2"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-modal-close="modalSchedule">Batal</button>
            <button class="btn btn-primary" onclick="saveSchedule()">Simpan</button>
        </div>
    </div>
</div>

<style>@keyframes pulse{0%,100%{opacity:1}50%{opacity:0.4}}</style>

<?php require __DIR__ . '/../partials/footer.php'; ?>
