<?php
include 'koneksi.php';
session_start();

// Cek login
if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// Ambil id dari URL dan pastikan integer
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0){
    die("ID tidak valid.");
}

// Ambil data surat berdasarkan id menggunakan prepared statement
$stmt = $koneksi->prepare("SELECT * FROM surat_keluar WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if(!$data){
    die("Data surat tidak ditemukan.");
}

// Proses update
if(isset($_POST['update'])){
    // Ambil input dan trim
    $tanggal = trim($_POST['tanggal_surat']);
    $nomor   = trim($_POST['nomor_surat']);
    $isi     = trim($_POST['isi_singkat']);
    $kepada  = trim($_POST['kepada']);
    $ket     = trim($_POST['keterangan']);
    $link    = trim($_POST['link_file']);

    // Validasi sederhana
    if(empty($tanggal) || empty($nomor)){
        $error = "Tanggal dan Nomor Surat wajib diisi.";
    } else {
        // Update menggunakan prepared statement
        $stmt = $koneksi->prepare("UPDATE surat_keluar SET tanggal_surat=?, nomor_surat=?, isi_singkat=?, kepada=?, keterangan=?, link_file=? WHERE id=?");
        $stmt->bind_param("ssssssi", $tanggal, $nomor, $isi, $kepada, $ket, $link, $id);

        if($stmt->execute()){
            header("Location: surat_keluar.php?status=success");
            exit;
        } else {
            $error = "Update gagal: ".$stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Surat Keluar</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4 mb-4">
    <div class="card shadow p-3 p-md-4">
        <h4 class="mb-4 text-center">Edit Surat Keluar</h4>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="row mb-3">
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <label>Tanggal Surat</label>
                    <input type="date" name="tanggal_surat" value="<?= htmlspecialchars($data['tanggal_surat']) ?>" class="form-control" required>
                </div>
                <div class="col-12 col-md-6">
                    <label>Nomor Surat</label>
                    <input type="text" name="nomor_surat" value="<?= htmlspecialchars($data['nomor_surat']) ?>" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Isi Singkat / Tujuan</label>
                <textarea name="isi_singkat" class="form-control" rows="2"><?= htmlspecialchars($data['isi_singkat']) ?></textarea>
            </div>

            <div class="mb-3">
                <label>Kepada</label>
                <input type="text" name="kepada" value="<?= htmlspecialchars($data['kepada']) ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="2"><?= htmlspecialchars($data['keterangan']) ?></textarea>
            </div>

            <div class="mb-3">
                <label>Link File Google Drive (PDF)</label>
                <input type="url" name="link_file" value="<?= htmlspecialchars($data['link_file']) ?>" class="form-control">
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" name="update" class="btn btn-warning">Update</button>
                <a href="surat_keluar.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
