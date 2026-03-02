<?php
http_response_code(404);
$currentPage = '';
$pageTitle = 'Seite nicht gefunden';
$metaDescription = 'Die angeforderte Seite wurde nicht gefunden.';
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="container">
    <h1>404 – Seite nicht gefunden</h1>
    <p>Die angeforderte Seite existiert nicht oder wurde verschoben.</p>
    <p><a href="<?= htmlspecialchars($tknd_base ?? '', ENT_QUOTES, 'UTF-8') ?>index.php" class="btn primary">Zur Startseite</a></p>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
