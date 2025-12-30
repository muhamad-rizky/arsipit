<?php
session_start();
include "config.php";
if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// ambil nilai filter dari form
$cari_nomor = $_GET['cari_nomor'] ?? '';
$sifat = $_GET['sifat'] ?? '';
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$tindak = $_GET['tindak'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// query dasar
$query_base = "FROM surat_masuk WHERE 1";
if($cari_nomor != '') $query_base .= " AND nomor_surat LIKE '%$cari_nomor%'";
if($sifat != '') $query_base .= " AND sifat_surat = '$sifat'";
if($dari != '' && $sampai != '') $query_base .= " AND tanggal_disposisi BETWEEN '$dari' AND '$sampai'";
if($tindak == 'kosong') $query_base .= " AND (tindak_lanjut_katim IS NULL OR tindak_lanjut_katim = '')";
elseif($tindak == 'isi') $query_base .= " AND (tindak_lanjut_katim IS NOT NULL AND tindak_lanjut_katim <> '')";

$total_data = mysqli_num_rows(mysqli_query($conn, "SELECT * $query_base"));
$total_pages = ceil($total_data / $limit);
$query = "SELECT * $query_base ORDER BY tanggal_disposisi DESC, nomor_agenda_disposisi DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);

$total_semua = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat_masuk"));
$total_kosong = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat_masuk WHERE tindak_lanjut_katim IS NULL OR tindak_lanjut_katim = ''"));
$total_isi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat_masuk WHERE tindak_lanjut_katim IS NOT NULL AND tindak_lanjut_katim <> ''"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📥 Surat Masuk</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background:#f8f9fa;
  font-family:"Segoe UI",sans-serif;
  overflow-x:hidden;
  margin:0;
}
/* Sidebar */
.sidebar {
  position:fixed; top:0; left:0; height:100%; width:250px;
  background:#212529; color:#fff; transition:transform 0.4s ease; z-index:1050;
  box-shadow:3px 0 10px rgba(0,0,0,0.25); padding-top:1rem;
}
.sidebar.hidden { transform:translateX(-260px); }
.sidebar h5 { text-align:center; margin-bottom:1rem; }
.sidebar .nav-link { color:#fff; margin:5px 10px; border-radius:8px; transition:0.2s; font-size:0.95rem; }
.sidebar .nav-link:hover { background:#0d6efd; color:#fff; }
.sidebar .nav-link.active { background:#0d6efd; color:#fff; font-weight:600; }
/* Toggle button */
.toggle-btn {
  position:fixed; top:12px; left:12px; z-index:1100; background:#212529; color:#fff;
  border:none; padding:8px 12px; border-radius:6px; cursor:pointer; transition:0.3s;
}
.toggle-btn:hover { background:#0d6efd; }
/* Overlay */
.overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); display:none; z-index:1040; }
.overlay.show { display:block; }
/* Content */
.content {
  transition:margin-left 0.4s ease;
  margin-left:250px;
  padding:20px;
  flex: 1;
}
.content.full { margin-left:0; }
/* Footer */
footer {
  background:#212529;
  color:#fff;
  text-align:right;
  padding:10px;
  font-size:14px;
  margin-top:0;
}
/* Table */
.table-responsive { background:#fff; border-radius:10px; box-shadow:0 1px 8px rgba(0,0,0,0.08); }
table { width: 100%; min-width: 950px; border-collapse: collapse; font-size: 14px; }
th, td { text-align: left; vertical-align: middle !important; white-space: nowrap; padding: 8px; }
.sifat-biasa { background-color:#e9ecef; }
.sifat-penting { background-color:#fff3cd; }
.sifat-segera { background-color:#cfe2ff; }
.sifat-rahasia { background-color:#f8d7da; }
/* Mobile */
@media(max-width:992px){
  .sidebar{transform:translateX(-260px);}
  .sidebar.show{transform:translateX(0);}
  .content{margin-left:0;}
}
</style>
</head>
<body>

<button class="toggle-btn" id="toggleSidebar">☰</button>

<div class="sidebar" id="sidebar">
  <h5>ARSIP SURAT</h5>
  <ul class="nav flex-column">
    <li class="nav-item"><a href="dashboard.php" class="nav-link">🏠 Dashboard</a></li>
    <li class="nav-item"><a href="surat_masuk.php" class="nav-link active">📥 Surat Masuk</a></li>
    <li class="nav-item"><a href="surat_keluar.php" class="nav-link">📤 Surat Keluar</a></li>
    <li class="nav-item"><a href="logout.php" onclick="return confirm('Yakin ingin keluar?')" class="nav-link">🚪 Log out</a></li>
  </ul>
</div>

<div class="overlay" id="overlay"></div>

<div class="content" id="content">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
      <h4 class="mb-2 mb-md-0">📥 Data Surat Masuk</h4>
      <div class="d-flex gap-2">
          <a href="tambah_masuk.php" class="btn btn-success">+ Tambah Surat</a>
          <a href="export_surat_masuk.php?<?= http_build_query($_GET) ?>" class="btn btn-outline-primary">📊 Export Excel</a>
      </div>
  </div>

  <!-- Filter -->
  <div class="card card-body mb-3 shadow-sm">
      <form method="get" class="mb-2">
          <div class="row g-2 align-items-center">
              <div class="col-md-3"><input type="text" name="cari_nomor" class="form-control" placeholder="Cari Nomor Surat" value="<?= htmlspecialchars($cari_nomor) ?>"></div>
              <div class="col-md-3">
                  <select name="sifat" class="form-select">
                      <option value="">-- Semua Sifat Surat --</option>
                      <option value="Biasa" <?= $sifat=="Biasa"?"selected":"" ?>>Biasa</option>
                      <option value="Penting" <?= $sifat=="Penting"?"selected":"" ?>>Penting</option>
                      <option value="Segera" <?= $sifat=="Segera"?"selected":"" ?>>Segera</option>
                      <option value="Rahasia" <?= $sifat=="Rahasia"?"selected":"" ?>>Rahasia</option>
                  </select>
              </div>
              <div class="col-md-2"><input type="date" name="dari" class="form-control" value="<?= htmlspecialchars($dari) ?>"></div>
              <div class="col-md-2"><input type="date" name="sampai" class="form-control" value="<?= htmlspecialchars($sampai) ?>"></div>
              <div class="col-md-2 d-flex gap-2">
                  <button class="btn btn-primary flex-grow-1">Filter</button>
                  <a href="surat_masuk.php" class="btn btn-secondary flex-grow-1">Reset</a>
              </div>
          </div>
      </form>

      <div class="d-flex gap-2 flex-wrap mt-1">
          <?php $filter_tindak = $_GET['tindak'] ?? ''; ?>
          <a href="?<?= http_build_query(array_merge($_GET, ['tindak' => ''])) ?>" class="btn btn-outline-secondary btn-sm <?= $filter_tindak==''?'active':'' ?>">Semua <span class="badge bg-secondary"><?= $total_semua ?></span></a>
          <a href="?<?= http_build_query(array_merge($_GET, ['tindak' => 'kosong'])) ?>" class="btn btn-outline-danger btn-sm <?= $filter_tindak=='kosong'?'active':'' ?>">Belum Tindak Lanjut <span class="badge bg-danger"><?= $total_kosong ?></span></a>
          <a href="?<?= http_build_query(array_merge($_GET, ['tindak' => 'isi'])) ?>" class="btn btn-outline-success btn-sm <?= $filter_tindak=='isi'?'active':'' ?>">Sudah Tindak Lanjut <span class="badge bg-success"><?= $total_isi ?></span></a>
      </div>
  </div>

  <!-- Tabel -->
  <div class="table-responsive shadow-sm">
      <table class="table table-bordered table-striped table-hover align-middle">
          <thead class="table-dark text-center">
              <tr>
                  <th class="text-center">No</th>
                  <th class="text-center">Tanggal Surat</th>
                  <th class="text-center">Nomor Surat</th>
                  <th class="text-center">Sifat Surat</th>
                  <th class="text-center">Disposisi Dari</th>
                  <th class="text-center">Nomor Agenda</th>
                  <th class="text-center">Tanggal Disposisi</th>
                  <th class="text-center">Isi Singkat</th>
                  <th class="text-center">Catatan</th>
                  <th class="text-center">Tindak Lanjut Katim</th>
                  <th class="text-center">File</th>
                  <th class="text-center">Aksi</th>
              </tr>
          </thead>
          <tbody>
              <?php if (mysqli_num_rows($result) == 0): ?>
                  <tr>
                      <td colspan="12" class="text-center text-muted py-3">Tidak ada data ditemukan.</td>
                  </tr>
              <?php else: ?>
                  <?php $no = $offset + 1; while($data = mysqli_fetch_assoc($result)): ?>
                  <?php
                      $kelas_td = '';
                      switch($data['sifat_surat']) {
                          case 'Biasa': $kelas_td = 'sifat-biasa'; break;
                          case 'Penting': $kelas_td = 'sifat-penting'; break;
                          case 'Segera': $kelas_td = 'sifat-segera'; break;
                          case 'Rahasia': $kelas_td = 'sifat-rahasia'; break;
                      }
                  ?>
                  <tr>
                      <td class="<?= $kelas_td ?> text-center"><?= $no++ ?></td>
                      <td class="<?= $kelas_td ?> text-center"><?= $data['tanggal_surat'] ?></td>
                      <td><?= $data['nomor_surat'] ?></td>
                      <td class="<?= $kelas_td ?> text-center"><?= $data['sifat_surat'] ?></td>
                      <td class="<?= $kelas_td ?> text-center"><?= $data['disposisi_dari'] ?></td>
                      <td class="<?= $kelas_td ?> text-center"><?= $data['nomor_agenda_disposisi'] ?></td>
                      <td class="<?= $kelas_td ?> text-center"><?= $data['tanggal_disposisi'] ?></td>
                      <td><?= $data['isi_singkat'] ?></td>
                      <td><?= $data['catatan'] ?></td>
                      <td><?= $data['tindak_lanjut_katim'] ?></td>
                      <td class="text-center">
                          <?php if($data['link_file']): ?>
                              <a href="<?= $data['link_file'] ?>" target="_blank" class="btn btn-outline-primary btn-sm">Lihat</a>
                          <?php else: ?>
                              <span class="text-muted">-</span>
                          <?php endif; ?>
                      </td>
                      <td class="text-center">
                          <a href="edit_masuk.php?id=<?= $data['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                          <a href="hapus_masuk.php?id=<?= $data['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus surat ini?')">Hapus</a>
                      </td>
                  </tr>
                  <?php endwhile; ?>
              <?php endif; ?>
          </tbody>
      </table>
  </div>

  <!-- Pagination -->
  <?php if ($total_pages > 1): ?>
  <nav class="mt-3">
      <ul class="pagination justify-content-center flex-wrap">
          <?php if ($page > 1): $params = $_GET; $params['page'] = $page - 1; ?>
              <li class="page-item"><a class="page-link" href="?<?= http_build_query($params) ?>">« Sebelumnya</a></li>
          <?php endif; ?>
          <?php for ($i = 1; $i <= $total_pages; $i++): $active = $i == $page ? 'active' : ''; $params = $_GET; $params['page'] = $i; ?>
              <li class="page-item <?= $active ?>"><a class="page-link" href="?<?= http_build_query($params) ?>"><?= $i ?></a></li>
          <?php endfor; ?>
          <?php if ($page < $total_pages): $params = $_GET; $params['page'] = $page + 1; ?>
              <li class="page-item"><a class="page-link" href="?<?= http_build_query($params) ?>">Selanjutnya »</a></li>
          <?php endif; ?>
      </ul>
  </nav>
  <?php endif; ?>
</div>

<footer>© <?= date('Y') ?> Arsip Persuratan IT Perkantoran | LPP TVRI</footer>

<script>
const sidebar = document.getElementById('sidebar');
const content = document.getElementById('content');
const overlay = document.getElementById('overlay');
const toggleBtn = document.getElementById('toggleSidebar');

toggleBtn.addEventListener('click', () => {
  if (window.innerWidth >= 992) {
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
