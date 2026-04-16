<?php
require_once 'Database.php';

class Laporan extends Database {
    
    public function tampilkanSemua() {
        $sql = "SELECT * FROM laporan ORDER BY tanggal_input DESC";
        return $this->conn->query($sql);
    }

    public function simpanLaporan($nama, $judul, $isi, $file) {
        $direktori = "img/laporan/";
        
        // Buat direktori jika belum ada
        if (!is_dir($direktori)) {
            mkdir($direktori, 0777, true);
        }

        $namaFile = time() . "_" . basename($file["name"]);
        $targetPath = $direktori . $namaFile;

        if (move_uploaded_file($file["tmp_name"], $targetPath)) {
            $stmt = $this->conn->prepare("INSERT INTO laporan (nama_pelapor, judul_laporan, isi_laporan, foto_bukti) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $judul, $isi, $namaFile);
            return $stmt->execute();
        }
        return false;
    }

    public function hapusLaporan($id) {
        // Gunakan Prepared Statement untuk keamanan
        $stmtSelect = $this->conn->prepare("SELECT foto_bukti FROM laporan WHERE id_laporan = ?");
        $stmtSelect->bind_param("i", $id);
        $stmtSelect->execute();
        $res = $stmtSelect->get_result();
        $data = $res->fetch_assoc();
        
        if ($data) {
            $path = "img/laporan/" . $data['foto_bukti'];
            if (file_exists($path)) {
                unlink($path);
            }
            $stmtDelete = $this->conn->prepare("DELETE FROM laporan WHERE id_laporan = ?");
            $stmtDelete->bind_param("i", $id);
            return $stmtDelete->execute();
        }
        return false;
    }
    
    // Ambil satu data laporan berdasarkan ID untuk diletakkan di form edit
public function ambilSatuLaporan($id) {
    $stmt = $this->conn->prepare("SELECT * FROM laporan WHERE id_laporan = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Update data laporan
public function updateLaporan($id, $nama, $judul, $isi, $file = null) {
    if ($file && $file['name'] != "") {
        // Jika ada upload foto baru, hapus foto lama dan upload yang baru
        $res = $this->conn->query("SELECT foto_bukti FROM laporan WHERE id_laporan=$id");
        $lama = $res->fetch_assoc();
        unlink("img/laporan/" . $lama['foto_bukti']);

        $namaFile = time() . "_" . basename($file["name"]);
        move_uploaded_file($file["tmp_name"], "img/laporan/" . $namaFile);

        $stmt = $this->conn->prepare("UPDATE laporan SET nama_pelapor=?, judul_laporan=?, isi_laporan=?, foto_bukti=? WHERE id_laporan=?");
        $stmt->bind_param("ssssi", $nama, $judul, $isi, $namaFile, $id);
    } else {
        // Jika foto tidak diganti
        $stmt = $this->conn->prepare("UPDATE laporan SET nama_pelapor=?, judul_laporan=?, isi_laporan=? WHERE id_laporan=?");
        $stmt->bind_param("sssi", $nama, $judul, $isi, $id);
    }
    return $stmt->execute();
}
}