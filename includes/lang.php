<?php
// ============================================
// Système de traduction (Arabe / Français)
// Arabe = langue par défaut
// ============================================

$translations = [

    'nav_accueil' => ['ar' => 'الرئيسية', 'fr' => 'Accueil'],
    'nav_whatsapp' => ['ar' => 'واتساب', 'fr' => 'WhatsApp'],

    'hero_eyebrow' => ['ar' => 'فاس · منذ الأزل', 'fr' => 'Fès · Depuis toujours'],
    'hero_title' => ['ar' => 'الملابس التقليدية<br>بالجملة والتقسيط', 'fr' => 'Vêtements traditionnels<br>en gros et au détail'],
    'hero_sub' => ['ar' => 'بيع و خياطة الملابس التقليدية', 'fr' => 'Vente & couture de vêtements traditionnels'],
    'hero_desc' => [
        'ar' => 'جلابات وقفاطين وألبسة تقليدية مصنوعة بفاس. كل قطعة متوفرة بعدة مقاسات وألوان، الطلب مباشرة عبر واتساب.',
        'fr' => 'Jellabas, kaftans et tenues traditionnelles confectionnées à Fès. Chaque pièce est disponible en plusieurs tailles et coloris, commande directe via WhatsApp.'
    ],
    'hero_btn_collection' => ['ar' => 'شوفو المجموعة', 'fr' => 'Découvrir la collection'],
    'hero_btn_contact' => ['ar' => 'تواصلو معانا', 'fr' => 'Commander sur WhatsApp'],

    'catalogue_eyebrow' => ['ar' => 'المجموعة ديالنا', 'fr' => 'Notre collection'],
    'catalogue_titre' => ['ar' => 'الموديلات المتوفرة', 'fr' => 'Les modèles disponibles'],
    'catalogue_vide' => ['ar' => 'ماكاين حتى منتوج دابا. عاودو زوروناً قريبا!', 'fr' => "Aucun produit disponible pour le moment. Revenez bientôt !"],

    'produit_form_titre' => ['ar' => 'دير الطلبية', 'fr' => 'Passer commande'],
    'produit_label_nom' => ['ar' => 'الاسم العائلي', 'fr' => 'Nom'],
    'produit_label_prenom' => ['ar' => 'الاسم الشخصي', 'fr' => 'Prénom'],
    'produit_label_telephone' => ['ar' => 'رقم الهاتف', 'fr' => 'Téléphone'],
    'produit_label_quantite' => ['ar' => 'الكمية', 'fr' => 'Quantité'],
    'produit_label_taille' => ['ar' => 'المقاس', 'fr' => 'Taille'],
    'produit_label_couleur' => ['ar' => 'اللون', 'fr' => 'Couleur'],
    'produit_label_ville' => ['ar' => 'المدينة / مكان التوصيل', 'fr' => 'Ville / Lieu de livraison'],
    'produit_btn_commander' => ['ar' => 'اطلب عبر واتساب', 'fr' => 'Commander via WhatsApp'],

    'footer_slogan' => ['ar' => 'بيع و خياطة جميع الملابس التقليدية بالجملة والتقسيط', 'fr' => 'Vente & couture de vêtements traditionnels, en gros et au détail'],
];

// --- Détermine la langue active ---
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'fr'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'ar';
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

// --- Fonction de traduction: t('cle') ---
function t($cle) {
    global $translations, $lang;
    return $translations[$cle][$lang] ?? $cle;
}
