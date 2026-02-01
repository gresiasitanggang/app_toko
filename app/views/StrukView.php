<?php

function fmtRp($n){ return 'Rp ' . number_format((float)$n,0,',','.'); }
$date = $trans['tgl'] ?? date('Y-m-d H:i:s');
$id = $trans['id_transaksi'] ?? '';
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Struk Transaksi <?= htmlspecialchars($trans['id_transaksi']) ?></title>
  <link rel="stylesheet" href="/toko/assets/css/style.css">
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color:#000; }
    .receipt { width:320px; max-width:320px; margin: 0 auto; }
    .center { text-align:center; }
    .sep { border-top: 1px dashed #000; margin:8px 0; }
    .row { display:flex; justify-content:space-between; }
    .item { margin-bottom:6px; }
    .small { font-size:11px; color:#333; }
    .total { font-weight:700; margin-top:8px; display:flex; justify-content:space-between; }
  </style>
</head>
<body>
  <div class="receipt">
    <div class="center"><strong>TOKO GRESIA</strong></div>
    <div class="center small"><?= htmlspecialchars($date) ?></div>
    <div class="sep"></div>

    <?php foreach ($details as $d): 
      $name = $d['nama'] ?? ('ID:' . ($d['id_barang'] ?? ''));
      $harga = (float)($d['harga_satuan'] ?? 0);
      $jlh = (int)($d['jlh'] ?? 0);
      $sub = $d['sub_total'] ?? ($harga * $jlh);
    ?>
      <div class="item">
        <div><?= htmlspecialchars($name) ?></div>
        <div class="small row">
          <div><?= $jlh ?> x <?= fmtRp($harga) ?></div>
          <div><?= fmtRp($sub) ?></div>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="sep"></div>

    <div class="total">
      <div>Total Harga:</div>
      <div><?= fmtRp($trans['total_harga'] ?? 0) ?></div>
    </div>
    <div class="total">
      <div>Total Barang:</div>
      <div><?= (int)($trans['total_barang'] ?? 0) ?></div>
    </div>

    <div class="sep"></div>
    <div class="center">TERIMA KASIH</div>
  </div>
</body>
</html>
