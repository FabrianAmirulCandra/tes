<?php
session_start();
require_once 'koneksi.php';
include 'navbar.php';

// Tambah produk ke keranjang
if (isset($_GET['add'])) {
    $id = $_GET['add'];

    // Ambil data produk dari database
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $produk = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produk) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                'nama'  => $produk['produk_name'],
                'harga' => $produk['harga'],
                'qty'   => 1,
                'image' => $produk['image_produk']
            ];
        }
    }

    header("Location: keranjang.php");
    exit;
}

// Hapus produk dari keranjang
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    unset($_SESSION['cart'][$id]);
    header("Location: keranjang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang Belanja</title>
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
    .btn-hapus {
      background-color: #DC143C;
      color: white;
      border-radius: 10px;
    }
    .btn-hapus:hover {
      background-color: #A52A2A;
    }
    .btn-lanjut {
      background-color: #6A5ACD;
      color: white;
      border-radius: 20px;
    }
    .btn-lanjut:hover {
      background-color: #483D8B;
    }
  </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="mb-4">🛒 Keranjang Belanja</h2>

    <?php if (!empty($_SESSION['cart'])) { ?>
        <table class="table table-bordered table-hover align-middle shadow-sm">
            <thead class="table-purple">
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Gambar</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no=1; $grandtotal=0;
                foreach ($_SESSION['cart'] as $id => $item) {
                    $total = $item['harga'] * $item['qty'];
                    $grandtotal += $total;
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($item['nama']); ?></td>
                    <td><img src="img/<?= htmlspecialchars($item['image']); ?>" width="60" class="rounded"></td>
                    <td>Rp <?= number_format($item['harga'],0,',','.'); ?></td>
                    <td><?= $item['qty']; ?></td>
                    <td>Rp <?= number_format($total,0,',','.'); ?></td>
                    <td>
                        <a href="keranjang.php?hapus=<?= $id; ?>" class="btn btn-hapus btn-sm">
                          Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>
                <tr class="fw-bold">
                    <td colspan="5" class="text-end">Grand Total</td>
                    <td colspan="2">Rp <?= number_format($grandtotal,0,',','.'); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-between mt-3">
            <a href="home.php" class="btn btn-lanjut">⬅ Lanjut Belanja</a>
            <a href="cekout.php" class="btn btn-success">Checkout</a>
        </div>

    <?php } else { ?>
        <div class="alert alert-warning">Keranjang masih kosong 😢</div>
        <a href="home.php" class="btn btn-lanjut mt-3">⬅ Belanja Sekarang</a>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
