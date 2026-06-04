<?php
include("koneksi.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query hapus data berdasarkan id
    $query = "DELETE FROM stok WHERE id=$id";
    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        header("Location: stock.php?status=hapus-sukses");
        exit();
    } else {
        header("Location: stock.php?status=hapus-gagal");
        exit();
    }
} else {
    die("Akses dilarang...");
}
?>