<?php
require '../config.php';
require '../includes/functions.php';

$langue = ($_GET['lang'] ?? 'ar') === 'fr' ? 'fr' : 'ar';
$estArabe = $langue === 'ar';

$produitId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if (!$produitId) {
    header('Location: index.php?lang=' . $langue);
    exit;
}

$produit = getProduitById($pdo, $produitId);

if (!$produit) {
    header('Location: index.php?lang=' . $langue);
    exit;
}

$tailles = getTaillesByProduit($pdo, $produit['id']);
$couleurs = getCouleursByProduit($pdo, $produit['id']);
$images = getImagesByProduit($pdo, $produit['id']);

/* Pour les anciens produits avec une seule image */
if (empty($images) && !empty($produit['image'])) {
    $images[] = [
        'image' => $produit['image'],
        'ordre' => 1
    ];
}

$page_title = $produit['nom'];

/* SEO dynamique : chaque produit partagé sur WhatsApp affiche sa propre photo et son prix */
$prixAffiche = number_format((float) $produit['prix'], 2, ',', ' ') . ' DH';
$og_description = $estArabe
    ? $produit['nom'] . ' - ' . $prixAffiche . '. متوفر الآن عند قاسمي و قريبعة، فاس.'
    : $produit['nom'] . ' - ' . $prixAffiche . '. Disponible chez Qasmi & Qribaa, Fès.';

$og_image = !empty($images)
    ? UPLOADS_URL . $images[0]['image']
    : 'https://qasmikribaa.site.je/assets/img/hero-banner.jpg';

require '../includes/header.php';
?>

<section class="produit-breadcrumb" aria-label="Fil d'Ariane">
    <div class="conteneur">
        <a href="index.php?lang=<?= e($langue) ?>">
            <?= $estArabe ? 'الرئيسية' : 'Accueil' ?>
        </a>

        <span aria-hidden="true">/</span>

        <a href="index.php?lang=<?= e($langue) ?>#catalogue">
            <?= $estArabe ? 'المجموعة' : 'Collection' ?>
        </a>

        <span aria-hidden="true">/</span>
        <span><?= e($produit['nom']) ?></span>
    </div>
</section>

