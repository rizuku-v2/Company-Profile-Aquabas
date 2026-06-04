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

<!-- Hero Section -->
<section class="bg-blue-100 dark:bg-gray-800 py-16 transition-colors duration-300">
    <div class="container mx-auto px-4 text-center reveal">
        <h1 class="text-4xl md:text-5xl font-bold text-blue-900 dark:text-blue-100 mb-4">Tim Kami</h1>
        <p class="text-xl text-orange-500 dark:text-orange-400 font-medium">Orang-orang Hebat di Balik Aqua-Bas</p>
    </div>
</section>

<!-- Team Grid Section -->
<section class="py-16 bg-blue-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">

            <?php while ($row = mysqli_fetch_assoc($query_tim)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden border border-gray-100 dark:border-gray-700 reveal flex flex-col">

                <!-- Foto -->
                <div class="relative">
                    <img
                        src="assets/img/<?= htmlspecialchars($row['foto']) ?>"
                        alt="<?= htmlspecialchars($row['nama']) ?>"
                        class="w-full h-64 object-cover object-top"
                        onerror="this.src='<?= $placeholder ?>'"
                    >
                    <!-- Jabatan badge -->
                    <span class="absolute bottom-3 left-3 bg-orange-500 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                        <?= htmlspecialchars($row['jabatan']) ?>
                    </span>
                </div>

                <!-- Info Utama -->
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-1">
                        <?= htmlspecialchars($row['nama']) ?>
                    </h3>
                    <p class="text-blue-500 dark:text-blue-400 text-xs font-mono mb-3">
                        <?= $row['npm'] ? htmlspecialchars($row['npm']) : '<span class="italic text-gray-400">NPM menyusul</span>' ?>
                    </p>

                    <!-- Tugas -->
                    <div class="flex items-start gap-2 text-sm text-gray-600 dark:text-gray-400 mb-4 pb-4 border-b border-gray-100 dark:border-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 shrink-0 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span><?= htmlspecialchars($row['tugas']) ?></span>
                    </div>

                    <!-- Accordion: Cita-cita, Visi, Misi -->
                    <div class="space-y-2 flex-1">

                        <!-- Cita-cita -->
                        <?php if (!empty($row['cita_cita'])): ?>
                        <div class="accordion-item border border-gray-100 dark:border-gray-700 rounded-xl overflow-hidden">
                            <button
                                onclick="toggleAccordion(this)"
                                class="w-full flex items-center justify-between px-4 py-2.5 text-left bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-gray-600 transition-colors duration-200"
                            >
                                <span class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                    Cita-cita
                                </span>
                                <svg class="accordion-arrow w-4 h-4 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div class="accordion-body hidden px-4 py-3 bg-white dark:bg-gray-800">
                                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                    <?= htmlspecialchars($row['cita_cita']) ?>
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Visi -->
                        <?php if (!empty($row['visi'])): ?>
                        <div class="accordion-item border border-gray-100 dark:border-gray-700 rounded-xl overflow-hidden">
                            <button
                                onclick="toggleAccordion(this)"
                                class="w-full flex items-center justify-between px-4 py-2.5 text-left bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-gray-600 transition-colors duration-200"
                            >
                                <span class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Visi
                                </span>
                                <svg class="accordion-arrow w-4 h-4 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div class="accordion-body hidden px-4 py-3 bg-white dark:bg-gray-800">
                                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                    <?= htmlspecialchars($row['visi']) ?>
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Misi -->
                        <?php if (!empty($row['misi'])): ?>
                        <div class="accordion-item border border-gray-100 dark:border-gray-700 rounded-xl overflow-hidden">
                            <button
                                onclick="toggleAccordion(this)"
                                class="w-full flex items-center justify-between px-4 py-2.5 text-left bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-gray-600 transition-colors duration-200"
                            >
                                <span class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Misi
                                </span>
                                <svg class="accordion-arrow w-4 h-4 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div class="accordion-body hidden px-4 py-3 bg-white dark:bg-gray-800">
                                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                    <?= htmlspecialchars($row['misi']) ?>
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div><!-- end accordion -->
                </div><!-- end info utama -->
            </div><!-- end card -->
            <?php endwhile; ?>

        </div>
    </div>
</section>

<script>
function toggleAccordion(btn) {
    const body = btn.nextElementSibling;
    const arrow = btn.querySelector('.accordion-arrow');
    const isOpen = !body.classList.contains('hidden');
    body.classList.toggle('hidden', isOpen);
    arrow.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}
</script>

<?php require_once 'includes/footer.php'; ?>