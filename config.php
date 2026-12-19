<?php

session_start();

// ---------------------------------------------------------------------------
// Identifiants de connexion
//
// Les valeurs réelles ne sont PAS versionnées : elles vivent dans
// config.local.php (ignoré par git) ou dans les variables d'environnement
// DB_HOST / DB_NAME / DB_USER / DB_PASS.
//
// Voir config.example.php pour le modèle à copier.
// ---------------------------------------------------------------------------
$configFile = __DIR__ . '/config.local.php';
if (is_file($configFile)) {
    require $configFile;
}

$db_host = $db_host ?? (getenv('DB_HOST') ?: 'localhost');
$db_name = $db_name ?? (getenv('DB_NAME') ?: 'qasmi_qribaa');
$db_user = $db_user ?? (getenv('DB_USER') ?: 'root');
$db_pass = $db_pass ?? (getenv('DB_PASS') ?: '');

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}


define('WHATSAPP_NUMERO', '212616992710');
define('SITE_NOM', 'Qasmi & Qribaa');
define('UPLOADS_DIR', __DIR__ . '/uploads/');
define('UPLOADS_URL', '/uploads/');

require __DIR__ . '/includes/lang.php';
