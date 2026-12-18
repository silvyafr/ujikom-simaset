<?php
include "config/koneksi.php";

// Menghitung jumlah pengguna
$query_pengguna = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengguna");
$data_pengguna = mysqli_fetch_assoc($query_pengguna);

// Menghitung jumlah produk
$query_produk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk");
$data_produk = mysqli_fetch_assoc($query_produk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIMASET</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">


<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary px-4 py-3">
    <a class="navbar-brand fw-bold" href="index.php">
        SIMASET
    </a>
    <span class="text-white">Admin</span>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block bg-primary min-vh-100 p-3">
            <p class="text-white-50 small fw-bold mt-2 mb-3">
                MENU UTAMA
            </p>

            <a href="index.php"
               class="btn btn-light text-primary w-100 text-start mb-2 rounded-3">
               <i class="bi bi-grid-fill me-2"></i>
                Dashboard
            </a>

            <a href="pengguna/index.php"
               class="btn btn-outline-light w-100 text-start mb-2 rounded-3">
               <i class="bi bi-people-fill me-2"></i>
                Data Pengguna
            </a>

            <a href="produk/index.php"
               class="btn btn-outline-light w-100 text-start mb-2 rounded-3">
               <i class="bi bi-box-fill me-2"></i>
                Data Produk
            </a>
        </div>

                <!-- Menu Mobile -->
        <div class="col-12 d-lg-none bg-primary p-3">
            <button class="btn btn-light text-primary w-100 text-start"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuMobile">
                <i class="bi bi-list me-2"></i>
                MENU UTAMA
            </button>

            <div class="collapse mt-2" id="menuMobile">
                <a href="index.php"
                   class="btn btn-light text-primary w-100 text-start mb-2">
                    Dashboard
                </a>

                <a href="pengguna/index.php"
                   class="btn btn-outline-light w-100 text-start mb-2">
                    Data Pengguna
                </a>

                <a href="produk/index.php"
                   class="btn btn-outline-light w-100 text-start">
                    Data Produk
                </a>
            </div>
        </div>

        <!-- Konten Dashboard -->
        <div class="col-12 col-lg-10 p-4">

            <!-- Welcome -->
            <div class="card border-0 rounded-4 shadow-sm bg-primary-subtle mb-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold text-primary">
                        Selamat datang di Ivana's Kitchen!
                    </h2>
                    <p class="text-secondary mb-0">
                        Sistem pengelolaan data pengguna dan produk.
                    </p>
                </div>
            </div>

            <!-- Statistik -->
            <div class="row g-4">

                <!-- Total Pengguna -->
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <p class="text-secondary mb-2">
                            <i class="bi bi-people-fill me-2"></i>
                                Total Pengguna
                            </p>

                            <h1 class="fw-bold text-primary mb-3">
                                <?php echo $data_pengguna['total']; ?>
                            </h1>

                            <a href="pengguna/index.php"
                               class="btn btn-outline-primary rounded-3">
                                Lihat Data Pengguna
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Total Produk -->
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <p class="text-secondary mb-2">
                            <i class="bi bi-box-fill me-2"></i>
                                Total Produk
                            </p>

                            <h1 class="fw-bold text-primary mb-3">
                                <?php echo $data_produk['total']; ?>
                            </h1>

                            <a href="produk/index.php"
                               class="btn btn-outline-primary rounded-3">
                                Lihat Data Produk
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>