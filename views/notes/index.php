<?php
$pageTitle = 'Catatan';
$extraJs   = ['notes.js'];
require __DIR__ . '/../partials/header.php';
?>

<meta name="csrf-token" content="<?= csrf_token() ?>">

<div class="page-header">
    <div class="page-header-left">
        <h2>Catatan</h2>
        <p>Tulis dan simpan ide, ringkasan materi, atau catatan penting</p>
    </div>
    <button class="btn btn-primary" onclick="openAddNote()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Catatan
    </button>
</div>

<!-- Search Bar -->
<form method="GET" action="" style="margin-bottom:20px">
    <input type="hidden" name="page" value="notes">
    <div style="display:flex;gap:10px">
        <div style="flex:1;position:relative">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" name="q" value="<?= sanitize($search ?? '') ?>"
                   placeholder="Cari catatan..."
                   style="padding-left:34px;width:100%">
        </div>
        <button type="submit" class="btn btn-secondary">Cari</button>
        <?php if (!empty($search)): ?>
            <a href="?page=notes" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </div>
</form>

<!-- Notes Grid -->
<?php if (empty($notes)): ?>
    <div class="empty-state" style="padding:64px 24px">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
            <polyline points="10 9 9 9 8 9"/>
        </svg>
        <h3><?= !empty($search) ? 'Catatan tidak ditemukan' : 'Belum ada catatan' ?></h3>
        <p><?= !empty($search) ? 'Coba kata kunci lain' : 'Klik "Tambah Catatan" untuk mulai menulis' ?></p>
    </div>
<?php else: ?>
    <div class="notes-grid" id="notesGrid">
        <?php foreach ($notes as $note): ?>
        <div class="note-card" id="note-<?= $note['id'] ?>" data-pinned="<?= $note['is_pinned'] ?>">
            <div class="note-color-bar" style="background:<?= sanitize($note['color']) ?>"></div>
            <div class="note-card-body">
                <div class="note-card-header">
                    <h3 class="note-title"><?= sanitize($note['title']) ?></h3>
                    <div class="note-actions">
                        <button class="btn-note-icon <?= $note['is_pinned'] ? 'pinned' : '' ?>"
                                title="<?= $note['is_pinned'] ? 'Unpin' : 'Pin' ?>"
                                onclick="togglePin(<?= $note['id'] ?>, this)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="<?= $note['is_pinned'] ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </button>
                        <button class="btn-note-icon" title="Edit" onclick="editNote(<?= $note['id'] ?>)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </button>
                        <button class="btn-note-icon danger" title="Hapus" onclick="deleteNote(<?= $note['id'] ?>)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                        </button>
                    </div>
                </div>

                <?php if ($note['content']): ?>
                <div class="note-content"><?= nl2br(sanitize($note['content'])) ?></div>
                <?php endif; ?>

                <div class="note-footer">
                    <?php if ($note['task_title']): ?>
                        <span class="note-task-link">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            <?= sanitize($note['task_title']) ?>
                        </span>
                    <?php endif; ?>
                    <span class="note-date"><?= format_date($note['updated_at'], 'd M Y, H:i') ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Add/Edit Note Modal -->
<div class="modal" id="modalNote">
    <div class="modal-box" style="max-width:560px">
        <div class="modal-header">
            <span class="modal-title" id="modalNoteTitle">Tambah Catatan</span>
            <button class="modal-close" data-modal-close="modalNote">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="formNote">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="id" id="noteId">

                <div class="form-group">
                    <label>Judul Catatan <span style="color:var(--red)">*</span></label>
                    <input type="text" name="title" id="noteTitle" placeholder="Judul singkat catatan" required>
                </div>

                <div class="form-group">
                    <label>Isi Catatan</label>
                    <textarea name="content" id="noteContent" rows="6"
                              placeholder="Tulis catatan di sini... (mendukung enter/newline)"
                              style="font-size:0.875rem;line-height:1.6"></textarea>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Warna Label</label>
                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:4px">
                            <?php
                            $noteColors = ['#6c8cff','#34d399','#fbbf24','#f87171','#a78bfa','#fb923c','#38bdf8','#f472b6'];
                            foreach ($noteColors as $clr): ?>
                            <label style="cursor:pointer;position:relative">
                                <input type="radio" name="color" value="<?= $clr ?>"
                                       style="position:absolute;opacity:0;width:0;height:0"
                                       onchange="document.getElementById('colorPreview').style.background=this.value">
                                <span style="display:block;width:22px;height:22px;border-radius:50%;background:<?= $clr ?>;border:2px solid transparent;transition:all 0.15s"
                                      class="color-swatch" data-color="<?= $clr ?>"></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div id="colorPreview" style="height:4px;border-radius:99px;margin-top:8px;background:#6c8cff;transition:background 0.2s"></div>
                    </div>

                    <div class="form-group">
                        <label>Kaitkan ke Task (opsional)</label>
                        <select name="task_id" id="noteTaskId">
                            <option value="">— Tidak ada —</option>
                            <?php foreach ($tasks as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= sanitize(substr($t['title'], 0, 40)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.85rem;color:var(--text-secondary)">
                    <input type="checkbox" name="is_pinned" id="notePinned"
                           style="width:15px;height:15px;accent-color:var(--accent)">
                    Sematkan catatan ini di atas
                </label>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-modal-close="modalNote">Batal</button>
            <button class="btn btn-primary" onclick="saveNote()">Simpan Catatan</button>
        </div>
    </div>
</div>

<style>
/* ── Notes Grid ── */
.notes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 16px;
}

.note-card {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    display: flex;
    flex-direction: column;
}

.note-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    border-color: rgba(108,140,255,0.2);
}

.note-color-bar {
    height: 4px;
    flex-shrink: 0;
}

.note-card-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
    gap: 10px;
}

.note-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
}

.note-title {
    font-family: var(--font-display);
    font-size: 0.92rem;
    font-weight: 600;
    color: var(--text-primary);
    letter-spacing: -0.01em;
    line-height: 1.3;
    flex: 1;
}

.note-actions {
    display: flex;
    gap: 2px;
    flex-shrink: 0;
    opacity: 0;
    transition: opacity 0.15s;
}

.note-card:hover .note-actions { opacity: 1; }

.btn-note-icon {
    width: 28px; height: 28px;
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
    transition: all 0.15s;
    background: none;
    border: none;
    cursor: pointer;
}

.btn-note-icon:hover { background: var(--bg-hover); color: var(--text-primary); }
.btn-note-icon.pinned { color: var(--accent); }
.btn-note-icon.danger:hover { background: var(--red-dim); color: var(--red); }

.note-content {
    font-size: 0.82rem;
    color: var(--text-secondary);
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 5;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}

.note-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid var(--border-subtle);
    flex-wrap: wrap;
}

.note-task-link {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 0.7rem;
    color: var(--accent);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 55%;
}

.note-date {
    font-size: 0.68rem;
    color: var(--text-muted);
    white-space: nowrap;
    margin-left: auto;
}

.color-swatch { cursor: pointer; }
input[type="radio"]:checked + .color-swatch {
    border-color: white !important;
    box-shadow: 0 0 0 2px var(--accent);
}

@media (max-width: 600px) {
    .notes-grid { grid-template-columns: 1fr; }
    .note-actions { opacity: 1; }
}
</style>

<?php require __DIR__ . '/../partials/footer.php'; ?>
