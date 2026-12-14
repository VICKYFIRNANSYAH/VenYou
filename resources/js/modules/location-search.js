/**
 * Tombol "lokasi saya" pada form pencarian venue: isi lat/lng lalu urutkan dari yang terdekat.
 * Koordinat dibulatkan 3 desimal (sekitar 100 m) karena ikut tertulis di URL.
 */
const setValue = (form, name, value) => {
    let control = form.elements.namedItem(name);

    if (!control) {
        control = Object.assign(document.createElement('input'), { type: 'hidden', name });
        form.append(control);
    }

    if (control.tagName === 'SELECT' && !control.querySelector(`option[value="${value}"]`)) {
        control.add(new Option(value, value));
    }

    control.value = value;
};

const warn = (message) => (window.notify ? window.notify('warning', message) : window.alert(message));

document.addEventListener('click', (event) => {
    const clear = event.target.closest('[data-locate-clear]');
    if (clear?.form) {
        setValue(clear.form, 'lat', '');
        setValue(clear.form, 'lng', '');
        setValue(clear.form, 'sort', 'recommended');
        clear.form.requestSubmit();
        return;
    }

    const button = event.target.closest('[data-locate]');
    if (!button?.form) return;

    if (!navigator.geolocation) {
        warn('Browser ini tidak mendukung deteksi lokasi.');
        return;
    }

    button.disabled = true;
    button.setAttribute('aria-busy', 'true');

    navigator.geolocation.getCurrentPosition(
        ({ coords }) => {
            setValue(button.form, 'lat', coords.latitude.toFixed(3));
            setValue(button.form, 'lng', coords.longitude.toFixed(3));
            setValue(button.form, 'sort', 'nearest');
            button.form.requestSubmit();
        },
        () => {
            button.disabled = false;
            button.removeAttribute('aria-busy');
            warn('Lokasi tidak bisa dibaca. Izinkan akses lokasi di browser atau ketik nama kotanya.');
        },
        { maximumAge: 300000, timeout: 8000 },
    );
});
