<?php
include 'config.php'; // koneksi ke database

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Ambil data file berdasarkan ID
    $query = $conn->prepare("SELECT new_name FROM files WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    $data = $result->fetch_assoc();

    if ($data) {
        $filePath = 'uploads/' . $data['new_name'];

        // Hapus file dari folder jika ada
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Hapus data dari database
        $delete = $conn->prepare("DELETE FROM files WHERE id = ?");
        $delete->bind_param("i", $id);
        $delete->execute();

        // Redirect dengan parameter untuk notifikasi
        header("Location: index.php?deleted=1");
        exit();
    } else {
        // Jika ID tidak ditemukan
        header("Location: index.php?deleted=0");
        exit();
    }
} else {
    // Jika tidak ada ID dikirim
    header("Location: index.php");
    exit();
}
?>
