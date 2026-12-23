const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");
navToggle.addEventListener("click", () => {
const isOpen = navMenu.classList.toggle("nav-open");
navToggle.setAttribute("aria-expanded", isOpen);
if (isOpen) {
navToggle.setAttribute("aria-label", "Tutup navigasi");
} else {
navToggle.setAttribute("aria-label", "Buka navigasi");
}});
const contactForm = document.getElementById("contactForm");
const formFeedback = document.getElementById("formFeedback");
const namaInput = document.getElementById("nama");
const emailInput = document.getElementById("email");
const semesterInput = document.getElementById("semester");
const tanggalInput = document.getElementById("tanggal");
const prodiInput = document.getElementById("prodi");
const pesanInput = document.getElementById("pesan");
contactForm.addEventListener("submit", (event) => {
event.preventDefault();formFeedback.className = "form-feedback-error";
const nama = namaInput.value.trim();
if (nama.length < 3 || nama.length > 50) {
formFeedback.textContent = "Nama lengkap harus diisi";
return;
}
const email = emailInput.value.trim();
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

if (!emailPattern.test(email)) {
    formFeedback.textContent = "Masukkan Email anda";
    return;
}
const semester = Number(semesterInput.value);

if (semesterInput.value === "" || semester < 1 || semester > 14) {
    formFeedback.textContent =
        "Semester harus diisi dengan angka 1 sampai 14";
    return;
}
const tanggal = tanggalInput.value;

if (tanggal === "") {
    formFeedback.textContent = "Tanggal Kunjungan.";
    return;
}
const topikDipilih = document.querySelectorAll(
    'input[name="minat"]:checked'
);

if (topikDipilih.length === 0) {
    formFeedback.textContent =
        "Pilih topik yang diminati.";
    return;
}
const prodi = prodiInput.value;

if (prodi === "") {
    formFeedback.textContent = "Pilih program studi.";
    return;
}
const pesan = pesanInput.value.trim();

if (pesan.length === 0) {
    formFeedback.textContent = "Pesan wajid diisi.";
    return;
}
if (pesan.length > 300) {
    formFeedback.textContent = "Pesan maksimal 300 karakter.";
    return;
}
formFeedback.textContent = "Form berhasil divalidasi.";
formFeedback.className = "form-feedback-success";
});
contactForm.addEventListener("reset", () => {
    formFeedback.textContent = "";
});
contactForm.addEventListener("input", () => {
formFeedback.textContent = "";
});

// UTS: validasi formulir Peminjaman Fasilitas
const peminjamanForm = document.getElementById("peminjamanForm");
const peminjamanFeedback = document.getElementById("peminjamanFeedback");
const penanggungJawabInput = document.getElementById("penanggung-jawab");
const fasilitasInput = document.getElementById("fasilitas");
const tanggalPinjamInput = document.getElementById("tanggal-pinjam");
const durasiInput = document.getElementById("durasi");
const keperluanInput = document.getElementById("keperluan");

peminjamanForm.addEventListener("submit", (event) => {
    event.preventDefault();
    peminjamanFeedback.className = "form-feedback-error";

    const penanggungJawab = penanggungJawabInput.value.trim();
    if (penanggungJawab.length < 3 || penanggungJawab.length > 50) {
        peminjamanFeedback.textContent = "Nama penanggung jawab harus diisi 3 sampai 50 karakter.";
        return;
    }
    if (fasilitasInput.value === "") {
        peminjamanFeedback.textContent = "Pilih jenis fasilitas.";
        return;
    }
    if (tanggalPinjamInput.value === "") {
        peminjamanFeedback.textContent = "Tanggal peminjaman harus diisi.";
        return;
    }
    const durasi = Number(durasiInput.value);
    if (!Number.isInteger(durasi) || durasi < 1) {
        peminjamanFeedback.textContent = "Durasi peminjaman harus berupa angka jam, minimal 1.";
        return;
    }
    const keperluan = keperluanInput.value.trim();
    if (keperluan.length === 0 || keperluan.length > 300) {
        peminjamanFeedback.textContent = "Keperluan harus diisi, maksimal 300 karakter.";
        return;
    }

    // Semua valid, kirim ke PHP dengan metode POST
    peminjamanForm.submit();
});
peminjamanForm.addEventListener("reset", () => {
    peminjamanFeedback.textContent = "";
});
peminjamanForm.addEventListener("input", () => {
    peminjamanFeedback.textContent = "";
});
