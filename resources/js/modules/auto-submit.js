/**
 * Form dengan atribut data-auto-submit terkirim otomatis saat sebuah kontrol berubah.
 * Kontrol boleh berada di luar <form> selama memakai atribut form="id-form".
 * Tambahkan data-no-auto pada kontrol yang tidak boleh memicu kirim (mis. kolom teks).
 */
document.addEventListener('change', (event) => {
    const control = event.target;
    const form = control.form;

    if (!form || !form.hasAttribute('data-auto-submit') || control.hasAttribute('data-no-auto')) return;

    form.requestSubmit();
});
