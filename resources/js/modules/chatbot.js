// Modul widget floating chatbot VenYou (khusus pengguna yang sudah login).

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

const el = (tag, className, text) => {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined && text !== null) node.textContent = String(text);
    return node;
};

function renderFormattedText(container, text) {
    const lines = String(text || '').split('\n');
    lines.forEach((line, lineIdx) => {
        const parts = line.split(/(\*\*[^*]+\*\*)/g);
        parts.forEach((part) => {
            if (part.startsWith('**') && part.endsWith('**') && part.length > 4) {
                container.appendChild(el('strong', 'font-semibold', part.slice(2, -2)));
            } else if (part) {
                container.appendChild(document.createTextNode(part));
            }
        });
        if (lineIdx < lines.length - 1) {
            container.appendChild(document.createElement('br'));
        }
    });
}

const dateKey = (date) => {
    const pad = (n) => String(n).padStart(2, '0');
    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
};

// Label pemisah tanggal ala aplikasi chat: Hari ini, Kemarin, nama hari (< 7 hari), lalu tanggal lengkap.
const dateLabel = (key) => {
    const [year, month, day] = key.split('-').map(Number);
    const date = new Date(year, month - 1, day);
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const diffDays = Math.round((today - date) / 86400000);

    if (diffDays === 0) return 'Hari ini';
    if (diffDays === 1) return 'Kemarin';
    if (diffDays > 1 && diffDays < 7) return date.toLocaleDateString('id-ID', { weekday: 'long' });
    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
};

