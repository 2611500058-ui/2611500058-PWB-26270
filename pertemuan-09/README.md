1. - menyalin artefak pertemuan 8 ke pertemuan 9 dan menaruh link url github : https://github.com/2611500058-ui/2611500058-PWB-26270/ 
2. mencoba membuat array baik di mulai dari 0 bukan 1
3. Membuat `fungsi.php` dengan fungsi `bersihkan($teks)` (cegah XSS via `htmlspecialchars`) dan `tebal($teks)` (format `<strong>`).
4. Include `fungsi.php` ke `index.php` menggunakan `include("fungsi.php")`.
5. Menyimpan data formulir ke dalam array asosiatif `$_SESSION["form_data"]` agar lebih terstruktur.
6. Menampilkan data formulir pakai `$labels` + `foreach` biar ringkas, sambil memanggil `bersihkan()` dan `tebal()`.
7. Uji keamanan: kirim `<script>alert('hai');</script>` lewat form, dipastikan tidak tereksekusi (hanya tampil sebagai teks).