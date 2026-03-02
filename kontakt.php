<?php
// kontakt.php – Composer-Autoload + PHPMailer + SMTP + PRG + CSRF + Honeypot

$debug = isset($_GET['debug']);
if ($debug) { ini_set('display_errors','1'); error_reporting(E_ALL); }
ini_set('log_errors','1'); ini_set('error_log', __DIR__.'/php-error.log');

require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$SUBJECT = 'Neue Kontaktanfrage (Website)';
$DOMAIN  = $_SERVER['HTTP_HOST'] ?? 'tknd-unity-gbr.com';

// CSRF
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
$csrf_token = $_SESSION['csrf_token'];

function sanitize_text($s){ return trim(strip_tags((string)$s)); }
function sanitize_email($s){ $s = trim((string)$s); if (preg_match('/[\r\n]/',$s)) return ''; return filter_var($s, FILTER_SANITIZE_EMAIL); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf'])) { $errors[] = 'Ungültiges Formular (CSRF).'; }
  if (!empty($_POST['website_hp'])) { header('Location: kontakt.php?sent=1'); exit; }

  $name    = sanitize_text($_POST['name'] ?? '');
  $email   = sanitize_email($_POST['email'] ?? '');
  $thema   = sanitize_text($_POST['thema'] ?? '');
  $message = sanitize_text($_POST['nachricht'] ?? '');

  if ($name==='')   $errors[] = 'Bitte Namen angeben.';
  if ($email==='' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Bitte gültige E‑Mail angeben.';
  if ($message==='') $errors[] = 'Bitte eine Nachricht eingeben.';

  if (!$errors) {
    $cfgFile = __DIR__ . '/config.mail.php';
    if (!is_file($cfgFile)) {
      $errors[] = 'config.mail.php fehlt neben kontakt.php.';
    } else {
      $cfg = require $cfgFile;

      $body  = "Neue Kontaktanfrage über die Website:\n\n";
      $body .= "Name:   $name\n";
      $body .= "E-Mail: $email\n";
      $body .= "Thema:  $thema\n";
      $body .= "Nachricht:\n$message\n\n";
      $body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'n/a') . "\n";
      $body .= "Host: " . $DOMAIN . "\n";
      $body .= "Zeit: " . date('Y-m-d H:i:s') . "\n";

      $mail = new PHPMailer(true);
      try {
        $mail->isSMTP();
        $mail->Host       = $cfg['SMTP_HOST'];
        $mail->Port       = (int)$cfg['SMTP_PORT'];
        $mail->SMTPSecure = $cfg['SMTP_SECURE'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $cfg['SMTP_USER'];
        $mail->Password   = $cfg['SMTP_PASS'];
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($cfg['MAIL_FROM'], 'TKND Unity Website');
        $mail->addAddress($cfg['MAIL_TO']);
        if (!empty($cfg['MAIL_CC'])) $mail->addCC($cfg['MAIL_CC']);

        $mail->Subject = $SUBJECT;
        $mail->Body    = $body;

        $mail->send();
        // Anfrage zusätzlich ins CRM übernehmen (Nutzer sieht nur die Website)
        if (is_file(__DIR__ . '/config.crm.php')) {
            require_once __DIR__ . '/lib/send-to-crm.php';
            send_website_submission_to_crm([
                'name' => $name,
                'email' => $email,
                'company' => null,
                'phone' => null,
                'theme' => $thema,
                'message' => $message,
            ]);
        }
        header('Location: kontakt.php?sent=1');
        exit;
      } catch (Exception $e) {
        $errors[] = 'Versand fehlgeschlagen: ' . $e->getMessage();
      }
    }
  }
}
?>
<?php
$siteUrl = 'https://tknd-unity-gbr.com';
$canonicalUrl = $siteUrl . '/kontakt.php';
$metaDesc = 'Kontakt zu TKND Unity GbR: Projekt anfragen, Kapazität anfragen. Kontaktformular, Telefon und E-Mail – wir melden uns zügig.';
$ogImage = $siteUrl . '/Logo_TKND.png';
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Kontakt – TKND Unity GbR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#0a1216">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="Kontakt – TKND Unity GbR">
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:locale" content="de_DE">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Kontakt – TKND Unity GbR">
  <meta name="twitter:description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
  <?php
  $cssPath = (file_exists(__DIR__ . '/assets/css/styles.css')) ? 'assets/css/styles.css' : 'assets/site.css';
  ?>
  <link rel="stylesheet" href="<?= htmlspecialchars($cssPath, ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="page-contact">
<header class="site-header" role="banner">
  <div class="container">
    <div class="nav">
      <div class="brand">
        <img src="/Logo_TKND.png" alt="TKND Unity GbR Logo" class="site-logo" width="160" height="auto" loading="eager" decoding="async">
        <span class="name" aria-hidden="true">TKND Unity GbR</span>
      </div>
      <button class="nav-toggle" aria-expanded="false" aria-controls="nav-links" aria-label="Menü öffnen/schließen">Menü</button>
      <nav class="nav-links" id="nav-links" aria-label="Hauptnavigation">
        <a href="/index.php">Start</a>
        <a href="/leistungen.php">Leistungen</a>
        <a href="/projekte.php">Projekte</a>
        <a href="/ueber-uns.php">Über uns</a>
        <a href="/kontakt.php" aria-current="page">Kontakt</a>
        <a href="/anfrage-stellen.php">Anfrage stellen</a>
        <a href="/impressum.php">Impressum</a>
        <a href="/anmelden.php" class="btn ghost">Anmelden</a>
      </nav>
    </div>
  </div>
</header>

<section class="hero">
  <div class="container">
    <h1>Kontakt</h1>
    <p>Projekt starten oder Kapazität anfragen? Wir melden uns zügig mit einem Vorschlag.</p>
    <div class="cta" style="margin-top:16px;display:flex;gap:12px;flex-wrap:wrap">
      <a href="mailto:info@tknd-unity.com" class="btn primary">E‑Mail senden</a>
      <a href="tel:+491747009163" class="btn ghost">Anrufen</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">

    <?php if (isset($_GET['sent'])): ?>
      <div id="sent" class="notice" role="status">Ihre Nachricht wurde erfolgreich versendet.</div>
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

    <h2>Direktkontakt</h2>
    <p>TKND Unity GbR • Konkordienstraße 54, 01127 Dresden • Telefon:
       <span class="num">0174&nbsp;7009163</span> • E‑Mail:
       <a href="mailto:info@tknd-unity.com">info@tknd-unity.com</a></p>

    <form method="post" action="/kontakt.php" class="grid" autocomplete="on" novalidate>
      <!-- CSRF -->
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
      <!-- Honeypot -->
      <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-10000px;opacity:0;height:0;width:0">

      <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" placeholder="Ihr Name" required
               value="<?= isset($name) ? htmlspecialchars($name, ENT_QUOTES, 'UTF-8') : '' ?>">
      </div>

      <div class="field">
        <label for="email">E‑Mail</label>
        <input id="email" name="email" type="email" placeholder="Ihre E‑Mail" required
               value="<?= isset($email) ? htmlspecialchars($email, ENT_QUOTES, 'UTF-8') : '' ?>">
      </div>

      <div class="field">
        <label for="thema">Thema</label>
        <select id="thema" name="thema">
          <?php $options = ['IT‑Rollout','On‑Site Support','Remote Support','IT‑Support allgemein','Projektbesetzung'];
                $sel = $thema ?? ''; foreach ($options as $opt) { $s = ($opt === $sel) ? ' selected' : ''; echo '<option'.$s.'>'.htmlspecialchars($opt, ENT_QUOTES, 'UTF-8').'</option>'; } ?>
        </select>
      </div>

      <div class="field" style="grid-column:1 / -1">
        <label for="nachricht">Nachricht</label>
        <textarea id="nachricht" name="nachricht" rows="5" placeholder="Ihr Anliegen..." required><?= isset($message) ? htmlspecialchars($message, ENT_QUOTES, 'UTF-8') : '' ?></textarea>
      </div>

      <button type="submit" class="btn primary">Anfrage absenden</button>
    </form>
  </div>
</section>

<footer class="site-footer" role="contentinfo">
  <div class="container">
    © 2025 TKND Unity GbR • Konkordienstraße 54, 01127 Dresden • Telefon:
    <span class="num">0174&nbsp;7009163</span> • E‑Mail:
    <a href="mailto:info@tknd-unity.com">info@tknd-unity.com</a><br>
    <a href="/impressum.php">Impressum</a> • <a href="/datenschutz.php">Datenschutz</a>
  </div>
</footer>
</body>
</html>
