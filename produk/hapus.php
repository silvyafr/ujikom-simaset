<?php
include "../config/koneksi.php";

$id = $_GET['id'] ?? '';

if (!ctype_digit($id) || $id == '') {
    die("ID produk tidak valid!");
}

$stmt = mysqli_prepare($conn, "DELETE FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?status=dihapus");
    exit;
} else {
    echo "Produk gagal dihapus!";
}
?>