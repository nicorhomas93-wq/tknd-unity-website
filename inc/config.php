<?php
if (!defined('TKND_INC_LOADED')) {
    define('TKND_INC_LOADED', true);
    $GLOBALS['tknd_company'] = 'TKND Unity GbR';
    $GLOBALS['tknd_year'] = date('Y');
    $GLOBALS['tknd_base'] = '';
    $GLOBALS['tknd_site_url'] = 'https://tknd-unity-gbr.com';
    $GLOBALS['tknd_api_url'] = 'https://api.tknd-unity-gbr.com';
}
$tknd_company = $GLOBALS['tknd_company'];
$tknd_api_url = $GLOBALS['tknd_api_url'] ?? 'https://api.tknd-unity-gbr.com';
$tknd_year = $GLOBALS['tknd_year'];
$tknd_base = $GLOBALS['tknd_base'];
$tknd_site_url = $GLOBALS['tknd_site_url'] ?? '';

function tknd_css_path() {
    global $tknd_base;
    $root = dirname(__DIR__);
    if (is_file($root . '/assets/css/styles.css')) return $tknd_base . 'assets/css/styles.css';
    return $tknd_base . 'assets/site.css';
}

function tknd_js_path() {
    global $tknd_base;
    return $tknd_base . 'assets/js/main.js';
}
