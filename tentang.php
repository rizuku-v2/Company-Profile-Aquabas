<?php
require_once 'includes/db.php';

$page_title = "Tentang Kami | Aqua-Bas";
$css_files = [];
$js_files = ['tentang.js'];

$query_profil = mysqli_query($conn, "SELECT * FROM profil_perusahaan LIMIT 1");
$profil = mysqli_fetch_assoc($query_profil);

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<section class="bg-blue-100 dark:bg-gray-800 py-16 transition-colors duration-300">
    <div class="container mx-auto px-4 text-center reveal">
        <h1 class="text-4xl md:text-5xl font-bold text-blue-900 dark:text-blue-100 mb-4">Tentang Kami</h1>
        <p class="text-xl text-orange-500 dark:text-orange-400 font-medium">Mengenal Lebih Dekat Perjalanan Aqua-Bas</p>
    </div>
</section>

<section class="py-16 bg-blue-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto reveal">
            <h2 class="text-3xl font-bold text-blue-900 dark:text-blue-100 mb-6 border-b-4 border-orange-400 pb-2 inline-block">Profil Perusahaan</h2>
            <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-lg mb-12 text-justify">
                <?= $profil ? $profil['deskripsi'] : "Data belum tersedia." ?>
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-md hover:shadow-lg transition-all duration-300 border-t-4 border-blue-400 dark:border-blue-500 reveal">
                    <div class="mb-4 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-blue-400 dark:text-blue-500 animate-float" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-blue-900 dark:text-blue-100 mb-4 text-center">Visi</h3>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-center">
                        <?= $profil ? $profil['visi'] : "-" ?>
                    </p>
                </div>

                <div class="bg-orange-50 dark:bg-gray-800 rounded-2xl p-8 shadow-md hover:shadow-lg transition-all duration-300 border-t-4 border-orange-400 reveal">
                    <div class="mb-4 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-orange-400 animate-float" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10" stroke-width="2"/><circle cx="12" cy="12" r="6" stroke-width="2"/><circle cx="12" cy="12" r="2" stroke-width="2"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-orange-500 dark:text-orange-400 mb-4 text-center">Misi</h3>
                    <div class="text-gray-700 dark:text-gray-300 leading-relaxed space-y-2">
                        <?= $profil ? $profil['misi'] : "-" ?>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-md hover:shadow-lg transition-all duration-300 border-t-4 border-blue-400 dark:border-blue-500 reveal">
                    <div class="mb-4 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-blue-400 dark:text-blue-500 animate-float" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-blue-900 dark:text-blue-100 mb-4 text-center">Cita-cita</h3>
                    <div class="text-gray-700 dark:text-gray-300 leading-relaxed space-y-2">
                        <?= $profil ? $profil['cita_cita'] : "-" ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>