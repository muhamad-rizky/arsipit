<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// Hitung jumlah surat masuk & keluar
$jumlahMasuk = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM surat_masuk"))[0];
$jumlahKeluar = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM surat_keluar"))[0];

// --- Statistik tambahan ---
$bulanSekarang = date('m');
$tahunSekarang = date('Y');
$mingguAwal = date('Y-m-d', strtotime('monday this week'));
$mingguAkhir = date('Y-m-d', strtotime('sunday this week'));

$masukBulanIni = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM surat_masuk WHERE MONTH(tanggal_surat) = '$bulanSekarang' AND YEAR(tanggal_surat) = '$tahunSekarang'"))[0];
$keluarBulanIni = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM surat_keluar WHERE MONTH(tanggal_surat) = '$bulanSekarang' AND YEAR(tanggal_surat) = '$tahunSekarang'"))[0];

$masukMingguIni = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM surat_masuk WHERE tanggal_surat BETWEEN '$mingguAwal' AND '$mingguAkhir'"))[0];
$keluarMingguIni = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM surat_keluar WHERE tanggal_surat BETWEEN '$mingguAwal' AND '$mingguAkhir'"))[0];

// Ambil daftar tahun dari database
$tahunList = [];
$qTahun = mysqli_query($koneksi, "
    SELECT DISTINCT YEAR(tanggal_surat) AS tahun FROM (
        SELECT tanggal_surat FROM surat_masuk 
        UNION 
        SELECT tanggal_surat FROM surat_keluar
    ) AS semua
    ORDER BY tahun DESC
");
while($row = mysqli_fetch_assoc($qTahun)) {
    $tahunList[] = $row['tahun'];
}
if (empty($tahunList)) $tahunList[] = date('Y');

// Tahun aktif
$tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');

// Data surat masuk per bulan
$dataMasuk = array_fill(0, 12, 0);
$stmt = mysqli_prepare($koneksi, "SELECT MONTH(tanggal_surat)-1 AS bulan, COUNT(*) AS total FROM surat_masuk WHERE YEAR(tanggal_surat)=? GROUP BY MONTH(tanggal_surat)");
mysqli_stmt_bind_param($stmt, 'i', $tahun);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
while($row = mysqli_fetch_assoc($result)) {
    $dataMasuk[(int)$row['bulan']] = (int)$row['total'];
}

// Data surat keluar per bulan
$dataKeluar = array_fill(0, 12, 0);
$stmt = mysqli_prepare($koneksi, "SELECT MONTH(tanggal_surat)-1 AS bulan, COUNT(*) AS total FROM surat_keluar WHERE YEAR(tanggal_surat)=? GROUP BY MONTH(tanggal_surat)");
mysqli_stmt_bind_param($stmt, 'i', $tahun);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
while($row = mysqli_fetch_assoc($result)) {
    $dataKeluar[(int)$row['bulan']] = (int)$row['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🏠 Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body { overflow-x: hidden; background-color: #f8f9fa; font-family: "Segoe UI", sans-serif; }

/* Sidebar */
.sidebar {
  position: fixed; top:0; left:0; height:100%; width:250px;
  background:#212529; color:#fff; transition:transform 0.4s ease; z-index:1050;
  box-shadow:3px 0 10px rgba(0,0,0,0.25); padding-top:1rem;
}
.sidebar.hidden { transform:translateX(-260px); }
.sidebar h5 { text-align:center; margin-bottom:1rem; }
.sidebar .nav-link { color:#fff; margin:5px 10px; border-radius:8px; transition:0.2s; font-size:0.95rem; }
.sidebar .nav-link:hover { background:#0d6efd; color:#fff; }
.sidebar .nav-link.active { background:#0d6efd; color:#fff; font-weight:600; }

/* Overlay untuk mobile */
.overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); display:none; z-index:1040; }
.overlay.show { display:block; }

/* Toggle button */
.toggle-btn {
  position:fixed; top:12px; left:12px; z-index:1100;
  background:#212529; color:#fff; border:none; padding:8px 12px;
  border-radius:6px; cursor:pointer; transition:0.3s;
}
.toggle-btn:hover { background:#0d6efd; }

/* Konten */
.content { transition:margin-left 0.4s ease; margin-left:250px; padding:20px; }
.content.full { margin-left:0; }

/* Footer */
footer { background:#212529; color:#fff; text-align:right; padding:12px; font-size:14px; margin-top:20px; }

/* Card Statistik */
.card { border-radius:10px; }

/* Mobile */
@media(max-width:992px){
  .sidebar { transform:translateX(-260px); }
  .sidebar.show { transform:translateX(0); }
  .content { margin-left:0; padding:16px; }
}
</style>
</head>
<body>

<!-- Toggle -->
<button class="toggle-btn" id="toggleSidebar">☰</button>

<!-- Overlay -->
<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <h5>ARSIP SURAT</h5>
  <ul class="nav flex-column">
    <li class="nav-item"><a href="dashboard.php" class="nav-link active">🏠 Dashboard</a></li>
    <li class="nav-item"><a href="surat_masuk.php" class="nav-link">📥 Surat Masuk</a></li>
    <li class="nav-item"><a href="surat_keluar.php" class="nav-link">📤 Surat Keluar</a></li>
    <li class="nav-item"><a href="logout.php" onclick="return confirm('Yakin ingin keluar?')" class="nav-link">🚪 Log out</a></li>
  </ul>
</div>

<!-- Konten -->
<div class="content" id="content">
  <h3 class="mb-4 text-center fw-bold text-primary">Selamat Datang di Dashboard Persuratan IT Perkantoran</h3>

  <!-- Statistik Utama -->
  <div class="row g-3 justify-content-center">
    <div class="col-md-3 col-sm-6">
      <div class="card shadow-sm text-center border-primary">
        <div class="card-body">
          <h6>Total Surat Masuk</h6>
          <h2 class="text-primary" id="totalMasuk">0</h2>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card shadow-sm text-center border-success">
        <div class="card-body">
          <h6>Total Surat Keluar</h6>
          <h2 class="text-success" id="totalKeluar">0</h2>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistik Tambahan -->
  <div class="row g-3 justify-content-center mt-3">
    <div class="col-md-3 col-sm-6">
      <div class="card shadow-sm text-center border-info">
        <div class="card-body">
          <h6>📆 Surat Masuk Bulan Ini</h6>
          <h3 class="text-info"><?= $masukBulanIni; ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card shadow-sm text-center border-warning">
        <div class="card-body">
          <h6>📆 Surat Keluar Bulan Ini</h6>
          <h3 class="text-warning"><?= $keluarBulanIni; ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card shadow-sm text-center border-secondary">
        <div class="card-body">
          <h6>🗓️ Surat Masuk Minggu Ini</h6>
          <h3 class="text-secondary"><?= $masukMingguIni; ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="card shadow-sm text-center border-danger">
        <div class="card-body">
          <h6>🗓️ Surat Keluar Minggu Ini</h6>
          <h3 class="text-danger"><?= $keluarMingguIni; ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart -->
  <div class="row justify-content-center mt-5">
    <div class="col-md-8 col-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">📊 Perbandingan Surat Masuk & Keluar per Bulan</h5>
            <form method="GET" class="d-flex">
              <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach($tahunList as $t): ?>
                  <option value="<?= htmlspecialchars($t); ?>" <?= $t == $tahun ? 'selected' : ''; ?>><?= htmlspecialchars($t); ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </div>
          <canvas id="chartPerBulan" height="120"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<footer>© <?= date('Y'); ?> Arsip Persuratan IT Perkantoran | LPP TVRI</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.6.0/dist/countUp.umd.js"></script>
<script>
const dataMasuk = <?= json_encode(array_values($dataMasuk)); ?>;
const dataKeluar = <?= json_encode(array_values($dataKeluar)); ?>;

// Animasi angka total
new countUp.CountUp('totalMasuk', <?= $jumlahMasuk; ?>).start();
new countUp.CountUp('totalKeluar', <?= $jumlahKeluar; ?>).start();

// Chart.js
new Chart(document.getElementById('chartPerBulan'), {
  type: 'bar',
  data: {
    labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
    datasets: [
      { label: 'Surat Masuk', data: dataMasuk, backgroundColor: '#0d6efd' },
      { label: 'Surat Keluar', data: dataKeluar, backgroundColor: '#198754' }
    ]
  },
  options: { responsive:true, plugins:{ legend:{ position:'bottom' } }, scales:{ y:{ beginAtZero:true } } }
});

// Sidebar toggle
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const content = document.getElementById('content');
const overlay = document.getElementById('overlay');

toggleBtn.addEventListener('click', () => {
  if(window.innerWidth >= 992){
    sidebar.classList.toggle('hidden');
    content.classList.toggle('full');
  } else {
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
  }
});

overlay.addEventListener('click', () => {
  sidebar.classList.remove('show');
  overlay.classList.remove('show');
});
</script>
</body>
</html>
