import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    initSidebarToggle();
    initDeleteModal();
    initFlashAlerts();
    initMiniCalendar();
    initPasswordToggles();
});

function initSidebarToggle() {
    const drawer = document.getElementById('mobileSidebarDrawer');
    const backdrop = document.getElementById('mobileSidebarBackdrop');
    const toggleButtons = document.querySelectorAll('[data-sidebar-toggle]');
    const closeButtons = document.querySelectorAll('[data-sidebar-close]');

    if (!drawer || toggleButtons.length === 0) return;

    const storageKey = 'admin_pizza_sidebar_collapsed';
    const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;
    let lastTrigger = null;

    const syncExpanded = (expanded) => {
        toggleButtons.forEach((btn) => btn.setAttribute('aria-expanded', expanded ? 'true' : 'false'));
    };

    const applyInitialState = () => {
        if (isDesktop()) {
            const collapsed = localStorage.getItem(storageKey) === 'true';
            drawer.classList.toggle('sidebar-collapsed', collapsed);
            drawer.setAttribute('aria-hidden', 'false');
            if (backdrop) backdrop.classList.add('hidden');
            syncExpanded(!collapsed);
        } else {
            drawer.classList.remove('sidebar-collapsed');
            drawer.classList.add('-translate-x-full');
            drawer.setAttribute('aria-hidden', 'true');
            if (backdrop) backdrop.classList.add('hidden');
            syncExpanded(false);
        }
    };

    const openMobileDrawer = (trigger) => {
        lastTrigger = trigger || null;
        drawer.classList.remove('-translate-x-full');
        drawer.setAttribute('aria-hidden', 'false');
        if (backdrop) backdrop.classList.remove('hidden');
        syncExpanded(true);
        const closeBtn = drawer.querySelector('[data-sidebar-close]');
        if (closeBtn) closeBtn.focus();
    };

    const closeMobileDrawer = () => {
        drawer.classList.add('-translate-x-full');
        drawer.setAttribute('aria-hidden', 'true');
        if (backdrop) backdrop.classList.add('hidden');
        syncExpanded(false);
        if (lastTrigger) {
            lastTrigger.focus();
            lastTrigger = null;
        }
    };

    toggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (isDesktop()) {
                const collapsed = !drawer.classList.contains('sidebar-collapsed');
                drawer.classList.toggle('sidebar-collapsed', collapsed);
                localStorage.setItem(storageKey, collapsed ? 'true' : 'false');
                syncExpanded(!collapsed);
            } else {
                const isClosed = drawer.classList.contains('-translate-x-full');
                if (isClosed) {
                    openMobileDrawer(btn);
                } else {
                    closeMobileDrawer();
                }
            }
        });
    });

    closeButtons.forEach((btn) => {
        btn.addEventListener('click', closeMobileDrawer);
    });

    if (backdrop) {
        backdrop.addEventListener('click', closeMobileDrawer);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !isDesktop() && drawer.getAttribute('aria-hidden') === 'false') {
            closeMobileDrawer();
        }
    });

    window.addEventListener('resize', applyInitialState);
    applyInitialState();
}

function initDeleteModal() {
    const modal = document.getElementById('deleteConfirmModal');
    if (!modal) return;

    const titleEl = modal.querySelector('[data-delete-modal-title]');
    const messageEl = modal.querySelector('[data-delete-modal-message]');
    const confirmBtn = modal.querySelector('[data-delete-confirm]');
    const cancelBtns = modal.querySelectorAll('[data-delete-cancel]');
    let targetFormId = null;
    let lastFocused = null;

    const openModal = (trigger) => {
        lastFocused = trigger;
        targetFormId = trigger.getAttribute('data-delete-form');
        const title = trigger.getAttribute('data-delete-title') || 'Konfirmasi Hapus';
        const message =
            trigger.getAttribute('data-delete-message') ||
            'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';

        if (titleEl) titleEl.textContent = title;
        if (messageEl) messageEl.textContent = message;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        if (confirmBtn) confirmBtn.focus();
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        targetFormId = null;
        if (lastFocused) {
            lastFocused.focus();
            lastFocused = null;
        }
    };

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-delete-trigger]');
        if (trigger) {
            e.preventDefault();
            openModal(trigger);
        }
    });

    cancelBtns.forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    if (confirmBtn) {
        confirmBtn.addEventListener('click', () => {
            if (targetFormId) {
                const form = document.getElementById(targetFormId);
                if (form) form.submit();
            }
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') {
            closeModal();
        }
    });
}

