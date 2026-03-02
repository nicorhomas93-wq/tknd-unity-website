<?php
if (!isset($tknd_company)) { require __DIR__ . '/config.php'; }
$jsPath = function_exists('tknd_js_path') ? tknd_js_path() : ($tknd_base . 'assets/js/main.js');
?>
</main>
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <p>© <?= (int) $tknd_year ?> <?= htmlspecialchars($tknd_company, ENT_QUOTES, 'UTF-8') ?> · Alle Rechte vorbehalten.</p>
    <p class="footer-links">
      <a href="<?= $tknd_base ?>impressum.php">Impressum</a>
      <span aria-hidden="true"> · </span>
      <a href="<?= $tknd_base ?>datenschutz.php">Datenschutz</a>
    </p>
    <p class="small">Konkordienstraße 54, 01127 Dresden · Telefon: <span class="num">0174 7009163</span> · E-Mail: <a href="mailto:info@tknd-unity.com">info@tknd-unity.com</a></p>
  </div>
</footer>
<script src="<?= htmlspecialchars($jsPath, ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
