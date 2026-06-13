<?php
require_once __DIR__ . '/../Models/UserModel.php';

class AuthController {
    private $conn;
    private $userModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->userModel = new UserModel($conn);
    }

    public function tampilLogin() {
        $error = '';
        $email = '';
        require __DIR__ . '/../Views/login.php';
    }

    public function prosesLogin() {
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $error    = '';

        if (empty($email) || empty($password)) {
            $error = "Email dan password wajib diisi.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid.";
        } else {
            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['email']   = $user['email'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Email atau password salah.";
            }
        }

        require __DIR__ . '/../Views/login.php';
    }

    public function tampilRegister() {
        $error   = '';
        $success = '';
        $nama    = '';
        $email   = '';
        require __DIR__ . '/../Views/register.php';
    }

    public function prosesRegister() {
        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $konfirm  = trim($_POST['konfirmasi'] ?? '');
        $error    = '';
        $success  = '';

        if (empty($nama) || empty($email) || empty($password) || empty($konfirm)) {
            $error = "Semua field wajib diisi.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid.";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter.";
        } elseif ($password !== $konfirm) {
            $error = "Konfirmasi password tidak sesuai.";
        } else {
            if ($this->userModel->emailExists($email)) {
                $error = "Email sudah terdaftar, gunakan email lain.";
            } else {
                $result = $this->userModel->register($nama, $email, $password);
                if ($result) {
                    $success = "Akun berhasil dibuat! Silakan <a href='login.php'>login</a>.";
                    $nama  = '';
                    $email = '';
                } else {
                    $error = "Terjadi kesalahan, coba lagi.";
                }
            }
        }

        require __DIR__ . '/../Views/register.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    }

    public function cekLogin() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }
}
