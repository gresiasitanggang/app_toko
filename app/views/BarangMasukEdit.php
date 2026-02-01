<?php

require_once __DIR__ . '/../../config/database.php';

$role = $_SESSION['role'] ?? '';
$logged = isset($_SESSION['user_id']);
$logoHref = $logged ? '/toko/dashboard' : '/toko/login';

if (empty($barangmasuk)) {
    http_response_code(404);
    echo "Data tidak ditemukan.";
    exit;
}
$barangList = $barangList ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Edit Barang Masuk <?= htmlspecialchars($barangmasuk['id']) ?></title>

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
                <h1 class="fw-bold mb-0 fs-2">EDIT BARANG MASUK</h1>
              </div>
            </div>
            <nav>
              <ul class="nav">
                <li class="nav-item"><a class="nav-link nav-link-big" href="/toko/barang">Barang</a></li>
                <li class="nav-item"><a class="nav-link nav-link-big" href="/toko/transaksi">Transaksi</a></li>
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
              <form method="post" action="/toko/barang_masuk/edit/<?= urlencode($barangmasuk['id']); ?>" id="formEditBM">
                <input type="hidden" name="id" value="<?= htmlspecialchars($barangmasuk['id']); ?>">

                <div class="mb-3">
                  <label class="form-label">Pilih Barang</label>
                  <select name="id_barang" class="form-select form-select-lg" required>
                    <option value="" disabled>Pilih barang...</option>
                    <?php foreach ($barangList as $b): ?>
                      <option value="<?= htmlspecialchars($b['id']) ?>" <?= ($b['id'] == $barangmasuk['id_barang']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['nama']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label">Jumlah</label>
                  <input type="number" name="jlh" class="form-control form-control-lg" min="1" value="<?= (int)$barangmasuk['jlh'] ?>" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Tanggal & Waktu</label>
                  <input type="text" class="form-control form-control-lg" value="<?= htmlspecialchars($barangmasuk['tgl']) ?>" readonly>
                </div>

                <div class="mb-3">
                  <label class="form-label">Supplier</label>
                  <input type="text" name="supplier" class="form-control form-control-lg" maxlength="70" value="<?= htmlspecialchars($barangmasuk['supplier']) ?>" required>
                </div>

                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-success">Simpan</button>
                  <a href="/toko/barang_masuk" class="btn btn-secondary">Batal</a>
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
    document.getElementById('formEditBM').addEventListener('submit', function(e){
      const jlh = this.querySelector('[name=jlh]').value;
      const tgl = this.querySelector('[name=tgl]').value;
      const sup = this.querySelector('[name=supplier]').value.trim();
      if (jlh === '' || !tgl || sup === '') {
        alert('Lengkapi semua field!');
        e.preventDefault();
      }
    });
  </script>
</body>
</html>
