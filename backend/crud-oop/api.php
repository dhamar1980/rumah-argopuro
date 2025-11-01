<?php
header('Content-Type: application/json');
include 'config/database.php';
include 'classes/mahasiswa.php';

$db = new Database();
$conn = $db->getConnection();
$mahasiswa = new Mahasiswa($conn);

$draw = intval($_GET['draw'] ?? 0);
$start = intval($_GET['start'] ?? 0);
$length = intval($_GET['length'] ?? 10);
$search = $_GET['search']['value'] ?? '';
$orderColumnIndex = intval($_GET['order'][0]['column'] ?? 0);
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';


$result = $mahasiswa->getData($start, $length, $search, $orderColumnIndex, $orderDir);

$data = []; 
while ($row = $result->fetch_assoc()) {
    $data[] = [
        $row['id'],
        htmlspecialchars($row['nama']),
        htmlspecialchars($row['nim']),
        htmlspecialchars($row['jurusan']),
        '
        <a href="#"
           class="btn btn-sm btn-warning edit-btn"
           data-id="'.$row['id'].'"
           data-nama="'.htmlspecialchars($row['nama']).'"
           data-nim="'.htmlspecialchars($row['nim']).'"
           data-jurusan="'.htmlspecialchars($row['jurusan']).'">
           <i class="bi bi-pencil-square"></i>
        </a>
        <a href="#"
           class="btn btn-sm btn-danger delete-btn"
           data-id="'.$row['id'].'">
           <i class="bi bi-trash"></i>
        </a>'
    ];
}

$output = [
    "draw" => $draw,
    "recordsTotal" => $mahasiswa->countAll(),
    "recordsFiltered" => $mahasiswa->countFiltered($search),
    "data" => $data
];

echo json_encode($output);
