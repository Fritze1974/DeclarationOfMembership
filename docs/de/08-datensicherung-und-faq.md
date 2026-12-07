# 8. Datensicherung und häufige Fragen

[← Inhalt](README.md) · [Zurück: Schutz vor Spam und Bots](07-spamschutz.md) · [Weiter: Eigene Texte in mehreren Sprachen →](09-mehrsprachige-texte.md) · 🇬🇧 [English](../en/08-backup-and-faq.md)

## Datensicherung

Die Beitrittserklärung speichert keine eigenen Dateien. Alle Daten liegen in der Datenbank von Admidio:

- die Einstellungen und Texte in der gemeinsamen Tabelle für Plugin-Einstellungen,
- Antragsteller und Mitglieder als normale Kontakte mit Rollen,
- noch nicht bestätigte Anträge in einer eigenen kleinen Tabelle.

Die Datensicherung von Admidio (*Einstellungen → Update & Sicherung*) oder Ihres Hosters enthält also alles.
Eigene Sprachdateien liegen in `adm_my_files/languages/`. Sichern Sie diesen Ordner mit.

## Häufige Fragen

**Das Formular ist leer.**
Unter **Anzeigefelder** ist noch kein Feld gewählt.

**Im Formular steht ein Schlüssel wie `#TVB_SEPA_MANDATE#`.**
Der Schlüssel fehlt in den Sprachdateien unter `adm_my_files/languages/` – oder die Datei für die Sprache fehlt ganz.
Prüfen Sie die Schreibweise und legen Sie den Schlüssel mindestens in `en.xml` an.

**Es kommen keine E-Mails an.**
Prüfen Sie die Absenderadresse unter *Einstellungen → E-Mailversand* und ob Admidio E-Mails versenden kann
(z. B. mit einer Testmail). Die Antragsliste zeigt einen Hinweis, wenn eine E-Mail nicht gesendet werden konnte.

**Normale Mitglieder sehen den Menüeintrag.**
Stellen Sie **Menüeintrag anzeigen für** auf „Besucher ohne Anmeldung und berechtigte Rollen“
([Kapitel 3](03-menueeintrag.md)).

**Ein Antragsteller hat den Bestätigungslink verloren.**
Löschen Sie den unbestätigten Antrag in der Antragsliste. Danach kann die Person den Antrag neu stellen.

**Kann ich das Formular auf meiner Website einbinden?**
Verlinken Sie die Adresse aus [Kapitel 1](01-installation.md). Der Link funktioniert auch, wenn der Menüeintrag
ausgeblendet ist.

[← Inhalt](README.md) · [Zurück: Schutz vor Spam und Bots](07-spamschutz.md) · [Weiter: Eigene Texte in mehreren Sprachen →](09-mehrsprachige-texte.md) · 🇬🇧 [English](../en/08-backup-and-faq.md)

---

DeclarationOfMembership für Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
