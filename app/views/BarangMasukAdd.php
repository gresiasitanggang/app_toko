<?php

require_once __DIR__ . '/../../config/database.php';

$role = $_SESSION['role'] ?? '';
$logged = isset($_SESSION['user_id']);
$logoHref = $logged ? '/toko/dashboard' : '/toko/login';

if ($role !== 'kepala_gudang') {
    header('Location: /toko/barang_masuk');
    exit;
}

$barangList = $barangList ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Tambah Barang Masuk</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/toko/assets/css/style.css">
  <style>
    .item-row{gap:.75rem;align-items:center;width:100%;}
    .dropdown-search{flex:1 1 auto;width:100%;}
    .dropdown-search input{width:100%;}
    .dropdown-menu-search{width:100%;max-height:260px;overflow-y:auto;}
    .qty-input{width:300px;text-align:left;flex-shrink:0;}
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
                <h1 class="fw-bold mb-0 fs-2">TAMBAH BARANG MASUK</h1>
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
        <div class="col-12 col-xl-10 mx-auto">
          <div class="card shadow-sm mb-4">
            <div class="card-body">
              <form method="post" action="/toko/barang_masuk/add" id="formAddBM">  
                <div class="mb-3">
                  <label class="form-label">Supplier</label>
                  <input type="text" name="supplier" class="form-control form-control-lg" maxlength="70" required>
                </div>
                <hr>
                <h5>Daftar Barang</h5>
                <div id="itemsContainer"></div>
                <div class="d-flex gap-2 mt-3">
                  <button type="button" id="btnAddRow" class="btn btn-outline-primary">+ Tambah Barang</button>
                  <button type="submit" class="btn btn-success">Simpan Semua</button>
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
    document.getElementById('formAddBM').addEventListener('submit', function(e){
      const select = this.querySelector('[name=id_barang]').value;
      const jlh = this.querySelector('[name=jlh]').value;
      const tgl = this.querySelector('[name=tgl]').value;
      const sup = this.querySelector('[name=supplier]').value.trim();
      if (!select || jlh === '' || !tgl || sup === '') {
        alert('Lengkapi semua field!');
        e.preventDefault();
      }
    });
  </script>
  <script>
    const barangList = <?= json_encode($barangList) ?>;

    (function(){
      const container = document.getElementById('itemsContainer');

      function createRow(){
        const row = document.createElement('div');
        row.className = 'd-flex item-row mb-2';
        const dropdown = document.createElement('div');
        dropdown.className = 'dropdown dropdown-search';
        dropdown.innerHTML = `<input type="text" class="form-control dropdown-toggle w-100" placeholder="Ketik nama barang..." data-bs-toggle="dropdown" autocomplete="off"> <ul class="dropdown-menu dropdown-menu-search"></ul>`;
        const inputText = dropdown.querySelector('input');
        const menu = dropdown.querySelector('ul');
      function render(filter=''){
        menu.innerHTML = '';
        barangList
          .filter(b => b.nama.toLowerCase().includes(filter.toLowerCase()))
          .forEach(b => {
            const li = document.createElement('li');
            li.innerHTML = `<a class="dropdown-item" href="#"> ${b.nama} — Stok: ${b.stok}</a>`;
            li.onclick = e => {
              e.preventDefault();
                inputText.value = b.nama;
                hiddenId.value = b.id;
              };
            menu.appendChild(li);
          });
      }

        inputText.addEventListener('input', () => render(inputText.value));
        inputText.addEventListener('focus', () => render(''));

        const hiddenId = document.createElement('input');
        hiddenId.type = 'hidden';
        hiddenId.name = 'id_barang[]';
        const qty = document.createElement('input');
        qty.type = 'number';
        qty.name = 'jlh[]';
        qty.className = 'form-control qty-input';
        qty.min = 1;
        qty.step = 1;
        qty.required = true;
        qty.placeholder = '20';
        qty.value = 1;
        qty.oninput = () => {
          if (qty.value < 1 || qty.value === '') {
            qty.value = 1;
          }
        };
        const del = document.createElement('button');
        del.type = 'button';
        del.className = 'btn btn-outline-danger';
        del.textContent = 'Hapus';
        del.onclick = () => row.remove();

        row.append(dropdown, hiddenId, qty, del);
        return row;
      }

      document.getElementById('btnAddRow').onclick = () => {
        container.appendChild(createRow());
      };

      container.appendChild(createRow());

      document.getElementById('formAddBM').addEventListener('submit', e => {
        const rows = container.querySelectorAll('.item-row');
        let valid = false;

        rows.forEach(r => {
          const id = r.querySelector('input[type=hidden]').value;
          const qty = r.querySelector('input[type=number]').value;
          if (id && qty > 0) valid = true;
        });

        if (!valid) {
          alert('Tambahkan minimal satu barang dengan jumlah valid');
          e.preventDefault();
        }
      });
    })();
  </script>


</body>
</html>
