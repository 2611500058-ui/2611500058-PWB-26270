<?php
// UTS: session dipakai untuk PRG dan menyimpan data peminjaman
session_start();

$daftarFasilitas = ["Ruang Kelas", "Aula", "Laboratorium Komputer", "Proyektor"];

// UTS: pemrosesan formulir Peminjaman Fasilitas dengan metode POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["form"] ?? "") === "peminjaman") {
    // Normalisasi/sanitasi masukan
    $penanggungJawab = is_string($_POST["penanggung_jawab"] ?? null) ? trim(preg_replace('/\s+/', ' ', $_POST["penanggung_jawab"])) : "";
    $fasilitas = is_string($_POST["fasilitas"] ?? null) ? trim($_POST["fasilitas"]) : "";
    $tanggalPinjam = is_string($_POST["tanggal_pinjam"] ?? null) ? trim($_POST["tanggal_pinjam"]) : "";
    $durasi = is_string($_POST["durasi"] ?? null) ? trim($_POST["durasi"]) : "";
    $keperluan = is_string($_POST["keperluan"] ?? null) ? trim(str_replace("\r\n", "\n", $_POST["keperluan"])) : "";

    // Validasi PHP
    $errors = [];
    if (mb_strlen($penanggungJawab) < 3 || mb_strlen($penanggungJawab) > 50) {
        $errors[] = "Nama penanggung jawab harus diisi 3 sampai 50 karakter.";
    }
    if (!in_array($fasilitas, $daftarFasilitas, true)) {
        $errors[] = "Pilih jenis fasilitas.";
    }
    $cekTanggal = DateTime::createFromFormat("Y-m-d", $tanggalPinjam);
    if (!$cekTanggal || $cekTanggal->format("Y-m-d") !== $tanggalPinjam) {
        $errors[] = "Tanggal peminjaman harus diisi dengan benar.";
    }
    if (filter_var($durasi, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) === false) {
        $errors[] = "Durasi peminjaman harus berupa angka jam, minimal 1.";
    }
    if (mb_strlen($keperluan) < 1 || mb_strlen($keperluan) > 300) {
        $errors[] = "Keperluan harus diisi, maksimal 300 karakter.";
    }

    $data = [
        "penanggung_jawab" => $penanggungJawab,
        "fasilitas" => $fasilitas,
        "tanggal_pinjam" => $tanggalPinjam,
        "durasi" => $durasi,
        "keperluan" => $keperluan
    ];

    if (empty($errors)) {
        $_SESSION["daftar_peminjaman"][] = $data;
        $_SESSION["sukses_peminjaman"] = "Permohonan peminjaman berhasil diproses.";
    } else {
        $_SESSION["errors_peminjaman"] = $errors;
        $_SESSION["old_peminjaman"] = $data;
    }

    // Post-Redirect-Get (PRG)
    header("Location: index.php#peminjaman");
    exit;
}

// UTS: ambil data dari session, pesan hanya ditampilkan satu kali
$daftarPeminjaman = $_SESSION["daftar_peminjaman"] ?? [];
$errorsPeminjaman = $_SESSION["errors_peminjaman"] ?? [];
$suksesPeminjaman = $_SESSION["sukses_peminjaman"] ?? "";
$oldPeminjaman = $_SESSION["old_peminjaman"] ?? [];
unset($_SESSION["errors_peminjaman"], $_SESSION["sukses_peminjaman"], $_SESSION["old_peminjaman"]);

// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2611500058";
$namaMahasiswa = "Anggi kharisma";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;
const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "2611500058-ui";
// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";
// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
$keteranganSemester = "Semester menengah";
} else {
$keteranganSemester = "Semester akhir";
}
$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik
Informatika" : "Lainnya");
// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
case "SI":
    $fokusProgramStudi = "Sistem informasi dan proses bisnis";
break;
case "TI":
$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
break;
default:
$fokusProgramStudi = "Belum ditentukan";
}?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" 
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <header>
    <div class="header-top">
        <h1>Profil Mahasiswa</h1>

        <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka navigasi" aria-controls="navMenu"
            aria-expanded="false">
            &#9776;
        </button>
</div>

        <nav>
                 <ul id="navMenu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#peminjaman">Peminjaman Fasilitas</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
</header>

    <main>
        <section id="home">
            <h2>Selamat Datang</h2>
            <p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah
<strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik;
?>.</p>
            <img src="img/foto-profil.jpg.jpeg" alt="foto profil Anggi Kharisma" width="150">
        </section>

        <section id="about">
            <h2>Tentang Saya</h2>
            <article>
                <h3>Profil Singkat</h3>
                <p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
                <p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
                <p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
                <p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
                <p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
                <p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
                <p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan;
?></p>

                <p>Saya mahasiswa Program Studi Teknik Informatika</p>

                <h3>Target Belajar</h3>
                <?php
