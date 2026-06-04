<footer class="bg-white dark:bg-gray-900 text-blue-900 dark:text-gray-300 mt-auto py-8 border-t border-gray-200 dark:border-gray-800">
    <div class="container mx-auto px-4 text-center">
        <h3 class="text-xl font-bold mb-2">Aqua-Bas</h3>
        <p class="text-sm mb-4 font-medium">Segarnya Beda, Renyahnya Nendang!</p>
        <p class="text-xs opacity-75">&copy; <?= date('Y'); ?> Aqua-Bas. All rights reserved.</p>
    </div>
</footer>

<?php
$js_files = $js_files ?? [];
if (!in_array('global.js', $js_files)) {
    array_unshift($js_files, 'global.js');
}
foreach ($js_files as $js): 
?>
    <script src="assets/js/<?= htmlspecialchars($js) ?>"></script>
<?php endforeach; ?>
</body>
</html>