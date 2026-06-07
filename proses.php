<?php
error_reporting(0);
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "db_presensi");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Gagal koneksi database"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $nip = isset($data['nip']) ? $data['nip'] : '';
    $nama = isset($data['nama']) ? $data['nama'] : '';
    $foto_base64 = $data['foto'];
    
    // TANGKAP JENIS ABSEN (Jika kosong, anggap 'masuk')
    $jenis = isset($data['jenis']) ? $data['jenis'] : 'masuk';

    $foto_parts = explode(";base64,", $foto_base64);
    $foto_base64_decode = base64_decode($foto_parts[1]);
    
    // NAMA FILE JUGA DIBEDAKAN AGAR RAPI
    $nama_file = "absen_" . $jenis . "_" . time() . ".jpg";
    $path_simpan = "foto/" . $nama_file;
    
    file_put_contents($path_simpan, $foto_base64_decode);

    // MASUKKAN JENIS KE DALAM DATABASE
    $sql = "INSERT INTO log_absen (nip, nama, foto, jenis) VALUES ('$nip', '$nama', '$nama_file', '$jenis')";

    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Presensi Berhasil!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal simpan: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Tidak ada data"]);
}
?>