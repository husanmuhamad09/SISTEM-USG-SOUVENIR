<?php
require_once __DIR__ . '/../config.php';
need_admin();

$hasProdCol = false;
$hasDetProdCol = false;
try {
    $hasProdCol = (bool)$pdo->query("SHOW COLUMNS FROM produk LIKE 'harga_produksi'")->fetch();
    $hasDetProdCol = (bool)$pdo->query("SHOW COLUMNS FROM detail_transaksi LIKE 'harga_produksi'")->fetch();
} catch (Throwable $e) {
    $hasProdCol = false;
    $hasDetProdCol = false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    if ($act === 'add_cat') {
        $namaCat = trim((string)($_POST['nama_kategori'] ?? ''));
        if ($namaCat === '') {
            flash('Nama kategori tidak boleh kosong.');
        } else {
            $cek = $pdo->prepare("SELECT COUNT(*) FROM kategori WHERE LOWER(nama_kategori) = LOWER(:n)");
            $cek->execute([':n' => $namaCat]);
            if ((int)$cek->fetchColumn() > 0) {
                flash('Kategori tersebut sudah ada.');
            } else {
                $ins = $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (:n)");
                $ins->execute([':n' => $namaCat]);
                flash('Kategori baru berhasil ditambahkan.');
            }
        }
        header('Location: produk.php');
        exit;
    }

    if ($act === 'add' || $act === 'edit') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $nama = trim((string)($_POST['nama_produk'] ?? ''));
        $idKat = isset($_POST['id_kategori']) && $_POST['id_kategori'] !== '' ? (int)$_POST['id_kategori'] : null;
        $hargaProd = max(0.0, (float)($_POST['harga_produksi'] ?? 0));
        $hargaJual = max(0.0, (float)($_POST['harga'] ?? 0));
        $stok = max(0, (int)($_POST['stok'] ?? 0));
        $desk = trim((string)($_POST['deskripsi'] ?? ''));

        if ($nama === '') {
            flash('Nama produk wajib diisi.');
            header('Location: produk.php');
            exit;
        }

        $oldImg = '';
        if ($act === 'edit' && $id > 0) {
            $stOld = $pdo->prepare("SELECT gambar FROM produk WHERE id_produk = :id LIMIT 1");
            $stOld->execute([':id' => $id]);
            $oldImg = (string)($stOld->fetchColumn() ?? '');
        }

        $gambarNama = $oldImg;
        if (!empty($_FILES['gambar']['name']) && is_uploaded_file($_FILES['gambar']['tmp_name'])) {
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo((string)$_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $size = (int)($_FILES['gambar']['size'] ?? 0);

            if (!in_array($ext, $allowedExt, true)) {
                flash('Format gambar harus JPG, PNG, WEBP, atau GIF.');
                header('Location: produk.php');
                exit;
            }
            if ($size > 3 * 1024 * 1024) {
                flash('Ukuran gambar maksimal 3 MB.');
                header('Location: produk.php');
                exit;
            }

            $uploadDir = __DIR__ . '/../uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $newFile = 'prod_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest = $uploadDir . '/' . $newFile;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $dest)) {
                $gambarNama = $newFile;
                if ($oldImg !== '' && $oldImg !== $newFile) {
                    $oldPath = $uploadDir . '/' . basename($oldImg);
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
            }
        }

        if ($act === 'add') {
            if ($hasProdCol) {
                $sql = "INSERT INTO produk (id_kategori, nama_produk, harga_produksi, harga, stok, deskripsi, gambar)
                        VALUES (:kat, :nama, :hprod, :harga, :stok, :desk, :gbr)";
                $params = [
                    ':kat'   => $idKat,
                    ':nama'  => $nama,
                    ':hprod' => $hargaProd,
                    ':harga' => $hargaJual,
                    ':stok'  => $stok,
                    ':desk'  => $desk,
                    ':gbr'   => $gambarNama
                ];
            } else {
                $sql = "INSERT INTO produk (id_kategori, nama_produk, harga, stok, deskripsi, gambar)
                        VALUES (:kat, :nama, :harga, :stok, :desk, :gbr)";
                $params = [
                    ':kat'   => $idKat,
                    ':nama'  => $nama,
                    ':harga' => $hargaJual,
                    ':stok'  => $stok,
                    ':desk'  => $desk,
                    ':gbr'   => $gambarNama
                ];
            }
            $pdo->prepare($sql)->execute($params);
            flash('Produk baru berhasil ditambahkan.');
        } else {
            if ($hasProdCol) {
                $sql = "UPDATE produk
                        SET id_kategori = :kat,
                            nama_produk = :nama,
                            harga_produksi = :hprod,
                            harga = :harga,
                            stok = :stok,
                            deskripsi = :desk,
                            gambar = :gbr
                        WHERE id_produk = :id";
                $params = [
                    ':kat'   => $idKat,
                    ':nama'  => $nama,
                    ':hprod' => $hargaProd,
                    ':harga' => $hargaJual,
                    ':stok'  => $stok,
                    ':desk'  => $desk,
                    ':gbr'   => $gambarNama,
                    ':id'    => $id
                ];
            } else {
                $sql = "UPDATE produk
                        SET id_kategori = :kat,
                            nama_produk = :nama,
                            harga = :harga,
                            stok = :stok,
                            deskripsi = :desk,
                            gambar = :gbr
                        WHERE id_produk = :id";
                $params = [
                    ':kat'   => $idKat,
                    ':nama'  => $nama,
                    ':harga' => $hargaJual,
                    ':stok'  => $stok,
                    ':desk'  => $desk,
                    ':gbr'   => $gambarNama,
                    ':id'    => $id
                ];
            }
            $pdo->prepare($sql)->execute($params);
            flash('Data produk berhasil diperbarui.');
        }

        header('Location: produk.php');
        exit;
    }

    if ($act === 'del') {
        $idDel = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($idDel > 0) {
            $cekTrx = $pdo->prepare("SELECT COUNT(*) FROM detail_transaksi WHERE id_produk = :id");
            $cekTrx->execute([':id' => $idDel]);
            if ((int)$cekTrx->fetchColumn() > 0) {
                flash('Produk tidak dapat dihapus karena sudah tercatat pada riwayat transaksi.');
            } else {
                $stGbr = $pdo->prepare("SELECT gambar FROM produk WHERE id_produk = :id LIMIT 1");
                $stGbr->execute([':id' => $idDel]);
                $gbrDel = (string)($stGbr->fetchColumn() ?? '');

                $pdo->prepare("DELETE FROM produk WHERE id_produk = :id")->execute([':id' => $idDel]);

                if ($gbrDel !== '') {
                    $pathDel = __DIR__ . '/../uploads/' . basename($gbrDel);
                    if (is_file($pathDel)) {
                        @unlink($pathDel);
                    }
                }
                flash('Produk berhasil dihapus.');
            }
        }
        header('Location: produk.php');
        exit;
    }
}

