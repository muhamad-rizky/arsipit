<?php
session_start();
include "config.php";
if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// --- Ambil & sanitasi filter ---
$nomor_surat = mysqli_real_escape_string($conn, $_GET['nomor_surat'] ?? '');
$dari = mysqli_real_escape_string($conn, $_GET['dari'] ?? '');
$sampai = mysqli_real_escape_string($conn, $_GET['sampai'] ?? '');

// --- Pagination ---
$limit = 10; // jumlah data per halaman
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- Bangun query dasar ---
$query_str = "FROM surat_keluar WHERE 1";
if($nomor_surat != '') $query_str .= " AND nomor_surat LIKE '%$nomor_surat%'";
if($dari != '' && $sampai != '') $query_str .= " AND tanggal_surat BETWEEN '$dari' AND '$sampai'";

// --- Hitung total data ---
$total_query = mysqli_query($conn, "SELECT COUNT(*) AS total $query_str");
$total_row = mysqli_fetch_assoc($total_query);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $limit);

// --- Ambil data dengan limit ---
$data_query = mysqli_query($conn, "SELECT * $query_str ORDER BY tanggal_surat DESC, id DESC LIMIT $offset, $limit");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📤 Surat Keluar</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { background:#f8f9fa; font-family:"Segoe UI",sans-serif; overflow-x:hidden; margin:0; display:flex; flex-direction:column; min-height:100vh; }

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
.sidebar .nav-link.active { background:#0d6efd; font-weight:600; }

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
.content { transition:margin-left 0.4s ease; margin-left:250px; padding:20px; flex-grow:1; }
.content.full { margin-left:0; }

/* Table */
.table-responsive { background:#fff; border-radius:10px; box-shadow:0 1px 8px rgba(0,0,0,0.08); }
table { width:100%; min-width:950px; border-collapse:collapse; font-size:14px; }
th, td { text-align:left; vertical-align:middle !important; white-space:nowrap; padding:8px; }

/* Footer */
footer { background:#212529; color:#fff; text-align:right; padding:10px; font-size:14px; }

/* Mobile */
@media(max-width:992px){
  .sidebar{transform:translateX(-260px);}
  .sidebar.show{transform:translateX(0);}
  .content{margin-left:0;}
}
@media(max-width:576px){
  .table-responsive { font-size:13px; }
  .btn { font-size:13px; padding:5px 8px; }
  input { font-size:13px; }
}
</style>
</head>
<body>

<!-- Toggle Button -->
<button class="toggle-btn" id="toggleSidebar">☰</button>

<div class="sidebar" id="sidebar">
  <h5>ARSIP SURAT</h5>
  <ul class="nav flex-column">
    <li class="nav-item"><a href="dashboard.php" class="nav-link">🏠 Dashboard</a></li>
    <li class="nav-item"><a href="surat_masuk.php" class="nav-link">📥 Surat Masuk</a></li>
    <li class="nav-item"><a href="surat_keluar.php" class="nav-link active">📤 Surat Keluar</a></li>
    <li class="nav-item"><a href="logout.php" onclick="return confirm('Yakin ingin keluar?')" class="nav-link">🚪 Log out</a></li>
  </ul>
</div>
<div class="overlay" id="overlay"></div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h4 class="mb-2 mb-md-0">📤 Data Surat Keluar</h4>
        <div class="d-flex gap-2">
            <a href="tambah_keluar.php" class="btn btn-success">+ Tambah Surat</a>
            <a href="export_surat_keluar.php?<?= http_build_query($_GET) ?>" class="btn btn-outline-primary">📊 Export Excel</a>
        </div>
    </div>

    <!-- Filter -->
    <div class="card card-body mb-3 shadow-sm">
        <form method="get" class="mb-2">
            <div class="row g-2 align-items-center">
                <div class="col-md-3"><input type="text" name="nomor_surat" class="form-control" placeholder="Cari Nomor Surat" value="<?= htmlspecialchars($nomor_surat) ?>"></div>
                <div class="col-md-3"><input type="date" name="dari" class="form-control" value="<?= htmlspecialchars($dari) ?>"></div>
                <div class="col-md-3"><input type="date" name="sampai" class="form-control" value="<?= htmlspecialchars($sampai) ?>"></div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary flex-grow-1">Filter</button>
                    <a href="surat_keluar.php" class="btn btn-secondary flex-grow-1">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel surat -->
    <div class="table-responsive shadow-sm">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Tanggal Surat</th>
                    <th class="text-center">Nomor Surat</th>
                    <th class="text-center">Isi Singkat / Tujuan</th>
                    <th class="text-center">Kepada</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">File</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($data_query) == 0):
                    echo '<tr><td colspan="8" class="text-center text-muted py-3">Tidak ada data ditemukan</td></tr>';
                else:
                    $no = $offset + 1;
                    while($data = mysqli_fetch_assoc($data_query)):
                ?>
                <tr>
                    <td class="<?= $kelas_td ?> text-center"><?= $no++ ?></td>
                    <td class="<?= $kelas_td ?> text-center"><?= htmlspecialchars($data['tanggal_surat']) ?></td>
                    <td class="<?= $kelas_td ?> text-center"><?= htmlspecialchars($data['nomor_surat']) ?></td>
                    <td><?= htmlspecialchars($data['isi_singkat']) ?></td>
                    <td class="<?= $kelas_td ?> text-center"><?= htmlspecialchars($data['kepada']) ?></td>
                    <td><?= htmlspecialchars($data['keterangan']) ?></td>
                    <td class="text-center">
                        <?php if(!empty($data['link_file'])): ?>
                            <a href="<?= htmlspecialchars($data['link_file']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">Lihat</a>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="edit_keluar.php?id=<?= $data['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus_keluar.php?id=<?= $data['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus surat ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; endif; ?>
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

            <?php for ($i = 1; $i <= $total_pages; $i++):
                $active = $i == $page ? 'active' : '';
                $params = $_GET; $params['page'] = $i;
            ?>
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
const content = document.querySelector('.content');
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
