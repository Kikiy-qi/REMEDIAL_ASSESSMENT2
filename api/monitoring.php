<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uriPath = explode('/', $uri);

$id = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
} else if (!empty($uriPath[count($uriPath)-1]) && is_numeric($uriPath[count($uriPath)-1])) {
    $id = (int)$_GET['id'];
    $id = (int)$uriPath[count($uriPath)-1];
}

switch ($method) {
    case 'GET':
        if ($id) {
            getMonitoringById($conn, $id);
        } else {
            getAllMonitoring($conn);
        }
        break;
        
    case 'POST':
        createMonitoring($conn);
        break;
        
    case 'PUT':
    case 'PATCH':
        if ($id) {
            updateMonitoring($conn, $id);
        } else {
            sendResponse(400, "Error", "ID monitoring tidak disertakan");
        }
        break;
        
    case 'DELETE':
        if ($id) {
            deleteMonitoring($conn, $id);
        } else {
            sendResponse(400, "Error", "ID monitoring tidak disertakan");
        }
        break;
        
    default:
        sendResponse(405, "Error", "Method Not Allowed");
        break;
}

function sendResponse($statusCode, $status, $message, $data = null) {
    http_response_code($statusCode);
    $response = array(
        "status" => $status,
        "message" => $message
    );
    if ($data !== null) {
        $response["data"] = $data;
    }
    echo json_encode($response);
    exit;
}

function tentukanStatus($volume) {
    if ($volume >= 0 && $volume <= 40) return 'Kosong';
    if ($volume >= 41 && $volume <= 80) return 'Penuh';
    return 'Overflow';
}

function getAllMonitoring($conn) {
    $query = "SELECT m.*, u.nama as nama_operator FROM monitoring m LEFT JOIN users u ON m.user_id = u.id ORDER BY m.waktu_monitoring DESC";
    $result = mysqli_query($conn, $query);
    
    $data = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    sendResponse(200, "Success", "Berhasil mengambil data monitoring", $data);
}

function getMonitoringById($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $query = "SELECT m.*, u.nama as nama_operator FROM monitoring m LEFT JOIN users u ON m.user_id = u.id WHERE m.id = '$id' LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        sendResponse(200, "Success", "Berhasil mengambil detail monitoring", $data);
    } else {
        sendResponse(404, "Error", "Data monitoring tidak ditemukan");
    }
}

function createMonitoring($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $user_id = isset($_POST['user_id']) ? $_POST['user_id'] : ($data['user_id'] ?? 1);
    $lokasi = isset($_POST['lokasi_tempat_sampah']) ? $_POST['lokasi_tempat_sampah'] : ($data['lokasi_tempat_sampah'] ?? '');
    $volume = isset($_POST['volume_sampah']) ? (int)$_POST['volume_sampah'] : (int)($data['volume_sampah'] ?? -1);
    $deskripsi = isset($_POST['deskripsi']) ? $_POST['deskripsi'] : ($data['deskripsi'] ?? '');
    $waktu = isset($_POST['waktu_monitoring']) ? $_POST['waktu_monitoring'] : ($data['waktu_monitoring'] ?? date('Y-m-d H:i:s'));
    
    if (empty($lokasi) || $volume < 0 || $volume > 100 || empty($deskripsi)) {
        sendResponse(400, "Error", "Data tidak lengkap. Lokasi, volume_sampah (0-100), dan deskripsi wajib diisi.");
    }
    
    $status = tentukanStatus($volume);
    
    $foto_bukti = null;
    if (isset($_FILES['foto_bukti']['name']) && !empty($_FILES['foto_bukti']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png'])) {
            $foto_bukti = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['foto_bukti']['tmp_name'], '../uploads/' . $foto_bukti);
        }
    }
    
    $user_id_esc = mysqli_real_escape_string($conn, $user_id);
    $lokasi_esc = mysqli_real_escape_string($conn, $lokasi);
    $volume_esc = mysqli_real_escape_string($conn, $volume);
    $status_esc = mysqli_real_escape_string($conn, $status);
    $desk_esc = mysqli_real_escape_string($conn, $deskripsi);
    $waktu_esc = mysqli_real_escape_string($conn, $waktu);
    $foto_esc = $foto_bukti ? "'".mysqli_real_escape_string($conn, $foto_bukti)."'" : "NULL";
    
    $query = "INSERT INTO monitoring (user_id, lokasi_tempat_sampah, waktu_monitoring, volume_sampah, status_kondisi, deskripsi, foto_bukti) 
              VALUES ('$user_id_esc', '$lokasi_esc', '$waktu_esc', '$volume_esc', '$status_esc', '$desk_esc', $foto_esc)";
              
    if (mysqli_query($conn, $query)) {
        $insert_id = mysqli_insert_id($conn);
        sendResponse(201, "Success", "Data monitoring berhasil ditambahkan", ["id" => $insert_id]);
    } else {
        sendResponse(500, "Error", "Gagal menyimpan data: " . mysqli_error($conn));
    }
}

