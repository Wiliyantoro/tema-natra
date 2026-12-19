Catatan Rilis v2612.1.0 (belum dirilis) :

### KEAMANAN :
1. Perbaiki XSS: ganti output kasar (`{!! !!}`) dengan `@json()` untuk data JavaScript di widgets/peta_wilayah_desa (`$desa['path']`) dan widgets/keuangan (`$widget_keuangan['data']`).
2. Catatan risiko widget HTML custom (posisi.blade.php) — output kasar disengaja agar HTML admin dapat dirender; isi widget harus disaring saat disimpan.

### TEKNIS :
1. Upgrade aset front-end: jQuery 1.11.1 → 3.7.1, Bootstrap JS 3.3.1 → 3.4.1, Bootstrap CSS → 3.3.7, FontAwesome 4.2.0 → 4.7.0 (disinkronkan dengan OpenSID v2612.0.1).
2. Perbaiki overlay header: ganti div overlay terpisah (`rgba(31, 41, 55, 0.6)`) dengan CSS linear-gradient pada `background-image` header, hanya diterapkan saat ada latar header (`latar_website`), opacity 0.4 — menghilangkan efek overlay gelap yang tidak merata di halaman publik.
3. Perbaiki layout halaman: hapus nested `<div class="container">` di `header.blade.php` (double container dengan `template.blade.php`), ganti outer container di `template.blade.php` menjadi `site-wrapper` dengan padding konsisten `0 15px` dan `overflow: auto`, tambah `margin-bottom: 20px` pada header serta `margin-top: 20px` pada konten — memperbaiki jarak header dan artikel yang nempel, serta batas kiri yang tidak selaras dengan header.
4. Perbaiki latar belakang website 404: `$latar_website` hanya berisi nama file (mis. `latar_website.jpg`) tanpa path lengkap, sehingga URL relatif tidak ditemukan. Kini dibangun dengan `asset('front/css/images/' . setting('latar_website'))` dan dirender via `@if` di Blade agar tidak ada double curly braces — URL benar dan gambar latar dapat dimuat.
5. **Desain modern & elegan**: buat `assets/css/natra-modern.css` dengan CSS Variables (palet Indigo Slate), system font stack, komponen card/badge/button yang konsisten, dan spacing yang lebih luas. Perbarui `header.blade.php` (branding rapi, search box modern), `main_menu.blade.php` (navigasi dropdown elegan, sticky), `footer.blade.php` (footer 3 kolom dengan sosial media), dan `template.blade.php` (layout utama dengan site-wrapper, main, footer terpisah).
6. CSS modern di-inline ke `commons/meta.blade.php` karena `theme_asset()` mengembalikan 404 pada sebagian instalasi (nginx tanpa route `/theme_asset`), sehingga desain tetap tampil tanpa bergantung file eksternal; referensi `natra-modern.css` dihapus dari `source_css`.
7. **Modernisasi komponen sisa**: `commons/mobile_menu.blade.php` (merah `#e64946` → gradient Indigo Slate, hover transparan, indentasi level 2–4 konsisten), `commons/category_menu.blade.php` (panel putih + aksen primary, tombol toggle primary, atribut `aria-expanded`/`aria-controls`), `commons/404.blade.php` (warna merah → variabel tema), `commons/loading_screen.blade.php` (ring spinner memakai `--natra-primary`, hilang saat `DOMContentLoaded`/`load` dengan batas aman 1,2 detik alih-alih selalu 1,5 detik), `partials/sidebar.blade.php` (tombol Layanan Mandiri hijau → outline primary), dan `commons/style.blade.php` (default `warna_dasar` `#e64946` → `#4f46e5`).
8. **Popup pengumuman defensif**: `partials/pengumuman.blade.php` membungkus `pengumuman()` dengan `try/catch` + validasi array, sehingga kegagalan helper (query diblokir core, tabel belum dimigrasi, atau data kosong) tidak lagi menjatuhkan seluruh beranda dengan galat 500 "Tema mengambil data langsung dari database". Warna aksen popup mengikuti `--natra-primary`.
9. **Optimasi aset**: hapus `assets/css/font-awesome.min.css` yang dimuat ganda (tema + assets core, keduanya FontAwesome 4.7.0 identik 31.020 byte) — kini hanya 1× per halaman. Hapus 3 file CSS mati tanpa referensi: `natra-modern.css` (15.291 byte, sudah digantikan CSS inline di `meta.blade.php`), `theme.css` (3.769 byte, duplikat `theme.min.css`), dan `style.css` (27.880 byte, duplikat `style.min.css`) — hemat ~47 KB dari paket distribusi.
2. Hapus duplikasi aset: FontAwesome 2×, Fancybox CDN 2×.
3. Hapus shim IE (html5shiv / respond.js).
4. Sync THEME_VERSION ke v2612.0.1 di commons/meta.blade.php.
5. Konsolideri paginasi: 4 varian → 2 aktif (pagination manual untuk 5 halaman-tema, pagination_default untuk artikel); hapus pagination-tailwind + paging (tidak ada referensi).

