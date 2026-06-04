<?php
// 1. Sambungkan ke database
include("koneksi.php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 2. Ambil semua data dari tabel stok
$query = "SELECT * FROM stok ORDER BY id DESC";
$sql = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Stok Bahan Kopi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#fff8f3] text-[#3c2a21] font-sans pb-20">

    <nav class="bg-white p-4 flex justify-between items-center shadow-sm sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <a href="dashboard.php" class="mr-1">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h1 class="font-bold text-lg">Semua Stok Bahan</h1>
        </div>
        <a href="edit-item.php" class="text-[#3c2a21]">
            <i data-lucide="plus-circle" class="w-6 h-6"></i>
        </a>
    </nav>

    <main class="p-4 space-y-4">
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-3 rounded-xl text-xs font-medium flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4"></i> Data berhasil diperbarui!
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-2xl border border-[#e2d9ce] shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#fcf8f4] border-b border-[#e2d9ce] text-xs font-bold uppercase tracking-wider opacity-60 text-[#3c2a21]">
                        <th class="p-4">Bahan</th>
                        <th class="p-4 text-center">Stok</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f5ede4]">
                    <?php
                    if (mysqli_num_rows($sql) == 0) {
                        echo "<tr><td colspan='3' class='p-8 text-center opacity-50 italic'>Belum ada data stok bahan bar.</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_array($sql)) {
                            // Cek apakah stok di bawah batas minimum
                            $is_low = ($row['jumlah'] <= $row['batas_minimum']);
                    ?>
                            <tr class="hover:bg-[#fffcf9] transition-colors">
                                <td class="p-4">
                                    <div class="font-bold"><?php echo $row['nama_bahan']; ?></div>
                                    <div class="text-[11px] opacity-50 capitalize"><?php echo $row['kategori']; ?></div>
                                </td>
                                <td class="p-4 text-center font-semibold">
                                    <span class="<?php echo $is_low ? 'text-red-500 font-bold' : 'text-[#3c2a21]'; ?>">
                                        <?php echo $row['jumlah']; ?>
                                    </span>
                                    <span class="text-xs opacity-50 font-normal ml-0.5"><?php echo $row['satuan']; ?></span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center items-center gap-3">
                                        <a href="edit-item.php?id=<?php echo $row['id']; ?>" class="text-blue-500 hover:text-blue-700">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        <a href="proses-hapus.php?id=<?php echo $row['id']; ?>" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus bahan ini?');" 
                                           class="text-red-500 hover:text-red-700">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="fixed bottom-0 left-0 right-0 bg-white border-t border-[#e2d9ce] flex justify-around p-3">
        <a href="dashboard.php" class="flex flex-col items-center opacity-40">
            <i data-lucide="layout-dashboard" class="w-6 h-6"></i><span class="text-[10px]">Dashboard</span>
        </a>
        <a href="stock.php" class="flex flex-col items-center text-[#3c2a21]">
            <i data-lucide="package" class="w-6 h-6"></i><span class="text-[10px] font-bold">Stok</span>
        </a>
        <a href="history.php" class="flex flex-col items-center opacity-40">
            <i data-lucide="history" class="w-6 h-6"></i><span class="text-[10px]">Riwayat</span>
        </a>
    </footer>

    <script>lucide.createIcons();</script>
</body>
</html>