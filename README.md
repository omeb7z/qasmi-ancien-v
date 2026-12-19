# Qasmi & Qribaa — Boutique de vêtements traditionnels

Site vitrine et boutique de commande pour **Qasmi & Qribaa** (Fès) : vente et couture de
vêtements traditionnels (jellabas, caftans, tenues traditionnelles) en gros et au détail.

Application **PHP / MySQL** sans framework, bilingue **arabe (par défaut, RTL) / français**,
avec catalogue produits, fiche produit, enregistrement des commandes et envoi de la demande
directement via **WhatsApp**.

---

## Fonctionnalités

**Côté client (`public/`)**
- Catalogue des produits avec image principale, prix, description
- Fiche produit : galerie d'images, choix de la taille, de la couleur et de la quantité
- Formulaire de commande (nom, prénom, téléphone, ville…) enregistré en base puis transmis
  sur WhatsApp avec un message pré-rempli
- Basculement de langue arabe / français (`?lang=fr` / `?lang=ar`)

**Panneau d'administration (`admin/`)**
- Connexion sécurisée (`password_verify` + session)
- Tableau de bord et liste des produits
- Ajout de produit : jusqu'à 20 images uploadées, tailles et couleurs multiples
- Modification et suppression de produit (suppression en cascade des images, tailles,
  couleurs, commandes liées)
- Les fichiers uploadés sont stockés dans `uploads/`

---

## Structure du projet

```text
.
├── index2-old.html              Ancienne page d'accueil statique (archive)
├── config.php                   Configuration + connexion PDO (lit config.local.php)
├── config.example.php           Modèle à copier en config.local.php
├── database.sql                 Schéma de la base + compte admin par défaut
├── .htaccess                    Réécriture d'URL vers public/ et admin/
├── public/
│   ├── index.php                Catalogue / page d'accueil
│   ├── produit.php              Fiche produit + formulaire de commande
│   └── traiter_commande.php     Enregistre la commande et redirige vers WhatsApp
├── admin/
│   ├── login.php, logout.php    Authentification
│   ├── dashboard.php            Tableau de bord
│   ├── produits.php             Liste des produits
│   ├── ajouter_produit.php      Ajout (images, tailles, couleurs)
│   ├── modifier_produit.php     Édition
│   ├── supprimer_produit.php    Suppression
│   └── menu_admin.php
├── includes/
│   ├── header.php, footer.php   Gabarit HTML
│   ├── functions.php            Requêtes produits + helpers d'upload
│   └── lang.php                 Traductions arabe / français
├── assets/
│   ├── css/style.css, admin.css
│   ├── js/main.js
│   └── img/hero-banner.jpg
└── uploads/                     Images des produits
```

---

## Installation

Prérequis : PHP 8+ avec l'extension `pdo_mysql`, MySQL / MariaDB, Apache avec
`mod_rewrite` activé (ou Nginx équivalent).

1. **Base de données** — importer le schéma :

   ```bash
   mysql -u root -p < database.sql
   ```

2. **Configuration** — créer la configuration locale à partir du modèle et renseigner
   les identifiants de votre base :

   ```bash
   cp config.example.php config.local.php
   ```

   `config.local.php` est ignoré par git. Les identifiants peuvent aussi être fournis par
   les variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

3. **Dossiers d'upload** — s'assurer que `uploads/` est accessible en écriture par PHP :

   ```bash
   chmod -R 775 uploads/
   ```

4. **Lancer le site** — placer le dossier dans votre racine web (Apache avec `.htaccess`),
   ou pour un test local :

   ```bash
   php -S localhost:8000 -t public
   # puis http://localhost:8000
   ```

   Le `.htaccess` racine redirige `/` vers `public/index.php`, donc avec Apache le site
   est directement servi sur la racine du domaine.

### Accès administrateur

L'admin est accessible sur `/admin/` (redirigé vers `admin/login.php`).

Le compte par défaut créé par `database.sql` est :

| Identifiant | Mot de passe |
| --- | --- |
| `admin` | `admin123` |

> **Changez ce mot de passe après la première connexion.**

---

## Configuration utile

Dans `config.php` :

| Constante | Rôle |
| --- | --- |
| `WHATSAPP_NUMERO` | Numéro WhatsApp qui reçoit les commandes (format international sans `+`) |
| `SITE_NOM` | Nom affiché de la boutique |
| `UPLOADS_DIR` / `UPLOADS_URL` | Chemin disque et URL publique des images produits |

---

## Sécurité

- Les identifiants de base de données ne sont **pas** dans le dépôt : `config.php` lit
  `config.local.php` (ignoré par git) ou les variables d'environnement.
- Les mots de passe admin sont hachés avec `password_hash()` et vérifiés avec
  `password_verify()`.
- Les requêtes utilisent des requêtes préparées PDO.
- En production : utiliser un utilisateur MySQL dédié à droits limités, servir le site en
  HTTPS et changer le mot de passe admin par défaut.
