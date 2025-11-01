<?php
header('Content-Type: application/json');
include 'config/database.php';
include 'classes/mahasiswa.php';

$db = new Database();
$conn = $db->getConnection();
$mahasiswa = new Mahasiswa($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $nim = $_POST['nim'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';

    if ($mahasiswa->create($nama, $nim, $jurusan)) {
        echo json_encode([
            "status" => "success",
            "message" => "Data berhasil ditambahkan"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menambahkan data"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Metode request tidak valid"
    ]);
}
