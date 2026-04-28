/* schedule.js */
let editingScheduleId = null;

function resetScheduleForm() {
    editingScheduleId = null;
    document.getElementById('modalScheduleTitle').textContent = 'Tambah Jadwal';
    document.getElementById('formSchedule').reset();
    document.getElementById('scheduleId').value = '';
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('schedDate').value = today;
}

function editSchedule(id) {
    TMS.post('?page=schedule&action=get', { id }).then(res => {
        if (!res.success) return TMS.toast(res.message, 'error');

        const s = res.data;
        editingScheduleId = id;

        document.getElementById('modalScheduleTitle').textContent = 'Edit Jadwal';
        document.getElementById('scheduleId').value    = id;
        document.getElementById('schedTitle').value    = s.title;
        document.getElementById('schedCategory').value = s.category_id;
        document.getElementById('schedDate').value     = s.date;
        document.getElementById('schedStart').value    = s.start_time.substring(0, 5);
        document.getElementById('schedEnd').value      = s.end_time.substring(0, 5);
        document.getElementById('schedLocation').value = s.location || '';
        document.getElementById('schedNotes').value    = s.notes || '';

        TMS.modal.open('modalSchedule');
    }).catch(() => TMS.toast('Gagal memuat data.', 'error'));
}

// Override post for GET-like request
TMS.post = TMS.post || function() {};

async function editSchedule(id) {
    const res = await fetch(`?page=schedule&action=get&id=${id}`);
    const data = await res.json();

    if (!data.success) return TMS.toast(data.message, 'error');

    const s = data.data;
    editingScheduleId = id;

    document.getElementById('modalScheduleTitle').textContent = 'Edit Jadwal';
    document.getElementById('scheduleId').value    = id;
    document.getElementById('schedTitle').value    = s.title;
    document.getElementById('schedCategory').value = s.category_id;
    document.getElementById('schedDate').value     = s.date;
    document.getElementById('schedStart').value    = s.start_time.substring(0, 5);
    document.getElementById('schedEnd').value      = s.end_time.substring(0, 5);
    document.getElementById('schedLocation').value = s.location || '';
    document.getElementById('schedNotes').value    = s.notes || '';

    TMS.modal.open('modalSchedule');
}

async function saveSchedule() {
    const form = document.getElementById('formSchedule');
    const data = Object.fromEntries(new FormData(form));

    if (!data.title || !data.date || !data.start_time || !data.end_time) {
        return TMS.toast('Semua field wajib diisi.', 'error');
    }

    if (data.start_time >= data.end_time) {
        return TMS.toast('Jam selesai harus lebih besar dari jam mulai.', 'error');
    }

    const action = editingScheduleId ? 'update' : 'store';
    const res    = await TMS.post(`?page=schedule&action=${action}`, data);

    if (res.success) {
        TMS.modal.close('modalSchedule');
        TMS.toast(res.message);
        setTimeout(() => location.reload(), 600);
    } else {
        TMS.toast(res.message, 'error');
    }
}

async function deleteSchedule(id) {
    TMS.confirmDelete('Hapus jadwal ini?', async () => {
        const res = await TMS.post('?page=schedule&action=delete', { id });
        if (res.success) {
            TMS.toast(res.message);
            setTimeout(() => location.reload(), 500);
        } else {
            TMS.toast(res.message, 'error');
        }
    });
}

// Reset form when modal opens fresh
document.querySelector('[data-modal-close="modalSchedule"]')?.closest('.card-footer')
    ?.querySelector('.btn-primary')
    ?.addEventListener('click', resetScheduleForm);
