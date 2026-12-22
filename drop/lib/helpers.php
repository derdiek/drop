<?php
/** Drop – allgemeine Hilfsfunktionen. */
defined('DROP') || exit;

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function json_out($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function fail($msg, $code = 400) { json_out(['ok' => false, 'error' => $msg], $code); }

function cut($s, $n) { return function_exists('mb_substr') ? mb_substr($s, 0, $n, 'UTF-8') : substr($s, 0, $n); }

function ini_bytes($key) {
    $v = trim((string)ini_get($key));
    if ($v === '') return 0;
    $n = (float)$v;
    $u = strtolower(substr($v, -1));
    if ($u === 'g') $n *= 1024 ** 3; elseif ($u === 'm') $n *= 1024 ** 2; elseif ($u === 'k') $n *= 1024;
    return (int)$n;
}
function upload_limit() {
    $a = ini_bytes('upload_max_filesize'); $b = ini_bytes('post_max_size');
    if ($a <= 0) return $b; if ($b <= 0) return $a;
    return min($a, $b);
}
function fmt_bytes($b) {
    $u = ['B', 'KB', 'MB', 'GB']; $i = 0;
    while ($b >= 1024 && $i < 3) { $b /= 1024; $i++; }
    return round($b, $i ? 1 : 0) . ' ' . $u[$i];
}
