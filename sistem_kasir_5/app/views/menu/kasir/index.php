<?php
session_start();
if ($_SESSION['role'] !== 'kasir') {
    header("Location: index.php?page=login");
    exit;
}
?>
<h2>Selamat Datang Kasir!</h2>

<a href="/kasir.php?page=pemesanan">Proses Pemesanan</a>
<br>
<a href="/kasir.php?page=pembayaran">Proses Pembayaran</a>
