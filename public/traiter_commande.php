<?php
require '../config.php';
require '../includes/functions.php';

function redirigerVersProduit(int $produitId, string $erreur): void
{
    header(
        'Location: produit.php?id=' . $produitId .
        '&erreur=' . urlencode($erreur)
    );
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$produitId = filter_input(INPUT_POST, 'produit_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if (!$produitId) {
    header('Location: index.php');
    exit;
}

/* Le produit est toujours recherché dans la base de données.
   Ne jamais faire confiance à produit_nom envoyé depuis le formulaire. */
$produit = getProduitById($pdo, $produitId);

if (!$produit) {
    header('Location: index.php');
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$quantite = filter_input(INPUT_POST, 'quantite', FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 1,
        'max_range' => 99
    ]
]);

$taille = trim($_POST['taille'] ?? '');
$couleur = trim($_POST['couleur'] ?? '');
$ville = trim($_POST['ville'] ?? '');

if (
    $nom === '' ||
    $prenom === '' ||
    $telephone === '' ||
    $ville === '' ||
    $quantite === false
) {
    redirigerVersProduit($produitId, 'Veuillez remplir tous les champs obligatoires.');
}

if (
    mb_strlen($nom) > 100 ||
    mb_strlen($prenom) > 100 ||
    mb_strlen($ville) > 150
) {
    redirigerVersProduit($produitId, 'Une information saisie est trop longue.');
}

/* Validation téléphone marocain : 06, 07 ou +212 */
$telephoneNormalise = preg_replace('/[\s\-.()]/', '', $telephone);

if (!preg_match('/^(?:\+212|0)[5-7][0-9]{8}$/', $telephoneNormalise)) {
    redirigerVersProduit(
        $produitId,
        'Veuillez saisir un numéro marocain valide. Exemple : 0612345678.'
    );
}

/* Vérification que la taille sélectionnée est bien liée au produit */
$taillesDisponibles = getTaillesByProduit($pdo, $produitId);

if (!empty($taillesDisponibles)) {
    if ($taille === '' || !in_array($taille, $taillesDisponibles, true)) {
        redirigerVersProduit($produitId, 'La taille sélectionnée est invalide.');
    }
} else {
    $taille = '-';
}

/* Vérification que la couleur sélectionnée est bien liée au produit */
$couleursDisponibles = getCouleursByProduit($pdo, $produitId);

if (!empty($couleursDisponibles)) {
    if ($couleur === '' || !in_array($couleur, $couleursDisponibles, true)) {
        redirigerVersProduit($produitId, 'La couleur sélectionnée est invalide.');
    }
} else {
    $couleur = '-';
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO commandes
            (produit_id, nom, prenom, telephone, quantite, taille, couleur, ville)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $produitId,
        $nom,
        $prenom,
        $telephoneNormalise,
        $quantite,
        $taille,
        $couleur,
        $ville
    ]);

    $lienWhatsApp = genererLienWhatsApp(
        $produit['nom'],
        $nom,
        $prenom,
        $telephoneNormalise,
        $quantite,
        $taille,
        $couleur,
        $ville
    );

    header('Location: ' . $lienWhatsApp);
    exit;
} catch (Throwable $exception) {
    redirigerVersProduit(
        $produitId,
        'Une erreur est survenue. Veuillez réessayer dans quelques instants.'
    );
}