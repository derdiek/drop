<?php
/**
 * Drop – Daten
 * Datenordner, Nachrichten-Speicher (JSON-Datei mit Sperre), Uploads und Dateiausgabe.
 */
defined('DROP') || exit;

const DB_FILE       = DATA_DIR . '/messages.json';
const INLINE_IMAGES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

/** Datenordner anlegen und vor direktem Zugriff schützen. */
function data_init() {
    foreach ([DATA_DIR, DATA_DIR . '/files', DATA_DIR . '/sessions'] as $d) {
        if (!is_dir($d) && !@mkdir($d, 0750, true)) {
            http_response_code(500);
            exit(htmlspecialchars(t('err_datadir', $d)));
        }
    }
    if (!file_exists(DATA_DIR . '/.htaccess')) {
        file_put_contents(DATA_DIR . '/.htaccess',
            "<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Deny from all\n</IfModule>\n");
    }
    if (!file_exists(DATA_DIR . '/index.html')) file_put_contents(DATA_DIR . '/index.html', '');
}

function clean_name($name) {
    $name = str_replace('\\', '/', (string)$name);
    $name = basename($name);
    $name = (string)preg_replace('/[\x00-\x1F\x7F"\/]/u', '', $name);
    $name = trim($name);
    return $name === '' ? 'datei' : cut($name, 150);
}

