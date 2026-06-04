<?php
$page_title = $page_title ?? "Aqua-Bas | Es Aquarium & Basreng Kekinian";
$css_files = $css_files ?? [];

if (!in_array('global.css', $css_files)) {
    array_unshift($css_files, 'global.css');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    
    <link href="assets/css/tailwind.min.css" rel="stylesheet">
    <script src="assets/js/sweetalert2.all.min.js"></script>

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <?php foreach ($css_files as $css): ?>
        <link href="assets/css/<?= htmlspecialchars($css) ?>" rel="stylesheet">
    <?php endforeach; ?>
</head>
<body class="bg-blue-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200 flex flex-col min-h-screen">