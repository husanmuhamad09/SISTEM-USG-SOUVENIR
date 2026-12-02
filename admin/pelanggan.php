<?php
$adminTitle = 'Data Pelanggan — USGallery Admin';
$topbarTitle = 'Data Pelanggan';
require_once __DIR__ . '/_layout.php';

$qPel = trim($_GET['q'] ?? '');

$sql = "
    SELECT pl.*,
           COUNT(t.id_transaksi) AS jumlah_transaksi,
           COALESCE(SUM(t.total_transaksi), 0) AS total_belanja,
           MAX(t.tanggal_transaksi) AS transaksi_terakhir
    FROM pelanggan pl
    LEFT JOIN transaksi t ON pl.id_pelanggan = t.id_pelanggan
    WHERE 1=1
";
$params = [];

if ($qPel !== '') {
    $sql .= " AND (pl.nama_pelanggan LIKE :q OR pl.no_telepon LIKE :q OR pl.alamat LIKE :q)";
    $params[':q'] = '%' . $qPel . '%';
}

$sql .= " GROUP BY pl.id_pelanggan ORDER BY pl.id_pelanggan DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pelangganList = $stmt->fetchAll();
?>

<div class="admin-card p-4 mb-4">
  <form method="get" action="pelanggan.php" class="row g-2 align-items-center">
    <div class="col-md-6 col-lg-7">
      <input type="text" name="q" value="<?= e($qPel) ?>" class="form-control"
             placeholder="Cari nama pelanggan, no. telepon/WA, atau alamat...">
    </div>
    <div class="col-sm-6 col-md-3 col-lg-2 d-flex gap-2">
      <button type="submit" class="btn btn-unusa-grad w-100 rounded-pill px-3">Cari</button>
      <?php if ($qPel !== ''): ?>
        <a href="pelanggan.php" class="btn btn-outline-secondary rounded-pill px-3">Reset</a>
      <?php endif; ?>
    </div>
    <div class="col-sm-6 col-md-3 col-lg-3 text-sm-end">
      <a href="kelola_pesanan.php" class="btn btn-unusa-outline rounded-pill px-3 fw-semibold w-100 w-sm-auto">
        Lihat Kelola Pesanan
      </a>
    </div>
  </form>
</div>

<div class="admin-card p-4">
  <div class="table-responsive">
    <table class="tbl">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Pelanggan</th>
          <th>No. Telepon / WA</th>
          <th>Alamat</th>
          <th>Transaksi</th>
          <th>Total Belanja</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pelangganList)): ?>
          <tr>
            <td colspan="6" class="text-center text-muted py-4">Belum ada data pelanggan tercatat.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($pelangganList as $pl): ?>
            <tr>
              <td><?= (int)$pl['id_pelanggan'] ?></td>
              <td class="fw-bold"><?= e($pl['nama_pelanggan'] ?? '-') ?></td>
              <td><?= e($pl['no_telepon'] ?: '-') ?></td>
              <td class="small text-muted"><?= e($pl['alamat'] ?: '-') ?></td>
              <td><span class="pill"><?= (int)($pl['jumlah_transaksi'] ?? 0) ?>x</span></td>
              <td class="fw-bold text-unusa"><?= e(rp((float)($pl['total_belanja'] ?? 0))) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/_footer.php'; ?>