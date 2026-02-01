<?php


class Transaksi {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT id_transaksi, total_harga, total_barang, daftar_barang, tgl
                FROM transaksi
                ORDER BY id_transaksi DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT id_transaksi, total_harga, total_barang, daftar_barang, tgl
                FROM transaksi
                WHERE id_transaksi = :id
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDetails($id_transaksi) {
        $sql = "SELECT td.id, td.id_transaksi, td.id_barang, td.jlh, td.harga_satuan, td.sub_total, b.nama
                FROM transaksi_detail td
                LEFT JOIN barang b ON b.id = td.id_barang
                WHERE td.id_transaksi = :id_trans
                ORDER BY td.id ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_trans' => $id_transaksi]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function collectBarangList() {
        $sql = "SELECT id, nama, harga, stok FROM barang ORDER BY nama ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function checkStock($id_barang, $need) {
        $sql = "SELECT stok FROM barang WHERE id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id_barang]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$r) return false;
        return ((int)$r['stok'] >= (int)$need);
    }

    public function createTransaction(array $items) {
        if (empty($items)) return false;

        $totalHarga = 0;
        $totalBarang = 0;
        $daftarNama = [];

        foreach ($items as $it) {
            $idb = (int)($it['id_barang'] ?? 0);
            $jlh = (int)($it['jlh'] ?? 0);
            $harga = (float)($it['harga_satuan'] ?? 0.0);
            if ($idb <= 0 || $jlh <= 0) return false;

            $sql = "SELECT stok, nama FROM barang WHERE id = :id LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $idb]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) return false;
            if ((int)$row['stok'] < $jlh) {

                return ['error' => 'stok', 'id_barang' => $idb, 'nama' => $row['nama'], 'stok' => (int)$row['stok']];
            }

            $subtotal = $harga * $jlh;
            $totalHarga += $subtotal;
            $totalBarang += $jlh;
            $daftarNama[] = $row['nama'];
        }

        try {
            $this->pdo->beginTransaction();

            $insT = $this->pdo->prepare("INSERT INTO transaksi (total_harga, total_barang, daftar_barang, tgl) VALUES (:total_harga, :total_barang, :daftar_barang, NOW())");
            $ok = $insT->execute([
                ':total_harga' => $totalHarga,
                ':total_barang' => $totalBarang,
                ':daftar_barang' => implode(', ', $daftarNama)
            ]);
            if (!$ok) {
                $this->pdo->rollBack();
                return false;
            }

            $id_trans = (int)$this->pdo->lastInsertId();
            
            $insD = $this->pdo->prepare("INSERT INTO transaksi_detail (id_transaksi, id_barang, jlh, harga_satuan, sub_total) VALUES (:id_transaksi, :id_barang, :jlh, :harga_satuan, :sub_total)");
            $updStok = $this->pdo->prepare("UPDATE barang SET stok = GREATEST(stok - :qty, 0) WHERE id = :id");

            foreach ($items as $it) {
                $idb = (int)$it['id_barang'];
                $jlh = (int)$it['jlh'];
                $harga = (float)$it['harga_satuan'];
                $sub = $harga * $jlh;

                $okd = $insD->execute([
                    ':id_transaksi' => $id_trans,
                    ':id_barang' => $idb,
                    ':jlh' => $jlh,
                    ':harga_satuan' => $harga,
                    ':sub_total' => $sub
                ]);
                if (!$okd) {
                    $this->pdo->rollBack();
                    return false;
                }

                $oks = $updStok->execute([':qty' => $jlh, ':id' => $idb]);
                if (!$oks) {
                    $this->pdo->rollBack();
                    return false;
                }
            }

            $this->pdo->commit();
            return $id_trans;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return false;
        }
    }