Catatan Rilis v2612.0.1 :

### KOMPATIBILITAS :
1. Sinkronisasi versi tema dengan OpenSID v2612.0.1 (theme.json versi 2612.0.1; label RETIRED dihapus karena pengembangan dilanjutkan).

### TEKNIS :
1. Tambah view aktivasi (resources/views/aktivasi.blade.php) agar aktivasi tema dari admin tidak error 500 (view theme::aktivasi sebelumnya tidak ada).

Catatan Rilis v2611.0.0 :

### KOMPATIBILITAS :
1. Penyesuaian kompatibilitas OpenSID 2611: 27 view baru di-port dari Esensi v2610 (laporan bulanan, laporan perkembangan, pengumuman, widget video, sidenav statistik, data-tamu, apbdes, artikel, komentar, headline, widget area/posisi, dan 14 commons) — paritas view 100% dengan Esensi.
2. Template kini memakai commons/header, commons/footer, dan loading_screen baru; sticky share di halaman detail artikel.
3. Verifikasi live di OpenSID v2611.0.2: homepage, artikel, laporan bulanan, laporan perkembangan, statistik, pembangunan, peta, dan pengaduan semua 200.

### PERBAIKAN :
1. Versi footer diperbarui ke v2611.0.0 (fallback THEME_VERSION di commons/meta.blade.php + theme.json; core tidak mendefinisikan THEME_VERSION, jadi footer mengikuti nilai fallback — sebelumnya hardcode v2409.0.0 yang salah).
2. Gambar Bsre di footer 404 (path ganda assets/assets/) — diperbaiki.
3. Include corona-widget/corona-local yang tidak ada filenya — dihapus.
4. Peta: PENGATURAN_WILAYAH dan PENGATURAN_INFRASTRUKTUR tampil sebagai string 'Array' sehingga layer default tidak aktif — kini @json, checkbox layer tercentang benar.
5. Kolom cari double-escape (a"b tampil a&amp;quot;b) — diperbaiki.
6. Token CSRF (anti-csrf.js + jquery.cookie) ke-load 2x di tiap halaman — kini 1x.
7. Peta: label marker kantor kini 'Kantor {sebutan_desa}' (argumen ke-6 set_marker_desa_content, mengikuti Esensi 2611.1.0 / #12214) — sebelumnya label default 'Kantor Desa' meski sebutan desa bukan Desa.

### KEAMANAN :
1. Pesan flash notifikasi (success/error/warning/information) di pengaduan kini escaped — sebelumnya raw.
2. Nama menu dinamis kini escaped — sebelumnya raw.

### TEKNIS :
1. Hapus 6 file mati tanpa referensi: partials/footer_top, footer_bottom, menu_head, header, header2, widgets/jadwal_sholat.
2. Menu Pengaduan lokal ditambah sebagai fixture uji (verifikasi form + flash pengaduan live).

Catatan Rilis v2409.0.0 :

### TEKNIS :
1. Penyesuaian halaman statis.
2. Penyesuaian halaman 404.
3. Penyesuaian judul halaman statistik.
