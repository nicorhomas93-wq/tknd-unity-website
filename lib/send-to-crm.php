<?php
/**
 * Sendet eine Website-Anfrage an die CRM-API.
 * Wird nur von PHP (kontakt.php etc.) aufgerufen – Nutzer sehen nur die Website.
 * Bei Fehlern bricht die Seite nicht ab; Fehler werden nur geloggt.
 *
 * @param array $data ['name' => string, 'email' => string, 'company' => string|null, 'phone' => string|null, 'theme' => string, 'message' => string, 'attachments' => array|null]
 * @return array ['ok' => bool, 'error' => string|null]
 */
function send_website_submission_to_crm(array $data) {
    try {
        $configFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config.crm.php';
        if (!is_file($configFile)) {
            return ['ok' => false, 'error' => 'config.crm.php fehlt'];
        }
        $cfg = @require $configFile;
        if (!is_array($cfg)) {
            return ['ok' => false, 'error' => 'Ungültige config.crm.php'];
        }
        $base = isset($cfg['CRM_API_URL']) ? rtrim((string) $cfg['CRM_API_URL'], '/') : '';
        $key = isset($cfg['WEBSITE_API_KEY']) ? (string) $cfg['WEBSITE_API_KEY'] : '';
        if ($base === '' || $key === '') {
            return ['ok' => false, 'error' => 'CRM nicht konfiguriert'];
        }
        $url = $base . '/api/public/website/submit';
        $payload = [
            'name' => isset($data['name']) ? (string) $data['name'] : '',
            'email' => isset($data['email']) ? (string) $data['email'] : '',
            'company' => !empty($data['company']) ? (string) $data['company'] : null,
            'phone' => !empty($data['phone']) ? (string) $data['phone'] : null,
            'theme' => isset($data['theme']) ? (string) $data['theme'] : 'Kontaktanfrage',
            'message' => isset($data['message']) ? (string) $data['message'] : '',
        ];
        if (!empty($data['attachments']) && is_array($data['attachments'])) {
            $payload['attachments'] = array_slice($data['attachments'], 0, 5);
        }
        $json = @json_encode($payload, JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return ['ok' => false, 'error' => 'Daten konnten nicht codiert werden'];
        }
        $opts = [
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json; charset=utf-8\r\nX-Website-Api-Key: " . $key . "\r\n",
                'content' => $json,
                'timeout' => 20,
                'ignore_errors' => true,
            ],
        ];
        if (stripos($base, 'https://') === 0) {
            $opts['ssl'] = ['verify_peer' => true, 'verify_peer_name' => true];
        }
        $ctx = stream_context_create($opts);
        $response = @file_get_contents($url, false, $ctx);
        if ($response === false) {
            return ['ok' => false, 'error' => 'Verbindung zur CRM-API fehlgeschlagen'];
        }
        $decoded = @json_decode($response, true);
        if (isset($decoded['ok']) && $decoded['ok'] === true) {
            return ['ok' => true, 'error' => null];
        }
        return ['ok' => false, 'error' => isset($decoded['error']) ? (string) $decoded['error'] : 'Unbekannter Fehler'];
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
