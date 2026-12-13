/**
 * Pratinjau gambar mengambang saat kursor mengarah (atau fokus keyboard) ke baris tabel katalog venue.
 */
const initCatalogHoverPreview = () => {
    const preview = document.getElementById('catalog-hover-preview');
    const rows = document.querySelectorAll('[data-catalog-row]');

    if (!preview || rows.length === 0) return;

    const imgEl = preview.querySelector('[data-preview-img]');
    const sportEl = preview.querySelector('[data-preview-sport]');
    const ratingEl = preview.querySelector('[data-preview-rating]');
    const nameEl = preview.querySelector('[data-preview-name]');
    const locationEl = preview.querySelector('[data-preview-location]');
    const surfaceEl = preview.querySelector('[data-preview-surface]');
    const statusEl = preview.querySelector('[data-preview-status]');
    const priceEl = preview.querySelector('[data-preview-price]');

    let activeRow = null;
    let rafId = null;
    let targetX = -9999;
    let targetY = -9999;
    let isVisible = false;

    const applyPosition = () => {
        rafId = null;
        if (!isVisible) return;

        const margin = 16;
        const offsetX = 24;
        const offsetY = 18;
        const rect = preview.getBoundingClientRect();
        const width = rect.width || 296;
        const height = rect.height || 260;

        let left = targetX + offsetX;
        if (left + width + margin > window.innerWidth) {
            left = Math.max(margin, targetX - width - offsetX);
        }

        let top = targetY + offsetY;
        if (top + height + margin > window.innerHeight) {
            top = Math.max(margin, window.innerHeight - height - margin);
        }
        top = Math.max(margin, top);

        preview.style.transform = `translate3d(${Math.round(left)}px, ${Math.round(top)}px, 0) scale(1)`;
    };

    const schedulePosition = (x, y) => {
        targetX = x;
        targetY = y;
        if (!rafId) {
            rafId = window.requestAnimationFrame(applyPosition);
        }
    };

    const populate = (row) => {
        const image = row.dataset.previewImage || '';
        const name = row.dataset.previewName || '';
        const sport = row.dataset.previewSport || '';
        const rating = row.dataset.previewRating || '';
        const reviews = row.dataset.previewReviews || '0';
        const location = row.dataset.previewLocation || '';
        const surface = row.dataset.previewSurface || '';
        const status = row.dataset.previewStatus || '';
        const isFree = row.dataset.previewFree === '1';
        const price = row.dataset.previewPrice || '';

        if (imgEl && imgEl.getAttribute('src') !== image) {
            imgEl.setAttribute('src', image);
            imgEl.setAttribute('alt', name);
        }
        if (sportEl) sportEl.textContent = sport;
        if (ratingEl) ratingEl.textContent = `★ ${rating} (${reviews})`;
        if (nameEl) nameEl.textContent = name;
        if (locationEl) locationEl.textContent = location;
        if (surfaceEl) surfaceEl.textContent = surface;
        if (priceEl) priceEl.textContent = price;

        if (statusEl) {
            statusEl.textContent = status;
            statusEl.className = isFree
                ? 'inline-flex items-center rounded px-2 py-0.5 text-[11px] font-bold bg-catalog-gold text-catalog-gold-ink'
                : 'inline-flex items-center rounded px-2 py-0.5 text-[11px] font-bold bg-danger/15 text-danger';
        }
    };

    const showForRow = (row, x, y) => {
        if (activeRow !== row) {
            if (activeRow) activeRow.removeAttribute('data-preview-active');
            activeRow = row;
            activeRow.setAttribute('data-preview-active', 'true');
            populate(row);
        }

        isVisible = true;
        preview.classList.add('is-visible');
        preview.setAttribute('aria-hidden', 'false');
        schedulePosition(x, y);
    };

    const hide = () => {
        if (activeRow) {
            activeRow.removeAttribute('data-preview-active');
            activeRow = null;
        }
        isVisible = false;
        preview.classList.remove('is-visible');
        preview.setAttribute('aria-hidden', 'true');
    };

    const supportsHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    rows.forEach((row) => {
        if (supportsHover) {
            row.addEventListener('pointerenter', (event) => {
                if (event.pointerType !== 'mouse') return;
                showForRow(row, event.clientX, event.clientY);
            });

            row.addEventListener('pointermove', (event) => {
                if (event.pointerType !== 'mouse' || !isVisible) return;
                schedulePosition(event.clientX, event.clientY);
            });

            row.addEventListener('pointerleave', (event) => {
                if (event.pointerType !== 'mouse') return;
                hide();
            });
        }

        row.addEventListener('focusin', () => {
            if (!supportsHover) return;
            const rect = row.getBoundingClientRect();
            showForRow(row, rect.left + Math.min(rect.width * 0.45, 360), rect.top);
        });

        row.addEventListener('focusout', (event) => {
            if (!row.contains(event.relatedTarget)) {
                hide();
            }
        });

        row.addEventListener('click', (event) => {
            if (event.target.closest('a, button, input, select, label')) return;
            const href = row.dataset.href;
            if (href) {
                window.location.href = href;
            }
        });
    });

    window.addEventListener('scroll', hide, { passive: true });
};

initCatalogHoverPreview();
