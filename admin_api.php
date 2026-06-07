<?php
error_reporting(0);
header("Content-Type: application/json; charset=UTF-8");
$conn = new mysqli("localhost", "root", "", "db_presensi");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Gagal koneksi database"]));
}

$action = $_GET['action'] ?? '';
$data = json_decode(file_get_contents("php://input"), true);

// --- MANAJEMEN PPNPN ---
if ($action == 'get_users') {
    $sql = "SELECT nip, nama, password, IF(foto_descriptor IS NULL OR foto_descriptor='', 'Belum', 'Sudah') as status_wajah FROM tb_satpam";
    $result = $conn->query($sql);
    $users = [];
    while($row = $result->fetch_assoc()) { $users[] = $row; }
    echo json_encode($users);
} 
elseif ($action == 'add_user') {
    $nip = $data['nip']; $nama = $data['nama']; $pass = $data['password'];
    $sql = "INSERT INTO tb_satpam (nip, nama, password) VALUES ('$nip', '$nama', '$pass')";
    if($conn->query($sql)) echo json_encode(["status" => "success"]);
    else echo json_encode(["status" => "error", "message" => $conn->error]);
}
elseif ($action == 'delete_user') {
    $nip = $data['nip'];
    if($conn->query("DELETE FROM tb_satpam WHERE nip='$nip'")) echo json_encode(["status" => "success"]);
}

// --- MANAJEMEN LOKASI ---
elseif ($action == 'get_locations') {
    $result = $conn->query("SELECT * FROM tb_lokasi");
    $locs = [];
    while($row = $result->fetch_assoc()) { $locs[] = $row; }
    echo json_encode($locs);
}
elseif ($action == 'add_location') {
    $nama = $data['nama_lokasi']; $lat = $data['latitude']; $lng = $data['longitude']; $rad = $data['radius'];
    $sql = "INSERT INTO tb_lokasi (nama_lokasi, latitude, longitude, radius) VALUES ('$nama', '$lat', '$lng', '$rad')";
    if($conn->query($sql)) echo json_encode(["status" => "success"]);
    else echo json_encode(["status" => "error", "message" => $conn->error]);
}
elseif ($action == 'delete_location') {
    $id = $data['id'];
    if($conn->query("DELETE FROM tb_lokasi WHERE id='$id'")) echo json_encode(["status" => "success"]);
}

$conn->close();
?>