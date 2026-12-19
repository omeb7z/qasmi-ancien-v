<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' - ' : '' ?><?= SITE_NOM ?></title>

    <meta name="description" content="<?= isset($og_description) ? e($og_description) : 'Qasmi &amp; Qribaa — بيع و خياطة جميع الملابس التقليدية بالجملة والتقسيط، فاس. Vente et couture de vêtements traditionnels à Fès.' ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/img/favicon.png">

    <!-- Open Graph (WhatsApp, Facebook) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= SITE_NOM ?>">
    <meta property="og:title" content="<?= isset($page_title) ? e($page_title) . ' - ' : '' ?><?= SITE_NOM ?>">
    <meta property="og:description" content="<?= isset($og_description) ? e($og_description) : 'بيع و خياطة جميع الملابس التقليدية بالجملة والتقسيط، فاس.' ?>">
    <meta property="og:image" content="<?= isset($og_image) ? e($og_image) : 'https://qasmikribaa.site.je/assets/img/hero-banner.jpg' ?>">
    <meta property="og:url" content="https://qasmikribaa.site.je/">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= SITE_NOM ?>">
    <meta name="twitter:description" content="<?= isset($og_description) ? e($og_description) : 'بيع و خياطة جميع الملابس التقليدية بالجملة والتقسيط، فاس.' ?>">
    <meta name="twitter:image" content="<?= isset($og_image) ? e($og_image) : 'https://qasmikribaa.site.je/assets/img/hero-banner.jpg' ?>">

    <link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/style.css') ?: time() ?>">
</head>
<body class="lang-<?= $lang ?>">
    <?php
        $paramsAr = array_merge($_GET, ['lang' => 'ar']);
        $paramsFr = array_merge($_GET, ['lang' => 'fr']);
    ?>
    <header class="site-header">
        <div class="header-inner">
            <a href="/" class="logo">
                Qasmi &amp; Qribaa
                <span class="logo-ar">قاسمي و قريبعة</span>
            </a>
            <nav>
                <a href="/"><?= t('nav_accueil') ?></a>
                <a href="https://wa.me/<?= WHATSAPP_NUMERO ?>" target="_blank" class="nav-cta"><?= t('nav_whatsapp') ?></a>
                <div class="lang-switch">
                    <a href="?<?= http_build_query($paramsAr) ?>" class="<?= $lang === 'ar' ? 'lang-actif' : '' ?>">AR</a>
                    <span>/</span>
                    <a href="?<?= http_build_query($paramsFr) ?>" class="<?= $lang === 'fr' ? 'lang-actif' : '' ?>">FR</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="marquee-bar" aria-hidden="true">
        <div class="marquee-piste">
            <?php for ($i = 0; $i < 2; $i++): ?>
                <span class="marquee-groupe">
                    <span>قاسمي و قريبعة</span>
                    <span class="marquee-sep">✦</span>
                    <span><?= $lang === 'ar' ? 'أفضل جودة فالسوق' : 'La meilleure qualité du marché' ?></span>
                    <span class="marquee-sep">✦</span>
                    <span><?= $lang === 'ar' ? 'خياطة تقليدية أصيلة بفاس' : 'Confection traditionnelle authentique à Fès' ?></span>
                    <span class="marquee-sep">✦</span>
                    <span><?= $lang === 'ar' ? 'اطلبو دابا عبر واتساب' : 'Commandez dès maintenant sur WhatsApp' ?></span>
                    <span class="marquee-sep">✦</span>
                </span>
            <?php endfor; ?>
        </div>
    </div>

    <div class="sfifa sfifa--on-ink" aria-hidden="true"></div>

    <a
        href="https://wa.me/<?= WHATSAPP_NUMERO ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="wa-flottant"
        aria-label="<?= $lang === 'ar' ? 'تواصل معنا عبر واتساب' : 'Nous contacter sur WhatsApp' ?>"
    >
        <span aria-hidden="true">◔</span>
    </a>

    <script src="/assets/js/main.js" defer></script>

    <main class="site-main">