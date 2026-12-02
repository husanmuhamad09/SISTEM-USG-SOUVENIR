<?php
require_once __DIR__ . '/../config.php';
need_admin();

$statusOptions = [
    'Menunggu Pembayaran',
    'Diproses',
    'Siap Diambil',
    'Sudah Diambil',
    'Dibatalkan'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = trim((string)($_POST['act'] ?? ''));

    if ($act === 'update_status') {
        $idTrx = isset($_POST['id_transaksi']) ? (int)$_POST['id_transaksi'] : 0;
        $statusBaru = trim((string)($_POST['status'] ?? ''));

        if ($idTrx <= 0 || !in_array($statusBaru, $statusOptions, true)) {
            flash('Status pesanan tidak valid.');
            header('Location: kelola_pesanan.php');
            exit;
        }

        $pdo->beginTransaction();
        try {
            $stCur = $pdo->prepare("SELECT status FROM transaksi WHERE id_transaksi = :id LIMIT 1 FOR UPDATE");
            $stCur->execute([':id' => $idTrx]);
            $rowCur = $stCur->fetch();

            if (!$rowCur) {
                throw new RuntimeException('Data pesanan tidak ditemukan.');
            }

            $statusLama = (string)$rowCur['status'];

            if ($statusLama !== 'Dibatalkan' && $statusBaru === 'Dibatalkan') {
                $stItems = $pdo->prepare("SELECT id_produk, jumlah FROM detail_transaksi WHERE id_transaksi = :id");
                $stItems->execute([':id' => $idTrx]);
                $stRestock = $pdo->prepare("UPDATE produk SET stok = stok + :qty WHERE id_produk = :pid");
                foreach ($stItems->fetchAll() as $it) {
                    $stRestock->execute([
                        ':qty' => (int)$it['jumlah'],
                        ':pid' => (int)$it['id_produk']
                    ]);
                }
            } elseif ($statusLama === 'Dibatalkan' && $statusBaru !== 'Dibatalkan') {
                $stItems = $pdo->prepare("SELECT id_produk, jumlah FROM detail_transaksi WHERE id_transaksi = :id");
                $stItems->execute([':id' => $idTrx]);
                $stDeduct = $pdo->prepare("
                    UPDATE produk
                    SET stok = stok - :qty
                    WHERE id_produk = :pid AND stok >= :qty_cek
                ");
                foreach ($stItems->fetchAll() as $it) {
                    $qtyNeed = (int)$it['jumlah'];
                    $stDeduct->execute([
                        ':qty'     => $qtyNeed,
                        ':pid'     => (int)$it['id_produk'],
                        ':qty_cek' => $qtyNeed
                    ]);
                    if ($stDeduct->rowCount() === 0) {
                        throw new RuntimeException('Stok produk tidak mencukupi untuk mengaktifkan kembali pesanan.');
                    }
                }
            }

            $stUpd = $pdo->prepare("UPDATE transaksi SET status = :st WHERE id_transaksi = :id");
            $stUpd->execute([
                ':st' => $statusBaru,
                ':id' => $idTrx
            ]);

            $pdo->commit();
            flash('Status pesanan berhasil diperbarui menjadi "' . $statusBaru . '".');
        } catch (Throwable $e) {
            $pdo->rollBack();
            $msg = $e instanceof RuntimeException ? $e->getMessage() : 'Gagal memperbarui status pesanan.';
            flash($msg);
        }

        header('Location: kelola_pesanan.php');
        exit;
    }
}

$adminTitle = 'Kelola Pesanan — USGallery';
$topbarTitle = 'Kelola Pesanan';
require_once __DIR__ . '/_layout.php';

$qOrder = trim((string)($_GET['q'] ?? ''));
$fStatus = trim((string)($_GET['status'] ?? ''));
$fSumber = trim((string)($_GET['sumber'] ?? ''));

$sql = "
    SELECT
        t.id_transaksi,
        t.kode,
        t.tanggal_transaksi,
        t.total_transaksi,
        t.status,
        t.sumber,
        pl.nama_pelanggan,
        pl.no_telepon,
        pl.alamat
    FROM transaksi t
    LEFT JOIN pelanggan pl ON t.id_pelanggan = pl.id_pelanggan
    WHERE 1=1
";
$params = [];

if ($fStatus !== '' && in_array($fStatus, $statusOptions, true)) {
    $sql .= " AND t.status = :status";
    $params[':status'] = $fStatus;
}

if ($fSumber !== '' && in_array($fSumber, ['Admin', 'Web'], true)) {
    $sql .= " AND t.sumber = :sumber";
    $params[':sumber'] = $fSumber;
}

if ($qOrder !== '') {
    $sql .= " AND (
        t.kode LIKE :q
        OR pl.nama_pelanggan LIKE :q
        OR pl.no_telepon LIKE :q
        OR pl.alamat LIKE :q
    )";
    $params[':q'] = '%' . $qOrder . '%';
}

