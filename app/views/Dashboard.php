<?php

require_once __DIR__ . '/../../config/database.php';

$role = $_SESSION['role'] ?? '';
$logged = isset($_SESSION['user_id']);

$counts = $counts ?? ['barang'=>0,'barang_masuk'=>0,'transaksi'=>0,'user'=>0];
$transactions = $transactions ?? []; 

function toYmd($d) {
    if ($d instanceof DateTimeInterface) return $d->format('Y-m-d');

    $ts = strtotime($d);
    if ($ts === false) return '';
    return date('Y-m-d', $ts);
}

$days = [];
$start = new DateTimeImmutable('today -6 days');
for ($i = 0; $i < 7; $i++) {
    $days[] = $start->modify("+{$i} days")->format('Y-m-d');
}

$txMap = [];
if (!empty($transactions) && is_array($transactions)) {
    foreach ($transactions as $t) {

        $d = isset($t['date']) ? toYmd($t['date']) : '';
        if ($d === '') continue;

        if (!isset($txMap[$d])) {
            $txMap[$d] = ['date' => $d, 'count' => 0, 'total' => 0.0];
        }
        $txMap[$d]['count'] += isset($t['count']) ? (int)$t['count'] : 0;
        $txMap[$d]['total'] += isset($t['total']) ? (float)$t['total'] : 0.0;
    }
}

$finalTx = [];
foreach ($days as $d) {
    if (isset($txMap[$d])) {
        $finalTx[] = $txMap[$d];
    } else {
        $finalTx[] = ['date' => $d, 'count' => 0, 'total' => 0.0];
    }
}

