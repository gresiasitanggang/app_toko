<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login Toko</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    button#togglePassword {border-left: none;}
  </style>
</head>
<body class="bg-light">

<div class="d-flex align-items-center justify-content-center" style="min-height:100vh;">
  <div class="col-11 col-sm-8 col-md-6 col-lg-4">
    <div class="card shadow-lg">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <h2 class="fw-bold mb-1">Login Toko</h2>
        </div>

        <form id="loginForm" method="post" action="/toko/login" autocomplete="off" novalidate>
          <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select id="role" name="role" class="form-select form-select-lg" required>
              <option value="" selected disabled>Pilih role...</option>
              <option value="owner">Owner</option>
              <option value="kepala_gudang">Kepala Gudang</option>
              <option value="kasir">Kasir</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group input-group-lg">
              <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan password" required>
              <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/>
                  <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" fill="#fff"/>
                </svg>
                <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" style="display:none">
                  <path d="M13.359 11.238 15 13l-1 1-2-2c-1.42.99-3.045 1.7-5 1.7C3 13.7 0 8 0 8s1.2-2.2 3-3.8L1 2l1-1 3 3c1.24-.8 2.7-1.2 4-1.2C13 2.8 16 8 16 8s-.8 1.6-2.641 3.238zM4.12 6.28 6 8.16a2 2 0 0 0 2.84 2.84l1.88 1.88A7.5 7.5 0 0 1 8 12.5C4.8 12.5 2.2 9.15 1.46 8 1.84 7.45 2.77 6.41 4.12 6.28zm7.42 1.44C11.2 6.6 9.2 4.5 8 4.5c-.61 0-1.24.2-1.78.52l4.32 4.32c.32-.54.52-1.17.52-1.78z"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">Login</button>
          </div>
        </form>
      </div>
    </div>

    <div class="text-center text-muted mt-3 small">
      &copy; <?= date('Y'); ?> Toko — Harap masukkan role dan password.
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

  const pwd = document.getElementById('password');
  const btn = document.getElementById('togglePassword');
  const eyeOpen = document.getElementById('eyeOpen');
  const eyeClosed = document.getElementById('eyeClosed');

  btn.addEventListener('click', () => {
    if (pwd.type === 'password') {
      pwd.type = 'text';
      eyeOpen.style.display = 'none';
      eyeClosed.style.display = 'inline';
    } else {
      pwd.type = 'password';
      eyeOpen.style.display = 'inline';
      eyeClosed.style.display = 'none';
    }
  });

  document.getElementById('loginForm').addEventListener('submit', function(e) {
    let role = document.getElementById('role').value.trim();
    let password = document.getElementById('password').value.trim();
    if (role === "" || password === "") {
      alert("Lengkapi data!");
      e.preventDefault();
    }
  });

  <?php if (!empty($_SESSION['login_error'])): ?>
    alert("<?= $_SESSION['login_error'] ?>");
    <?php unset($_SESSION['login_error']); ?>
  <?php endif; ?>
</script>

</body>
</html>
