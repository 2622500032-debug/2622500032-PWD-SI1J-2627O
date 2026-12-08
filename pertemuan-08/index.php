<?php
session_start();
require_once("fungsi.php");

// P9: Memproses data formulir dan menyimpannya ke dalam session. 
if ($_SERVER["REQUEST_METHOD"] === "POST") { 
  $nama = trim((string) ($_POST["nama"] ?? "")); 
  $email = trim((string) ($_POST["email"] ?? "")); 
  $semesterForm = trim((string) ($_POST["semester"] ?? "")); 
  $tanggal = trim((string) ($_POST["tanggal"] ?? "")); 
  $jenisPesan = trim((string) ($_POST["jenis_pesan"] ?? "")); 
  $minat = $_POST["minat"] ?? []; 
  $prodi = trim((string) ($_POST["prodi"] ?? "")); 
  $pesan = trim((string) ($_POST["pesan"] ?? "")); 
 
  // Checkbox dapat mengirimkan lebih dari satu nilai. 
  if (!is_array($minat)) { 
    $minat = []; 
  } 
 
  // Menyimpan semua data formulir ke dalam satu larik asosiatif di session. 
  $_SESSION["form_data"] = [ 
    "nama"         => $nama, 
    "email"        => $email, 
    "semester"     => $semesterForm, 
    "tanggal"      => $tanggal, 
    "jenis_pesan"  => $jenisPesan, 
    "minat"        => $minat, 
    "prodi"        => $prodi, 
    "pesan"        => $pesan, 
  ]; 
 
  // PRG: mengarahkan kembali ke halaman sebelum menghasilkan keluaran HTML. 
  header("Location: index.php#contact"); 
  exit; 
} 

$nim = "2622500032";
$namaLengkap = "Christia Marcelina";
$programStudi = "SI";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;
const NAMA_BLOG = "Blog Pribadi";
const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "2622500032-debug";

/* ====== P6: operator, percabangan ====== */
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterAdaDiRentang = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterAdaDiRentang && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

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

/* ====== Halaman aktif (menu navigasi) ====== */
$hal = $_GET['hal'] ?? 'beranda';
switch ($hal) {
  case 'beranda':
  case 'profile':
  case 'pendaftaran':
    break;
  default:
    $hal = 'beranda';
}

