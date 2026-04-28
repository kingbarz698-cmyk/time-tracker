/* calendar.js */
async function openDayModal(date) {
    const modal   = document.getElementById('modalDay');
    const title   = document.getElementById('modalDayTitle');
    const content = document.getElementById('modalDayContent');
    const link    = document.getElementById('dayScheduleLink');

    const formatted = new Date(date + 'T00:00:00').toLocaleDateString('id-ID', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    });

    title.textContent = formatted;
    content.innerHTML = '<div style="text-align:center;padding:20px;color:var(--text-muted)">Memuat...</div>';
    link.href = `?page=schedule&date=${date}`;

    TMS.modal.open('modalDay');

    try {
        const res  = await fetch(`?page=calendar&action=day&date=${date}`);
        const data = await res.json();

        if (!data.success || data.data.length === 0) {
            content.innerHTML = `
                <div style="text-align:center;padding:24px;color:var(--text-muted)">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 10px;opacity:0.3"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <p style="font-size:0.85rem">Tidak ada jadwal di tanggal ini</p>
                </div>`;
            return;
        }

        const items = data.data.map(s => `
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid var(--border-subtle)">
                <div style="width:8px;height:8px;border-radius:50%;background:${s.color};margin-top:5px;flex-shrink:0"></div>
                <div style="flex:1">
                    <div style="font-weight:500;color:var(--text-primary)">${escHtml(s.title)}</div>
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:3px">
                        ${s.start_time.substring(0,5)} – ${s.end_time.substring(0,5)}
                        ${s.location ? ` &middot; ${escHtml(s.location)}` : ''}
                    </div>
                </div>
                <span class="cat-badge cat-${s.category_name}">${s.category_label}</span>
            </div>
        `).join('');

        content.innerHTML = `<div style="max-height:360px;overflow-y:auto">${items}</div>`;
    } catch {
        content.innerHTML = '<div style="color:var(--red);padding:16px;font-size:0.85rem">Gagal memuat jadwal.</div>';
    }
}

function escHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
