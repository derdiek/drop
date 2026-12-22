<?php
/** Drop – HTML-Seiten (Einrichtung, Anmeldung, App) / HTML pages. */
defined('DROP') || exit;

function page_head($title) {
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    ?><!DOCTYPE html>
<html lang="<?= lang() ?>"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#1f6feb">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="<?= h(APP_TITLE) ?>">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="manifest" href="manifest.json">
<link rel="icon" type="image/png" sizes="192x192" href="icons/icon-192.png">
<link rel="apple-touch-icon" href="icons/apple-touch-icon.png">
<title><?= h($title) ?></title>
<script>if ('serviceWorker' in navigator) navigator.serviceWorker.register('sw.js').catch(function () {});</script>
<style>
:root{--bg:#f3f4f6;--card:#fff;--mine:#dbeafe;--txt:#111827;--mut:#6b7280;--bd:#e5e7eb;--acc:#1f6feb;--red:#dc2626}
@media (prefers-color-scheme:dark){:root{--bg:#0d1117;--card:#161b22;--mine:#132a4a;--txt:#e6edf3;--mut:#8b949e;--bd:#30363d;--acc:#388bfd;--red:#f85149}}
*{box-sizing:border-box}
[hidden]{display:none!important}
html,body{margin:0;height:100%;background:var(--bg);color:var(--txt);font:16px/1.4 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
button,.btn,input,textarea{font:inherit;color:inherit}
button,.btn{background:var(--card);border:1px solid var(--bd);border-radius:8px;padding:6px 12px;cursor:pointer;text-decoration:none;display:inline-block}
button:disabled{opacity:.5}
.primary{background:var(--acc);border-color:var(--acc);color:#fff}
.danger{color:var(--red)}
.center{min-height:100%;display:flex;align-items:center;justify-content:center;padding:20px}
.panel{background:var(--card);border:1px solid var(--bd);border-radius:14px;padding:24px;width:100%;max-width:380px}
.panel h1{margin:0 0 16px;font-size:22px}
.panel input{width:100%;padding:10px;border:1px solid var(--bd);border-radius:8px;background:var(--bg);margin-bottom:12px}
.panel button{width:100%;padding:10px}
.err{color:var(--red);margin-bottom:12px}
code{display:block;word-break:break-all;background:var(--bg);padding:10px;border-radius:8px;font-size:13px;user-select:all}
</style>
</head><body>
<?php
}

function page_setup($hash, $err) {
    page_head(APP_TITLE . ' – ' . t('setup')); ?>
<div class="center"><form class="panel" method="post">
  <h1><?= h(t('setup')) ?></h1>
  <?php if ($hash): ?>
    <p><?= t('setup_hash') ?></p>
    <code>const PASSWORD_HASH   = '<?= h($hash) ?>';</code>
    <p><?= t('setup_token') ?></p>
    <code>const API_TOKEN       = '<?= h(bin2hex(random_bytes(20))) ?>';</code>
  <?php else: ?>
    <?php if ($err): ?><div class="err"><?= h($err) ?></div><?php endif; ?>
    <p><?= h(t('setup_intro')) ?></p>
    <input type="password" name="newpw" autocomplete="new-password" required minlength="8" autofocus>
    <button class="primary"><?= h(t('setup_button')) ?></button>
  <?php endif; ?>
</form></div></body></html>
<?php
}

function page_login($err) {
    page_head(APP_TITLE . ' – ' . t('login')); ?>
<div class="center"><form class="panel" method="post">
  <h1><?= h(APP_TITLE) ?></h1>
  <?php if ($err): ?><div class="err"><?= h($err) ?></div><?php endif; ?>
  <input type="hidden" name="action" value="login">
  <input type="password" name="pw" placeholder="<?= h(t('password')) ?>" autocomplete="current-password" required autofocus>
  <button class="primary"><?= h(t('login')) ?></button>
</form></div></body></html>
<?php
}

function page_app($csrf) {
    page_head(APP_TITLE); ?>
<style>
body{display:flex;flex-direction:column;height:100dvh}
header{display:flex;gap:8px;align-items:center;padding:8px max(12px,calc((100% - 860px)/2));padding-top:max(8px,env(safe-area-inset-top));background:var(--card);border-bottom:1px solid var(--bd)}
header b{font-size:18px;margin-right:auto}
header input{width:120px;padding:5px 8px;border:1px solid var(--bd);border-radius:8px;background:var(--bg);font-size:14px}
#status{font-size:13px;color:var(--red)}
#list{flex:1;overflow-y:auto;padding:12px max(12px,calc((100% - 860px)/2));display:flex;flex-direction:column;gap:10px}
#empty{color:var(--mut);text-align:center;margin:auto}
.msg{background:var(--card);border:1px solid var(--bd);border-radius:12px;padding:8px 10px;max-width:min(90%,640px);align-self:flex-start}
.msg.mine{background:var(--mine);align-self:flex-end}
.meta{font-size:12px;color:var(--mut);margin-bottom:4px}
.txt{white-space:pre-wrap;word-break:break-word;user-select:text}
.thumb img{display:block;max-width:100%;max-height:300px;border-radius:8px;margin-bottom:4px}
.fname{word-break:break-all}
.fsize{color:var(--mut);font-size:13px}
.part + .part{border-top:1px dashed var(--bd);margin-top:8px;padding-top:8px}
.gacts{border-top:1px solid var(--bd);margin-top:8px;padding-top:6px}
.acts{display:flex;gap:6px;margin-top:6px;flex-wrap:wrap}
.acts button,.acts .btn{font-size:13px;padding:4px 10px}
footer{background:var(--card);border-top:1px solid var(--bd);padding:8px max(8px,calc((100% - 860px)/2));padding-bottom:max(8px,env(safe-area-inset-bottom))}
.row{display:flex;gap:6px;align-items:flex-end}
#text{flex:1;resize:none;min-height:40px;max-height:40vh;padding:8px 10px;border:1px solid var(--bd);border-radius:10px;background:var(--bg)}
.row button{height:40px}
#prog{display:flex;gap:8px;align-items:center;font-size:13px;color:var(--mut);margin-bottom:6px}
#prog progress{flex:1}
.hint{font-size:12px;color:var(--mut);margin-top:4px}
body.drag #list{outline:3px dashed var(--acc);outline-offset:-8px}
</style>
<header>
  <b><?= h(APP_TITLE) ?></b>
  <span id="status"></span>
  <input id="device" placeholder="<?= h(t('device')) ?>" maxlength="30" title="<?= h(t('device_title')) ?>">
  <button id="logout" style="font-size:14px"><?= h(t('logout')) ?></button>
</header>
<main id="list"><div id="empty"><?= h(t('empty')) ?></div></main>
<footer>
  <div id="prog" hidden><span id="progtxt"></span><progress id="progbar" max="100" value="0"></progress></div>
  <div class="row">
    <button id="attach" title="<?= h(t('attach')) ?>">📎</button>
    <input type="file" id="file" multiple hidden>
    <textarea id="text" rows="1" placeholder="<?= h(t('message')) ?>"></textarea>
    <button id="send" class="primary"><?= h(t('send')) ?></button>
  </div>
  <div class="hint"><?= h(t('hint', fmt_bytes(upload_limit()))) ?><?= MAX_AGE_DAYS > 0 ? ' · ' . h(t('hint_age', MAX_AGE_DAYS)) : '' ?></div>
</footer>
<script>
const CSRF = <?= json_encode($csrf) ?>;
const LIMIT = <?= (int)upload_limit() ?>;
const IMG = <?= json_encode(INLINE_IMAGES) ?>;
const SELF = location.pathname;
const L = <?= json_encode(JS_STRINGS[lang()], JSON_UNESCAPED_UNICODE) ?>;
const $ = s => document.querySelector(s);
const list = $('#list'), text = $('#text'), devInput = $('#device');
const nodes = new Map();
let ver = '', stick = true;

try { devInput.value = localStorage.getItem('drop-device') || ''; } catch (e) {}
devInput.addEventListener('input', () => { try { localStorage.setItem('drop-device', devInput.value.trim()); } catch (e) {} });
const myDevice = () => devInput.value.trim();

function el(tag, cls, txt) { const e = document.createElement(tag); if (cls) e.className = cls; if (txt != null) e.textContent = txt; return e; }
function fmtSize(b) { const u = ['B','KB','MB','GB']; let i = 0; while (b >= 1024 && i < 3) { b /= 1024; i++; } return (i ? b.toFixed(1) : b) + ' ' + u[i]; }
function fmtTime(t) {
  const d = new Date(t * 1000), now = new Date();
  const hm = d.toLocaleTimeString(L.locale, {hour: '2-digit', minute: '2-digit'});
  return d.toDateString() === now.toDateString() ? hm : d.toLocaleDateString(L.locale, {day: '2-digit', month: '2-digit'}) + ' ' + hm;
}
function setStatus(s) { $('#status').textContent = s; }

async function post(data) {
  const fd = new FormData();
  for (const k in data) fd.append(k, data[k]);
  fd.append('csrf', CSRF);
  const r = await fetch(SELF, {method: 'POST', body: fd, credentials: 'same-origin'});
  if (r.status === 401) { location.reload(); throw new Error(L.not_logged_in); }
  let j = {}; try { j = await r.json(); } catch (e) {}
  if (!j.ok) throw new Error(j.error || (L.error + ' ' + r.status));
  return j;
}

async function copyText(t, btn, label = L.copy) {
  try { await navigator.clipboard.writeText(t); }
  catch (e) {
    const ta = document.createElement('textarea');
    ta.value = t; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove();
  }
  btn.textContent = L.copied; setTimeout(() => btn.textContent = label, 1500);
}

// Einträge, die zusammengehören, landen in einer Blase:
// gleiche Gruppen-Kennung – oder (ohne Kennung) gleiches Gerät und höchstens GAP Sekunden Abstand
const GAP = 60;
function groupItems(items) {
  const groups = []; let g = null;
  for (const m of items) {
    const join = g && (m.group
      ? g.gid === m.group
      : !g.gid && m.device === g.device && m.time - g.last <= GAP);
    if (join) { g.items.push(m); g.last = m.time; }
    else { g = {gid: m.group || '', device: m.device, last: m.time, items: [m]}; groups.push(g); }
  }
  return groups;
}

function buildGroup(g) {
  const first = g.items[0], n = g.items.length;
  const box = el('div', 'msg' + (first.device && first.device === myDevice() ? ' mine' : ''));
  box.append(el('div', 'meta', (first.device || L.unknown) + ' · ' + fmtTime(first.time) + (n > 1 ? ' · ' + n + ' ' + L.parts : '')));
  for (const m of g.items) box.append(nodes.get(m.id));
  if (n > 1) {
    const acts = el('div', 'acts gacts');
    const texts = g.items.filter(m => m.type === 'text').map(m => m.text);
    if (texts.length > 1) {
      const b = el('button', '', L.copy_all);
      b.onclick = () => copyText(texts.join('\n\n'), b, L.copy_all);
      acts.append(b);
    }
    const del = el('button', 'danger', L.delete_all);
    del.onclick = () => removeMany(g.items.map(m => m.id));
    acts.append(del);
    box.append(acts);
  }
  return box;
}

function build(m) {
  const box = el('div', 'part');
  const acts = el('div', 'acts');
  if (m.type === 'text') {
    box.append(el('div', 'txt', m.text));
    const b = el('button', '', L.copy); b.onclick = () => copyText(m.text, b); acts.append(b);
  } else {
    const f = m.file, url = SELF + '?action=file&id=' + encodeURIComponent(m.id);
    if (IMG.includes(f.mime)) {
      const a = el('a', 'thumb'); a.href = url; a.target = '_blank'; a.rel = 'noopener';
      const img = el('img'); img.loading = 'lazy'; img.alt = f.name; img.src = url;
      img.onload = () => { if (stick) list.scrollTop = list.scrollHeight; };
      a.append(img); box.append(a);
    } else {
      box.append(el('div', 'fname', '📄 ' + f.name));
    }
    box.append(el('div', 'fsize', (IMG.includes(f.mime) ? f.name + ' · ' : '') + fmtSize(f.size)));
    const d = el('a', 'btn', L.download); d.href = url + '&dl=1'; d.setAttribute('download', f.name); acts.append(d);
  }
  const del = el('button', 'danger', L.delete); del.onclick = () => removeMsg(m.id); acts.append(del);
  box.append(acts);
  return box;
}

function render(items) {
  // Einzelne Einträge werden zwischengespeichert (Bilder laden nicht neu), die Blasen jedes Mal neu gruppiert
  const ids = new Set(items.map(m => m.id));
  for (const id of [...nodes.keys()]) if (!ids.has(id)) nodes.delete(id);
  let added = false;
  for (const m of items) if (!nodes.has(m.id)) { nodes.set(m.id, build(m)); added = true; }
  const empty = $('#empty');
  empty.hidden = items.length > 0;
  list.replaceChildren(empty, ...groupItems(items).map(buildGroup));
  if (added && stick) list.scrollTop = list.scrollHeight;
}

async function removeMany(ids) {
  if (!confirm(L.confirm_delete_n.replace('%n', ids.length))) return;
  try { for (const id of ids) await post({action: 'delete', id}); } catch (e) { alert(e.message); }
  await refresh();
}

async function refresh() {
  try {
    const r = await fetch(SELF + '?action=list&v=' + encodeURIComponent(ver), {cache: 'no-store', credentials: 'same-origin'});
    if (r.status === 401) return location.reload();
    const j = await r.json();
    if (j.changed) { ver = j.v; render(j.items); }
    setStatus('');
  } catch (e) { setStatus(L.offline); }
}

list.addEventListener('scroll', () => { stick = list.scrollHeight - list.scrollTop - list.clientHeight < 80; });

async function removeMsg(id) {
  if (!confirm(L.confirm_delete)) return;
  try { await post({action: 'delete', id}); await refresh(); } catch (e) { alert(e.message); }
}

function autosize() { text.style.height = 'auto'; text.style.height = Math.min(text.scrollHeight + 2, innerHeight * 0.4) + 'px'; }
text.addEventListener('input', autosize);
text.addEventListener('keydown', e => { if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) { e.preventDefault(); sendText(); } });

async function sendText() {
  const t = text.value;
  if (!t.trim()) return;
  $('#send').disabled = true;
  try { await post({action: 'send', text: t, device: myDevice()}); text.value = ''; autosize(); stick = true; await refresh(); }
  catch (e) { alert(e.message); }
  finally { $('#send').disabled = false; }
}
$('#send').onclick = sendText;

function uploadOne(file, idx, total) {
  return new Promise(resolve => {
    const fd = new FormData();
    fd.append('action', 'upload'); fd.append('csrf', CSRF); fd.append('device', myDevice());
    fd.append('files[]', file, file.name);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', SELF);
    $('#progtxt').textContent = (total > 1 ? (idx + 1) + '/' + total + ' ' : '') + file.name;
    $('#progbar').value = 0;
    xhr.upload.onprogress = e => { if (e.lengthComputable) $('#progbar').value = e.loaded / e.total * 100; };
    xhr.onload = () => {
      if (xhr.status === 401) return location.reload();
      let j = {}; try { j = JSON.parse(xhr.responseText); } catch (e) {}
      resolve(j.ok ? (j.errors || []) : [file.name + ': ' + (j.error || L.error + ' ' + xhr.status)]);
    };
    xhr.onerror = () => resolve([file.name + ': ' + L.conn_failed]);
    xhr.send(fd);
  });
}

async function upload(files) {
  if (!files.length) return;
  const errors = [];
  const ok = files.filter(f => { if (LIMIT && f.size > LIMIT) { errors.push(f.name + ': ' + L.too_big.replace('%s', fmtSize(LIMIT))); return false; } return true; });
  $('#prog').hidden = false; $('#attach').disabled = true;
  for (let i = 0; i < ok.length; i++) { errors.push(...await uploadOne(ok[i], i, ok.length)); stick = true; await refresh(); }
  $('#prog').hidden = true; $('#attach').disabled = false;
  if (errors.length) alert(errors.join('\n'));
}

$('#attach').onclick = () => $('#file').click();
$('#file').onchange = () => { const fs = [...$('#file').files]; $('#file').value = ''; upload(fs); };
text.addEventListener('paste', e => { const fs = [...((e.clipboardData && e.clipboardData.files) || [])]; if (fs.length) { e.preventDefault(); upload(fs); } });
document.addEventListener('dragover', e => { e.preventDefault(); document.body.classList.add('drag'); });
document.addEventListener('dragleave', e => { if (!e.relatedTarget) document.body.classList.remove('drag'); });
document.addEventListener('drop', e => { e.preventDefault(); document.body.classList.remove('drag'); if (e.dataTransfer.files.length) upload([...e.dataTransfer.files]); });

$('#logout').onclick = async () => { if (!confirm(L.confirm_logout)) return; try { await post({action: 'logout'}); } catch (e) {} location.reload(); };

// Über das Android-Teilen-Menü geschickte Inhalte (vom Service Worker zwischengespeichert) hochladen
async function takeShared() {
  if (location.search) history.replaceState(null, '', SELF);
  if (!('caches' in window)) return;
  let cache, keys;
  try { cache = await caches.open('drop-share'); keys = await cache.keys(); } catch (e) { return; }
  if (!keys.length) return;
  const files = [], texts = [];
  for (const req of keys) {
    const res = await cache.match(req);
    if (res) {
      if (res.headers.get('X-Text')) texts.push(await res.text());
      else {
        const blob = await res.blob();
        files.push(new File([blob], decodeURIComponent(res.headers.get('X-Name') || L.file), {type: blob.type}));
      }
    }
    await cache.delete(req);
  }
  for (const t of texts) { try { await post({action: 'send', text: t, device: myDevice()}); } catch (e) { alert(e.message); } }
  stick = true;
  if (files.length) await upload(files); else await refresh();
}

refresh().then(takeShared);
setInterval(() => { if (!document.hidden) refresh(); }, 4000);
document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
</script>
</body></html>
<?php
}