$tx_json = json_encode($finalTx, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP);
?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard</title>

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
                <a href="<?= $logged ? '/toko/dashboard' : '/toko/login' ?>">
                  <img src="/toko/assets/img/logo.ico" class="logo-img" alt="Logo">
                </a>
                <div class="text-center">
                  <h1 class="fw-bold mb-0 fs-2" style="letter-spacing:.4px;">DASHBOARD</h1>
                </div>
              </div>

              <nav>
                <ul class="nav align-items-center">
                  <li class="nav-item me-2">
                    <a class="nav-link nav-link-big" href="/toko/barang">Barang</a>
                  </li>
                  <li class="nav-item me-2">
                    <a class="nav-link nav-link-big" href="/toko/barang_masuk">Barang Masuk</a>
                  </li>
                  <li class="nav-item me-2">
                    <a class="nav-link nav-link-big" href="/toko/transaksi">Transaksi</a>
                  </li>

                  <li class="nav-item dropdown">
                    <?php if ($logged): ?>
                      <button class="btn nav-link nav-link-big dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" type="button">
                        <?= htmlspecialchars(ucfirst(str_replace('_',' ',$role ?: 'user'))) ?>
                      </button>

                      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <?php if ($role === 'owner'): ?>
                          <li><a class="dropdown-item" href="/toko/user">User</a></li>
                        <?php endif; ?>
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
        <div class="dashboard-cards">
          <div class="card text-bg-info mb-3" style="min-width: 15rem;" onclick="location.href='/toko/barang'">
            <div class="card-header">Barang</div>
            <div class="card-body">
              <h1 class="card-title"><?= (int)$counts['barang'] ?></h1>
              <p class="card-text">Jumlah Item</p>
            </div>
          </div>
          <div class="card text-bg-warning mb-3" style="min-width: 15rem;" onclick="location.href='/toko/barang_masuk'">
            <div class="card-header">Barang Masuk</div>
            <div class="card-body">
              <h1 class="card-title"><?= (int)$counts['barang_masuk'] ?></h1>
              <p class="card-text">Riwayat Barang Masuk</p>
            </div>    
          </div>
          <?php if ($role === 'owner'): ?>
          <div class="card text-bg-success mb-3" style="min-width: 15rem;" onclick="location.href='/toko/user'">
            <div class="card-header">User</div>
            <div class="card-body">
              <h1 class="card-title"><?= (int)$counts['user'] ?></h1>
              <p class="card-text">Role</p>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
        <div class="chart-card card shadow-sm p-3">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div>
                <h5 class="mb-0">Transaksi (7 hari terakhir)</h5>
                <div class="text-muted small">Klik titik untuk detail. Hover untuk melihat jumlah.</div>
              </div>
              <div class="text-end">
                <div class="h5 mb-0"><?= (int)$counts['transaksi'] ?> transaksi</div>
              </div>
            </div>

            <div style="position:relative">
              <div id="chartContainer" style="width:100%; height:320px;"></div>
              <div id="chartTooltip" class="chart-tooltip"></div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      (function(){
        const transactions = <?= $tx_json ?>;
        const dates = transactions.map(t => t.date || '');
        const counts = transactions.map(t => Number(t.count || 0));
        const totals = transactions.map(t => Number(t.total || 0));

        const width = 900, height = 260;
        const padding = { top: 20, right: 24, bottom: 40, left: 44 };
        const maxCount = Math.max(...counts, 1);

        function sx(i){
          if (dates.length <= 1) return padding.left + (width - padding.left - padding.right)/2;
          return padding.left + (i / (dates.length - 1)) * (width - padding.left - padding.right);
        }
        function sy(v){
          const innerH = height - padding.top - padding.bottom;
          return padding.top + innerH - (v / maxCount) * innerH;
        }

        const container = document.getElementById('chartContainer');
        const tooltip = document.getElementById('chartTooltip');
        if (!container) return;

        const svgNS = "http://www.w3.org/2000/svg";
        const svg = document.createElementNS(svgNS,'svg');
        svg.setAttribute('viewBox', `0 0 ${width} ${height}`);
        svg.setAttribute('preserveAspectRatio','xMidYMid meet');
        svg.style.width = "100%";
        svg.style.height = "320px";
        container.appendChild(svg);

        const axisX = document.createElementNS(svgNS,'line');
        axisX.setAttribute('x1', padding.left);
        axisX.setAttribute('y1', height - padding.bottom);
        axisX.setAttribute('x2', width - padding.right);
        axisX.setAttribute('y2', height - padding.bottom);
        axisX.setAttribute('stroke', '#e5e7eb');
        axisX.setAttribute('stroke-width', '1');
        svg.appendChild(axisX);

        const axisY = document.createElementNS(svgNS,'line');
        axisY.setAttribute('x1', padding.left);
        axisY.setAttribute('y1', padding.top);
        axisY.setAttribute('x2', padding.left);
        axisY.setAttribute('y2', height - padding.bottom);
        axisY.setAttribute('stroke', '#e5e7eb');
        axisY.setAttribute('stroke-width', '1');
        svg.appendChild(axisY);

        const ticks = 4;
        for (let ti = 0; ti <= ticks; ti++) {
          const yVal = Math.round(maxCount * (ti / ticks));
          const yPos = sy(yVal);
          const tline = document.createElementNS(svgNS,'line');
          tline.setAttribute('x1', padding.left);
          tline.setAttribute('x2', width - padding.right);
          tline.setAttribute('y1', yPos);
          tline.setAttribute('y2', yPos);
          tline.setAttribute('stroke', '#f3f4f6');
          tline.setAttribute('stroke-width', '1');
          svg.appendChild(tline);

          const tlabel = document.createElementNS(svgNS,'text');
          tlabel.setAttribute('x', padding.left - 8);
          tlabel.setAttribute('y', yPos + 4);
          tlabel.setAttribute('text-anchor', 'end');
          tlabel.setAttribute('font-size', '10');
          tlabel.setAttribute('fill', '#6b7280');
          tlabel.textContent = yVal;
          svg.appendChild(tlabel);
        }

        const points = [];
        for (let i = 0; i < counts.length; i++) {
          points.push(`${sx(i)},${sy(counts[i])}`);
        }
        const poly = document.createElementNS(svgNS,'polyline');
        poly.setAttribute('points', points.join(' '));
        poly.setAttribute('fill', 'none');
        poly.setAttribute('stroke', '#0c3a76');
        poly.setAttribute('stroke-width', '2.5');
        svg.appendChild(poly);

        if (points.length) {
          const areaPath = document.createElementNS(svgNS,'path');
          const areaD = `M ${points[0]} L ${points.slice(1).join(' ')} L ${width - padding.right} ${height - padding.bottom} L ${padding.left} ${height - padding.bottom} Z`;
          areaPath.setAttribute('d', areaD);
          areaPath.setAttribute('fill', 'rgba(12,58,118,0.06)');
          areaPath.setAttribute('stroke', 'none');
          svg.appendChild(areaPath);
        }

        for (let i = 0; i < counts.length; i++) {
          const cx = sx(i);
          const cy = sy(counts[i]);

          const circle = document.createElementNS(svgNS,'circle');
          circle.setAttribute('cx', cx);
          circle.setAttribute('cy', cy);
          circle.setAttribute('r', 5);
          circle.setAttribute('fill', '#0c3a76');
          circle.setAttribute('stroke', '#fff');
          circle.setAttribute('stroke-width', '1');
          circle.style.cursor = 'pointer';

          (function(i){
            circle.addEventListener('mouseenter', function(e){
              tooltip.style.display = 'block';
              const date = transactions[i].date || '';
              tooltip.innerHTML = `<strong>${date}</strong><br/>Transaksi: ${transactions[i].count ?? 0}<br/>Total: Rp ${Number(transactions[i].total ?? 0).toLocaleString('id-ID')}`;
            });
            circle.addEventListener('mousemove', function(e){
              const rect = container.getBoundingClientRect();
              tooltip.style.left = (e.clientX - rect.left + 12) + 'px';
              tooltip.style.top = (e.clientY - rect.top + 12) + 'px';
            });
            circle.addEventListener('mouseleave', function(){
              tooltip.style.display = 'none';
            });
            circle.addEventListener('click', function(){
              alert(`Tanggal: ${transactions[i].date}\nTransaksi: ${transactions[i].count}\nTotal: Rp ${Number(transactions[i].total).toLocaleString('id-ID')}`);
            });
          })(i);

          svg.appendChild(circle);
        }

        for (let i = 0; i < dates.length; i++) {
          const txt = document.createElementNS(svgNS,'text');
          txt.setAttribute('x', sx(i));
          txt.setAttribute('y', height - 8);
          txt.setAttribute('text-anchor', 'middle');
          txt.setAttribute('font-size', '10');
          txt.setAttribute('fill', '#6b7280');
          txt.textContent = (dates[i] || '').slice(5); 
          svg.appendChild(txt);
        }
      })();
    </script>
  </body>
</html>
