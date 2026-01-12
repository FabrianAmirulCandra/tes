<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $koneksi->prepare("DELETE FROM produk WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        echo "<script>alert('Produk berhasil dihapus!'); window.location='index.php';</script>";
    } catch (PDOException $e) {
        echo "Gagal hapus produk: " . $e->getMessage();
    }
} else {
    echo "ID produk tidak ditemukan.";
}
?>
