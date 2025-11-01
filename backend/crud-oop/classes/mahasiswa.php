<?php
class Mahasiswa {
    private $conn;
    private $table = "mahasiswa";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nama, $nim, $jurusan) {
        $stmt = $this->conn->prepare("INSERT INTO $this->table (nama, nim, jurusan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $nim, $jurusan);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function update($id, $nama, $nim, $jurusan) {
    $stmt = $this->conn->prepare("UPDATE $this->table SET nama = ?, nim = ?, jurusan = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nama, $nim, $jurusan, $id);
    return $stmt->execute();
}

    public function getData($start, $length, $search, $orderColumn, $orderDir) {
        $columns = ["id", "nama", "nim", "jurusan"];
        $orderColumn = $columns[$orderColumn];

        $query = "SELECT * FROM $this->table WHERE nama LIKE ? OR nim LIKE ? OR jurusan LIKE ? 
                  ORDER BY $orderColumn $orderDir LIMIT ?, ?";
        $stmt = $this->conn->prepare($query);
        $like = "%$search%";
        $stmt->bind_param("sssii", $like, $like, $like, $start, $length);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function countAll() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM $this->table");
        return $result->fetch_assoc()['total'];
    }

    public function countFiltered($search) {
        $like = "%$search%";
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM $this->table WHERE nama LIKE ? OR nim LIKE ? OR jurusan LIKE ?");
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['total'];
    }
}
