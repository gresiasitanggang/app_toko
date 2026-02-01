<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../controllers/Controller.php';
require_once __DIR__ . '/../models/BarangMasuk.php';

class ControllerBarangMasuk extends Controller {
    private $model;

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->model = new BarangMasuk($pdo);
    }

    public function view($id = null) {
        if ($id) {
            $barangmasuk = $this->model->getById($id);
            if (!$barangmasuk) {
                http_response_code(404);
                include __DIR__ . '/../views/404.php';
                return;
            }
            include __DIR__ . '/../views/BarangMasukView.php';
            return;
        }

        $data = $this->model->getAllWithBarang();
        include __DIR__ . '/../views/BarangMasukView.php';
    }

    public function add() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $ids = $_POST['id_barang'] ?? [];
        $jlhs = $_POST['jlh'] ?? [];
        $supplier = trim($_POST['supplier'] ?? '');

        if (empty($supplier)) {
            header('Location: /toko/barang_masuk/add');
            exit;
        }

        $items = [];
        for ($i = 0; $i < count($ids); $i++) {
            $idb = (int)($ids[$i] ?? 0);
            $jlh = (int)($jlhs[$i] ?? 0);
            if ($idb > 0 && $jlh > 0) {
                $items[] = [
                    'id_barang' => $idb,
                    'jlh' => $jlh
                ];
            }
        }

        if (empty($items)) {
            header('Location: /toko/barang_masuk/add');
            exit;
        }

        $this->model->addMultiple($items, $supplier);

        header('Location: /toko/barang_masuk');
        exit;

    } else {
        $barangList = $this->model->collectBarangListWithStok();
        include __DIR__ . '/../views/BarangMasukAdd.php';

    }
}



    public function edit($id) {
    if (empty($id)) {
        header('Location: /toko/barang_masuk');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $id_post   = $_POST['id'] ?? null;
        $id_barang = $_POST['id_barang'] ?? null;
        $jlh       = $_POST['jlh'] ?? null;
        $supplier  = trim($_POST['supplier'] ?? '');

        if (empty($id_post) || empty($id_barang) || $jlh === null || $supplier === '') {
            header("Location: /toko/barang_masuk/edit/{$id}");
            exit;
        }

        $old = $this->model->getById($id_post);
        $tgl = $old['tgl'];

        $this->model->edit($id_post, $id_barang, $jlh, $tgl, $supplier);

        header('Location: /toko/barang_masuk');
        exit;

    } else {
        $barangmasuk = $this->model->getById($id);
        if (!$barangmasuk) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }
        $barangList = $this->model->collectBarangList();
        include __DIR__ . '/../views/BarangMasukEdit.php';
    }
}


    public function hapus($id) {
        if (empty($id)) {
            header('Location: /toko/barang_masuk');
            exit;
        }

        $this->model->hapus($id);

        header('Location: /toko/barang_masuk');
        exit;
    }

    public function export() {

        $rows = $this->model->getAllWithBarang();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=barang_masuk_' . date('Ymd_His') . '.csv');

        $out = fopen('php://output', 'w');

        fputcsv($out, ['ID', 'ID Barang', 'Nama Barang', 'Jumlah', 'Tanggal', 'Supplier']);

        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'],
                $r['id_barang'],
                $r['nama'] ?? '',
                $r['jlh'],
                $r['tgl'],
                $r['supplier']
            ]);
        }
        fclose($out);
        exit;
    }

}
