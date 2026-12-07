# 7. Schutz vor Spam und Bots

[← Inhalt](README.md) · [Zurück: Antragsliste: aufnehmen und ablehnen](06-antragsliste.md) · [Weiter: Datensicherung und häufige Fragen →](08-datensicherung-und-faq.md) · 🇬🇧 [English](../en/07-spam-protection.md)

Ein öffentliches Formular lockt Bots an. Die Beitrittserklärung schützt sich mehrfach. Die Einstellung finden Sie unter
**Optionen → Schutz vor Bots** (siehe Bild in [Kapitel 3](03-menueeintrag.md)).

| Auswahl | Wie es funktioniert |
|---|---|
| ALTCHA (unsichtbar, ohne externe Dienste) | Der Browser löst im Hintergrund eine kleine Rechenaufgabe. Besucher sehen nichts davon. Alles läuft auf Ihrem Server, ohne Cookies und ohne Dienste Dritter. JavaScript muss aktiv sein. |
| Bildcaptcha von Admidio | das Captcha aus den Admidio-Einstellungen, wenn es dort für die Registrierung aktiviert ist |

Zusätzlich prüft das Plugin immer:

- ein unsichtbares Fangfeld, das nur Bots ausfüllen,
- eine Mindestzeit zum Ausfüllen,
- eine Obergrenze von 5 Anträgen je Absender und 50 Anträgen insgesamt pro Stunde (dafür wird nur eine verschlüsselte
  Prüfsumme der IP-Adresse für eine Stunde gespeichert),
- ein Sicherheitstoken, damit das Formular nur von Ihrer Seite abgeschickt werden kann.

Mit der Bestätigung per E-Mail ([Kapitel 5](05-antragsverfahren-und-mails.md)) landen außerdem nur Anträge beim
Vorstand, deren E-Mail-Adresse wirklich existiert.

[← Inhalt](README.md) · [Zurück: Antragsliste: aufnehmen und ablehnen](06-antragsliste.md) · [Weiter: Datensicherung und häufige Fragen →](08-datensicherung-und-faq.md) · 🇬🇧 [English](../en/07-spam-protection.md)

---

DeclarationOfMembership für Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
