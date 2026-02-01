<?php
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /toko/login');
    exit;
}

$role = $_SESSION['role'] ?? '';

$trans = $trans ?? null;
$details = $details ?? [];
$barangList = $barangList ?? [];
$id_trans = $trans['id_transaksi'] ?? null;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Transaksi <?= htmlspecialchars($id_trans) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/toko/assets/css/style.css">

  <style>
    .item-row {gap:.5rem; align-items:center;}
    .small-input {max-width:140px;}
    .dropdown-search{position:relative;width:100%;min-width:240px}
    .dropdown-menu-search{max-height:240px;overflow-y:auto;width:100%}
  </style>
</head>
<body>
<main>
<div class="container-fluid mt-2 px-4">
<div class="card shadow-sm mb-3 card-header-compact" style="background-color:#EDF1FF;color:navy;">
  <div class="d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
      <a href="/toko/transaksi"><img src="/toko/assets/img/logo.ico" class="logo-img"></a>
      <h1 class="fw-bold fs-2 mb-0">EDIT TRANSAKSI ID <?= htmlspecialchars($id_trans) ?></h1>
    </div>
    <nav>
      <ul class="nav">
        <li class="nav-item"><a class="nav-link nav-link-big" href="/toko/transaksi">Kembali</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-big dropdown-toggle" data-bs-toggle="dropdown" href="#">
            <?= htmlspecialchars(ucfirst(str_replace('_',' ',$role))) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php if ($role === 'owner'): ?>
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
  <h5>Ubah Item Transaksi</h5>
  <div id="itemsContainer"></div>

  <div class="d-flex gap-2 mt-3">
    <button id="btnAddRow" class="btn btn-outline-primary">+ Tambah Baris</button>
    <button id="btnPrepareCheckout" class="btn btn-success">Perbarui & Checkout</button>
    <a href="/toko/transaksi" class="btn btn-secondary">Batal</a>
  </div>
</div>
<div id="checkoutCard" class="card p-3 mb-4 shadow-sm" style="display:none">
  <h5>CHECKOUT (Update)</h5>
  <form method="post" action="/toko/transaksi/edit/<?= urlencode($id_trans) ?>">
    <table class="table table-striped table-hover mb-0 text-center align-middle border-secondary table-borderless table-container">
      <thead class="table-primary">
        <tr>
          <th>ID</th><th>Nama</th><th>Harga</th><th>Jumlah</th><th>Sub Total</th>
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
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
        </div>
      </div>
    </section>
  </footer>

