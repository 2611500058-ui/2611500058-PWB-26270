# Pertemuan 7: Pemrosesan Formulir PHP

Nama: Anggi Kharisma (2611500058)

## Tahap 1: Baseline P6
- Menyalin index.php, style.css, script.js, dan img dari pertemuan-06.
- Hasil:Berhasil

## Tahap 2: Uji localhost
- Membandingkan halaman pertemuan-07 dengan pertemuan-06.
- Hasil: berhasil dijalankan dan data yang dikirm langsung muncul 

## Tahap 3: Parameter GET
- Membaca $_GET['nama'] di index.php.
- Memperbaiki meta charset, tag <ol>, dan penutup </main>.
- Hasil:berhasil

## Tahap 4: Kirim formulir GET
- Menambahkan contactForm.submit() di script.js.
- Hasil:peringatan muncul ketika salah stu tidak diisi dan dikirim

## Tahap 5: Demonstrasi GET
- Menyalin index.php menjadi indexGet.php dan mengubah action formulir.
- Hasil:berhasil

## Tahap 6: Formulir utama POST
- Mengubah method formulir di index.php menjadi post.
- Hasil:Berhasil. Ctrl+U menunjukkan method="post", tampilan formulir, navigasi, dan tombol tetap ada.

## Tahap 7: Menerima data POST
- Mengganti $_GET menjadi $_POST di index.php.
- Hasil:Berhasil. Nama tampil di atas halaman dan tidak muncul di URL.

## Tahap 8: Semua input dan checkbox
- Membaca semua input POST, mengubah checkbox menjadi minat[], menyesuaikan script.js.
- Hasil: berhasil

## Tahap 9: Validasi PHP
- Menambah normalisasi, validasi, dan pesan kesalahan.
- Hasil: Berhasil. Pesan kesalahan PHP muncul untuk formulir kosong dan email salah.

## Tahap 10: Keluaran aman
- Menampilkan data POST dengan htmlspecialchars().
- Hasil: Berhasil. Data tampil dan <b>Mahasiswa</b> muncul sebagai teks biasa.

## Tahap 11: Session dan PRG
- Menambah session dan pola Post-Redirect-Get.
- Hasil: Berhasil. Data tetap tampil setelah dimuat ulang tanpa permintaan kirim ulang.