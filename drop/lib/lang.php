<?php
/**
 * Drop – Übersetzungen / translations (de, en)
 * Sprache über LANGUAGE in config.php: 'auto' (Browsersprache), 'de' oder 'en'.
 */
defined('DROP') || exit;

const STRINGS = [
    'de' => [
        // Server
        'err_datadir'      => 'Kann Datenordner nicht anlegen: %s – bitte Schreibrechte prüfen.',
        'too_big'          => 'zu groß (Limit %s)',
        'partial'          => 'nur teilweise übertragen',
        'no_file'          => 'keine Datei',
        'server_error'     => 'Serverfehler (%s)',
        'invalid'          => 'ungültig',
        'save_failed'      => 'Speichern fehlgeschlagen',
        'too_big_server'   => 'Zu groß – Limit des Servers: %s',
        'token_invalid'    => 'Token ungültig',
        'token_forbidden'  => 'Mit Token nicht erlaubt',
        'not_logged_in'    => 'Nicht angemeldet',
        'session_expired'  => 'Sitzung abgelaufen – bitte Seite neu laden',
        'too_many_fails'   => 'Zu viele Fehlversuche. Bitte 15 Minuten warten.',
        'wrong_password'   => 'Falsches Passwort.',
        'min8'             => 'Bitte mindestens 8 Zeichen.',
        'post_expected'    => 'POST erwartet',
        'empty_msg'        => 'Leere oder zu lange Nachricht',
        'no_file_received' => 'Keine Datei empfangen',
        'upload_failed'    => 'Upload fehlgeschlagen',
        'nothing_received' => 'Nichts empfangen',
        'not_found'        => 'Nicht gefunden',
        'unknown_action'   => 'Unbekannte Aktion',
        // Seiten
        'setup'            => 'Einrichtung',
        'setup_intro'      => 'Wähle ein Passwort (mind. 8 Zeichen). Es wird nur als Hash gespeichert.',
        'setup_button'     => 'Hash erzeugen',
        'setup_hash'       => 'Trage diese Zeile in <b>config.php</b> ein (vorhandene Zeile ersetzen) und lade die Datei neu hoch:',
        'setup_token'      => 'Für den iPhone-Kurzbefehl (optional) zusätzlich diese Zeile in <b>config.php</b> – den Token brauchst du später im Kurzbefehl:',
        'login'            => 'Anmelden',
        'password'         => 'Passwort',
        'device'           => 'Gerätename',
        'device_title'     => 'Name dieses Geräts',
        'logout'           => 'Abmelden',
        'empty'            => 'Noch nichts da. Text schreiben oder 📎 für Dateien.',
        'attach'           => 'Dateien / Bilder',
        'message'          => 'Nachricht …',
        'send'             => 'Senden',
        'hint'             => 'Max. %s pro Datei · Strg+Enter sendet',
        'hint_age'         => 'Einträge werden nach %d Tagen gelöscht',
    ],
    'en' => [
        'err_datadir'      => 'Cannot create data folder: %s – please check write permissions.',
        'too_big'          => 'too large (limit %s)',
        'partial'          => 'only partially uploaded',
        'no_file'          => 'no file',
        'server_error'     => 'server error (%s)',
        'invalid'          => 'invalid',
        'save_failed'      => 'saving failed',
        'too_big_server'   => 'Too large – server limit: %s',
        'token_invalid'    => 'Invalid token',
        'token_forbidden'  => 'Not allowed with token',
        'not_logged_in'    => 'Not logged in',
        'session_expired'  => 'Session expired – please reload the page',
        'too_many_fails'   => 'Too many failed attempts. Please wait 15 minutes.',
        'wrong_password'   => 'Wrong password.',
        'min8'             => 'Please use at least 8 characters.',
        'post_expected'    => 'POST expected',
        'empty_msg'        => 'Empty or too long message',
        'no_file_received' => 'No file received',
        'upload_failed'    => 'Upload failed',
        'nothing_received' => 'Nothing received',
        'not_found'        => 'Not found',
        'unknown_action'   => 'Unknown action',
        'setup'            => 'Setup',
        'setup_intro'      => 'Choose a password (at least 8 characters). Only its hash is stored.',
        'setup_button'     => 'Generate hash',
        'setup_hash'       => 'Put this line into <b>config.php</b> (replace the existing line) and upload the file again:',
        'setup_token'      => 'For the iPhone shortcut (optional), also add this line to <b>config.php</b> – you will need the token in the shortcut:',
        'login'            => 'Log in',
        'password'         => 'Password',
        'device'           => 'Device name',
        'device_title'     => 'Name of this device',
        'logout'           => 'Log out',
        'empty'            => 'Nothing here yet. Type a message or tap 📎 for files.',
        'attach'           => 'Files / images',
        'message'          => 'Message …',
        'send'             => 'Send',
        'hint'             => 'Max. %s per file · Ctrl+Enter sends',
        'hint_age'         => 'Entries are deleted after %d days',
    ],
];

/** Texte, die das JavaScript der App braucht. */
const JS_STRINGS = [
    'de' => [
        'locale' => 'de-DE', 'copy' => 'Kopieren', 'copied' => 'Kopiert ✓', 'download' => 'Herunterladen',
        'delete' => 'Löschen', 'unknown' => 'Unbekannt', 'parts' => 'Teile', 'copy_all' => 'Alle Texte kopieren',
        'delete_all' => 'Alles löschen', 'confirm_delete' => 'Wirklich löschen?', 'confirm_delete_n' => '%n Teile löschen?',
        'offline' => 'offline', 'too_big' => 'zu groß (Limit %s)', 'conn_failed' => 'Verbindung fehlgeschlagen',
        'error' => 'Fehler', 'confirm_logout' => 'Abmelden?', 'not_logged_in' => 'Nicht angemeldet', 'file' => 'datei',
    ],
    'en' => [
        'locale' => 'en-GB', 'copy' => 'Copy', 'copied' => 'Copied ✓', 'download' => 'Download',
        'delete' => 'Delete', 'unknown' => 'Unknown', 'parts' => 'parts', 'copy_all' => 'Copy all texts',
        'delete_all' => 'Delete all', 'confirm_delete' => 'Really delete?', 'confirm_delete_n' => 'Delete %n parts?',
        'offline' => 'offline', 'too_big' => 'too large (limit %s)', 'conn_failed' => 'Connection failed',
        'error' => 'Error', 'confirm_logout' => 'Log out?', 'not_logged_in' => 'Not logged in', 'file' => 'file',
    ],
];

function lang() {
    static $l = null;
    if ($l !== null) return $l;
    $c = defined('LANGUAGE') ? LANGUAGE : 'auto';
    if ($c === 'de' || $c === 'en') return $l = $c;
    $al = strtolower((string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    return $l = (strpos($al, 'de') === 0) ? 'de' : 'en';
}

/** Übersetzten Text holen; weitere Argumente werden per sprintf eingesetzt. */
function t($key, ...$args) {
    $s = STRINGS[lang()][$key] ?? STRINGS['en'][$key] ?? $key;
    return $args ? vsprintf($s, $args) : $s;
}
