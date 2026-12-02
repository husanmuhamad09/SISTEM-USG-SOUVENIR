<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirm_logout'] ?? '') === '1') {
    unset($_SESSION['admin'], $_SESSION['admin_pos_cart']);
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    flash('Anda telah keluar dari panel admin.');
    header('Location: login.php');
    exit;
}

header('Location: index.php');
exit;