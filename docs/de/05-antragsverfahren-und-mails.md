# 5. Antragsverfahren und E-Mails

[← Inhalt](README.md) · [Zurück: Formular: Felder, Pflichtfelder und Infotexte](04-formular.md) · [Weiter: Antragsliste: aufnehmen und ablehnen →](06-antragsliste.md) · 🇬🇧 [English](../en/05-application-procedure-and-emails.md)

## Registrierung oder eigenes Antragsverfahren?

| | Registrierung von Admidio (Standard) | Eigenes Antragsverfahren |
|---|---|---|
| Wo landet der Antrag? | unter *Administration → Registrierungen* | in der Rolle „Antragsteller“ und in der [Antragsliste](06-antragsliste.md) |
| Login für Antragsteller | wie bei Admidio-Registrierungen | nein, nur ein Kontakt |
| Bestätigung per E-Mail | nein | optional (Double-Opt-in) |
| Aufnahme | über die Registrierungen von Admidio | ein Klick in der Antragsliste |

## Eigenes Antragsverfahren einrichten

1. Unter *Gruppen & Rollen* eine Rolle **Antragsteller** ohne Rechte anlegen.
2. Unter **Antragsverfahren** die Einstellung **Eigenes Antragsverfahren verwenden** einschalten.
3. **Antragsteller-Rolle** und **Mitgliedsrolle** wählen. Die beiden Rollen müssen verschieden sein.
4. Speichern. Fehlt noch etwas (z. B. Absenderadresse, E-Mail-Feld), zeigt die Karte einen roten Hinweis.

![Antragsverfahren](../images/05-antragsverfahren.png)

| Einstellung | Bedeutung |
|---|---|
| Bestätigung per E-Mail (Double-Opt-in) | Der Antragsteller erhält einen Link. Erst nach dem Klick landet der Antrag beim Vorstand. Das Feld E-Mail muss angezeigt werden und Pflicht sein. |
| Gültigkeit des Bestätigungslinks (Tage) | Danach werden nicht bestätigte Anträge automatisch gelöscht. |
| Abgelehnte Antragsteller löschen | Ja: mit allen Daten löschen. Nein: nur aus der Antragsteller-Rolle entfernen. |
| Bei Aufnahme Zugangsdaten senden | Bei der Aufnahme erhält das neue Mitglied einen Anmeldenamen und ein Passwort per E-Mail. Dafür müssen Systembenachrichtigungen aktiviert sein. |

Der Link in der Bestätigungsmail öffnet zuerst eine Seite mit einem Button. Erst der Klick bestätigt den Antrag.
So bestätigen Virenscanner, die Links vorab aufrufen, keinen Antrag aus Versehen.

![Seite zum Bestätigen des Antrags](../images/14-bestaetigung.png)

## Texte des Antragsverfahrens

Über **Texte bearbeiten** erreichen Sie alle Texte: Bestätigungsmail, Benachrichtigung des Vorstands, Aufnahme-Mail,
Absage-Mail, den Text nach dem Absenden und den Text nach der Bestätigung. Ein Abzeichen zeigt, ob der Standardtext
oder ein eigener Text gilt. **Standardtext wiederherstellen** stellt den mitgelieferten Text wieder her.

![Texte des Antragsverfahrens](../images/11-texte.png)

In allen Texten sind Platzhalter möglich:

| Platzhalter | wird ersetzt durch |
|---|---|
| `#user_first_name#`, `#user_last_name#` | Vor- und Nachname des Antragstellers |
| `#organization_name#`, `#organization_shortname#` | Name und Kurzname der Organisation |
| `#confirmation_link#`, `#confirmation_days#` | Bestätigungslink und Gültigkeit (nur Bestätigungsmail) |
| `#user_email#`, `#applications_link#` | E-Mail des Antragstellers und Link zur Antragsliste (nur Benachrichtigung) |

## Automatische Antwortmail

Unabhängig vom Antragsverfahren kann jeder Antragsteller direkt eine Eingangsbestätigung erhalten. Schalten Sie
dazu unter **Automatische Antwortmail** den Zugriff ein und legen Sie Betreff und Text fest. Mit Bestätigung per
E-Mail geht die Antwortmail erst nach dem Klick auf den Link.

![Automatische Antwortmail](../images/07-antwortmail.png)

[← Inhalt](README.md) · [Zurück: Formular: Felder, Pflichtfelder und Infotexte](04-formular.md) · [Weiter: Antragsliste: aufnehmen und ablehnen →](06-antragsliste.md) · 🇬🇧 [English](../en/05-application-procedure-and-emails.md)

---

DeclarationOfMembership für Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
