<?php

require_once __DIR__ . '/../../config/database.php';

$role = $_SESSION['role'] ?? '';
$logged = isset($_SESSION['user_id']);
$logoHref = $logged ? '/toko/dashboard' : '/toko/login';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Histori Barang <?= htmlspecialchars($barang['id']) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="/toko/assets/css/style.css">
</head>
<body>
  <main>
    <div class="container-fluid mt-2 px-4">
      <div class="site-header">
        <div class="card shadow-sm mb-3 card-header-compact" style="background-color: #EDF1FF; color: navy;">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
              <a href="<?= htmlspecialchars($logoHref) ?>">
                <img src="/toko/assets/img/logo.ico" class="logo-img" alt="Logo">
              </a>
              <div class="text-center">
                <h1 class="fw-bold mb-0 fs-2" style="letter-spacing: .4px;">BARANG HISTORI</h1>
              </div>
            </div>

            <nav>
              <ul class="nav">
                <li class="nav-item"><a class="nav-link nav-link-big" href="/toko/barang">Kembali</a></li>
                <li class="nav-item">
                  <a class="nav-link nav-link-big" href="/toko/barang_masuk">Barang Masuk</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link nav-link-big" href="/toko/transaksi">Transaksi</a>
                </li>

                <li class="nav-item dropdown">
                  <?php if ($role === 'owner'): ?>
                    <a class="nav-link nav-link-big dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li><a class="dropdown-item" href="/toko/user">User</a></li>
                      <li><a class="dropdown-item" href="/toko/user/logout">Logout</a></li>
                    </ul>
                  <?php elseif ($role === 'kepala_gudang' || $role === 'kasir'): ?>
                    <a class="nav-link nav-link-big dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li><a class="dropdown-item" href="/toko/user/logout">Logout</a></li>
                    </ul>
                  <?php else: ?>

                    <a class="nav-link nav-link-big" href="/toko/login">Login</a>
                  <?php endif; ?>
                </li>
              </ul>
            </nav>

          </div>
        </div>
      </div>
      <br>
      <div class="table-wrapper mb-4">
        <div class="content-center-900 mb-3">
          <strong>ID Barang:</strong> <?= $barang['id']; ?><br>
          <strong>Nama Barang:</strong> <?= htmlspecialchars($barang['nama']); ?>
        </div>
        <div class="content-center-900">
          <h5 class="text-center mb-2">⬇️ Barang Masuk</h5>
          <div class="table-container">
            <div class="table-responsive">
              <table class="table table-striped table-hover mb-0 text-center align-middle table-borderless">
                <thead class="table-primary">
                  <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Supplier</th>
                  </tr>
                </thead>
                <tbody>
                <?php if (!empty($barangMasuk)): ?>
                <?php foreach ($barangMasuk as $i => $bm): ?>
                  <tr>
                    <td><?= $i + 1; ?></td>
                    <td><?= htmlspecialchars($bm['tgl']); ?></td>
                    <td><?= (int)$bm['jlh']; ?></td>
                    <td><?= htmlspecialchars($bm['supplier']); ?></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php else: ?>
                  <tr><td colspan="4" class="text-center">Belum ada barang masuk</td></tr>
                  <?php endif; ?>
                </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div style="color: white; font-size: 20px;">Malas styling bjir</div>
    <div class="table-wrapper mb-4">
  <div class="content-center-900">
    <h5 class="text-center mb-2">⬆️ Barang Keluar</h5>
    <div class="table-container">
      <div class="table-responsive">
          <table class="table table-striped table-hover mb-0 text-center align-middle table-borderless">
            <thead class="table-primary">
              <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Sub Total</th>
              </tr>
            </thead>
              <tbody>
                <?php if (!empty($barangKeluar)): ?>
                <?php foreach ($barangKeluar as $i => $bk): ?>
                <tr>
                  <td><?= $i + 1; ?></td>
                  <td>
                    <a href="/toko/transaksi/view/<?= urlencode($bk['id_transaksi']); ?>" class="btn btn-sm btn-success" title="Lihat Detail Transaksi">lih. <?= htmlspecialchars($bk['id_transaksi']); ?></a>
                  </td>
                  <td><?= (int)$bk['jlh']; ?></td>
                  <td><?= number_format($bk['harga_satuan'], 0, ',', '.'); ?></td>
                  <td><?= number_format($bk['sub_total'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr><td colspan="5" class="text-center">Belum ada transaksi</td></tr>
                <?php endif; ?>
              </tbody> 
            </table>
          </div>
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

          <div class="row mt-3">
            <div class="col-12">
              <div class="small-center">All Rights Reserved</div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
