<?php
require_once 'includes/db.php';

$page_title = "Beranda | Aqua-Bas";
$css_files = [];
$js_files = ['home.js'];

$query_profil = mysqli_query($conn, "SELECT deskripsi FROM profil_perusahaan LIMIT 1");
$profil = mysqli_fetch_assoc($query_profil);

$query_produk = mysqli_query($conn, "SELECT * FROM produk LIMIT 3");

require_once 'includes/header.php';
require_once 'includes/navbar.php';

$placeholder = "data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiB2aWV3Qm94PSIwIDAgNDAwIDMwMCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0iI2UyZThmMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0ic2Fucy1zZXJpZiIgZm9udC1zaXplPSIyMCIgZmlsbD0iIzY0NzQ4YiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkdhbWJhciBCZWx1bSBUZXJzZWRpYTwvdGV4dD48L3N2Zz4=";
?>

<section class="bg-blue-50 dark:bg-gray-900 py-20 lg:py-32 relative overflow-hidden transition-colors duration-300">
    <div class="absolute top-0 left-0 w-64 h-64 bg-blue-200 dark:bg-blue-800 rounded-full mix-blend-multiply dark:mix-blend-overlay filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-orange-200 dark:bg-orange-800 rounded-full mix-blend-multiply dark:mix-blend-overlay filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    
    <div class="container mx-auto px-4 text-center relative z-10 reveal">
        <span class="animate-float bg-orange-100 dark:bg-orange-900 text-orange-600 dark:text-orange-300 px-4 py-1 rounded-full text-sm font-semibold tracking-wide uppercase mb-4 inline-block">Jajanan Kekinian Mahasiswa</span>
        <h1 class="text-5xl md:text-7xl font-extrabold text-blue-900 dark:text-blue-100 mb-6 tracking-tight">
            Selamat Datang di <span class="text-gradient">Aqua-Bas</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 mb-10 font-medium max-w-2xl mx-auto">
            Sensasi kombinasi sempurna! Segarnya es aquarium yang beda, dan renyahnya basreng yang nendang.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="produk.php" class="font-bold py-3 px-8 rounded-full shadow-lg transition-transform transform hover:-translate-y-1" style="background-color: #f97316; color: #ffffff;">
                Jelajahi Menu Kami
            </a>
            <a href="tentang.php" class="bg-white dark:bg-gray-800 text-blue-900 dark:text-blue-200 border border-blue-200 dark:border-gray-700 hover:bg-blue-50 dark:hover:bg-gray-700 font-bold py-3 px-8 rounded-full shadow transition-colors">
                Cerita Kami
            </a>
        </div>
    </div>
</section>

<section class="py-20 bg-white dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center bg-blue-50 dark:bg-gray-700 p-10 rounded-3xl shadow-sm reveal">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-blue-200 dark:text-gray-600 mb-4 mx-auto animate-float" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
            <h2 class="text-3xl font-bold text-blue-900 dark:text-blue-200 mb-6">Mengenal Aqua-Bas</h2>
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed text-lg mb-8">
                <?= $profil ? htmlspecialchars($profil['deskripsi']) : "Deskripsi belum tersedia." ?>
            </p>
            <a href="tentang.php" class="inline-flex items-center text-orange-500 dark:text-orange-400 font-semibold hover:text-orange-600 dark:hover:text-orange-300 group">
                Baca Selengkapnya 
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </a>
        </div>
    </div>
</section>

<section class="py-20 bg-orange-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16 reveal">
            <h2 class="text-4xl font-bold text-blue-900 dark:text-blue-100 mb-4">Menu Andalan Kami</h2>
            <div class="w-24 h-1 bg-orange-400 mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <?php while ($row = mysqli_fetch_assoc($query_produk)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden transform hover:-translate-y-2 transition-all duration-300 border border-gray-100 dark:border-gray-700 reveal">
                <div class="relative h-56 overflow-hidden">
                    <img src="assets/img/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110" onerror="this.src='<?= $placeholder ?>'">
                    <div class="absolute top-4 left-4 animate-float">
                        <span class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm text-blue-800 dark:text-blue-300 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                            <?= htmlspecialchars($row['kategori']) ?>
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-1">
                        <?= htmlspecialchars($row['nama_produk']) ?>
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Varian: <?= htmlspecialchars($row['varian']) ?></p>
                    <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <p class="text-orange-500 dark:text-orange-400 font-extrabold text-xl">
                            Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                        </p>
                        <a href="produk.php" class="text-blue-900 dark:text-blue-300 hover:text-orange-500 dark:hover:text-orange-400 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="text-center mt-16 reveal">
            <a href="produk.php" class="inline-flex items-center justify-center text-white font-bold py-3 px-10 rounded-full shadow-lg transition-colors" style="background-color: #1e3a8a;">
                Lihat Semua Katalog 
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>