/* ====== P7: pemrosesan formulir pendaftaran (POST) ====== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Normalisasi
  $nama = trim((string) ($_POST['nama'] ?? ''));
  $email = trim((string) ($_POST['email'] ?? ''));
  $semesterForm = trim((string) ($_POST['semester'] ?? ''));
  $tanggal = trim((string) ($_POST['tanggal'] ?? ''));
  $jenisKelamin = trim((string) ($_POST['jenis_kelamin'] ?? ''));
  $prodi = trim((string) ($_POST['prodi'] ?? ''));
  $alamat = trim((string) ($_POST['alamat'] ?? ''));
  $minat = $_POST['minat'] ?? [];
  
  if (!is_array($minat)) {
$minat = [];
  }
  
  // Validasi sisi peladen
  $pesanKesalahan = '';
  if ($nama === '') {
    $pesanKesalahan .= 'Nama lengkap wajib diisi. ';
  } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
    $pesanKesalahan .= 'Nama lengkap harus 3 sampai 50 karakter. ';
  }
  if ($email === '') {
    $pesanKesalahan .= 'Email wajib diisi. ';
  } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $pesanKesalahan .= 'Format email tidak valid. ';
  }
  if ($semesterForm === '') {
    $pesanKesalahan .= 'Semester wajib diisi. ';
  } else {
    $semesterInt = filter_var($semesterForm, FILTER_VALIDATE_INT);
    if ($semesterInt === false || $semesterInt < 1 || $semesterInt > 14) {
      $pesanKesalahan .= 'Semester harus bilangan bulat antara 1 dan 14. ';
    }
  }
  if ($tanggal === '') {
    $pesanKesalahan .= 'Tanggal lahir wajib diisi. ';
  }
  if (!in_array($jenisKelamin, ['Laki-laki', 'Perempuan'], true)) {
    $pesanKesalahan .= 'Jenis kelamin wajib dipilih. ';
  }
  if (!in_array($prodi, ['SI', 'TI'], true)) {
    $pesanKesalahan .= 'Program studi wajib dipilih. ';
  }
  if (!is_array($minat) || count($minat) === 0) {
    $pesanKesalahan .= 'Pilih minimal satu minat. ';
  } else {
    foreach ($minat as $topik) {
      if (!in_array($topik, ['HTML', 'CSS', 'JavaScript', 'PHP'], true)) {
        $pesanKesalahan .= 'Pilihan minat tidak valid. ';
        break;
      }
    }
  }
  if ($alamat === '') {
    $pesanKesalahan .= 'Alamat wajib diisi. ';
  }

  // Simpan ke session lalu redirect (pola Post-Redirect-Get)
  $_SESSION['pesanKesalahan'] = $pesanKesalahan;
  $_SESSION['berhasil'] = ($pesanKesalahan === '');
  $_SESSION['nama'] = $nama;
  $_SESSION['email'] = $email;
  $_SESSION['semester'] = $semesterForm;
  $_SESSION['tanggal'] = $tanggal;
  $_SESSION['jenis_kelamin'] = $jenisKelamin;
  $_SESSION['prodi'] = $prodi;
  $_SESSION['minat'] = is_array($minat) ? $minat : [];
  $_SESSION['alamat'] = $alamat;
  header('Location: index.php?hal=pendaftaran');
  exit;
}

// Ambil data session setelah redirect (GET)
$pesanKesalahan = $_SESSION['pesanKesalahan'] ?? '';
$berhasil = $_SESSION['berhasil'] ?? false;
$nama = $_SESSION['nama'] ?? '';
$email = $_SESSION['email'] ?? '';
$semesterForm = $_SESSION['semester'] ?? '';
$tanggal = $_SESSION['tanggal'] ?? '';
$jenisKelamin = $_SESSION['jenis_kelamin'] ?? '';
$prodi = $_SESSION['prodi'] ?? '';
$minat = $_SESSION['minat'] ?? [];
$alamat = $_SESSION['alamat'] ?? '';
// Pesan kesalahan bersifat sementara (flash message)
unset($_SESSION['pesanKesalahan']);

// Fungsi bantu pengamanan keluaran
function e($teks)
{
  return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// P9: Larik terindeks untuk menyimpan teknologi web yang dipelajari. 
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e(NAMA_BLOG) ?> - <?= e($namaLengkap) ?></title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="header-top">
    
    <!-- HEADER: logo + nama website -->
    <header>
      <div class="header-top">
        <div class="brand">
          
          <h1><?= e(NAMA_BLOG) ?> <?= e($namaLengkap) ?></h1>
        </div>
        <button class="nav-toggle" id="navToggle" type="button"
          aria-label="Buka navigasi" aria-controls="navMenu" aria-expanded="false">&#9776;</button>
      </div>
    </header>

    <!-- NAVIGASI: menu dengan tag list -->
    <nav>
      <ul id="navMenu">
        <li><a href="index.php?hal=beranda" class="<?= $hal === 'beranda' ? 'aktif' : '' ?>">Beranda</a></li>
        <li><a href="index.php?hal=profile" class="<?= $hal === 'profile' ? 'aktif' : '' ?>">Profile</a></li>
        <li><a href="index.php?hal=pendaftaran" class="<?= $hal === 'pendaftaran' ? 'aktif' : '' ?>">Pendaftaran</a></li>
      </ul>
    </nav>

    <!-- KONTEN -->
    <main>
<?php if ($hal === 'beranda'): ?>
      <section id="beranda">
        <h2>Selamat Datang di <?= e(NAMA_BLOG) ?></h2>
        <p>Halo, saya <strong><?= e($namaLengkap) ?></strong>

          Blog ini berisi kegiatan dan hobi saya.</p>

        <h3>Kegiatan dan Hobi Saya</h3>
        <p>Di waktu luang saya senang, membaca buku dan
          mendengarkan musik. Kegiatan tersebut membantu saya belajar hal baru
          setiap hari.</p>

        <h3>Daftar Hobi</h3>
        <ol>
<?php
// Perulangan for + switch (materi P6)
for ($i = 1; $i <= 2; $i++) {
  echo "<li>";
  switch ($i) {
    case 1: echo "Mendengarkan musik"; break;
    default: echo "Membaca Buku"; break;
  }
  echo "</li>";
}
?><h3>musik</h3>
 <audio controls>
  <source src="audio/musik.mp3" 
  type="audio/mpeg"> text iniakan muncul di web jika browser tidak mendukunng tag audio!
 </audio>
        </ol>
      </section>

<?php elseif ($hal === 'profile'): ?>
      <section id="profile">
        <h2>Profile</h2>
        <div class="profile-grid">
          <img src="img/foto-profil.jpeg" alt="Foto <? Christia Marcelina ?>" class="foto-profil" />
          <div>
            <h3>Biodata</h3>
            <table class="biodata">
              <tr><th>Nama Lengkap</th><td><?= e($namaLengkap) ?></td></tr>
              <tr><th>NIM</th><td><?= e($nim) ?></td></tr>
              <tr><th>Program Studi</th><td><?= e($namaProdi) ?> (<?= e($programStudi) ?>)</td></tr>
              <tr><th>Fokus Program Studi</th><td><?= e($fokusProgramStudi) ?></td></tr>
              <tr><th>Semester</th><td><?= e($semester) ?> (<?= e($keteranganSemester) ?>)</td></tr>
              <tr><th>Sisa Semester</th><td><?= e($sisaSemester) ?></td></tr>
              <tr><th>Pemeriksaan Rentang</th><td><?= e($statusSemester) ?></td></tr>
              <tr><th>IPK</th><td><?= number_format($ipk, 2, ',', '.') ?></td></tr>
              <tr><th>Status</th><td><?= $statusAktif ? "Aktif" : "Tidak aktif" ?></td></tr>
              <tr><th>Catatan</th><td><?= $catatanTambahan === null ? "Belum ada" : e($catatanTambahan) ?></td></tr>
              <tr><th>GitHub</th><td><a target="_blank" rel="noopener" href="https://github.com/<?= e("2622500032-debug") ?>">github.com/<?= e("2622500032-debug") ?></a></td></tr>
            </table>
          </div>
        </div>
      </section>

<?php else: ?>
      <section id="pendaftaran">
        <h2>Pendaftaran</h2>

<?php if ($pesanKesalahan !== ''): ?>
        <p class="form-feedback-error"><?= e($pesanKesalahan) ?></p>
<?php endif; ?>

        <form id="daftarForm" action="index.php?hal=pendaftaran" method="post" novalidate>
          <div class="form-group">
            <label for="nama">Nama Lengkap</label><br />
            <input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap"
              minlength="3" maxlength="50" value="<?= e($nama) ?>" required />
          </div>
          <div class="form-group">
            <label for="email">Email</label><br />
            <input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com"
              value="<?= e($email) ?>" required />
          </div>
          <div class="form-group">
            <label for="semester">Semester</label><br />
            <input class="input-form" type="number" id="semester" name="semester" min="1" max="14"
              value="<?= e($semesterForm) ?>" required />
          </div>
          <div class="form-group">
            <label for="tanggal">Tanggal Lahir</label><br />
            <input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" required />
          </div>
          <div class="form-group">
            <p>Jenis Kelamin</p>
            <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" <?= $jenisKelamin === 'Laki-laki' ? 'checked' : '' ?> />
            <label for="laki">Laki-laki</label>
            <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan" <?= $jenisKelamin === 'Perempuan' ? 'checked' : '' ?> />
            <label for="perempuan">Perempuan</label>
          </div>
          <div class="form-group">
            <p>Minat</p>
            <input type="checkbox" id="m-html" name="minat[]" value="HTML" <?= in_array('HTML', $minat, true) ? 'checked' : '' ?> />
            <label for="m-html">HTML</label>
            <input type="checkbox" id="m-css" name="minat[]" value="CSS" <?= in_array('CSS', $minat, true) ? 'checked' : '' ?> />
            <label for="m-css">CSS</label>
            <input type="checkbox" id="m-js" name="minat[]" value="JavaScript" <?= in_array('JavaScript', $minat, true) ? 'checked' : '' ?> />
            <label for="m-js">JavaScript</label>
            <input type="checkbox" id="m-php" name="minat[]" value="PHP" <?= in_array('PHP', $minat, true) ? 'checked' : '' ?> />
            <label for="m-php">PHP</label>
          </div>
          <div class="form-group">
            <label for="prodi">Program Studi</label><br />
            <select class="input-form" id="prodi" name="prodi" required>
              <option value="">-- Pilih Program Studi --</option>
              <option value="SI" <?= $prodi === 'SI' ? 'selected' : '' ?>>Sistem Informasi</option>
              <option value="TI" <?= $prodi === 'TI' ? 'selected' : '' ?>>Teknik Informatika</option>
            </select>
          </div>
          <div class="form-group">
            <label for="alamat">Alamat</label><br />
            <textarea class="input-form" id="alamat" name="alamat" maxlength="300"
              placeholder="Tulis alamat Anda" required><?= e($alamat) ?></textarea>
          </div>
          <button type="submit">Daftar</button>
          <button type="reset">Batal</button>
          <p id="formFeedback"></p>
        </form>

<?php if ($berhasil && $nama !== ''): ?>
        <div class="hasil">
          <h3>Pendaftaran Berhasil</h3>
          <table class="biodata">
            <tr><th>Nama</th><td><?= e($nama) ?></td></tr>
            <tr><th>Email</th><td><?= e($email) ?></td></tr>
            <tr><th>Semester</th><td><?= e($semesterForm) ?></td></tr>
            <tr><th>Tanggal Lahir</th><td><?= e($tanggal) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= e($jenisKelamin) ?></td></tr>
            <tr><th>Program Studi</th><td><?= e($prodi) ?></td></tr>
            <tr><th>Minat</th><td><?= e(implode(', ', $minat)) ?></td></tr>
            <tr><th>Alamat</th><td><?= nl2br(e($alamat)) ?></td></tr>
          </table>
        </div>
<?php endif; ?>
      </section>
<?php endif; ?>
    </main>

    <!-- FOOTER -->
    <footer> 
     <p>&copy; <?= date("Y") ?> <?php echo $namaLengkap; ?> [<?= $nim ?>]</p> 
    </footer>
  </div>
  <script src="script.js"></script>
</body>
</html>