<script>
const barangList = <?= json_encode($barangList) ?>;
const existingDetails = <?= json_encode($details) ?>;
const previousQtyMap = {};
existingDetails.forEach(d => previousQtyMap[d.id_barang] = d.jlh);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
(function(){

const container = document.getElementById('itemsContainer');

function createRow(pref=null){
  const row = document.createElement('div');
  row.className = 'd-flex item-row mb-2';

  const dropdown = document.createElement('div');
  dropdown.className = 'dropdown dropdown-search';
  dropdown.innerHTML = `
    <input type="text" class="form-control dropdown-toggle" placeholder="Ketik nama barang..." data-bs-toggle="dropdown">
    <ul class="dropdown-menu dropdown-menu-search"></ul>
  `;
  const input = dropdown.querySelector('input');
  const menu = dropdown.querySelector('ul');

  function render(filter=''){
    menu.innerHTML='';
    barangList.filter(b=>b.nama.toLowerCase().includes(filter.toLowerCase()))
    .forEach(b=>{
      const li=document.createElement('li');
      li.innerHTML=`<a class="dropdown-item" href="#">
        ${b.nama} (Rp ${Number(b.harga).toLocaleString('id-ID')}) — Stok: ${b.stok}
      </a>`;
      li.onclick=e=>{
        e.preventDefault();
        input.value=b.nama;
        input.dataset.id=b.id;
        input.dataset.harga=b.harga;
        input.dataset.stok=b.stok;
        compute();
      };
      menu.appendChild(li);
    });
  }

  input.oninput=()=>render(input.value);
  input.onfocus=()=>render('');

  const price=document.createElement('input');
  price.className='form-control small-input'; price.readOnly=true;

  const qty=document.createElement('input');
  qty.type='number'; qty.min=1; qty.value=1;
  qty.className='form-control small-input';

  const sub=document.createElement('input');
  sub.className='form-control small-input'; sub.readOnly=true;

  function compute(){
    const harga=Number(input.dataset.harga||0);
    const j=Math.max(1,Number(qty.value||1));
    qty.value=j;
    price.value=harga.toLocaleString('id-ID');
    sub.value=(harga*j).toLocaleString('id-ID');
  }
  qty.oninput=compute;

  const del=document.createElement('button');
  del.className='btn btn-outline-danger';
  del.textContent='Hapus';
  del.onclick=()=>row.remove();

  row.append(dropdown,price,qty,sub,del);

  if(pref){
    const b=barangList.find(x=>x.id==pref.id_barang);
    if(b){
      input.value=b.nama;
      input.dataset.id=b.id;
      input.dataset.harga=b.harga;
      input.dataset.stok=b.stok;
      qty.value=pref.jlh;
      compute();
    }
  }

  return row;
}
function validateStockBeforeUpdate() {
  const rows = [...container.querySelectorAll('.item-row')];
  let hasProblem = false;

  rows.forEach(r => {
    const input = r.querySelector('input[type=text]');
    const qtyInput = r.querySelector('input[type=number]');
    if (!input.dataset.id) return;

    const idBarang = Number(input.dataset.id);
    const stokSekarang = Number(input.dataset.stok || 0);
    const qtyLama = previousQtyMap[idBarang] || 0;

    const maxQty = stokSekarang + qtyLama;
    let qtyBaru = Number(qtyInput.value);

    if (qtyBaru < 1) qtyBaru = 1;

    if (qtyBaru > maxQty) {
      hasProblem = true;
      qtyInput.value = maxQty;
      qtyInput.dispatchEvent(new Event('input'));
    }
  });

  if (hasProblem) {
    alert('Stok di beberapa barang tidak mencukupi dan telah disesuaikan.');
    return false;
  }
  return true;
}


existingDetails.forEach(d=>container.appendChild(createRow(d)));
document.getElementById('btnAddRow').onclick=e=>{
  e.preventDefault();
  container.appendChild(createRow());
};

document.getElementById('btnPrepareCheckout').onclick = e=>{
  e.preventDefault();
  if (!validateStockBeforeUpdate()) return;
  prepareCheckout();
};


function prepareCheckout(){
  const rows=[...container.querySelectorAll('.item-row')];
  const body=document.getElementById('checkoutBody');
  const hidden=document.getElementById('hiddenInputs');
  body.innerHTML=''; hidden.innerHTML='';
  let total=0, qtySum=0;

  rows.forEach(r=>{
    const input=r.querySelector('input[type=text]');
    if(!input.dataset.id) return;
    const harga=Number(input.dataset.harga);
    const q=Number(r.querySelector('input[type=number]').value);
    const sub=harga*q;
    total+=sub; qtySum+=q;

    body.insertAdjacentHTML('beforeend',
      `<tr><td>${input.dataset.id}</td><td>${input.value}</td>
      <td>Rp ${harga.toLocaleString('id-ID')}</td>
      <td>${q}</td><td>Rp ${sub.toLocaleString('id-ID')}</td></tr>`);

    hidden.insertAdjacentHTML('beforeend',
      `<input type="hidden" name="id_barang[]" value="${input.dataset.id}">
       <input type="hidden" name="jlh[]" value="${q}">
       <input type="hidden" name="harga_satuan[]" value="${harga}">`);
  });

  if(!body.children.length){alert('Tidak ada item');return;}

  document.getElementById('totalHarga').textContent=total.toLocaleString('id-ID');
  document.getElementById('totalBarang').textContent=qtySum;
  document.getElementById('checkoutCard').style.display='block';
}

document.getElementById('btnCancelCheckout').onclick=()=>{
  document.getElementById('checkoutCard').style.display='none';
};

})();
</script>
</body>
</html>
