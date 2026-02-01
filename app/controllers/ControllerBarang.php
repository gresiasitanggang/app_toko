<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../controllers/Controller.php';
require_once __DIR__ . '/../models/Barang.php';


class ControllerBarang extends Controller {
    private $model;

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->model = new Barang($pdo);
    }

    public function view($id = null) {
        if ($id) {

            $barang = $this->model->getById($id);
            if (!$barang) {
                http_response_code(404);
                include __DIR__ . '/../views/404.php';
                return;
            }
            include __DIR__ . '/../views/BarangView.php';
            return;
        }

        $data = $this->model->getAll();
        include __DIR__ . '/../views/BarangView.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nama  = trim($_POST['nama'] ?? '');
            $harga = $_POST['harga'] ?? null;
            $stok  = $_POST['stok'] ?? null;

            if (empty($nama) || $harga === null || $stok === null) {

                header('Location: /toko/barang/add');
                exit;
            }

            $harga = is_numeric($harga) ? (float)$harga : 0;
            $stok  = is_numeric($stok) ? (int)$stok : 0;

            $success = $this->model->add($nama, $harga, $stok);

            header('Location: /toko/barang');
            exit;
        } else {

            include __DIR__ . '/../views/BarangAdd.php';
        }
    }

    public function edit($id) {
        if (empty($id)) {
            header('Location: /toko/barang');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_barang = $_POST['id'] ?? null;
            $nama      = $_POST['nama'] ?? null;
            $harga     = $_POST['harga'] ?? null;

            if (empty($id_barang) || empty($nama) || $harga === null) {
                header("Location: /toko/barang/edit/{$id}");
                exit;
            }

            $harga = is_numeric($harga) ? (float)$harga : 0;
        
            $success = $this->model->edit($id_barang, $nama, $harga);

            header('Location: /toko/barang');
            exit;
        } else {

            $barang = $this->model->getById($id);
            if (!$barang) {
                http_response_code(404);
                include __DIR__ . '/../views/404.php';
                return;
            }
            include __DIR__ . '/../views/BarangEdit.php';
        }
    }

    public function hapus($id) {
        if (empty($id)) {
            header('Location: /toko/barang');
            exit;
        }

        $this->model->hapus($id);

        header('Location: /toko/barang');
        exit;
    }

    public function histori($id_barang){
        if (empty($id_barang)) {
            header('Location: /toko/barang');
            exit;
        }
        $barang = $this->model->getById($id_barang);
        if (!$barang) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }
        $stmtMasuk = $this->pdo->prepare("SELECT bm.id, bm.jlh, bm.tgl, bm.supplier FROM barang_masuk bm WHERE bm.id_barang = :id ORDER BY bm.tgl ASC");
        $stmtMasuk->execute([':id' => $id_barang]);
        $barangMasuk = $stmtMasuk->fetchAll(PDO::FETCH_ASSOC);
        $stmtKeluar = $this->pdo->prepare("SELECT td.id_transaksi, td.jlh, td.harga_satuan, td.sub_total FROM transaksi_detail td WHERE td.id_barang = :id ORDER BY td.id_transaksi ASC");
        $stmtKeluar->execute([':id' => $id_barang]);
        $barangKeluar = $stmtKeluar->fetchAll(PDO::FETCH_ASSOC);

        include __DIR__ . '/../views/BarangHistori.php';
    }
    public function export() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }
        
        $rows = $this->model->getAllForExport();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=barang_' . date('Ymd_His') . '.csv');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Nama', 'Harga', 'Stok']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['id'], $r['nama'], $r['harga'], $r['stok']]);
        }
        fclose($out);
        exit;
    }


}
