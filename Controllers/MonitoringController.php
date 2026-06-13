<?php
require_once __DIR__ . '/../Models/MonitoringModel.php';

class MonitoringController {
    private $conn;
    private $monitoringModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->monitoringModel = new MonitoringModel($conn);
    }

    private function tentukanStatus($volume) {
        $volume = (int) $volume;
        if ($volume >= 0 && $volume <= 40) {
            return 'Kosong';
        } elseif ($volume >= 41 && $volume <= 80) {
            return 'Penuh';
        } else {
            return 'Overflow';
        }
    }

    public function dashboard() {
        $user_id = $_SESSION['user_id'];
        $nama    = $_SESSION['nama'];

        $total    = $this->monitoringModel->countByUser($user_id);
        $kosong   = $this->monitoringModel->countByUserAndStatus($user_id, 'Kosong');
        $penuh    = $this->monitoringModel->countByUserAndStatus($user_id, 'Penuh');
        $overflow = $this->monitoringModel->countByUserAndStatus($user_id, 'Overflow');

        $terbaru = $this->monitoringModel->getLatestByUser($user_id, 5);

        require __DIR__ . '/../Views/dashboard.php';
    }

    public function daftar() {
        $user_id = $_SESSION['user_id'];
        $data_monitoring = $this->monitoringModel->getAllByUser($user_id);
        require __DIR__ . '/../Views/monitoring.php';
    }

    public function tampilTambah() {
        $error   = '';
        $success = '';
        require __DIR__ . '/../Views/tambah_monitoring.php';
    }

    public function prosesTambah() {
        $user_id   = $_SESSION['user_id'];
        $lokasi    = trim($_POST['lokasi_tempat_sampah'] ?? '');
        $waktu     = trim($_POST['waktu_monitoring'] ?? '');
        $volume    = (int) ($_POST['volume_sampah'] ?? 0);
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $error     = '';
        $success   = '';

        if (empty($lokasi) || empty($waktu) || empty($deskripsi)) {
            $error = "Semua field wajib diisi dengan benar.";
        } elseif ($volume < 0 || $volume > 100) {
            $error = "Volume sampah harus antara 0 sampai 100%.";
        } elseif (empty($_FILES['foto_bukti']['name'])) {
            $error = "Foto bukti wajib diupload.";
        } else {
            $status = $this->tentukanStatus($volume);

            $foto_nama = $_FILES['foto_bukti']['name'];
            $foto_tmp  = $_FILES['foto_bukti']['tmp_name'];
            $foto_ext  = strtolower(pathinfo($foto_nama, PATHINFO_EXTENSION));
            $allowed   = ['jpg', 'jpeg', 'png'];

            if (!in_array($foto_ext, $allowed)) {
                $error = "Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.";
            } else {
                $nama_file = time() . '_' . uniqid() . '.' . $foto_ext;
                $tujuan    = __DIR__ . '/../uploads/' . $nama_file;

                if (move_uploaded_file($foto_tmp, $tujuan)) {
                    $result = $this->monitoringModel->insert(
                        $user_id, $lokasi, $waktu, $volume, $status, $deskripsi, $nama_file
                    );

                    if ($result) {
                        $success = "Data monitoring berhasil ditambahkan.";
                    } else {
                        $error = "Gagal menyimpan data ke database.";
                    }
                } else {
                    $error = "Gagal mengupload foto.";
                }
            }
        }

        require __DIR__ . '/../Views/tambah_monitoring.php';
    }

    public function tampilEdit() {
        $user_id = $_SESSION['user_id'];
        $error   = '';
        $success = '';

        if (!isset($_GET['id'])) {
            header("Location: monitoring.php");
            exit;
        }

        $id = (int) $_GET['id'];
        $data = $this->monitoringModel->getByIdAndUser($id, $user_id);

        if (!$data) {
            echo "<script>alert('Data tidak ditemukan!'); window.location='monitoring.php';</script>";
            exit;
        }

        require __DIR__ . '/../Views/edit_monitoring.php';
    }

    public function prosesEdit() {
        $user_id = $_SESSION['user_id'];
        $error   = '';
        $success = '';
        $id      = (int) ($_GET['id'] ?? 0);

        $data = $this->monitoringModel->getByIdAndUser($id, $user_id);
        if (!$data) {
            echo "<script>alert('Data tidak ditemukan!'); window.location='monitoring.php';</script>";
            exit;
        }

        $lokasi    = trim($_POST['lokasi_tempat_sampah'] ?? '');
        $waktu     = trim($_POST['waktu_monitoring'] ?? '');
        $volume    = (int) ($_POST['volume_sampah'] ?? 0);
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        if (empty($lokasi) || empty($waktu) || empty($deskripsi)) {
            $error = "Semua field wajib diisi dengan benar.";
        } elseif ($volume < 0 || $volume > 100) {
            $error = "Volume sampah harus antara 0 sampai 100%.";
        } else {
            $status = $this->tentukanStatus($volume);

            if (!empty($_FILES['foto_bukti']['name'])) {
                $foto_ext = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
                $allowed  = ['jpg', 'jpeg', 'png'];

                if (!in_array($foto_ext, $allowed)) {
                    $error = "Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.";
                } else {
                    $nama_file = time() . '_' . uniqid() . '.' . $foto_ext;
                    $tujuan    = __DIR__ . '/../uploads/' . $nama_file;

                    if (move_uploaded_file($_FILES['foto_bukti']['tmp_name'], $tujuan)) {
                        if ($data['foto_bukti'] && file_exists(__DIR__ . '/../uploads/' . $data['foto_bukti'])) {
                            unlink(__DIR__ . '/../uploads/' . $data['foto_bukti']);
                        }

                        $result = $this->monitoringModel->updateWithFoto(
                            $id, $lokasi, $waktu, $volume, $status, $deskripsi, $nama_file
                        );
                    } else {
                        $error = "Gagal mengupload foto baru.";
                    }
                }
            } else {
                $result = $this->monitoringModel->updateWithoutFoto(
                    $id, $lokasi, $waktu, $volume, $status, $deskripsi
                );
            }

            if (empty($error)) {
                if (isset($result) && $result) {
                    $success = "Data monitoring berhasil diperbarui.";
                    $data = $this->monitoringModel->getByIdAndUser($id, $user_id);
                } else if (empty($error)) {
                    $error = "Gagal memperbarui data.";
                }
            }
        }

        require __DIR__ . '/../Views/edit_monitoring.php';
    }

    public function hapus() {
        $user_id = $_SESSION['user_id'];

        if (!isset($_GET['id'])) {
            header("Location: monitoring.php");
            exit;
        }

        $id = (int) $_GET['id'];
        $data = $this->monitoringModel->getByIdAndUser($id, $user_id);

        if (!$data) {
            echo "<script>alert('Data tidak ditemukan!'); window.location='monitoring.php';</script>";
            exit;
        }

        $result = $this->monitoringModel->delete($id);

        if ($result) {
            if ($data['foto_bukti'] && file_exists(__DIR__ . '/../uploads/' . $data['foto_bukti'])) {
                unlink(__DIR__ . '/../uploads/' . $data['foto_bukti']);
            }
            echo "<script>alert('Data monitoring berhasil dihapus!'); window.location='monitoring.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data!'); window.location='monitoring.php';</script>";
        }
    }
}
