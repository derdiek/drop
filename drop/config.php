<?php
/**
 * Drop – Einstellungen
 * Nur diese Datei musst du anpassen.
 */
defined('DROP') || exit;

// Anmeldung
const PASSWORD_HASH   = '';      // leer = Einrichtungsseite erzeugt den Hash
const API_TOKEN       = '';      // für den iPhone-Kurzbefehl (Teilen-Menü); leer = aus
const SESSION_DAYS    = 30;      // so lange bleibt man angemeldet
const MAX_LOGIN_FAILS = 5;       // danach 15 Minuten Sperre pro IP

// Daten
const DATA_DIR        = __DIR__ . '/drop-data';  // besser außerhalb des Webroots, z. B. __DIR__ . '/../drop-data'
const MAX_MESSAGES    = 500;     // ältere Einträge (inkl. Dateien) werden automatisch entfernt
const MAX_AGE_DAYS    = 0;       // Einträge nach so vielen Tagen löschen; 0 = nie

// Anzeige
const APP_TITLE       = 'Drop';
const LANGUAGE        = 'auto';  // 'auto' (Browsersprache), 'de' oder 'en'
