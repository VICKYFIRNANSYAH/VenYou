{{-- Modal Dialog Pengatur Posisi & Ukuran Foto Profil (Interactive Canvas Cropper) --}}
<dialog id="avatar-cropper-dialog" class="rounded-2xl border border-line bg-surface p-0 shadow-float max-w-md w-[94vw] sm:w-[420px] overflow-hidden">
    <div class="flex items-center justify-between border-b border-line px-5 py-4">
        <div>
            <h3 class="font-display font-bold text-base text-ink">Atur Posisi Foto Profil</h3>
            <p class="text-xs text-muted">Sesuaikan posisi &amp; perbesaran di dalam lingkaran</p>
        </div>
        <button type="button" id="cropper-close-btn" class="rounded-lg p-1.5 text-muted hover:bg-canvas hover:text-ink transition-colors" aria-label="Tutup dialog">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>

    <div class="p-5 space-y-4">
        {{-- Viewport Crop Interaktif (Touch & Mouse Drag) --}}
        <div id="cropper-viewport"
             class="relative mx-auto h-[260px] w-[260px] sm:h-[280px] sm:w-[280px] overflow-hidden rounded-2xl bg-slate-950 select-none touch-none cursor-grab active:cursor-grabbing border border-line/60 shadow-inner">
            {{-- Gambar yang digeser & di-zoom --}}
            <img id="cropper-img"
                 src=""
                 alt="Preview Crop"
                 class="pointer-events-none absolute left-1/2 top-1/2 max-w-none origin-center transition-none will-change-transform"
                 draggable="false">

            {{-- Overlay Masking Lingkaran (Hole cutout) --}}
            <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 280 280" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <mask id="avatar-crop-mask">
                        {{-- Putih = tampilkan background gelap --}}
                        <rect width="280" height="280" fill="white" />
                        {{-- Hitam = lubang transparan tempat foto terlihat --}}
                        <circle cx="140" cy="140" r="105" fill="black" />
                    </mask>
                </defs>
                {{-- Lapisan gelap di luar lingkaran --}}
                <rect width="280" height="280" fill="rgba(15, 23, 42, 0.65)" mask="url(#avatar-crop-mask)" />
                {{-- Garis batas panduan lingkaran --}}
                <circle cx="140" cy="140" r="105" stroke="rgba(255, 255, 255, 0.9)" stroke-width="2" stroke-dasharray="4 2" />
            </svg>

            <span class="pointer-events-none absolute bottom-2 inset-x-0 text-center text-[11px] font-medium text-white/75 drop-shadow">
                Tahan &amp; geser untuk memposisikan
            </span>
        </div>

        {{-- Kontrol Zoom & Rotasi --}}
        <div class="space-y-3 pt-1">
            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold text-muted shrink-0">Zoom</span>
                <button type="button" id="cropper-zoom-out" class="flex h-7 w-7 items-center justify-center rounded-lg border border-line bg-canvas text-xs font-bold text-ink hover:border-brand/40 transition-colors" aria-label="Perkecil">
                    &minus;
                </button>
                <input type="range"
                       id="cropper-zoom-range"
                       min="1"
                       max="3"
                       step="0.02"
                       value="1"
                       aria-label="Atur tingkat zoom foto"
                       class="w-full accent-brand h-1.5 rounded-lg bg-line cursor-pointer">
                <button type="button" id="cropper-zoom-in" class="flex h-7 w-7 items-center justify-center rounded-lg border border-line bg-canvas text-xs font-bold text-ink hover:border-brand/40 transition-colors" aria-label="Perbesar">
                    +
                </button>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <button type="button" id="cropper-rotate-btn" class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-2.5 py-1.5 font-semibold text-muted hover:text-ink hover:border-brand/40 transition-all">
                    <x-icon name="rotate-cw" class="h-3.5 w-3.5 text-brand" />
                    <span>Putar 90&deg;</span>
                </button>

                <button type="button" id="cropper-reset-btn" class="inline-flex items-center gap-1 rounded-lg border border-line bg-surface px-2.5 py-1.5 font-semibold text-muted hover:text-ink hover:border-brand/40 transition-all">
                    <span>Pusatkan</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Tombol Batal & Checklist Terapkan --}}
    <div class="flex items-center justify-end gap-2.5 border-t border-line bg-canvas/50 px-5 py-3.5">
        <button type="button" id="cropper-cancel-btn" class="btn btn-secondary text-xs sm:text-sm py-2 px-4 rounded-xl">
            Batal
        </button>
        <button type="button" id="cropper-apply-btn" class="btn btn-primary inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold py-2 px-5 rounded-xl shadow-xs">
            <x-icon name="check" class="h-4 w-4" />
            <span>Terapkan Foto</span>
        </button>
    </div>
</dialog>