$adminTitle = 'Data Produk — USGallery';
$topbarTitle = 'Data Produk';
require_once __DIR__ . '/_layout.php';

$kategoriList = $pdo->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC")->fetchAll();
$qProd = trim((string)($_GET['q'] ?? ''));
$katFilter = isset($_GET['kategori']) && $_GET['kategori'] !== '' ? (int)$_GET['kategori'] : 0;

$sqlList = "
    SELECT p.*, k.nama_kategori
    FROM produk p
    LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
    WHERE 1=1
";
$paramsList = [];
if ($katFilter > 0) {
    $sqlList .= " AND p.id_kategori = :kat";
    $paramsList[':kat'] = $katFilter;
}
if ($qProd !== '') {
    $sqlList .= " AND (p.nama_produk LIKE :q OR k.nama_kategori LIKE :q)";
    $paramsList[':q'] = '%' . $qProd . '%';
}
$sqlList .= " ORDER BY p.id_produk DESC";
$stList = $pdo->prepare($sqlList);
$stList->execute($paramsList);
$daftarProduk = $stList->fetchAll();
?>

<style>
  .prod-table-img {
    width: 64px;
    height: 64px;
    background: #ffffff;
    border: 1px solid var(--unusa-border);
    border-radius: 10px;
    padding: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .prod-table-img img {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
  }
</style>

<div class="admin-card p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h2 class="h5 fw-bold mb-0">Daftar Data Barang (<?= count($daftarProduk) ?>)</h2>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <button type="button" class="btn btn-unusa-outline rounded-pill px-3"
              data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
        + Tambah Kategori
      </button>
      <button type="button" class="btn btn-unusa-grad rounded-pill px-4"
              data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
        + Tambah Produk
      </button>
    </div>
  </div>

  <form method="get" action="produk.php" class="row g-2 mb-4">
    <div class="col-md-4">
      <select name="kategori" class="form-select form-select-sm">
        <option value="">Semua Kategori</option>
        <?php foreach ($kategoriList as $kat): ?>
          <option value="<?= (int)$kat['id_kategori'] ?>" <?= $katFilter === (int)$kat['id_kategori'] ? 'selected' : '' ?>>
            <?= e($kat['nama_kategori']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-5">
      <input type="text" name="q" value="<?= e($qProd) ?>" class="form-control form-control-sm"
             placeholder="Cari nama produk atau kategori...">
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-sm btn-unusa-grad w-100 rounded-3">Filter</button>
      <?php if ($qProd !== '' || $katFilter > 0): ?>
        <a href="produk.php" class="btn btn-sm btn-outline-secondary rounded-3">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="tbl">
      <thead>
        <tr>
          <th>ID</th>
          <th>Gambar</th>
          <th>Nama Produk</th>
          <th>Produksi / Jual</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($daftarProduk)): ?>
          <tr>
            <td colspan="6" class="text-center text-muted py-4">Belum ada data produk.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($daftarProduk as $row): ?>
            <?php
              $pid = (int)$row['id_produk'];
              $imgFile = !empty($row['gambar']) ? basename((string)$row['gambar']) : '';
              $hasImg = $imgFile !== '' && is_file(__DIR__ . '/../uploads/' . $imgFile);
              $hProd = $hasProdCol ? (float)($row['harga_produksi'] ?? 0) : 0.0;
              $hJual = (float)($row['harga'] ?? 0);
              $marginUnit = $hJual - $hProd;
            ?>
            <tr>
              <td><?= $pid ?></td>
              <td>
                <div class="prod-table-img">
                  <?php if ($hasImg): ?>
                    <img src="../uploads/<?= e($imgFile) ?>" alt="<?= e($row['nama_produk']) ?>">
                  <?php else: ?>
                    <span class="small fw-bold text-unusa">USG</span>
                  <?php endif; ?>
                </div>
              </td>
              <td>
                <div class="fw-bold"><?= e($row['nama_produk']) ?></div>
                <div class="text-muted small"><?= e($row['nama_kategori'] ?? 'Tanpa Kategori') ?></div>
              </td>
              <td class="small">
                <div>Prod: <?= e(rp($hProd)) ?></div>
                <div class="fw-bold text-unusa">Jual: <?= e(rp($hJual)) ?></div>
                <div class="text-muted">Margin: <?= e(rp($marginUnit)) ?>/pcs</div>
              </td>
              <td>
                <span class="pill"><?= (int)$row['stok'] ?></span>
              </td>
              <td>
                <div class="d-flex flex-wrap gap-2">
                  <button type="button"
                          class="btn btn-sm btn-unusa-outline rounded-pill px-3 btn-edit-produk"
                          data-bs-toggle="modal"
                          data-bs-target="#modalEditProduk"
                          data-id="<?= $pid ?>"
                          data-nama="<?= e($row['nama_produk']) ?>"
                          data-kategori="<?= (int)($row['id_kategori'] ?? 0) ?>"
                          data-hprod="<?= e((string)$hProd) ?>"
                          data-harga="<?= e((string)$hJual) ?>"
                          data-stok="<?= (int)$row['stok'] ?>"
                          data-deskripsi="<?= e((string)($row['deskripsi'] ?? '')) ?>">
                    Edit
                  </button>

                  <form method="post" action="produk.php" class="m-0"
                        onsubmit="return confirm('Hapus produk ini?');">
                    <input type="hidden" name="act" value="del">
                    <input type="hidden" name="id" value="<?= $pid ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                      Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Pop-up Tambah Produk -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-bottom">
        <h5 class="modal-title fw-bold text-unusa">Tambah Produk Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="post" action="produk.php" enctype="multipart/form-data">
        <div class="modal-body p-4">
          <input type="hidden" name="act" value="add">

          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
            <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Black Tumbler" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="id_kategori" class="form-select">
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($kategoriList as $kat): ?>
                <option value="<?= (int)$kat['id_kategori'] ?>"><?= e($kat['nama_kategori']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold">Harga Produksi</label>
              <input type="number" step="0.01" min="0" name="harga_produksi" value="0" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Harga Jual (Rp)</label>
              <input type="number" step="0.01" min="0" name="harga" value="0" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Jumlah Stok</label>
              <input type="number" min="0" name="stok" value="10" class="form-control" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Gambar Produk</label>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,.gif" class="form-control">
            <div class="form-text">Format JPG, PNG, WEBP, atau GIF (maks. 3 MB).</div>
          </div>

          <div class="mb-0">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control"
                      placeholder="Spesifikasi bahan, ukuran, atau info custom souvenir..."></textarea>
          </div>
        </div>
        <div class="modal-footer border-top px-4 py-3">
          <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-unusa-grad rounded-pill px-4">Simpan Produk Baru</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Pop-up Tambah Kategori -->
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-bottom">
        <h5 class="modal-title fw-bold text-unusa">Tambah Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="post" action="produk.php">
        <div class="modal-body p-4">
          <input type="hidden" name="act" value="add_cat">
          <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
          <input type="text" name="nama_kategori" class="form-control"
                 placeholder="Nama kategori baru..." required>
        </div>
        <div class="modal-footer border-top px-4 py-3">
          <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-unusa-grad rounded-pill px-4">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Pop-up Edit Produk -->
<div class="modal fade" id="modalEditProduk" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-bottom">
        <h5 class="modal-title fw-bold text-unusa">Edit Data Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="post" action="produk.php" enctype="multipart/form-data">
        <div class="modal-body p-4">
          <input type="hidden" name="act" value="edit">
          <input type="hidden" name="id" id="edit_id_produk" value="">

          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
            <input type="text" name="nama_produk" id="edit_nama_produk" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="id_kategori" id="edit_id_kategori" class="form-select">
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($kategoriList as $kat): ?>
                <option value="<?= (int)$kat['id_kategori'] ?>"><?= e($kat['nama_kategori']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold">Harga Produksi</label>
              <input type="number" step="0.01" min="0" name="harga_produksi" id="edit_harga_produksi" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Harga Jual (Rp)</label>
              <input type="number" step="0.01" min="0" name="harga" id="edit_harga" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Jumlah Stok</label>
              <input type="number" min="0" name="stok" id="edit_stok" class="form-control" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Ganti Gambar Produk (Opsional)</label>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,.gif" class="form-control">
            <div class="form-text">Kosongkan jika tidak ingin mengganti gambar saat ini.</div>
          </div>

          <div class="mb-0">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="form-control"></textarea>
          </div>
        </div>
        <div class="modal-footer border-top px-4 py-3">
          <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-unusa-grad rounded-pill px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
    document.querySelectorAll('.btn-edit-produk').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('edit_id_produk').value = btn.getAttribute('data-id') || '';
        document.getElementById('edit_nama_produk').value = btn.getAttribute('data-nama') || '';
        document.getElementById('edit_id_kategori').value = btn.getAttribute('data-kategori') || '';
        document.getElementById('edit_harga_produksi').value = btn.getAttribute('data-hprod') || '0';
        document.getElementById('edit_harga').value = btn.getAttribute('data-harga') || '0';
        document.getElementById('edit_stok').value = btn.getAttribute('data-stok') || '0';
        document.getElementById('edit_deskripsi').value = btn.getAttribute('data-deskripsi') || '';
      });
    });
  })();
</script>

<?php require_once __DIR__ . '/_footer.php'; ?>