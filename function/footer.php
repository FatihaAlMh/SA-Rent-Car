<footer class="main-footer">
    <span>&copy; <?php echo e($nom_ste ?? 'SA Rent Car') . ' ' . date('Y'); ?> — Fleet Management ERP</span>
    <span>Raccourci : <strong>Ctrl + K</strong> pour recherche rapide</span>
</footer>

<script>
    document.title = "<?php echo e(($nom_ste ?? 'SA Rent Car') . ' — '); ?>Gestion Location Voiture";
</script>
<script src="js/modern-ui.js?v=2026-royal4"></script>
