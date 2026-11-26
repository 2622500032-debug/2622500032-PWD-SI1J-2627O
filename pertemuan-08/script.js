* ===== Hamburger menu (P5) ===== */
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");

navToggle.addEventListener("click", () => {
  const isOpen = navMenu.classList.toggle("nav-open");
  navToggle.setAttribute("aria-expanded", isOpen);
  if (isOpen) {
    navToggle.setAttribute("aria-label", "Tutup navigasi");
  } else {
    navToggle.setAttribute("aria-label", "Buka navigasi");
  }
});

/* ===== Validasi formulir sisi klien (P5) ===== */
const daftarForm = document.getElementById("daftarForm");

if (daftarForm) {
  const formFeedback = document.getElementById("formFeedback");

  daftarForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const nama = document.getElementById("nama").value.trim();
    const email = document.getElementById("email").value.trim();
    const semesterValue = document.getElementById("semester").value;
    const semester = Number(semesterValue);
    const tanggal = document.getElementById("tanggal").value;
    const jenisKelamin = document.querySelector('input[name="jenis_kelamin"]:checked');
    const minatDipilih = document.querySelectorAll('input[name="minat[]"]:checked');
    const prodi = document.getElementById("prodi").value;
    const alamat = document.getElementById("alamat").value.trim();

    formFeedback.className = "form-feedback-error";

    if (nama.length < 3 || nama.length > 50) {
      formFeedback.textContent = "Nama lengkap harus diisi 3 sampai 50 karakter.";
      return;
    }
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      formFeedback.textContent = "Masukkan alamat email yang valid.";
      return;
    }
    if (semesterValue === "" || !Number.isInteger(semester) || semester < 1 || semester > 14) {
      formFeedback.textContent = "Semester harus diisi dengan angka 1 sampai 14.";
      return;
    }
    if (tanggal === "") {
      formFeedback.textContent = "Tanggal lahir harus diisi.";
      return;
    }
    if (!jenisKelamin) {
      formFeedback.textContent = "Pilih jenis kelamin.";
      return;
    }
    if (minatDipilih.length === 0) {
      formFeedback.textContent = "Pilih minimal satu minat.";
      return;
    }
    if (prodi === "") {
      formFeedback.textContent = "Pilih program studi.";
      return;
    }
    if (alamat.length === 0) {
      formFeedback.textContent = "Alamat harus diisi.";
      return;
    }
    if (alamat.length > 300) {
      formFeedback.textContent = "Alamat maksimal 300 karakter.";
      return;
    }

    formFeedback.textContent = "Form berhasil divalidasi.";
    formFeedback.className = "form-feedback-success";
    daftarForm.submit();
  });

  daftarForm.addEventListener("input", () => {
    formFeedback.textContent = "";
  });

  daftarForm.addEventListener("reset", () => {
    formFeedback.textContent = "";
  });
}