function detect_mime($path, $name) {
    $mime = '';
    if (function_exists('finfo_open')) {
        $f = finfo_open(FILEINFO_MIME_TYPE);
        if ($f) { $mime = (string)finfo_file($f, $path); finfo_close($f); }
    }
    if ($mime === '' || $mime === 'application/octet-stream') {
        $map = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif',
                'webp' => 'image/webp', 'heic' => 'image/heic', 'pdf' => 'application/pdf', 'txt' => 'text/plain'];
        $mime = $map[strtolower(pathinfo($name, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
    }
    return $mime;
}

function upload_err_text($code) {
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE: return t('too_big', fmt_bytes(upload_limit()));
        case UPLOAD_ERR_PARTIAL:   return t('partial');
        case UPLOAD_ERR_NO_FILE:   return t('no_file');
        default:                   return t('server_error', $code);
    }
}

// ---------- Speicher ----------
function db_read() {
    if (!file_exists(DB_FILE)) return [];
    $fp = fopen(DB_FILE, 'r');
    if (!$fp) return [];
    flock($fp, LOCK_SH); $raw = stream_get_contents($fp); flock($fp, LOCK_UN); fclose($fp);
    $d = json_decode((string)$raw, true);
    return is_array($d) ? $d : [];
}

function delete_file_of($m) {
    if (($m['type'] ?? '') === 'file' && preg_match('/^[a-f0-9]{32}$/', $m['file']['stored'] ?? '')) {
        @unlink(DATA_DIR . '/files/' . $m['file']['stored']);
    }
}

function db_update(callable $fn) {
    $fp = fopen(DB_FILE, 'c+');
    if (!$fp) fail(t('save_failed'), 500);
    flock($fp, LOCK_EX);
    $data = json_decode((string)stream_get_contents($fp), true);
    if (!is_array($data)) $data = [];
    $result = $fn($data);
    if (MAX_AGE_DAYS > 0) {
        $cutoff = time() - MAX_AGE_DAYS * 86400;
        foreach ($data as $k => $m) {
            if (($m['time'] ?? 0) < $cutoff) { delete_file_of($m); unset($data[$k]); }
        }
    }
    $data = array_values($data);
    while (count($data) > MAX_MESSAGES) delete_file_of(array_shift($data));
    rewind($fp); ftruncate($fp, 0);
    fwrite($fp, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    fflush($fp); flock($fp, LOCK_UN); fclose($fp);
    return $result;
}

function db_version() { clearstatcache(); return file_exists(DB_FILE) ? md5_file(DB_FILE) : '0'; }

function public_msg($m) {
    if (($m['type'] ?? '') === 'file') unset($m['file']['stored']);
    return $m;
}

function new_msg($type) {
    $dev = trim((string)preg_replace('/[\x00-\x1F\x7F]/u', '', (string)($_POST['device'] ?? '')));
    $m = ['id' => bin2hex(random_bytes(8)), 'type' => $type, 'time' => time(), 'device' => cut($dev, 30)];
    // optionale Gruppen-Kennung (z. B. vom Kurzbefehl), damit Teile sicher zusammen angezeigt werden
    $grp = trim((string)preg_replace('/[^\w\-.:, ]/u', '', (string)($_POST['group'] ?? '')));
    if ($grp !== '') $m['group'] = cut($grp, 40);
    return $m;
}

/** Hochgeladene Dateien aus $_FILES[$field] speichern. Liefert [neue Einträge, Fehler]. */
function take_uploads($field, $textFromSmallTxt = false) {
    $new = []; $errors = [];
    if (empty($_FILES[$field])) return [$new, $errors];
    $f = $_FILES[$field];
    $names = (array)$f['name']; $errs = (array)$f['error']; $tmps = (array)$f['tmp_name']; $sizes = (array)$f['size'];
    foreach ($names as $i => $name) {
        if ($errs[$i] === UPLOAD_ERR_NO_FILE) continue;
        if ($errs[$i] !== UPLOAD_ERR_OK) { $errors[] = $name . ': ' . upload_err_text($errs[$i]); continue; }
        if (!is_uploaded_file($tmps[$i])) { $errors[] = $name . ': ' . t('invalid'); continue; }
        $clean = clean_name($name);
        // Kurzbefehle schicken geteilten Text als .txt-Datei – kleine Texte als Nachricht speichern
        if ($textFromSmallTxt && $sizes[$i] <= 65536 && detect_mime($tmps[$i], $clean) === 'text/plain') {
            $t = rtrim(str_replace("\r\n", "\n", (string)file_get_contents($tmps[$i])));
            if (trim($t) !== '') { $m = new_msg('text'); $m['text'] = $t; $new[] = $m; }
            continue;
        }
        $stored = bin2hex(random_bytes(16));
        $dest = DATA_DIR . '/files/' . $stored;
        if (!move_uploaded_file($tmps[$i], $dest)) { $errors[] = $name . ': ' . t('save_failed'); continue; }
        $m = new_msg('file');
        $m['file'] = ['stored' => $stored, 'name' => $clean, 'size' => (int)$sizes[$i], 'mime' => detect_mime($dest, $clean)];
        $new[] = $m;
    }
    return [$new, $errors];
}

/** Gespeicherte Datei an den Browser ausliefern (Bilder inline, sonst als Download). */
function send_file($id, $download) {
    $m = null;
    foreach (db_read() as $x) { if (($x['id'] ?? '') === $id && $x['type'] === 'file') { $m = $x; break; } }
    $path = $m ? DATA_DIR . '/files/' . $m['file']['stored'] : '';
    if (!$m || !is_file($path)) { http_response_code(404); exit(t('not_found')); }
    $mime = $m['file']['mime'];
    $inline = !$download && in_array($mime, INLINE_IMAGES, true);
    $name = $m['file']['name'];
    $ascii = (string)preg_replace('/[^\x20-\x7E]/', '_', $name);
    while (ob_get_level()) ob_end_clean();
    header_remove('Pragma');
    header('Content-Type: ' . ($inline ? $mime : 'application/octet-stream'));
    header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . $ascii . '"; filename*=UTF-8\'\'' . rawurlencode($name));
    header('Content-Length: ' . filesize($path));
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; img-src 'self'; sandbox");
    header('Cache-Control: private, max-age=86400');
    readfile($path);
    exit;
}

/** Abgelaufene Einträge entfernen (nur wenn MAX_AGE_DAYS gesetzt ist und es welche gibt). */
function db_prune_old() {
    if (MAX_AGE_DAYS <= 0) return;
    $d = db_read();
    if ($d && ($d[0]['time'] ?? 0) < time() - MAX_AGE_DAYS * 86400) db_update(function (array &$d) {});
}

/** Einträge an den Speicher anhängen. */
function db_append(array $new) {
    db_update(function (array &$d) use ($new) { foreach ($new as $m) $d[] = $m; });
}

/** Eintrag samt Datei löschen. Liefert true, wenn gefunden. */
function db_delete($id) {
    return db_update(function (array &$d) use ($id) {
        foreach ($d as $k => $m) {
            if (($m['id'] ?? '') === $id) { delete_file_of($m); unset($d[$k]); return true; }
        }
        return false;
    });
}

/** Text normalisieren; liefert '' für leere oder zu lange Texte. */
function clean_text($t) {
    $t = rtrim(str_replace("\r\n", "\n", (string)$t));
    return (trim($t) === '' || strlen($t) > 200000) ? '' : $t;
}
