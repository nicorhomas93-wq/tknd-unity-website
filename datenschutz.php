<?php
$currentPage = 'datenschutz';
$pageTitle = 'Datenschutz';
$metaDescription = 'Datenschutzerklärung der TKND Unity GbR: Verantwortlicher, Zwecke, Rechtsgrundlagen, Speicherdauer, Ihre Rechte und Beschwerde bei der Aufsichtsbehörde.';
require __DIR__ . '/inc/header.php';
?>
<section class="section">
  <div class="container">
    <h1>Datenschutzerklärung</h1>
    <p>Stand: <?= date('d.m.Y') ?></p>

    <h2>1. Verantwortlicher</h2>
    <p><strong>TKND Unity GbR</strong><br>
    Konkordienstraße 54, 01127 Dresden<br>
    Telefon: <span class="num">0174 7009163</span><br>
    E‑Mail: <a href="mailto:info@tknd-unity.com">info@tknd-unity.com</a></p>

    <h2>2. Allgemeines</h2>
    <p>Wir verarbeiten personenbezogene Daten im Einklang mit der DSGVO und dem BDSG. Diese Erklärung informiert Sie über Art, Umfang, Zweck und Rechtsgrundlagen der Verarbeitung sowie über Ihre Rechte.</p>

    <h2>3. Erhebung und Verarbeitung auf dieser Website</h2>
    <h3>3.1 Server-Logs</h3>
    <p>Beim Aufruf unserer Seiten erhebt der Server automatisch Zugriffsdaten (u. a. IP-Adresse, Datum, Uhrzeit, angeforderte URL, Browser). Rechtsgrundlage: Art. 6 Abs. 1 lit. f DSGVO (berechtigtes Interesse an Sicherheit und Betrieb). Speicherdauer: in der Regel maximal 7 Tage, sofern nicht aus Sicherheitsgründen eine längere Aufbewahrung erforderlich ist (Art. 32 DSGVO).</p>

    <h3>3.2 Kontakt- und Anfrageformulare</h3>
    <p>Daten aus Kontakt- und Anfrageformularen (Name, E‑Mail, Nachricht, ggf. Anhänge) werden zur Bearbeitung Ihrer Anfrage verarbeitet. Rechtsgrundlage: Art. 6 Abs. 1 lit. b DSGVO (Vertragsanbahnung/Leistungserbringung) bzw. lit. f (berechtigtes Interesse an Kundenkommunikation). Speicherdauer: bis zur Erledigung und ggf. darüber hinaus im Rahmen gesetzlicher Aufbewahrungspflichten.</p>

    <h3>3.3 Anmelden / Kundenbereich</h3>
    <p>Für Login und Registrierung werden E‑Mail, Passwort (gehasht) und ggf. weitere Angaben an unseren Auth-Dienst (API) übermittelt. Die Verarbeitung erfolgt zur Vertragserfüllung bzw. zur Bereitstellung des Kunden- bzw. Technikerbereichs. Rechtsgrundlage: Art. 6 Abs. 1 lit. b DSGVO.</p>

    <h2>4. Weitergabe von Daten</h2>
    <p>Eine Weitergabe an Dritte erfolgt nur, soweit gesetzlich vorgesehen, Sie eingewilligt haben oder wir Auftragsverarbeiter einsetzen, die vertraglich zur Einhaltung des Datenschutzes verpflichtet sind (z. B. Hosting, E‑Mail-Versand).</p>

    <h2>5. Ihre Rechte</h2>
    <p>Sie haben das Recht auf Auskunft (Art. 15 DSGVO), Berichtigung (Art. 16), Löschung (Art. 17), Einschränkung der Verarbeitung (Art. 18), Datenübertragbarkeit (Art. 20) und Widerspruch (Art. 21). Sofern die Verarbeitung auf Einwilligung beruht, können Sie diese jederzeit widerrufen. Sie haben das Recht, sich bei einer Aufsichtsbehörde zu beschweren (Art. 77 DSGVO); zuständig ist z. B. die Sächsische Datenschutz- und Transparenzbeauftragte.</p>

    <h2>6. Sicherheit</h2>
    <p>Wir setzen technische und organisatorische Maßnahmen ein, um Ihre Daten gegen unbefugten Zugriff, Verlust und Missbrauch zu schützen (Art. 32 DSGVO). Die Kommunikation mit unserer Website kann per HTTPS verschlüsselt erfolgen.</p>

    <h2>7. Änderungen</h2>
    <p>Diese Datenschutzerklärung kann angepasst werden. Die aktuelle Fassung finden Sie stets auf dieser Seite.</p>

    <p><a href="<?= htmlspecialchars($tknd_base ?? '', ENT_QUOTES, 'UTF-8') ?>impressum.php">Impressum</a> · <a href="<?= htmlspecialchars($tknd_base ?? '', ENT_QUOTES, 'UTF-8') ?>index.php">Startseite</a></p>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
