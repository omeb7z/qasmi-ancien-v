<?php
require '../config.php';
require '../includes/functions.php';
verifierConnexion();

if (!isset($_GET['id'])) {
    header('Location: produits.php');
    exit;
}

$id = (int)$_GET['id'];
$produit = getProduitById($pdo, $id);

if (!$produit) {
    header('Location: produits.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = (float)$_POST['prix'];
    $tailles = array_filter(array_map('trim', $_POST['tailles'] ?? []));
    $couleurs = array_filter(array_map('trim', $_POST['couleurs'] ?? []));

    if ($nom === '' || $prix <= 0) {
        $erreur = "Merci de remplir le nom et un prix valide.";
    } else {
        $nomImage = $produit['image'];

        if (!empty($_FILES['image']['name'])) {
            $nouvelleImage = uploadImage($_FILES['image']);
            if ($nouvelleImage === false) {
                $erreur = "Format d'image non autorisé.";
            } elseif ($nouvelleImage) {
                supprimerImage($produit['image']);
                $nomImage = $nouvelleImage;
            }
        }

        if (!$erreur) {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE produits SET nom=?, description=?, prix=?, image=? WHERE id=?");
            $stmt->execute([$nom, $description, $prix, $nomImage, $id]);

            $pdo->prepare("DELETE FROM produit_tailles WHERE produit_id=?")->execute([$id]);
            $pdo->prepare("DELETE FROM produit_couleurs WHERE produit_id=?")->execute([$id]);

            $stmtTaille = $pdo->prepare("INSERT INTO produit_tailles (produit_id, taille) VALUES (?, ?)");
            foreach ($tailles as $taille) {
                $stmtTaille->execute([$id, $taille]);
            }

            $stmtCouleur = $pdo->prepare("INSERT INTO produit_couleurs (produit_id, couleur) VALUES (?, ?)");
            foreach ($couleurs as $couleur) {
                $stmtCouleur->execute([$id, $couleur]);
            }

            $pdo->commit();
            header('Location: produits.php');
            exit;
        }
    }
}

$tailles = getTaillesByProduit($pdo, $id);
$couleurs = getCouleursByProduit($pdo, $id);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le produit - <?= SITE_NOM ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php require 'menu_admin.php'; ?>
    <main class="admin-main">
        <h1>Modifier le produit</h1>

        <?php if ($erreur): ?>
            <p class="erreur"><?= e($erreur) ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="formulaire-admin">
            <div class="champ">
                <label for="nom">Nom du produit</label>
                <input type="text" id="nom" name="nom" value="<?= e($produit['nom']) ?>" required>
            </div>

            <div class="champ">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?= e($produit['description']) ?></textarea>
            </div>

            <div class="champ">
                <label for="prix">Prix (DH)</label>
                <input type="number" id="prix" name="prix" step="0.01" min="0" value="<?= $produit['prix'] ?>" required>
            </div>

            <?php if ($produit['image']): ?>
                <div class="champ">
                    <label>Image actuelle</label>
                    <img src="../uploads/<?= e($produit['image']) ?>" alt="" class="apercu-image">
                </div>
            <?php endif; ?>

            <div class="champ">
                <label for="image">Changer l'image (optionnel)</label>
                <input type="file" id="image" name="image" accept="image/*">
            </div>

            <div class="champ">
                <label>Tailles</label>
                <div id="liste-tailles" class="liste-dynamique">
                    <?php if (empty($tailles)): ?>
                        <div class="ligne-dynamique">
                            <input type="text" name="tailles[]" placeholder="ex: M">
                            <button type="button" class="bouton-retirer" onclick="retirerLigne(this)">×</button>
                        </div>
                    <?php else: foreach ($tailles as $t): ?>
                        <div class="ligne-dynamique">
                            <input type="text" name="tailles[]" value="<?= e($t) ?>">
                            <button type="button" class="bouton-retirer" onclick="retirerLigne(this)">×</button>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
                <button type="button" class="bouton-ajouter" onclick="ajouterLigne('liste-tailles', 'tailles[]')">+ Ajouter une taille</button>
            </div>

            <div class="champ">
                <label>Couleurs</label>
                <div id="liste-couleurs" class="liste-dynamique">
                    <?php if (empty($couleurs)): ?>
                        <div class="ligne-dynamique">
                            <input type="text" name="couleurs[]" placeholder="ex: Noir">
                            <button type="button" class="bouton-retirer" onclick="retirerLigne(this)">×</button>
                        </div>
                    <?php else: foreach ($couleurs as $c): ?>
                        <div class="ligne-dynamique">
                            <input type="text" name="couleurs[]" value="<?= e($c) ?>">
                            <button type="button" class="bouton-retirer" onclick="retirerLigne(this)">×</button>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
                <button type="button" class="bouton-ajouter" onclick="ajouterLigne('liste-couleurs', 'couleurs[]')">+ Ajouter une couleur</button>
            </div>

            <button type="submit" class="bouton-principal">Enregistrer les modifications</button>
        </form>
    </main>
    <script src="../assets/js/main.js"></script>
</body>
</html>
