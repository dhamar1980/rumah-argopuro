<?php
header('Content-Type: application/json');
include 'config/database.php';
include 'classes/mahasiswa.php';

$db = new Database();
$conn = $db->getConnection();
$mahasiswa = new Mahasiswa($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if ($mahasiswa->delete($id)) {
        echo json_encode([
            "status" => "success",
            "message" => "Data berhasil dihapus"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghapus data"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Metode request tidak valid"
    ]);
}
