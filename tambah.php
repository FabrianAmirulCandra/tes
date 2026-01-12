<?php
include 'koneksi.php'; // koneksi.php harus pakai PDO $koneksi
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h2 class="mb-0">Tambah Data Produk</h2>
        </div>
        <div class="card-body">
            <!-- enctype wajib untuk upload file -->
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id">

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="produk_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="number" name="kategori_id" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Gambar</label>
                    <input type="file" name="image_produk" class="form-control" accept="image/*">
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    $id       = $_POST['id'];
    $nama     = $_POST['produk_name'];
    $kategori = $_POST['kategori_id'];
    $img      = null;

    // cek apakah ada file yang diupload
    if (!empty($_FILES['image_produk']['name'])) {
        $targetDir = "img/"; // folder tujuan simpan file
        $fileName = basename($_FILES["image_produk"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image_produk"]["tmp_name"], $targetFilePath)) {
            $img = $fileName;
        }
    }

    try {
        $sql = "INSERT INTO produk (id, produk_name, kategori_id, image_produk) 
                VALUES (:id, :nama, :kategori, :img)";
        $stmt = $koneksi->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':kategori', $kategori);
        $stmt->bindParam(':img', $img);

        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Gagal simpan data.</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger mt-3'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
