/**
 * Interaksi shell admin: sidebar (drawer mobile + ciut desktop) dan pintasan keyboard.
 * Memakai JavaScript dasar tanpa library tambahan.
 */
const root = document.documentElement;
const SIDEBAR_KEY = 'venyou-sidebar';

const sidebar = () => document.getElementById('admin-sidebar');
const overlay = () => document.getElementById('sidebar-overlay');

const openDrawer = () => {
    sidebar()?.classList.remove('-translate-x-full');
    overlay()?.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
};

const closeDrawer = () => {
    sidebar()?.classList.add('-translate-x-full');
    overlay()?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
};

const toggleCollapse = () => {
    const collapsed = root.getAttribute('data-sidebar') === 'collapsed';
    const next = collapsed ? 'expanded' : 'collapsed';
    root.setAttribute('data-sidebar', next);
    try {
        localStorage.setItem(SIDEBAR_KEY, next);
    } catch {
        /* abaikan */
    }
};

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-sidebar-open]')) openDrawer();
    if (event.target.closest('[data-sidebar-close]')) closeDrawer();
    if (event.target.closest('[data-sidebar-collapse]')) toggleCollapse();

    // Tutup dropdown <details> saat klik di luar
    document.querySelectorAll('details[data-dropdown][open]').forEach((el) => {
        if (!el.contains(event.target)) el.removeAttribute('open');
    });
});

// Dropdown hover untuk elemen [data-dropdown][data-hover] pada perangkat berkursor
let hoverDropdownTimeout = null;

document.addEventListener('mouseover', (event) => {
    if (!window.matchMedia('(hover: hover)').matches) return;
    const details = event.target.closest('details[data-dropdown][data-hover]');
    if (details) {
        clearTimeout(hoverDropdownTimeout);
        details.setAttribute('open', '');
    }
});

document.addEventListener('mouseout', (event) => {
    if (!window.matchMedia('(hover: hover)').matches) return;
    const details = event.target.closest('details[data-dropdown][data-hover]');
    if (details) {
        const related = event.relatedTarget;
        if (!related || !details.contains(related)) {
            clearTimeout(hoverDropdownTimeout);
            hoverDropdownTimeout = setTimeout(() => {
                details.removeAttribute('open');
            }, 150);
        }
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeDrawer();
        document.querySelectorAll('details[data-dropdown][open]').forEach((el) => el.removeAttribute('open'));
    }

    // "/" memfokuskan kolom pencarian global
    const typing = /input|textarea|select/i.test(event.target.tagName) || event.target.isContentEditable;
    if (event.key === '/' && !typing) {
        const search = document.getElementById('global-search');
        if (search) {
            event.preventDefault();
            search.focus();
        }
    }
});
