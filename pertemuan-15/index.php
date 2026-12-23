<?php
session_start();
require_once("koneksi.php");
include("fungsi.php");

$edit_data = null;

// P14: pesan khusus bila ID pada URL salah (ditampilkan pada halaman edit, tanpa redirect).
$pesan_edit_error = null;

if (isset($_GET['id'])) {
    $id_edit = is_string($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;

    if ($id_edit === false) {
        // Bukan bilangan bulat (mis. "abc", "1.5", kosong).
        $pesan_edit_error = "ID data tidak valid.";
    } else {
        // Bilangan bulat apa pun (termasuk 0 dan negatif) dicari; bila tidak ada dianggap tidak ditemukan.
        $sql_edit = "SELECT * FROM tbl_kontak_2611500058 WHERE id = ?";
        $stmt_edit = mysqli_prepare($koneksi, $sql_edit);

        if ($stmt_edit) {
            mysqli_stmt_bind_param($stmt_edit, "i", $id_edit);
            mysqli_stmt_execute($stmt_edit);
            $result_edit = mysqli_stmt_get_result($stmt_edit);
            $edit_data = mysqli_fetch_assoc($result_edit);
            mysqli_stmt_close($stmt_edit);

            if (!$edit_data) {
                $edit_data = null;
                $pesan_edit_error = "Data kontak dengan ID " . $id_edit . " tidak ditemukan.";
            }
        } else {
            $pesan_edit_error = "Gagal menyiapkan kueri edit.";
        }
    }
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aksiForm = is_string($_POST["aksi"] ?? null) ? $_POST["aksi"] : "";

    // P15: menambahkan aksi hapus.
    if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) {
        $_SESSION["form_errors"] = ["Aksi formulir tidak valid."];
        header("Location: index.php#contact");
        exit;
    }

    // P15: Memvalidasi primary key sebelum proses DELETE.
    if ($aksiForm === "hapus") {
        $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
        $idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        if ($idHapus === false) {
            $_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."];
            unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
        } else {
            $sqlDelete = "DELETE FROM tbl_kontak_2611500058 WHERE id = ?";
            $stmtDelete = mysqli_prepare($koneksi, $sqlDelete);

            if (!$stmtDelete) {
                $_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."];
                unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
            } else {
                mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);

                if (mysqli_stmt_execute($stmtDelete)) {
                    if (mysqli_stmt_affected_rows($stmtDelete) === 1) {
                        $_SESSION["status_validasi"] = "Data berhasil dihapus.";
                        unset($_SESSION["form_errors"], $_SESSION["old_input"]);
                    } else {
                        $_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."];
                        unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                    }
                } else {
                    $_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."];
                    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                }

                mysqli_stmt_close($stmtDelete);
            }
        }

        header("Location: index.php#contact");
        exit;
    }

    // P14: Memvalidasi primary key sebelum proses UPDATE.
    $modeUpdate = $aksiForm === "update";
    $idUpdate = null;

    if ($modeUpdate) {
        $idUpdate = validasiId($_POST["id"] ?? null);
        if ($idUpdate === false) {
            $_SESSION["form_errors"] = ["ID yang dikirim tidak valid."];
            header("Location: index.php#contact");
            exit;
        }
    }

    // Normalisasi/sanitasi masukan sebelum divalidasi dan disimpan.
    $nama = normalisasiSatuBaris(is_string($_POST["nama"] ?? null) ? $_POST["nama"] : "");
    $email = strtolower(normalisasiSatuBaris(is_string($_POST["email"] ?? null) ? $_POST["email"] : ""));
    $semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
    $tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
    $jenisPesan = strtolower(is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "");
    $prodi = strtoupper(is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "");
    $pesan = normalisasiBanyakBaris(is_string($_POST["pesan"] ?? null) ? $_POST["pesan"] : "");

    $minatMasukan = $_POST["minat"] ?? [];
    if (!is_array($minatMasukan)) { $minatMasukan = []; }
    // Hanya nilai yang ada pada daftar yang diizinkan, urutan dibakukan.
    $minat = array_values(array_intersect(DAFTAR_MINAT, $minatMasukan));
    $minatStr = implode(", ", $minat);

    $semesterInt = filter_var($semesterForm, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 14]]);
    $tanggalObj = DateTime::createFromFormat("Y-m-d", $tanggal);
    $tanggalValid = $tanggalObj && $tanggalObj->format("Y-m-d") === $tanggal;

    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 50) {
        $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }
    if (mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if ($semesterInt === false) {
        $errors[] = "Semester harus berupa angka 1-14.";
    }
    if (!$tanggalValid) {
        $errors[] = "Tanggal wajib diisi dengan format yang valid.";
    }
    if (!in_array($jenisPesan, DAFTAR_JENIS_PESAN, true)) {
        $errors[] = "Jenis pesan wajib dipilih.";
    }
    if (empty($minatStr)) {
        $errors[] = "Pilih minimal satu topik minat.";
    }
    if (!in_array($prodi, DAFTAR_PRODI, true)) {
        $errors[] = "Program studi wajib dipilih.";
    }
    if (mb_strlen($pesan) < 1 || mb_strlen($pesan) > 300) {
        $errors[] = "Pesan harus diisi (maks 300 karakter).";
    }

    // Halaman tujuan bila proses tidak berhasil: formulir edit (UPDATE) atau formulir kosong (INSERT).
    $tujuanGagal = $modeUpdate ? "index.php?id=" . $idUpdate . "#contact" : "index.php#contact";
    $inputLama = [
        'id' => $idUpdate, 'nama' => $nama, 'email' => $email, 'semester' => $semesterForm,
        'tanggal' => $tanggal, 'jenis_pesan' => $jenisPesan,
        'minat' => $minat, 'prodi' => $prodi, 'pesan' => $pesan
    ];

    if (!empty($errors)) {
        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $inputLama;
        header("Location: " . $tujuanGagal);
        exit;
    }

    if ($modeUpdate) {
        // Pastikan record yang akan diubah memang ada.
        $stmtCek = mysqli_prepare($koneksi, "SELECT id FROM tbl_kontak_2611500058 WHERE id = ?");
        $ada = false;
        if ($stmtCek) {
            mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
            mysqli_stmt_execute($stmtCek);
            $ada = (bool) mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCek));
            mysqli_stmt_close($stmtCek);
        }
        if (!$ada) {
            $_SESSION["form_errors"] = ["Data kontak dengan ID $idUpdate tidak ditemukan."];
            header("Location: index.php#contact");
            exit;
        }

        $sql = "UPDATE tbl_kontak_2611500058 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        $berhasil = false;
        $baris = 0;

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssisssssi", $nama, $email, $semesterInt, $tanggal, $jenisPesan, $minatStr, $prodi, $pesan, $idUpdate);
            $berhasil = mysqli_stmt_execute($stmt);
            $baris = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
        }

        if ($berhasil) {
            $_SESSION["status_validasi"] = $baris > 0
                ? "Data kontak ID $idUpdate berhasil diperbarui!"
                : "Tidak ada perubahan pada data kontak ID $idUpdate.";
            header("Location: index.php#contact");
        } else {
            // UPDATE gagal: pertahankan masukan agar formulir edit terisi kembali.
            $_SESSION["form_errors"] = ["Gagal memperbarui data."];
            $_SESSION["old_input"] = $inputLama;
            header("Location: " . $tujuanGagal);
        }
        exit;
    }

    $sql = "INSERT INTO tbl_kontak_2611500058 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    $berhasil = false;

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssisssss", $nama, $email, $semesterInt, $tanggal, $jenisPesan, $minatStr, $prodi, $pesan);
        $berhasil = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    if ($berhasil) {
        $_SESSION["status_validasi"] = "Data berhasil disimpan!";
    } else {
        $_SESSION["form_errors"] = ["Gagal menyimpan data."];
        $_SESSION["old_input"] = $inputLama;
    }
    header("Location: index.php#contact");
    exit;
}

