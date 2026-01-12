<?php
require_once 'koneksi.php';
include 'navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori_name = trim($_POST['kategori_name']);

    if (!empty($kategori_name)) {
        $sql = "INSERT INTO kategori (kategori_name) VALUES (:kategori_name)";
        $stmt = $koneksi->prepare($sql);
        $stmt->execute([':kategori_name' => $kategori_name]);

        // redirect setelah berhasil
        header("Location: kategori.php?success=1");
        exit;
    } else {
        $error = "Nama kategori tidak boleh kosong!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Kategori</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #E6E6FA, #F8F8FF);
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .btn-ungu {
      background-color: #6A5ACD;
      color: #fff;
      border-radius: 20px;
    }
    .btn-ungu:hover {
      background-color: #483D8B;
    }
    h3 {
      color: #4B0082;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4">
        <h3 class="mb-4 text-center">➕ Tambah Kategori</h3>

        <?php if (!empty($error)) : ?>
          <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="post">
          <div class="mb-3">
            <label for="kategori_name" class="form-label">Nama Kategori</label>
            <input type="text" name="kategori_name" id="kategori_name" class="form-control" required>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-ungu px-4">Simpan</button>
            <a href="kategori.php" class="btn btn-secondary px-4">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
