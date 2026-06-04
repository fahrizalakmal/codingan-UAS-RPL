<?php
// 1. Sambungkan ke database
include("koneksi.php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 2. Hitung Total Jenis Bahan (Total Items)
$sql_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM stok");
$data_total = mysqli_fetch_assoc($sql_total);
$total_items = $data_total['total'];

// 3. Hitung Bahan yang Stoknya Menipis (jumlah <= batas_minimum)
$sql_menipis = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM stok WHERE jumlah <= batas_minimum");
$data_menipis = $sql_menipis ? mysqli_fetch_assoc($sql_menipis) : ['total' => 0];
$total_menipis = $data_menipis['total'];

// 4. Hitung Bahan yang Stoknya Aman (jumlah > batas_minimum)
$sql_aman = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM stok WHERE jumlah > batas_minimum");
$data_aman = $sql_aman ? mysqli_fetch_assoc($sql_aman) : ['total' => 0];
$total_aman = $data_aman['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Stok Kopi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#fff8f3] text-[#3c2a21] font-sans pb-20">

    <nav class="bg-white p-4 flex justify-between items-center shadow-sm sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <i data-lucide="coffee"></i>
            <h1 class="font-bold text-lg">Espresso Inventory</h1>
        </div>
        <button><i data-lucide="bell"></i></button>
    </nav>

    <main class="p-4 space-y-6">
        <section>
            <h2 class="text-2xl font-bold">Halo, Barista! 👋</h2>
            <p class="text-sm opacity-70">Berikut ringkasan operasional bar hari ini.</p>
        </section>

        <section class="grid grid-cols-3 gap-3">
            <div class="bg-white p-4 rounded-2xl border border-[#e2d9ce] shadow-sm flex flex-col justify-between min-h-[100px]">
                <span class="text-[10px] font-bold uppercase tracking-wider opacity-50">Total Items</span>
                <span class="text-2xl font-bold mt-2"><?php echo $total_items; ?></span>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-[#e2d9ce] shadow-sm flex flex-col justify-between min-h-[100px]">
                <span class="text-[10px] font-bold uppercase tracking-wider text-red-500">Low Stock</span>
                <span class="text-2xl font-bold text-red-600 mt-2"><?php echo $total_menipis; ?></span>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-[#e2d9ce] shadow-sm flex flex-col justify-between min-h-[100px]">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">All Good</span>
                <span class="text-2xl font-bold text-emerald-600 mt-2"><?php echo $total_aman; ?></span>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-widest opacity-50">Aksi Cepat</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="edit-item.php" class="bg-[#3c2a21] text-white p-4 rounded-2xl flex items-center gap-3 shadow-md font-bold text-sm">
                    <i data-lucide="plus" class="w-5 h-5"></i> Tambah Stok
                </a>
                <a href="stock.php" class="bg-white border border-[#e2d9ce] text-[#3c2a21] p-4 rounded-2xl flex items-center gap-3 shadow-sm font-bold text-sm">
                    <i data-lucide="package" class="w-5 h-5"></i> Lihat Semua
                </a>
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-[#e2d9ce] p-4 shadow-sm space-y-4">
            <div class="flex justify-between items-center border-b border-[#e2d9ce] pb-3">
                <h3 class="text-xs font-bold uppercase tracking-widest opacity-50 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                    Perlu Perhatian (Low Stock)
                </h3>
            </div>
            <div class="space-y-3 text-sm">
                <?php
                // Query menggunakan nama kolom asli: jumlah dan batas_minimum
                $sql_list = mysqli_query($koneksi, "SELECT * FROM stok WHERE jumlah <= batas_minimum ORDER BY jumlah ASC");
                
                if (!$sql_list || mysqli_num_rows($sql_list) == 0) {
                    echo "<p class='text-xs opacity-50 italic text-center py-2'>🎉 Luar biasa, semua stok aman!</p>";
                } else {
                    while ($row = mysqli_fetch_array($sql_list)) {
                ?>
                        <div class="flex justify-between items-center">
                            <span><?php echo $row['nama_bahan']; ?></span>
                            <span class="text-red-500 font-bold">
                                <?php echo $row['jumlah'] . " " . $row['satuan']; ?>
                            </span>
                        </div>
                <?php
                    }
                }
                ?>
            </div>
        </section>
    </main>

    <footer class="fixed bottom-0 left-0 right-0 bg-white border-t border-[#e2d9ce] flex justify-around p-3">
        <a href="dashboard.php" class="flex flex-col items-center text-[#3c2a21]">
            <i data-lucide="layout-dashboard" class="w-6 h-6"></i><span class="text-[10px] font-bold">Dashboard</span>
        </a>
        <a href="stock.php" class="flex flex-col items-center opacity-40">
            <i data-lucide="package" class="w-6 h-6"></i><span class="text-[10px]">Stok</span>
        </a>
        <a href="history.php" class="flex flex-col items-center opacity-40">
            <i data-lucide="history" class="w-6 h-6"></i><span class="text-[10px]">Riwayat</span>
        </a>
    </footer>

    <script>lucide.createIcons();</script>
</body>
</html>