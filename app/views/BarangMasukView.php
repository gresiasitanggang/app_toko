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
  <title>Barang Masuk</title>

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
              <a href="<?= htmlspecialchars($logoHref) ?>">
                <img src="/toko/assets/img/logo.ico" class="logo-img" alt="Logo">
              </a>
              <div class="text-center">
                <h1 class="fw-bold mb-0 fs-2" style="letter-spacing: .4px;">BARANG MASUK</h1>
              </div>
            </div>

            <nav>
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link nav-link-big" href="/toko/barang">Barang</a>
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
      <div class="d-flex justify-content-center mb-3">
        <?php if ($role === 'kepala_gudang'): ?>
          <a href="/toko/barang_masuk/add" class="btn btn-success btn-add">+ Tambah Barang Masuk</a>
        <?php endif; ?>
        <div style="color: white;">Malas styling bjir</div>
        <?php if (in_array($role, ['owner'])): ?>
        <a href="/toko/barang_masuk/export" class="btn btn-success">📤 Export Data</a>
        <?php endif; ?>
      </div>

      <div class="table-wrapper mb-4">
        <div class="table-container">
          <?php if (!empty($data) && is_array($data)): ?>
            <div class="table-responsive">
              <table class="table table-striped table-hover mb-0 text-center align-middle table-borderless">
                <thead class="table-primary">
                  <tr>
                    <th>No.</th>
                    <th>Nama Barang (ID)</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1; ?>
                  <?php foreach ($data as $i => $bm): ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td>
                    <?php
                      if (!empty($bm['nama'])) {
                        echo htmlspecialchars($bm['nama']) . " (". htmlspecialchars($bm['id_barang'] ?? $bm['idbarang'] ?? '') .")";
                      } else {
                        echo "ID: " . htmlspecialchars($bm['id_barang'] ?? $bm['idbarang'] ?? '');
                      }
                      ?>
                    </td>

                    <td><?= (int)($bm['jlh'] ?? $bm['jumlah'] ?? 0); ?></td>
                    <td><?= htmlspecialchars($bm['tgl'] ?? $bm['tanggal'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($bm['supplier'] ?? ''); ?></td>
                    <td>
                      <div class="d-flex justify-content-center gap-2">
                        <?php if ($role === 'kepala_gudang'): ?>
                          <a href="/toko/barang_masuk/edit/<?= urlencode($bm['id']); ?>" class="btn btn-sm btn-warning">✎ Edit</a>
                          <a href="/toko/barang_masuk/hapus/<?= urlencode($bm['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data barang masuk ini?');">✘ Hapus</a>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <?php else: ?>
            <div class="p-3">
              <div class="alert alert-info mb-0">Tidak ada data barang masuk.</div>
            </div>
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

          <div class="row mt-3">
            <div class="col-12">
              <div class="small-center">All Rights Reserved</div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
