<?php
/**
 * Anfrage stellen – Kunden können hier eine Anfrage mit optionalem Anhang senden.
 * Alles im Website-Look; Daten werden nur ins CRM übernommen (niemand sieht das CRM).
 */
$debug = isset($_GET['debug']);
if ($debug) { ini_set('display_errors','1'); error_reporting(E_ALL); }
ini_set('log_errors','1'); ini_set('error_log', __DIR__.'/php-error.log');

$errors = [];
$sent = false;

if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
$csrf_token = $_SESSION['csrf_token'];

function sanitize_text($s){ return trim(strip_tags((string)$s)); }
function sanitize_email($s){ $s = trim((string)$s); if (preg_match('/[\r\n]/',$s)) return ''; return filter_var($s, FILTER_SANITIZE_EMAIL); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf'])) { $errors[] = 'Ungültiges Formular (CSRF).'; }
  if (!empty($_POST['website_hp'])) { header('Location: anfrage-stellen.php?sent=1'); exit; }

  $name    = sanitize_text($_POST['name'] ?? '');
  $email   = sanitize_email($_POST['email'] ?? '');
  $company = sanitize_text($_POST['company'] ?? '');
  $phone   = sanitize_text($_POST['phone'] ?? '');
  $thema   = sanitize_text($_POST['thema'] ?? '');
  $message = sanitize_text($_POST['nachricht'] ?? '');

  if ($name === '') $errors[] = 'Bitte Namen angeben.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Bitte gültige E‑Mail angeben.';
  if ($message === '') $errors[] = 'Bitte eine Nachricht eingeben.';

  $attachments = [];
  $fileNames = $_FILES['anhang']['name'] ?? [];
  if (!is_array($fileNames)) $fileNames = $fileNames ? [$fileNames] : [];
  $fileTmp = $_FILES['anhang']['tmp_name'] ?? [];
  if (!is_array($fileTmp)) $fileTmp = $fileTmp ? [$fileTmp] : [];
  $fileErr = $_FILES['anhang']['error'] ?? [];
  if (!is_array($fileErr)) $fileErr = $fileErr ? [$fileErr] : [];
  $fileSize = $_FILES['anhang']['size'] ?? [];
  if (!is_array($fileSize)) $fileSize = $fileSize ? [$fileSize] : [];
  $fileType = $_FILES['anhang']['type'] ?? [];
  if (!is_array($fileType)) $fileType = $fileType ? [$fileType] : [];
  foreach ($fileNames as $i => $fn) {
    if (empty($fn)) continue;
      $tmp = $fileTmp[$i] ?? '';
      $err = $fileErr[$i] ?? UPLOAD_ERR_NO_FILE;
      if ($err !== UPLOAD_ERR_OK || !$tmp || !is_uploaded_file($tmp)) continue;
      $size = (int)($fileSize[$i] ?? 0);
      if ($size > 8 * 1024 * 1024) continue; // max 8 MB pro Datei
      $content = @file_get_contents($tmp);
      if ($content !== false) {
        $attachments[] = [
          'filename' => $fn,
          'contentType' => $fileType[$i] ?? 'application/octet-stream',
          'contentBase64' => base64_encode($content),
        ];
      }
      if (count($attachments) >= 3) break; // max 3 Anhänge
    }
  }

  if (!$errors) {
    if (is_file(__DIR__ . '/config.crm.php')) {
      require_once __DIR__ . '/lib/send-to-crm.php';
      $result = send_website_submission_to_crm([
        'name' => $name,
        'email' => $email,
        'company' => $company ?: null,
        'phone' => $phone ?: null,
        'theme' => $thema ?: 'Anfrage',
        'message' => $message,
        'attachments' => $attachments,
      ]);
      if (!$result['ok'] && $result['error']) {
        error_log('[anfrage-stellen] CRM: ' . $result['error']);
      }
    }
    header('Location: anfrage-stellen.php?sent=1');
    exit;
  }
}
?>
<?php
$siteUrl = 'https://tknd-unity-gbr.com';
$canonicalUrl = $siteUrl . '/anfrage-stellen.php';
$metaDesc = 'Anfrage an TKND Unity GbR: IT-Rollout, IT-Support oder Projektbesetzung unverbindlich anfragen. Schnelle Rückmeldung.';
$ogImage = $siteUrl . '/Logo_TKND.png';
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Anfrage stellen – TKND Unity GbR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#0a1216">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="Anfrage stellen – TKND Unity GbR">
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:locale" content="de_DE">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Anfrage stellen – TKND Unity GbR">
  <meta name="twitter:description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <?php $cssPath = (file_exists(__DIR__ . '/assets/css/styles.css')) ? 'assets/css/styles.css' : 'assets/site.css'; ?>
  <link rel="stylesheet" href="<?= htmlspecialchars($cssPath, ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="page-anfrage">
