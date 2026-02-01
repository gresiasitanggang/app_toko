<?php
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /toko/login');
    exit;
}

$role = $_SESSION['role'] ?? '';
$barangList = $barangList ?? [];
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Transaksi</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/toko/assets/css/style.css">
  <style>
    .item-row {gap:.5rem; align-items:center; }
    .small-input {max-width:140px; }
    .items-labels{display:flex;gap:.5rem;align-items:center;padding:.65rem;border-radius:8px; background:#f8fafc;border:1px solid #e9ecef; margin-bottom:.5rem}
    .items-labels .col-select{min-width:240px;flex:1 1 40%;font-weight:600}
    .items-labels .col-price,.items-labels .col-qty,.items-labels .col-sub{width:140px;text-align:center;font-weight:600}
    .dropdown-search{position:relative;width:100%;min-width:240px}
    .dropdown-menu-search{max-height:240px;overflow-y:auto;width:100%}
  </style>
</head>
<body>
  <main>
    <div class="container-fluid mt-2 px-4">
      <div class="card shadow-sm mb-3 card-header-compact" style="background-color: #EDF1FF; color: navy;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div class="d-flex align-items-center gap-3">
            <a href="/toko/dashboard"><img src="/toko/assets/img/logo.ico" class="logo-img"></a>
            <h1 class="fw-bold fs-2 mb-0">TRANSAKSI - TAMBAH</h1>
          </div>
          <nav>
            <ul class="nav">
              <li class="nav-item"><a class="nav-link nav-link-big" href="/toko/transaksi">Kembali</a></li>
              <li class="nav-item dropdown"><a class="nav-link nav-link-big dropdown-toggle" data-bs-toggle="dropdown" href="#"><?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?></a>
                <ul class="dropdown-menu dropdown-menu-end">
                <?php if ($role==='owner'): ?>
                  <li><a class="dropdown-item" href="/toko/user">User</a></li>
                <?php endif; ?>
                  <li><a class="dropdown-item" href="/toko/user/logout">Logout</a></li>
                </ul>
              </li>
            </ul>
          </nav>
        </div>
      </div>
      <br>
      <div class="card p-3 mb-4 shadow-sm">
        <h5>Tambah Item</h5>
        <div class="items-labels">
          <div class="col-select">Pilih Barang</div>
          <div class="col-price">Harga</div>
          <div class="col-qty">Jumlah</div>
          <div class="col-sub">Sub Total</div>
          <div style="width:100px"></div>
        </div>
        <div id="itemsContainer"></div>
        <div class="d-flex gap-2 mt-3">
          <button id="btnAddRow" class="btn btn-outline-primary">+ Tambah Baris</button>
          <button id="btnPrepareCheckout" class="btn btn-success">Checkout</button>
        </div>
      </div>
      <div id="checkoutCard" class="card p-3 mb-4 shadow-sm" style="display:none">
        <h5>CHECKOUT</h5>
        <form id="checkoutForm" method="post" action="/toko/transaksi/add">
          <table class="table table-striped table-hover mb-0 text-center align-middle border-secondary table-container table-borderless">
            <thead class="table-primary">
              <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Sub Total</th>
              </tr>
            </thead>
            <tbody id="checkoutBody"></tbody>
          </table>
          <div class="d-flex justify-content-between mb-2">
            <div>Total barang: <span id="totalBarang">0</span></div>
            <div class="h5">Total: Rp <span id="totalHarga">0</span></div>
          </div>
          <div id="hiddenInputs"></div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Selesaikan Pembayaran</button>
            <button type="button" id="btnCancelCheckout" class="btn btn-secondary">Batal</button>
          </div>
        </form>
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

  <script>const barangList = <?= json_encode($barangList) ?>;</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function(){
      function createRow(){
        const row=document.createElement('div');
        row.className='d-flex item-row mb-2';
        const dropdown=document.createElement('div');
        dropdown.className='dropdown dropdown-search';
        dropdown.innerHTML=`<input type="text" class="form-control dropdown-toggle" placeholder="Ketik nama barang..." data-bs-toggle="dropdown" autocomplete="off"><ul class="dropdown-menu dropdown-menu-search"></ul>`;
        const input=dropdown.querySelector('input');
        const menu=dropdown.querySelector('ul');
        function render(f=''){
          menu.innerHTML='';
          barangList.filter(b=>b.nama.toLowerCase().includes(f.toLowerCase())).forEach(b=>{
            const li=document.createElement('li');
            li.innerHTML = `<a class="dropdown-item" href="#">${b.nama} (Rp ${Number(b.harga).toLocaleString('id-ID')}) — Stok: ${b.stok}</a>`;
            li.onclick=e=>{
              e.preventDefault();
              input.value=b.nama;
              input.dataset.id=b.id;
              input.dataset.harga=b.harga;
              price.value=Number(b.harga).toLocaleString('id-ID');
              compute();
            };
            menu.appendChild(li);
          });
        }
        input.oninput=()=>render(input.value);
        input.onfocus=()=>render('');
        const price=document.createElement('input');
        price.className='form-control small-input';
        price.readOnly=true;
        const qty=document.createElement('input');
        qty.type='number';
        qty.value=1;
        qty.min=1;
        qty.step=1; 
        qty.className='form-control small-input';
        const sub=document.createElement('input');
        sub.className='form-control small-input';
        sub.readOnly=true;
        function compute(){
          const harga = Number(input.dataset.harga || 0);
          const jumlah = Math.max(1, Number(qty.value || 1));
          qty.value = jumlah;
          sub.value = Number(harga * jumlah).toLocaleString('id-ID');
        }
        qty.oninput = () => {
          if (qty.value < 1 || qty.value === '') {
            qty.value = 1;
          }
          compute();
        };
        const del=document.createElement('button');
        del.className='btn btn-outline-danger';
        del.textContent='Hapus';
        del.onclick=()=>row.remove();
        row.append(dropdown,price,qty,sub,del);
        return row;
      }
      const container=document.getElementById('itemsContainer');
      container.appendChild(createRow());
      document.getElementById('btnAddRow').onclick=e=>{e.preventDefault();
      container.appendChild(createRow());
    };
    const btnCheckout=document.getElementById('btnPrepareCheckout');
    btnCheckout.onclick = e => {
      e.preventDefault();
      if (!validateStockBeforeCheckout()) {
        return; // batal checkout
      }
      prepareCheckout();
    };
    function validateStockBeforeCheckout() {
      const rows = [...container.querySelectorAll('.item-row')];
      let hasInsufficientStock = false;
      rows.forEach(r => {
        const inputBarang = r.querySelector('input[type=text]');
        if (!inputBarang.dataset.id) return;
        const idBarang = Number(inputBarang.dataset.id);
        const qtyInput = r.querySelector('input[type=number]');
        const qty = Number(qtyInput.value);
        const barang = barangList.find(b => Number(b.id) === idBarang);
        if (!barang) return;
        const stok = Number(barang.stok);
        if (qty > stok) {
          hasInsufficientStock = true;
          qtyInput.value = stok;
          qtyInput.dispatchEvent(new Event('input'));
        }
      });
      if (hasInsufficientStock) {
        alert('Stok di beberapa barang tidak cukup!');
        return false;
      }
      return true;
    }
    function prepareCheckout(){
      const rows=[...container.querySelectorAll('.item-row')];
      const body=document.getElementById('checkoutBody');
      const hidden=document.getElementById('hiddenInputs');
      body.innerHTML='';
      hidden.innerHTML='';
      let total=0,qtySum=0;
      rows.forEach(r=>{
        const input=r.querySelector('input[type=text]');
        if(!input.dataset.id) return;
        const harga=Number(input.dataset.harga);
        const q=Number(r.querySelector('input[type=number]').value);
        const sub=harga*q;
        total+=sub;
        qtySum+=q;
        body.insertAdjacentHTML('beforeend',`<tr><td>${input.dataset.id}</td><td>${input.value}</td><td>Rp ${harga.toLocaleString('id-ID')}</td><td>${q}</td><td>Rp ${sub.toLocaleString('id-ID')}</td></tr>`);
        hidden.insertAdjacentHTML('beforeend',`<input type=hidden name="id_barang[]" value="${input.dataset.id}"><input type=hidden name="jlh[]" value="${q}"><input type=hidden name="harga_satuan[]" value="${harga}">`);
      });
      if(!body.children.length){
        alert('Belum ada item');
        return;
      }
      document.getElementById('totalHarga').textContent=total.toLocaleString('id-ID');
      document.getElementById('totalBarang').textContent=qtySum;
      document.getElementById('checkoutCard').style.display='block';
      document.getElementById('checkoutCard').scrollIntoView({behavior:'smooth'});
    }
    document.getElementById('btnCancelCheckout').onclick=()=>document.getElementById('checkoutCard').style.display='none';
    })();
  </script>
</body>
</html>