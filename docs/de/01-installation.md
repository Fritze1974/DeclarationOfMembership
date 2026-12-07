# 1. Installation, Update und Entfernen

[← Inhalt](README.md) · [Weiter: Zugriff und Berechtigungen →](02-berechtigungen.md) · 🇬🇧 [English](../en/01-installation.md)

## Voraussetzungen

- Admidio 6
- PHP 8.2 oder neuer, MySQL/MariaDB oder PostgreSQL
- HTTPS für Ihre Admidio-Seite
- Für E-Mails (Bestätigung, Aufnahme, Absage): eine Absenderadresse in Admidio unter *Einstellungen → E-Mailversand*
  oder eine E-Mail-Adresse für Administratoren in den Organisationseinstellungen

## Installieren

1. Laden Sie die ZIP-Datei des [neuesten Release](https://github.com/rmbinder/DeclarationOfMembership/releases/latest) herunter.
2. In Admidio unter *Administration → Plugin-Manager* die ZIP-Datei hochladen.
   Alternativ den Ordner `DeclarationOfMembership` per SFTP nach `plugins/` kopieren, sodass
   `plugins/DeclarationOfMembership/plugin.json` existiert.
3. Bei der Beitrittserklärung **„Plugin aktivieren“** einschalten.

![Die Beitrittserklärung im Plugin-Manager](../images/01-pluginmanager.png)

Admidio legt dabei die Einstellungen, eine Tabelle für noch nicht bestätigte Anträge und den Menüeintrag
**„ONLINE - Beitrittserklärung“ unter „Erweiterungen“** an.

Die Einstellungen finden Sie unter *Einstellungen → Erweiterungen → Beitrittserklärung* oder über den Button
**Einstellungen** auf der Seite der Beitrittserklärung.

![Die Einstellungen der Beitrittserklärung](../images/02-einstellungen.png)

Der Link für Ihre Vereinswebsite lautet:

```
https://IHRE-DOMAIN/plugins/DeclarationOfMembership/modules/index.php
```

## Die ersten Schritte

1. [Anzeigefelder und Pflichtfelder](04-formular.md) wählen – ohne Anzeigefelder bleibt das Formular leer.
2. Entscheiden, ob Anträge als **Registrierung von Admidio** oder im **eigenen Antragsverfahren** landen
   ([Kapitel 5](05-antragsverfahren-und-mails.md)).
3. [Berechtigungen](02-berechtigungen.md) und [Menüeintrag](03-menueeintrag.md) festlegen.
4. Einen Testantrag mit Ihrer eigenen E-Mail-Adresse stellen.

## Aktualisieren

1. Das neue ZIP unter *Administration → Plugin-Manager* hochladen und **„Installiertes Plugin ersetzen“** wählen.
2. Bei der Beitrittserklärung auf **„Plugin aktualisieren“** klicken. Erst danach zeigt der Plugin-Manager die neue Version.

Einstellungen, Texte und Anträge bleiben erhalten. Neue Einstellungen erhalten ihre Standardwerte.

## Aktualisieren von Version 3.x (Admidio 5)

1. Admidio wie gewohnt auf Version 6 aktualisieren. Admidio verschiebt das alte Plugin dabei von `adm_plugins/` nach
   `plugins/`. Der Plugin-Manager zeigt es danach als nicht kompatibel mit Admidio 6 an.
2. Das ZIP der Version 4.0 unter *Administration → Plugin-Manager* hochladen und **„Installiertes Plugin ersetzen“** wählen.
3. Das Plugin installieren und aktivieren.

Alle Einstellungen der Version 3.x (Anzeigefelder, Pflichtfelder, Texte, Optionen, automatische Antwortmail,
Berechtigungen) bleiben erhalten. Der vorhandene Menüeintrag wird mit seiner Position und seiner Sichtbarkeit
übernommen. Das alte Installationsskript `system/install.php` und die Deinstallation in den Einstellungen des Plugins
sind nicht mehr nötig: Beides erledigt der Plugin-Manager.

## Entfernen

*Administration → Plugin-Manager → Entfernen* löscht die Einstellungen des Plugins, den Menüeintrag und die nie
bestätigten Anträge samt den dort eingegebenen Daten. Registrierungen, Kontakte und Mitglieder bleiben erhalten.

[← Inhalt](README.md) · [Weiter: Zugriff und Berechtigungen →](02-berechtigungen.md) · 🇬🇧 [English](../en/01-installation.md)

---

DeclarationOfMembership für Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
