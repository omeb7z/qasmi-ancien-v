<?php
require '../config.php';
require '../includes/functions.php';
verifierConnexion();

$nbProduits = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$nbCommandes = $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= SITE_NOM ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php require 'menu_admin.php'; ?>
    <main class="admin-main">
        <h1>Tableau de bord</h1>
        <div class="cartes-stats">
            <div class="stat-carte">
                <span class="stat-nombre"><?= $nbProduits ?></span>
                <span class="stat-label">Produits</span>
            </div>
            <div class="stat-carte">
                <span class="stat-nombre"><?= $nbCommandes ?></span>
                <span class="stat-label">Commandes reçues</span>
            </div>
        </div>
        <a href="ajouter_produit.php" class="bouton-principal">+ Ajouter un produit</a>
    </main>
</body>
</html>
