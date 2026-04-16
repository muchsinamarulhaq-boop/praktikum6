<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'Laporan.php';
$app = new Laporan();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];
$data = $app->ambilSatuLaporan($id);

if (isset($_POST['btn_update'])) {
    $app->updateLaporan($id, $_POST['nama'], $_POST['judul'], $_POST['isi'], $_FILES['foto']);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Laporan - SUARADAYA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">Edit Laporan #<?= $id ?></div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label>Nama Pelapor</label>
                                <input type="text" name="nama" class="form-control" value="<?= $data['nama_pelapor'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Judul Aduan</label>
                                <input type="text" name="judul" class="form-control" value="<?= $data['judul_laporan'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Detail Laporan</label>
                                <textarea name="isi" class="form-control" rows="4" required><?= $data['isi_laporan'] ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Foto Saat Ini</label><br>
                                <img src="img/laporan/<?= $data['foto_bukti'] ?>" width="150" class="img-thumbnail mb-2">
                                <input type="file" name="foto" class="form-control" accept="image/*">
                                <small class="text-muted">*Kosongkan jika tidak ingin mengganti foto</small>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                                <button type="submit" name="btn_update" class="btn btn-success">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>