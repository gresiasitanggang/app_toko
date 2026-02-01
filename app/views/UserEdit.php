<?php

require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /toko/login');
    exit;
}
$role = $_SESSION['role'] ?? '';
if ($role !== 'owner') {
    header('Location: /toko/barang');
    exit;
}

if (empty($user)) {
    http_response_code(404);
    echo "User tidak ditemukan.";
    exit;
}

$logged = isset($_SESSION['user_id']);
$logoHref = $logged ? '/toko/dashboard' : '/toko/login';
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Password</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="/toko/assets/css/style.css">
  <style>
    button#toggleNewPassword { border-left: none; }
  </style>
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
                <h1 class="fw-bold mb-0 fs-2">EDIT USER</h1>
              </div>
            </div>
            <nav>
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link nav-link-big" href="/toko/barang_masuk">Barang Masuk</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link nav-link-big" href="/toko/transaksi">Transaksi</a>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link nav-link-big dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/toko/user">User</a></li>
                    <li><a class="dropdown-item" href="/toko/user/logout">Logout</a></li>
                  </ul>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
      <br>
      <div class="container" style="max-width:700px; margin:2rem auto;">
        <div class="card shadow-sm p-3">
          <h4 class="mb-3">Edit Password - <?= htmlspecialchars($user['role']); ?></h4>
          <form method="post" action="/toko/user/edit/<?= urlencode($user['id']); ?>" id="editUserForm" novalidate>
            <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']); ?>">
            <div class="mb-3">
              <label class="form-label">Password Baru</label>
              <div class="input-group">
                <input type="password" name="password" id="newPassword" class="form-control" required>
                <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword" aria-label="Tampilkan password">
                  <svg id="eyeNewOpen" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" fill="#fff"/>
                  </svg>
                  <svg id="eyeNewClosed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" style="display:none">
                    <path d="M13.359 11.238 15 13l-1 1-2-2c-1.42.99-3.045 1.7-5 1.7C3 13.7 0 8 0 8s1.2-2.2 3-3.8L1 2l1-1 3 3c1.24-.8 2.7-1.2 4-1.2C13 2.8 16 8 16 8s-.8 1.6-2.641 3.238zM4.12 6.28 6 8.16a2 2 0 0 0 2.84 2.84l1.88 1.88A7.5 7.5 0 0 1 8 12.5C4.8 12.5 2.2 9.15 1.46 8 1.84 7.45 2.77 6.41 4.12 6.28zm7.42 1.44C11.2 6.6 9.2 4.5 8 4.5c-.61 0-1.24.2-1.78.52l4.32 4.32c.32-.54.52-1.17.52-1.78z"/>
                  </svg>
                </button>
              </div>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-success" type="submit">Simpan</button>
              <a href="/toko/user" class="btn btn-secondary">Batal</a>
            </div>
          </form>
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
  <script>
    (function(){
      const pw = document.getElementById('newPassword');
      const btn = document.getElementById('toggleNewPassword');
      const eyeOpen = document.getElementById('eyeNewOpen');
      const eyeClosed = document.getElementById('eyeNewClosed');

      if (btn && pw) {
        btn.addEventListener('click', () => {
          if (pw.type === 'password') {
            pw.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClosed.style.display = 'inline';
            btn.setAttribute('aria-label', 'Sembunyikan password');
          } else {
            pw.type = 'password';
            eyeOpen.style.display = 'inline';
            eyeClosed.style.display = 'none';
            btn.setAttribute('aria-label', 'Tampilkan password');
          }
        });
      }

      const form = document.getElementById('editUserForm');
      if (form) {
        form.addEventListener('submit', function(e){
          const v = (document.getElementById('newPassword').value || '').trim();
          if (!v) {
            alert('Password tidak boleh kosong!');
            e.preventDefault();
          }
        });
      }

      <?php if (!empty($_SESSION['user_edit_error'])): ?>
        alert("<?= addslashes($_SESSION['user_edit_error']) ?>");
        <?php unset($_SESSION['user_edit_error']); ?>
      <?php endif; ?>
    })();
  </script>
</body>
</html>
