<?php

class BarangMasuk {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllWithBarang() {
        $sql = "SELECT bm.id, bm.id_barang, bm.jlh, bm.tgl, bm.supplier, b.nama
                FROM barang_masuk bm
                LEFT JOIN barang b ON b.id = bm.id_barang
                ORDER BY bm.id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT bm.id, bm.id_barang, bm.jlh, bm.tgl, bm.supplier, b.nama
                FROM barang_masuk bm
                LEFT JOIN barang b ON b.id = bm.id_barang
                WHERE bm.id = :id
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($id_barang, $jlh, $tgl, $supplier) {
        try {
            $this->pdo->beginTransaction();

            $ins = $this->pdo->prepare(
                "INSERT INTO barang_masuk (id_barang, jlh, tgl, supplier)
                 VALUES (:id_barang, :jlh, :tgl, :supplier)"
            );
            $ok1 = $ins->execute([
                ':id_barang' => $id_barang,
                ':jlh'       => $jlh,
                ':tgl'       => $tgl,
                ':supplier'  => $supplier
            ]);

            if (!$ok1) {
                $this->pdo->rollBack();
                return false;
            }

            $up = $this->pdo->prepare(
                "UPDATE barang SET stok = stok + :jlh WHERE id = :id_barang"
            );
            $ok2 = $up->execute([':jlh' => (int)$jlh, ':id_barang' => $id_barang]);

            if (!$ok2) {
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

    public function edit($id, $id_barang_new, $jlh_new, $tgl, $supplier) {
        try {
            $this->pdo->beginTransaction();

            $stmtOld = $this->pdo->prepare("SELECT id_barang, jlh FROM barang_masuk WHERE id = :id LIMIT 1");
            $stmtOld->execute([':id' => $id]);
            $old = $stmtOld->fetch(PDO::FETCH_ASSOC);

            if (!$old) {
                $this->pdo->rollBack();
                return false;
            }

            $id_barang_old = $old['id_barang'];
            $jlh_old = (int)$old['jlh'];
            $jlh_new = (int)$jlh_new;

            if ($id_barang_old == $id_barang_new) {

                $delta = $jlh_new - $jlh_old;
                if ($delta !== 0) {
                    $updStock = $this->pdo->prepare("UPDATE barang SET stok = GREATEST(stok + :delta, 0) WHERE id = :id_barang");
                    $okStock = $updStock->execute([':delta' => $delta, ':id_barang' => $id_barang_new]);
                    if (!$okStock) {
                        $this->pdo->rollBack();
                        return false;
                    }
                }
            } else {

                $dec = $this->pdo->prepare("UPDATE barang SET stok = GREATEST(stok - :qty, 0) WHERE id = :id_barang");
                $okDec = $dec->execute([':qty' => $jlh_old, ':id_barang' => $id_barang_old]);
                if (!$okDec) {
                    $this->pdo->rollBack();
                    return false;
                }

                $inc = $this->pdo->prepare("UPDATE barang SET stok = stok + :qty WHERE id = :id_barang");
                $okInc = $inc->execute([':qty' => $jlh_new, ':id_barang' => $id_barang_new]);
                if (!$okInc) {
                    $this->pdo->rollBack();
                    return false;
                }
            }

            $upd = $this->pdo->prepare(
                "UPDATE barang_masuk SET id_barang = :id_barang, jlh = :jlh, tgl = :tgl, supplier = :supplier WHERE id = :id"
            );
            $okUpd = $upd->execute([
                ':id' => $id,
                ':id_barang' => $id_barang_new,
                ':jlh' => $jlh_new,
                ':tgl' => $tgl,
                ':supplier' => $supplier
            ]);

            if (!$okUpd) {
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

    public function hapus($id) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("SELECT id_barang, jlh FROM barang_masuk WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $old = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($old) {
                $id_barang = $old['id_barang'];
                $jlh = (int)$old['jlh'];

                $dec = $this->pdo->prepare("UPDATE barang SET stok = GREATEST(stok - :qty, 0) WHERE id = :id_barang");
                $okDec = $dec->execute([':qty' => $jlh, ':id_barang' => $id_barang]);
                if (!$okDec) {
                    $this->pdo->rollBack();
                    return false;
                }
            }

            $del = $this->pdo->prepare("DELETE FROM barang_masuk WHERE id = :id");
            $okDel = $del->execute([':id' => $id]);
            if (!$okDel) {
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

    public function collectBarangListWithStok() {
        $sql = "SELECT id, nama, stok FROM barang ORDER BY nama ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function collectBarangList() {
        $query = $this->pdo->prepare("SELECT id, nama FROM barang ORDER BY nama ASC");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addMultiple(array $items, string $supplier) {
        if (empty($items)) return false;

        try {
            $this->pdo->beginTransaction();

            $ins = $this->pdo->prepare("INSERT INTO barang_masuk (id_barang, jlh, tgl, supplier) VALUES (:id_barang, :jlh, NOW(), :supplier)");
            $upd = $this->pdo->prepare("UPDATE barang SET stok = stok + :jlh WHERE id = :id_barang");

            foreach ($items as $it) {
                $idb = (int)$it['id_barang'];
                $jlh = (int)$it['jlh'];

                if ($idb <= 0 || $jlh <= 0) {
                    $this->pdo->rollBack();
                    return false;
                }

                $ok1 = $ins->execute([':id_barang' => $idb,':jlh' => $jlh,':supplier' => $supplier]);

                if (!$ok1) {
                    $this->pdo->rollBack();
                    return false;
                }

                $ok2 = $upd->execute([':id_barang' => $idb,':jlh' => $jlh]);

                if (!$ok2) {
                    $this->pdo->rollBack();
                    return false;
                }
            }

            $this->pdo->commit();
            return true;

        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return false;
        }
    }

}
