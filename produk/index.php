<?php
include "../config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4 py-3">
    <a class="navbar-brand fw-bold" href="../index.php">
        SIMASET
    </a>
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

        <div class="card border-0 rounded-4 shadow-sm bg-primary-subtle mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-primary">Data Produk</h2>
                <p class="text-secondary mb-0">Kelola produk dan stok makanan.</p>
            </div>

            <a href="../index.php" class="btn btn-light border rounded-3 px-4">
                Kembali
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

        <?php if (isset($_GET['status'])) { ?>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data produk berhasil diproses.',
            confirmButtonText: 'OK'
        });
        </script>

        <?php } ?>

            <div class="mb-3 text-end">
                <a href="tambah.php" class="btn btn-primary rounded-3">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </a>
            </div>
            
        <div class="table-responsive"> 
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                        <?php
                        $no = 1;

                        if (mysqli_num_rows($query) == 0) {
                            echo "<tr><td colspan='5' class='text-center text-secondary py-4'>Data produk masih kosong.</td></tr>";
                        } else {
                            while ($data = mysqli_fetch_assoc($query)) {
                        ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($data['nama_produk']); ?></td>
                        <td>Rp<?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $data['stok']; ?></td>
                        <td>
                        <a href="edit.php?id=<?php echo $data['id_produk']; ?>"
                        class="btn btn-outline-warning btn-sm rounded-3">
                            Edit
                        </a>

                        <a href="hapus.php?id=<?php echo $data['id_produk']; ?>"
                        class="btn btn-outline-danger btn-sm rounded-3 hapus-produk">
                            Hapus
                        </a>
                    </td>
                    </tr>
                    <?php
                            }
                        }
                        ?>
                        </tbody>
            </table>
        </div>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.hapus-produk').forEach(function(tombol) {
    tombol.addEventListener('click', function(e) {
        e.preventDefault();

        const url = this.href;

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data produk yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});
</script>


<?php
$pesan = "";

if (isset($_GET['status'])) {
    if ($_GET['status'] == 'berhasil') {
        $pesan = "Produk berhasil ditambahkan!";
    } elseif ($_GET['status'] == 'diupdate') {
        $pesan = "Produk berhasil diperbarui!";
    } elseif ($_GET['status'] == 'dihapus') {
        $pesan = "Produk berhasil dihapus!";
    }
}
?>

<?php if ($pesan != "") { ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: <?php echo json_encode($pesan); ?>,
    confirmButtonText: 'OK'
});
</script>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>