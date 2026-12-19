<?php
require '../config.php';
require '../includes/functions.php';

verifierConnexion();

$langue = ($_GET['lang'] ?? 'ar') === 'fr' ? 'fr' : 'ar';
$estArabe = $langue === 'ar';

$produits = getProduits($pdo);
$ajoutSucces = ($_GET['ajout'] ?? '') === 'success';
?>
<!DOCTYPE html>
<html lang="<?= $estArabe ? 'ar' : 'fr' ?>" dir="<?= $estArabe ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $estArabe ? 'المنتجات' : 'Produits' ?> - <?= e(SITE_NOM) ?>
    </title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php require 'menu_admin.php'; ?>

    <main class="admin-main">
        <div class="entete-page">
            <div>
                <p class="admin-eyebrow">
                    <?= $estArabe ? 'الكتالوج' : 'Catalogue' ?>
                </p>

                <h1>
                    <?= $estArabe ? 'إدارة المنتجات' : 'Gérer les produits' ?>
                </h1>
            </div>

            <a href="ajouter_produit.php?lang=<?= e($langue) ?>" class="bouton-principal">
                <?= $estArabe ? '+ إضافة منتج' : '+ Ajouter un produit' ?>
            </a>
        </div>

        <?php if ($ajoutSucces): ?>
            <div class="succes" role="status">
                <?= $estArabe
                    ? 'تمت إضافة المنتج وصوره بنجاح.'
                    : 'Le produit et ses photos ont été ajoutés avec succès.'
                ?>
            </div>
        <?php endif; ?>

        <?php if (empty($produits)): ?>
            <p class="vide-admin">
                <?= $estArabe
                    ? 'لا توجد منتجات حالياً. أضف أول منتج إلى الكتالوج.'
                    : 'Aucun produit pour le moment. Ajoutez votre premier produit au catalogue.'
                ?>
            </p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th><?= $estArabe ? 'الصورة' : 'Image' ?></th>
                            <th><?= $estArabe ? 'المنتج' : 'Produit' ?></th>
                            <th><?= $estArabe ? 'الثمن' : 'Prix' ?></th>
                            <th><?= $estArabe ? 'الإجراءات' : 'Actions' ?></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($produits as $produit): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($produit['image'])): ?>
                                        <img
                                            class="miniature"
                                            src="<?= UPLOADS_URL . e($produit['image']) ?>"
                                            alt="<?= e($produit['nom']) ?>"
                                        >
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <strong><?= e($produit['nom']) ?></strong>
                                </td>

                                <td>
                                    <?= number_format((float) $produit['prix'], 2, ',', ' ') ?> DH
                                </td>

                                <td class="actions">
                                    <a
                                        class="bouton-modifier"
                                        href="modifier_produit.php?id=<?= (int) $produit['id'] ?>&lang=<?= e($langue) ?>"
                                    >
                                        <?= $estArabe ? 'تعديل' : 'Modifier' ?>
                                    </a>

                                    <a
                                        class="bouton-supprimer"
                                        href="supprimer_produit.php?id=<?= (int) $produit['id'] ?>&lang=<?= e($langue) ?>"
                                        onclick="return confirm('<?= $estArabe
                                            ? 'هل أنت متأكد من حذف هذا المنتج؟'
                                            : 'Voulez-vous vraiment supprimer ce produit ?'
                                        ?>');"
                                    >
                                        <?= $estArabe ? 'حذف' : 'Supprimer' ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>