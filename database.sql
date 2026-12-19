-- ============================================
-- Base de données: Qasmi & Qribaa
-- ============================================

CREATE DATABASE IF NOT EXISTS qasmi_qribaa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qasmi_qribaa;

-- --------------------------------------------
-- Table: admin
-- Comptes de connexion pour le panneau de gestion
-- --------------------------------------------
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- hashé avec password_hash()
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------
-- Table: produits
-- Les modèles vendus par la boutique
-- --------------------------------------------
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    image VARCHAR(255), -- nom du fichier dans /uploads
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------
-- Table: produit_tailles
-- Chaque produit peut avoir plusieurs tailles (flexible)
-- --------------------------------------------
CREATE TABLE produit_tailles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    taille VARCHAR(50) NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- --------------------------------------------
-- Table: produit_couleurs
-- Chaque produit peut avoir plusieurs couleurs (flexible)
-- --------------------------------------------
CREATE TABLE produit_couleurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    couleur VARCHAR(50) NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- --------------------------------------------
-- Table: produit_images
-- Galerie d'images d'un produit (la 1re image sert d'image principale)
-- --------------------------------------------
CREATE TABLE produit_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    ordre INT NOT NULL DEFAULT 1,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- --------------------------------------------
-- Table: commandes
-- Enregistrement des demandes clients (avant envoi WhatsApp)
-- --------------------------------------------
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    taille VARCHAR(50),
    couleur VARCHAR(50),
    ville VARCHAR(100) NOT NULL,
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- --------------------------------------------
-- Compte admin par défaut
-- username: admin | password: admin123
-- (⚠️ CHANGE-le après la première connexion)
-- --------------------------------------------
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
