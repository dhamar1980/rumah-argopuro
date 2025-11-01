<?php
require 'config.php';

$uploadDir = __DIR__ . '/uploads/';
$maxSize = 5 * 1024 * 1024; // 5 MB
$allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];
$allowedMime = [
    'image/jpeg',
    'image/png',
    'application/pdf',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!isset($_FILES['file'])) {
    header('Location: index.php?error=nofile');
    exit;
}

$file = $_FILES['file'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    header('Location: index.php?error=uploadfail');
    exit;
}

if ($file['size'] > $maxSize) {
    header('Location: index.php?error=toolarge');
    exit;
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowedExt)) {
    header('Location: index.php?error=ext');
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
if (!in_array($mime, $allowedMime)) {
    header('Location: index.php?error=mime');
    exit;
}

$newName = uniqid('file_', true) . '.' . $ext;
$destination = $uploadDir . $newName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    header('Location: index.php?error=movefail');
    exit;
}

chmod($destination, 0644);

$stmt = $conn->prepare("INSERT INTO files (original_name, new_name, mime_type, size) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $file['name'], $newName, $mime, $file['size']);
$stmt->execute();
$stmt->close();

header('Location: index.php?uploaded=1');
exit;