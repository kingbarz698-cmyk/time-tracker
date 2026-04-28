/* tasks.js */
let editingTaskId = null;

function openAddTask() {
    editingTaskId = null;
    document.getElementById('modalTaskTitle').textContent = 'Tambah Task';
    document.getElementById('formTask').reset();
    document.getElementById('taskId').value = '';
    TMS.modal.open('modalTask');
}

async function editTask(id) {
    const res  = await fetch(`?page=tasks&action=get&id=${id}`);
    const data = await res.json();
    if (!data.success) return TMS.toast(data.message, 'error');

    const t = data.data;
    editingTaskId = id;

    document.getElementById('modalTaskTitle').textContent = 'Edit Task';
    document.getElementById('taskId').value        = id;
    document.getElementById('taskTitle').value     = t.title;
    document.getElementById('taskDesc').value      = t.description || '';
    document.getElementById('taskCategory').value  = t.category_id;
    document.getElementById('taskPriority').value  = t.priority;
    document.getElementById('taskStatus').value    = t.status;

    if (t.deadline) {
        const dt = t.deadline.replace(' ', 'T').substring(0, 16);
        document.getElementById('taskDeadline').value = dt;
    } else {
        document.getElementById('taskDeadline').value = '';
    }

    TMS.modal.open('modalTask');
}

async function saveTask() {
    const form = document.getElementById('formTask');
    const data = Object.fromEntries(new FormData(form));

    if (!data.title) return TMS.toast('Judul task wajib diisi.', 'error');

    const action = editingTaskId ? 'update' : 'store';
    const res    = await TMS.post(`?page=tasks&action=${action}`, data);

    if (res.success) {
        TMS.modal.close('modalTask');
        TMS.toast(res.message);
        setTimeout(() => location.reload(), 600);
    } else {
        TMS.toast(res.message, 'error');
    }
}

async function deleteTask(id) {
    TMS.confirmDelete('Hapus task ini?', async () => {
        const res = await TMS.post('?page=tasks&action=delete', { id });
        if (res.success) {
            document.getElementById(`task-row-${id}`)?.remove();
            TMS.toast(res.message);
        } else {
            TMS.toast(res.message, 'error');
        }
    });
}

async function changeTaskStatus(id, status) {
    const res = await TMS.post('?page=tasks&action=status', { id, status });
    if (res.success) {
        TMS.toast('Status diperbarui');
        const row = document.getElementById(`task-row-${id}`);
        if (row) {
            const check = row.querySelector('.task-check');
            if (check) {
                check.dataset.status = status;
                if (status === 'done') {
                    check.classList.add('checked');
                    check.querySelector('svg').style.display = 'block';
                    row.querySelector('[style*="font-weight"]').style.textDecoration = 'line-through';
                } else {
                    check.classList.remove('checked');
                    check.querySelector('svg').style.display = 'none';
                    row.querySelector('[style*="line-through"]') &&
                        (row.querySelector('[style*="line-through"]').style.textDecoration = '');
                }
            }
        }
    } else {
        TMS.toast(res.message, 'error');
    }
}

async function toggleTask(el) {
    const id      = el.dataset.id;
    const current = el.dataset.status;
    const newStat = current === 'done' ? 'pending' : 'done';
    await changeTaskStatus(id, newStat);
    const sel = el.closest('tr')?.querySelector('.status-select');
    if (sel) sel.value = newStat;
}
