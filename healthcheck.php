<?php
header('Content-Type: text/plain; charset=UTF-8');
$ok = true;
function check($name, $cond){ echo ($cond ? "[OK] " : "[FAIL] ") . $name . "\n"; return $cond; }

$ok &= check('assets/styles.css erreichbar', file_exists(__DIR__ . '/assets/styles.css'));
$ok &= check('Logo_TKND.png vorhanden', file_exists(__DIR__ . '/Logo_TKND.png'));
$ok &= check('config.mail.php vorhanden', file_exists(__DIR__ . '/config.mail.php'));
$ok &= check('PHPMailer.php vorhanden', file_exists(__DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php'));
$ok &= check('SMTP.php vorhanden', file_exists(__DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php'));
$ok &= check('Exception.php vorhanden', file_exists(__DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php'));

if ($ok) {
  echo "\nAlle Pflichtpfade sind vorhanden.\n";
} else {
  echo "\nBitte fehlende Dateien/Pfade bereitstellen.\n";
}
