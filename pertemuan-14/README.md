1. menyiapkan direktori dan lingkungan pengembangan pertemuan-14 dari hasil pertemuan-13
2. memperbaiki prefill formulir edit agar membaca nilai dari record basis data
3. menambahkan field tersembunyi id (kunci utama) pada formulir edit
4. memeriksa metode POST dan memvalidasi kunci utama sebelum data diproses
5. menambahkan normalisasi/sanitasi masukan dan validasi berdasarkan daftar nilai yang diizinkan
6. menjalankan UPDATE dengan MySQLi prepared statement dan kondisi WHERE id
7. menerapkan PRG, flash message, serta mempertahankan old input saat validasi atau UPDATE gagal
8. memverifikasi hasil perubahan melalui halaman READ dan menguji kondisi berhasil dan gagal
9. memperbarui README.md pertemuan 14

## Skenario pengujian (isi kolom Hasil setelah dijalankan di localhost)

| No | Skenario | Hasil yang diharapkan | Hasil |
|----|----------|-----------------------|-------|
| 1 | Edit data valid, ubah nama | Flash sukses, READ menampilkan nama baru | |
| 2 | Simpan tanpa mengubah apa pun | Flash "Tidak ada perubahan" | |
| 3 | Edit dengan nama 2 karakter / email salah | Daftar galat tampil, formulir edit tetap terisi masukan terakhir | |
| 4 | Buka `index.php?id=abc` atau `?id=-1` | Pesan "ID yang diminta tidak valid." | |
| 5 | Buka `index.php?id=999` | Pesan data tidak ditemukan | |
| 6 | Hapus input hidden id lalu kirim | Diproses sebagai tambah data, bukan mengubah record lain | |
| 7 | Ubah nilai hidden id menjadi `abc` lewat DevTools | Pesan "ID yang dikirim tidak valid." | |
| 8 | Ubah hidden id ke ID yang tidak ada | Pesan data tidak ditemukan, tidak ada data berubah | |
| 9 | Muat ulang halaman setelah UPDATE berhasil | Tidak ada pengiriman ulang formulir (PRG) | |
