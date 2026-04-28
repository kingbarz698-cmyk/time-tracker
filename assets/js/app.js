/* =====================================================
   TimeSync — Main JavaScript
   ===================================================== */

const TMS = (() => {
    'use strict';

    // ── Sidebar Toggle ──────────────────────────────
    const initSidebar = () => {
        const sidebar  = document.getElementById('sidebar');
        const toggle   = document.getElementById('menuToggle');
        const overlay  = document.getElementById('sidebarOverlay');
        const closeBtn = document.getElementById('sidebarClose');

        const open  = () => { sidebar.classList.add('open'); overlay.classList.add('active'); };
        const close = () => { sidebar.classList.remove('open'); overlay.classList.remove('active'); };

        toggle?.addEventListener('click', open);
        overlay?.addEventListener('click', close);
        closeBtn?.addEventListener('click', close);
    };

    // ── Live Clock ──────────────────────────────────
    const initClock = () => {
        const el = document.getElementById('currentTime');
        if (!el) return;

        const update = () => {
            const now = new Date();
            const opts = { weekday: 'short', day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' };
            el.textContent = now.toLocaleDateString('id-ID', opts);
        };

        update();
        setInterval(update, 30000);
    };

    // ── Flash Message Auto-dismiss ──────────────────
    const initFlash = () => {
        const alert = document.getElementById('flashAlert');
        if (!alert) return;
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.4s ease';
            setTimeout(() => alert.remove(), 400);
        }, 4000);
    };

    // ── Toast Notifications ─────────────────────────
    const toast = (message, type = 'success') => {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const icons = {
            success: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`,
            error:   `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`,
        };

        const el = document.createElement('div');
        el.className = `toast ${type}`;
        el.innerHTML = `${icons[type] || icons.success} <span>${message}</span>`;
        container.appendChild(el);

        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(20px)';
            el.style.transition = 'all 0.3s ease';
            setTimeout(() => el.remove(), 300);
        }, 3500);
    };

    // ── Modal System ────────────────────────────────
    const modal = {
        open(id) {
            document.getElementById(id)?.classList.add('active');
            document.getElementById('modalOverlay')?.classList.add('active');
            document.body.style.overflow = 'hidden';
        },
        close(id) {
            document.getElementById(id)?.classList.remove('active');
            document.getElementById('modalOverlay')?.classList.remove('active');
            document.body.style.overflow = '';
        },
        closeAll() {
            document.querySelectorAll('.modal.active').forEach(m => m.classList.remove('active'));
            document.getElementById('modalOverlay')?.classList.remove('active');
            document.body.style.overflow = '';
        }
    };

    // ── CSRF Token ──────────────────────────────────
    const getCsrf = () => {
        return document.querySelector('meta[name="csrf-token"]')?.content
            || window._csrf || '';
    };

    // ── AJAX POST ───────────────────────────────────
    const post = async (url, data = {}) => {
        data.csrf_token = getCsrf();
        const form = new FormData();
        for (const [k, v] of Object.entries(data)) form.append(k, v);

        const res  = await fetch(url, { method: 'POST', body: form });
        return res.json();
    };

    // ── Confirm Delete ──────────────────────────────
    const confirmDelete = (message, callback) => {
        if (confirm(message || 'Yakin ingin menghapus?')) callback();
    };

    // ── Format Duration ─────────────────────────────
    const formatDuration = (seconds) => {
        const h = Math.floor(seconds / 3600);
        const m = Math.floor((seconds % 3600) / 60);
        const s = seconds % 60;
        if (h > 0) return `${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
        return `${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
    };

    // ── Modal Close Buttons ─────────────────────────
    const initModalClosers = () => {
        document.querySelectorAll('[data-modal-close]').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.modalClose;
                target ? modal.close(target) : modal.closeAll();
            });
        });

        document.getElementById('modalOverlay')?.addEventListener('click', () => modal.closeAll());
    };

    // ── Tabs ────────────────────────────────────────
    const initTabs = () => {
        document.querySelectorAll('.tabs').forEach(tabGroup => {
            tabGroup.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.tab;
                    tabGroup.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    document.querySelectorAll('.tab-panel').forEach(panel => {
                        panel.style.display = panel.id === target ? '' : 'none';
                    });
                });
            });
        });
    };

    // ── Schedule Overlap Warning ────────────────────
    const checkScheduleOverlap = async (date, startTime, endTime, excludeId = null) => {
        if (!date || !startTime || !endTime) return false;
        const data = { date, start_time: startTime, end_time: endTime };
        if (excludeId) data.exclude_id = excludeId;

        const res = await post('?page=schedule&action=check_overlap', data);
        return res.overlap || false;
    };

    // ── Notification System ─────────────────────────
    const scheduleReminders = (schedules) => {
        if (!('Notification' in window)) return;

        schedules.forEach(sched => {
            const schedTime = new Date(`${sched.date} ${sched.start_time}`);
            const now       = new Date();
            const diff      = schedTime - now;

            if (diff > 0 && diff <= 30 * 60 * 1000) {
                const mins = Math.round(diff / 60000);
                if (Notification.permission === 'granted') {
                    new Notification('TimeSync — Pengingat Jadwal', {
                        body: `"${sched.title}" dimulai dalam ${mins} menit`,
                        badge: `${window.APP_URL || ''}/assets/img/icon.png`,
                        tag: `sched_${sched.id}`,
                    });
                } else if (Notification.permission !== 'denied') {
                    Notification.requestPermission();
                }
            }
        });
    };

    // ── Init ─────────────────────────────────────────
    const init = () => {
        initSidebar();
        initClock();
        initFlash();
        initModalClosers();
        initTabs();
    };

    document.addEventListener('DOMContentLoaded', init);

    return { toast, modal, post, confirmDelete, formatDuration, scheduleReminders, getCsrf };
})();
