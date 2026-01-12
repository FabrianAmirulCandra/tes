<?php
    require_once 'koneksi.php';
    include 'navbar.php';
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #E6E6FA, #F8F8FF); /* lavender */
        }

        h1 {
            color: #4B0082;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        thead {
            background: #9370DB !important; /* medium purple */
            color: white;
            text-align: center;
        }

        tbody tr:hover {
            background-color: #F3E5F5; /* ungu pastel hover */
            transition: 0.3s;
        }

        td, th {
            vertical-align: middle;
            text-align: center;
        }

        img {
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        .btn-success {
            background-color: #9370DB;
            border: none;
        }

        .btn-success:hover {
            background-color: #6A5ACD;
        }

        .btn-warning {
            background-color: #FFD966;
            border: none;
            color: #333;
        }

        .btn-warning:hover {
            background-color: #FFC107;
            color: #000;
        }

        .btn-danger {
            background-color: #E57373;
            border: none;
        }

        .btn-danger:hover {
            background-color: #C62828;
        }
    </style>
</head>

<body>
    <div class="tb-section container mt-4">
        <h1 class="text-center">📦 Data Produk</h1>
        
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Image</th>
                    <th scope="col">
                        <a href="tambah.php" class="btn btn-success btn-sm">+ Tambah Produk</a>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT produk.*, kategori.kategori_name 
                        FROM produk 
                        JOIN kategori ON produk.kategori_id = kategori.id";
                $row = $koneksi->prepare($sql);
                $row->execute();
                $hasil = $row->fetchAll(PDO::FETCH_ASSOC);
                $a = 1;
                foreach ($hasil as $data) {
                ?>
                <tr>
                    <th scope="row"><?= $a; ?></th>
                    <td><?= htmlspecialchars($data['produk_name']); ?></td>
                    <td><?= htmlspecialchars($data['kategori_name']); ?></td>
                    <td><?= htmlspecialchars($data['harga']); ?></td>
                    <td>
                        <img src="img/<?= htmlspecialchars($data['image_produk']); ?>" 
                             alt="<?= htmlspecialchars($data['produk_name']); ?>" 
                             style="max-width:60px; max-height:60px; object-fit:cover;">
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                        <a href="hapus.php?id=<?= $data['id']; ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin hapus produk ini?')">🗑 Hapus</a>
                    </td>
                </tr>
                <?php
                $a++;
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
