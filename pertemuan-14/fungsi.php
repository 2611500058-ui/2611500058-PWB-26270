<?php 

function bersihkan($teks)
{
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

function tebal($teks)
{
    return "<strong>" . $teks . "</strong>";
}

// ===== Tambahan Pertemuan 14: validasi & normalisasi untuk UPDATE =====

// Daftar nilai yang diizinkan (sesuai pilihan pada formulir).
const DAFTAR_JENIS_PESAN = ["pertanyaan", "saran"];
const DAFTAR_MINAT = ["HTML", "CSS"];
const DAFTAR_PRODI = ["SI", "TI"];

// Memvalidasi kunci utama: harus bilangan bulat positif. Mengembalikan int atau false.
function validasiId($nilai)
{
    if (!is_string($nilai) && !is_int($nilai)) {
        return false;
    }
    $id = filter_var($nilai, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? $id : false;
}

// Normalisasi teks satu baris: trim dan rapikan spasi berulang.
function normalisasiSatuBaris($teks)
{
    return trim(preg_replace('/\s+/u', ' ', (string) $teks));
}

// Normalisasi teks banyak baris: trim, samakan akhir baris, batasi baris kosong beruntun.
function normalisasiBanyakBaris($teks)
{
    $teks = str_replace(["\r\n", "\r"], "\n", (string) $teks);
    $teks = preg_replace('/\n{3,}/', "\n\n", $teks);
    return trim($teks);
}
