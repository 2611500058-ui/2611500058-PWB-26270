<?php
session_start();
require_once("koneksi.php");
include("fungsi.php");
$edit_data = null; // Variabel untuk menampung data yang akan diedit

// E.1. Menerima Parameter ID Menggunakan $_GET
if (isset($_GET['id'])) {
    // E.2. Validasi ID Menggunakan FILTER_VALIDATE_INT
    $id_edit = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    
    // E.3. Menangani ID Tidak Valid
    if ($id_edit === false || $id_edit <= 0) {
        $_SESSION['errors'] = ["ID yang diminta tidak valid."];
        header("Location: index.php#contact");
        exit;
    }

    // F.1 & F.2. Menentukan Kueri SELECT & Menyiapkan Statement
    $sql_edit = "SELECT * FROM tbl_kontak_2611500058 WHERE id = ?";
    $stmt_edit = mysqli_prepare($koneksi, $sql_edit);

    if ($stmt_edit) {
        // F.3. Mengikat Parameter ID
        mysqli_stmt_bind_param($stmt_edit, "i", $id_edit);
        
        // F.4. Menjalankan Kueri
        mysqli_stmt_execute($stmt_edit);
        
        // F.5. Menangani Hasil Record
        $result_edit = mysqli_stmt_get_result($stmt_edit);
        $edit_data = mysqli_fetch_assoc($result_edit);
        
        // F.6. Memeriksa Kondisi Data Tidak Ditemukan
        if (!$edit_data) {
            $_SESSION['errors'] = ["Data kontak dengan ID $id_edit tidak ditemukan."];
            header("Location: index.php#contact");
            exit;
        }
        
        mysqli_stmt_close($stmt_edit);
    } else {
        $_SESSION['errors'] = ["Gagal menyiapkan kueri edit."];
    }
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
    $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
    $semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
    $tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
    $jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
    $prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
    $pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

    $minat = $_POST["minat"] ?? [];
    if (!is_array($minat)) { $minat = []; }
    $minatStr = implode(", ", $minat); 

    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if (!is_numeric($semesterForm) || $semesterForm < 1 || $semesterForm > 14) {
        $errors[] = "Semester harus berupa angka 1-14.";
    }
    if (empty($tanggal)) {
        $errors[] = "Tanggal wajib diisi.";
    }
    if (empty($jenisPesan)) {
        $errors[] = "Jenis pesan wajib dipilih.";
    }
    if (empty($minatStr)) {
        $errors[] = "Pilih minimal satu topik minat.";
    }
    if (empty($prodi)) {
        $errors[] = "Program studi wajib dipilih.";
    }
    if (strlen($pesan) < 1 || strlen($pesan) > 300) {
        $errors[] = "Pesan harus diisi (maks 300 karakter).";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO tbl_kontak_2611500058 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssisssss", $nama, $email, $semesterForm, $tanggal, $jenisPesan, $minatStr, $prodi, $pesan);
            
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Data berhasil disimpan!'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal menyimpan data.'];
            }
            mysqli_stmt_close($stmt);
        }

        header("Location: index.php#contact");
        exit;
    } else {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = [
            'nama' => $nama, 'email' => $email, 'semester' => $semesterForm,
            'tanggal' => $tanggal, 'jenis_pesan' => $jenisPesan,
            'minat' => $minat, 'prodi' => $prodi, 'pesan' => $pesan
        ];
        
        header("Location: index.php#contact");
        exit;
    }
}

$old_input = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

$query = "SELECT * FROM tbl_kontak_2611500058 ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
	die("Kueri gagal: " . mysqli_error($koneksi));
}

