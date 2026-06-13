<?php
class UserModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function findByEmail($email) {
        $email_esc = mysqli_real_escape_string($this->conn, $email);
        $query = mysqli_query($this->conn, "SELECT * FROM users WHERE email = '$email_esc' LIMIT 1");
        return mysqli_fetch_assoc($query);
    }

    public function emailExists($email) {
        $email_esc = mysqli_real_escape_string($this->conn, $email);
        $query = mysqli_query($this->conn, "SELECT id FROM users WHERE email = '$email_esc'");
        return mysqli_num_rows($query) > 0;
    }

    public function register($nama, $email, $password) {
        $nama_esc  = mysqli_real_escape_string($this->conn, $nama);
        $email_esc = mysqli_real_escape_string($this->conn, $email);
        $hash      = password_hash($password, PASSWORD_DEFAULT);

        $query = mysqli_query($this->conn, "INSERT INTO users (nama, email, password) VALUES ('$nama_esc', '$email_esc', '$hash')");
        return $query;
    }

    public function getById($id) {
        $id = (int) $id;
        $query = mysqli_query($this->conn, "SELECT id, nama, email FROM users WHERE id = '$id' LIMIT 1");
        return mysqli_fetch_assoc($query);
    }
}
