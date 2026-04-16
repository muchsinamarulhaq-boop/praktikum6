<?php
session_start();

// 1. Proteksi Login
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'Laporan.php';
$app = new Laporan();

// 2. Logika Simpan Laporan
if (isset($_POST['btn_simpan'])) {
    $app->simpanLaporan($_POST['nama'], $_POST['judul'], $_POST['isi'], $_FILES['foto']);
    header("Location: dashboard.php");
    exit;
}

// 3. Logika Hapus Laporan
if (isset($_GET['hapus'])) {
    $app->hapusLaporan($_GET['hapus']);
    header("Location: dashboard.php");
    exit;
}

// 4. Ambil Data
$daftarLaporan = $app->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SUARADAYA - Admin</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --pastel-pink: #fce4ec;
        }

        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #eee;
            font-weight: 700;
            padding: 1.2rem;
            border-radius: 12px 12px 0 0 !important;
        }

        /* Table Styling */
        .table thead th {
            background-color: #fcfcfc;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            color: #6c757d;
            border-bottom: 2px solid #f1f1f1;
        }

        .img-report {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .img-report:hover {
            transform: scale(1.1);
        }

        /* Action Buttons - Perbaikan dari yang gepeng */
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s;
            text-decoration: none;
            min-width: 90px;
            border: none;
        }

        .btn-edit {
            background-color: #ffca28;
            color: #000;
        }

        .btn-edit:hover {
            background-color: #ffb300;
            color: #000;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: #ff5252;
            color: #fff;
        }

        .btn-delete:hover {
            background-color: #e53935;
            color: #fff;
            transform: translateY(-2px);
        }

        .bi {
            line-height: 1;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">SUARADAYA <span class="text-info">Admin</span></a>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-light me-3 d-none d-md-block">Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm px-3 border-2 fw-bold">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row g-4">
            
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-plus-circle-fill me-2 text-primary"></i>Input Laporan Warga
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Pelapor</label>
                                <input type="text" name="nama" class="form-control form-control-lg fs-6" placeholder="Contoh: Budi Sudarsono" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Aduan</label>
                                <input type="text" name="judul" class="form-control form-control-lg fs-6" placeholder="Judul singkat aduan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Detail Laporan</label>
                                <textarea name="isi" class="form-control fs-6" rows="4" placeholder="Ceritakan detail kejadian..." required></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Foto Bukti</label>
                                <input type="file" name="foto" class="form-control" accept="image/*" required>
                            </div>
                            <button type="submit" name="btn_simpan" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                                <i class="bi bi-send-fill me-2"></i>Simpan Laporan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-table me-2 text-primary"></i>Daftar Laporan Masuk</span>
                        <span class="badge bg-primary rounded-pill"><?= $daftarLaporan->num_rows ?> Total</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Pelapor</th>
                                        <th>Laporan</th>
                                        <th class="text-center">Foto</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($daftarLaporan->num_rows > 0): ?>
                                        <?php while($row = $daftarLaporan->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold"><?= htmlspecialchars($row['nama_pelapor']) ?></div>
                                                <div class="text-muted small"><?= date('d M Y', strtotime($row['tanggal_input'])) ?></div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['judul_laporan']) ?></div>
                                                <div class="text-muted small text-truncate" style="max-width: 200px;">
                                                    <?= htmlspecialchars($row['isi_laporan']) ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <a href="img/laporan/<?= $row['foto_bukti'] ?>" target="_blank">
                                                    <img src="img/laporan/<?= $row['foto_bukti'] ?>" class="img-report shadow-sm border" alt="bukti">
                                                </a>
                                            </td>
                                            <td class="text-center pe-4">
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="edit_laporan.php?id=<?= $row['id_laporan'] ?>" class="btn-action btn-edit shadow-sm">
                                                        <i class="bi bi-pencil-square me-2"></i>Edit
                                                    </a>
                                                    <a href="?hapus=<?= $row['id_laporan'] ?>" class="btn-action btn-delete shadow-sm" onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                                                        <i class="bi bi-trash3-fill me-2"></i>Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Belum ada laporan masuk.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>