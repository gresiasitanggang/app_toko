<?php

require_once __DIR__ . '/../../config/database.php';

$role = strtolower($_SESSION['role'] ?? '');
$logged = isset($_SESSION['user_id']);
$logoHref = $logged ? '/toko/dashboard' : '/toko/login';

if ($role !== 'kepala_gudang') {
    header('Location: /toko/barang');
    exit;
}

if (empty($barang) || !is_array($barang)) {
    http_response_code(404);
    echo "Barang tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Edit Barang <?= htmlspecialchars($barang['id']) ?></title>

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
                <h1 class="fw-bold mb-0 fs-2" style="letter-spacing: .4px;">EDIT BARANG</h1>
              </div>
            </div>

            <nav>
              <ul class="nav">
                <li class="nav-item"><a class="nav-link nav-link-big" href="/toko/barang_masuk">Barang Masuk</a></li>
                <li class="nav-item"><a class="nav-link nav-link-big" href="/toko/transaksi">Transaksi</a></li>

                <li class="nav-item dropdown">
                  <?php if ($role === 'owner'): ?>
                    <a class="nav-link nav-link-big dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li><a class="dropdown-item" href="/toko/user">User</a></li>
                      <li><a class="dropdown-item" href="/toko/user/logout">Logout</a></li>
                    </ul>
                  <?php else: ?>
                    <a class="nav-link nav-link-big dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?>
                    </a>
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
      <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
          <div class="card shadow-sm mb-4">
            <div class="card-body">
              <form method="post" action="/toko/barang/edit/<?= urlencode($barang['id']); ?>" id="formEditBarang" novalidate>
                <input type="hidden" name="id" value="<?= htmlspecialchars($barang['id']); ?>">

                <div class="mb-3">
                  <label for="nama" class="form-label">Nama Barang</label>
                  <input type="text" id="nama" name="nama" class="form-control form-control-lg" value="<?= htmlspecialchars($barang['nama']); ?>" required maxlength="40">
                </div>

                <div class="mb-3">
                  <label for="harga" class="form-label">Harga Satuan (Rp)</label>
                  <input type="number" id="harga" name="harga" class="form-control form-control-lg" value="<?= htmlspecialchars($barang['harga']); ?>" min="0" step="0.01" required>
                </div>

                <div class="mb-3">
                  <label for="stok" class="form-label">Stok (tidak bisa diubah di sini)</label>
                  <input type="number" id="stok" name="stok" class="form-control form-control-lg" value="<?= (int)$barang['stok']; ?>" disabled>
                  <div class="form-text">Stok diatur melalui menu Barang Masuk/Transaksi.</div>
                </div>

                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                  <a href="/toko/barang" class="btn btn-secondary">Batal</a>
                </div>
              </form>
            </div>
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
            <div class="col-12"><div class="small-center">All Rights Reserved</div></div>
          </div>
        </div>
      </div>
    </section>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    
    document.getElementById('formEditBarang').addEventListener('submit', function(e){
      const nama = (document.getElementById('nama').value || '').trim();
      const harga = document.getElementById('harga').value;

      if (!nama || harga === '') {
        alert('Lengkapi Nama dan Harga!');
        e.preventDefault();
        return;
      }
      if (Number(harga) < 0) {
        alert('Harga tidak boleh negatif!');
        e.preventDefault();
      }
    });
  </script>
</body>
</html>
