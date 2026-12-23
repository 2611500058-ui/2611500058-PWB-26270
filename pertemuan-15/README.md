# PWD – Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)

## Identitas Pengembangan

| Keterangan | Isi |
| :--- | :--- |
| Mata kuliah | Pemrograman Web Dasar |
| Pertemuan | 15 |
| Topik | CRUD – DELETE melalui POST dan Persiapan UAS |
| Nama | Anggi Kharisma |
| NIM | 2611500058 |
| Direktori pengembangan | `pertemuan-15/` |
| Baseline | Kode final P14 |

## Ruang Lingkup P15

Pengembangan P15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada tabel `tbl_kontak_2611500058` serta mengintegrasikan operasi CRUD.

1. Penambahan formulir Delete pada halaman READ.
2. Pengiriman permintaan penghapusan menggunakan metode POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi *primary key*.
4. Eksekusi DELETE menggunakan MySQLi *Prepared Statement* dengan kondisi WHERE berdasarkan *primary key*.
5. Penerapan PRG dan *flash message* berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, dan DELETE pada satu tabel.
7. Identifikasi dan perbaikan galat serta pembaruan dokumentasi.
8. Pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan. Pengelolaan data lebih dari satu tabel tidak termasuk dalam pembahasan P15.

## Catatan Tahapan Pengembangan

### Tahap A – Pendahuluan

- Posisi P15: Melanjutkan aplikasi P14 dengan menambahkan operasi DELETE dan mengintegrasikan CRUD.
- Fokus pengembangan: Penghapusan data melalui POST dan integrasi CRUD pada satu tabel.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P14

- Direktori sumber: `pertemuan-14/`
- Status aplikasi: [dapat dijalankan]
- Fitur READ: [berhasil ditampilkan]
- Fitur CREATE: [berhasil]
- Fitur UPDATE: [berhasil]
- Fitur DELETE: Belum tersedia pada baseline P14.

**Catatan hasil pemeriksaan:** [Artefak P14 berhasil diperiksa, file `koneksi.php`, `fungsi.php`, dan `index.php` sudah lengkap dan dapat dijalankan. Fitur READ, CREATE, dan UPDATE pada tabel `tbl_kontak_2611500058` sudah berhasil, sedangkan fitur DELETE belum tersedia karena akan ditambahkan pada P15.]

**Status pemeriksaan:** [berhasil]

**Catatan kendala:** [tidak ada]

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:** `C:\laragon\www\pwd\[direktori-proyek]\pertemuan-15\`

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `db_pwd_2611500058.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: [berjalan dengan baik]
- MySQL: [berjalan dengan baik, database db_pwd_2611500058 dapat diakses dan tabel tbl_kontak_2611500058 tersedia]

**Alamat aplikasi P15:** `http://localhost/pwd/[direktori-proyek]/pertemuan-15/`

**Hasil pengujian aplikasi:**

- Halaman utama: [berhasil ditampilkan, data kontak dari database muncul dengan lengkap pada tabel]
- Tampilan profil dan navigasi: [berhasil ditampilkan, profil maahsiswa dan menu navigasi muncul dengan rapi dan dapat di klik]
- Penyajian data kontak: [berhasil, data kontak ditampilkan sesuai dengan isi database, lengkap dengan tombol edit]

**Catatan hasil pemeriksaan:** [basis data berhasil diperiksa dan dapat diakses.koneksi antar aplikasi dan database berjalan normal tanpa error]

**Status pemeriksaan:** [selesai diperiksa, basis data dan tabel kontak siap digunakan untuk pengembangan p15]

