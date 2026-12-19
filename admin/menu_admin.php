<?php
$langue = $langue ?? (($_GET['lang'] ?? 'ar') === 'fr' ? 'fr' : 'ar');
$estArabe = $estArabe ?? ($langue === 'ar');
$langueOpposee = $estArabe ? 'fr' : 'ar';
?>

<nav class="admin-menu" aria-label="<?= $estArabe ? 'قائمة الإدارة' : 'Menu administration' ?>">
    <span class="admin-logo">
        <?= $estArabe ? 'قاسمي و قريبعة' : SITE_NOM ?>
    </span>

    <a href="dashboard.php?lang=<?= e($langue) ?>">
        <?= $estArabe ? 'الرئيسية' : 'Dashboard' ?>
    </a>

    <a href="produits.php?lang=<?= e($langue) ?>">
        <?= $estArabe ? 'المنتجات' : 'Produits' ?>
    </a>

    <a href="ajouter_produit.php?lang=<?= e($langue) ?>">
        <?= $estArabe ? 'إضافة منتج' : 'Ajouter produit' ?>
    </a>

    <a href="?lang=<?= $langueOpposee ?>" class="admin-langue">
        <?= $estArabe ? 'FR' : 'العربية' ?>
    </a>

    <a href="logout.php" class="deconnexion">
        <?= $estArabe ? 'تسجيل الخروج' : 'Déconnexion' ?>
    </a>
</nav>