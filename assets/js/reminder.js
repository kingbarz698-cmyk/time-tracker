/* =====================================================
   TimeSync — Notification & Deadline Reminder System
   Fitur:
   - Reminder 15 menit sebelum jadwal mulai
   - Alert deadline task yang sudah lewat / hari ini
   - In-app notification bell + browser Notification API
   - Polling setiap 60 detik
   ===================================================== */

const Reminder = (() => {
    'use strict';

    const REMIND_BEFORE_MS  = 15 * 60 * 1000; // 15 menit sebelum jadwal
    const POLL_MS           = 60 * 1000;       // cek ulang tiap 1 menit
    const STORAGE_KEY       = 'tms_reminded';  // localStorage: id jadwal yg sudah diremind

    let scheduledTimers = [];
    let pollTimer       = null;
    let notifCount      = 0;

    // ── Ambil data jadwal hari ini dari server ────────
    const fetchTodaySchedules = async () => {
        try {
            const res  = await fetch('?page=schedule&action=get_today_json');
            const data = await res.json();
            return data.success ? data.schedules : [];
        } catch {
            return [];
        }
    };

    // ── Ambil task deadline hari ini / terlewat ───────
    const fetchDeadlineTasks = async () => {
        try {
            const res  = await fetch('?page=tasks&action=get_deadline_json');
            const data = await res.json();
            return data.success ? data.tasks : [];
        } catch {
            return [];
        }
    };

    // ── Simpan/baca ID yang sudah dinotifikasi ────────
    const getReminded = () => {
        try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); }
        catch { return []; }
    };

    const markReminded = (key) => {
        const list = getReminded();
        if (!list.includes(key)) {
            list.push(key);
            // Bersihkan list lama (max 200 entry)
            if (list.length > 200) list.splice(0, list.length - 200);
            localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
        }
    };

    const alreadyReminded = (key) => getReminded().includes(key);

    // ── Tampilkan in-app toast notifikasi ─────────────
    const showInAppNotif = (title, body, type = 'info') => {
        const colors = {
            info:    { bg: 'var(--accent-dim)',  border: 'rgba(108,140,255,0.3)', icon: '#6c8cff' },
            warning: { bg: 'var(--amber-dim)',   border: 'rgba(251,191,36,0.3)',  icon: '#fbbf24' },
            danger:  { bg: 'var(--red-dim)',     border: 'rgba(248,113,113,0.3)', icon: '#f87171' },
            success: { bg: 'var(--green-dim)',   border: 'rgba(52,211,153,0.3)',  icon: '#34d399' },
        };
        const c = colors[type] || colors.info;

        const icons = {
            info:    `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="${c.icon}" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`,
            warning: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="${c.icon}" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
            danger:  `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="${c.icon}" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
            success: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="${c.icon}" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>`,
        };

        const container = document.getElementById('toastContainer');
        if (!container) return;

        const el = document.createElement('div');
        el.className = 'toast notif-toast';
        el.style.cssText = `background:var(--bg-elevated);border:1px solid ${c.border};max-width:320px;align-items:flex-start;gap:10px;padding:12px 14px`;
        el.innerHTML = `
            <div style="flex-shrink:0;margin-top:1px">${icons[type]}</div>
            <div style="flex:1;min-width:0">
                <div style="font-weight:600;font-size:0.82rem;color:var(--text-primary);margin-bottom:2px">${title}</div>
                <div style="font-size:0.78rem;color:var(--text-secondary);line-height:1.4">${body}</div>
            </div>
            <button onclick="this.parentElement.remove()" style="flex-shrink:0;color:var(--text-muted);padding:0;background:none;border:none;cursor:pointer;margin-top:1px">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        `;
        container.appendChild(el);

        // Update bell badge
        notifCount++;
        updateBell();

        // Auto-dismiss after 8 seconds
        setTimeout(() => {
            if (el.parentElement) {
                el.style.opacity = '0';
                el.style.transform = 'translateX(20px)';
                el.style.transition = 'all 0.3s ease';
                setTimeout(() => el.remove(), 300);
            }
        }, 8000);
    };

    // ── Browser Notification API ──────────────────────
    const sendBrowserNotif = (title, body, tag) => {
        if (!('Notification' in window)) return;
        if (Notification.permission !== 'granted') return;

        try {
            const notifOptions = {
                body,
                tag,
                requireInteraction: false,
                badge: '/assets/img/icon.png',
            };
            
            // Tambahkan icon jika ada di assets
            const iconPath = `${window.APP_URL || ''}/assets/img/icon.png`;
            if (iconPath && !iconPath.endsWith('undefined')) {
                notifOptions.icon = iconPath;
            }
            
            new Notification(`⏰ ${title}`, notifOptions);
        } catch (e) {
            console.warn('Browser notification blocked:', e.message);
        }
    };

    // ── Request browser permission ────────────────────
    const requestPermission = async () => {
        if (!('Notification' in window)) return;
        if (Notification.permission === 'default') {
            await Notification.requestPermission();
        }
    };

    // ── Update bell badge di topbar ───────────────────
    const updateBell = () => {
        const badge = document.getElementById('notifBadge');
        if (!badge) return;
        if (notifCount > 0) {
            badge.textContent = notifCount > 9 ? '9+' : notifCount;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    };

    // ── Schedule reminder timers ──────────────────────
    const scheduleTimers = (schedules) => {
        // Clear existing timers
        scheduledTimers.forEach(t => clearTimeout(t));
        scheduledTimers = [];

        const now = Date.now();

        schedules.forEach(sched => {
            const dateStr   = sched.date;          // YYYY-MM-DD
            const timeStr   = sched.start_time;    // HH:MM:SS
            const startTs   = new Date(`${dateStr}T${timeStr}`).getTime();
            const remindTs  = startTs - REMIND_BEFORE_MS;
            const remindKey = `sched_${sched.id}_${dateStr}`;

            // Notifikasi 15 menit sebelum
            if (remindTs > now && !alreadyReminded(remindKey)) {
                const delay = remindTs - now;
                const t = setTimeout(() => {
                    const msg = `Jadwal "<strong>${sched.title}</strong>" mulai dalam 15 menit (${timeStr.substring(0,5)})`;
                    showInAppNotif('Pengingat Jadwal', msg, 'info');
                    sendBrowserNotif(
                        'Pengingat Jadwal',
                        `"${sched.title}" mulai dalam 15 menit (${timeStr.substring(0,5)})`,
                        remindKey
                    );
                    markReminded(remindKey);
                }, delay);
                scheduledTimers.push(t);
            }

            // Notifikasi tepat saat jadwal mulai
            const startKey = `sched_start_${sched.id}_${dateStr}`;
            if (startTs > now && !alreadyReminded(startKey)) {
                const delay = startTs - now;
                if (delay < 24 * 60 * 60 * 1000) { // hanya jika dalam 24 jam
                    const t = setTimeout(() => {
                        showInAppNotif(
                            'Jadwal Dimulai!',
                            `"<strong>${sched.title}</strong>" sekarang dimulai`,
                            'success'
                        );
                        sendBrowserNotif(
                            'Jadwal Dimulai!',
                            `"${sched.title}" sekarang dimulai`,
                            startKey
                        );
                        markReminded(startKey);
                    }, delay);
                    scheduledTimers.push(t);
                }
            }
        });
    };

    // ── Check deadline tasks ──────────────────────────
    const checkDeadlines = (tasks) => {
        const now     = new Date();
        const today   = now.toISOString().split('T')[0];
        const nowTs   = now.getTime();

        tasks.forEach(task => {
            if (!task.deadline || task.status === 'done') return;

            const deadlineTs = new Date(task.deadline.replace(' ', 'T')).getTime();
            const todayKey   = `deadline_${task.id}_${today}`;
            const overdueKey = `overdue_${task.id}_${today}`;

            // Deadline terlewat
            if (deadlineTs < nowTs && !alreadyReminded(overdueKey)) {
                showInAppNotif(
                    'Deadline Terlewat!',
                    `Task "<strong>${task.title}</strong>" sudah melewati deadline`,
                    'danger'
                );
                sendBrowserNotif(
                    'Deadline Terlewat!',
                    `Task "${task.title}" sudah melewati deadline`,
                    overdueKey
                );
                markReminded(overdueKey);
            }

            // Deadline hari ini (belum lewat)
            else if (deadlineTs > nowTs && task.deadline.startsWith(today) && !alreadyReminded(todayKey)) {
                const hoursLeft = Math.round((deadlineTs - nowTs) / 3600000);
                const label     = hoursLeft <= 1 ? 'kurang dari 1 jam lagi' : `${hoursLeft} jam lagi`;
                showInAppNotif(
                    'Deadline Hari Ini',
                    `Task "<strong>${task.title}</strong>" deadline ${label}`,
                    'warning'
                );
                sendBrowserNotif(
                    'Deadline Hari Ini',
                    `Task "${task.title}" deadline ${label}`,
                    todayKey
                );
                markReminded(todayKey);
            }
        });
    };

    // ── Main polling loop ─────────────────────────────
    const poll = async () => {
        const [schedules, tasks] = await Promise.all([
            fetchTodaySchedules(),
            fetchDeadlineTasks(),
        ]);

        scheduleTimers(schedules);
        checkDeadlines(tasks);
    };

    // ── Init ──────────────────────────────────────────
    const init = () => {
        requestPermission();

        // Inject bell button ke topbar
        const topbarRight = document.querySelector('.topbar-right');
        if (topbarRight) {
            const bellWrap = document.createElement('div');
            bellWrap.style.cssText = 'position:relative;cursor:pointer';
            bellWrap.title = 'Notifikasi';
            bellWrap.innerHTML = `
                <button id="bellBtn" style="background:none;border:none;cursor:pointer;color:var(--text-muted);padding:6px;display:flex;align-items:center;border-radius:var(--radius-sm);transition:all 0.15s"
                        onmouseenter="this.style.background='var(--bg-hover)';this.style.color='var(--text-primary)'"
                        onmouseleave="this.style.background='none';this.style.color='var(--text-muted)'"
                        onclick="Reminder.clearBadge()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </button>
                <span id="notifBadge" style="display:none;position:absolute;top:2px;right:2px;min-width:16px;height:16px;background:var(--red);color:white;font-size:0.6rem;font-weight:700;border-radius:99px;align-items:center;justify-content:center;padding:0 3px;font-family:var(--font-display)"></span>
            `;
            topbarRight.insertBefore(bellWrap, topbarRight.querySelector('.current-time') || topbarRight.firstChild);
        }

        // Jalankan pertama kali setelah 2 detik (beri waktu halaman load)
        setTimeout(poll, 2000);

        // Polling setiap 1 menit
        pollTimer = setInterval(poll, POLL_MS);
    };

    const clearBadge = () => {
        notifCount = 0;
        updateBell();
    };

    document.addEventListener('DOMContentLoaded', init);

    return { clearBadge, poll };
})();
