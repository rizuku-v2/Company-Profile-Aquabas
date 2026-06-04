<?php
require_once 'includes/db.php';

$page_title = "Produk Kami | Aqua-Bas";
$css_files = [];
$js_files = ['produk.js'];

$query_produk = mysqli_query($conn, "SELECT * FROM produk");

require_once 'includes/header.php';
require_once 'includes/navbar.php';

$placeholder = "data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiB2aWV3Qm94PSIwIDAgNDAwIDMwMCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0iI2UyZThmMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0ic2Fucy1zZXJpZiIgZm9udC1zaXplPSIyMCIgZmlsbD0iIzY0NzQ4YiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkdhbWJhciBCZWx1bSBUZXJzZWRpYTwvdGV4dD48L3N2Zz4=";
?>

<section class="bg-blue-100 dark:bg-gray-800 py-16 transition-colors duration-300">
    <div class="container mx-auto px-4 text-center reveal">
        <h1 class="text-4xl md:text-5xl font-bold text-blue-900 dark:text-blue-100 mb-4">Katalog Produk</h1>
        <p class="text-xl text-orange-500 dark:text-orange-400 font-medium">Temukan Varian Favoritmu!</p>
    </div>
</section>

<section class="py-16 bg-blue-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-center gap-4 mb-12 reveal">
            <button class="filter-btn bg-orange-500 text-white px-8 py-2 rounded-full font-semibold transition-colors duration-300 shadow-md border border-transparent" data-filter="all">Semua</button>
            <button class="filter-btn bg-white dark:bg-gray-800 text-blue-900 dark:text-gray-200 px-8 py-2 rounded-full font-semibold shadow-md transition-colors duration-300 border border-gray-200 dark:border-gray-700 hover:border-orange-500" data-filter="Minuman">Minuman</button>
            <button class="filter-btn bg-white dark:bg-gray-800 text-blue-900 dark:text-gray-200 px-8 py-2 rounded-full font-semibold shadow-md transition-colors duration-300 border border-gray-200 dark:border-gray-700 hover:border-orange-500" data-filter="Snack">Snack</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ($row = mysqli_fetch_assoc($query_produk)): ?>
            <div class="produk-card bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden transform hover:-translate-y-2 transition-all duration-300 border border-gray-100 dark:border-gray-700 reveal" data-category="<?= htmlspecialchars($row['kategori']) ?>">
                <div class="relative h-56 overflow-hidden">
                    <img src="assets/img/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110" onerror="this.src='<?= $placeholder ?>'">
                    <div class="absolute top-4 left-4 animate-float">
                        <span class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm text-blue-800 dark:text-blue-300 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                            <?= htmlspecialchars($row['kategori']) ?>
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-1">
                        <?= htmlspecialchars($row['nama_produk']) ?> 
                    </h3>
                    <p class="text-sm text-orange-500 dark:text-orange-400 font-bold mb-3 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                        Varian: <?= htmlspecialchars($row['varian']) ?>
                    </p>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-6 line-clamp-3">
                        <?= htmlspecialchars($row['deskripsi']) ?>
                    </p>
                    <div class="flex justify-between items-center border-t border-gray-100 dark:border-gray-700 pt-4">
                        <p class="text-blue-900 dark:text-blue-300 font-bold text-xl">
                            Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                        </p>
                        <button onclick="pesanSekarang('<?= htmlspecialchars($row['nama_produk']) ?>', '<?= htmlspecialchars($row['varian']) ?>')" class="btn-keranjang bg-orange-400 hover:bg-orange-500 text-white h-10 w-10 flex items-center justify-center rounded-full transition-all duration-300 shadow-md hover:shadow-orange-300 hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>