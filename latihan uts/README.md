saya melakukan penyalinan artefak p6 untuk menjadi baseline
menguji fitur pada p7,hasilnya jalan seperti p6

## UTS - Formulir Permohonan Peminjaman Fasilitas Kampus
1. menambahkan menu Peminjaman Fasilitas pada navigasi
2. menambahkan section dan formulir peminjaman sebelum section#contact, dengan tampilan mengikuti section#contact
3. menambahkan validasi JavaScript pada formulir peminjaman
4. memproses formulir dengan metode POST, normalisasi masukan, dan validasi PHP
5. menerapkan PRG dengan session, htmlspecialchars(), dan menampilkan daftar permohonan

## Hasil pengujian (isi kolom Hasil setelah dijalankan di localhost)

| No | Skenario | Hasil yang diharapkan | Hasil |
|----|----------|-----------------------|-------|
| 1 | Klik menu Peminjaman Fasilitas | Menuju section peminjaman | |
| 2 | Kirim formulir kosong | Pesan validasi JavaScript tampil, data tidak terkirim | |
| 3 | Kirim data valid | Pesan berhasil, data tampil di daftar | |
| 4 | Muat ulang setelah berhasil | Data tidak bertambah ganda (PRG) | |
| 5 | Kirim data tidak valid dengan JavaScript dimatikan | Daftar galat PHP tampil, isian tetap ada | |
| 6 | Isi nama dengan tag HTML | Tampil sebagai teks biasa | |
| 7 | Tekan Batal pada formulir kosong yang sudah diisi | Isian kembali kosong | |
| 8 | Uji menu lain dan formulir Kontak | Berfungsi seperti sebelumnya | |