$sql .= " ORDER BY t.id_transaksi DESC";
$stOrders = $pdo->prepare($sql);
$stOrders->execute($params);
$orders = $stOrders->fetchAll();

$itemsByTrx = [];
if (!empty($orders)) {
    $trxIds = array_map(fn($o) => (int)$o['id_transaksi'], $orders);
    $placeholders = implode(',', array_fill(0, count($trxIds), '?'));
    $stDet = $pdo->prepare("
        SELECT dt.id_transaksi, dt.jumlah, p.nama_produk
        FROM detail_transaksi dt
        LEFT JOIN produk p ON dt.id_produk = p.id_produk
        WHERE dt.id_transaksi IN ($placeholders)
        ORDER BY dt.id_detail ASC
    ");
    $stDet->execute($trxIds);
    foreach ($stDet->fetchAll() as $d) {
        $tid = (int)$d['id_transaksi'];
        $namaP = (string)($d['nama_produk'] ?? 'Produk');
        $jmlP = (int)$d['jumlah'];
        $itemsByTrx[$tid][] = $namaP . ' (' . $jmlP . ')';
    }
}
?>

<div class="admin-card p-4">
  <form method="get" action="kelola_pesanan.php" class="row g-2 mb-4">
    <div class="col-md-4">
      <input type="text" name="q" value="<?= e($qOrder) ?>" class="form-control form-control-sm"
             placeholder="Cari kode pesanan, pemesan, no. telp, alamat...">
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select form-select-sm">
        <option value="">Semua Status</option>
        <?php foreach ($statusOptions as $stOpt): ?>
          <option value="<?= e($stOpt) ?>" <?= $fStatus === $stOpt ? 'selected' : '' ?>>
            <?= e($stOpt) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="sumber" class="form-select form-select-sm">
        <option value="">Semua Sumber</option>
        <option value="Admin" <?= $fSumber === 'Admin' ? 'selected' : '' ?>>Admin</option>
        <option value="Web" <?= $fSumber === 'Web' ? 'selected' : '' ?>>Web</option>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-sm btn-unusa-grad w-100 rounded-3">Filter</button>
      <?php if ($qOrder !== '' || $fStatus !== '' || $fSumber !== ''): ?>
        <a href="kelola_pesanan.php" class="btn btn-sm btn-outline-secondary rounded-3">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="tbl">
      <thead>
        <tr>
          <th>Kode Pesanan</th>
          <th>Pemesan</th>
          <th>Item</th>
          <th>Total</th>
          <th>Sumber</th>
          <th>Status &amp; Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr>
            <td colspan="6" class="text-center text-muted py-4">Belum ada data pesanan.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($orders as $ord): ?>
            <?php
              $tid = (int)$ord['id_transaksi'];
              $kode = (string)$ord['kode'];
              $listItem = $itemsByTrx[$tid] ?? [];
              $totalQtyItem = 0;
              foreach ($listItem as $lbl) {
                  if (preg_match('/\((\d+)\)$/', $lbl, $m)) {
                      $totalQtyItem += (int)$m[1];
                  }
              }
            ?>
            <tr>
              <td style="min-width: 155px;">
                <div class="fw-bold text-unusa"><?= e($kode) ?></div>
                <div class="text-muted small"><?= e((string)$ord['tanggal_transaksi']) ?></div>
                <a href="../lacak.php?kode=<?= urlencode($kode) ?>" target="_blank"
                   class="small text-decoration-none">Lihat Lacak</a>
              </td>
              <td style="min-width: 175px;">
                <div class="fw-bold"><?= e((string)($ord['nama_pelanggan'] ?? '-')) ?></div>
                <div class="text-muted small"><?= e((string)($ord['no_telepon'] ?? '-')) ?></div>
                <div class="text-muted small"><?= e((string)($ord['alamat'] ?? '-')) ?></div>
              </td>
              <td style="min-width: 220px;">
                <div class="fw-bold"><?= $totalQtyItem ?> pcs</div>
                <div class="text-muted small"><?= e(implode(', ', $listItem)) ?></div>
              </td>
              <td class="fw-bold" style="white-space: nowrap;">
                <?= e(rp((float)$ord['total_transaksi'])) ?>
              </td>
              <td>
                <span class="pill"><?= e((string)($ord['sumber'] ?? 'Admin')) ?></span>
              </td>
              <td style="min-width: 230px;">
                <form method="post" action="kelola_pesanan.php" class="d-flex align-items-center gap-2 m-0">
                  <input type="hidden" name="act" value="update_status">
                  <input type="hidden" name="id_transaksi" value="<?= $tid ?>">
                  <select name="status" class="form-select form-select-sm">
                    <?php foreach ($statusOptions as $stOpt): ?>
                      <option value="<?= e($stOpt) ?>" <?= (string)$ord['status'] === $stOpt ? 'selected' : '' ?>>
                        <?= e($stOpt) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="btn btn-sm btn-unusa-grad rounded-3 px-3 flex-shrink-0">
                    Simpan
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/_footer.php'; ?>