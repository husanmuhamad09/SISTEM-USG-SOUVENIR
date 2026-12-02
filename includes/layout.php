<?php
require_once __DIR__ . '/../config.php';

$kategoriList = array_values(array_filter(
    $pdo->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC")->fetchAll(),
    static fn($row) => strcasecmp(trim((string)($row['nama_kategori'] ?? '')), 'custom') !== 0
));
$cartCount = 0;
foreach (cart() as $item) {
    $cartCount += (int)($item['qty'] ?? 1);
}
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$searchQuery = $_GET['q'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= e($pageTitle ?? 'USGallery — UNUSA Souvenir Gallery') ?></title>

  <!-- FONT USGALLERY -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="assets/style.css">

  <style>

    :root {
      --usg-green: #146c43;
      --usg-green-dark: #0e4f31;
      --usg-green-soft: #e4f3ea;
      --usg-gold: #e0a81e;
      --usg-ink: #17201c;
      --usg-muted: #55665e;
    }

    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      color: var(--usg-ink);
      background-color: #eef6f0;
      background-image:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%23146c43' stroke-opacity='0.095' stroke-width='1.5'%3E%3Cpolygon points='110,12 195,61 195,159 110,208 25,159 25,61'/%3E%3Cpolyline points='25,61 110,110 195,61'/%3E%3Cline x1='110' y1='110' x2='110' y2='208'/%3E%3Cpolygon points='110,44 166,76 166,144 110,176 54,144 54,76' stroke='%23b58918' stroke-opacity='0.11'/%3E%3Cline x1='0' y1='0' x2='25' y2='61'/%3E%3Cline x1='220' y1='0' x2='195' y2='61'/%3E%3Cline x1='0' y1='220' x2='25' y2='159'/%3E%3Cline x1='220' y1='220' x2='195' y2='159'/%3E%3C/g%3E%3C/svg%3E"),
        radial-gradient(circle at 12% 18%, rgba(20, 108, 67, 0.14) 0%, transparent 45%),
        radial-gradient(circle at 88% 24%, rgba(224, 168, 30, 0.16) 0%, transparent 42%),
        linear-gradient(155deg, #e7f4eb 0%, #f4f8f2 52%, #fbf4dc 100%);
      background-size: 220px 220px, auto, auto, auto;
      background-attachment: fixed;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    main {
      flex: 1 0 auto;
    }

    .navbar-usg {
      background: linear-gradient(90deg, rgba(16, 82, 51, 0.96) 0%, rgba(20, 108, 67, 0.94) 55%, rgba(182, 134, 22, 0.92) 100%);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 224, 130, 0.35);
      box-shadow: 0 6px 20px rgba(14, 79, 49, 0.12);
    }

    .header-brand-group {
      display: inline-flex;
      align-items: center;
      flex-wrap: nowrap;
      gap: 12px;
    }

    .brand-logo-link {
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      flex-shrink: 0;
      transition: transform 0.2s ease;
    }

    .brand-logo-link:hover {
      transform: scale(1.04);
    }

    .brand-logo-img {
      height: 38px;
      width: auto;
      object-fit: contain;
      background: rgba(255, 255, 255, 0.94);
      padding: 3px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
      flex-shrink: 0;
    }

    .usg-marquee-box {
      position: relative;
      overflow: hidden;
      width: 245px;
      max-width: 48vw;
      white-space: nowrap;
      display: inline-flex;
      align-items: center;
      mask-image: linear-gradient(to right, transparent 0%, #000 5%, #000 95%, transparent 100%);
      -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 5%, #000 95%, transparent 100%);
    }

    .usg-marquee-inner {
      display: inline-flex;
      align-items: center;
      flex-wrap: nowrap;
      gap: 0;
      white-space: nowrap;
      font-size: 0.9rem;
      font-weight: 700;
      color: #fff3c4;
      transform: translate3d(0, 0, 0);
      will-change: transform;
    }

    .usg-marquee-item {
      display: inline-block;
      padding-right: 36px;
      flex-shrink: 0;
      white-space: nowrap;
    }

    @media (max-width: 800px) {
      .usg-marquee-box {
        width: 155px;
        max-width: 42vw;
      }
      .usg-marquee-inner {
        font-size: 0.8rem;
      }
      .usg-marquee-item {
        padding-right: 24px;
      }
      .brand-logo-img {
        height: 32px;
      }
    }

    .nav-link-usg {
      color: #ffffff;
      font-weight: 600;
      font-size: 0.93rem;
      text-decoration: none;
      padding: 7px 13px;
      border-radius: 999px;
      transition: all 0.2s ease;
    }

    .nav-link-usg:hover,
    .nav-link-usg.active {
      background: rgba(255, 255, 255, 0.18);
      color: #ffe680;
    }

    .navbar-toggler {
      border-color: rgba(255, 255, 255, 0.45);
    }

    .navbar-toggler-icon {
      filter: invert(1);
    }

    .dropdown-menu-usg {
      border-radius: 12px;
      border: 1px solid #d5e5dc;
      background: #f9fcfa;
      box-shadow: 0 12px 26px rgba(15, 23, 20, 0.12);
      padding: 6px;
      min-width: 210px;
    }

    .dropdown-menu-usg .dropdown-item {
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 0.88rem;
      font-weight: 500;
      white-space: normal;
    }

    .dropdown-menu-usg .dropdown-item:hover {
      background: var(--usg-green-soft);
      color: var(--usg-green-dark);
    }

    .btn-usg {
      background: linear-gradient(135deg, #146c43 0%, #1c8554 100%);
      border-color: #146c43;
      color: #fff;
      font-weight: 600;
    }

    .btn-usg:hover,
    .btn-usg:focus {
      background: linear-gradient(135deg, #0e4f31 0%, #146c43 100%);
      border-color: #0e4f31;
      color: #fff;
    }

    .btn-cart-usg {
      background: linear-gradient(135deg, #146c43 0%, #1c8554 100%);
      border: 1px solid rgba(255, 230, 128, 0.42);
      color: #ffffff;
      font-weight: 600;
      box-shadow: 0 2px 8px rgba(10, 42, 27, 0.14);
      transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease, color 0.18s ease;
    }

    .btn-cart-usg:hover,
    .btn-cart-usg:focus,
    .btn-cart-usg.active {
      background: linear-gradient(135deg, #0e4f31 0%, #146c43 100%);
      border-color: rgba(255, 230, 128, 0.72);
      color: #ffe680;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(10, 42, 27, 0.2);
    }

    .btn-cart-usg .cart-icon-svg {
      color: #ffe680;
      flex-shrink: 0;
    }

    .cart-count-pill {
      background-color: #fff3c4;
      color: #0e4f31;
      font-size: 0.72rem;
      font-weight: 800;
      line-height: 1;
      padding: 3px 7px;
    }

    .btn-outline-usg {
      border-color: var(--usg-green);
      color: var(--usg-green-dark);
      background: rgba(255, 255, 255, 0.78);
      font-weight: 600;
    }

    .btn-outline-usg:hover {
      background-color: var(--usg-green);
      border-color: var(--usg-green);
      color: #fff;
    }

    .product-card,
    .card:not(.hero-showcase-card):not(.hero-usg-banner) {
      border: 1px solid #d8e7de;
      border-radius: 15px;
      transition: transform 0.22s ease, box-shadow 0.22s ease;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(246, 251, 248, 0.97) 100%);
    }

    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 24px rgba(20, 108, 67, 0.12) !important;
    }

    .accordion-item {
      background-color: rgba(255, 255, 255, 0.94);
    }

    .accordion-button:not(.collapsed) {
      background: linear-gradient(90deg, #e4f3ea 0%, #f8f2d8 100%);
      color: var(--usg-green-dark);
    }

    .avatar-circle {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: var(--usg-green-soft);
      color: var(--usg-green-dark);
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    @keyframes usgSmoothRise {
      0% {
        opacity: 0.15;
        transform: translateY(14px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .usg-rise-in {
      animation: usgSmoothRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
      .usg-rise-in {
        animation: none;
        transform: none;
      }
    }

    .footer-usg {
  background: #145335;
  color: #ffffff;
  padding: 28px 0;
  margin-top: auto;
  border-top: 1px solid #1d7048;
}

/* =====================================
   NAVBAR USGALLERY - MODERN RESPONSIVE
===================================== */

.navbar-usg {
    width: 100%;
    padding: 8px 0;
}

.navbar-usg > .container-fluid {
    width: 100%;
    max-width: 100%;
    padding-left: 28px;
    padding-right: 28px;
    display: flex;
    align-items: center;
    gap: 28px;
}

/* BRAND / LOGO */
.header-brand-group {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    margin-right: 0 !important;
}

.brand-logo-img {
    height: 40px;
    width: 40px;
    object-fit: contain;
}

/* Nama brand tanpa tulisan berjalan */

/* =================================
   INFINITE MARQUEE USGALLERY
================================= */

.header-brand-group {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

/* Logo tidak ikut bergerak */
.brand-logo-img {
    width: 40px;
    height: 40px;
    object-fit: contain;
    flex-shrink: 0;
}

/* Area pembatas teks */

/* BRAND USGALLERY LEBIH BESAR */

.header-brand-group {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-shrink: 0;
}

.brand-logo-img {
    width: 46px;
    height: 46px;
    object-fit: contain;
    flex-shrink: 0;
}

/* Area teks berjalan */
.brand-marquee {
    display: block;
    width: 190px;
    overflow: hidden;
    white-space: nowrap;
    color: #fff3c4;
    text-decoration: none;
    font-size: 17px;
    font-weight: 800;
    flex-shrink: 0;
}

/* Animasi teks */
.brand-marquee-track {
    display: flex;
    width: max-content;
    animation: usgInfiniteScroll 8s linear infinite;
}

.brand-marquee-track span {
    display: block;
    flex-shrink: 0;
    padding-right: 45px;
}

@keyframes usgInfiniteScroll {
    from {
        transform: translateX(0);
    }

    to {
        transform: translateX(-50%);
    }
}

.brand-marquee:hover .brand-marquee-track {
    animation-play-state: paused;
}

@media (max-width: 480px) {
    .brand-marquee {
        width: 140px;
        font-size: 15px;
    }

    .brand-logo-img {
        width: 40px;
        height: 40px;
    }
}


/* Gerakan terus ke kiri */
@keyframes usgInfiniteScroll {
    from {
        transform: translateX(0);
    }

    to {
        transform: translateX(-50%);
    }
}

/* Berhenti sementara saat diarahkan mouse */
.brand-marquee:hover .brand-marquee-track {
    animation-play-state: paused;
}

/* HP */
@media (max-width: 480px) {
    .brand-marquee {
        width: 115px;
        font-size: 12px;
    }
}


@keyframes marqueeUSG {
    0% {
        transform: translateX(100%);
    }

    100% {
        transform: translateX(-100%);
    }
}



/* AREA MENU */
.navbar-collapse {
    flex-grow: 1;
    min-width: 0;
}

.navbar-nav {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: 35px !important;
    margin-right: auto !important;
}

.nav-link-usg {
    padding: 9px 15px;
    white-space: nowrap;
    font-size: 14px;
}

/* SEARCH DAN KERANJANG */
.navbar-actions-usg {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-left: auto;
    flex-shrink: 0;
}

.navbar-search-usg {
    display: flex;
    align-items: center;
    gap: 6px;
}

.navbar-search-usg input {
    width: 190px;
    height: 36px;
}

.navbar-search-usg button {
    height: 36px;
    padding-left: 17px;
    padding-right: 17px;
}

.btn-cart-usg {
    white-space: nowrap;
    padding: 8px 16px !important;
}

/* TABLET DAN HP */
@media (max-width: 991.98px) {

    .navbar-usg > .container-fluid {
        padding-left: 16px;
        padding-right: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .navbar-toggler {
        margin-left: auto;
    }

    .navbar-collapse {
        flex-basis: 100%;
        width: 100%;
    }

    .navbar-nav {
        margin: 12px 0 !important;
        align-items: stretch;
        gap: 5px;
    }

    .navbar-actions-usg {
        margin: 10px 0 5px;
        width: 100%;
        flex-wrap: wrap;
    }

    .navbar-search-usg {
        flex: 1;
        min-width: 0;
    }

    .navbar-search-usg input {
        width: 100%;
    }
}

@media (max-width: 480px) {

    .brand-name-usg {
        font-size: 12px;
    }

    .brand-logo-img {
        width: 35px;
        height: 35px;
    }

    .navbar-actions-usg {
        align-items: stretch;
    }

    .navbar-search-usg {
        width: 100%;
        flex-basis: 100%;
    }

    .btn-cart-usg {
        justify-content: center;
    }
}


  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-usg sticky-top">

  <div class="container-fluid">

    <!-- LOGO DAN NAMA WEBSITE -->
    <div class="header-brand-group">

      <a class="brand-logo-link" href="index.php">
        <img
          src="assets/logo-unusa.png"
          alt="Logo UNUSA"
          class="brand-logo-img"
        >
      </a>

      
<a href="index.php" class="brand-marquee">
    <span class="brand-marquee-track">
        <span>USGallery UNUSA</span>
        <span aria-hidden="true">USGallery UNUSA</span>
    </span>
</a>


    </div>

    <!-- TOMBOL MENU HP -->
    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navUsg"
      aria-controls="navUsg"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU NAVIGASI -->
    <div class="collapse navbar-collapse" id="navUsg">

      <ul class="navbar-nav align-items-lg-center">

        <li class="nav-item">
          <a
            class="nav-link-usg <?= $currentPage === 'index.php' ? 'active' : '' ?>"
            href="index.php"
          >
            Home
          </a>
        </li>

        <li class="nav-item dropdown">

          <a
            class="nav-link-usg dropdown-toggle <?= in_array($currentPage, ['produk.php', 'detail.php']) ? 'active' : '' ?>"
            href="produk.php"
            role="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
          >
            Produk
          </a>

          <ul class="dropdown-menu dropdown-menu-usg">

            <?php foreach ($kategoriList as $kat): ?>

              <li>
                <a
                  class="dropdown-item"
                  href="produk.php?kategori=<?= (int)$kat['id_kategori'] ?>"
                >
                  <?= e($kat['nama_kategori']) ?>
                </a>
              </li>

            <?php endforeach; ?>

            <li><hr class="dropdown-divider my-1"></li>

            <li>
              <a
                class="dropdown-item fw-bold text-success"
                href="produk.php"
              >
                All Produk
              </a>
            </li>

          </ul>
        </li>

        <li class="nav-item">
          <a
            class="nav-link-usg <?= $currentPage === 'lacak.php' ? 'active' : '' ?>"
            href="lacak.php"
          >
            Lacak Pesanan
          </a>
        </li>

      </ul>

      <!-- SEARCH DAN KERANJANG -->
      <div class="navbar-actions-usg">

        <form
          action="produk.php"
          method="get"
          class="navbar-search-usg"
          role="search"
        >

          <input
            type="text"
            name="q"
            value="<?= e($searchQuery) ?>"
            class="form-control form-control-sm rounded-pill px-3 bg-white border-0"
            placeholder="Cari souvenir..."
            aria-label="Pencarian"
          >

          <button
            type="submit"
            class="btn btn-sm btn-usg rounded-pill border border-light border-opacity-25"
          >
            Cari
          </button>

        </form>

        <a
          href="keranjang.php"
          class="btn btn-sm btn-cart-usg <?= $currentPage === 'keranjang.php' ? 'active' : '' ?> rounded-pill d-inline-flex align-items-center gap-2"
          title="Keranjang"
        >

          <svg
            class="cart-icon-svg"
            xmlns="http://www.w3.org/2000/svg"
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="9" cy="21" r="1.3"/>
            <circle cx="20" cy="21" r="1.3"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
          </svg>

          <span>Keranjang</span>

          <?php if ($cartCount > 0): ?>
            <span class="badge rounded-pill cart-count-pill">
              <?= $cartCount ?>
            </span>
          <?php endif; ?>

        </a>

      </div>

    </div>

  </div>

</nav>


<script>
(function () {
  const box = document.getElementById('usgMarqueeBox');
  const inner = document.getElementById('usgMarqueeInner');
  if (!box || !inner) return;

  const firstItem = inner.querySelector('.usg-marquee-item');
  if (!firstItem) return;

  let pos = 0;
  let paused = false;
  let lastTime = performance.now();
  const speedPxPerSec = 42;

  box.addEventListener('mouseenter', function () { paused = true; });
  box.addEventListener('mouseleave', function () { paused = false; lastTime = performance.now(); });

  function step(now) {
    const dt = Math.min((now - lastTime) / 1000, 0.1);
    lastTime = now;

    const unitWidth = firstItem.getBoundingClientRect().width;
    if (!paused && unitWidth > 0) {
      pos += speedPxPerSec * dt;
      if (pos >= unitWidth) {
        pos = pos % unitWidth;
      }
      inner.style.transform = 'translate3d(' + (-pos).toFixed(2) + 'px, 0, 0)';
    }
    requestAnimationFrame(step);
  }

  requestAnimationFrame(step);
})();
</script>

<main class="container-fluid my-4 pb-4 w-100 px-3 px-md-4 px-xl-5">
  <?php if ($msg = flash()): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
      <?= e($msg) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>