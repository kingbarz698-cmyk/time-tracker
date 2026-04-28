<?php
$pageTitle = 'Task Management';
$extraJs   = ['tasks.js'];
require __DIR__ . '/../partials/header.php';
?>

<meta name="csrf-token" content="<?= csrf_token() ?>">

<div class="page-header">
    <div class="page-header-left">
        <h2>Tasks</h2>
        <p>Kelola semua tugas kuliah, pekerjaan, dan kegiatan pribadi</p>
    </div>
    <button class="btn btn-primary" onclick="openAddTask()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Task
    </button>
</div>

<!-- Summary -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px">
    <?php
    $summaryItems = [
        ['label' => 'Pending',     'count' => $taskCounts['pending'],     'color' => 'var(--text-muted)',  'bg' => 'var(--bg-elevated)'],
        ['label' => 'In Progress', 'count' => $taskCounts['in_progress'], 'color' => 'var(--blue)',        'bg' => 'var(--blue-dim)'],
        ['label' => 'Selesai',     'count' => $taskCounts['done'],        'color' => 'var(--green)',       'bg' => 'var(--green-dim)'],
    ];
    foreach ($summaryItems as $si): ?>
    <div style="background:<?= $si['bg'] ?>;border:1px solid var(--border);border-radius:var(--radius-md);padding:14px 16px;display:flex;align-items:center;justify-content:space-between">
        <span style="font-size:0.8rem;color:var(--text-secondary)"><?= $si['label'] ?></span>
        <span style="font-family:var(--font-display);font-size:1.4rem;font-weight:700;color:<?= $si['color'] ?>"><?= $si['count'] ?></span>
    </div>
    <?php endforeach; ?>
</div>

<!-- Filters -->
<div class="filter-bar">
    <form method="GET" action="?page=tasks" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%">
        <input type="hidden" name="page" value="tasks">
        <select name="status" style="width:auto" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending"     <?= ($_GET['status'] ?? '') === 'pending'     ? 'selected' : '' ?>>Pending</option>
            <option value="in_progress" <?= ($_GET['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
            <option value="done"        <?= ($_GET['status'] ?? '') === 'done'        ? 'selected' : '' ?>>Selesai</option>
        </select>
        <select name="priority" style="width:auto" onchange="this.form.submit()">
            <option value="">Semua Prioritas</option>
            <option value="high"   <?= ($_GET['priority'] ?? '') === 'high'   ? 'selected' : '' ?>>Tinggi</option>
            <option value="medium" <?= ($_GET['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Sedang</option>
            <option value="low"    <?= ($_GET['priority'] ?? '') === 'low'    ? 'selected' : '' ?>>Rendah</option>
        </select>
        <select name="category_id" style="width:auto" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (int)($_GET['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
                    <?= sanitize($cat['label']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($_GET['status']) || !empty($_GET['priority']) || !empty($_GET['category_id'])): ?>
            <a href="?page=tasks" class="btn btn-secondary btn-sm">Reset Filter</a>
        <?php endif; ?>
    </form>
</div>

<!-- Task List -->
<div class="card">
    <?php if (empty($tasks)): ?>
        <div class="empty-state">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            <h3>Tidak ada task ditemukan</h3>
            <p>Buat task baru atau ubah filter pencarian</p>
        </div>
    <?php else: ?>
        <div class="table-wrap table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width:32px"></th>
                        <th>Task</th>
                        <th>Kategori</th>
                        <th>Prioritas</th>
                        <th class="hide-mobile">Deadline</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $t):
                        $isOverdue = $t['deadline'] && strtotime($t['deadline']) < time() && $t['status'] !== 'done';
                    ?>
                    <tr id="task-row-<?= $t['id'] ?>">
                        <td>
                            <div class="task-check <?= $t['status'] === 'done' ? 'checked' : '' ?>"
                                 data-id="<?= $t['id'] ?>"
                                 data-status="<?= $t['status'] ?>"
                                 onclick="toggleTask(this)">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" style="display:<?= $t['status'] === 'done' ? 'block' : 'none' ?>"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:500;color:var(--text-primary);<?= $t['status'] === 'done' ? 'text-decoration:line-through;color:var(--text-muted)' : '' ?>">
                                <?= sanitize($t['title']) ?>
                            </div>
                            <?php if ($t['description']): ?>
                                <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px"><?= sanitize(substr($t['description'], 0, 70)) ?><?= strlen($t['description']) > 70 ? '...' : '' ?></div>
                            <?php endif; ?>
                        </td>
                        <td><span class="cat-badge cat-<?= $t['category_name'] ?>"><?= $t['category_label'] ?></span></td>
                        <td><?= priority_badge($t['priority']) ?></td>
                        <td class="hide-mobile">
                            <?php if ($t['deadline']): ?>
                                <span style="font-size:0.82rem;color:<?= $isOverdue ? 'var(--red)' : 'var(--text-secondary)' ?>">
                                    <?= format_date($t['deadline'], 'd M Y') ?>
                                    <?php if ($isOverdue): ?><br><small>Terlambat!</small><?php endif; ?>
                                </span>
                            <?php else: ?>
                                <span style="color:var(--text-muted)">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <select class="status-select" style="width:auto;font-size:0.78rem;padding:4px 24px 4px 8px"
                                    onchange="changeTaskStatus(<?= $t['id'] ?>, this.value)">
                                <option value="pending"     <?= $t['status'] === 'pending'     ? 'selected' : '' ?>>Pending</option>
                                <option value="in_progress" <?= $t['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="done"        <?= $t['status'] === 'done'        ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <button class="btn btn-sm btn-secondary btn-icon" onclick="editTask(<?= $t['id'] ?>)">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </button>
                                <button class="btn btn-sm btn-danger btn-icon" onclick="deleteTask(<?= $t['id'] ?>)">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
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

<!-- Add/Edit Task Modal -->
<div class="modal" id="modalTask">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title" id="modalTaskTitle">Tambah Task</span>
            <button class="modal-close" data-modal-close="modalTask">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="formTask">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="id" id="taskId">

                <div class="form-group">
                    <label>Judul Task</label>
                    <input type="text" name="title" id="taskTitle" placeholder="Apa yang harus dikerjakan?" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" id="taskDesc" placeholder="Detail pekerjaan, referensi, catatan..." rows="3"></textarea>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id" id="taskCategory">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= sanitize($cat['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Prioritas</label>
                        <select name="priority" id="taskPriority">
                            <option value="high">Tinggi</option>
                            <option value="medium" selected>Sedang</option>
                            <option value="low">Rendah</option>
                        </select>
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="datetime-local" name="deadline" id="taskDeadline">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="taskStatus">
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="done">Selesai</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-modal-close="modalTask">Batal</button>
            <button class="btn btn-primary" onclick="saveTask()">Simpan Task</button>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
