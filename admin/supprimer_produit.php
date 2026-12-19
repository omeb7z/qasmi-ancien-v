<?php
require '../config.php';
require '../includes/functions.php';
verifierConnexion();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $produit = getProduitById($pdo, $id);

    if ($produit) {
        $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
        $stmt->execute([$id]);
        supprimerImage($produit['image']);
    }
}

header('Location: produits.php?supprime=1');
exit;
