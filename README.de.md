# Drop – Anleitung (Deutsch)

[English version](README.md)

Text, Bilder und Dateien zwischen all deinen Geräten austauschen – Handy, Tablet und PC – über deinen eigenen Webspace.
Läuft in jedem aktuellen Browser unter Windows, macOS, Linux, Android, iOS und iPadOS.
Keine Datenbank, kein Docker, nur PHP 7.4 oder neuer. Läuft auch auf günstigem Shared Hosting.

<p align="center">
  <img src="docs/screenshot-de-light.png" width="280" alt="Drop hell">
  <img src="docs/screenshot-de-dark.png" width="280" alt="Drop dunkel">
</p>

<p align="center"><img src="docs/screenshot-desktop.png" width="760" alt="Drop im Desktop-Browser"></p>

**HTTPS ist Pflicht** für die App-Installation und das Teilen-Menü.
Kein Webspace? Drop läuft auch zuhause auf einem Raspberry Pi oder NAS, siehe [Abschnitt 7](#7-zuhause-betreiben-ohne-webspace).

## 1. Installation auf dem Webserver

1. Unter [Releases](../../releases) die neueste `drop-vX.Y.Z.zip` herunterladen und entpacken.
2. Den Ordner `drop` per FTP hochladen, z. B. nach `https://deine-domain.de/drop/`. Dabei auch `lib/` mit der versteckten `.htaccess` übertragen.
3. `https://deine-domain.de/drop/` im Browser öffnen. Es erscheint die Einrichtungsseite.
4. Passwort eingeben. Die Seite zeigt dann zwei Zeilen an:
   - `const PASSWORD_HASH = '…';`
   - `const API_TOKEN = '…';` (wird nur für den iPhone-Kurzbefehl gebraucht)
5. Beide Zeilen in `config.php` ersetzen und die Datei erneut hochladen.
6. Seite neu laden und anmelden. Fertig.

Der Ordner `drop-data/` wird automatisch angelegt. Darin liegen alle Daten und Dateien. Eine `.htaccess` sperrt den Zugriff von außen (Apache).

**Empfehlung:** Wenn dein Hoster es erlaubt, den Datenordner außerhalb des öffentlichen Verzeichnisses ablegen.
Dazu in `config.php` z. B. `const DATA_DIR = __DIR__ . '/../drop-data';` eintragen.
Bei **nginx** ist das Pflicht, weil nginx keine `.htaccess` beachtet. Alternativ in der nginx-Konfiguration sperren:

```nginx
location ~ ^/drop/(drop-data|lib)/ { deny all; }
location = /drop/config.php        { deny all; }
```

### Einstellungen (`config.php`)

| Einstellung | Standard | Bedeutung |
|---|---|---|
| `PASSWORD_HASH` | leer | Hash deines Passworts (erzeugt die Einrichtungsseite) |
| `API_TOKEN` | leer | Token für den iPhone-Kurzbefehl; leer = aus |
| `SESSION_DAYS` | 30 | so lange bleibt man angemeldet |
| `MAX_LOGIN_FAILS` | 5 | danach ist die IP 15 Minuten gesperrt |
| `DATA_DIR` | `drop-data` | Speicherort für Nachrichten und Dateien |
| `MAX_MESSAGES` | 500 | ältere Einträge werden samt Datei entfernt |
| `MAX_AGE_DAYS` | 0 | Einträge nach so vielen Tagen löschen; 0 = nie |
| `APP_TITLE` | Drop | Name in der Kopfzeile und im Browser-Tab |
| `LANGUAGE` | auto | `auto` (Browsersprache), `de` oder `en` |

### Upload-Limit

Das aktuelle Limit steht in der App unten (z. B. „Max. 8 MB pro Datei“). Größere Dateien erlauben, falls der Hoster es zulässt, mit einer Datei `.user.ini` im Ordner `drop` mit folgendem Inhalt:

```
upload_max_filesize = 200M
post_max_size = 210M
max_execution_time = 300
```

Bei manchen Hostern stellt man das stattdessen im Kundenmenü unter „PHP-Einstellungen“ ein.

## 2. Bedienung

- **Text:** eintippen und auf „Senden“ tippen (am PC geht auch Strg+Enter). Mit „Kopieren“ kommt der Text in die Zwischenablage.
- **Dateien/Bilder:** über 📎, auch mehrere auf einmal. Am PC geht auch Drag & Drop oder ein Bild mit Strg+V einfügen.
- **Herunterladen / Löschen:** über die Knöpfe an jedem Eintrag.
- **Gerätename** oben rechts eintragen (z. B. „Handy“, „Tablet“, „Büro-PC“). Eigene Einträge erscheinen dann rechts und blau, die vom anderen Gerät links.
- Neue Einträge erscheinen automatisch nach wenigen Sekunden.
- **Zusammengehörige Teile** (z. B. eine Notiz mit Bild und Text) stehen in einer gemeinsamen Blase, oben mit „· 2 Teile“ gekennzeichnet. Zusammengefasst wird alles, was vom selben Gerät innerhalb von 60 Sekunden nacheinander ankommt. Bei mehreren Texten kopiert „Alle Texte kopieren“ sie zusammen, „Alles löschen“ entfernt die ganze Blase. Wie die Gruppe sicher erkannt wird, steht in Abschnitt 4, Teil B, Schritt 7.
- Gespeichert werden höchstens 500 Einträge (`MAX_MESSAGES`). Mit `MAX_AGE_DAYS` werden Einträge zusätzlich nach einer bestimmten Zahl von Tagen gelöscht.

## 3. Als App installieren

### Computer (Chrome, Edge)

Drop öffnen → Installieren-Symbol in der Adressleiste (oder Menü → *Drop installieren*). Ein normales Lesezeichen tut es auch.

### Android (Chrome)

1. Seite in **Chrome** öffnen und anmelden.
2. Menü ⋮ → **„Zum Startbildschirm hinzufügen“** → **„Installieren“** wählen (nicht „Verknüpfung erstellen“).
3. Drop erscheint jetzt als App-Symbol und unter Einstellungen → Apps.
4. **Teilen:** In Galerie, Dateimanager, Browser usw. auf „Teilen“ tippen und **Drop** auswählen. Bilder, Dateien, Text und Links landen direkt im Verlauf.

Taucht Drop nicht im Teilen-Menü auf:
- Prüfen, ob `https://deine-domain.de/drop/manifest.json` im Browser erreichbar ist.
- Drop deinstallieren, in Chrome die Website-Daten löschen (Schloss-Symbol → Website-Einstellungen) und neu installieren.
- 1–2 Minuten warten oder das Handy neu starten.

### iPhone / iPad (Safari)

1. Seite in **Safari** öffnen und anmelden.
2. Teilen-Symbol → **„Zum Home-Bildschirm“**.
3. Drop läuft dann im Vollbild wie eine App.

Apple erlaubt Web-Apps keinen Eintrag im Teilen-Menü. Dafür gibt es den Kurzbefehl:

## 4. iPhone, iPad & Mac: Teilen-Menü per Kurzbefehl

Du brauchst die App **Kurzbefehle** von Apple. Am einfachsten baust du erst einen Test-Kurzbefehl und machst daraus dann die Teilen-Version.

### Teil A: Verbindung testen

1. In Kurzbefehle auf **+** tippen. Über die Suche die Aktion **„Inhalte von URL abrufen“** hinzufügen.
2. Auf das blaue **URL** tippen und `https://deine-domain.de/drop/index.php` eintragen.
3. Auf den kleinen **Pfeil ›** neben der Aktion tippen. Erst dann erscheinen *Methode* und *Anforderungstext*.
   - Methode: **POST**
   - Anforderungstext: **Formular**
   - Mit **„Neues Feld hinzufügen“ → Text** zwei Felder anlegen:
     - `token` = dein API_TOKEN aus `config.php`
     - `text` = `Test vom iPhone`
4. Darunter die Aktion **„Ergebnis anzeigen“** hinzufügen.
5. Unten auf **▶** tippen.

Erscheint `{"ok":true,"saved":1}`, steht die Verbindung, und „Test vom iPhone“ ist in Drop zu sehen.

| Anzeige | Ursache |
|---|---|
| `Token ungültig` | Der Token stimmt nicht. Achte auf Leerzeichen, und prüf, ob die geänderte `config.php` hochgeladen ist. |
| HTML-Text oder Anmeldeseite | Der Schlüssel heißt nicht genau `token` (Kleinschreibung zählt), oder `API_TOKEN` ist noch leer. |
| Fehler 404 | Die URL stimmt nicht. |
| Fehler „Verbindung“ oder „SSL“ | Mit HTTPS bzw. dem Zertifikat stimmt etwas nicht. |

### Teil B: Daraus den Teilen-Kurzbefehl machen

1. **Kopie anlegen:** In der Übersicht lange auf den Test-Kurzbefehl drücken → **Duplizieren**. Die Kopie öffnen, oben auf den Namen tippen → **Umbenennen** → `An Drop senden`.
2. **Ins Teilen-Menü holen:** Unten auf **ⓘ** tippen → **„Im Share-Sheet anzeigen“** einschalten → **Fertig**. Oben steht jetzt „Empfange **Beliebig** Eingabe von **Teilen**“. Das kannst du so lassen.
3. **„Ergebnis anzeigen“ entfernen:** Bei dieser Aktion auf das **ⓧ** tippen.
4. **Schleife einbauen** (damit auch mehrere Bilder auf einmal gehen):
   - Über die Suche **„Wiederholen mit jedem Objekt“** hinzufügen. Sie landet unten, zusammen mit „Wiederholung beenden“.
   - Wenn dort nicht schon **Kurzbefehleingabe** steht: auf das blaue Feld tippen und es auswählen.
   - **„Inhalte von URL abrufen“** gedrückt halten und **zwischen** „Wiederholen“ und „Wiederholung beenden“ ziehen. Sie wird dann eingerückt angezeigt.
5. **Formularfelder anpassen** (bei „Inhalte von URL abrufen“ auf **›** tippen):
   - Feld `text`: nach links wischen → **Löschen**.
   - **Neues Feld hinzufügen → Datei**: Schlüssel `files`, ins Wertfeld tippen und in der Leiste über der Tastatur **Wiederholungsobjekt** wählen.
   - **Neues Feld hinzufügen → Text**: Schlüssel `device`, Wert `iPhone`.
   - `token` bleibt, wie es ist.
6. **Ausprobieren:** Fotos → Bild öffnen → Teilen → ganz nach unten wischen → **An Drop senden**.
   Wenn du ihn weiter oben haben willst: ganz unten **„Aktionen bearbeiten“** → als Favorit markieren.
7. **Optional: Gruppe sicher erkennen.** Normalerweise fasst Drop zusammen, was innerhalb von 60 Sekunden kommt. Bei großen Dateien kann das knapp werden. Die Gruppe wird dann zuverlässig erkannt, wenn du Folgendes ergänzt:
   - Über die Suche die Aktion **„Datum“** hinzufügen (sie liefert „Aktuelles Datum“) und gedrückt halten **ganz nach oben** ziehen, vor „Wiederholen“.
   - Bei „Inhalte von URL abrufen“: **Neues Feld hinzufügen → Text**, Schlüssel `group`, ins Wertfeld tippen und in der Leiste **Datum** wählen.

   Alles aus einem Teilen-Vorgang landet dann sicher in einer Blase.

Geteilter Text und Links (iOS verschickt sie als kleine .txt-Datei) werden automatisch als Textnachricht gespeichert und lassen sich am anderen Gerät per „Kopieren“ übernehmen.
Hinweis: Echte .txt-Dateien unter 64 KB, die über den Kurzbefehl geschickt werden, landen deshalb ebenfalls als Text im Verlauf.

### Notizen mit Bild und Text senden

1. Im Kurzbefehl „An Drop senden“ unter **ⓘ** prüfen, dass bei *Empfangen* auch **Rich Text** und **PDFs** angehakt sind (bei „Beliebig“ ist das schon so).
2. In der Notiz: Teilen → **„Kopie senden“** → **An Drop senden**.

Kommt nur der Text ohne Bilder an, die Notiz als PDF schicken: Teilen → „Kopie senden“ → **Drucken** → in der Vorschau die Seite mit zwei Fingern **auseinanderziehen** → Teilen → **An Drop senden**.

Der Kurzbefehl funktioniert genauso auf einem Android-Handy mit der App „HTTP Shortcuts“, ist dort aber nicht nötig.

## 5. Sicherheit

- Login nur mit Passwort, nach 5 Fehlversuchen ist die IP 15 Minuten gesperrt.
- Man bleibt 30 Tage angemeldet (`SESSION_DAYS`). Abmelden über „Abmelden“ oben rechts.
- Der Token kann nur Inhalte **hinzufügen**, nicht lesen oder löschen. Wird er bekannt, in `config.php` einfach einen neuen eintragen (beliebige lange Zufallszeichenfolge) und den Kurzbefehl anpassen.
- Dateien werden mit zufälligen Namen gespeichert und nur nach Anmeldung ausgeliefert.
- Suchmaschinen werden über `noindex` ausgesperrt.
- Die Inhalte werden **nicht** verschlüsselt gespeichert. Wer Zugriff auf den Webspace hat, kann sie lesen.

## 6. Update auf eine neue Version

1. Neue Release-ZIP herunterladen und entpacken.
2. Alle Dateien hochladen **außer `config.php`**. Sonst sind Passwort und Token weg.
3. Neue Einstellungen aus der neuen `config.php` bei Bedarf von Hand übernehmen. Fehlen sie, gelten die Standardwerte.

Der Datenordner bleibt unberührt, alle Einträge bleiben erhalten.

## 7. Zuhause betreiben (ohne Webspace)

Drop braucht nur einen kleinen Rechner mit PHP, der ständig läuft. Auf der Fritzbox selbst geht das nicht, aber zum Beispiel hier:

| Gerät | Aufwand | Hinweis |
|---|---|---|
| **Raspberry Pi** | gering | sparsam, ideal als Dauerläufer |
| **NAS** (Synology, QNAP) | gering | hat oft schon einen Webserver mit PHP |
| **alter PC / Mini-PC** mit Linux | mittel | wie beim Raspberry Pi |

### Raspberry Pi (oder jeder Debian/Ubuntu-Rechner)

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php
sudo cp -r drop /var/www/html/
sudo mkdir /var/lib/drop-data
sudo chown www-data:www-data /var/lib/drop-data
```

In `/var/www/html/drop/config.php` den Datenordner **außerhalb** des Webverzeichnisses eintragen. Apache beachtet unter Debian `.htaccess`-Dateien standardmäßig nicht.

```php
const DATA_DIR = '/var/lib/drop-data';
```

Dann im Heimnetz `http://<IP-des-Pi>/drop/` öffnen und wie in Abschnitt 1 das Passwort einrichten.

### Synology-NAS

1. **Paket-Zentrum** → **Web Station** installieren und ein PHP-Profil (PHP 8.x) aktivieren.
2. Den Ordner `drop` in den freigegebenen Ordner `web` kopieren.
3. Einen eigenen Ordner für die Daten anlegen, z. B. `/volume1/drop-data`, und dem Benutzer **http** Lese- und Schreibrechte geben.
4. In `config.php` eintragen: `const DATA_DIR = '/volume1/drop-data';`
   Das ist wichtig, weil Synology standardmäßig nginx nutzt, und nginx beachtet keine `.htaccess`.
5. `http://<IP-des-NAS>/drop/` öffnen und einrichten.

Bei QNAP heißt die Funktion **Web Server** (Systemsteuerung → Anwendungen). Das Vorgehen ist das gleiche.

### Von unterwegs zugreifen und HTTPS

Im Heimnetz funktioniert Drop sofort. Für die **App-Installation** und das **Teilen-Menü** verlangen die Browser aber HTTPS. Dafür gibt es drei Wege:

**A – Fritzbox-VPN (WireGuard, ab FRITZ!OS 7.50).** Das ist am einfachsten und am sichersten.
In der Fritzbox unter *Internet → Freigaben → VPN (WireGuard)* das Handy hinzufügen und die WireGuard-App installieren. Mit eingeschaltetem VPN erreichst du Drop von überall unter der Heimnetz-Adresse. Nichts ist öffentlich.
Einschränkung: Ohne HTTPS-Zertifikat lässt sich Drop nicht als App installieren. Es läuft dann als Lesezeichen im Browser. Senden, Hochladen und Kopieren funktionieren trotzdem.

**B – Tailscale.** Das ist privat und hat volles HTTPS.
Tailscale ist ein kostenloses VPN für private Nutzung. Es auf dem Raspberry Pi bzw. NAS und auf deinen Geräten installieren, in der Tailscale-Verwaltung *MagicDNS* und *HTTPS Certificates* einschalten und auf dem Pi z. B. `sudo tailscale serve --bg 80` ausführen. Drop ist dann unter `https://<rechnername>.<dein-netz>.ts.net/drop/` mit gültigem Zertifikat erreichbar, aber nur für deine eigenen Geräte. Damit klappen App-Installation und Teilen-Menü wie auf einem Webspace.

**C – Portfreigabe mit eigener Adresse.** Das ist öffentlich erreichbar, ähnlich wie ein Webspace.
In der Fritzbox eine Portfreigabe für 443 auf den Pi bzw. das NAS einrichten und eine feste Adresse über MyFRITZ! oder einen DynDNS-Dienst nutzen. Ein Zertifikat holst du über Let's Encrypt; bei Synology geht das in *Systemsteuerung → Sicherheit → Zertifikat*. Diese Variante bietet den vollen Funktionsumfang, dein Gerät ist dann aber aus dem Internet erreichbar. Halte es aktuell und nutze ein starkes Passwort.

Meine Empfehlung: **B**, wenn du alle App-Funktionen willst, sonst **A**.

## Dateien im Paket

```
drop/
├── index.php        Einstieg und Routing
├── config.php       Einstellungen – nur hier etwas ändern
├── lib/
│   ├── auth.php     Authentifizierung: Login, Sperre, Session, API-Token, CSRF
│   ├── data.php     Daten: Speicher, Uploads, Dateiausgabe, automatisches Löschen
│   ├── helpers.php  allgemeine Hilfsfunktionen
│   ├── lang.php     Übersetzungen (de/en)
│   ├── pages.php    HTML-Seiten (Einrichtung, Anmeldung, App-Oberfläche)
│   └── .htaccess    sperrt den direkten Zugriff auf lib/
├── manifest.json    App-Beschreibung für die Installation
├── sw.js            Service Worker (Android-Teilen-Menü)
└── icons/           App-Symbole
```

## Lizenz

MIT – siehe [LICENSE](LICENSE).
