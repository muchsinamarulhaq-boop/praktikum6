<?php
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $db   = "suaradaya";
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    // Menambahkan fungsi register agar file registrasi.php bekerja
    public function register($nama, $email, $username, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO data_registrasi (nama, email, username, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $username, $hashed_password);
        
        if ($stmt->execute()) {
            return true;
        } else {
            return "Gagal mendaftar: " . $this->conn->error;
        }
    }
}