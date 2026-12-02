<?php
$pageTitle = 'Katalog Produk — USGallery UNUSA';
require_once __DIR__ . '/includes/layout.php';

$idKategori = isset($_GET['kategori']) && $_GET['kategori'] !== '' ? (int)$_GET['kategori'] : 0;
$q = trim($_GET['q'] ?? '');

$activeKategori = null;
foreach ($kategoriList as $kat) {
    if ((int)$kat['id_kategori'] === $idKategori) {
        $activeKategori = $kat;
        break;
    }
}

$sql = "SELECT p.*, k.nama_kategori
        FROM produk p
        LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
        WHERE LOWER(TRIM(COALESCE(k.nama_kategori, ''))) != 'custom'";
$params = [];

if ($idKategori > 0 && $activeKategori !== null) {
    $sql .= " AND p.id_kategori = :id_kategori";
    $params[':id_kategori'] = $idKategori;
} elseif ($idKategori > 0 && $activeKategori === null) {
    $sql .= " AND 1 = 0";
}

if ($q !== '') {
    $sql .= " AND (p.nama_produk LIKE :q OR p.deskripsi LIKE :q OR k.nama_kategori LIKE :q)";
    $params[':q'] = '%' . $q . '%';
}

$sql .= " ORDER BY p.id_produk ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produkList = $stmt->fetchAll();

$headingTitle = $activeKategori ? $activeKategori['nama_kategori'] : 'Semua Produk';
?>

<style>
  .product-img-stage {
    position: relative;
    height: 224px;
    overflow: hidden;
    border-radius: 15px 15px 0 0;
    background:
      radial-gradient(circle at 50% 42%, rgba(255, 255, 255, 0.98) 0%, rgba(235, 246, 239, 0.92) 72%, rgba(247, 240, 214, 0.85) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 14px 16px;
  }

  .product-img-stage img {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 8px;
    filter: drop-shadow(0 8px 14px rgba(14, 79, 49, 0.12));
    transition: transform 0.28s ease;
  }

  .product-card:hover .product-img-stage img {
    transform: scale(1.04);
  }

  .product-cat-badge {
    z-index: 2;
    box-shadow: 0 3px 10px rgba(14, 79, 49, 0.18);
  }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
  <div>
    <h1 class="h3 fw-bold mb-1"><?= e($headingTitle) ?></h1>
  </div>
</div>

<?php if (empty($produkList)): ?>
  <div class="alert alert-secondary rounded-3">
    Produk tidak ditemukan. Coba pilih kategori lain atau reset kata kunci pencarian.
  </div>
<?php else: ?>
  <div class="row g-4">
    <?php foreach ($produkList as $p): ?>
      <?php
        $imgPath = !empty($p['gambar']) ? 'uploads/' . ltrim($p['gambar'], '/') : '';
        $hasImg = $imgPath !== '' && file_exists(__DIR__ . '/' . $imgPath);
      ?>
      <div class="col-md-4">
        <div class="card product-card h-100 shadow-sm">
          <div class="product-img-stage border-bottom">
            <?php if ($hasImg): ?>
              <img src="<?= e($imgPath) ?>" alt="<?= e($p['nama_produk']) ?>">
            <?php else: ?>
              <div class="text-center px-3">
                <div class="fw-bold text-secondary small"><?= e($p['nama_kategori'] ?? 'USGallery') ?></div>
                <div class="text-muted small">Gambar belum diunggah</div>
              </div>
            <?php endif; ?>
          </div>
          <div class="card-body d-flex flex-column">
            <h2 class="h6 fw-bold mb-1"><?= e($p['nama_produk']) ?></h2>
            <p class="text-muted small flex-grow-1"><?= e($p['deskripsi'] ?? '') ?></p>
            <div class="fw-bold text-success fs-6 mb-3">
              <?= (float)$p['harga'] > 0 ? e(rp($p['harga'])) : 'Harga via Konsultasi WA' ?>
            </div>
            <div class="d-flex gap-2">
              <a href="detail.php?id=<?= (int)$p['id_produk'] ?>" class="btn btn-sm btn-outline-usg w-50 rounded-pill">Detail</a>
              <form action="keranjang.php" method="post" class="w-50 m-0">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>">
                <input type="hidden" name="qty" value="1">
                <button type="submit" class="btn btn-sm btn-usg w-100 rounded-pill">+ Keranjang</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>