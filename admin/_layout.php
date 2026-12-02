<?php
require_once __DIR__ . '/../config.php';
need_admin();

$currentAdminPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$topbarTitle = $topbarTitle ?? ($adminTitle ?? 'Dashboard');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle ?? 'Dashboard — USGallery') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    :root {
      --unusa-green-dark: #0e4f31;
      --unusa-green: #146c43;
      --unusa-green-mid: #1e8449;
      --unusa-yellow: #facc15;
      --unusa-gold: #e0a81e;
      --unusa-bg: #f6faf6;
      --unusa-surface: #ffffff;
      --unusa-border: #dce8df;
      --unusa-ink: #17251e;
      --unusa-muted: #55685e;
    }
    body {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      font-size: 16px;
      background-color: #eef6f0;
      background-image:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%23146c43' stroke-opacity='0.095' stroke-width='1.5'%3E%3Cpolygon points='110,12 195,61 195,159 110,208 25,159 25,61'/%3E%3Cpolyline points='25,61 110,110 195,61'/%3E%3Cline x1='110' y1='110' x2='110' y2='208'/%3E%3Cpolygon points='110,44 166,76 166,144 110,176 54,144 54,76' stroke='%23b58918' stroke-opacity='0.11'/%3E%3Cline x1='0' y1='0' x2='25' y2='61'/%3E%3Cline x1='220' y1='0' x2='195' y2='61'/%3E%3Cline x1='0' y1='220' x2='25' y2='159'/%3E%3Cline x1='220' y1='220' x2='195' y2='159'/%3E%3C/g%3E%3C/svg%3E"),
        radial-gradient(circle at 12% 18%, rgba(20, 108, 67, 0.14) 0%, transparent 45%),
        radial-gradient(circle at 88% 24%, rgba(224, 168, 30, 0.16) 0%, transparent 42%),
        linear-gradient(155deg, #e7f4eb 0%, #f4f8f2 52%, #fbf4dc 100%);
      background-size: 220px 220px, auto, auto, auto;
      background-attachment: fixed;
      color: var(--unusa-ink);
    }
    h1, h2, h3, .h1, .h2, .h3, .h4, .h5, .h6, .brand {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      letter-spacing: -0.02em;
    }
    .adm {
      display: flex;
      min-height: 100vh;
    }
    .side {
      position: sticky;
      top: 0;
      align-self: flex-start;
      height: 100vh;
      overflow-y: auto;
      width: 268px;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      background: linear-gradient(175deg, var(--unusa-green-dark) 0%, var(--unusa-green) 58%, #8c6712 145%);
      color: #ffffff;
      padding: 24px 16px;
      box-shadow: 4px 0 24px rgba(11, 61, 38, 0.08);
    }
    .side .brand {
      display: block;
      color: #ffffff;
      text-decoration: none;
      font-weight: 800;
      font-size: 1.5rem;
      padding: 8px 12px 18px;
      border-bottom: 1px solid rgba(250, 204, 21, 0.28);
      margin-bottom: 14px;
    }
    .side-sub {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: rgba(254, 240, 138, 0.9);
      padding: 10px 12px 6px;
      font-weight: 700;
    }
    .side a:not(.brand) {
      display: flex;
      align-items: center;
      color: rgba(255, 255, 255, 0.92);
      text-decoration: none;
      padding: 11px 14px;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 500;
      margin-bottom: 4px;
      transition: all 0.16s ease;
    }
    .side a:not(.brand):hover {
      background: rgba(255, 255, 255, 0.12);
      color: #ffffff;
      transform: translateX(2px);
    }
    .side a:not(.brand).on {
      background: linear-gradient(90deg, rgba(250, 204, 21, 0.26), rgba(255, 255, 255, 0.12));
      color: #ffffff;
      font-weight: 700;
      border-left: 3px solid var(--unusa-yellow);
    }
    .side-footer {
      margin-top: auto;
      padding-top: 16px;
    }
    .cont {
      flex: 1;
      min-width: 0;
      padding: 24px 30px;
    }
    .admin-topbar-strip {
      background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(8px);
      border: 1px solid var(--unusa-border);
      border-radius: 16px;
      padding: 15px 22px;
      margin-bottom: 24px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
    }
    .topbar-page-label {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--unusa-ink);
      line-height: 1.2;
    }
    .role-chip {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 6px 14px;
      border-radius: 8px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.92rem;
      font-weight: 800;
      background: linear-gradient(135deg, rgba(20, 108, 67, 0.14), rgba(250, 204, 21, 0.32));
      color: var(--unusa-green-dark);
      border: 1px solid rgba(202, 138, 4, 0.45);
    }
    .admin-card {
      background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(8px);
      border: 1px solid var(--unusa-border);
      border-radius: 18px;
      box-shadow: 0 8px 24px rgba(11, 61, 38, 0.04);
    }
    .btn-unusa-grad {
      background: linear-gradient(135deg, var(--unusa-green) 0%, var(--unusa-green-mid) 68%, var(--unusa-gold) 150%);
      border: none;
      color: #ffffff;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
    }
    .btn-unusa-grad:hover,
    .btn-unusa-grad:focus {
      color: #ffffff;
      filter: brightness(1.04);
    }
    .btn-unusa-outline {
      border: 1.5px solid var(--unusa-green);
      color: var(--unusa-green);
      background: #ffffff;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
    }
    .btn-unusa-outline:hover {
      background: var(--unusa-green);
      color: #ffffff;
    }
    .text-unusa {
      color: var(--unusa-green) !important;
    }
    .tbl {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
    }
    .tbl th {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--unusa-muted);
      background: linear-gradient(90deg, #eff7f1, #fbf9e6);
      border-bottom: 1.5px solid var(--unusa-border);
      padding: 13px 15px;
      text-align: left;
    }
    .tbl td {
      padding: 13px 15px;
      border-bottom: 1px solid #edf3ee;
      vertical-align: middle;
      font-size: 0.98rem;
    }
    .tbl tbody tr:hover {
      background-color: #f9fcf9;
    }
    .tbl img {
      width: 54px;
      height: 54px;
      object-fit: contain;
      background: #f8fbf9;
      border-radius: 10px;
      border: 1px solid var(--unusa-border);
    }
    .pill {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 0.86rem;
      font-weight: 700;
      background: rgba(250, 204, 21, 0.24);
      color: var(--unusa-green-dark);
      border: 1px solid rgba(202, 138, 4, 0.4);
    }
    .form-control, .form-select {
      border-radius: 10px;
      border-color: #d5e3d8;
      font-size: 0.98rem;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--unusa-green);
      box-shadow: 0 0 0 0.2rem rgba(20, 108, 67, 0.14);
    }
    @media (max-width: 991.98px) {
      .adm {
        flex-direction: column;
      }
      .side {
        position: static;
        height: auto;
        overflow-y: visible;
        width: 100%;
      }
      .cont {
        padding: 16px;
      }
    }
    @media print {
      .side, .admin-topbar-strip, .no-print {
        display: none !important;
      }
      .cont {
        padding: 0;
      }
    }
  </style>
