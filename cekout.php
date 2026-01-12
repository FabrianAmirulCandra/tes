<?php
session_start();
require_once 'koneksi.php';
include 'navbar.php';

// Kalau keranjang kosong, langsung redirect ke home
if (empty($_SESSION['cart'])) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #E6E6FA, #F8F8FF);
    }
    h2 {
      color: #4B0082;
      font-weight: bold;
    }
    .table-purple {
      background-color: #6A5ACD !important;
      color: #fff;
    }
    .btn-pesan {
      background-color: #6A5ACD;
      color: white;
      border-radius: 20px;
      padding: 10px 20px;
    }
    .btn-pesan:hover {
      background-color: #483D8B;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <h2 class="mb-4">💳 Checkout & Pembayaran</h2>

  <!-- Ringkasan Belanja -->
  <div class="card shadow-sm mb-4">
    <div class="card-header table-purple">Ringkasan Belanja</div>
    <div class="card-body">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1; $grandtotal = 0;
          foreach ($_SESSION['cart'] as $id => $item) {
              $total = $item['harga'] * $item['qty'];
              $grandtotal += $total;
              ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($item['nama']); ?></td>
                <td><?= $item['qty']; ?></td>
                <td>Rp <?= number_format($item['harga'],0,',','.'); ?></td>
                <td>Rp <?= number_format($total,0,',','.'); ?></td>
              </tr>
          <?php } ?>
          <tr class="fw-bold">
            <td colspan="4" class="text-end">Grand Total</td>
            <td>Rp <?= number_format($grandtotal,0,',','.'); ?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Form Data Pembeli -->
  <div class="card shadow-sm">
    <div class="card-header table-purple">Data Pembeli</div>
    <div class="card-body">
      <form action="proses_cekout.php" method="post">
        <div class="mb-3">
          <label for="nama" class="form-label">Nama Lengkap</label>
          <input type="text" name="nama" id="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <textarea name="alamat" id="alamat" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
          <label for="telepon" class="form-label">No. Telepon</label>
          <input type="text" name="telepon" id="telepon" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="metode" class="form-label">Metode Pembayaran</label>
          <select name="metode" id="metode" class="form-select" required>
            <option value="">-- Pilih Metode --</option>
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="COD">Bayar di Tempat (COD)</option>
            <option value="E-Wallet">E-Wallet (OVO, Gopay, Dana)</option>
          </select>
        </div>
        <div class="text-end">
          <button type="submit" class="btn btn-pesan">Pesan Sekarang</button>
        </div>
      </form>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
