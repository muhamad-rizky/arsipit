<?php
session_start();
include "config.php";

if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$pesan_sukses = '';
$pesan_error = '';

if(isset($_POST['simpan'])){
    // 1. Ambil data POST
    $tanggal = $_POST['tanggal_surat'];
    $nomor   = $_POST['nomor_surat'];
    $isi     = $_POST['isi_singkat'];
    $kepada  = $_POST['kepada'];
    $ket     = $_POST['keterangan'];

    // --- LOGIKA UPLOAD FILE BARU ---
    $target_dir = "uploads/surat_keluar/"; // Tentukan subfolder khusus
    $file_path_db = NULL; 
    $uploadOk = 1;
    
    // Pastikan folder 'uploads/surat_keluar/' ada dan bisa ditulisi
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (isset($_FILES["pdf_file"]) && $_FILES["pdf_file"]["error"] == 0) {
        
        $file_ext = strtolower(pathinfo($_FILES["pdf_file"]["name"], PATHINFO_EXTENSION));
        
        // Validasi Tipe & Ukuran (Hanya PDF, Max 5MB)
        if($file_ext != "pdf") {
            $pesan_error = "Hanya file PDF yang diizinkan!";
            $uploadOk = 0;
        } elseif ($_FILES["pdf_file"]["size"] > 5000000) {
            $pesan_error = "Ukuran file terlalu besar (Max 5MB)!";
            $uploadOk = 0;
        }
        
        // Proses Upload jika validasi OK
        if ($uploadOk == 1) {
            $new_file_name = 'keluar_' . uniqid('', true) . '.' . $file_ext;
            $target_file = $target_dir . $new_file_name;
            
            if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
                $file_path_db = $target_file; // Simpan path untuk dimasukkan ke database
            } else {
                $pesan_error = "Gagal mengupload file ke server!";
                $uploadOk = 0;
            }
        }
    } else {
        // Jika file adalah mandatory (wajib diisi)
        $pesan_error = "Silakan upload file PDF surat.";
        $uploadOk = 0;
    }
    // --- END LOGIKA UPLOAD FILE BARU ---
    
    // 2. Simpan Data ke Database jika upload file sukses
    if ($uploadOk == 1) {
        // Prepared statement untuk mencegah SQL Injection
        $stmt = $conn->prepare("INSERT INTO surat_keluar 
            (tanggal_surat, nomor_surat, isi_singkat, kepada, keterangan, link_file)
            VALUES (?, ?, ?, ?, ?, ?)");
        
        // Perhatikan: $file_path_db menggantikan $link yang lama
        $stmt->bind_param("ssssss", $tanggal, $nomor, $isi, $kepada, $ket, $file_path_db);

        if($stmt->execute()){
            $pesan_sukses = "Data berhasil disimpan!";
            // Optional: redirect setelah 1 detik
            header("Refresh:1; url=surat_keluar.php");
        } else {
            $pesan_error = "Terjadi kesalahan pada database: ".$stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Surat Keluar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            background-color: #212529;
            color: white;
            transition: transform 0.3s ease;
        }
        .sidebar.hidden { transform: translateX(-100%); }
        .content { flex-grow: 1; transition: all 0.3s ease; }
        .content.full { width: 100%; margin-left: 0; }
        @media (max-width: 768px) {
            .sidebar { position: fixed; z-index: 1000; height: 100%; }
        }
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content p-4 flex-fill">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>📤 Tambah Surat Keluar</h4>
    </div>

    <?php if($pesan_sukses): ?>
        <div class="alert alert-success"><?= $pesan_sukses ?></div>
    <?php endif; ?>
    <?php if($pesan_error): ?>
        <div class="alert alert-danger"><?= $pesan_error ?></div>
    <?php endif; ?>

    <form method="post" class="mt-3" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Surat</label>
                <input type="date" name="tanggal_surat" class="form-control" required
                    value="<?= htmlspecialchars($_POST['tanggal_surat'] ?? '') ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nomor Surat</label>
                <input type="text" name="nomor_surat" class="form-control" required
                    value="<?= htmlspecialchars($_POST['nomor_surat'] ?? '') ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Isi Singkat / Tujuan</label>
            <textarea name="isi_singkat" class="form-control" rows="2" required><?= htmlspecialchars($_POST['isi_singkat'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Kepada</label>
            <input type="text" name="kepada" class="form-control" required
                value="<?= htmlspecialchars($_POST['kepada'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2"><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload File Surat (PDF)</label>
            <input type="file" name="pdf_file" class="form-control" accept=".pdf" required>
            <small class="text-muted">Upload File PDF surat langsung dari perangkat Anda.</small>
        </div>

        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="surat_keluar.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
    const sidebar = document.querySelector('.sidebar');
    const content = document.querySelector('.content');
    const toggleSidebar = document.getElementById('toggleSidebar');

    toggleSidebar?.addEventListener('click', () => {
        sidebar.classList.toggle('hidden');
        content.classList.toggle('full');
    });
</script>

</body>
</html>
