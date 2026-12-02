<?php
$pageTitle = 'USGallery — UNUSA Souvenir Gallery';
require_once __DIR__ . '/includes/layout.php';

$bestSeller = $pdo->query("
    SELECT p.*, k.nama_kategori
    FROM produk p
    LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
    ORDER BY p.id_produk ASC
    LIMIT 3
")->fetchAll();

$langkahPemesanan = [
    [
        'no' => '01',
        'judul' => 'Pilih Produk & Keranjang',
        'deskripsi' => 'Jelajahi katalog souvenir UNUSA, cek detail dan stok produk, lalu masukkan pilihan ke keranjang.',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>'
    ],
    [
        'no' => '02',
        'judul' => 'Checkout Otomatis via WA',
        'deskripsi' => 'Centang item pesanan, isi data diri, lalu kirim rincian pesanan otomatis ke WhatsApp admin USGallery.',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>'
    ],
    [
        'no' => '03',
        'judul' => 'Konfirmasi & Lacak Pesanan',
        'deskripsi' => 'Simpan kode pesanan unik Anda lalu pantau proses status pesanan secara berkala di menu Lacak Pesanan.',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
    ]
];

$faqList = [
    [
        'q' => '1. Berapa minimal pemesanan (MOQ)?',
        'a' => 'Untuk produk katalog reguler bisa dipesan mulai satuan, sedangkan untuk pesanan custom atau jumlah besar dapat disesuaikan dengan kebutuhan acara.'
    ],
    [
        'q' => '2. Apakah bisa custom desain dan logo kampus?',
        'a' => 'Bisa. Anda dapat memilih kategori Custom atau mencantumkan catatan desain/logo saat melakukan pemesanan melalui WhatsApp.'
    ],
    [
        'q' => '3. Bagaimana alur pemesanan produk?',
        'a' => 'Pilih produk atau masukkan ke keranjang, periksa detail pesanan, lalu klik tombol pemesanan WhatsApp agar pesan otomatis tersusun untuk dikonfirmasi pihak USGallery.'
    ],
    [
        'q' => '4. Metode pembayaran apa saja yang tersedia?',
        'a' => 'Pembayaran dan konfirmasi detail transaksi dikoordinasikan langsung bersama pihak USGallery setelah pesanan dikirim via WhatsApp.'
    ],
    [
        'q' => '5. Bagaimana cara pengiriman atau pengambilan pesanan?',
        'a' => 'Pesanan dapat diambil langsung maupun dikirim sesuai kesepakatan saat konfirmasi, dan statusnya dapat dipantau melalui menu Lacak Pesanan.'
    ]
];
?>

<style>
  
.hero-usg-banner {
    position: relative;
    overflow: hidden;
    background:
        linear-gradient(
            110deg,
            rgba(7, 83, 51, 0.94) 0%,
            rgba(7, 83, 51, 0.82) 55%,
            rgba(7, 83, 51, 0.65) 100%
        ),
        url('assets/bg-unusa.jpg') center/cover no-repeat;
}

.hero-badge-usg {
    background: #f5c542;
    color: #075333;
    border: 1px solid #f5c542;
    font-weight: 700;
}

.hero-usg-banner h1 {
    color: #ffffff;
    font-size: clamp(2rem, 3.5vw, 2.8rem);
    font-weight: 800;
    line-height: 1.2;
}

.hero-usg-banner p {
    color: #ffffff;
    line-height: 1.7;
}

.hero-usg-banner .btn-success {
    background: #087747;
    border: 1px solid #f5c542;
    color: #ffffff;
    transition: 0.3s ease;
}

.hero-usg-banner .btn-success:hover {
    background: #f5c542;
    color: #075333;
    transform: translateY(-2px);
}

/* LOGO UNUSA SOUVENIR GALLERY */

.hero-showcase-card {
    width: 125%;
    max-width: 560px;
    margin: auto;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    border-radius: 0 !important;
}

.hero-showcase-card::before,
.hero-showcase-card::after {
    display: none !important;
}

.hero-logo-image {
    display: block;
    width: 100%;
    max-width: 420px;
    height: auto;
    object-fit: contain;
    border-radius: 18px;
    transform: scale(1);
}

@media (max-width: 767px) {
    .hero-showcase-card {
        max-width: 100%;
    }

    .hero-logo-image {
        max-width: 300px;
    }
}


/* Aksen dekoratif */
.hero-showcase-card::before {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border: 1px solid rgba(245, 197, 66, 0.18);
    border-radius: 50%;
    top: -100px;
    right: -55px;
}

.hero-showcase-card::after {
    content: "";
    position: absolute;
    width: 120px;
    height: 120px;
    border: 1px solid rgba(245, 197, 66, 0.12);
    border-radius: 50%;
    bottom: -85px;
    left: -40px;
}

/* Label Official Merchandise */
.hero-showcase-card > .fw-semibold.text-uppercase {
    position: relative;
    z-index: 1;

    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 12px;
    font-weight: 800 !important;
    letter-spacing: 2.5px !important;
    color: #f5c542 !important;
}

/* Tulisan USGallery */
.hero-brand-gradient {
    position: relative;
    z-index: 1;

    background: none !important;
    color: #fff3cf !important;
    -webkit-text-fill-color: #fff3cf;

    font-family: 'Poppins', sans-serif;
    font-size: clamp(32px, 3.5vw, 43px) !important;
    font-weight: 500 !important;
    letter-spacing: 2px !important;
}

/* Garis dekorasi emas */
.hero-accent-line {
    position: relative;
    z-index: 1;

    width: 65px;
    height: 4px;
    border-radius: 50px;

    margin: 15px auto 0;
    background: #f5c542;
}

/* Responsive HP */
@media (max-width: 767px) {
    .hero-showcase-card {
        max-width: 100%;
        padding: 30px 18px !important;
        border-radius: 20px !important;
    }

    .hero-brand-gradient {
        font-size: 30px !important;
    }
}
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

  .step-guide-card {
    border: 1px solid #e3e9e5;
    border-radius: 16px;
    background: #fff;
    transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    position: relative;
  }

  .step-guide-card:hover {
    transform: translateY(-4px);
    border-color: #b8d8c6;
    box-shadow: 0 12px 24px rgba(20, 108, 67, 0.1) !important;
  }

  .step-icon-box {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: var(--usg-green-soft);
    color: var(--usg-green-dark);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .step-number-badge {
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 0.6px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #f1f6f3;
    color: var(--usg-green-dark);
  }

/* =================================
   HERO SECTION - AESTHETIC STYLE
================================= */

.hero-usg-banner {
    position: relative;
    overflow: hidden;
    border-radius: 22px !important;
    padding: 55px 48px !important;
}

/* Badge */
.hero-badge-usg {
    background: rgba(245, 197, 66, 0.15);
    color: #ffda72;
    border: 1px solid rgba(245, 197, 66, 0.65);
    padding: 9px 17px !important;
    font-size: 11px;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    border-radius: 50px;
}

/* Judul */
.hero-heading {
    font-family: 'Poppins', sans-serif;
    font-size: clamp(34px, 4vw, 53px);
    font-weight: 700;
    line-height: 1.22;
    letter-spacing: -2px;
    color: #ffffff;
    max-width: 760px;
    margin: 12px 0 20px;
}

/* Highlight kuning */
.hero-highlight {
    display: block;
    color: #f5c542;
    position: relative;
    width: fit-content;
}

/* Garis dekoratif */
.hero-highlight::after {
    content: "";
    display: block;
    width: 75px;
    height: 4px;
    background: #f5c542;
    border-radius: 20px;
    margin-top: 9px;
}

/* Deskripsi */
.hero-description {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 15px;
    line-height: 1.9;
    font-weight: 400;
    color: rgba(255,255,255,0.88);
    max-width: 650px;
    margin-bottom: 26px;
}

.hero-description strong {
    color: #ffffff;
    font-weight: 800;
}

.hero-description span {
    display: block;
    color: #ffffff;
    font-size: 13px;
    font-style: italic;
    margin-top: 5px;
}

/* Tombol */
.hero-usg-banner .btn-success {
    background: #f5c542;
    color: #075333;
    border: 1px solid #f5c542;
    padding: 13px 27px !important;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 800;
    box-shadow: 0 7px 20px rgba(0,0,0,0.15);
    transition: 0.3s ease;
}

.hero-usg-banner .btn-success:hover {
    background: #ffffff;
    color: #075333;
    border-color: #ffffff;
    transform: translateY(-3px);
}

/* Responsive HP */
@media (max-width: 767px) {
    .hero-usg-banner {
        padding: 30px 22px !important;
        border-radius: 18px !important;
    }

    .hero-heading {
        font-size: 32px;
        letter-spacing: -1.2px;
    }

    .hero-description {
        font-size: 13px;
    }
}


/* ===== BEST SELLER SECTION ===== */

.best-seller-heading {
    margin-bottom: 18px;
}

.best-seller-decoration {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 9px;
}

.best-seller-crown {
    width: 27px;
    height: 27px;
    color: #176b45;
    flex-shrink: 0;
}

.best-seller-line {
    width: 85px;
    height: 2px;
    background: #176b45;
    border-radius: 20px;
    transform: translateY(3px);
    
}

.best-seller-title {
    font-size: 28px;
    font-weight: 800;
    color: #176b45;
    letter-spacing: -0.6px;
    margin-bottom: 4px;
}

.best-seller-title span {
    color: #176b45;
}

.best-seller-description {
    color: #68736d;
    font-size: 14px;
    margin-bottom: 0;
}

/* Badge semua produk */
.product-cat-badge {
    z-index: 2;
    background: #176b45 !important;
    color: #ffffff !important;
    border: none;
    padding: 6px 11px;
    font-size: 11px;
    font-weight: 700;
    box-shadow: 0 3px 10px rgba(14, 79, 49, 0.18);
}

/* Responsive */
@media (max-width: 576px) {
    .best-seller-title {
        font-size: 23px;
    }

    .best-seller-crown {
        width: 24px;
        height: 24px;
    }

    .best-seller-line {
        width: 65px;
    }
}


</style>

<section class="hero-usg-banner p-4 p-md-5 mb-5 text-white rounded-4 shadow-sm">
  <div class="row align-items-center g-4 py-2">
    <div class="col-lg-7">
      <span class="badge hero-badge-usg rounded-pill px-3 py-2 mb-3">
        UNUSA Souvenir Gallery
      </span>
      <h1 class="hero-heading">
        Butuh Souvenir Kampus
      <span class="hero-highlight">Berkualitas</span>
      </h1>

<p class="hero-description">
    <strong>USGallery</strong> hadir menyediakan berbagai pilihan
    merchandise dan souvenir eksklusif untuk kebutuhan seminar,
    wisuda, kepanitiaan, hingga momen spesial kampus.
    <span>Praktis dipesan, istimewa untuk setiap momen.</span>
</p>

      <div class="d-flex flex-wrap gap-2">
        <a href="produk.php" class="btn btn-success px-4 py-2 fw-semibold rounded-pill">Lihat Katalog Produk</a>
      </div>
    </div>
    
<div class="col-lg-5">
    <div class="hero-showcase-card">
        <img
            src="assets/usgallery-logo.png"
            alt="UNUSA Souvenir Gallery"
            class="hero-logo-image"
            onerror="this.alt='Gambar logo tidak ditemukan';"
        >
    </div>
</div>

  </div>
</section>

<section class="mb-5">

<div class="best-seller-heading">

    <div class="best-seller-decoration">

        <!-- Icon Crown -->
        <svg class="best-seller-crown"
             xmlns="http://www.w3.org/2000/svg"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="m2 7 5 5 5-8 5 8 5-5-2 13H4L2 7Z"/>
            <path d="M4 17h16"/>
        </svg>

        <!-- Garis dekorasi -->
        <div class="best-seller-line"></div>

    </div>

    <h2 class="best-seller-title">
        Produk <span>Best Seller</span>
    </h2>

    <p class="best-seller-description">
        Pilihan favorit untuk setiap momen spesial kampus.
    </p>

</div>

  <div class="row g-4">
    <?php foreach ($bestSeller as $idx => $p): ?>
      <?php
        $imgPath = !empty($p['gambar']) ? 'uploads/' . ltrim($p['gambar'], '/') : '';
        $hasImg = $imgPath !== '' && file_exists(__DIR__ . '/' . $imgPath);
      ?>
      <div class="col-md-4">
        <div class="card product-card h-100 shadow-sm">
          <div class="product-img-stage border-bottom">
            <span class="position-absolute top-0 start-0 m-2 badge rounded-pill product-cat-badge">
              Best Seller
            </span>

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
            <h3 class="h6 fw-bold mb-1"><?= e($p['nama_produk']) ?></h3>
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
</section>

<section class="mb-5">
  <div class="mb-3">
    <h2 class="h4 fw-bold mb-1">Langkah-Langkah Pemesanan</h2>
    <p class="text-muted small mb-0">Alur mudah memesan souvenir kampus di USGallery hingga pesanan diproses.</p>
  </div>

  <div class="row g-4">
    <?php foreach ($langkahPemesanan as $step): ?>
      <div class="col-md-4">
        <div class="card step-guide-card h-100 shadow-sm">
          <div class="card-body p-4 d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="step-icon-box">
                <?= $step['icon'] ?>
              </div>
              <span class="step-number-badge">Langkah <?= e($step['no']) ?></span>
            </div>
            <h3 class="h6 fw-bold mb-2"><?= e($step['judul']) ?></h3>
            <p class="small text-muted mb-0"><?= e($step['deskripsi']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="mb-4">
  <div class="mb-3">
    <h2 class="h4 fw-bold mb-1">FAQ</h2>
    <p class="text-muted small mb-0">Pertanyaan yang sering diajukan seputar pemesanan di USGallery.</p>
  </div>

  <div class="accordion shadow-sm rounded-3 overflow-hidden" id="faqAccordion">
    <?php foreach ($faqList as $idx => $faq): ?>
      <div class="accordion-item border-0 border-bottom">
        <h3 class="accordion-header" id="faqHeading<?= $idx ?>">
          <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= $idx ?>" aria-expanded="false" aria-controls="faqCollapse<?= $idx ?>">
            <?= e($faq['q']) ?>
          </button>
        </h3>
        <div id="faqCollapse<?= $idx ?>" class="accordion-collapse collapse" aria-labelledby="faqHeading<?= $idx ?>" data-bs-parent="#faqAccordion">
          <div class="accordion-body small text-muted bg-white">
            <?= e($faq['a']) ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>