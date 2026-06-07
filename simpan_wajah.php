<?php
error_reporting(0);
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "db_presensi");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Gagal koneksi database"]));
}

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $nip = $data['nip'];
    // Descriptor ini adalah deretan 128 angka hasil konversi wajah dari AI
    $descriptor = $data['descriptor']; 

    $sql = "UPDATE tb_satpam SET foto_descriptor = '$descriptor' WHERE nip = '$nip'";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Wajah berhasil didaftarkan!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal simpan: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Tidak ada data"]);
}
$conn->close();
?>