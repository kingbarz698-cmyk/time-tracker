/* dashboard.js */
function toggleTaskStatus(el) {
    const id      = el.dataset.id;
    const current = el.dataset.status;
    const newStat = current === 'done' ? 'pending' : 'done';

    TMS.post('?page=tasks&action=status', { id, status: newStat }).then(res => {
        if (res.success) {
            el.dataset.status = newStat;
            if (newStat === 'done') {
                el.classList.add('checked');
                el.querySelector('svg').style.display = 'block';
                el.closest('.task-item').querySelector('.task-title').classList.add('done');
            } else {
                el.classList.remove('checked');
                el.querySelector('svg').style.display = 'none';
                el.closest('.task-item').querySelector('.task-title').classList.remove('done');
            }
            TMS.toast(res.message);
        } else {
            TMS.toast(res.message, 'error');
        }
    });
}

function submitSchedule() {
    const form = document.getElementById('formAddSchedule');
    const data = Object.fromEntries(new FormData(form));

    TMS.post('?page=schedule&action=store', data).then(res => {
        if (res.success) {
            TMS.modal.close('modalAddSchedule');
            TMS.toast(res.message);
            setTimeout(() => location.reload(), 800);
        } else {
            TMS.toast(res.message, 'error');
        }
    });
}


async function saveDashTask() {
    const form = document.getElementById('formDashTask');
    const data = Object.fromEntries(new FormData(form));

    if (!data.title || !data.title.trim()) {
        return TMS.toast('Judul task wajib diisi.', 'error');
    }

    const res = await TMS.post('?page=tasks&action=store', data);

    if (res.success) {
        TMS.modal.close('modalDashTask');
        TMS.toast(res.message);
        form.reset();
        // Reload halaman setelah 700ms agar data task baru muncul
        setTimeout(() => location.reload(), 700);
    } else {
        TMS.toast(res.message, 'error');
    }
}