$data_kontak = [];
while ($baris = mysqli_fetch_assoc($result)) {
	$data_kontak[] = $baris;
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

			<?php if (isset($_SESSION['flash'])): ?>
				<div class="form-feedback-<?= $_SESSION['flash']['type'] ?>" style="margin-bottom: 15px; font-weight: bold; padding: 10px; border: 1px solid <?= $_SESSION['flash']['type'] == 'success' ? 'green' : 'red' ?>;">
					<?= htmlspecialchars($_SESSION['flash']['msg']) ?>
				</div>
				<?php unset($_SESSION['flash']); ?>
			<?php endif; ?>

			<?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
				<div class="form-feedback-error" style="margin-bottom: 15px;">
					<ul>
						<?php foreach ($_SESSION['errors'] as $error): ?>
							<li><?= htmlspecialchars($error) ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php unset($_SESSION['errors']); ?>
			<?php endif; ?>
<?php if ($edit_data): ?>
    <!-- FORM EDIT MUNCUL DI SINI -->
    <div style="background-color: #fff3cd; padding: 15px; border: 1px solid #ffeeba; margin-bottom: 20px;">
        <h3>Edit Data Kontak (ID: <?= bersihkan($edit_data['id']) ?>)</h3>
        <p><em>*Catatan: Penyimpanan perubahan belum aktif di P13.</em></p>
        
        <?php 
            // G.2. Mengubah Data Minat menjadi Array untuk Prefill Checkbox
            $minat_edit_array = explode(", ", $edit_data['minat']); 
        ?>

        <!-- G.4. Menampilkan Nilai Awal pada Input -->
        <div class="form-group">
            <label>Nama Lengkap</label><br />
            <input class="input-form" type="text" value="<?= bersihkan($edit_data['nama']) ?>" disabled />
        </div>
        
        <div class="form-group">
            <label>Email</label><br />
            <input class="input-form" type="email" value="<?= bersihkan($edit_data['email']) ?>" disabled />
        </div>

        <div class="form-group">
            <label>Semester</label><br />
            <input class="input-form" type="number" value="<?= bersihkan($edit_data['semester']) ?>" disabled />
        </div>

        <div class="form-group">
            <label>Tanggal</label><br />
            <input class="input-form" type="date" value="<?= bersihkan($edit_data['tanggal']) ?>" disabled />
        </div>

        <div class="form-group">
            <p>Jenis Pesan</p>
            <input type="radio" <?= ($edit_data['jenis_pesan'] == 'pertanyaan') ? 'checked' : '' ?> disabled /> Pertanyaan
            <input type="radio" <?= ($edit_data['jenis_pesan'] == 'saran') ? 'checked' : '' ?> disabled /> Saran
        </div>

        <div class="form-group">
            <p>Topik yang Diminati</p>
            <input type="checkbox" <?= in_array('HTML', $minat_edit_array) ? 'checked' : '' ?> disabled /> HTML
            <input type="checkbox" <?= in_array('CSS', $minat_edit_array) ? 'checked' : '' ?> disabled /> CSS
        </div>

        <div class="form-group">
            <label>Program Studi</label><br />
            <select class="input-form" disabled>
                <option value="SI" <?= ($edit_data['prodi'] == 'SI') ? 'selected' : '' ?>>Sistem Informasi</option>
                <option value="TI" <?= ($edit_data['prodi'] == 'TI') ? 'selected' : '' ?>>Teknik Informatika</option>
            </select>
        </div>

        <div class="form-group">
            <label>Pesan</label><br />
            <textarea class="input-form" disabled><?= bersihkan($edit_data['pesan']) ?></textarea>
        </div>
        
        <a href="index.php#contact" style="display:inline-block; padding: 8px 14px; background-color: #6c757d; color: white; text-decoration: none; margin-top: 10px;">Batal Edit</a>
    </div>
<?php endif; ?>
			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>
				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />
					<input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" value="<?= htmlspecialchars($old_input['nama'] ?? '') ?>" required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />
					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" value="<?= htmlspecialchars($old_input['email'] ?? '') ?>" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />
					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" value="<?= htmlspecialchars($old_input['semester'] ?? '') ?>" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />
					<input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($old_input['tanggal'] ?? '') ?>" required />
				</div>

				<div class="form-group">
					<p>Jenis Pesan</p>
					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" <?= (isset($old_input['jenis_pesan']) && $old_input['jenis_pesan'] == 'pertanyaan') ? 'checked' : '' ?> required />
					<label for="pertanyaan">Pertanyaan</label>
					<input type="radio" id="saran" name="jenis_pesan" value="saran" <?= (isset($old_input['jenis_pesan']) && $old_input['jenis_pesan'] == 'saran') ? 'checked' : '' ?> />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>
					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= (isset($old_input['minat']) && in_array('HTML', $old_input['minat'])) ? 'checked' : '' ?> />
					<label for="minat-html">HTML</label>
					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= (isset($old_input['minat']) && in_array('CSS', $old_input['minat'])) ? 'checked' : '' ?> />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />
					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI" <?= (isset($old_input['prodi']) && $old_input['prodi'] == 'SI') ? 'selected' : '' ?>>Sistem Informasi</option>
						<option value="TI" <?= (isset($old_input['prodi']) && $old_input['prodi'] == 'TI') ? 'selected' : '' ?>>Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group">
					<label for="pesan">Pesan</label><br />
					<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required><?= htmlspecialchars($old_input['pesan'] ?? '') ?></textarea>
				</div>

				<button type="submit">Kirim</button>
				<button type="reset">Batal</button>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>

			<article id="hasilKontak" class="submission-result" aria-live="polite">
				<h3>Data Kontak</h3>
				
				<?php if (empty($data_kontak)): ?>
					<p>Belum ada data kontak yang tersimpan.</p>
				<?php else: ?>
					<table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-top: 10px;">
						<thead>
							<tr>
								<th>ID</th>
								<th>Nama</th>
								<th>Email</th>
								<th>Semester</th>
								<th>Tanggal</th>
								<th>Jenis Pesan</th>
								<th>Minat</th>
								<th>Prodi</th>
								<th>Pesan</th>
							</tr>
						</thead>
						<tbody>
							  <?php foreach ($data_kontak as $kontak): ?>
        <tr>
            <td>
                <?= bersihkan($kontak['id']) ?> <br>
                <!-- P13: Tautan Edit -->
                <a href="index.php?id=<?= bersihkan($kontak['id']) ?>#contact" style="font-size: 12px; color: blue;">Edit</a>
            </td>
            <td><?= bersihkan($kontak['nama']) ?></td>
            <td><?= bersihkan($kontak['email']) ?></td>
            <td><?= bersihkan($kontak['semester']) ?></td>
            <td><?= bersihkan($kontak['tanggal']) ?></td>
            <td><?= bersihkan($kontak['jenis_pesan']) ?></td>
            <td><?= bersihkan($kontak['minat']) ?></td>
            <td><?= bersihkan($kontak['prodi']) ?></td>
            <td><?= nl2br(bersihkan($kontak['pesan'])) ?></td>
        </tr>
    <?php endforeach; ?>
							<?php foreach ($data_kontak as $kontak): ?>
								<tr>
									<td><?= bersihkan($kontak['id']) ?></td>
									<td><?= bersihkan($kontak['nama']) ?></td>
									<td><?= bersihkan($kontak['email']) ?></td>
									<td><?= bersihkan($kontak['semester']) ?></td>
									<td><?= bersihkan($kontak['tanggal']) ?></td>
									<td><?= bersihkan($kontak['jenis_pesan']) ?></td>
									<td><?= bersihkan($kontak['minat']) ?></td>
									<td><?= bersihkan($kontak['prodi']) ?></td>
									<td><?= nl2br(bersihkan($kontak['pesan'])) ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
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