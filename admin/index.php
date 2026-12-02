<?php
$adminTitle = 'Dashboard — USGallery';
$topbarTitle = 'Dashboard';
require_once __DIR__ . '/_layout.php';

$totalProduk = (int)$pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$totalTransaksi = (int)$pdo->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();
$totalPendapatan = (float)$pdo->query("SELECT COALESCE(SUM(total_transaksi), 0) FROM transaksi")->fetchColumn();

$pendapatanHariIni = (float)$pdo->query("
    SELECT COALESCE(SUM(total_transaksi), 0)
    FROM transaksi
    WHERE DATE(tanggal_transaksi) = CURDATE()
")->fetchColumn();

$pendapatanBulanIni = (float)$pdo->query("
    SELECT COALESCE(SUM(total_transaksi), 0)
    FROM transaksi
    WHERE YEAR(tanggal_transaksi) = YEAR(CURDATE())
      AND MONTH(tanggal_transaksi) = MONTH(CURDATE())
")->fetchColumn();

$hasDetProdCol = false;
$hasProdProdCol = false;
try {
    $hasDetProdCol = (bool)$pdo->query("SHOW COLUMNS FROM detail_transaksi LIKE 'harga_produksi'")->fetch();
    $hasProdProdCol = (bool)$pdo->query("SHOW COLUMNS FROM produk LIKE 'harga_produksi'")->fetch();
} catch (Throwable $e) {
    $hasDetProdCol = false;
    $hasProdProdCol = false;
}

if ($hasDetProdCol && $hasProdProdCol) {
    $marginExpr = "COALESCE(SUM((dt.harga - CASE WHEN dt.harga_produksi > 0 THEN dt.harga_produksi ELSE COALESCE(p.harga_produksi, 0) END) * dt.jumlah), 0)";
} elseif ($hasProdProdCol) {
    $marginExpr = "COALESCE(SUM((dt.harga - COALESCE(p.harga_produksi, 0)) * dt.jumlah), 0)";
} else {
    $marginExpr = "0";
}

$totalMargin = (float)$pdo->query("
    SELECT {$marginExpr}
    FROM detail_transaksi dt
    LEFT JOIN produk p ON dt.id_produk = p.id_produk
")->fetchColumn();

$chartLabels = [];
$mapSales7Hari = [];
$mapMargin7Hari = [];

for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-{$i} days"));
    $chartLabels[] = date('d M', strtotime($tgl));
    $mapSales7Hari[$tgl] = 0.0;
    $mapMargin7Hari[$tgl] = 0.0;
}

$stmt7 = $pdo->query("
    SELECT DATE(tanggal_transaksi) AS tgl, COALESCE(SUM(total_transaksi), 0) AS total
    FROM transaksi
    WHERE DATE(tanggal_transaksi) >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(tanggal_transaksi)
");
foreach ($stmt7->fetchAll() as $r7) {
    $t = (string)$r7['tgl'];
    if (isset($mapSales7Hari[$t])) {
        $mapSales7Hari[$t] = (float)$r7['total'];
    }
}

$stmtM7 = $pdo->query("
    SELECT DATE(t.tanggal_transaksi) AS tgl, {$marginExpr} AS margin_total
    FROM detail_transaksi dt
    INNER JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
    LEFT JOIN produk p ON dt.id_produk = p.id_produk
    WHERE DATE(t.tanggal_transaksi) >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(t.tanggal_transaksi)
");
foreach ($stmtM7->fetchAll() as $rm7) {
    $t = (string)$rm7['tgl'];
    if (isset($mapMargin7Hari[$t])) {
        $mapMargin7Hari[$t] = (float)$rm7['margin_total'];
    }
}

$chartSalesTotals = array_values($mapSales7Hari);
$chartMarginTotals = array_values($mapMargin7Hari);

$produkTerlaris = $pdo->query("
    SELECT p.nama_produk, p.gambar, COALESCE(SUM(dt.jumlah), 0) AS terjual
    FROM detail_transaksi dt
    INNER JOIN produk p ON dt.id_produk = p.id_produk
    GROUP BY p.id_produk, p.nama_produk, p.gambar
    ORDER BY terjual DESC, p.id_produk ASC
    LIMIT 5
")->fetchAll();
?>

<style>
  .kpi-label {
    font-size: 0.92rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }
  .kpi-value {
    font-size: 2.1rem;
    font-weight: 800;
    line-height: 1.2;
  }
  .kpi-value-money {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1.25;
  }
  .kpi-hero-card {
    background: linear-gradient(135deg, #0f5132 0%, #198754 68%, #eab308 155%);
    color: #ffffff;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 10px 24px rgba(20, 108, 67, 0.16);
  }
  .section-card-title {
    font-size: 1.25rem;
    font-weight: 700;
  }
  .top-prod-thumb {
    width: 60px;
    height: 60px;
    flex-shrink: 0;
    background: #ffffff;
    border: 1px solid var(--unusa-border);
    border-radius: 12px;
    padding: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .top-prod-thumb img {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
  }
  .margin-header-spaced {
    margin-bottom: 24px;
    padding-bottom: 12px;
    border-bottom: 1px solid #edf3ee;
  }
</style>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <div class="admin-card p-4 h-100">
      <div class="kpi-label mb-2" style="color: var(--unusa-muted);">Total Produk</div>
      <div class="kpi-value text-unusa"><?= $totalProduk ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-4 h-100">
      <div class="kpi-label mb-2" style="color: var(--unusa-muted);">Total Transaksi</div>
      <div class="kpi-value text-dark"><?= $totalTransaksi ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-hero-card h-100">
      <div class="kpi-label mb-2" style="color: #fef08a;">Total Pendapatan</div>
      <div class="kpi-value-money"><?= e(rp($totalPendapatan)) ?></div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="admin-card p-4 h-100" style="border-top: 4px solid #146c43;">
      <div class="kpi-label mb-2" style="color: var(--unusa-muted);">Pendapatan Hari Ini</div>
      <div class="kpi-value-money text-unusa"><?= e(rp($pendapatanHariIni)) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-4 h-100" style="border-top: 4px solid #eab308;">
      <div class="kpi-label mb-2" style="color: var(--unusa-muted);">Pendapatan Bulan Ini</div>
      <div class="kpi-value-money text-dark"><?= e(rp($pendapatanBulanIni)) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-4 h-100" style="border-top: 4px solid #198754;">
      <div class="kpi-label mb-2" style="color: var(--unusa-muted);">Total Margin Keuntungan</div>
      <div class="kpi-value-money text-unusa"><?= e(rp($totalMargin)) ?></div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div class="admin-card p-4 h-100">
      <h2 class="section-card-title mb-4">Grafik Penjualan 7 Hari Terakhir</h2>
      <div style="position: relative; min-height: 270px;">
        <canvas id="salesChart7Days"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="admin-card p-4 h-100">
      <h2 class="section-card-title mb-3">Produk Terlaris</h2>
      <?php if (empty($produkTerlaris)): ?>
        <p class="text-muted mb-0" style="font-size: 1rem;">Belum ada data penjualan produk.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($produkTerlaris as $idx => $pt): ?>
            <?php
              $imgFile = !empty($pt['gambar']) ? basename((string)$pt['gambar']) : '';
              $hasImg = $imgFile !== '' && is_file(__DIR__ . '/../uploads/' . $imgFile);
            ?>
            <div class="d-flex align-items-center justify-content-between gap-2 pb-2 <?= $idx < count($produkTerlaris) - 1 ? 'border-bottom' : '' ?>">
              <div class="d-flex align-items-center gap-3 min-w-0">
                <span class="fw-bold text-muted" style="font-size: 0.95rem;"><?= $idx + 1 ?>.</span>
                <div class="top-prod-thumb">
                  <?php if ($hasImg): ?>
                    <img src="../uploads/<?= e($imgFile) ?>" alt="<?= e($pt['nama_produk']) ?>">
                  <?php else: ?>
                    <span class="small fw-bold text-unusa">USG</span>
                  <?php endif; ?>
                </div>
                <span class="fw-semibold text-truncate" style="font-size: 1rem;"><?= e($pt['nama_produk']) ?></span>
              </div>
              <span class="pill flex-shrink-0"><?= (int)$pt['terjual'] ?> pcs</span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="admin-card p-4">
  <div class="margin-header-spaced">
    <h2 class="section-card-title mb-0">Grafik Margin Keuntungan 7 Hari Terakhir</h2>
  </div>
  <div class="pt-2" style="position: relative; min-height: 270px;">
    <canvas id="marginChart7Days"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  (function () {
    if (typeof Chart === 'undefined') return;
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.font.size = 13;

    const labels = <?= json_encode($chartLabels) ?>;

    const salesCanvas = document.getElementById('salesChart7Days');
    if (salesCanvas) {
      const ctx = salesCanvas.getContext('2d');
      const gradSales = ctx.createLinearGradient(0, 0, 0, 270);
      gradSales.addColorStop(0, 'rgba(20, 108, 67, 0.88)');
      gradSales.addColorStop(1, 'rgba(234, 179, 8, 0.55)');

      new Chart(salesCanvas, {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Penjualan (Rp)',
            data: <?= json_encode($chartSalesTotals) ?>,
            backgroundColor: gradSales,
            borderColor: '#0f5132',
            borderWidth: 1,
            borderRadius: 8
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function (val) {
                  return 'Rp ' + Number(val).toLocaleString('id-ID');
                }
              }
            }
          }
        }
      });
    }

    const marginCanvas = document.getElementById('marginChart7Days');
    if (marginCanvas) {
      new Chart(marginCanvas, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Margin Keuntungan (Rp)',
            data: <?= json_encode($chartMarginTotals) ?>,
            borderColor: '#ca8a04',
            backgroundColor: 'rgba(250, 204, 21, 0.22)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.35,
            pointRadius: 4,
            pointBackgroundColor: '#146c43',
            pointBorderColor: '#facc15',
            pointBorderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function (val) {
                  return 'Rp ' + Number(val).toLocaleString('id-ID');
                }
              }
            }
          }
        }
      });
    }
  })();
</script>

<?php require_once __DIR__ . '/_footer.php'; ?>