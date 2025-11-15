<?php
class Alternatif
{
    private $conn;
    private $table_name = "alternatif";

    public $id_alternatif;
    public $kode_alternatif;
    public $nama_alternatif;
    public $keterangan; // Saya tambahkan ini agar sesuai dengan form Anda

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function read()
    {
        // Mengurutkan berdasarkan id_alternatif untuk "natural sort"
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_alternatif ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        // === PERBAIKAN DI SINI ===
        // Kembalikan objek $stmt agar bisa di-fetch di 'pages/alternatif.php'
        return $stmt; 
    }

    public function create($kode, $nama, $keterangan)
    {
        $query = "INSERT INTO " . $this->table_name . " (kode_alternatif, nama_alternatif, keterangan) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$kode, $nama, $keterangan]);
    }

    public function readOne($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_alternatif = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $kode, $nama, $keterangan)
    {
        $query = "UPDATE " . $this->table_name . " SET kode_alternatif = ?, nama_alternatif = ?, keterangan = ? WHERE id_alternatif = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$kode, $nama, $keterangan, $id]);
    }

    public function delete($id)
    {
        // Pastikan juga menghapus data penilaian terkait
        $query_penilaian = "DELETE FROM penilaian WHERE id_alternatif = ?";
        $stmt_penilaian = $this->conn->prepare($query_penilaian);
        $stmt_penilaian->execute([$id]);

        // Baru hapus alternatifnya
        $query = "DELETE FROM " . $this->table_name . " WHERE id_alternatif = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>