// Mengambil pesan sementara dari session setelah redirect.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$old_input = $_SESSION["old_input"] ?? [];

// Menghapus data sementara agar hanya ditampilkan satu kali.
unset($_SESSION["form_errors"], $_SESSION["status_validasi"], $_SESSION["old_input"]);

// P14: masukan lama pada mode edit hanya dipakai bila milik record yang sedang dibuka.
if ($edit_data && (($old_input['id'] ?? null) != $edit_data['id'])) {
    $old_input = [];
}
if (!$edit_data && isset($old_input['id'])) {
    $old_input = [];
}

$query = "SELECT * FROM tbl_kontak_2611500058 ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
	die("Kueri gagal: " . mysqli_error($koneksi));
}

$dataKontak = [];
while ($baris = mysqli_fetch_assoc($result)) {
	$dataKontak[] = $baris;
}

$nim = "2611500058";
$namaMahasiswa = "Anggi Kharisma";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "2611500058-ui";

$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>

			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; ?>.</p>

			<img src="img/foto-profil.jpg.jpeg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
				<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
				<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
				<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
				<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
				<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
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
				</ol>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++;
					}
					?>
				</ol>
			</article>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.
			</p>

			<?php if ($statusValidasi !== ""): ?>
				<div class="form-feedback-success flash-message">
					<?= bersihkan($statusValidasi) ?>
				</div>
			<?php endif; ?>

			<?php if (!empty($errors)): ?>
				<div class="form-feedback-error error-container">
					<ul>
						<?php foreach ($errors as $error): ?>
							<li><?= bersihkan($error) ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
