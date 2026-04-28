<?php
$pageTitle = 'Kalender';
$extraJs   = ['calendar.js'];
require __DIR__ . '/../partials/header.php';

$monthNames = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$dayNames   = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];

$firstDay    = mktime(0, 0, 0, $month, 1, $year);
$startDow    = (int) date('w', $firstDay);
$daysInMonth = (int) date('t', $firstDay);

$prevMonth = $month - 1;
$prevYear  = $year;
if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }

$nextMonth = $month + 1;
$nextYear  = $year;
if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }
?>

<meta name="csrf-token" content="<?= csrf_token() ?>">

<div class="page-header">
    <div class="page-header-left">
        <h2>Kalender</h2>
        <p>Lihat semua jadwal dalam tampilan kalender</p>
    </div>
    <div style="display:flex;gap:8px">
        <a href="?page=calendar&month=<?= $prevMonth ?>&year=<?= $prevYear ?>" class="btn btn-secondary">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div style="min-width:140px;text-align:center;display:flex;align-items:center;justify-content:center">
            <span style="font-family:var(--font-display);font-weight:600;font-size:0.95rem"><?= $monthNames[$month] ?> <?= $year ?></span>
        </div>
        <a href="?page=calendar&month=<?= $nextMonth ?>&year=<?= $nextYear ?>" class="btn btn-secondary">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
        <?php if (!($month == date('n') && $year == date('Y'))): ?>
            <a href="?page=calendar" class="btn btn-secondary btn-sm">Bulan Ini</a>
        <?php endif; ?>
    </div>
</div>

<!-- Legend -->
<div style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap">
    <span class="cat-badge cat-kuliah">Kuliah</span>
    <span class="cat-badge cat-kerja">Kerja</span>
    <span class="cat-badge cat-pribadi">Pribadi</span>
</div>

<!-- Calendar Grid -->
<div class="card">
    <div class="cal-grid">
        <?php foreach ($dayNames as $day): ?>
            <div class="cal-day-header"><?= $day ?></div>
        <?php endforeach; ?>

        <?php
        $today   = date('Y-m-d');
        $cellDay = 1 - $startDow;

        for ($row = 0; $row < 6; $row++):
            $hasContent = false;
            for ($col = 0; $col < 7; $col++):
                if ($cellDay >= 1 && $cellDay <= $daysInMonth) $hasContent = true;
            endfor;
            if (!$hasContent) break;

            for ($col = 0; $col < 7; $col++):
                $isCurrentMonth = ($cellDay >= 1 && $cellDay <= $daysInMonth);
                $cellDate       = sprintf('%04d-%02d-%02d', $year, $month, $cellDay);
                $isToday        = $isCurrentMonth && $cellDate === $today;
                $dayEvents      = $isCurrentMonth ? ($schedulesMap[$cellDay] ?? []) : [];
        ?>
                <div class="cal-cell <?= !$isCurrentMonth ? 'other-month' : '' ?> <?= $isToday ? 'today' : '' ?>"
                     <?= $isCurrentMonth ? "onclick=\"openDayModal('$cellDate')\" data-date=\"$cellDate\"" : '' ?>>
                    <div class="cal-num"><?= abs($cellDay) ?></div>
                    <?php if (!empty($dayEvents)): ?>
                        <div class="cal-events">
                            <?php foreach (array_slice($dayEvents, 0, 3) as $ev): ?>
                                <div class="cal-event-pill"
                                     style="background:<?= sanitize($ev['color']) ?>22;color:<?= sanitize($ev['color']) ?>">
                                    <?= format_time($ev['start_time']) ?> <?= sanitize(substr($ev['title'], 0, 18)) ?>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($dayEvents) > 3): ?>
                                <div style="font-size:0.6rem;color:var(--text-muted);padding-left:2px">+<?= count($dayEvents) - 3 ?> lagi</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
        <?php
                $cellDay++;
            endfor;
        endfor;
        ?>
    </div>
</div>

<!-- Day Detail Modal -->
<div class="modal" id="modalDay">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title" id="modalDayTitle">Detail Jadwal</span>
            <button class="modal-close" data-modal-close="modalDay">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body" id="modalDayContent">
            <div style="text-align:center;padding:20px;color:var(--text-muted)">Memuat...</div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-modal-close="modalDay">Tutup</button>
            <a href="#" id="dayScheduleLink" class="btn btn-primary">Tambah Jadwal</a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
