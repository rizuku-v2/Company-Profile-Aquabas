<?php
require_once 'includes/db.php';

$page_title = "Tim Kami | Aqua-Bas";
$css_files = [];
$js_files = ['tim.js'];

$query_tim = mysqli_query($conn, "SELECT * FROM tim");

require_once 'includes/header.php';
require_once 'includes/navbar.php';

$placeholder = "data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiB2aWV3Qm94PSIwIDAgNDAwIDMwMCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0iI2UyZThmMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0ic2Fucy1zZXJpZiIgZm9udC1zaXplPSIyMCIgZmlsbD0iIzY0NzQ4YiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkdhbWJhciBCZWx1bSBUZXJzZWRpYTwvdGV4dD48L3N2Zz4=";
?>

<section class="bg-blue-100 dark:bg-gray-800 py-16 transition-colors duration-300">
    <div class="container mx-auto px-4 text-center reveal">
        <h1 class="text-4xl md:text-5xl font-bold text-blue-900 dark:text-blue-100 mb-4">Tim Kami</h1>
        <p class="text-xl text-orange-500 dark:text-orange-400 font-medium">Orang-orang Hebat di Balik Aqua-Bas</p>
    </div>
</section>

<section class="py-16 bg-blue-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <?php while ($row = mysqli_fetch_assoc($query_tim)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden transform hover:-translate-y-2 transition-all duration-300 border border-gray-100 dark:border-gray-700 reveal">
                <img src="assets/img/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>" class="w-full h-72 object-cover object-top" onerror="this.src='<?= $placeholder ?>'">
                <div class="p-6 text-center">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-1"><?= htmlspecialchars($row['nama']) ?></h3>
                    <p class="text-orange-500 dark:text-orange-400 font-semibold mb-4"><?= htmlspecialchars($row['jabatan']) ?></p>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed border-t border-gray-100 dark:border-gray-700 pt-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 inline mr-2 text-blue-400 dark:text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        <?= htmlspecialchars($row['tugas']) ?>
                    </p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>