    public function updateTransaction($id_trans, array $items) {
        if (empty($id_trans) || empty($items)) return false;
        try {
            $this->pdo->beginTransaction();
            $stmtOld = $this->pdo->prepare("SELECT id_barang, jlh FROM transaksi_detail WHERE id_transaksi = :id");
            $stmtOld->execute([':id' => $id_trans]);
            $olds = $stmtOld->fetchAll(PDO::FETCH_ASSOC);
            $updRestore = $this->pdo->prepare("UPDATE barang SET stok = stok + :qty WHERE id = :id");
            foreach ($olds as $o) {
                $updRestore->execute([':qty' => (int)$o['jlh'], ':id' => (int)$o['id_barang']]);
            }
            $del = $this->pdo->prepare("DELETE FROM transaksi_detail WHERE id_transaksi = :id");
            $del->execute([':id' => $id_trans]);
                foreach ($items as $it) {
                $idb = (int)$it['id_barang'];
                $jlh = (int)$it['jlh'];
                if ($idb <= 0 || $jlh <= 0) {
                    $this->pdo->rollBack();
                    return false;
                }
                $stmt = $this->pdo->prepare("SELECT stok, nama FROM barang WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => $idb]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$row) {
                    $this->pdo->rollBack();
                    return false;
                }
                if ((int)$row['stok'] < $jlh) {
                    $this->pdo->rollBack();
                    return ['error' => 'stok', 'id_barang' => $idb, 'nama' => $row['nama'], 'stok' => (int)$row['stok']];
                }
            }
            $insD = $this->pdo->prepare("INSERT INTO transaksi_detail (id_transaksi, id_barang, jlh, harga_satuan, sub_total) VALUES (:id_transaksi, :id_barang, :jlh, :harga_satuan, :sub_total)");
            $updStok = $this->pdo->prepare("UPDATE barang SET stok = GREATEST(stok - :qty, 0) WHERE id = :id");
            $totalHarga = 0;
            $totalBarang = 0;
            $daftarNama = [];
            foreach ($items as $it) {
                $idb = (int)$it['id_barang'];
                $jlh = (int)$it['jlh'];
                $harga = (float)$it['harga_satuan'];
                $sub = $harga * $jlh;
                $okd = $insD->execute([
                    ':id_transaksi' => $id_trans,
                    ':id_barang' => $idb,
                    ':jlh' => $jlh,
                    ':harga_satuan' => $harga,
                    ':sub_total' => $sub
                ]);
                if (!$okd) {
                    $this->pdo->rollBack();
                    return false;
                }
                $oks = $updStok->execute([':qty' => $jlh, ':id' => $idb]);
                if (!$oks) {
                    $this->pdo->rollBack();
                    return false;
                }
                $totalHarga += $sub;
                $totalBarang += $jlh;
                $stmtN = $this->pdo->prepare("SELECT nama FROM barang WHERE id = :id LIMIT 1");
                $stmtN->execute([':id' => $idb]);
                $rn = $stmtN->fetch(PDO::FETCH_ASSOC);
                $daftarNama[] = $rn ? $rn['nama'] : ("ID:{$idb}");
            }
            $updHeader = $this->pdo->prepare("UPDATE transaksi SET total_harga = :th, total_barang = :tb, daftar_barang = :db WHERE id_transaksi = :id");
            $okh = $updHeader->execute([
                ':th' => $totalHarga,
                ':tb' => $totalBarang,
                ':db' => implode(', ', $daftarNama),
                ':id' => $id_trans
            ]);
            if (!$okh) {
                $this->pdo->rollBack();
                return false;
            }
            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return false;
        }
    }

    public function deleteTransaction($id){
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare("SELECT id_barang, jlh FROM transaksi_detail WHERE id_transaksi = ?");
            $stmt->execute([$id]);
            $details = $stmt->fetchAll();
            foreach ($details as $d) {
                $up = $this->pdo->prepare("UPDATE barang SET stok = stok + ? WHERE id = ?");
                $up->execute([$d['jlh'], $d['id_barang']]);
            }
            $this->pdo->prepare("DELETE FROM transaksi_detail WHERE id_transaksi = ?")->execute([$id]);
            $this->pdo->prepare("DELETE FROM transaksi WHERE id_transaksi = ?")->execute([$id]);
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function getAllForExport() {
        $sql = "SELECT id_transaksi, tgl, total_harga, total_barang, daftar_barang FROM transaksi ORDER BY id_transaksi DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

