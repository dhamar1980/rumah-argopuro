<?php
class Database {
    private $host = "localhost";
    private $db_name = "lamanlogin";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
            if ($this->conn->connect_error) {
                die("Koneksi Gagal " . $this->conn->connect_error);
            }
        } catch (Exception $e) {
            echo "Database tidak bisa terhubung: " . $e->getMessage();
        }
        return $this->conn;
    }
}