<?php
$nilaiForm = !empty($old_input) ? $old_input : ($edit_data ?? []);
$minatForm = [];
if (!empty($old_input)) {
  $minatForm = $old_input['minat'] ?? [];
} elseif ($edit_data) {
  $minatForm = array_filter(array_map('trim', explode(",", (string)$edit_data['minat'])));
}
?>
<?php if ($edit_data): ?>
<h3>Edit Kontak - ID <?= bersihkan($edit_data['id']) ?></h3>
<?php endif; ?>
			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>
				<input type="hidden" name="aksi" value="<?= $edit_data ? 'update' : 'tambah' ?>" />
				<?php if ($edit_data): ?>
					<input type="hidden" name="id" value="<?= bersihkan($edit_data['id']) ?>" />
				<?php endif; ?>
				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />
					<input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" value="<?= bersihkan($nilaiForm['nama'] ?? '') ?>" required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />
					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" value="<?= bersihkan($nilaiForm['email'] ?? '') ?>" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />
					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" value="<?= bersihkan($nilaiForm['semester'] ?? '') ?>" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />
					<input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= bersihkan($nilaiForm['tanggal'] ?? '') ?>" required />
				</div>

				<div class="form-group">
					<p>Jenis Pesan</p>
					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" <?= (strcasecmp($nilaiForm['jenis_pesan'] ?? '', 'pertanyaan') === 0) ? 'checked' : '' ?> required />
					<label for="pertanyaan">Pertanyaan</label>
					<input type="radio" id="saran" name="jenis_pesan" value="saran" <?= (strcasecmp($nilaiForm['jenis_pesan'] ?? '', 'saran') === 0) ? 'checked' : '' ?> />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>
					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= in_array('HTML', $minatForm, true) ? 'checked' : '' ?> />
					<label for="minat-html">HTML</label>
					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= in_array('CSS', $minatForm, true) ? 'checked' : '' ?> />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />
					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI" <?= (($nilaiForm['prodi'] ?? '') === 'SI') ? 'selected' : '' ?>>Sistem Informasi</option>
						<option value="TI" <?= (($nilaiForm['prodi'] ?? '') === 'TI') ? 'selected' : '' ?>>Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group">
					<label for="pesan">Pesan</label><br />
					<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required><?= bersihkan($nilaiForm['pesan'] ?? '') ?></textarea>
				</div>

				<?php if ($pesan_edit_error !== null): ?>
					<button type="button" onclick="window.location.href='index.php#contact'">Kembali ke formulir tambah</button>
					<p class="form-feedback" data-form-feedback aria-live="polite"><?= bersihkan($pesan_edit_error) ?></p>
				<?php else: ?>
					<button type="submit"><?= $edit_data ? "Simpan Perubahan" : "Kirim" ?></button>
					<?php if ($edit_data): ?>
						<a class="btn-cancel" href="index.php#contact">Batal Edit</a>
					<?php else: ?>
						<button type="reset">Batal</button>
					<?php endif; ?>
					<p class="form-feedback" data-form-feedback aria-live="polite"></p>
				<?php endif; ?>
			</form>

			<article id="hasilKontak" class="submission-result" aria-live="polite">
				<h3>Data Kontak dari Basis Data</h3>
				
				<?php if (empty($dataKontak)): ?>
					<p>Belum ada data kontak yang tersimpan.</p>
				<?php else: ?>
					<?php foreach ($dataKontak as $data): ?>
  <section>
    <p><strong>ID:</strong> <?= bersihkan($data['id']) ?></p>
    <p><strong>Nama:</strong> <?= bersihkan($data['nama']) ?></p>
    <p><strong>Email:</strong> <?= bersihkan($data['email']) ?></p>
    <p><strong>Semester:</strong> <?= bersihkan($data['semester']) ?></p>
    <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data['tanggal']) ?></p>
    <p><strong>Jenis Pesan:</strong> <?= bersihkan($data['jenis_pesan']) ?></p>
    <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data['minat']) ?></p>
    <p><strong>Program Studi:</strong> <?= bersihkan($data['prodi']) ?></p>
    <p><strong>Pesan:</strong> <?= nl2br(bersihkan($data['pesan'])) ?></p>
    <!-- P13/P15 -->
    <div class="aksi-data">
      <a class="btn-edit" href="index.php?id=<?= bersihkan($data['id']) ?>#contact">Edit</a>
      <form action="index.php" method="post"
        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
        <input type="hidden" name="aksi" value="hapus" />
        <input type="hidden" name="id" value="<?= bersihkan($data['id']) ?>" />
        <button class="btn-delete" type="submit">Delete</button>
      </form>
    </div>
  </section>
<?php endforeach; ?>
				<?php endif; ?>
			</article>
		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>