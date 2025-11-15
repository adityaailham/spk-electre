<?php
class Penilaian {
    private $conn;
    private $table_name = "penilaian";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT p.id_penilaian, a.nama_alternatif, k.nama_kriteria, p.nilai 
                  FROM " . $this->table_name . " p 
                  JOIN alternatif a ON p.id_alternatif = a.id_alternatif
                  JOIN kriteria k ON p.id_kriteria = k.id_kriteria";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getMatrix() {
        $query = "SELECT id_alternatif, id_kriteria, nilai FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $matrix = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $matrix[$row['id_alternatif']][$row['id_kriteria']] = $row['nilai'];
        }
        return $matrix;
    }

    public function update($id_alternatif, $id_kriteria, $nilai) {
        $query_check = "SELECT id_penilaian FROM " . $this->table_name . " WHERE id_alternatif = ? AND id_kriteria = ?";
        $stmt_check = $this->conn->prepare($query_check);
        $stmt_check->execute([$id_alternatif, $id_kriteria]);

        if ($stmt_check->rowCount() > 0) {
            // Update
            $query = "UPDATE " . $this->table_name . " SET nilai = ? WHERE id_alternatif = ? AND id_kriteria = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$nilai, $id_alternatif, $id_kriteria]);
        } else {
            // Insert
            $query = "INSERT INTO " . $this->table_name . " (id_alternatif, id_kriteria, nilai) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$id_alternatif, $id_kriteria, $nilai]);
        }
    }
}
?>