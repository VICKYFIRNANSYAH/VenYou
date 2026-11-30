/**
 * VenYou Notification & Confirmation System
 *
 * 1. window.notify(type, message, title, duration)
 *    Menampilkan toast mengambang di pojok kanan atas dengan 4 varian:
 *    - 'success' : Aksi berhasil
 *    - 'error'   : Gagal / galat sistem
 *    - 'warning' : Peringatan / perhatian
 *    - 'info'    : Informasi netral
 *
 * 2. window.confirmAction({ title, message, okText, cancelText, tone })
 *    Dialog konfirmasi asinkron berbasis native <dialog> (pengganti confirm() browser).
 *    Mengembalikan Promise<boolean>.
 *
 * 3. Event delegation otomatis:
 *    - Elemen form / tombol dengan atribut data-confirm="Pesan konfirmasi..."
 *    - Auto-dismiss untuk toast yang sudah dirender server-side
 *    - Auto-open untuk <dialog data-notice-modal>
 */

(function () {
    const TOAST_ICONS = {
        success: {
            svg: '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>',
            tone: 'bg-success/15 text-success',
            bar: 'bg-success',
            title: 'Berhasil',
        },
        error: {
            svg: '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>',
            tone: 'bg-danger/15 text-danger',
            bar: 'bg-danger',
            title: 'Gagal',
        },
        warning: {
            svg: '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
            tone: 'bg-warning/15 text-warning',
            bar: 'bg-warning',
            title: 'Perhatian',
        },
        info: {
            svg: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
            tone: 'bg-info/15 text-info',
            bar: 'bg-info',
            title: 'Info',
        },
    };

    function getOrCreateToastContainer() {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className =
                'fixed top-4 right-4 z-[9999] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none p-4 sm:p-0';
            container.setAttribute('aria-live', 'polite');
            container.setAttribute('aria-atomic', 'true');
            document.body.appendChild(container);
        }
        return container;
    }

    function removeToast(toastEl) {
        if (!toastEl || toastEl.dataset.closing) return;
        toastEl.dataset.closing = 'true';
        toastEl.style.transition = 'opacity 0.25s ease-out, transform 0.25s ease-out';
        toastEl.style.opacity = '0';
        toastEl.style.transform = 'translateY(-8px) scale(0.96)';
        setTimeout(() => {
            toastEl.remove();
        }, 260);
    }

    function initToastInteractions(toastEl, duration = 4500) {
        if (!toastEl) return;

        // Tombol tutup
        const closeBtn = toastEl.querySelector('[data-toast-close]');
        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                removeToast(toastEl);
            });
        }

        // Animasi progress bar & auto-dismiss
        const bar = toastEl.querySelector('[data-toast-bar]');
        if (bar && duration > 0) {
            bar.style.transition = `transform ${duration}ms linear`;
            requestAnimationFrame(() => {
                bar.style.transform = 'scaleX(0)';
            });
        }

        if (duration > 0) {
            const timeoutId = setTimeout(() => {
                removeToast(toastEl);
            }, duration);

            // Jeda timer saat kursor diarahkan ke toast
            toastEl.addEventListener('mouseenter', () => {
                clearTimeout(timeoutId);
                if (bar) bar.style.transitionPlayState = 'paused';
            });
            toastEl.addEventListener('mouseleave', () => {
                setTimeout(() => removeToast(toastEl), 1500);
            });
        }
    }

    // Fungsi global window.notify
    window.notify = function (type = 'info', message = '', title = null, duration = null) {
        const config = TOAST_ICONS[type] || TOAST_ICONS.info;
        const toastTitle = title || config.title;
        const autoDuration = duration !== null ? duration : type === 'error' ? 6000 : 4500;

        const container = getOrCreateToastContainer();

        const toast = document.createElement('div');
        toast.setAttribute('data-toast', '');
        toast.setAttribute('data-toast-type', type);
        toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
        toast.className =
            'toast pointer-events-auto relative flex w-full items-start gap-3 overflow-hidden rounded-xl border border-line bg-surface py-3.5 pl-3.5 pr-10 shadow-float animate-fade-down';

        toast.innerHTML = `
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full ${config.tone}">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    ${config.svg}
                </svg>
            </span>
            <div class="min-w-0 flex-1 pt-0.5">
                <p data-toast-title class="text-sm font-semibold leading-tight text-ink">${escapeHtml(toastTitle)}</p>
                <div data-toast-message class="mt-1 text-xs leading-relaxed text-muted sm:text-[13px]">${escapeHtml(message)}</div>
            </div>
            <button type="button" data-toast-close class="absolute right-2 top-2 rounded-md p-1 text-subtle transition-colors duration-fast hover:bg-canvas hover:text-ink" aria-label="Tutup notifikasi">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
            <span data-toast-bar class="absolute bottom-0 left-0 h-0.5 w-full origin-left ${config.bar} opacity-70"></span>
        `;

        container.appendChild(toast);
        initToastInteractions(toast, autoDuration);

        return toast;
    };

    // Fungsi global window.confirmAction (Promise-based confirmation dialog)
    window.confirmAction = function ({
        title = 'Konfirmasi Tindakan',
        message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
        okText = 'Ya, lanjutkan',
        cancelText = 'Batal',
        tone = 'danger',
    } = {}) {
        return new Promise((resolve) => {
            const dialog = document.getElementById('confirm-dialog');
            if (!dialog || typeof dialog.showModal !== 'function') {
                // Fallback aman jika dialog tidak ditemukan di DOM
                resolve(window.confirm(message));
                return;
            }

            const titleEl = dialog.querySelector('[data-confirm-title]');
            const msgEl = dialog.querySelector('[data-confirm-message]');
            const okBtn = dialog.querySelector('[data-confirm-ok]');
            const cancelBtn = dialog.querySelector('[data-confirm-cancel]');
            const iconDanger = dialog.querySelector('[data-confirm-icon="danger"]');
            const iconPrimary = dialog.querySelector('[data-confirm-icon="primary"]');

            if (titleEl) titleEl.textContent = title;
            if (msgEl) msgEl.textContent = message;
            if (okBtn) {
                okBtn.textContent = okText;
                if (tone === 'danger') {
                    okBtn.className = 'btn btn-danger btn-sm';
                } else {
                    okBtn.className = 'btn btn-primary btn-sm';
                }
            }
            if (cancelBtn) cancelBtn.textContent = cancelText;

            if (iconDanger && iconPrimary) {
                if (tone === 'danger') {
                    iconDanger.classList.remove('hidden');
                    iconPrimary.classList.add('hidden');
                } else {
                    iconDanger.classList.add('hidden');
                    iconPrimary.classList.remove('hidden');
                }
            }

            let settled = false;

            function handleClose() {
                if (settled) return;
                settled = true;
                dialog.removeEventListener('close', handleClose);
                dialog.removeEventListener('click', handleBackdropClick);
                resolve(dialog.returnValue === 'confirm');
            }

            function handleBackdropClick(e) {
                if (e.target === dialog) {
                    dialog.close('cancel');
                }
            }

            dialog.addEventListener('close', handleClose);
            dialog.addEventListener('click', handleBackdropClick);

            dialog.showModal();
        });
    };

    // Helper escape HTML
    function escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // Inisialisasi saat DOM ready
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Inisialisasi toast yang dirender server-side
        document.querySelectorAll('[data-toast]').forEach((toastEl) => {
            const type = toastEl.dataset.toastType || 'info';
            const duration = type === 'error' ? 6500 : 4500;
            initToastInteractions(toastEl, duration);
        });

        // 2. Buka <dialog data-notice-modal> otomatis jika ada di halaman
        document.querySelectorAll('dialog[data-notice-modal]').forEach((modalEl) => {
            if (typeof modalEl.showModal === 'function' && !modalEl.open) {
                modalEl.showModal();
                modalEl.addEventListener('click', (e) => {
                    if (e.target === modalEl) modalEl.close();
                });
            }
        });

        // 3. Tangkap event submit pada form yang punya atribut data-confirm
        document.addEventListener('submit', async (e) => {
            const form = e.target;
            if (!form || !form.hasAttribute('data-confirm')) return;

            // Jika form sudah disetujui, izinkan submit lanjut
            if (form.dataset.confirmed === 'true') {
                delete form.dataset.confirmed;
                return;
            }

            e.preventDefault();

            const message = form.getAttribute('data-confirm');
            const title = form.getAttribute('data-confirm-title') || 'Konfirmasi';
            const okText = form.getAttribute('data-confirm-text') || 'Ya, lanjutkan';
            const tone = form.getAttribute('data-confirm-tone') || 'danger';

            const confirmed = await window.confirmAction({
                title,
                message,
                okText,
                tone,
            });

            if (confirmed) {
                form.dataset.confirmed = 'true';
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }
        });

        // 4. Tangkap klik pada tombol submit yang memiliki data-confirm di dalam form
        document.addEventListener('click', async (e) => {
            const btn = e.target.closest('button[data-confirm]');
            if (!btn || btn.type !== 'submit') return;

            const form = btn.form;
            if (!form) return;

            // Jika sudah terkonfirmasi, lewati
            if (btn.dataset.confirmed === 'true') {
                delete btn.dataset.confirmed;
                return;
            }

            e.preventDefault();

            const message = btn.getAttribute('data-confirm');
            const title = btn.getAttribute('data-confirm-title') || 'Konfirmasi';
            const okText = btn.getAttribute('data-confirm-text') || 'Ya, lanjutkan';
            const tone = btn.getAttribute('data-confirm-tone') || 'danger';

            const confirmed = await window.confirmAction({
                title,
                message,
                okText,
                tone,
            });

            if (confirmed) {
                btn.dataset.confirmed = 'true';
                btn.click();
            }
        });
    });
})();
