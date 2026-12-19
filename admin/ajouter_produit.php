<?php
require '../config.php';
require '../includes/functions.php';

verifierConnexion();

/* العربية هي اللغة الافتراضية */
$langue = ($_POST['lang'] ?? $_GET['lang'] ?? 'ar') === 'fr' ? 'fr' : 'ar';
$estArabe = $langue === 'ar';

$erreur = '';

$nom = '';
$description = '';
$prix = '';
$tailles = [''];
$couleurs = [''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix = trim($_POST['prix'] ?? '');

    $prixNumerique = filter_var(
        str_replace(',', '.', $prix),
        FILTER_VALIDATE_FLOAT
    );

    $tailles = $_POST['tailles'] ?? [];
    $couleurs = $_POST['couleurs'] ?? [];

    $tailles = is_array($tailles) ? $tailles : [];
    $couleurs = is_array($couleurs) ? $couleurs : [];

    $tailles = array_values(array_unique(array_filter(
        array_map('trim', $tailles)
    )));

    $couleurs = array_values(array_unique(array_filter(
        array_map('trim', $couleurs)
    )));

    $fichiersImages = normaliserFichiersUpload($_FILES['images'] ?? []);

    if ($nom === '') {
        $erreur = $estArabe
            ? 'اسم المنتج مطلوب.'
            : 'Le nom du produit est obligatoire.';
    } elseif (mb_strlen($nom) > 150) {
        $erreur = $estArabe
            ? 'اسم المنتج طويل جداً.'
            : 'Le nom du produit est trop long.';
    } elseif ($prixNumerique === false || $prixNumerique <= 0) {
        $erreur = $estArabe
            ? 'يرجى إدخال ثمن صحيح أكبر من صفر.'
            : 'Veuillez saisir un prix valide supérieur à 0 DH.';
    } elseif (count($fichiersImages) === 0) {
        $erreur = $estArabe
            ? 'يرجى اختيار صورة واحدة على الأقل.'
            : 'Veuillez choisir au moins une image.';
    } elseif (count($fichiersImages) > 20) {
        $erreur = $estArabe
            ? 'يمكن إضافة 20 صورة كحد أقصى لكل منتج.'
            : 'Vous pouvez ajouter 20 images maximum par produit.';
    } else {
        $imagesTelechargees = [];

        try {
            /* Envoi de toutes les images */
            foreach ($fichiersImages as $fichierImage) {
                $nomImage = uploadImage($fichierImage);

                if ($nomImage === false) {
                    throw new RuntimeException('Erreur upload image');
                }

                $imagesTelechargees[] = $nomImage;
            }

            $pdo->beginTransaction();

            /* La première image est l'image principale du produit */
            $stmtProduit = $pdo->prepare(
                'INSERT INTO produits (nom, description, prix, image)
                 VALUES (?, ?, ?, ?)'
            );

            $stmtProduit->execute([
                $nom,
                $description,
                $prixNumerique,
                $imagesTelechargees[0]
            ]);

            $produitId = (int) $pdo->lastInsertId();

            /* Sauvegarder les 1 à 20 images dans la galerie */
            $stmtImage = $pdo->prepare(
                'INSERT INTO produit_images (produit_id, image, ordre)
                 VALUES (?, ?, ?)'
            );

            foreach ($imagesTelechargees as $ordre => $image) {
                $stmtImage->execute([
                    $produitId,
                    $image,
                    $ordre + 1
                ]);
            }

            /* Sauvegarder les tailles */
            if (!empty($tailles)) {
                $stmtTaille = $pdo->prepare(
                    'INSERT INTO produit_tailles (produit_id, taille)
                     VALUES (?, ?)'
                );

                foreach ($tailles as $taille) {
                    $stmtTaille->execute([$produitId, $taille]);
                }
            }

            /* Sauvegarder les couleurs */
            if (!empty($couleurs)) {
                $stmtCouleur = $pdo->prepare(
                    'INSERT INTO produit_couleurs (produit_id, couleur)
                     VALUES (?, ?)'
                );

                foreach ($couleurs as $couleur) {
                    $stmtCouleur->execute([$produitId, $couleur]);
                }
            }

            $pdo->commit();

          header(
    'Location: /admin/produits.php?ajout=success&lang=' . urlencode($langue)
);
           
            exit;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            /* Nettoyer les photos envoyées si l'enregistrement échoue */
            foreach ($imagesTelechargees as $image) {
                supprimerImage($image);
            }

            $erreur = $estArabe
                ? 'تعذر حفظ المنتج أو إحدى الصور. أعد المحاولة.'
                : 'Impossible d’enregistrer le produit ou l’une des images.';
        }
    }

    if (empty($tailles)) {
        $tailles = [''];
    }

    if (empty($couleurs)) {
        $couleurs = [''];
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $estArabe ? 'ar' : 'fr' ?>" dir="<?= $estArabe ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $estArabe ? 'إضافة منتج' : 'Ajouter un produit' ?> - <?= e(SITE_NOM) ?>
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
                    <?= $estArabe ? 'إضافة منتج جديد' : 'Ajouter un produit' ?>
                </h1>
            </div>

            <a href="produits.php?lang=<?= e($langue) ?>" class="bouton-secondaire">
                <?= $estArabe ? '← الرجوع إلى المنتجات' : '← Voir les produits' ?>
            </a>
        </div>

        <?php if ($erreur): ?>
            <div class="erreur" role="alert">
                <?= e($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="formulaire-admin">
            <input type="hidden" name="lang" value="<?= e($langue) ?>">

            <div class="form-section-title">
                <span>01</span>

                <div>
                    <h2>
                        <?= $estArabe ? 'معلومات المنتج' : 'Informations du produit' ?>
                    </h2>

                    <p>
                        <?= $estArabe
                            ? 'هذه المعلومات ستظهر للزبون في الكتالوج.'
                            : 'Ces informations seront visibles dans votre catalogue.'
                        ?>
                    </p>
                </div>
            </div>

            <div class="champ">
                <label for="nom">
                    <?= $estArabe ? 'اسم المنتج' : 'Nom du produit' ?> *
                </label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= e($nom) ?>"
                    maxlength="150"
                    required
                    autofocus
                    placeholder="<?= $estArabe ? 'مثال: جلباب كلاسيكي' : 'Ex. Jellaba classique en mlifa' ?>"
                >
            </div>

            <div class="champ">
                <label for="description">
                    <?= $estArabe ? 'وصف المنتج' : 'Description' ?>
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    maxlength="2000"
                    placeholder="<?= $estArabe
                        ? 'اكتب نوع القماش، القصة، والتفاصيل…'
                        : 'Décrivez le tissu, la coupe et les détails de confection…'
                    ?>"
                ><?= e($description) ?></textarea>
            </div>

            <div class="champ">
                <label for="prix">
                    <?= $estArabe ? 'الثمن بالدرهم' : 'Prix en DH' ?> *
                </label>

                <div class="input-prix">
                    <input
                        type="number"
                        id="prix"
                        name="prix"
                        value="<?= e($prix) ?>"
                        step="0.01"
                        min="0.01"
                        required
                        placeholder="350"
                    >
                    <span>DH</span>
                </div>
            </div>

            <div class="champ">
                <label for="images">
                    <?= $estArabe ? 'صور المنتج' : 'Photos du produit' ?> *
                </label>

                <input
                    type="file"
                    id="images"
                    name="images[]"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    multiple
                    required
                >

                <p class="aide-champ">
                    <?= $estArabe
                        ? 'اختر من صورة واحدة إلى 20 صورة كحد أقصى. أول صورة ستكون الصورة الرئيسية.'
                        : 'Choisissez entre 1 et 20 photos. La première sera l’image principale.'
                    ?>
                </p>

                <p id="compteur-images" class="compteur-images" aria-live="polite"></p>
            </div>

            <div class="form-section-title form-section-title--second">
                <span>02</span>

                <div>
                    <h2>
                        <?= $estArabe ? 'المقاسات والألوان' : 'Variantes disponibles' ?>
                    </h2>

                    <p>
                        <?= $estArabe
                            ? 'هذه الاختيارات ستظهر للزبون عند الطلب.'
                            : 'Ces choix seront proposés au client lors de la commande.'
                        ?>
                    </p>
                </div>
            </div>

            <div class="champ">
                <label><?= $estArabe ? 'المقاسات' : 'Tailles' ?></label>

                <div id="liste-tailles" class="liste-dynamique">
                    <?php foreach ($tailles as $taille): ?>
                        <div class="ligne-dynamique">
                            <input
                                type="text"
                                name="tailles[]"
                                value="<?= e($taille) ?>"
                                maxlength="50"
                                placeholder="<?= $estArabe ? 'مثال: M أو 38' : 'Ex. M, 38, L/XL' ?>"
                            >

                            <button
                                type="button"
                                class="bouton-retirer"
                                onclick="retirerLigne(this)"
                                aria-label="<?= $estArabe ? 'حذف المقاس' : 'Supprimer cette taille' ?>"
                                title="<?= $estArabe ? 'حذف' : 'Supprimer' ?>"
                            >×</button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button
                    type="button"
                    class="bouton-ajouter"
                    onclick="ajouterLigne('liste-tailles', 'tailles[]')"
                >
                    <?= $estArabe ? '+ إضافة مقاس' : '+ Ajouter une taille' ?>
                </button>
            </div>

            <div class="champ">
                <label><?= $estArabe ? 'الألوان' : 'Couleurs' ?></label>

                <div id="liste-couleurs" class="liste-dynamique">
                    <?php foreach ($couleurs as $couleur): ?>
                        <div class="ligne-dynamique">
                            <input
                                type="text"
                                name="couleurs[]"
                                value="<?= e($couleur) ?>"
                                maxlength="50"
                                placeholder="<?= $estArabe ? 'مثال: أسود أو أبيض' : 'Ex. Noir, Blanc cassé' ?>"
                            >

                            <button
                                type="button"
                                class="bouton-retirer"
                                onclick="retirerLigne(this)"
                                aria-label="<?= $estArabe ? 'حذف اللون' : 'Supprimer cette couleur' ?>"
                                title="<?= $estArabe ? 'حذف' : 'Supprimer' ?>"
                            >×</button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button
                    type="button"
                    class="bouton-ajouter"
                    onclick="ajouterLigne('liste-couleurs', 'couleurs[]')"
                >
                    <?= $estArabe ? '+ إضافة لون' : '+ Ajouter une couleur' ?>
                </button>
            </div>

            <div class="form-actions">
                <a href="produits.php?lang=<?= e($langue) ?>" class="bouton-annuler">
                    <?= $estArabe ? 'إلغاء' : 'Annuler' ?>
                </a>

                <button type="submit" class="bouton-principal">
                    <?= $estArabe ? 'حفظ المنتج' : 'Enregistrer le produit' ?>
                </button>
            </div>
        </form>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>