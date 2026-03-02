<?php
// Kopieren nach config.mail.php und Werte anpassen. config.mail.php wird nicht ins Git übernommen.
return [
  'SMTP_HOST'   => 'smtp.example.com',
  'SMTP_PORT'   => 587,
  'SMTP_SECURE' => 'tls',
  'SMTP_USER'   => 'ihre-email@example.com',
  'SMTP_PASS'   => 'Ihr-Passwort',
  'MAIL_FROM'   => 'noreply@ihre-domain.de',
  'MAIL_TO'     => 'empfaenger@ihre-domain.de',
  'MAIL_CC'     => ''
];