function updateMonitoring($conn, $id) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!$data) {
        parse_str(file_get_contents("php://input"), $data);
    }
    
    if (empty($data)) {
        sendResponse(400, "Error", "Body payload kosong atau tidak valid");
    }
    
    $id_esc = mysqli_real_escape_string($conn, $id);
    $cek = mysqli_query($conn, "SELECT * FROM monitoring WHERE id = '$id_esc'");
    if (mysqli_num_rows($cek) == 0) {
        sendResponse(404, "Error", "Data tidak ditemukan");
    }
    
    $update_fields = [];
    
    if (isset($data['lokasi_tempat_sampah'])) {
        $update_fields[] = "lokasi_tempat_sampah = '" . mysqli_real_escape_string($conn, $data['lokasi_tempat_sampah']) . "'";
    }
    
    if (isset($data['volume_sampah'])) {
        $vol = (int)$data['volume_sampah'];
        if ($vol >= 0 && $vol <= 100) {
            $update_fields[] = "volume_sampah = '" . $vol . "'";
            $update_fields[] = "status_kondisi = '" . tentukanStatus($vol) . "'";
        }
    }
    
    if (isset($data['deskripsi'])) {
        $update_fields[] = "deskripsi = '" . mysqli_real_escape_string($conn, $data['deskripsi']) . "'";
    }
    
    if (isset($data['waktu_monitoring'])) {
        $update_fields[] = "waktu_monitoring = '" . mysqli_real_escape_string($conn, $data['waktu_monitoring']) . "'";
    }
    
    if (count($update_fields) > 0) {
        $query = "UPDATE monitoring SET " . implode(", ", $update_fields) . " WHERE id = '$id_esc'";
        if (mysqli_query($conn, $query)) {
            sendResponse(200, "Success", "Data berhasil diubah");
        } else {
            sendResponse(500, "Error", "Gagal mengubah data");
        }
    } else {
        sendResponse(400, "Error", "Tidak ada field yang valid untuk diupdate");
    }
}

function deleteMonitoring($conn, $id) {
    $id_esc = mysqli_real_escape_string($conn, $id);
    
    $query_cek = "SELECT foto_bukti FROM monitoring WHERE id = '$id_esc'";
    $result_cek = mysqli_query($conn, $query_cek);
    
    if (mysqli_num_rows($result_cek) > 0) {
        $row = mysqli_fetch_assoc($result_cek);
        $foto = $row['foto_bukti'];
        
        $query_del = "DELETE FROM monitoring WHERE id = '$id_esc'";
        if (mysqli_query($conn, $query_del)) {
            if ($foto && file_exists('../uploads/' . $foto)) {
                unlink('../uploads/' . $foto);
            }
            sendResponse(200, "Success", "Data monitoring berhasil dihapus");
        } else {
            sendResponse(500, "Error", "Gagal menghapus data");
        }
    } else {
        sendResponse(404, "Error", "Data tidak ditemukan");
    }
}
?>