<header class="site-header" role="banner">
  <div class="container">
    <div class="nav">
      <div class="brand">
        <img src="Logo_TKND.png" alt="TKND Unity GbR Logo" class="site-logo" width="160" height="auto" loading="eager" decoding="async">
        <span class="name" aria-hidden="true">TKND Unity GbR</span>
      </div>
      <button class="nav-toggle" aria-expanded="false" aria-controls="nav-links" aria-label="Menü öffnen/schließen">Menü</button>
      <nav class="nav-links" id="nav-links" aria-label="Hauptnavigation">
        <a href="index.php">Start</a>
        <a href="leistungen.php">Leistungen</a>
        <a href="projekte.php">Projekte</a>
        <a href="ueber-uns.php">Über uns</a>
        <a href="kontakt.php">Kontakt</a>
        <a href="anfrage-stellen.php" aria-current="page">Anfrage stellen</a>
        <a href="impressum.php">Impressum</a>
        <a href="anmelden.php" class="btn ghost">Anmelden</a>
      </nav>
    </div>
  </div>
</header>

<section class="hero">
  <div class="container">
    <h1>Anfrage stellen</h1>
    <p>Beschreiben Sie Ihr Anliegen – wir übernehmen Ihre Anfrage und melden uns bei Ihnen.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (isset($_GET['sent'])): ?>
      <div id="sent" class="notice" role="status">Ihre Anfrage wurde übermittelt. Wir melden uns in Kürze bei Ihnen.</div>
      <script>document.getElementById('sent')?.scrollIntoView({behavior:'smooth'});</script>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="notice" role="alert" style="border-color:#ff5a5a;color:#ffd7d7;background:#261616">
        <strong>Bitte prüfen:</strong>
        <ul style="margin:8px 0 0 18px">
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="" class="grid" autocomplete="on" novalidate enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
      <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-10000px;opacity:0;height:0;width:0">

      <div class="field">
        <label for="name">Name *</label>
        <input id="name" name="name" type="text" placeholder="Ihr Name" required value="<?= isset($name) ? htmlspecialchars($name, ENT_QUOTES, 'UTF-8') : '' ?>">
      </div>
      <div class="field">
        <label for="email">E‑Mail *</label>
        <input id="email" name="email" type="email" placeholder="Ihre E‑Mail" required value="<?= isset($email) ? htmlspecialchars($email, ENT_QUOTES, 'UTF-8') : '' ?>">
      </div>
      <div class="field">
        <label for="company">Firma (optional)</label>
        <input id="company" name="company" type="text" placeholder="Firma" value="<?= isset($company) ? htmlspecialchars($company, ENT_QUOTES, 'UTF-8') : '' ?>">
      </div>
      <div class="field">
        <label for="phone">Telefon (optional)</label>
        <input id="phone" name="phone" type="text" placeholder="Telefon" value="<?= isset($phone) ? htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') : '' ?>">
      </div>
      <div class="field" style="grid-column:1/-1">
        <label for="thema">Thema</label>
        <select id="thema" name="thema">
          <option value="IT-Rollout"<?= isset($thema) && $thema === 'IT-Rollout' ? ' selected' : '' ?>>IT-Rollout</option>
          <option value="On-Site Support"<?= isset($thema) && $thema === 'On-Site Support' ? ' selected' : '' ?>>On-Site Support</option>
          <option value="Remote Support"<?= isset($thema) && $thema === 'Remote Support' ? ' selected' : '' ?>>Remote Support</option>
          <option value="IT-Support allgemein"<?= isset($thema) && $thema === 'IT-Support allgemein' ? ' selected' : '' ?>>IT-Support allgemein</option>
          <option value="Projektbesetzung"<?= isset($thema) && $thema === 'Projektbesetzung' ? ' selected' : '' ?>>Projektbesetzung</option>
        </select>
      </div>
      <div class="field" style="grid-column:1/-1">
        <label for="nachricht">Ihr Anliegen *</label>
        <textarea id="nachricht" name="nachricht" rows="6" placeholder="Beschreiben Sie Ihr Projekt oder Ihre Anfrage..." required><?= isset($message) ? htmlspecialchars($message, ENT_QUOTES, 'UTF-8') : '' ?></textarea>
      </div>
      <div class="field" style="grid-column:1/-1">
        <label for="anhang">Anhänge (optional, max. 3 Dateien, je 8 MB)</label>
        <input id="anhang" name="anhang[]" type="file" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.png,.jpg,.jpeg">
      </div>
      <div class="field" style="grid-column:1/-1">
        <button type="submit" class="btn primary">Anfrage absenden</button>
      </div>
    </form>
  </div>
</section>

<footer class="site-footer" role="contentinfo">
  <div class="container">
    © 2025 TKND Unity GbR • Konkordienstraße 54, 01127 Dresden • Telefon: <span class="num">0174 7009163</span> • E‑Mail: <a href="mailto:info@tknd-unity.com">info@tknd-unity.com</a><br>
    <a href="impressum.php">Impressum</a> • <a href="datenschutz.php">Datenschutz</a>
  </div>
</footer>
</body>
</html>
