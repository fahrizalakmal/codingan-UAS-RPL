<?php
// Sambungkan ke database
include("koneksi.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Stok - Espresso Inventory</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#fff8f3] text-[#3c2a21] font-sans pb-24">

    <nav class="bg-white p-4 flex justify-between items-center shadow-sm sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <i data-lucide="coffee"></i>
            <h1 class="font-bold text-lg">Espresso Inventory</h1>
        </div>

        <button>
            <i data-lucide="bell"></i>
        </button>
    </nav>

    <header class="p-4 space-y-4">
        <div>
            <h2 class="text-2xl font-bold">Transaction History</h2>
            <p class="text-sm opacity-70">
                Monitoring recent stock status across the espresso bar.
            </p>
        </div>
    </header>

    <main class="px-4">

        <div class="space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-widest opacity-50">Daftar Log Stok Terbaru</h3>

            <div class="bg-white rounded-3xl border border-[#e2d9ce] overflow-hidden shadow-sm divide-y divide-[#e2d9ce]/50">

                <?php
                // Mengambil data berdasarkan ID terbesar
                $query_history = "SELECT * FROM stok ORDER BY id DESC";
                $sql_history = mysqli_query($koneksi, $query_history);

                if (mysqli_num_rows($sql_history) == 0) {
                    echo "<div class='p-6 text-center text-sm opacity-50 italic'>Belum ada log riwayat aktivitas.</div>";
                } else {
                    while ($log = mysqli_fetch_array($sql_history)) {
                        // Perbaikan logika menggunakan batas_min sesuai struktur phpMyAdmin
                        $isLow = ($log['jumlah'] <= $log['batas_minimum']);
                        $bgIcon = $isLow ? 'bg-orange-50' : 'bg-emerald-50';
                        $textColor = $isLow ? 'text-orange-600' : 'text-emerald-600';
                        $iconName = $isLow ? 'alert-triangle' : 'check-circle';
                ?>
                        <div class="p-4 flex items-center justify-between hover:bg-[#fcf2e7]/10 transition-colors">
                            
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl <?php echo $bgIcon; ?> flex items-center justify-center <?php echo $textColor; ?>">
                                    <i data-lucide="<?php echo $iconName; ?>" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-sm text-[#3c2a21]"><?php echo $log['nama_bahan']; ?></p>
                                    <p class="text-[10px] opacity-50">Kategori: <?php echo $log['kategori']; ?></p>
                                </div>
                            </div>

                            <div class="text-right">
                                <span class="text-xs font-bold <?php echo $textColor; ?> bg-white border px-2.5 py-1 rounded-full shadow-sm">
                                    <?php echo $log['jumlah'] . " " . $log['satuan']; ?>
                                </span>
                                <p class="text-[9px] opacity-40 mt-1">Status Terpantau</p>
                            </div>

                        </div>
                <?php
                    }
                }
                ?>

            </div>
        </div>

        <button class="w-full mt-6 bg-[#fcf2e7] border border-[#e2d9ce] py-3.5 rounded-2xl text-xs font-bold flex items-center justify-center gap-2 opacity-70 hover:opacity-100 transition-opacity">
            Load More History
            <i data-lucide="chevron-down" class="w-4 h-4"></i>
        </button>

    </main>

    <footer class="fixed bottom-0 left-0 right-0 bg-white border-t border-[#e2d9ce] flex justify-around p-3 pb-6">

        <a href="dashboard.php" class="flex flex-col items-center opacity-40">
            <i data-lucide="layout-dashboard" class="w-6 h-6"></i>
            <span class="text-[10px] mt-1">Dashboard</span>
        </a>

        <a href="stock.php" class="flex flex-col items-center opacity-40">
            <i data-lucide="package" class="w-6 h-6"></i>
            <span class="text-[10px] mt-1">Stok</span>
        </a>

        <a href="history.php" class="flex flex-col items-center text-[#3c2a21]">
            <div class="bg-[#fcf2e7] px-4 py-1.5 rounded-xl flex flex-col items-center">
                <i data-lucide="history" class="w-6 h-6"></i>
                <span class="text-[10px] mt-1 font-bold">Riwayat</span>
            </div>
        </a>

    </footer>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>