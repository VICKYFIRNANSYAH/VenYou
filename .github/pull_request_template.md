## Apa yang berubah?
- ...

## Mengapa?
- ...

## Cara menguji
1. ...

## Checklist
- [ ] Sudah menjalankan `./vendor/bin/pint --dirty`
- [ ] Sudah menjalankan `php artisan test` dan semuanya lolos
- [ ] Sudah menjalankan `npm run build` tanpa error
- [ ] Controller tipis (validasi di FormRequest, logika bisnis di Service)
- [ ] Tidak ada query di dalam loop (N+1) dan tidak ada kredensial atau data pribadi di kode
- [ ] Tampilan memakai layout dan token tema proyek, serta benar di mode terang, gelap, dan ponsel
- [ ] Migration baru (bukan mengubah migration lama) bila skema berubah
- [ ] Dokumentasi dan `CHANGELOG.md` diperbarui bila perlu
