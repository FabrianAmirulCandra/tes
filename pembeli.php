<?php
require_once 'koneksi.php';
include 'navbar.php';

// Ambil data semua pembeli
$stmt = $koneksi->query("SELECT * FROM pembeli ORDER BY tanggal DESC");
$pembeli = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Pembeli</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2 class="mb-4">📋 Data Pembeli</h2>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Telepon</th>
        <th>Metode</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no=1;
      foreach($pembeli as $p): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($p['nama']); ?></td>
          <td><?= nl2br(htmlspecialchars($p['alamat'])); ?></td>
          <td><?= htmlspecialchars($p['telepon']); ?></td>
          <td><?= htmlspecialchars($p['metode_pembayaran']); ?></td>
          <td><?= $p['tanggal']; ?></td>
          <td>
            <a href="pesanan.php?id=<?= $p['id']; ?>" class="btn btn-sm btn-primary">Lihat Pesanan</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
