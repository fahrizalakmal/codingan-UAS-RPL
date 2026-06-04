<?php
// 1. Hubungkan ke database
include("koneksi.php");

// 2. Cek apakah tombol simpan sudah diklik
if (isset($_POST['simpan'])) {
    
    // Ambil data dari elemen form HTML
    $id        = $_POST['id'];
    $nama_bahan= $_POST['nama_bahan'];
    $kategori  = $_POST['kategori'];
    $jumlah    = $_POST['jumlah'];        
    $satuan    = $_POST['satuan'];        
    $batas_minimum = $_POST['batas_minimum']; // Menggunakan nama sesuai database

    // 3. Logika: Mode TAMBAH BARU atau Mode UPDATE
    if (empty($id)) {
        // MENGGUNAKAN KOLOM ASLI DATABASE: jumlah dan batas_minimum
        $query = "INSERT INTO stok (nama_bahan, kategori, jumlah, satuan, batas_minimum) 
                  VALUES ('$nama_bahan', '$kategori', '$jumlah', '$satuan', '$batas_minimum')";
    } else {
        // MENGGUNAKAN KOLOM ASLI DATABASE: jumlah dan batas_minimum
        $query = "UPDATE stok SET 
                  nama_bahan    = '$nama_bahan', 
                  kategori      = '$kategori', 
                  jumlah        = '$jumlah', 
                  satuan        = '$satuan', 
                  batas_minimum = '$batas_minimum' 
                  WHERE id = $id";
    }

    // 4. Jalankan perintah ke server MySQL
    $hasil = mysqli_query($koneksi, $query);

    // 5. Jika sukses, kembalikan ke halaman stock.php
    if ($hasil) {
        header("Location: stock.php?status=sukses");
        exit();
    } else {
        die("Gagal memproses data ke database: " . mysqli_error($koneksi));
    }

} else {
    die("Akses dilarang...");
}
?>