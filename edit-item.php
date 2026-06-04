<?php
// 1. Sambungkan ke database terlebih dahulu
include("koneksi.php");

// 2. Inisialisasi variabel awal dengan nilai kosong/default (untuk mode TAMBAH)
$id = "";
$nama_bahan = "";
$kategori = "";
$jumlah = "0";
$satuan = "gr";
$batas_minimum = "";
$judul_halaman = "Tambah Bahan";

// 3. Cek apakah ada parameter 'id' di URL (artinya user masuk mode EDIT)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $judul_halaman = "Edit Bahan"; // Ubah judul halaman menjadi Edit

    // Ambil data bahan lama dari database berdasarkan ID tersebut
    $query = "SELECT * FROM stok WHERE id = $id";
    $sql = mysqli_query($koneksi, $query);
    
    // Jika data ditemukan, masukkan ke dalam variabel untuk ditampilkan di form
    if (mysqli_num_rows($sql) > 0) {
        $data = mysqli_fetch_assoc($sql);
        $nama_bahan    = $data['nama_bahan'];
        $kategori      = $data['kategori'];
        $jumlah        = $data['jumlah'];
        $satuan        = $data['satuan'];
        $batas_minimum = $data['batas_minimum'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul_halaman; ?> - Espresso Inventory</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#fff8f3] text-[#3c2a21] font-sans pb-24">

    <!-- Navbar -->
    <nav class="bg-white p-4 flex justify-between items-center shadow-sm sticky top-0 z-50">

        <div class="flex items-center gap-4">
            <a href="stock.php" class="p-1 hover:bg-[#fcf2e7] rounded-lg transition-colors">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>

            <!-- Judul Navigasi Dinamis -->
            <h1 class="font-bold text-lg">
                <?php echo $judul_halaman; ?>
            </h1>
        </div>

        <div class="flex items-center gap-3">
            <i data-lucide="coffee" class="w-5 h-5"></i>
            <i data-lucide="bell" class="w-5 h-5"></i>
        </div>

    </nav>

    <!-- Form Container -->
    <main class="px-4 mt-6">

        <!-- Form dialihkan ke proses-edit.php untuk menangani Tambah & Update sekaligus -->
        <form action="proses-edit.php" method="POST" class="bg-white p-6 rounded-3xl border border-[#e2d9ce] shadow-sm space-y-6">

            <!-- INPUT TERSEMBUNYI (HIDDEN): Untuk menyimpan ID saat mode Edit. Kalau mode Tambah, nilainya kosong -->
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <!-- Informasi Umum -->
            <div class="space-y-4">

                <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-40 border-b border-[#e2d9ce] pb-2">
                    Informasi Umum
                </h3>

                <div>
                    <label class="block text-xs font-bold mb-2">
                        Nama Bahan
                    </label>
                    <!-- Atribut value dicetak secara dinamis dari PHP -->
                    <input
                        type="text"
                        name="nama_bahan"
                        value="<?php echo $nama_bahan; ?>"
                        placeholder="Contoh: Arabica Gayo 1kg"
                        class="w-full bg-[#fcf2e7]/30 border border-[#e2d9ce] rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-[#3c2a21]/10" 
                        required>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-2">
                        Kategori
                    </label>

                    <div class="relative">
                        <select
                            name="kategori"
                            class="w-full bg-[#fcf2e7]/30 border border-[#e2d9ce] rounded-xl py-3 px-4 appearance-none focus:outline-none focus:ring-2 focus:ring-[#3c2a21]/10" 
                            required>
                            <option value="">Pilih Kategori</option>
                            <!-- Logika Ternary PHP digunakan untuk memberikan efek otomatis 'selected' pada data kategori lama -->
                            <option value="Biji Kopi" <?php echo ($kategori == 'Biji Kopi') ? 'selected' : ''; ?>>Biji Kopi</option>
                            <option value="Susu / Dairy" <?php echo ($kategori == 'Susu / Dairy') ? 'selected' : ''; ?>>Susu / Dairy</option>
                            <option value="Pemanis" <?php echo ($kategori == 'Pemanis') ? 'selected' : ''; ?>>Pemanis</option>
                            <option value="Lainnya" <?php echo ($kategori == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>

                        <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 opacity-40 pointer-events-none"></i>
                    </div>
                </div>

            </div>

            <!-- Pengukuran & Stok -->
            <div class="space-y-4">

                <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-40 border-b border-[#e2d9ce] pb-2">
                    Pengukuran & Stok
                </h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-2">
                            Jumlah Stok
                        </label>
                        <input
                            type="number"
                            name="jumlah"
                            value="<?php echo $jumlah; ?>"
                            class="w-full bg-[#fcf2e7]/30 border border-[#e2d9ce] rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-[#3c2a21]/10" 
                            required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold mb-2">
                            Satuan
                        </label>

                        <div class="relative">
                            <select
                                name="satuan"
                                class="w-full bg-[#fcf2e7]/30 border border-[#e2d9ce] rounded-xl py-3 px-4 appearance-none focus:outline-none focus:ring-2 focus:ring-[#3c2a21]/10"
                                required>
                                <!-- Logika Ternary PHP untuk menandai satuan lama yang tersimpan -->
                                <option value="gr" <?php echo ($satuan == 'gr') ? 'selected' : ''; ?>>Gram (gr)</option>
                                <option value="ml" <?php echo ($satuan == 'ml') ? 'selected' : ''; ?>>Mililiter (ml)</option>
                                <option value="pcs" <?php echo ($satuan == 'pcs') ? 'selected' : ''; ?>>Pcs</option>
                            </select>

                            <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 opacity-40 pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-2">
                        Batas Minimum
                    </label>

                    <div class="relative">
                        <input
                            type="number"
                            name="batas_minimum"
                            value="<?php echo $batas_minimum; ?>"
                            placeholder="Contoh: 100"
                            class="w-full bg-[#fcf2e7]/30 border border-[#e2d9ce] rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-[#3c2a21]/10" 
                            required>

                        <i data-lucide="alert-circle" class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-orange-400 opacity-60"></i>
                    </div>

                    <p class="text-[10px] opacity-50 italic mt-2">
                        * Sistem akan memberi peringatan jika stok berada di bawah batas minimum.
                    </p>
                </div>

            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 space-y-3">
                <button
                    type="submit"
                    name="simpan"
                    class="w-full bg-[#3c2a21] text-white py-4 rounded-xl font-bold shadow-lg hover:bg-[#2b1e17] transition-colors">
                    Simpan Bahan
                </button>

                <a href="stock.php" class="block text-center border border-[#e2d9ce] py-4 rounded-xl text-sm font-bold opacity-60 hover:opacity-100 transition-opacity">
                    Batal
                </a>
            </div>

        </form>

    </main>

    <!-- Bottom Navigation -->
    <footer class="fixed bottom-0 left-0 right-0 bg-white border-t border-[#e2d9ce] flex justify-around p-3 pb-6">

        <a href="dashboard.php" class="flex flex-col items-center opacity-40">
            <i data-lucide="layout-dashboard" class="w-6 h-6"></i>
            <span class="text-[10px] mt-1">Dashboard</span>
        </a>

        <a href="stock.php" class="flex flex-col items-center text-[#3c2a21]">
            <div class="bg-[#fcf2e7] px-4 py-1.5 rounded-xl flex flex-col items-center">
                <i data-lucide="package" class="w-6 h-6"></i>
                <span class="text-[10px] mt-1 font-bold">Stok</span>
            </div>
        </a>

        <a href="history.php" class="flex flex-col items-center opacity-40">
            <i data-lucide="history" class="w-6 h-6"></i>
            <span class="text-[10px] mt-1">Riwayat</span>
        </a>

    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>

</body>
</html>