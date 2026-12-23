<?php
// D.2. Menentukan Parameter Koneksi
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_2611500058"; // Sesuaikan dengan NIM Anda

// D.3. Menggunakan mysqli_report(MYSQLI_REPORT_OFF)
// (Modul salah ketik menjadi msvql1_report, gunakan mysqli_report)
mysqli_report(MYSQLI_REPORT_OFF);

// D.4. Membuat Koneksi Menggunakan mysqli_connect()
$koneksi = mysqli_connect($host, $user, $password, $database);

// Memeriksa keberhasilan koneksi.
if (!$koneksi) {
    die("Koneksi ke basis data gagal: " . mysqli_connect_error());
}
?>