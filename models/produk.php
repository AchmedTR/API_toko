<?php
class Produk
{
    private $conn;
    private $table_name = "produk";
    public $kode_barang;
    public $nama_barang;
    public $harga;
    public $stok;
    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY kode_barang ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (kode_barang, nama_barang, harga, stok) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([$this->kode_barang, $this->nama_barang, $this->harga, $this->stok])) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET nama_barang = ?, harga = ?, stok = ? WHERE kode_barang = ?";
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([$this->nama_barang, $this->harga, $this->stok, $this->kode_barang])) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE kode_barang = ?";
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([$this->kode_barang])) {
            return true;
        }
        return false;
    }
}
?>