<article class="page-produit">
    <div class="produit-galerie">
        <div class="produit-image">
            <?php if (!empty($images)): ?>
                <img
                    id="image-principale"
                    src="<?= UPLOADS_URL . e($images[0]['image']) ?>"
                    alt="<?= e($produit['nom']) ?>"
                >
            <?php else: ?>
                <div class="pas-image">
                    <?= $estArabe ? 'الصورة ستتوفر قريباً' : 'Image bientôt disponible' ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (count($images) > 1): ?>
            <div class="miniatures-galerie" aria-label="<?= $estArabe ? 'صور المنتج' : 'Photos du produit' ?>">
                <?php foreach ($images as $index => $image): ?>
                    <button
                        type="button"
                        class="miniature-galerie <?= $index === 0 ? 'active' : '' ?>"
                        data-image="<?= UPLOADS_URL . e($image['image']) ?>"
                        data-alt="<?= e($produit['nom']) ?> - <?= $index + 1 ?>"
                        aria-label="<?= $estArabe ? 'عرض الصورة' : 'Afficher la photo' ?> <?= $index + 1 ?>"
                    >
                        <img
                            src="<?= UPLOADS_URL . e($image['image']) ?>"
                            alt=""
                            loading="lazy"
                        >
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="produit-details">
        <span class="hero-eyebrow">
            <?= $estArabe ? 'مجموعة قاسمي و قريبعة' : 'Collection Qasmi & Qribaa' ?>
        </span>

        <h1><?= e($produit['nom']) ?></h1>

        <p class="prix">
            <?= number_format((float) $produit['prix'], 2, ',', ' ') ?> DH
        </p>

        <?php if (!empty($produit['description'])): ?>
            <div class="description">
                <?= nl2br(e($produit['description'])) ?>
            </div>
        <?php endif; ?>

        <ul class="avantages-produit">
            <li>
                <?= $estArabe ? 'خياطة تقليدية أصيلة في فاس' : 'Confection traditionnelle à Fès' ?>
            </li>
            <li>
                <?= $estArabe ? 'طلب سهل وسريع عبر واتساب' : 'Commande simple et rapide via WhatsApp' ?>
            </li>
            <li>
                <?= $estArabe ? 'المقاسات والألوان حسب المتوفر' : 'Tailles et coloris selon disponibilité' ?>
            </li>
        </ul>

        <?php if (!empty($_GET['erreur'])): ?>
            <p class="erreur-commande" role="alert">
                <?= e($_GET['erreur']) ?>
            </p>
        <?php endif; ?>

        <form
            action="traiter_commande.php?lang=<?= e($langue) ?>"
            method="POST"
            class="formulaire-commande"
        >
            <h2 class="form-titre">
                <?= $estArabe ? 'اطلب الآن' : 'Passer votre commande' ?>
            </h2>

            <p class="form-intro">
                <?= $estArabe
                    ? 'املأ معلوماتك وسنتواصل معك عبر واتساب لتأكيد الطلب.'
                    : 'Remplissez vos informations. Nous vous contacterons sur WhatsApp pour confirmer votre commande.'
                ?>
            </p>

            <input type="hidden" name="produit_id" value="<?= (int) $produit['id'] ?>">

            <div class="form-grid">
                <div class="champ">
                    <label for="nom"><?= $estArabe ? 'الاسم' : 'Nom' ?></label>
                    <input type="text" id="nom" name="nom" required>
                </div>

                <div class="champ">
                    <label for="prenom"><?= $estArabe ? 'النسب' : 'Prénom' ?></label>
                    <input type="text" id="prenom" name="prenom" required>
                </div>
            </div>

            <div class="champ">
                <label for="telephone">
                    <?= $estArabe ? 'رقم الهاتف / واتساب' : 'Téléphone WhatsApp' ?>
                </label>

                <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    required
                    inputmode="tel"
                    placeholder="06 XX XX XX XX"
                >
            </div>

            <div class="form-grid">
                <div class="champ">
                    <label for="quantite"><?= $estArabe ? 'الكمية' : 'Quantité' ?></label>

                    <input
                        type="number"
                        id="quantite"
                        name="quantite"
                        min="1"
                        max="99"
                        value="1"
                        required
                    >
                </div>

                <?php if (!empty($tailles)): ?>
                    <div class="champ">
                        <label for="taille"><?= $estArabe ? 'المقاس' : 'Taille' ?></label>

                        <select id="taille" name="taille" required>
                            <option value="" selected disabled>
                                <?= $estArabe ? 'اختر' : 'Choisir' ?>
                            </option>

                            <?php foreach ($tailles as $taille): ?>
                                <option value="<?= e($taille) ?>">
                                    <?= e($taille) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($couleurs)): ?>
                <div class="champ">
                    <label for="couleur"><?= $estArabe ? 'اللون' : 'Couleur' ?></label>

                    <select id="couleur" name="couleur" required>
                        <option value="" selected disabled>
                            <?= $estArabe ? 'اختر اللون' : 'Choisir une couleur' ?>
                        </option>

                        <?php foreach ($couleurs as $couleur): ?>
                            <option value="<?= e($couleur) ?>">
                                <?= e($couleur) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="champ">
                <label for="ville">
                    <?= $estArabe ? 'المدينة / مكان التوصيل' : 'Ville / lieu de livraison' ?>
                </label>

                <input
                    type="text"
                    id="ville"
                    name="ville"
                    required
                    placeholder="<?= $estArabe ? 'مثال: فاس' : 'Ex. Fès' ?>"
                >
            </div>

            <button type="submit" class="bouton-achat">
                <?= $estArabe ? 'اطلب عبر واتساب' : 'Commander via WhatsApp' ?>
            </button>

            <p class="form-note">
                <?= $estArabe
                    ? 'لا يتم طلب أي أداء إلكتروني في هذه الصفحة.'
                    : 'Aucun paiement en ligne n’est demandé sur cette page.'
                ?>
            </p>
        </form>
    </div>
</article>

<?php require '../includes/footer.php'; ?>