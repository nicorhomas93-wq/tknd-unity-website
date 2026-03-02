<?php
$currentPage = 'index';
$pageTitle = 'Start';
$metaDescription = 'TKND Unity GbR: IT-Rollouts, IT-Support (Remote & On-Site) und Projektbesetzung über unser Techniker-Netzwerk – effizient, sicher und skalierbar.';
require __DIR__ . '/inc/header.php';
?>
<section id="home" class="hero">
  <div class="container">
    <h1>Digitale Lösungen, die verbinden.</h1>
    <p>Wir realisieren <strong>IT-Rollouts</strong>, <strong>IT-Support</strong> (Remote &amp; On-Site) und besetzen vielseitige Projekte über unser <strong>Techniker-Netzwerk</strong> – effizient, sicher und skalierbar.</p>
    <div class="cta">
      <a href="<?= $tknd_base ?>leistungen.php" class="btn primary">Unsere Leistungen</a>
      <a href="<?= $tknd_base ?>projekte.php" class="btn ghost">Referenzen</a>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <h2>Was uns ausmacht</h2>
    <div class="cards">
      <article class="card">
        <h3>Planbar</h3>
        <p>Checklisten, klare Zeitfenster und saubere Übergaben reduzieren Downtime.</p>
      </article>
      <article class="card">
        <h3>Skalierbar</h3>
        <p>Bundesweites Netzwerk für schnelle Besetzung und Kapazität.</p>
      </article>
      <article class="card">
        <h3>Transparent</h3>
        <p>Status, Reporting und dokumentierte Ergebnisse – jederzeit nachvollziehbar.</p>
      </article>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
