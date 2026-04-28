/* tracker.js — v1.1 fixed */

let timerInterval  = null;
let clientStartTs  = null;

const initTimer = () => {
    const startedAtEl = document.getElementById('activeStartedAt');
    if (!startedAtEl || !startedAtEl.value) {
        return;
    }

    const serverTs = Number(startedAtEl.value);
    if (!Number.isFinite(serverTs) || serverTs <= 0) {
        const display = document.getElementById('timerDisplay');
        if (display) display.textContent = '00:00:00';
        return;
    }

    clientStartTs = serverTs;
    const display = document.getElementById('timerDisplay');

    const tick = () => {
        if (!Number.isFinite(clientStartTs) || clientStartTs <= 0) {
            display.textContent = '00:00:00';
            clearInterval(timerInterval);
            timerInterval = null;
            return;
        }

        const elapsed = Math.max(0, Math.floor((Date.now() - clientStartTs) / 1000));
        const h = Math.floor(elapsed / 3600);
        const m = Math.floor((elapsed % 3600) / 60);
        const s = elapsed % 60;
        display.textContent =
            String(h).padStart(2,'0') + ':' +
            String(m).padStart(2,'0') + ':' +
            String(s).padStart(2,'0');
    };

    tick();
    timerInterval = setInterval(tick, 1000);
};

const renderActiveTimerCard = (activity, categoryLabel, startedAtMs, timerId) => {
    const card = document.getElementById('timerCard');
    if (!card) return;

    card.classList.add('timer-running');
    const header = card.querySelector('.card-header');
    if (header && !header.querySelector('.tracker-status')) {
        const status = document.createElement('span');
        status.className = 'tracker-status';
        status.style.cssText = 'display:flex;align-items:center;gap:6px;font-size:0.75rem;color:var(--green)';
        status.innerHTML = '<span style="width:6px;height:6px;border-radius:50%;background:var(--green);animation:pulse 1.5s infinite"></span>Berjalan';
        header.appendChild(status);
    }

    const body = card.querySelector('.card-body');
    if (!body) return;

    body.innerHTML = '';

    const display = document.createElement('div');
    display.className = 'timer-display';
    display.id = 'timerDisplay';
    display.textContent = '00:00:00';
    body.appendChild(display);

    const infoWrapper = document.createElement('div');
    infoWrapper.style.margin = '14px 0';

    const activityEl = document.createElement('div');
    activityEl.style.cssText = 'font-weight:500;font-size:0.95rem;color:var(--text-primary)';
    activityEl.textContent = activity;
    infoWrapper.appendChild(activityEl);

    const badge = document.createElement('span');
    badge.className = 'cat-badge';
    badge.style.cssText = 'margin-top:6px;display:inline-flex';
    badge.textContent = categoryLabel;
    infoWrapper.appendChild(badge);
    body.appendChild(infoWrapper);

    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.id = 'activeTimerId';
    idInput.value = String(timerId);
    body.appendChild(idInput);

    const startedAtInput = document.createElement('input');
    startedAtInput.type = 'hidden';
    startedAtInput.id = 'activeStartedAt';
    startedAtInput.value = String(startedAtMs);
    body.appendChild(startedAtInput);

    const stopBtn = document.createElement('button');
    stopBtn.className = 'btn btn-danger btn-lg';
    stopBtn.style.marginTop = '8px';
    stopBtn.type = 'button';
    stopBtn.onclick = stopTimer;
    stopBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg> Stop Timer';
    body.appendChild(stopBtn);

    clientStartTs = Number(startedAtMs);
    if (!Number.isFinite(clientStartTs) || clientStartTs <= 0) {
        clientStartTs = Date.now();
    }
    
    if (timerInterval) clearInterval(timerInterval);
    const tickNow = () => {
        const now = Date.now();
        const elapsed = Math.max(0, Math.floor((now - clientStartTs) / 1000));
        const h = Math.floor(elapsed / 3600);
        const m = Math.floor((elapsed % 3600) / 60);
        const s = elapsed % 60;
        const timeStr = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
        display.textContent = timeStr;
    };
    tickNow();
    timerInterval = setInterval(tickNow, 1000);
};

async function startTimer() {
    const activity   = document.getElementById('activityInput')?.value.trim();
    const categoryId = document.getElementById('categoryInput')?.value;

    if (!activity)   return TMS.toast('Nama aktivitas wajib diisi.', 'error');
    if (!categoryId) return TMS.toast('Pilih kategori terlebih dahulu.', 'error');

    const btn = document.querySelector('[onclick="startTimer()"]');
    if (btn) btn.disabled = true;

    try {
        const res = await TMS.post('?page=tracker&action=start', { activity, category_id: categoryId });
        if (res.success) {
            const selectedOption = document.querySelector('#categoryInput option:checked');
            const categoryLabel = selectedOption ? selectedOption.textContent.trim() : 'Kategori';
            const startedAtMs = Number(res.started_at) || Date.now();
            renderActiveTimerCard(activity, categoryLabel, startedAtMs, res.id);
            TMS.toast('Timer dimulai!');
        } else {
            TMS.toast(res.message, 'error');
            if (btn) btn.disabled = false;
        }
    } catch (err) {
        console.error('Start timer error:', err);
        TMS.toast('Gagal terhubung ke server.', 'error');
        if (btn) btn.disabled = false;
    }
}

async function stopTimer() {
    const id = document.getElementById('activeTimerId')?.value;
    if (!id) {
        return TMS.toast('ID timer tidak ditemukan.', 'error');
    }

    clearInterval(timerInterval);
    timerInterval = null;

    // Hitung elapsed time dari client untuk akurasi
    const startedAtEl = document.getElementById('activeStartedAt');
    const serverTs = startedAtEl ? Number(startedAtEl.value) : null;
    const elapsedSeconds = serverTs ? Math.max(0, Math.floor((Date.now() - serverTs) / 1000)) : null;

    const btn = document.querySelector('[onclick="stopTimer()"]');
    if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }

    try {
        const payload = { id };
        if (elapsedSeconds !== null) {
            payload.elapsed_seconds = elapsedSeconds;
        }
        const res = await TMS.post('?page=tracker&action=stop', payload);
        if (res.success) {
            TMS.toast('Timer dihentikan. Durasi tersimpan.');
            location.reload();
        } else {
            TMS.toast(res.message, 'error');
            if (btn) { btn.disabled = false; btn.textContent = 'Stop Timer'; }
            initTimer();
        }
    } catch {
        TMS.toast('Gagal menghentikan timer.', 'error');
        if (btn) btn.disabled = false;
        initTimer();
    }
}

async function deleteLog(id) {
    TMS.confirmDelete('Hapus log aktivitas ini?', async () => {
        const res = await TMS.post('?page=tracker&action=delete', { id });
        if (res.success) {
            TMS.toast(res.message);
            setTimeout(() => location.reload(), 400);
        } else {
            TMS.toast(res.message, 'error');
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('activityInput')?.addEventListener('keydown', e => {
        if (e.key === 'Enter') startTimer();
    });
    initTimer();
});