**Catatan kendala:** [tidak ada]

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2611500058`
- Nama tabel: `tbl_kontak_2611500058`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record pada berkas SQL: 4
- Record yang tersedia untuk pengujian: ID 1, 2, 3, dan 4

**Hasil pemeriksaan:**

- Basis data tersedia: [ya]
- Tabel kontak tersedia: [ya]
- Struktur atribut sesuai: [ya]
- Primary key dan `AUTO_INCREMENT` sesuai: Ya (berdasarkan berkas SQL)
- Record kontak tersedia: Ya (berdasarkan berkas SQL)

**Catatan hasil pemeriksaan:** [Atribut `id` menjadi identitas record pada operasi Edit dan Delete.basis data db_pwd_2611500058 dan tabel tbl_kontak_2611500058 tersedia]

**Status pemeriksaan:** [berhasil]

**Catatan kendala:** [tidak ada]

## Tahap C – Memahami Konsep dan Alur Operasi DELETE

- Operasi: DELETE berdasarkan primary key (`id`).
- Metode pengiriman: POST setelah konfirmasi pengguna.
- Pemrosesan: Validasi primary key dan MySQLi Prepared Statement.
- Penanganan hasil: PRG dan flash message berbasis session.
- Tujuan penghapusan: Satu record pada tabel `tbl_kontak_2611500058`.
- Perubahan kode: Belum dilakukan pada tahap ini.
- Status: Alur operasi DELETE telah dipahami.

```
Klik Delete -> confirm() -> POST (aksi=hapus, id) -> validasi id -> DELETE ... WHERE id = ?
-> pesan di session -> redirect index.php#contact -> tampil data terbaru dan pesan
```

## D.1 Menambahkan Aksi DELETE

- Berkas: `index.php`
- Lokasi: Pemeriksaan daftar aksi formulir POST.
- Aksi yang diizinkan: `tambah`, `update`, dan `hapus`.
- Status: selesai.

## D.2 Validasi Primary Key DELETE

- Berkas: `index.php`
- Variabel: `$idInput` dan `$idHapus`.
- Validasi: `FILTER_VALIDATE_INT` dengan minimum `1`.
- Status: Kode validasi telah ditambahkan.
- Pengujian fungsional: Dilakukan pada tahap G .

## E. Menjalankan Operasi DELETE

- Berkas: `index.php`
- Kueri: `DELETE FROM tbl_kontak_2611500058 WHERE id = ?`
- Pemrosesan: MySQLi Prepared Statement.
- Parameter: `$idHapus` dengan tipe integer.
- Pemeriksaan hasil: `mysqli_stmt_affected_rows()`.
- Penanganan hasil: Pesan keberhasilan atau kesalahan melalui session.
- Penutupan statement: `mysqli_stmt_close()`.
- Pengujian fungsional: Dilakukan pada tahap G.
- Status: Kode DELETE telah ditambahkan.

## F. Menerapkan PRG dan Flash Message

- Pengalihan: `index.php#contact` setelah pemrosesan DELETE.
- Pola: Post-Redirect-Get (PRG).
- Pesan: Keberhasilan dan kesalahan melalui session.
- Penampilan pesan: Menggunakan mekanisme flash message P14.
- Pengujian fungsional: Dilakukan pada tahap G.
- Status: Pemeriksaan kode selesai.

## G. Menambahkan Formulir DELETE

- Berkas: `index.php` dan `style.css`.
- Formulir: POST dengan nilai `aksi` dan `id`.
- Konfirmasi: JavaScript `confirm()`.
- Tampilan: Tombol Edit dan Delete pada setiap record.
- Pengujian pembatalan penghapusan (pilih Cancel): [data tidak terhapus dan tetap tampil didaftar kontak, tidak muncul pesan flash]
- Pengujian penghapusan dan pesan flash: [Berhasil menampilkan pesan "kontak berhasil dihapus" setelah menekan tombol DELETE dan memilih OK pada konfirmasi]
- Pemeriksaan data setelah halaman dimuat ulang: [data yang dihapus sudah tidak tampil didaftar kontak dan tidak kembali muncul stelah direfresh]
- Status: [berhasil]

## Perbaikan Galat

| Temuan | Perbaikan |
| :--- | :--- |
| ID yang salah saat menyimpan perubahan tidak menampilkan tombol "Kembali ke formulir tambah" | ID salah atau tidak ditemukan diarahkan ke halaman edit sehingga pesan dan tombol tampil |
| Pesan validasi (misalnya semester 20) tampil di bawah formulir | Pesan dipindahkan ke bawah tautan profil GitHub |

## H. Persiapan UAS

- Ruang lingkup: Pengembangan aplikasi CRUD satu tabel.
- Materi: HTML, CSS, PHP, MySQLi, validasi, session, PRG, dan Git/GitHub.
- Durasi UAS: 100 menit.
- Lingkungan pengerjaan: Laragon dan localhost.
- Pengumpulan: Repositori GitHub dan LMS.
- Status: [persiapan teknis dan materi telah diperiksa. ]
