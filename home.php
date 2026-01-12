<?php
require_once 'koneksi.php';
include 'navbar.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #E6E6FA, #F8F8FF); /* lavender ke putih */
    }

    /* Search box */
    #searchInput {
      border-radius: 20px;
      padding: 12px 20px;
      border: 2px solid #D8BFD8; /* thistle */
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: all 0.3s ease-in-out;
    }

    #searchInput:focus {
      border-color: #9370DB; /* medium purple */
      box-shadow: 0 4px 12px rgba(147,112,219,0.4);
      outline: none;
    }

    /* Card produk */
    .card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(147,112,219,0.3);
    }

    .card-img-top {
      height: 250px;
      object-fit: cover;
    }

    .card-body {
      text-align: center;
      background: #fff;
      padding: 15px;
    }

    .card-text {
      font-size: 1rem;
      font-weight: 500;
      color: #4B0082; /* ungu tua */
    }

    .card-body h6 {
      color: #6A5ACD; /* slate blue */
      margin-top: 8px;
    }

    .btn-keranjang {
      margin-top: 10px;
      border-radius: 20px;
      background: #6A5ACD;
      border: none;
    }
    .btn-keranjang:hover {
      background: #483D8B;
    }
  </style>
</head>
<body>

<div class="container mt-4">

  <!-- Search box -->
  <div class="mb-4">
    <input type="text" id="searchInput" class="form-control shadow-sm" placeholder="🔍 Cari produk...">
  </div>

  <!-- Tempat hasil pencarian -->
  <div id="searchResult" class="row g-4">
    <?php
    // tampilkan semua produk default
    $sql = "SELECT produk.*, kategori.kategori_name 
            FROM produk 
            JOIN kategori ON produk.kategori_id = kategori.id";
    $stmt = $koneksi->prepare($sql);
    $stmt->execute();
    $produk = $stmt->fetchAll();

    foreach ($produk as $p) {
    ?>
      <div class="col-md-3 col-sm-6">
        <div class="card h-100">
          <img src="img/<?= htmlspecialchars($p['image_produk']); ?>" class="card-img-top" alt="<?= htmlspecialchars($p['produk_name']); ?>">
          <div class="card-body">
            <p class="card-text"><?= htmlspecialchars($p['produk_name']); ?></p>
            <h6>Kategori: <?= htmlspecialchars($p['kategori_name']); ?></h6>
            <p class="card-text"><?= htmlspecialchars($p['harga']); ?></p>
            <!-- Tombol tambah ke keranjang -->
            <a href="keranjang.php?add=<?= $p['id']; ?>" class="btn btn-keranjang text-white w-100">
              🛒 Tambah ke Keranjang
            </a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const searchResult = document.getElementById("searchResult");

searchInput.addEventListener("keyup", () => {
  let query = searchInput.value.trim();
  fetch("search.php?q=" + encodeURIComponent(query))
    .then(res => res.text())
    .then(data => {
      searchResult.innerHTML = data;
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
