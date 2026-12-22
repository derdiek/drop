<?php
/**
 * Drop – Authentifizierung
 * Session, Passwort-Login mit Sperre, API-Token für Kurzbefehle, CSRF-Schutz.
 */
defined('DROP') || exit;

const FAIL_FILE = DATA_DIR . '/login-fails.json';

/** Basis-Pfad der App (für Cookie-Pfad und Weiterleitungen), z. B. "/drop/". */
function base_path() {
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
}

function auth_start_session() {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_save_path(DATA_DIR . '/sessions');
    ini_set('session.gc_maxlifetime', (string)(SESSION_DAYS * 86400));
    ini_set('session.gc_probability', '1');
    ini_set('session.gc_divisor', '100');
    ini_set('session.use_strict_mode', '1');
    session_name('dropchat');
    session_set_cookie_params([
        'lifetime' => SESSION_DAYS * 86400, 'path' => base_path(),
        'secure' => $https, 'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_start();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

/** Noch kein Passwort eingerichtet? Dann Einrichtungsseite zeigen und beenden. */
function auth_setup_if_needed() {
    if (PASSWORD_HASH !== '') return;
    $hash = ''; $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newpw'])) {
        if (strlen($_POST['newpw']) < 8) $err = t('min8');
        else $hash = password_hash($_POST['newpw'], PASSWORD_DEFAULT);
    }
    page_setup($hash, $err);
    exit;
}

/**
 * Zugriff per API-Token (iPhone-Kurzbefehl). Liefert true, wenn ein gültiger Token
 * mitgeschickt wurde. Mit Token sind nur Aktionen zum Hinzufügen erlaubt.
 */
function auth_token(&$action) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['token'])) return false;
    if (API_TOKEN === '' || !hash_equals(API_TOKEN, (string)$_POST['token'])) { sleep(1); fail(t('token_invalid'), 403); }
    session_write_close();
    if ($action === '') $action = 'api';
    if (!in_array($action, ['api', 'send', 'upload'], true)) fail(t('token_forbidden'), 403);
    return true;
}

// ---------- Login-Sperre ----------
function fails_load() { $d = @json_decode((string)@file_get_contents(FAIL_FILE), true); return is_array($d) ? $d : []; }
function fails_save($d) { file_put_contents(FAIL_FILE, json_encode($d), LOCK_EX); }

/** Login-Formular auswerten. Bei Erfolg Weiterleitung zur App, sonst Login-Seite mit Fehler. */
function auth_login() {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '?';
    $fails = fails_load(); $now = time();
    $e = $fails[$ip] ?? ['n' => 0, 't' => 0];
    if ($e['t'] < $now - 900) $e = ['n' => 0, 't' => 0];
    if ($e['n'] >= MAX_LOGIN_FAILS) { page_login(t('too_many_fails')); exit; }
    if (password_verify((string)($_POST['pw'] ?? ''), PASSWORD_HASH)) {
        unset($fails[$ip]); fails_save($fails);
        session_regenerate_id(true);
        $_SESSION['ok'] = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'), true, 303);
        exit;
    }
    $e['n']++; $e['t'] = $now; $fails[$ip] = $e; fails_save($fails);
    sleep(1);
    page_login(t('wrong_password'));
    exit;
}

/**
 * Stellt sicher, dass der Nutzer angemeldet ist, prüft bei POST den CSRF-Token
 * und erledigt das Abmelden. Liefert den CSRF-Token für die Seite.
 */
function auth_require($action) {
    if (empty($_SESSION['ok'])) {
        if ($action !== '') fail(t('not_logged_in'), 401);
        page_login('');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        fail(t('session_expired'), 403);
    }
    if ($action === 'logout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION = [];
        session_destroy();
        json_out(['ok' => true]);
    }
    $csrf = $_SESSION['csrf'];
    session_write_close(); // Session freigeben, damit parallele Anfragen nicht warten
    return $csrf;
}
