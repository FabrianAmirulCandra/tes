<?php
require_once 'koneksi.php';

// pastikan ada id di URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// ambil data produk berdasarkan id
$stmt = $koneksi->prepare("SELECT * FROM produk WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo "<script>alert('Data produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// proses update data
if (isset($_POST['update'])) {
    $produk_name  = $_POST['produk_name'];
    $kategori_id  = $_POST['kategori_id'];
    $harga        = $_POST['harga'];
    $image_produk = $data['image_produk']; // default gambar lama

    // kalau user upload gambar baru
    if (!empty($_FILES['image_produk']['name'])) {
        $targetDir = "img/";
        $fileName  = basename($_FILES["image_produk"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image_produk"]["tmp_name"], $targetFilePath)) {
            $image_produk = $fileName;
        }
    }

    // update query
    $update = $koneksi->prepare("UPDATE produk 
                                 SET produk_name = :produk_name, 
                                     kategori_id = :kategori_id, 
                                     harga = :harga,
                                     image_produk = :image_produk 
                                 WHERE id = :id");
    $hasil = $update->execute([
        ':produk_name'  => $produk_name,
        ':kategori_id'  => $kategori_id,
        ':harga'        => $harga,
        ':image_produk' => $image_produk,
        ':id'           => $id
    ]);

    if ($hasil) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal update data!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning text-dark">
            <h2 class="mb-0">Edit Produk</h2>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">

                <!-- Nama Produk -->
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="produk_name" 
                           value="<?= htmlspecialchars($data['produk_name']); ?>" 
                           class="form-control" required>
                </div>

                <!-- Kategori -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <?php
                        $kategori = $koneksi->query("SELECT * FROM kategori")->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($kategori as $kat) {
                            $selected = ($kat['id'] == $data['kategori_id']) ? 'selected' : '';
                            echo "<option value='{$kat['id']}' $selected>{$kat['kategori_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Harga -->
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" 
                           value="<?= htmlspecialchars($data['harga']); ?>" 
                           class="form-control" required>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label class="form-label">Image Produk</label><br>
                    <img src="img/<?= htmlspecialchars($data['image_produk']); ?>" 
                         alt="<?= htmlspecialchars($data['produk_name']); ?>" 
                         style="max-width:100px; margin-bottom:10px;">
                    <input type="file" name="image_produk" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
                </div>

                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
