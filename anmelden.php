<?php $title = "Anmelden"; ?>
<?php
$company='TKND Unity GbR'; $year=date('Y');
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($company) ?> – <?= htmlspecialchars($title ?? 'Seite') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/styles.css">
</head><body>
<header class="site-header"><div class="container nav">
  <div class="brand"><img src="Logo_TKND.png" alt="Logo" class="site-logo"><span class="name"><?= htmlspecialchars($company) ?></span></div>
  <button class="nav-toggle" aria-label="Menü">Menü</button>
  <nav class="nav-links">
    <a href="index.php">Start</a>
    <a href="leistungen.php">Leistungen</a>
    <a href="projekte.php">Projekte</a>
    <a href="ueber-uns.php">Über uns</a>
    <a href="kontakt.php" class="btn primary">Kontakt</a>
    <a href="impressum.php">Impressum</a>
    <a href="anmelden.php">Anmelden</a>
  </nav>
</div></header>
<main>

<section class="hero"><div class="container"><h1>Anmelden</h1>
  <p>Zugriff auf Projektstatus, Dokumente und Termine. (Hinweis: Demo‑Formular – serverseitige Verarbeitung bitte ergänzen.)</p>
</div></section>
<section class="section"><div class="container"><div class="grid">
  <div class="field"><label for="user">E‑Mail oder Benutzername</label><input id="user" placeholder="name@example.com"></div>
  <div class="field"><label for="pass">Passwort</label><input id="pass" type="password" placeholder="••••••••"></div>
</div>
<div class="cta"><a class="btn primary" href="#">Anmelden</a><a class="btn ghost" href="#">Passwort vergessen</a></div>
<hr style="margin:24px 0;border:0;border-top:1px solid #1b222c">
<h2>Registrieren</h2>
<div class="grid"><div class="field"><label for="rname">Name</label><input id="rname" placeholder="Ihr Name"></div>
<div class="field"><label for="remail">E‑Mail</label><input id="remail" type="email" placeholder="name@example.com"></div>
<div class="field"><label for="rpass">Passwort</label><input id="rpass" type="password" placeholder="mind. 8 Zeichen"></div></div>
<a class="btn primary" href="#">Konto erstellen</a>
</div></section>

</main>
<footer class="site-footer"><div class="container">
  <p>© <?= $year ?> <?= htmlspecialchars($company) ?> · Alle Rechte vorbehalten.</p>
  <p class="small"><a href="impressum.php" style="color:#9aa7b3;">Impressum</a></p>
</div></footer>
<script src="assets/js/main.js"></script></body></html>
