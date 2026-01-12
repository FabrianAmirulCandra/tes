<?php
require_once 'koneksi.php';
include 'navbar.php';

$id = $_GET['id'] ?? 0;

// ambil data pembeli
$stmt = $koneksi->prepare("SELECT * FROM pembeli WHERE id = :id");
$stmt->execute([':id'=>$id]);
$pembeli = $stmt->fetch(PDO::FETCH_ASSOC);

// ambil detail pesanan
$stmt = $koneksi->prepare("SELECT pd.*, p.produk_name 
                           FROM pesanan pd 
                           JOIN produk p ON pd.produk_id = p.id
                           WHERE pd.pembeli_id = :id");
$stmt->execute(['id'=>$id]);
$detail = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Detail Pesanan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>✅ Pesanan Berhasil</h2>

  <?php if ($pembeli): ?>
    <p><b>Nama:</b> <?= htmlspecialchars($pembeli['nama']); ?></p>
    <p><b>Alamat:</b> <?= htmlspecialchars($pembeli['alamat']); ?></p>
    <p><b>Telepon:</b> <?= htmlspecialchars($pembeli['telepon']); ?></p>
    <p><b>Metode:</b> <?= htmlspecialchars($pembeli['metode']); ?></p>
    <p><b>Tanggal:</b> <?= $pembeli['created_at']; ?></p>
  <?php else: ?>
    <div class="alert alert-danger">Data pembeli tidak ditemukan</div>
  <?php endif; ?>

  <h4 class="mt-4">Detail Pesanan</h4>
  <table class="table table-bordered">
    <tr><th>No</th><th>Produk</th><th>Qty</th><th>Harga</th><th>Total</th></tr>
    <?php 
    $no=1; $grandtotal=0;
    foreach ($detail as $d): 
        $total = $d['qty'] * $d['harga'];
        $grandtotal += $total;
    ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($d['produk_name']); ?></td>
        <td><?= $d['qty']; ?></td>
        <td>Rp <?= number_format($d['harga'],0,',','.'); ?></td>
        <td>Rp <?= number_format($total,0,',','.'); ?></td>
      </tr>
    <?php endforeach; ?>
    <tr class="fw-bold">
      <td colspan="4" class="text-end">Grand Total</td>
      <td>Rp <?= number_format($grandtotal,0,',','.'); ?></td>
    </tr>
  </table>

  <a href="home.php" class="btn btn-primary">Kembali ke Home</a>
</div>
</body>
</html>
