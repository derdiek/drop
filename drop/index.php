<?php
/**
 * Drop – Text, Bilder und Dateien zwischen Geräten austauschen.
 * Keine Datenbank nötig. PHP 7.4 oder neuer.
 *
 * Aufbau:
 *   index.php        Einstieg und Routing (diese Datei)
 *   config.php       Einstellungen – nur hier etwas ändern
 *   lib/auth.php     Authentifizierung: Login, Session, Token, CSRF
 *   lib/data.php     Daten: Speicher, Uploads, Dateiausgabe, automatisches Löschen
 *   lib/helpers.php  allgemeine Hilfsfunktionen
 *   lib/lang.php     Übersetzungen (de/en)
 *   lib/pages.php    HTML-Seiten
 */

const DROP = true;
const DROP_VERSION = '1.0.0';
ini_set('display_errors', '0');

require __DIR__ . '/config.php';
// Standardwerte, falls eine ältere config.php diese Einstellungen noch nicht kennt
defined('LANGUAGE')     || define('LANGUAGE', 'auto');
defined('MAX_AGE_DAYS') || define('MAX_AGE_DAYS', 0);

require __DIR__ . '/lib/lang.php';
require __DIR__ . '/lib/helpers.php';
require __DIR__ . '/lib/data.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/pages.php';

data_init();
auth_start_session();
auth_setup_if_needed();

$method = $_SERVER['REQUEST_METHOD'];
$action = (string)($_POST['action'] ?? $_GET['action'] ?? '');

// Upload größer als post_max_size: PHP verwirft dann alles
if ($method === 'POST' && empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    fail(t('too_big_server', fmt_bytes(upload_limit())), 413);
}

// Teilen-Ziel ohne aktiven Service Worker: einfach zur App
if ($action === 'share') { header('Location: ' . base_path(), true, 303); exit; }

// ---------- Authentifizierung ----------
$csrf = '';
if (!auth_token($action)) {
    if ($action === 'login' && $method === 'POST') auth_login();
    $csrf = auth_require($action);
}

// ---------- Aktionen ----------
switch ($action) {
    case '':
        page_app($csrf);
        exit;

    case 'list':
        db_prune_old();
        $v = db_version();
        if (($_GET['v'] ?? '') === $v) json_out(['ok' => true, 'changed' => false, 'v' => $v]);
        json_out(['ok' => true, 'changed' => true, 'v' => $v, 'items' => array_map('public_msg', db_read())]);

    case 'file':
        send_file((string)($_GET['id'] ?? ''), !empty($_GET['dl']));

    case 'send':
        if ($method !== 'POST') fail(t('post_expected'), 405);
        $text = clean_text($_POST['text'] ?? '');
        if ($text === '') fail(t('empty_msg'));
        $m = new_msg('text'); $m['text'] = $text;
        db_append([$m]);
        json_out(['ok' => true]);

    case 'upload':
        if ($method !== 'POST') fail(t('post_expected'), 405);
        if (empty($_FILES['files'])) fail(t('no_file_received'));
        list($new, $errors) = take_uploads('files');
        if (!$new) fail($errors ? implode("\n", $errors) : t('upload_failed'));
        db_append($new);
        json_out(['ok' => true, 'errors' => $errors]);

    case 'api': // Text und/oder Dateien in einem Rutsch (Kurzbefehl)
        if ($method !== 'POST') fail(t('post_expected'), 405);
        list($new, $errors) = take_uploads('files', true);
        foreach (array_merge((array)($_POST['text'] ?? []), (array)($_POST['files'] ?? [])) as $t) {
            $t = clean_text($t);
            if ($t !== '') { $m = new_msg('text'); $m['text'] = $t; $new[] = $m; }
        }
        if (!$new) fail($errors ? implode("\n", $errors) : t('nothing_received'));
        db_append($new);
        json_out(['ok' => true, 'saved' => count($new), 'errors' => $errors]);

    case 'delete':
        if ($method !== 'POST') fail(t('post_expected'), 405);
        db_delete((string)($_POST['id'] ?? '')) ? json_out(['ok' => true]) : fail(t('not_found'), 404);

    default:
        fail(t('unknown_action'), 404);
}
