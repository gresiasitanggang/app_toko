<?php
class Barang {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT * FROM barang ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM barang WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($nama, $harga, $stok) {
        $sql = "INSERT INTO barang (nama, harga, stok) VALUES (:nama, :harga, :stok)";
        $stmt = $this->pdo->prepare($sql);

        try {
            return $stmt->execute([
                ':nama' => $nama,
                ':harga' => $harga,
                ':stok'  => $stok
            ]);
        } catch (PDOException $e) {

            return false;
        }
    }

    public function edit($id, $nama, $harga) {
        $sql = "UPDATE barang
                SET nama = :nama, harga = :harga
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        try {
            return $stmt->execute([
                ':id'    => $id,
                ':nama'  => $nama,
                ':harga' => $harga,

            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function hapus($id) {
        $sql = "DELETE FROM barang WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);

        try {
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function collectBarangList() {
        $query = $this->pdo->prepare("SELECT id, nama FROM barang ORDER BY nama ASC");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllForExport() {
        $sql = "SELECT id, nama, harga, stok FROM barang ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
