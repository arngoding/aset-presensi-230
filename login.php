<?php
error_reporting(0);
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "db_presensi");

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $nip = $data['nip'];
    $password = $data['password'];

    $sql = "SELECT nip, nama FROM tb_satpam WHERE nip='$nip' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo json_encode(["status" => "success", "data" => $user]);
    } else {
        echo json_encode(["status" => "error", "message" => "NIP atau Password salah!"]);
    }
}
?>