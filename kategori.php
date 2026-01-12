<?php
    require_once 'koneksi.php';
    include 'navbar.php';
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #E6E6FA, #F8F8FF);
        }

        .tb-section h1 {
            color: #4B0082;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .card-custom {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(147, 112, 219, 0.2);
        }

        table thead {
            background-color: #9370DB;
            color: #fff;
        }

        table tbody tr:hover {
            background-color: #f3f0fa;
            transition: 0.3s;
        }

        .btn-success {
            background-color: #6A5ACD;
            border: none;
        }

        .btn-success:hover {
            background-color: #483D8B;
        }
    </style>
</head>

<body>
    <div class="tb-section container mt-5">
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1>📂 Data Kategori</h1>
                <a href="tambah_kategori.php" class="btn btn-success btn-sm">➕ Tambah Kategori</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-bordered text-center">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM kategori";
                        $row = $koneksi->prepare($sql);
                        $row->execute();
                        $hasil = $row->fetchAll(PDO::FETCH_ASSOC);
                        $a = 1;
                        foreach ($hasil as $data) {
                        ?>
                        <tr>
                            <th scope="row"><?= $a; ?></th>
                            <td><?= htmlspecialchars($data['kategori_name']); ?></td>
                        </tr>
                        <?php
                        $a++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
