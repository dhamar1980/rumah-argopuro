<?php
header('Content-Type: application/json');
include 'config/database.php';
include 'classes/mahasiswa.php';

$db = new Database();
$conn = $db->getConnection();
$mahasiswa = new Mahasiswa($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $nim = $_POST['nim'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';

    if ($mahasiswa->update($id, $nama, $nim, $jurusan)) {
        echo json_encode([
            "status" => "success",
            "message" => "Data berhasil diperbarui"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal memperbarui data"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Metode request tidak valid"
    ]);
}