</head>
<body>
  <div class="adm">
    <aside class="side">
      <div>
        <a href="index.php" class="brand">USGallery</a>

        <div class="side-sub">Menu Utama</div>
        <a href="index.php" class="<?= $currentAdminPage === 'index.php' ? 'on' : '' ?>">Dashboard</a>
        <a href="transaksi.php" class="<?= $currentAdminPage === 'transaksi.php' ? 'on' : '' ?>">Transaksi Baru</a>
        <a href="produk.php" class="<?= $currentAdminPage === 'produk.php' ? 'on' : '' ?>">Data Produk</a>
        <a href="kelola_pesanan.php" class="<?= $currentAdminPage === 'kelola_pesanan.php' ? 'on' : '' ?>">Kelola Pesanan</a>
        <a href="pelanggan.php" class="<?= $currentAdminPage === 'pelanggan.php' ? 'on' : '' ?>">Pelanggan</a>
        <a href="laporan.php" class="<?= $currentAdminPage === 'laporan.php' ? 'on' : '' ?>">Laporan</a>
      </div>

      <div class="side-footer">
        <button type="button" class="btn btn-outline-light w-100 text-start px-3 py-2 rounded-3 fw-semibold"
                data-bs-toggle="modal" data-bs-target="#logoutModal">
          Log Out
        </button>
      </div>
    </aside>

    <div class="cont">
      <div class="admin-topbar-strip no-print">
        <span class="topbar-page-label"><?= e($topbarTitle) ?></span>
        <span class="role-chip">Admin</span>
      </div>