// Perulangan for tanpa array; materi larik dibahas pada P9.
for ($i = 1; $i <= 5; $i++) {
echo "<li>Target belajar ke-" . $i . ": ";
switch ($i) {
case 1:
echo "Memahami sintaks dasar PHP.";
break;
case 2:
echo "Menggunakan variabel dan konstanta.";
break;
case 3:
echo "Menerapkan operator dan percabangan.";
break;
case 4:
echo "Menggunakan perulangan for dan while.";
break;
default:
echo "Belum dipetakan";
break;
}
echo "</li>";
}
?>
<h3>Semester (Perulangan while):</h3>
<ol>
<?php
$nomorSemester = 1;
while ($nomorSemester <= 3) {
echo "<li>Semester " . $nomorSemester . "</li>";
$nomorSemester++; // operator penugasan
}
?>
                    <li>Memahami struktur HTML5.</li>
                    <li>Menyusun halaman web semantik.</li>
                    <li>Memvalidasi dokumen HTML.</li>
                </ol>
            </article>
        </section>

        <section id="peminjaman">
            <h2>Permohonan Peminjaman Fasilitas Kampus</h2>

            <?php if ($suksesPeminjaman !== ""): ?>
                <p class="form-feedback-success"><?= htmlspecialchars($suksesPeminjaman) ?></p>
            <?php endif; ?>

            <?php if (!empty($errorsPeminjaman)): ?>
                <ul class="form-feedback-error">
                    <?php foreach ($errorsPeminjaman as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form id="peminjamanForm" action="index.php" method="post" novalidate>
                <input type="hidden" name="form" value="peminjaman">

                <div class="form-group">
                    <label for="penanggung-jawab">Nama Penanggung Jawab</label><br>
                    <input class="input-form" type="text" id="penanggung-jawab" name="penanggung_jawab"
                        placeholder="Masukkan nama penanggung jawab" minlength="3" maxlength="50"
                        value="<?= htmlspecialchars($oldPeminjaman["penanggung_jawab"] ?? "") ?>" required>
                </div>

                <div class="form-group">
                    <label for="fasilitas">Jenis Fasilitas</label><br>
                    <select class="input-form" id="fasilitas" name="fasilitas" required>
                        <option value="">-- Pilih Jenis Fasilitas --</option>
                        <?php foreach ($daftarFasilitas as $pilihan): ?>
                            <option value="<?= htmlspecialchars($pilihan) ?>" <?= (($oldPeminjaman["fasilitas"] ?? "") === $pilihan) ? "selected" : "" ?>><?= htmlspecialchars($pilihan) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal-pinjam">Tanggal Peminjaman</label><br>
                    <input class="input-form" type="date" id="tanggal-pinjam" name="tanggal_pinjam"
                        value="<?= htmlspecialchars($oldPeminjaman["tanggal_pinjam"] ?? "") ?>" required>
                </div>

                <div class="form-group">
                    <label for="durasi">Durasi Peminjaman (jam)</label><br>
                    <input class="input-form" type="number" id="durasi" name="durasi" min="1"
                        value="<?= htmlspecialchars($oldPeminjaman["durasi"] ?? "") ?>" required>
                </div>

                <div class="form-group">
                    <label for="keperluan">Keperluan Peminjaman</label><br>
                    <textarea class="input-form" id="keperluan" name="keperluan" maxlength="300"
                        placeholder="Tulis keperluan peminjaman" required><?= htmlspecialchars($oldPeminjaman["keperluan"] ?? "") ?></textarea>
                </div>

                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>
                <p id="peminjamanFeedback"></p>
            </form>

            <h3>Data Permohonan Peminjaman</h3>
            <?php if (empty($daftarPeminjaman)): ?>
                <p>Belum ada data permohonan.</p>
            <?php else: ?>
                <?php foreach ($daftarPeminjaman as $nomor => $pinjam): ?>
                    <article class="data-peminjaman">
                        <p><strong>Permohonan ke-<?= $nomor + 1 ?></strong></p>
                        <p>Nama Penanggung Jawab: <?= htmlspecialchars($pinjam["penanggung_jawab"]) ?></p>
                        <p>Jenis Fasilitas: <?= htmlspecialchars($pinjam["fasilitas"]) ?></p>
                        <p>Tanggal Peminjaman: <?= htmlspecialchars($pinjam["tanggal_pinjam"]) ?></p>
                        <p>Durasi: <?= htmlspecialchars($pinjam["durasi"]) ?> jam</p>
                        <p>Keperluan: <?= nl2br(htmlspecialchars($pinjam["keperluan"])) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section id="contact">
            <h2>Kontak</h2>
            <p>
Kunjungi
<a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.
</p>
            <form id="contactForm" action="index.php" method="get" novalidate>
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label><br>
                    <input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap"
                        minlength="3" maxlength="50" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label><br />
                    <input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com"
                        required>
                </div>

                <div class="form-group">
                    <label for="semester">Semester</label><br>
                    <input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required>
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Kunjungan</label><br>
                    <input class="input-form" type="date" id="tanggal" name="tanggal" required>
                </div>

                <div class="form-group">
                    <p>Jenis Pesan</p>
                    <input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required>
                    <label for="pertanyaan">Pertanyaan</label>
                    <input type="radio" id="saran" name="jenis_pesan" value="saran">
                    <label for="saran">Saran</label>
                </div>

                <div class="form-group">
                    <p>Topik yang Diminati</p>
                    <input type="checkbox" id="minat-html" name="minat" value="HTML">
                    <label for="minat-html">HTML</label>
                    <input type="checkbox" id="minat-css" name="minat" value="CSS">
                    <label for="minat-css">CSS</label>
                </div>

                <div class="form-group">
                    <label for="prodi">Program Studi</label><br>
                    <select class="input-form" id="prodi" name="prodi" required>
                        <option value="">-- Pilih Program Studi --</option>
                        <option value="SI">Sistem Informasi</option>
                        <option value="TI">Teknik Informatika</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label><br>
                    <textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda"
                        required></textarea>
 </div>

                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>
                <p id="formFeedback"></p>
            </form>
        </section>

    <footer>
        <p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
    </footer>
    <script src="script.js"></script>
</body>

</html>