<?php
require_once 'Database.php'; // Ubah dari koneksi.php ke Database.php
$msg = "";
$status = "danger";

if (isset($_POST['btn_reg'])) {
    if ($_POST['password'] !== $_POST['konfirmasi_password']) {
        $msg = "Password tidak cocok!";
    } else {
        $auth = new Database();
        $res = $auth->register($_POST['nama'], $_POST['email'], $_POST['username'], $_POST['password']);
        if ($res === true) {
            echo "<script>alert('Berhasil Daftar!'); window.location='login.php';</script>";
            exit;
        } else { 
            $msg = $res; 
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar SUARADAYA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>body { background-color: #fce4ec; } .card { max-width: 400px; margin: 50px auto; border-radius: 15px; }</style>
</head>
<body>
    <div class="card shadow p-4">
        <h4 class="text-center mb-4">Registrasi Akun</h4>
        <?php if($msg): ?> <div class="alert alert-<?= $status ?> small"><?= $msg ?></div> <?php endif; ?>
        <form method="POST">
            <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <input type="password" name="konfirmasi_password" class="form-control mb-3" placeholder="Konfirmasi Password" required>
            <button type="submit" name="btn_reg" class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="text-center mt-3 small">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>