<?php
declare(strict_types=1);

// II.1. При работе через PHP-FPM директивы mod_php из .htaccess недоступны.
if (ini_get('session.use_only_cookies') || !ini_get('session.use_trans_sid')) {
    @ini_set('session.use_only_cookies', '0');
    @ini_set('session.use_trans_sid', '1');
}

// В учебной сессии храним только историю переходов между тремя страницами.
header('Referrer-Policy: no-referrer');
session_name('LAB6SID');
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_path' => dirname($_SERVER['SCRIPT_NAME']) . '/',
]);

// В историю попадает только путь без строки запроса и идентификатора сессии.
$_SESSION['visited_pages'] ??= [];
$_SESSION['visited_pages'][] = explode('?', $_SERVER['SCRIPT_NAME'], 2)[0];
