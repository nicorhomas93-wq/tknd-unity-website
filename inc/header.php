<?php
if (!isset($tknd_company)) require __DIR__ . '/config.php';
$current = $currentPage ?? '';
$pageTitle = isset($pageTitle) ? $pageTitle : (isset($title) ? $title : 'Seite');
$metaDesc = isset($metaDescription) ? $metaDescription : ('TKND Unity GbR – IT-Rollouts, IT-Support und Projektbesetzung. ' . $pageTitle . '.');
$cssPath = function_exists('tknd_css_path') ? tknd_css_path() : $tknd_base . 'assets/site.css';
// Canonical-URL für SEO (Duplikate vermeiden)
$canonicalPath = $canonicalPath ?? (($current === 'index') ? 'index.php' : (($current === 'anfrage') ? 'anfrage-stellen.php' : $current . '.php'));
$canonicalUrl = rtrim($tknd_site_url ?? '', '/') . '/' . ltrim($canonicalPath, '/');
$ogImage = rtrim($tknd_site_url ?? '', '/') . '/' . ltrim($tknd_base, '/') . 'Logo_TKND.png';
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($tknd_company, ENT_QUOTES, 'UTF-8') ?> – <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#0a1216">
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="<?= htmlspecialchars($tknd_company . ' – ' . $pageTitle, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:locale" content="de_DE">
  <meta property="og:site_name" content="<?= htmlspecialchars($tknd_company, ENT_QUOTES, 'UTF-8') ?>">
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($tknd_company . ' – ' . $pageTitle, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= htmlspecialchars($cssPath, ENT_QUOTES, 'UTF-8') ?>">
  <!-- JSON-LD Strukturierte Daten (Organization + LocalBusiness) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "<?= htmlspecialchars($tknd_company, ENT_QUOTES, 'UTF-8') ?>",
    "url": "<?= htmlspecialchars($tknd_site_url ?? '', ENT_QUOTES, 'UTF-8') ?>",
    "logo": "<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>",
    "description": "IT-Rollouts, IT-Support (Remote & On-Site) und Projektbesetzung über unser Techniker-Netzwerk – effizient, sicher und skalierbar.",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Konkordienstraße 54",
      "addressLocality": "Dresden",
      "postalCode": "01127",
      "addressCountry": "DE"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+49-174-7009163",
      "contactType": "customer service",
      "email": "info@tknd-unity.com",
      "areaServed": "DE",
      "availableLanguage": "German"
    }
  }
  </script>
</head>
<body>
<header class="site-header" role="banner">
  <div class="container nav">
    <div class="brand">
      <a href="<?= htmlspecialchars($tknd_base . 'index.php', ENT_QUOTES, 'UTF-8') ?>">
        <img src="<?= htmlspecialchars($tknd_base . 'Logo_TKND.png', ENT_QUOTES, 'UTF-8') ?>" alt="TKND Unity GbR Logo" class="site-logo" width="160" height="auto" loading="eager" decoding="async">
      </a>
      <span class="name" aria-hidden="true"><?= htmlspecialchars($tknd_company, ENT_QUOTES, 'UTF-8') ?></span>
    </div>
    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="nav-links" aria-label="Menü öffnen oder schließen">Menü</button>
    <nav class="nav-links" id="nav-links" aria-label="Hauptnavigation">
      <a href="<?= $tknd_base ?>index.php"<?= $current === 'index' ? ' aria-current="page"' : '' ?>>Start</a>
      <a href="<?= $tknd_base ?>leistungen.php"<?= $current === 'leistungen' ? ' aria-current="page"' : '' ?>>Leistungen</a>
      <a href="<?= $tknd_base ?>projekte.php"<?= $current === 'projekte' ? ' aria-current="page"' : '' ?>>Projekte</a>
      <a href="<?= $tknd_base ?>ueber-uns.php"<?= $current === 'ueber-uns' ? ' aria-current="page"' : '' ?>>Über uns</a>
      <a href="<?= $tknd_base ?>kontakt.php"<?= $current === 'kontakt' ? ' aria-current="page"' : '' ?>>Kontakt</a>
      <a href="<?= $tknd_base ?>anfrage-stellen.php" class="btn primary"<?= $current === 'anfrage' ? ' aria-current="page"' : '' ?>>Anfrage stellen</a>
      <a href="<?= $tknd_base ?>impressum.php"<?= $current === 'impressum' ? ' aria-current="page"' : '' ?>>Impressum</a>
      <a href="<?= $tknd_base ?>datenschutz.php"<?= $current === 'datenschutz' ? ' aria-current="page"' : '' ?>>Datenschutz</a>
      <a href="<?= $tknd_base ?>anmelden.php" class="btn ghost"<?= $current === 'anmelden' ? ' aria-current="page"' : '' ?>>Anmelden</a>
    </nav>
  </div>
</header>
<main id="main-content">