<script>
    (function () {
        const dialog = document.getElementById('avatar-cropper-dialog');
        if (!dialog) return;

        const viewport = document.getElementById('cropper-viewport');
        const img = document.getElementById('cropper-img');
        const zoomRange = document.getElementById('cropper-zoom-range');
        const zoomInBtn = document.getElementById('cropper-zoom-in');
        const zoomOutBtn = document.getElementById('cropper-zoom-out');
        const rotateBtn = document.getElementById('cropper-rotate-btn');
        const resetBtn = document.getElementById('cropper-reset-btn');
        const cancelBtn = document.getElementById('cropper-cancel-btn');
        const closeBtn = document.getElementById('cropper-close-btn');
        const applyBtn = document.getElementById('cropper-apply-btn');

        const CIRCLE_DIAMETER = 210; // Diameter lingkaran panduan dalam pixel viewport (280x280)
        const OUTPUT_SIZE = 400; // Ukuran resolusi hasil potong canvas (400x400)

        let baseScale = 1;
        let zoom = 1;
        let panX = 0;
        let panY = 0;
        let rotation = 0; // 0, 90, 180, 270
        let isDragging = false;
        let dragStartX = 0;
        let dragStartY = 0;
        let initialPanX = 0;
        let initialPanY = 0;

        let activeCallback = null;
        let cancelCallback = null;
        let currentOriginalFile = null;

        function updateTransform() {
            const currentScale = baseScale * zoom;
            img.style.transform = `translate(calc(-50% + ${panX}px), calc(-50% + ${panY}px)) rotate(${rotation}deg) scale(${currentScale})`;
        }

        function resetPosition() {
            panX = 0;
            panY = 0;
            zoom = 1;
            rotation = 0;
            if (zoomRange) zoomRange.value = '1';
            updateTransform();
        }

        // Pointer / Touch / Mouse Dragging
        viewport.addEventListener('pointerdown', function (e) {
            isDragging = true;
            dragStartX = e.clientX;
            dragStartY = e.clientY;
            initialPanX = panX;
            initialPanY = panY;
            viewport.setPointerCapture(e.pointerId);
        });

        viewport.addEventListener('pointermove', function (e) {
            if (!isDragging) return;
            const dx = e.clientX - dragStartX;
            const dy = e.clientY - dragStartY;
            panX = initialPanX + dx;
            panY = initialPanY + dy;
            updateTransform();
        });

        function endDrag(e) {
            if (isDragging) {
                isDragging = false;
                try { viewport.releasePointerCapture(e.pointerId); } catch (_) {}
            }
        }
        viewport.addEventListener('pointerup', endDrag);
        viewport.addEventListener('pointercancel', endDrag);

        // Mouse Wheel Zoom
        viewport.addEventListener('wheel', function (e) {
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.08 : -0.08;
            zoom = Math.min(3, Math.max(1, zoom + delta));
            if (zoomRange) zoomRange.value = zoom.toString();
            updateTransform();
        }, { passive: false });

        // Slider & Tombol Zoom
        if (zoomRange) {
            zoomRange.addEventListener('input', function () {
                zoom = parseFloat(this.value) || 1;
                updateTransform();
            });
        }

        if (zoomInBtn) {
            zoomInBtn.addEventListener('click', function () {
                zoom = Math.min(3, zoom + 0.15);
                if (zoomRange) zoomRange.value = zoom.toString();
                updateTransform();
            });
        }

        if (zoomOutBtn) {
            zoomOutBtn.addEventListener('click', function () {
                zoom = Math.max(1, zoom - 0.15);
                if (zoomRange) zoomRange.value = zoom.toString();
                updateTransform();
            });
        }

        // Tombol Rotasi
        if (rotateBtn) {
            rotateBtn.addEventListener('click', function () {
                rotation = (rotation + 90) % 360;
                updateTransform();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', resetPosition);
        }

        // Export Canvas & Checklist Konfirmasi
        if (applyBtn) {
            applyBtn.addEventListener('click', function () {
                if (!img.naturalWidth || !img.naturalHeight) {
                    dialog.close();
                    return;
                }

                const canvas = document.createElement('canvas');
                canvas.width = OUTPUT_SIZE;
                canvas.height = OUTPUT_SIZE;
                const ctx = canvas.getContext('2d');

                // Ratio konversi dari viewport (280) ke canvas output (400)
                const ratio = OUTPUT_SIZE / CIRCLE_DIAMETER;
                const effectiveScale = baseScale * zoom * ratio;

                // Titik tengah canvas
                ctx.translate(OUTPUT_SIZE / 2, OUTPUT_SIZE / 2);
                ctx.translate(panX * ratio, panY * ratio);
                ctx.rotate((rotation * Math.PI) / 180);
                ctx.scale(effectiveScale, effectiveScale);

                // Gambar foto di tengah
                ctx.drawImage(img, -img.naturalWidth / 2, -img.naturalHeight / 2);

                canvas.toBlob(function (blob) {
                    if (blob && typeof activeCallback === 'function') {
                        const fileName = currentOriginalFile ? currentOriginalFile.name.replace(/\.[^/.]+$/, '.jpg') : 'avatar.jpg';
                        const croppedFile = new File([blob], fileName, { type: 'image/jpeg', lastModified: Date.now() });
                        activeCallback(croppedFile, URL.createObjectURL(blob));
                    }
                    dialog.close();
                }, 'image/jpeg', 0.92);
            });
        }

        function closeDialog(cancelled) {
            dialog.close();
            if (cancelled && typeof cancelCallback === 'function') {
                cancelCallback();
            }
        }

        if (cancelBtn) cancelBtn.addEventListener('click', () => closeDialog(true));
        if (closeBtn) closeBtn.addEventListener('click', () => closeDialog(true));

        // Public API untuk dipanggil dari halaman manapun
        window.AvatarCropper = {
            open: function (file, onConfirm, onCancel) {
                if (!file) return;
                currentOriginalFile = file;
                activeCallback = onConfirm;
                cancelCallback = onCancel;

                const reader = new FileReader();
                reader.onload = function (e) {
                    img.onload = function () {
                        // Hitung baseScale agar ukuran terkecil foto menutupi lingkaran panduan
                        const vpWidth = 280;
                        const minDim = Math.min(img.naturalWidth, img.naturalHeight);
                        baseScale = CIRCLE_DIAMETER / minDim;
                        resetPosition();
                        dialog.showModal();
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        };
    })();
</script>
