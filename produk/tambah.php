
<?php
include "../config/koneksi.php";

$pesan = "";

if (isset($_POST['simpan'])) {
    $nama_produk = trim($_POST['nama_produk']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    if ($nama_produk == "" && $harga == "" && $stok == "") {
        $pesan = "Semua data wajib diisi!";
    } elseif ($nama_produk == "" && $harga == "") {
        $pesan = "Nama produk dan harga wajib diisi!";
    } elseif ($nama_produk == "" && $stok == "") {
        $pesan = "Nama produk dan stok wajib diisi!";
    } elseif ($harga == "" && $stok == "") {
        $pesan = "Harga dan stok wajib diisi!";
    } elseif ($nama_produk == "") {
        $pesan = "Nama produk harus diisi!";
    } elseif ($harga == "") {
        $pesan = "Harga harus diisi!";
    } elseif ($stok == "") {
        $pesan = "Stok harus diisi!";
    } elseif (!is_numeric($harga) || floor($harga) != $harga) {
        $pesan = "Harga harus angka. Data tidak tersimpan.";
    } elseif (!is_numeric($stok) || floor($stok) != $stok) {
        $pesan = "Stok harus angka.";
    } elseif ($harga <= 0 || $stok <= 0) {
        $pesan = "Harga dan stok harus lebih besar dari 0!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sii", $nama_produk, $harga, $stok);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?status=berhasil");
            exit;
        } else {
            $pesan = "Produk gagal disimpan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4 py-3">
    <a class="navbar-brand fw-bold" href="../index.php">SIMASET</a>
    <span class="text-white">Admin</span>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block bg-primary min-vh-100 p-3">
            <p class="text-white-50 small fw-bold mt-2 mb-3">MENU UTAMA</p>

            <a href="../index.php" class="btn btn-outline-light w-100 text-start mb-2 rounded-3">
                <i class="bi bi-grid-fill me-2"></i> Dashboard
            </a>

            <a href="../pengguna/index.php" class="btn btn-outline-light w-100 text-start mb-2 rounded-3">
                <i class="bi bi-people-fill me-2"></i> Data Pengguna
            </a>

            <a href="index.php" class="btn btn-light text-primary w-100 text-start mb-2 rounded-3">
                <i class="bi bi-box-fill me-2"></i> Data Produk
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
                <a href="../index.php"
                class="btn btn-outline-light w-100 text-start mb-2">
                    Dashboard
                </a>

                <a href="../pengguna/index.php"
                class="btn btn-outline-light w-100 text-start mb-2">
                    Data Pengguna
                </a>

                <a href="index.php"
                class="btn btn-light text-primary w-100 text-start">
                    Data Produk
                </a>
            </div>
        </div>

        <!-- Konten -->
        <div class="col-12 col-lg-10 p-4">

            <!-- Header -->
            <div class="card border-0 rounded-4 shadow-sm bg-primary-subtle mb-4">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold text-primary">Tambah Produk</h2>
                        <p class="text-secondary mb-0">Masukkan informasi produk baru.</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">

                    <?php if ($pesan != "") { ?>
                        <div class="alert alert-danger rounded-3">
                            <?php echo htmlspecialchars($pesan); ?>
                        </div>
                    <?php } ?>

                    <form method="POST" novalidate>

                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control rounded-3"
                            placeholder="Masukkan nama produk"
                            maxlength="100"
                            value="<?php echo htmlspecialchars($_POST['nama_produk'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="text" name="harga" class="form-control rounded-3"
                            placeholder="Masukkan harga produk"
                            value="<?php echo htmlspecialchars($_POST['harga'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="text" name="stok" class="form-control rounded-3"
                            placeholder="Masukkan jumlah stok"
                            min="1"
                            value="<?php echo htmlspecialchars($_POST['stok'] ?? ''); ?>">
                    </div>

                        <button type="submit" name="simpan" class="btn btn-primary rounded-3 px-4">
                            Simpan
                        </button>
                        <a href="index.php" class="btn btn-light border rounded-3 px-4 ms-2">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>