<?php

require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /toko/login');
    exit;
}

$role = $_SESSION['role'] ?? '';
$trans = $trans ?? null;      
$details = $details ?? [];    
if (!$trans) {
    echo "Transaksi tidak ditemukan.";
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Detail Transaksi <?= htmlspecialchars($trans['id_transaksi']) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/toko/assets/css/style.css">
</head>
<body>
  <main>
    <div class="container-fluid mt-2 px-4">
      <div class="site-header">
        <div class="card shadow-sm mb-3 card-header-compact" style="background-color: #EDF1FF; color: navy;">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
              <a href="/toko/transaksi"><img src="/toko/assets/img/logo.ico" class="logo-img" alt="Logo"></a>
              <div class="text-center">
                <h1 class="fw-bold mb-0 fs-2">DETAIL TRANSAKSI</h1>
              </div>
            </div>
            <nav>
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link nav-link-big" href="/toko/transaksi">Kembali</a>
                </li>
                <li class="nav-item dropdown">
                  <?php if ($role === 'owner'): ?>
                  <a class="nav-link nav-link-big dropdown-toggle" data-bs-toggle="dropdown" href="#"><?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?></a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/toko/user">User</a></li>
                    <li><a class="dropdown-item" href="/toko/user/logout">Logout</a></li>
                  </ul>
                  <?php else: ?>
                  <a class="nav-link nav-link-big dropdown-toggle" data-bs-toggle="dropdown" href="#"><?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?></a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/toko/user/logout">Logout</a></li>
                  </ul>
                  <?php endif; ?>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
      <br>
      <div class="card p-3 mb-4 shadow-sm">
        <h5>Nomor Transaksi: <?= htmlspecialchars($trans['id_transaksi']) ?></h5>
        <p class="mb-1">Total Harga: <strong>Rp <?= number_format($trans['total_harga'] ?? 0, 0, ',', '.') ?></strong></p>
        <p class="mb-1">Total Barang: <strong><?= (int)($trans['total_barang'] ?? 0) ?></strong></p>
        <p class="mb-1">Daftar Barang: <strong><?= htmlspecialchars($trans['daftar_barang'] ?? '') ?></strong></p>
        <hr>
        <div class="table-responsive">
          <table class="table table-striped table-hover mb-0 text-center align-middle table-borderless table-container">
            <thead class="table-primary">
              <tr>
                <th>#</th>
                <th>Nama Barang</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Sub Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($details as $i => $d): ?>
                <tr>
                  <td><?= $i+1 ?></td>
                  <td><?= htmlspecialchars($d['nama'] ?? ('ID:' . ($d['id_barang'] ?? ''))) ?></td>
                  <td>Rp <?= number_format($d['harga_satuan'] ?? 0,0,',','.') ?></td>
                  <td><?= (int)($d['jlh'] ?? 0) ?></td>
                  <td>Rp <?= number_format($d['sub_total'] ?? 0,0,',','.') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="mt-3 d-flex gap-2">
          <?php if (in_array($role, ['kasir'])): ?>
          <a href="/toko/transaksi/edit/<?= urlencode($trans['id_transaksi']) ?>" class="btn btn-warning">✎ Edit</a>
          <a href="/toko/transaksi/hapus/<?= urlencode($trans['id_transaksi']) ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus transaksi <?= addslashes(htmlspecialchars($trans['id_transaksi'])) ?> ?');">✘ Hapus</a>
          <a href="/toko/transaksi/struk/<?= urlencode($trans['id_transaksi']) ?>"
             class="btn btn-detail" target="_blank" rel="noopener">📄 Struk</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>
  <br>
  <br>
  <footer class="site-footer mt-auto">
    <section id="contact">
      <div class="bg-dark text-light pt-4 pb-3">
        <div class="container">
          <div class="row">
            <div class="col-md-6 footer-contact text-center text-md-start">
              <h5 class="text-light mb-2">KONTAK</h5>
              <p class="mb-1">E-mail: gresiaa_stg@students.unnes.ac.id</p>
              <p class="mb-1">HP: 0822-7782-7289</p>
              <p class="mb-0 text-muted">Teknik Komputer, UNNES</p>
            </div>
            <div class="col-md-6 text-center text-md-end footer-right">
              <h5 class="mb-2">GRESIA SITANGGANG</h5>
              <p class="mb-0">Copyright &copy; <?= date('Y'); ?></p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
