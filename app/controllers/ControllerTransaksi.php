<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Transaksi.php';

use Dompdf\Dompdf;
use Dompdf\Options;


class ControllerTransaksi extends Controller { 
    private $model;

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->model = new Transaksi($pdo);
    }

    
    public function struk($id){
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }
        $trans = $this->model->getById($id);
        $details = $this->model->getDetails($id);

        if (!$trans) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }

        ob_start();
        include __DIR__ . '/../views/StrukView.php';
        $html = ob_get_clean();

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();

        $dompdf->stream("struk_transaksi_$id.pdf", ["Attachment" => false]);
    }

    public function view($id = null) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }

        if ($id) {
            $trans = $this->model->getById($id);
            if (!$trans) {
                http_response_code(404);
                include __DIR__ . '/../views/404.php';
                return;
            }
            $details = $this->model->getDetails($id);
            include __DIR__ . '/../views/TransaksiDetailView.php';
            return;
        }

        $data = $this->model->getAll();
        include __DIR__ . '/../views/TransaksiView.php';
    }

    public function add() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $ids = $_POST['id_barang'] ?? [];
            $jlhs = $_POST['jlh'] ?? [];
            $hs = $_POST['harga_satuan'] ?? [];
            
            $items = [];
            for ($i = 0; $i < count($ids); $i++) {
                $idb = (int)($ids[$i] ?? 0);
                $jlh = (int)($jlhs[$i] ?? 0);
                $harga = floatval($hs[$i] ?? 0);
                if ($idb > 0 && $jlh > 0) {
                    $items[] = ['id_barang' => $idb, 'jlh' => $jlh, 'harga_satuan' => $harga];
                }
            }

            if (empty($items)) {
                $_SESSION['transaksi_error'] = "Tidak ada barang yang dipilih.";
                header('Location: /toko/transaksi/add');
                exit;
            }

            $res = $this->model->createTransaction($items);
            if ($res === false) {
                $_SESSION['transaksi_error'] = "Gagal menyimpan transaksi.";
                header('Location: /toko/transaksi/add');
                exit;
            }
            if (is_array($res) && isset($res['error']) && $res['error'] === 'stok') {
                $_SESSION['transaksi_error'] = "Stok tidak cukup untuk '{$res['nama']}' (stok tersedia: {$res['stok']}).";
                header('Location: /toko/transaksi/add');
                exit;
            }

            header('Location: /toko/transaksi');
            exit;
        } else {

            $barangList = $this->model->collectBarangList();
            include __DIR__ . '/../views/TransaksiAdd.php';
        }
    }

    public function edit($id) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }
        if (empty($id)) {
            header('Location: /toko/transaksi');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['id_barang'] ?? [];
            $jlhs = $_POST['jlh'] ?? [];
            $hs = $_POST['harga_satuan'] ?? [];

            $items = [];
            for ($i = 0; $i < count($ids); $i++) {
                $idb = (int)($ids[$i] ?? 0);
                $jlh = (int)($jlhs[$i] ?? 0);
                $harga = floatval($hs[$i] ?? 0);
                if ($idb > 0 && $jlh > 0) {
                    $items[] = ['id_barang' => $idb, 'jlh' => $jlh, 'harga_satuan' => $harga];
                }
            }

            if (empty($items)) {
                $_SESSION['transaksi_error'] = "Tidak ada barang untuk disimpan.";
                header("Location: /toko/transaksi/edit/{$id}");
                exit;
            }

            $res = $this->model->updateTransaction($id, $items); 
            if ($res === true) {
                header('Location: /toko/transaksi');
                exit;
            } else {
                if (is_array($res) && isset($res['error']) && $res['error'] === 'stok') {
                    $_SESSION['transaksi_error'] = "Stok tidak cukup untuk '{$res['nama']}' (stok tersedia: {$res['stok']}).";
                } else {
                    $_SESSION['transaksi_error'] = "Gagal menyimpan perubahan transaksi.";
                }
                header("Location: /toko/transaksi/edit/{$id}");
                exit;
            }
        } else {
            
            $trans = $this->model->getById($id);
            if (!$trans) {
                http_response_code(404);
                include __DIR__ . '/../views/404.php';
                return;
            }
            $details = $this->model->getDetails($id);
            $barangList = $this->model->collectBarangList();
            include __DIR__ . '/../views/TransaksiEdit.php';
        }
    }

    public function hapus($id) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }
        if (empty($id)) {
            header('Location: /toko/transaksi');
            exit;
        }

        $ok = $this->model->deleteTransaction($id);
        if (!$ok) {
            $_SESSION['transaksi_error'] = "Gagal menghapus transaksi.";
        }
        header('Location: /toko/transaksi');
        exit;
    }

    public function export() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }
       
        $rows = $this->model->getAllForExport();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=transaksi_' . date('Ymd_His') . '.csv');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID Transaksi', 'Tanggal', 'Total Harga', 'Total Barang', 'Daftar Barang']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['id_transaksi'], $r['tgl'], $r['total_harga'], $r['total_barang'], $r['daftar_barang']]);
        }
        fclose($out);
        exit;
    }
    
}

