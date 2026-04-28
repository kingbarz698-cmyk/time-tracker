/* notes.js */
let editingNoteId = null;

function openAddNote() {
    editingNoteId = null;
    document.getElementById('modalNoteTitle').textContent = 'Tambah Catatan';
    document.getElementById('formNote').reset();
    document.getElementById('noteId').value = '';
    document.getElementById('colorPreview').style.background = '#6c8cff';
    // Default select first color
    document.querySelector('input[name="color"][value="#6c8cff"]').checked = true;
    TMS.modal.open('modalNote');
}

async function editNote(id) {
    const res  = await fetch(`?page=notes&action=get&id=${id}`);
    const data = await res.json();
    if (!data.success) return TMS.toast(data.message, 'error');

    const n = data.data;
    editingNoteId = id;

    document.getElementById('modalNoteTitle').textContent = 'Edit Catatan';
    document.getElementById('noteId').value      = id;
    document.getElementById('noteTitle').value   = n.title;
    document.getElementById('noteContent').value = n.content || '';
    document.getElementById('noteTaskId').value  = n.task_id || '';
    document.getElementById('notePinned').checked = n.is_pinned == 1;

    // Set color
    const colorInput = document.querySelector(`input[name="color"][value="${n.color}"]`);
    if (colorInput) {
        colorInput.checked = true;
        document.getElementById('colorPreview').style.background = n.color;
    }

    TMS.modal.open('modalNote');
}

async function saveNote() {
    const form = document.getElementById('formNote');
    const fd   = new FormData(form);

    if (!fd.get('title').trim()) return TMS.toast('Judul catatan wajib diisi.', 'error');

    // Pastikan color terisi
    if (!fd.get('color')) fd.set('color', '#6c8cff');

    const data = {};
    for (const [k, v] of fd.entries()) data[k] = v;

    const action = editingNoteId ? 'update' : 'store';
    const res    = await TMS.post(`?page=notes&action=${action}`, data);

    if (res.success) {
        TMS.modal.close('modalNote');
        TMS.toast(res.message);
        setTimeout(() => location.reload(), 500);
    } else {
        TMS.toast(res.message, 'error');
    }
}

async function deleteNote(id) {
    TMS.confirmDelete('Hapus catatan ini?', async () => {
        const res = await TMS.post('?page=notes&action=delete', { id });
        if (res.success) {
            const card = document.getElementById(`note-${id}`);
            card.style.transition = 'opacity 0.3s, transform 0.3s';
            card.style.opacity    = '0';
            card.style.transform  = 'scale(0.95)';
            setTimeout(() => card.remove(), 300);
            TMS.toast(res.message);
        } else {
            TMS.toast(res.message, 'error');
        }
    });
}

async function togglePin(id, btn) {
    const res = await TMS.post('?page=notes&action=pin', { id });
    if (res.success) {
        const wasPinned = btn.classList.contains('pinned');
        btn.classList.toggle('pinned');
        const svg = btn.querySelector('svg');
        svg.setAttribute('fill', wasPinned ? 'none' : 'currentColor');
        btn.title = wasPinned ? 'Pin' : 'Unpin';
        TMS.toast(wasPinned ? 'Pin dilepas' : 'Catatan disematkan');
        setTimeout(() => location.reload(), 800);
    } else {
        TMS.toast(res.message, 'error');
    }
}

// Live color preview
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[name="color"]').forEach(input => {
        input.addEventListener('change', function() {
            document.getElementById('colorPreview').style.background = this.value;
        });
    });
});
