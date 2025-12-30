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

// Ambil tahun yang tersedia di database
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

// Tahun aktif (default tahun sekarang)
$tahun = $_GET['tahun'] ?? date('Y');

// Surat masuk per bulan untuk tahun aktif
$dataMasuk = array_fill(0, 12, 0);
$stmt = mysqli_prepare($koneksi, "SELECT MONTH(tanggal_surat)-1 AS bulan, COUNT(*) AS total FROM surat_masuk WHERE YEAR(tanggal_surat)=? GROUP BY MONTH(tanggal_surat)");
mysqli_stmt_bind_param($stmt, 'i', $tahun);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
while($row = mysqli_fetch_assoc($result)) {
    $dataMasuk[(int)$row['bulan']] = (int)$row['total'];
}

// Surat keluar per bulan untuk tahun aktif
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
<title>Dashboard Arsip Surat</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { font-family: "Segoe UI", sans-serif; background: #f5f6fa; margin:0; display:flex; flex-direction:column; min-height:100vh;}
.sidebar { position: fixed; top:0; left:0; width:250px; height:100%; background:#212529; color:#fff; transition: transform 0.3s; z-index:1050; padding-top:1rem; }
.sidebar.hidden { transform: translateX(-260px);}
.sidebar h5 { text-align:center; margin-bottom:1rem;}
.sidebar .nav-link { color:#fff; margin:5px 10px; border-radius:8px; transition:0.2s; }
.sidebar .nav-link:hover, .sidebar .nav-link.active { background:#0d6efd; font-weight:600; }
.toggle-btn { position: fixed; top:12px; left:12px; z-index:1100; background:#212529; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; }
.toggle-btn:hover { background:#0d6efd; }
.overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); display:none; z-index:1040; }
.overlay.show { display:block; }
.content { margin-left:250px; transition: margin-left 0.3s; padding:20px; flex:1;}
.content.full { margin-left:0; }
footer { background-color: #212529; color: white; text-align: right; padding: 12px; font-size: 14px; margin-top: auto; }
@media (max-width:992px) {
  .sidebar { transform:translateX(-260px); }
  .sidebar.show { transform:translateX(0); }
  .content, footer { margin-left:0; }
}
</style>
</head>
<body>

<button class="toggle-btn d-md-none" id="toggleSidebar">☰</button>

<div class="sidebar" id="sidebar">
  <h5>ARSIP SURAT</h5>
  <ul class="nav flex-column">
    <li class="nav-item"><a href="dashboard.php" class="nav-link active">🏠 Dashboard</a></li>
    <li class="nav-item"><a href="surat_masuk.php" class="nav-link">📥 Surat Masuk</a></li>
    <li class="nav-item"><a href="surat_keluar.php" class="nav-link">📤 Surat Keluar</a></li>
    <li class="nav-item"><a href="logout.php" onclick="return confirm('Yakin ingin keluar?')" class="nav-link">🚪 Log out</a></li>
  </ul>
</div>

<div class="overlay" id="overlay"></div>

<div class="content" id="content">
  <h3 class="mb-4 text-center fw-bold text-primary">
    Selamat Datang di Dashboard Persuratan IT Perkantoran
  </h3>

  <div class="row g-3 justify-content-center">
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h5>Total Surat Masuk</h5>
          <h2 class="text-primary" id="totalMasuk">0</h2>
          <a href="surat_masuk.php" class="btn btn-primary btn-sm mt-2">Lihat Data</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h5>Total Surat Keluar</h5>
          <h2 class="text-success" id="totalKeluar">0</h2>
          <a href="surat_keluar.php" class="btn btn-success btn-sm mt-2">Lihat Data</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart Bar dengan filter tahun -->
  <div class="row justify-content-center mt-5">
    <div class="col-md-8 col-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">📊 Perbandingan Surat Masuk & Keluar per Bulan</h5>
            <form method="GET" class="d-flex">
              <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach($tahunList as $t): ?>
                  <option value="<?= $t; ?>" <?= $t == $tahun ? 'selected' : ''; ?>><?= $t; ?></option>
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

<footer id="footer">© <?= date('Y'); ?> Arsip Persuratan IT Perkantoran | LPP TVRI</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.6.0/dist/countUp.umd.js"></script>
<script>
const dataMasuk = <?= json_encode(array_values($dataMasuk)); ?>;
const dataKeluar = <?= json_encode(array_values($dataKeluar)); ?>;
const tahun = <?= $tahun; ?>;

const totalMasuk = new countUp.CountUp('totalMasuk', <?= $jumlahMasuk; ?>);
const totalKeluar = new countUp.CountUp('totalKeluar', <?= $jumlahKeluar; ?>);
totalMasuk.start();
totalKeluar.start();

// Chart.js bar chart
const ctx = document.getElementById('chartPerBulan').getContext('2d');
const chartPerBulan = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
    datasets: [
      { label: 'Surat Masuk', data: dataMasuk, backgroundColor: '#0d6efd' },
      { label: 'Surat Keluar', data: dataKeluar, backgroundColor: '#198754' }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'bottom' },
      title: { display: true, text: `Perbandingan Surat Masuk & Keluar Tahun ${tahun}` }
    },
    scales: {
      y: { beginAtZero: true, title: { display: true, text: 'Jumlah Surat' } },
      x: { title: { display: true, text: 'Bulan' } }
    }
  }
});

// Sidebar toggle
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const toggleBtn = document.getElementById('toggleSidebar');
toggleBtn.addEventListener('click',()=>{ sidebar.classList.toggle('show'); overlay.classList.toggle('show'); });
overlay.addEventListener('click',()=>{ sidebar.classList.remove('show'); overlay.classList.remove('show'); });
</script>
</body>
</html>