function initChatbot() {
    const root = document.getElementById('venyou-chatbot');
    if (!root) return;

    const panel = document.getElementById('chatbot-panel');
    const launcher = document.getElementById('chatbot-launcher');
    const closeBtn = document.getElementById('chatbot-close-btn');
    const locateBtn = document.getElementById('chatbot-locate-btn');
    const resetBtn = document.getElementById('chatbot-reset-btn');
    const nearestChip = document.getElementById('chatbot-nearest-chip');
    const messagesBox = document.getElementById('chatbot-messages');
    const form = document.getElementById('chatbot-form');
    const input = document.getElementById('chatbot-input');
    const submitBtn = document.getElementById('chatbot-submit-btn');
    const locationBar = document.getElementById('chatbot-location-bar');
    const locationText = document.getElementById('chatbot-location-text');
    const toggleAreaBtn = document.getElementById('chatbot-toggle-area-btn');
    const areaBar = document.getElementById('chatbot-area-bar');
    const closeAreaBtn = document.getElementById('chatbot-close-area-btn');
    const statusDot = document.getElementById('chatbot-status-dot');
    const statusText = document.getElementById('chatbot-status-text');

    const urls = {
        history: root.dataset.historyUrl,
        send: root.dataset.sendUrl,
        nearest: root.dataset.nearestUrl,
        book: root.dataset.bookUrl,
        reset: root.dataset.resetUrl,
        terms: root.dataset.termsUrl,
    };

    let loaded = false;
    let isBusy = false;
    let isConfigured = root.dataset.configured === '1';
    let coords = { latitude: null, longitude: null };
    let userDefaults = { name: '', phone: '', email: '' };

    const scrollToBottom = () => {
        messagesBox.scrollTop = messagesBox.scrollHeight;
    };

    const setBusy = (state) => {
        isBusy = state;
        input.disabled = state;
        submitBtn.disabled = state;
    };

    const updateStatusBadge = (configured) => {
        isConfigured = Boolean(configured);
        if (!statusDot || !statusText) return;
        statusDot.classList.toggle('bg-emerald-300', isConfigured);
        statusDot.classList.toggle('bg-rose-300', !isConfigured);
        statusText.textContent = isConfigured ? 'On' : 'Off';
    };

    updateStatusBadge(isConfigured);

    // --- Tombol bisa digeser (tahan lalu seret), posisi diingat di perangkat ---
    const POS_KEY = 'venyou-chatbot-pos';
    const clampPos = (x, y) => {
        const r = root.getBoundingClientRect();
        return [
            Math.min(Math.max(8, x), window.innerWidth - r.width - 8),
            Math.min(Math.max(8, y), window.innerHeight - r.height - 8),
        ];
    };
    const setPos = (x, y) => {
        [x, y] = clampPos(x, y);
        root.style.left = `${x}px`;
        root.style.top = `${y}px`;
        root.style.right = 'auto';
        root.style.bottom = 'auto';
    };
    // Panel dibuka ke sisi yang masih punya ruang (atas/bawah, kiri/kanan).
    const placePanel = () => {
        const r = root.getBoundingClientRect();
        const w = panel.offsetWidth;
        const h = panel.offsetHeight;
        const below = r.top < h + 20 && window.innerHeight - r.bottom > r.top;
        const alignLeft = r.right < w + 8;
        panel.style.top = below ? '100%' : 'auto';
        panel.style.bottom = below ? 'auto' : '100%';
        panel.style.marginTop = below ? '0.75rem' : '0';
        panel.style.marginBottom = below ? '0' : '0.75rem';
        panel.style.left = alignLeft ? '0' : 'auto';
        panel.style.right = alignLeft ? 'auto' : '0';
        panel.style.transformOrigin = `${below ? 'top' : 'bottom'} ${alignLeft ? 'left' : 'right'}`;
    };
    try {
        const saved = JSON.parse(localStorage.getItem(POS_KEY) || 'null');
        if (saved) setPos(saved.x, saved.y);
    } catch (e) { /* abaikan */ }
    window.addEventListener('resize', () => {
        if (root.style.left) {
            const r = root.getBoundingClientRect();
            setPos(r.left, r.top);
        }
        if (panel.hasAttribute('data-open')) placePanel();
    });

    let drag = null;
    let justDragged = false;
    launcher.style.touchAction = 'none';
    launcher.addEventListener('pointerdown', (e) => {
        if (e.button !== undefined && e.button !== 0) return;
        const r = root.getBoundingClientRect();
        drag = { sx: e.clientX, sy: e.clientY, ox: r.left, oy: r.top, moved: false, id: e.pointerId };
    });
    launcher.addEventListener('pointermove', (e) => {
        if (!drag) return;
        const dx = e.clientX - drag.sx;
        const dy = e.clientY - drag.sy;
        if (!drag.moved && Math.hypot(dx, dy) < 6) return;
        if (!drag.moved) {
            drag.moved = true;
            launcher.setPointerCapture(drag.id);
            root.style.transition = 'none';
        }
        setPos(drag.ox + dx, drag.oy + dy);
        if (panel.hasAttribute('data-open')) placePanel();
    });
    const endDrag = () => {
        if (!drag) return;
        if (drag.moved) {
            justDragged = true;
            setTimeout(() => { justDragged = false; }, 0);
            const r = root.getBoundingClientRect();
            try { localStorage.setItem(POS_KEY, JSON.stringify({ x: r.left, y: r.top })); } catch (e) { /* abaikan */ }
        }
        drag = null;
    };
    launcher.addEventListener('pointerup', endDrag);
    launcher.addEventListener('pointercancel', endDrag);
    // Dari keyboard: panah menggeser tombol.
    launcher.addEventListener('keydown', (e) => {
        const step = e.shiftKey ? 40 : 12;
        const d = { ArrowLeft: [-step, 0], ArrowRight: [step, 0], ArrowUp: [0, -step], ArrowDown: [0, step] }[e.key];
        if (!d || !e.altKey) return;
        e.preventDefault();
        const r = root.getBoundingClientRect();
        setPos(r.left + d[0], r.top + d[1]);
        const r2 = root.getBoundingClientRect();
        try { localStorage.setItem(POS_KEY, JSON.stringify({ x: r2.left, y: r2.top })); } catch (er) { /* abaikan */ }
        if (panel.hasAttribute('data-open')) placePanel();
    });

    const togglePanel = async (open) => {
        const shouldOpen = open ?? !panel.hasAttribute('data-open');
        if (shouldOpen) placePanel();
        panel.toggleAttribute('data-open', shouldOpen);
        launcher.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');

        if (shouldOpen && !loaded) {
            await loadHistory();
        }
        if (shouldOpen) {
            setTimeout(() => input.focus(), 60);
            scrollToBottom();
        }
    };

    const appendWelcome = () => {
        appendMessage({
            role: 'assistant',
            content: 'Halo! Saya Asisten VenYou. Mau cari rekomendasi lapangan, lokasi terdekat, cek jadwal, atau langsung booking?',
            metadata: {},
            created_at: '',
        });
    };

    const loadHistory = async () => {
        try {
            const res = await fetch(urls.history, { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            userDefaults = data.user || userDefaults;
            updateStatusBadge(Boolean(data.configured));
            messagesBox.innerHTML = '';

            if (!data.messages || data.messages.length === 0) {
                appendWelcome();
            } else {
                data.messages.forEach((msg) => appendMessage(msg));
            }
            loaded = true;
            scrollToBottom();
        } catch {
            appendMessage({
                role: 'assistant',
                content: 'Gagal memuat riwayat percakapan. Silakan muat ulang halaman.',
                metadata: {},
            });
        }
    };

    const buildVenueCards = (venues) => {
        const wrap = el('div', 'mt-2 space-y-2');
        venues.forEach((v) => {
            const card = el('div', 'rounded-xl border border-line bg-surface p-3 shadow-xs space-y-1.5');
            const top = el('div', 'flex items-start justify-between gap-2');
            const titleWrap = el('div', 'min-w-0');
            titleWrap.appendChild(el('p', 'font-bold text-ink text-xs leading-snug', v.name));
            titleWrap.appendChild(el('p', 'text-[11px] text-muted', `${v.sport} · ${v.area || v.city}`));
            top.appendChild(titleWrap);

            if (v.distance_km !== null && v.distance_km !== undefined) {
                top.appendChild(el('span', 'shrink-0 rounded bg-brand-soft px-2 py-0.5 text-[10px] font-semibold text-brand', `${v.distance_km} km`));
            } else if (v.rating) {
                top.appendChild(el('span', 'shrink-0 rounded bg-canvas px-2 py-0.5 text-[10px] font-semibold text-ink', `★ ${v.rating}`));
            }
            card.appendChild(top);

            const meta = el('div', 'flex items-center justify-between text-[11px] text-muted');
            meta.appendChild(el('span', 'font-semibold text-brand', v.price_formatted));
            meta.appendChild(el('span', '', v.open_hours || ''));
            card.appendChild(meta);

            const actions = el('div', 'flex items-center gap-2 pt-1');
            const link = el('a', 'btn btn-secondary !py-1 !px-2.5 !text-[11px]', 'Lihat Jadwal');
            link.href = v.url;
            actions.appendChild(link);

            const bookBtn = el('button', 'btn btn-primary !py-1 !px-2.5 !text-[11px]', 'Cek & Pesan');
            bookBtn.hidden = v.bisa_dipesan === false;
            bookBtn.type = 'button';
            bookBtn.addEventListener('click', () => {
                sendPrompt(`Saya ingin booking di ${v.name} (slug: ${v.slug}), tolong tampilkan jadwal yang tersedia.`);
            });
            actions.appendChild(bookBtn);

            card.appendChild(actions);
            wrap.appendChild(card);
        });
        return wrap;
    };

    const buildBookingDraftForm = (draft) => {
        const card = el('form', 'mt-2 rounded-xl border border-brand/30 bg-surface p-3 shadow-xs space-y-2.5');
        card.noValidate = true;

        const header = el('div', 'border-b border-line pb-2');
        header.appendChild(el('span', 'text-[10px] font-bold uppercase tracking-wider text-brand', 'Konfirmasi Data Pemesan'));
        header.appendChild(el('p', 'font-bold text-ink text-xs mt-0.5', `${draft.venue_name} · ${draft.court_name}`));
        header.appendChild(el('p', 'text-[11px] text-muted', `${draft.date_label} · ${draft.time_range} (${draft.duration} jam)`));
        header.appendChild(el('p', 'text-xs font-bold text-brand mt-1', `Total: ${draft.total_formatted}`));
        card.appendChild(header);

        const draftSuffix = Math.random().toString(36).slice(2, 8);
        const makeField = (labelText, name, type, value, placeholder, required = true) => {
            const box = el('div', 'space-y-1');
            const inputId = `chatbot-${name}-${draftSuffix}`;
            const lbl = el('label', 'block text-[11px] font-semibold text-ink', labelText);
            lbl.htmlFor = inputId;
            const fld = el('input', 'input !py-1.5 !text-xs');
            fld.id = inputId;
            fld.type = type;
            fld.name = name;
            fld.value = value || '';
            fld.placeholder = placeholder;
            fld.required = required;
            box.appendChild(lbl);
            box.appendChild(fld);
            return { box, fld };
        };

        const defaults = draft.defaults || userDefaults;
        const nameField = makeField('Nama lengkap', 'customer_name', 'text', defaults.customer_name || userDefaults.name, 'Nama sesuai identitas');
        const phoneField = makeField('Nomor WhatsApp', 'customer_phone', 'tel', defaults.customer_phone || userDefaults.phone, '081234567890');
        const emailField = makeField('Email', 'customer_email', 'email', defaults.customer_email || userDefaults.email, 'nama@email.com');
        const notesField = makeField('Catatan (opsional)', 'notes', 'text', '', 'Contoh: butuh bola cadangan', false);

        card.appendChild(nameField.box);
        card.appendChild(phoneField.box);
        card.appendChild(emailField.box);
        card.appendChild(notesField.box);

        const agreeWrap = el('label', 'flex items-start gap-2 rounded-lg border border-line bg-canvas p-2 text-[11px] text-muted cursor-pointer');
        const agreeCheck = el('input', 'mt-0.5 h-3.5 w-3.5 shrink-0 accent-brand');
        agreeCheck.type = 'checkbox';
        agreeCheck.name = 'agree';
        agreeCheck.value = '1';
        agreeWrap.appendChild(agreeCheck);

        const agreeText = el('span', '');
        agreeText.appendChild(document.createTextNode('Saya menyetujui '));
        const termsLink = el('a', 'font-semibold text-brand hover:underline', 'syarat & ketentuan');
        termsLink.href = urls.terms;
        termsLink.target = '_blank';
        agreeText.appendChild(termsLink);
        agreeText.appendChild(document.createTextNode(` (slot ditahan ${draft.hold_minutes} menit).`));
        agreeWrap.appendChild(agreeText);
        card.appendChild(agreeWrap);

        const errorBox = el('p', 'hidden text-[11px] font-medium text-danger');
        card.appendChild(errorBox);

        const submitBookingBtn = el('button', 'btn btn-primary w-full !py-2 !text-xs', 'Konfirmasi & Buat Pesanan');
        submitBookingBtn.type = 'submit';
        card.appendChild(submitBookingBtn);

        card.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorBox.classList.add('hidden');
            submitBookingBtn.disabled = true;
            submitBookingBtn.textContent = 'Memproses pesanan...';

            const payload = {
                court_id: draft.court_id,
                date: draft.date,
                start_hour: draft.start_hour,
                duration: draft.duration,
                customer_name: nameField.fld.value.trim(),
                customer_phone: phoneField.fld.value.trim(),
                customer_email: emailField.fld.value.trim(),
                notes: notesField.fld.value.trim() || null,
                agree: agreeCheck.checked ? 1 : 0,
            };

            try {
                const res = await fetch(urls.book, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();

                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    errorBox.textContent = firstErr || data.message || 'Gagal membuat pesanan.';
                    errorBox.classList.remove('hidden');
                    submitBookingBtn.disabled = false;
                    submitBookingBtn.textContent = 'Konfirmasi & Buat Pesanan';
                    return;
                }

                card.querySelectorAll('input, button').forEach((node) => {
                    node.disabled = true;
                });
                submitBookingBtn.textContent = 'Pesanan Dibuat';
                if (data.message) {
                    appendMessage(data.message);
                    scrollToBottom();
                }
            } catch {
                errorBox.textContent = 'Terjadi gangguan jaringan saat mengirim pesanan.';
                errorBox.classList.remove('hidden');
                submitBookingBtn.disabled = false;
                submitBookingBtn.textContent = 'Konfirmasi & Buat Pesanan';
            }
        });

        return card;
    };

    const buildConfirmedBookingCard = (booking) => {
        const card = el('div', 'mt-2 rounded-xl border border-success/40 bg-success/5 p-3 space-y-2');
        card.appendChild(el('span', 'inline-block rounded bg-success/15 px-2 py-0.5 text-[10px] font-bold text-success', `Kode: ${booking.code}`));
        card.appendChild(el('p', 'font-bold text-ink text-xs', `${booking.venue_name} · ${booking.court_name}`));
        card.appendChild(el('p', 'text-[11px] text-muted', `${booking.date_label} · ${booking.time_range}`));
        card.appendChild(el('p', 'text-xs font-bold text-ink', `Total: ${booking.total_formatted}`));

        const actions = el('div', 'flex flex-wrap gap-2 pt-1');
        const payLink = el('a', 'btn btn-primary !py-1.5 !px-3 !text-[11px]', 'Lanjut Pembayaran');
        payLink.href = booking.payment_url;
        actions.appendChild(payLink);

        const profileLink = el('a', 'btn btn-secondary !py-1.5 !px-3 !text-[11px]', 'Lihat di Profil');
        profileLink.href = booking.profile_url;
        actions.appendChild(profileLink);

        card.appendChild(actions);
        return card;
    };

    // Sisipkan pemisah bila tanggal pesan berbeda dari pemisah terakhir.
    const appendDateSeparator = (key) => {
        const separators = messagesBox.querySelectorAll('[data-chat-date]');
        // Perbarui label lama agar tetap benar bila halaman dibiarkan terbuka melewati tengah malam.
        separators.forEach((node) => {
            node.firstElementChild.textContent = dateLabel(node.dataset.chatDate);
        });

        if (separators[separators.length - 1]?.dataset.chatDate === key) return;

        const row = el('div', 'flex justify-center');
        row.dataset.chatDate = key;
        row.appendChild(el('span', 'rounded-lg border border-line bg-surface px-3 py-1 text-[10px] font-semibold text-muted shadow-xs', dateLabel(key)));
        messagesBox.appendChild(row);
    };

    const appendMessage = (msg) => {
        // Pesan lokal (sapaan, pesan baru, galat) belum punya tanggal dari server.
        appendDateSeparator(msg.created_date || dateKey(new Date()));

        const isUser = msg.role === 'user';
        const row = el('div', `flex flex-col ${isUser ? 'items-end' : 'items-start'}`);
        const bubble = el(
            'div',
            isUser
                ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-brand px-3.5 py-2.5 text-brand-ink shadow-xs leading-relaxed'
                : 'max-w-[92%] rounded-2xl rounded-bl-sm border border-line bg-surface px-3.5 py-2.5 text-ink shadow-xs leading-relaxed'
        );

        renderFormattedText(bubble, msg.content);
        row.appendChild(bubble);

        const meta = msg.metadata || {};
        if (!isUser && Array.isArray(meta.venues) && meta.venues.length > 0) {
            row.appendChild(buildVenueCards(meta.venues));
        }
        if (!isUser && meta.booking_draft) {
            row.appendChild(buildBookingDraftForm(meta.booking_draft));
        }
        if (!isUser && meta.confirmed_booking) {
            row.appendChild(buildConfirmedBookingCard(meta.confirmed_booking));
        }

        messagesBox.appendChild(row);
    };

    const appendTyping = () => {
        const row = el('div', 'flex items-start', null);
        row.id = 'chatbot-typing';
        const bubble = el('div', 'rounded-2xl rounded-bl-sm border border-line bg-surface px-3.5 py-2 text-[11px] text-muted', 'Sedang mencari informasi...');
        row.appendChild(bubble);
        messagesBox.appendChild(row);
        scrollToBottom();
    };

    const removeTyping = () => {
        document.getElementById('chatbot-typing')?.remove();
    };

    const showLocationBar = (text) => {
        locationBar.classList.remove('hidden');
        locationBar.classList.add('flex');
        locationText.textContent = text;
    };

    const getPositionOnce = (options) => new Promise((resolve, reject) => {
        navigator.geolocation.getCurrentPosition(resolve, reject, options);
    });

    const requestLocation = async () => {
        if (!navigator.geolocation) {
            showLocationBar('GPS browser tidak didukung — pilih area');
            areaBar?.classList.remove('hidden');
            return false;
        }

        showLocationBar('Mendeteksi lokasi kamu...');

        try {
            let pos;
            try {
                // Coba deteksi cepat (kompatibel dengan desktop Windows & Wi-Fi positioning)
                pos = await getPositionOnce({ enableHighAccuracy: false, maximumAge: 300000, timeout: 6000 });
            } catch {
                pos = await getPositionOnce({ enableHighAccuracy: true, maximumAge: 60000, timeout: 6000 });
            }

            coords = {
                latitude: Number(pos.coords.latitude.toFixed(6)),
                longitude: Number(pos.coords.longitude.toFixed(6)),
            };
            showLocationBar(`Lokasi aktif (${coords.latitude}, ${coords.longitude})`);
            areaBar?.classList.add('hidden');
            return true;
        } catch (err) {
            const denied = err && err.code === 1;
            showLocationBar(denied ? 'Izin GPS ditolak — pilih area patokan' : 'Lokasi GPS tidak tersedia — pilih area');
            areaBar?.classList.remove('hidden');
            return false;
        }
    };

    const sendNearest = async (areaQuery = null) => {
        if (isBusy) return;
        setBusy(true);

        const labelText = areaQuery
            ? `Carikan venue terdekat dari ${areaQuery}.`
            : 'Carikan venue olahraga terdekat dari lokasi saya saat ini.';
        appendMessage({ role: 'user', content: labelText, metadata: {} });
        appendTyping();

        try {
            const res = await fetch(urls.nearest, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: JSON.stringify({
                    latitude: areaQuery ? null : coords.latitude,
                    longitude: areaQuery ? null : coords.longitude,
                    location_query: areaQuery,
                }),
            });
            const data = await res.json();
            removeTyping();

            if (!res.ok) {
                appendMessage({
                    role: 'assistant',
                    content: data.message || 'Gagal mencari venue terdekat.',
                    metadata: {},
                });
            } else if (data.assistant_message) {
                appendMessage(data.assistant_message);
                if (data.assistant_message.metadata?.request_location) {
                    areaBar?.classList.remove('hidden');
                }
            }
        } catch {
            removeTyping();
            appendMessage({
                role: 'assistant',
                content: 'Koneksi terputus saat mencari venue terdekat.',
                metadata: {},
            });
        } finally {
            setBusy(false);
            scrollToBottom();
            input.focus();
        }
    };

    const sendPrompt = async (text) => {
        const trimmed = text.trim();
        if (!trimmed || isBusy) return;

        setBusy(true);
        appendMessage({ role: 'user', content: trimmed, metadata: {} });
        input.value = '';
        appendTyping();

        try {
            const res = await fetch(urls.send, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: JSON.stringify({
                    message: trimmed,
                    latitude: coords.latitude,
                    longitude: coords.longitude,
                }),
            });
            const data = await res.json();
            removeTyping();

            if (!res.ok) {
                appendMessage({
                    role: 'assistant',
                    content: data.message || 'Maaf, asisten sedang tidak dapat dihubungi.',
                    metadata: {},
                });
            } else if (data.assistant_message) {
                appendMessage(data.assistant_message);
            }
        } catch {
            removeTyping();
            appendMessage({
                role: 'assistant',
                content: 'Koneksi terputus saat menghubungi server. Coba lagi sebentar.',
                metadata: {},
            });
        } finally {
            setBusy(false);
            scrollToBottom();
            input.focus();
        }
    };

    launcher.addEventListener('click', () => {
        if (justDragged) return;
        togglePanel();
    });
    closeBtn.addEventListener('click', () => togglePanel(false));
    root.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && panel.hasAttribute('data-open')) {
            togglePanel(false);
            launcher.focus();
        }
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        sendPrompt(input.value);
    });

    root.querySelectorAll('[data-chat-prompt]').forEach((btn) => {
        btn.addEventListener('click', () => sendPrompt(btn.dataset.chatPrompt || ''));
    });

    locateBtn.addEventListener('click', async () => {
        const ok = await requestLocation();
        if (ok) {
            await sendNearest();
        }
    });

    toggleAreaBtn?.addEventListener('click', () => {
        areaBar?.classList.toggle('hidden');
    });

    closeAreaBtn?.addEventListener('click', () => {
        areaBar?.classList.add('hidden');
    });

    root.querySelectorAll('[data-chat-area]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const area = btn.dataset.chatArea || '';
            if (!area) return;
            showLocationBar(`Area patokan: ${area}`);
            areaBar?.classList.add('hidden');
            await sendNearest(area);
        });
    });

    nearestChip.addEventListener('click', async () => {
        if (coords.latitude === null) {
            const ok = await requestLocation();
            if (!ok) return;
        }
        await sendNearest();
    });

    resetBtn.addEventListener('click', async () => {
        if (isBusy) return;
        await fetch(urls.reset, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
        });
        messagesBox.innerHTML = '';
        appendWelcome();
    });
}

document.addEventListener('DOMContentLoaded', initChatbot);
