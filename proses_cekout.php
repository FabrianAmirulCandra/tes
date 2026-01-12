<?php
session_start();

// pastikan ada keranjang
if (empty($_SESSION['cart'])) {
    header("Location: home.php");
    exit;
}

              

// ambil data form
$nama    = $_POST['nama'];
$alamat  = $_POST['alamat'];
$telepon = $_POST['telepon'];
$metode  = $_POST['metode'];

// di sini bisa simpan ke database tabel `pesanan` misalnya
// untuk demo, kita kosongkan keranjang dulu
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sukses Checkout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 text-center">
  <div class="alert alert-success p-4 shadow">
    <h2>✅ Pesanan Berhasil!</h2>
    <p>Terima kasih, <b><?php echo htmlspecialchars($nama); ?></b></p>
    <p>Alamat Pengiriman: <?php echo nl2br(htmlspecialchars($alamat)); ?></p>
    <p>Metode Pembayaran: <?php echo htmlspecialchars($metode); ?></p>
    <p>Pesanan anda akan segera di kirim</p>
    <a href="home.php" class="btn btn-primary mt-3">Kembali ke Home</a>
  </div>
</div>
</body>
</html>