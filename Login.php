<?php
session_start();
require_once 'Database.php';

class Login extends Database {
    public function cekLogin($username, $password) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM data_registrasi WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $_SESSION['is_admin'] = true;
                    $_SESSION['username'] = $user['username'];
                    return true;
                }
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
        return false;
    }
}

if (isset($_POST['login'])) {
    $auth = new Login();
    if ($auth->cekLogin($_POST['username'], $_POST['password'])) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login SUARADAYA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #fce4ec; }
        .login-container { margin-top: 100px; max-width: 400px; }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="login-container card shadow p-4 w-100">
            <h3 class="text-center mb-4">Login SUARADAYA</h3>
            <?php if(isset($error)): ?>
                <div class="alert alert-danger text-center small"><?= $error ?></div>
            <?php endif; ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
            </form>
            <div class="text-center mt-3 small">Belum punya akun? <a href="registrasi.php">Daftar</a></div>
        </div>
    </div>
</body>
</html>