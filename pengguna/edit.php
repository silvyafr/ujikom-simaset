<?php
include "../config/koneksi.php";

$id = $_GET['id'] ?? '';

if (!ctype_digit($id) || $id == '') {
    die("ID pengguna tidak valid!");
}

$stmt = mysqli_prepare($conn, "SELECT * FROM pengguna WHERE id_pengguna = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pengguna tidak ditemukan!");
}

$pesan = "";

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);

    if ($nama == "" || $email == "") {
        $pesan = "Nama dan email wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid!";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id_pengguna FROM pengguna WHERE email = ? AND id_pengguna != ?");
        mysqli_stmt_bind_param($cek, "si", $email, $id);
        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {
            $pesan = "Email sudah digunakan pengguna lain!";
        } else {
            $update = mysqli_prepare($conn, "UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
            mysqli_stmt_bind_param($update, "ssi", $nama, $email, $id);

            if (mysqli_stmt_execute($update)) {
                header("Location: index.php?status=diupdate");
                exit;
            } else {
                $pesan = "Data gagal diperbarui!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna - SIMASET</title>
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

            <a href="index.php" class="btn btn-light text-primary w-100 text-start mb-2 rounded-3">
                <i class="bi bi-people-fill me-2"></i> Data Pengguna
            </a>

            <a href="../produk/index.php" class="btn btn-outline-light w-100 text-start mb-2 rounded-3">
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

                <a href="index.php"
                class="btn btn-light text-primary w-100 text-start mb-2">
                    Data Pengguna
                </a>

                <a href="../produk/index.php"
                class="btn btn-outline-light w-100 text-start">
                    Data Produk
                </a>
            </div>
        </div>

        <!-- Konten -->
        <div class="col-12 col-lg-10 p-4">

            <!-- Header -->
            <div class="card border-0 rounded-4 shadow-sm bg-primary-subtle mb-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold text-primary">Edit Pengguna</h2>
                    <p class="text-secondary mb-0">Perbarui informasi pengguna.</p>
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

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control rounded-3"
                                placeholder="Masukkan nama pengguna"
                                maxlength="100" required
                                value="<?php echo htmlspecialchars($_POST['nama'] ?? $data['nama']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control rounded-3"
                                placeholder="Masukkan alamat email"
                                maxlength="100" required
                                value="<?php echo htmlspecialchars($_POST['email'] ?? $data['email']); ?>">
                        </div>

                        <button type="submit" name="update" class="btn btn-primary rounded-3 px-4">
                            Update
                        </button>

                        <a href="index.php" class="btn btn-light border rounded-3 px-4">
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