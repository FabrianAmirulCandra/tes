<?php
    require_once 'koneksi.php';
?>

<html lang="en">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        /* Warna navbar lavender */
        .navbar-custom {
            background-color: #E6E6FA; /* lavender */
        }

        .navbar-custom .nav-link {
            color: #4B0082; /* ungu tua*/
            font-weight: 500;
        }

        .navbar-custom .nav-link:hover {
            color: #800080; /* ungu lebih pekat saat hover */
        }

        .navbar-custom .btn-danger {
            background-color: #9370DB; /* medium purple */
            border: none;
        }

        .navbar-custom .btn-danger:hover {
            background-color: #6A5ACD; /* slate blue */
        }

        .navbar-custom .navbar-brand h6,
        .navbar-custom h6 {
            margin: 0;
        }
    </style>
</head>

<body>
    <section class="tempatnavbar">
        <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
            <div class="container">

                
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Kiri -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="home.php"><h6>Home</h6></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php"><h6>Data Produk</h6></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="kategori.php"><h6>Data Kategori</h6></a>
                        </li>
                        
                        <!-- <li class="nav-item">
                            <a class="nav-link active" href="pesanan.php"><h6>Data Pembeli</h6></a>
                        </li> -->
                        
                    </ul>
                 
                    <!-- Kanan -->
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                        <li class="nav-item me-3">
                            <a href="keranjang.php" class="fs-5">🛒</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
                        </li>
                    </ul>
    
                </div>
            </div>
        </nav>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
