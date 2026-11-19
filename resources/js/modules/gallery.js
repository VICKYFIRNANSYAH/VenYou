/**
 * Galeri foto venue: klik miniatur untuk mengganti foto utama.
 * [data-gallery] > [data-gallery-main] (img), [data-gallery-caption], [data-gallery-thumb data-src data-caption]
 */
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const main = gallery.querySelector('[data-gallery-main]');
    const caption = gallery.querySelector('[data-gallery-caption]');
    const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            main.src = thumb.dataset.src;
            main.alt = thumb.dataset.caption;
            if (caption) caption.textContent = thumb.dataset.caption;

            thumbs.forEach((t) => {
                const active = t === thumb;
                t.classList.toggle('border-brand', active);
                t.classList.toggle('border-transparent', !active);
                t.classList.toggle('opacity-80', !active);
            });
        });
    });
});
