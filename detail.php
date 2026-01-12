<?php
include "koneksi.php";

// cek apakah ada parameter id
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

    // query produk berdasarkan id
    $sql = "SELECT * FROM produk WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $produk = $result->fetch_assoc();
    } else {
        echo "Produk tidak ditemukan.";
        exit;
    }
} else {
    echo "ID produk tidak diberikan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Deskripsi Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="img/<?php echo $produk['gambar']; ?>" class="img-fluid rounded-start" alt="<?php echo $produk['nama']; ?>">
            </div>
            <div class="col-md-7">
                <div class="card-body">
                    <h3 class="card-title text-primary"><?php echo $produk['nama']; ?></h3>
                    <h5 class="text-success mb-3">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></h5>
                    <p class="card-text"><?php echo nl2br($produk['deskripsi']); ?></p>
                    <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>
                    <a href="checkout.php?id=<?php echo $produk['id']; ?>" class="btn btn-primary mt-3">Beli Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
