<?php
session_start();
include "config.php";

if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if(isset($_POST['simpan'])){
    // Mendapatkan data POST
    $tanggal_surat      = $_POST['tanggal_surat'];
    $nomor_surat        = $_POST['nomor_surat'];
    $sifat_surat        = $_POST['sifat_surat'];
    $disposisi_dari     = $_POST['disposisi_dari'];
    $nomor_agenda       = $_POST['nomor_agenda_disposisi'];
    $tanggal_disposisi  = $_POST['tanggal_disposisi'];
    $isi_singkat        = $_POST['isi_singkat'];
    $catatan            = $_POST['catatan'];
    $tindak_lanjut      = $_POST['tindak_lanjut_katim'];
    
    // --- LOGIKA UPLOAD FILE BARU ---
    $target_dir = "uploads/";
    $file_path_db = NULL; 
    $uploadOk = 1;

    // Pastikan file terupload dan tidak error
    if (isset($_FILES["pdf_file"]) && $_FILES["pdf_file"]["error"] == 0) {
        
        $file_ext = strtolower(pathinfo($_FILES["pdf_file"]["name"], PATHINFO_EXTENSION));
        
        // 1. Validasi Tipe & Ukuran (PDF & Max 5MB)
        if($file_ext != "pdf") {
            echo "<div class='alert alert-danger'>Hanya file PDF yang diizinkan!</div>";
            $uploadOk = 0;
        } elseif ($_FILES["pdf_file"]["size"] > 5000000) {
            echo "<div class='alert alert-danger'>Ukuran file terlalu besar (Max 5MB)!</div>";
            $uploadOk = 0;
        }
        
        // 2. Proses Upload jika validasi OK
        if ($uploadOk == 1) {
            $new_file_name = uniqid('surat_', true) . '.' . $file_ext;
            $target_file = $target_dir . $new_file_name;
            
            if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
                $file_path_db = $target_file; 
            } else {
                echo "<div class='alert alert-danger'>Gagal mengupload file ke server!</div>";
                $uploadOk = 0;
            }
        }
    } else {
        // Jika file tidak ada atau gagal upload karena tidak diisi (required)
        echo "<div class='alert alert-danger'>Silakan upload file PDF surat.</div>";
        $uploadOk = 0;
    }
    // --- END LOGIKA UPLOAD ---
    
    // 3. Simpan Data ke Database jika upload file sukses
    if ($uploadOk == 1) {
        // Prepared statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO surat_masuk 
            (tanggal_surat, nomor_surat, sifat_surat, disposisi_dari, nomor_agenda_disposisi, tanggal_disposisi, isi_singkat, catatan, tindak_lanjut_katim, link_file) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Menggunakan $file_path_db sebagai pengganti link_file
        $stmt->bind_param("ssssssssss", $tanggal_surat, $nomor_surat, $sifat_surat, $disposisi_dari, $nomor_agenda, $tanggal_disposisi, $isi_singkat, $catatan, $tindak_lanjut, $file_path_db);

        if($stmt->execute()){
            header("Location: surat_masuk.php");
            exit;
        } else {
            // Ini akan muncul jika ada masalah di query DB (misal: kolom kurang/lebih)
            echo "<div class='alert alert-danger'>Gagal menyimpan data surat ke database!</div>";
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
    <title>Tambah Surat Masuk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: flex; min-height: 100vh; overflow-x: hidden; background-color: #f8f9fa; }
        .sidebar { width: 250px; background-color: #212529; color: white; transition: transform 0.3s ease; }
        .sidebar.hidden { transform: translateX(-100%); }
        .content { flex-grow: 1; transition: all 0.3s ease; }
        .content.full { width: 100%; margin-left: 0; }
        @media (max-width: 768px) { .sidebar { position: fixed; z-index: 1000; height: 100%; } }
    </style>
</head>
<body>
<?php include "sidebar.php"; ?>

<div class="content p-4 flex-fill">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>📥 Tambah Surat Masuk</h4>
    </div>

    <form method="post" enctype="multipart/form-data" onsubmit="return confirm('Apakah Anda yakin ingin menyimpan data ini?');">        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tanggal Surat</label>
                <input type="date" name="tanggal_surat" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Nomor Surat</label>
                <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 123/INTERNAL/I/2025">
            </div>
        </div>

        <div class="mb-3">
            <label>Sifat Surat</label>
            <select name="sifat_surat" class="form-select" required>
                <option value="Biasa">Biasa</option>
                <option value="Penting">Penting</option>
                <option value="Segera">Segera</option>
                <option value="Rahasia">Rahasia</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Disposisi Dari</label>
                <input type="text" name="disposisi_dari" class="form-control" placeholder="KPP TIMB">
            </div>
            <div class="col-md-6 mb-3">
                <label>Nomor Agenda Disposisi</label>
                <input type="text" name="nomor_agenda_disposisi" class="form-control" placeholder="Contoh: No. Agenda 1">
            </div>
        </div>

        <div class="mb-3">
            <label>Tanggal Disposisi</label>
            <input type="date" name="tanggal_disposisi" class="form-control">
        </div>

        <div class="mb-3">
            <label>Isi Singkat</label>
            <textarea name="isi_singkat" class="form-control" rows="2" placeholder="Tuliskan isi singkat surat..."></textarea>
        </div>

        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan dari KPP TIMB"></textarea>
        </div>

        <div class="mb-3">
            <label>Tindak Lanjut Katim</label>
            <textarea name="tindak_lanjut_katim" class="form-control" rows="2" placeholder="Boleh dikosongkan jika belum ada tindak lanjut"></textarea>
        </div>

        <div class="mb-3">
            <label>Upload File Surat (PDF)</label>
            <input type="file" name="pdf_file" class="form-control" accept=".pdf" required> 
            <small class="text-muted">Upload file PDF surat langsung dari perangkat Anda.</small>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">💾 Simpan</button>
        <a href="surat_masuk.php" class="btn btn-secondary">⬅ Kembali</a>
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

    window.addEventListener('resize', () => {
        if(window.innerWidth <= 768){
            sidebar.classList.add('hidden');
            content.classList.add('full');
        } else {
            sidebar.classList.remove('hidden');
            content.classList.remove('full');
        }
    });
</script>
</body>
</html>