function initFlashAlerts() {
    document.querySelectorAll('[data-alert-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alertBox = btn.closest('[role="alert"]');
            if (alertBox) alertBox.remove();
        });
    });

    document.querySelectorAll('[data-auto-dismiss="true"]').forEach((alertBox) => {
        setTimeout(() => {
            alertBox.classList.add('opacity-0', 'transition-opacity', 'duration-300');
            setTimeout(() => alertBox.remove(), 300);
        }, 4000);
    });
}

function initMiniCalendar() {
    const containers = document.querySelectorAll('[data-mini-calendar]');
    if (containers.length === 0) return;

    const monthNames = [
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember',
    ];
    const dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

    containers.forEach((container) => {
        const today = new Date();
        let currentYear = today.getFullYear();
        let currentMonth = today.getMonth();

        const render = () => {
            const firstDayOfMonth = new Date(currentYear, currentMonth, 1);
            const lastDayOfMonth = new Date(currentYear, currentMonth + 1, 0);
            const totalDays = lastDayOfMonth.getDate();

            // Convert Sunday=0..Saturday=6 to Monday=0..Sunday=6
            const startOffset = (firstDayOfMonth.getDay() + 6) % 7;
            const prevMonthLastDay = new Date(currentYear, currentMonth, 0).getDate();

            const cells = [];

            for (let i = startOffset - 1; i >= 0; i--) {
                cells.push({
                    day: prevMonthLastDay - i,
                    inMonth: false,
                    isToday: false,
                });
            }

            for (let d = 1; d <= totalDays; d++) {
                const isToday =
                    d === today.getDate() &&
                    currentMonth === today.getMonth() &&
                    currentYear === today.getFullYear();
                cells.push({
                    day: d,
                    inMonth: true,
                    isToday,
                });
            }

            const remainder = cells.length % 7;
            if (remainder !== 0) {
                const nextDays = 7 - remainder;
                for (let d = 1; d <= nextDays; d++) {
                    cells.push({
                        day: d,
                        inMonth: false,
                        isToday: false,
                    });
                }
            }

            container.innerHTML = `
                <div class="flex items-center justify-between mb-4">
                    <button type="button" data-cal-prev aria-label="Bulan sebelumnya"
                        class="w-8 h-8 rounded-full border border-[#E6EAF2] flex items-center justify-center text-[#5B6478] hover:bg-[#F2F4F8] hover:text-[#1E2433] transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <span class="text-sm font-semibold text-[#1E2433]">${monthNames[currentMonth]} ${currentYear}</span>
                    <button type="button" data-cal-next aria-label="Bulan berikutnya"
                        class="w-8 h-8 rounded-full border border-[#E6EAF2] flex items-center justify-center text-[#5B6478] hover:bg-[#F2F4F8] hover:text-[#1E2433] transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center mb-2">
                    ${dayLabels.map((label) => `<div class="text-[11px] font-medium text-[#5B6478]">${label}</div>`).join('')}
                </div>
                <div class="grid grid-cols-7 gap-1 text-center tabular-nums">
                    ${cells
                        .map((cell) => {
                            if (cell.isToday) {
                                return `<div class="h-8 w-8 mx-auto rounded-lg bg-[#D45566] text-white text-xs font-semibold flex items-center justify-center">${cell.day}</div>`;
                            }
                            if (!cell.inMonth) {
                                return `<div class="h-8 w-8 mx-auto text-xs text-[#B6BECD] flex items-center justify-center">${cell.day}</div>`;
                            }
                            return `<div class="h-8 w-8 mx-auto rounded-lg text-xs font-medium text-[#1E2433] hover:bg-[#F2F4F8] flex items-center justify-center">${cell.day}</div>`;
                        })
                        .join('')}
                </div>
            `;

            const prevBtn = container.querySelector('[data-cal-prev]');
            const nextBtn = container.querySelector('[data-cal-next]');

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    currentMonth -= 1;
                    if (currentMonth < 0) {
                        currentMonth = 11;
                        currentYear -= 1;
                    }
                    render();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    currentMonth += 1;
                    if (currentMonth > 11) {
                        currentMonth = 0;
                        currentYear += 1;
                    }
                    render();
                });
            }
        };

        render();
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            btn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');

            const eyeOpen = btn.querySelector('[data-eye-open]');
            const eyeClosed = btn.querySelector('[data-eye-closed]');
            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', isPassword);
                eyeClosed.classList.toggle('hidden', !isPassword);
            }
        });
    });
}
