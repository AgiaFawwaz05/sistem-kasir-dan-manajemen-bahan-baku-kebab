<?php
// Kasir.php - router khusus kasir
session_start();

// Pastikan session user ada dan role benar
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'kasir') {
    // Redirect lewat router utama (jangan pakai /login.php)
    header("Location: index.php?page=login");
    exit;
}

// Setelah aman, kita load controller
require_once 'app/controllers/KasirController.php';
$kasir = new KasirController();

// Ambil page untuk routing dalam area kasir
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'pemesanan':
        // jika fungsi belum dibuat di controller, fallback ke index()
        if (method_exists($kasir, 'pemesanan')) {
            $kasir->pemesanan();
        } else { 
            $kasir->index();
        }
        break;

    case 'pembayaran':
        if (method_exists($kasir, 'pembayaran')) {
            $kasir->pembayaran();
        } else {
            $kasir->index();
        }
        break;

    default:
        $kasir->index();
        break;
}
