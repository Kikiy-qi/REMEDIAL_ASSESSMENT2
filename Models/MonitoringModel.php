<?php
class MonitoringModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $query = mysqli_query($this->conn, 
            "SELECT m.*, u.nama AS nama_operator 
             FROM monitoring m 
             INNER JOIN users u ON m.user_id = u.id 
             ORDER BY m.waktu_monitoring DESC"
        );
        $data = [];
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }

    public function getAllByUser($userId) {
        $userId = (int) $userId;
        $query = mysqli_query($this->conn, 
            "SELECT * FROM monitoring 
             WHERE user_id = '$userId' 
             ORDER BY waktu_monitoring DESC"
        );
        $data = [];
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }

    public function getById($id) {
        $id = (int) $id;
        $query = mysqli_query($this->conn, 
            "SELECT m.*, u.nama AS nama_operator 
             FROM monitoring m 
             INNER JOIN users u ON m.user_id = u.id 
             WHERE m.id = '$id' LIMIT 1"
        );
        return mysqli_fetch_assoc($query);
    }

    public function getByIdAndUser($id, $userId) {
        $id = (int) $id;
        $userId = (int) $userId;
        $query = mysqli_query($this->conn, 
            "SELECT * FROM monitoring 
             WHERE id = '$id' AND user_id = '$userId' LIMIT 1"
        );
        return mysqli_fetch_assoc($query);
    }

    public function countByUser($userId) {
        $userId = (int) $userId;
        $result = mysqli_fetch_assoc(
            mysqli_query($this->conn, "SELECT COUNT(*) as jml FROM monitoring WHERE user_id = '$userId'")
        );
        return (int) $result['jml'];
    }

    public function countByUserAndStatus($userId, $status) {
        $userId = (int) $userId;
        $status_esc = mysqli_real_escape_string($this->conn, $status);
        $result = mysqli_fetch_assoc(
            mysqli_query($this->conn, "SELECT COUNT(*) as jml FROM monitoring WHERE user_id = '$userId' AND status_kondisi = '$status_esc'")
        );
        return (int) $result['jml'];
    }

    public function getLatestByUser($userId, $limit = 5) {
        $userId = (int) $userId;
        $limit  = (int) $limit;
        $query = mysqli_query($this->conn, 
            "SELECT * FROM monitoring 
             WHERE user_id = '$userId' 
             ORDER BY waktu_monitoring DESC 
             LIMIT $limit"
        );
        $data = [];
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }

    public function insert($userId, $lokasi, $waktu, $volume, $status, $deskripsi, $foto) {
        $userId      = (int) $userId;
        $lokasi_esc  = mysqli_real_escape_string($this->conn, $lokasi);
        $waktu_esc   = mysqli_real_escape_string($this->conn, $waktu);
        $volume      = (int) $volume;
        $status_esc  = mysqli_real_escape_string($this->conn, $status);
        $deskripsi_esc = mysqli_real_escape_string($this->conn, $deskripsi);
        $foto_esc    = mysqli_real_escape_string($this->conn, $foto);

        return mysqli_query($this->conn, 
            "INSERT INTO monitoring (user_id, lokasi_tempat_sampah, waktu_monitoring, volume_sampah, status_kondisi, deskripsi, foto_bukti) 
             VALUES ('$userId', '$lokasi_esc', '$waktu_esc', '$volume', '$status_esc', '$deskripsi_esc', '$foto_esc')"
        );
    }

    public function updateWithFoto($id, $lokasi, $waktu, $volume, $status, $deskripsi, $foto) {
        $id          = (int) $id;
        $lokasi_esc  = mysqli_real_escape_string($this->conn, $lokasi);
        $waktu_esc   = mysqli_real_escape_string($this->conn, $waktu);
        $volume      = (int) $volume;
        $status_esc  = mysqli_real_escape_string($this->conn, $status);
        $deskripsi_esc = mysqli_real_escape_string($this->conn, $deskripsi);
        $foto_esc    = mysqli_real_escape_string($this->conn, $foto);

        return mysqli_query($this->conn, 
            "UPDATE monitoring SET 
                lokasi_tempat_sampah = '$lokasi_esc',
                waktu_monitoring = '$waktu_esc',
                volume_sampah = '$volume',
                status_kondisi = '$status_esc',
                deskripsi = '$deskripsi_esc',
                foto_bukti = '$foto_esc'
             WHERE id = '$id'"
        );
    }

    public function updateWithoutFoto($id, $lokasi, $waktu, $volume, $status, $deskripsi) {
        $id          = (int) $id;
        $lokasi_esc  = mysqli_real_escape_string($this->conn, $lokasi);
        $waktu_esc   = mysqli_real_escape_string($this->conn, $waktu);
        $volume      = (int) $volume;
        $status_esc  = mysqli_real_escape_string($this->conn, $status);
        $deskripsi_esc = mysqli_real_escape_string($this->conn, $deskripsi);

        return mysqli_query($this->conn, 
            "UPDATE monitoring SET 
                lokasi_tempat_sampah = '$lokasi_esc',
                waktu_monitoring = '$waktu_esc',
                volume_sampah = '$volume',
                status_kondisi = '$status_esc',
                deskripsi = '$deskripsi_esc'
             WHERE id = '$id'"
        );
    }

    public function delete($id) {
        $id = (int) $id;
        return mysqli_query($this->conn, "DELETE FROM monitoring WHERE id = '$id'");
    }
}
