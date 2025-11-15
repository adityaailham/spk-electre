<?php
class Kriteria {
    private $conn;
    private $table_name = "kriteria";

    public function __construct($db) {
        $this->conn = $db;
    }

    private function isDuplicate($kode, $nama, $id = null) {
        $query = "SELECT id_kriteria FROM " . $this->table_name . " WHERE (kode_kriteria = ? OR nama_kriteria = ?)";
        if ($id) {
            $query .= " AND id_kriteria != ?";
        }
        $stmt = $this->conn->prepare($query);
        if ($id) {
            $stmt->execute([$kode, $nama, $id]);
        } else {
            $stmt->execute([$kode, $nama]);
        }
        return $stmt->rowCount() > 0;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY kode_kriteria ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create($kode, $nama, $bobot, $tipe) {
        if ($this->isDuplicate($kode, $nama)) {
            return false;
        }
        $query = "INSERT INTO " . $this->table_name . " (kode_kriteria, nama_kriteria, bobot, tipe) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$kode, $nama, $bobot, $tipe]);
    }
    
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_kriteria = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $kode, $nama, $bobot, $tipe) {
        if ($this->isDuplicate($kode, $nama, $id)) {
            return false;
        }
        $query = "UPDATE " . $this->table_name . " SET kode_kriteria = ?, nama_kriteria = ?, bobot = ?, tipe = ? WHERE id_kriteria = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$kode, $nama, $bobot, $tipe, $id]);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_kriteria = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>