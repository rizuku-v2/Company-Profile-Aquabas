<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="bg-white dark:bg-gray-900 text-blue-900 dark:text-gray-100 shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            
            <a href="index.php" class="text-2xl font-extrabold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-500" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.5C16.1421 21.5 19.5 18.1421 19.5 14C19.5 9.85786 12 2.5 12 2.5C12 2.5 4.5 9.85786 4.5 14C4.5 18.1421 7.85786 21.5 12 21.5Z"/></svg>
                Aqua-Bas
            </a>

            <div class="hidden md:flex space-x-8 font-semibold items-center">
                <a href="index.php" class="<?= $current_page == 'index.php' ? 'text-orange-500 border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500 transition-colors' ?>">Beranda</a>
                <a href="tentang.php" class="<?= $current_page == 'tentang.php' ? 'text-orange-500 border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500 transition-colors' ?>">Tentang Kami</a>
                <a href="produk.php" class="<?= $current_page == 'produk.php' ? 'text-orange-500 border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500 transition-colors' ?>">Produk</a>
                <a href="tim.php" class="<?= $current_page == 'tim.php' ? 'text-orange-500 border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500 transition-colors' ?>">Tim</a>
                
                <button id="theme-toggle" class="focus:outline-none ml-4 transition-colors">
                </button>
            </div>

            <div class="md:hidden flex items-center gap-4">
                <button id="theme-toggle-mobile" class="focus:outline-none transition-colors">
                </button>
                <button id="mobile-menu-btn" class="hover:text-orange-500 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
            </div>

        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-blue-50 dark:bg-gray-800 px-4 pt-2 pb-4 space-y-2 border-t border-gray-200 dark:border-gray-700">
        <a href="index.php" class="block py-2 text-sm font-bold <?= $current_page == 'index.php' ? 'text-orange-500' : 'hover:text-orange-500' ?>">Beranda</a>
        <a href="tentang.php" class="block py-2 text-sm font-bold <?= $current_page == 'tentang.php' ? 'text-orange-500' : 'hover:text-orange-500' ?>">Tentang Kami</a>
        <a href="produk.php" class="block py-2 text-sm font-bold <?= $current_page == 'produk.php' ? 'text-orange-500' : 'hover:text-orange-500' ?>">Produk</a>
        <a href="tim.php" class="block py-2 text-sm font-bold <?= $current_page == 'tim.php' ? 'text-orange-500' : 'hover:text-orange-500' ?>">Tim</a>
    </div>
</nav>