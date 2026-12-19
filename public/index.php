<?php
require '../config.php';
require '../includes/functions.php';

/* العربية هي اللغة الافتراضية */
$langue = ($_GET['lang'] ?? 'ar') === 'fr' ? 'fr' : 'ar';
$estArabe = $langue === 'ar';

$page_title = $estArabe ? 'الكتالوج' : 'Catalogue';
$produits = getProduits($pdo);

require '../includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <span class="hero-eyebrow">
            <?= $estArabe ? 'فاس · أصالة متوارثة' : 'Fès · Depuis toujours' ?>
        </span>

        <h1>
            <?= $estArabe
                ? 'الملابس التقليدية<br>بالجملة والتقسيط'
                : 'Vêtements traditionnels<br>en gros et au détail'
            ?>
        </h1>

        <p class="hero-sub">
            <?= $estArabe
                ? 'بيع وخياطة الألبسة التقليدية'
                : 'Vente &amp; couture de vêtements traditionnels'
            ?>
        </p>

        <p class="hero-desc">
            <?= $estArabe
                ? 'جلابات، قفاطين وأزياء تقليدية مصنوعة بعناية في فاس. تتوفر كل قطعة بمقاسات وألوان متعددة، مع إمكانية الطلب المباشر عبر واتساب.'
                : 'Jellabas, caftans et tenues traditionnelles confectionnées à Fès. Chaque pièce est disponible en plusieurs tailles et coloris, avec commande directe via WhatsApp.'
            ?>
        </p>

        <div class="hero-actions">
            <a href="#catalogue" class="bouton-brass">
                <span class="button-icon" aria-hidden="true">▣</span>
                <?= $estArabe ? 'اكتشف المجموعة' : 'Découvrir la collection' ?>
            </a>

            <a
                href="https://wa.me/<?= WHATSAPP_NUMERO ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="bouton-ligne"
            >
                <span class="whatsapp-icon" aria-hidden="true">◔</span>
                <?= $estArabe ? 'اطلب عبر واتساب' : 'Commander sur WhatsApp' ?>
            </a>
        </div>
    </div>

    <div class="hero-visual reveal reveal-visible">
        <img
            src="/assets/img/hero-banner.jpg"
            alt="<?= $estArabe ? 'أزياء قاسمي و قريبعة التقليدية' : 'Vêtements traditionnels Qasmi & Qribaa' ?>"
        >
    </div>
</section>

<section class="catalogue" id="catalogue">
    <div class="section-head">
        <span class="hero-eyebrow">
            <?= $estArabe ? 'مجموعتنا' : 'Notre collection' ?>
        </span>

        <h2>
            <?= $estArabe ? 'التصاميم المتوفرة' : 'Les modèles disponibles' ?>
        </h2>
    </div>

    <?php if (empty($produits)): ?>
        <p class="vide">
            <?= $estArabe
                ? 'لا توجد منتجات متوفرة حالياً. عُد إلينا قريباً.'
                : 'Aucun produit disponible pour le moment. Revenez bientôt !'
            ?>
        </p>
    <?php else: ?>
        <div class="grille-produits">
            <?php foreach ($produits as $index => $produit): ?>
                <?php
                    $messageRapide = ($estArabe ? 'مرحبا، أنا مهتم(ة) بـ: ' : 'Bonjour, je suis intéressé(e) par : ')
                        . $produit['nom']
                        . ' (' . number_format((float) $produit['prix'], 2, ',', ' ') . ' DH)';

                    $lienRapide = 'https://wa.me/' . WHATSAPP_NUMERO . '?text=' . urlencode($messageRapide);
                ?>
                <div class="carte-produit">
                    <a
                        href="produit.php?id=<?= (int) $produit['id'] ?>&lang=<?= e($langue) ?>"
                        class="carte-lien"
                        aria-label="<?= e($produit['nom']) ?>"
                    >
                        <div class="carte-image">
                            <?php if ($index < 2): ?>
                                <span class="badge-nouveau">
                                    <?= $estArabe ? 'جديد' : 'Nouveau' ?>
                                </span>
                            <?php endif; ?>

                            <?php if (!empty($produit['image'])): ?>
                                <img
                                    src="<?= UPLOADS_URL . e($produit['image']) ?>"
                                    alt="<?= e($produit['nom']) ?>"
                                    loading="lazy"
                                >
                            <?php else: ?>
                                <div class="pas-image">
                                    <?= $estArabe ? 'الصورة ستتوفر قريباً' : 'Image bientôt disponible' ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="carte-info">
                            <h3><?= e($produit['nom']) ?></h3>

                            <p class="prix">
                                <?= number_format((float) $produit['prix'], 2, ',', ' ') ?> DH
                            </p>
                        </div>
                    </a>

                    <div class="carte-boutons">
                        <a
                            href="produit.php?id=<?= (int) $produit['id'] ?>&lang=<?= e($langue) ?>"
                            class="carte-voir-btn"
                        >
                            <span aria-hidden="true">◇</span>
                            <?= $estArabe ? 'شوف التفاصيل' : 'Voir le produit' ?>
                        </a>

                        <a
                            href="<?= e($lienRapide) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="carte-wa-btn"
                        >
                            <span class="whatsapp-icon" aria-hidden="true">◔</span>
                            <?= $estArabe ? 'اطلب عبر واتساب' : 'Commander via WhatsApp' ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="localisation">
    <div class="localisation-inner">
        <span class="hero-eyebrow">
            <?= $estArabe ? 'زورونا' : 'Nous rendre visite' ?>
        </span>

        <h2>
            <?= $estArabe ? 'محلنا في فاس' : 'Notre boutique à Fès' ?>
        </h2>

        <p>
            <?= $estArabe
                ? 'مرحبا بيكم فمحلنا لمعاينة القطع عن قرب واختيار المقاس المناسب.'
                : 'Passez nous voir en boutique pour découvrir les pièces de près et choisir la bonne taille.'
            ?>
        </p>

        <a
            href="https://maps.app.goo.gl/TX56UhGQe1NgDzPK9?g_st=ac"
            target="_blank"
            rel="noopener noreferrer"
            class="bouton-ligne"
        >
            <span aria-hidden="true">⚑</span>
            <?= $estArabe ? 'افتح في خرائط قوقل' : 'Ouvrir dans Google Maps' ?>
        </a>
    </div>
</section>

<?php require '../includes/footer.php'; ?>