<?php
header("Content-Type: application/json; charset=UTF-8");
date_default_timezone_set("Asia/Jakarta"); // Pastikan zona waktu sesuai WIB (Pontianak)

$conn = new mysqli("localhost", "root", "", "db_presensi");
if ($conn->connect_error) { die(json_encode(["status" => "error"])); }

$nip = $_GET['nip'];

// LOGIKA 1: Cari absen MASUK paling terakhir dalam rentang 18 jam ke belakang
$sql_masuk = "SELECT waktu FROM log_absen 
              WHERE nip = '$nip' AND jenis = 'masuk' 
              AND waktu >= DATE_SUB(NOW(), INTERVAL 18 HOUR)
              ORDER BY waktu DESC LIMIT 1";

$result_masuk = $conn->query($sql_masuk);

$data_absen = [
    "masuk" => "--:-- WIB", 
    "keluar" => "--:-- WIB", 
    "kode_status" => 0 // 0: Belum Masuk, 1: Sedang Tugas, 2: Sudah Keluar
];

if ($result_masuk->num_rows > 0) {
    // Jika ketemu absen masuknya
    $row_masuk = $result_masuk->fetch_assoc();
    $waktu_masuk = $row_masuk['waktu'];
    
    $data_absen['masuk'] = date('H:i', strtotime($waktu_masuk)) . " WIB";
    $data_absen['kode_status'] = 1; 

    // LOGIKA 2: Cari absen KELUAR terakhir yang waktunya SETELAH jam masuk tadi
    $sql_keluar = "SELECT waktu FROM log_absen 
                   WHERE nip = '$nip' AND jenis = 'keluar' 
                   AND waktu > '$waktu_masuk'
                   ORDER BY waktu DESC LIMIT 1";
                   
    $result_keluar = $conn->query($sql_keluar);

    if ($result_keluar->num_rows > 0) {
        // Jika sudah absen keluar
        $row_keluar = $result_keluar->fetch_assoc();
        $data_absen['keluar'] = date('H:i', strtotime($row_keluar['waktu'])) . " WIB";
        $data_absen['kode_status'] = 2; 
    }
}

echo json_encode($data_absen);
$conn->close();
?>