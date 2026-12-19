<?php

function getProduits($pdo) {
    $stmt = $pdo->query("SELECT * FROM produits ORDER BY date_ajout DESC");
    return $stmt->fetchAll();
}

function getProduitById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getTaillesByProduit($pdo, $produit_id) {
    $stmt = $pdo->prepare("SELECT taille FROM produit_tailles WHERE produit_id = ?");
    $stmt->execute([$produit_id]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getCouleursByProduit($pdo, $produit_id) {
    $stmt = $pdo->prepare("SELECT couleur FROM produit_couleurs WHERE produit_id = ?");
    $stmt->execute([$produit_id]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getImagesByProduit($pdo, $produit_id) {
    $stmt = $pdo->prepare(
        "SELECT id, image, ordre
         FROM produit_images
         WHERE produit_id = ?
         ORDER BY ordre ASC, id ASC"
    );

    $stmt->execute([$produit_id]);
    return $stmt->fetchAll();
}

function normaliserFichiersUpload($fichiers) {
    $resultat = [];

    if (
        !isset($fichiers['name']) ||
        !is_array($fichiers['name'])
    ) {
        return $resultat;
    }

    foreach ($fichiers['name'] as $index => $nom) {
        if (($fichiers['error'][$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $resultat[] = [
            'name' => $nom,
            'type' => $fichiers['type'][$index] ?? '',
            'tmp_name' => $fichiers['tmp_name'][$index] ?? '',
            'error' => $fichiers['error'][$index] ?? UPLOAD_ERR_NO_FILE,
            'size' => $fichiers['size'][$index] ?? 0
        ];
    }

    return $resultat;
}


function redimensionnerEtCompresserImage($cheminSource, $cheminDestination, $mimeType, $extension) {
    $largeurMax = 1200; // largeur suffisante pour l'affichage web
    $qualiteJpeg = 82;
    $qualiteWebp = 82;

    switch ($mimeType) {
        case 'image/jpeg':
            $source = @imagecreatefromjpeg($cheminSource);
            break;
        case 'image/png':
            $source = @imagecreatefrompng($cheminSource);
            break;
        case 'image/webp':
            $source = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($cheminSource) : false;
            break;
        default:
            $source = false;
    }

    if (!$source) {
        return false;
    }

    $largeurOriginale = imagesx($source);
    $hauteurOriginale = imagesy($source);

    if ($largeurOriginale > $largeurMax) {
        $nouvelleLargeur = $largeurMax;
        $nouvelleHauteur = (int) round(($hauteurOriginale / $largeurOriginale) * $nouvelleLargeur);
    } else {
        $nouvelleLargeur = $largeurOriginale;
        $nouvelleHauteur = $hauteurOriginale;
    }

    $imageRedimensionnee = imagecreatetruecolor($nouvelleLargeur, $nouvelleHauteur);

    if ($mimeType === 'image/png' || $mimeType === 'image/webp') {
        imagealphablending($imageRedimensionnee, false);
        imagesavealpha($imageRedimensionnee, true);
        $transparent = imagecolorallocatealpha($imageRedimensionnee, 0, 0, 0, 127);
        imagefilledrectangle($imageRedimensionnee, 0, 0, $nouvelleLargeur, $nouvelleHauteur, $transparent);
    }

    if (function_exists('exif_read_data') && $mimeType === 'image/jpeg') {
        $exif = @exif_read_data($cheminSource);
        if (!empty($exif['Orientation'])) {
            switch ($exif['Orientation']) {
                case 3:
                    $source = imagerotate($source, 180, 0);
                    break;
                case 6:
                    $source = imagerotate($source, -90, 0);
                    break;
                case 8:
                    $source = imagerotate($source, 90, 0);
                    break;
            }
        }
    }

    imagecopyresampled(
        $imageRedimensionnee,
        $source,
        0, 0, 0, 0,
        $nouvelleLargeur, $nouvelleHauteur,
        imagesx($source), imagesy($source)
    );

    $reussi = false;

    switch ($extension) {
        case 'jpg':
            $reussi = imagejpeg($imageRedimensionnee, $cheminDestination, $qualiteJpeg);
            break;
        case 'png':
            $reussi = imagepng($imageRedimensionnee, $cheminDestination, 7);
            break;
        case 'webp':
            $reussi = imagewebp($imageRedimensionnee, $cheminDestination, $qualiteWebp);
            break;
    }

    imagedestroy($source);
    imagedestroy($imageRedimensionnee);

    return $reussi;
}

function uploadImage($file) {
    $tailleMax = 8 * 1024 * 1024; // 8 MB

    if (
        !isset($file) ||
        ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
    ) {
        return false;
    }

    if (
        empty($file['tmp_name']) ||
        !is_uploaded_file($file['tmp_name']) ||
        (int) $file['size'] <= 0 ||
        (int) $file['size'] > $tailleMax
    ) {
        return false;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    $formatsAutorises = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($formatsAutorises[$mimeType])) {
        return false;
    }

    if (@getimagesize($file['tmp_name']) === false) {
        return false;
    }

    if (!is_dir(UPLOADS_DIR) || !is_writable(UPLOADS_DIR)) {
        error_log('UPLOAD ERROR: dossier uploads absent ou non accessible.');
        return false;
    }

    $extension = $formatsAutorises[$mimeType];
    $nomFichier = uniqid('produit_', true) . '.' . $extension;
    $destination = UPLOADS_DIR . $nomFichier;

    if (
        function_exists('imagecreatetruecolor') &&
        redimensionnerEtCompresserImage($file['tmp_name'], $destination, $mimeType, $extension)
    ) {
        return $nomFichier;
    }

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $nomFichier;
    }

    error_log('UPLOAD ERROR: déplacement de fichier impossible.');
    return false;
}

function supprimerImage($nomFichier) {
    if ($nomFichier && file_exists(UPLOADS_DIR . $nomFichier)) {
        unlink(UPLOADS_DIR . $nomFichier);
    }
}

function verifierConnexion() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function e($texte) {
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function genererLienWhatsApp(
    $produit_nom,
    $nom,
    $prenom,
    $telephone,
    $quantite,
    $taille,
    $couleur,
    $ville
) {
    $message = "Bonjour, je souhaite commander :\n";
    $message .= "🛍️ Produit : $produit_nom\n";
    $message .= "👤 Nom : $nom $prenom\n";
    $message .= "📞 Téléphone : $telephone\n";
    $message .= "🔢 Quantité : $quantite\n";
    $message .= "📏 Taille : $taille\n";
    $message .= "🎨 Couleur : $couleur\n";
    $message .= "📍 Ville / Lieu de livraison : $ville";

    return "https://wa.me/" . WHATSAPP_NUMERO . "?text=" . urlencode($message);
}