# 9. Eigene Texte in mehreren Sprachen

[← Inhalt](README.md) · [Zurück: Datensicherung und häufige Fragen](08-datensicherung-und-faq.md) · 🇬🇧 [English](../en/09-multilingual-texts.md)

Die Beschriftungen des Formulars (Feldnamen, Schaltflächen, Hinweise) übersetzt Admidio selbst. Ihre **eigenen Texte**
schreiben Sie dagegen selbst. Dazu gehören:

- Einleitungs- und Schlusstext des Formulars
- Texte vor und nach einer Kategorie und die Infotexte unter den Feldern
- die automatische Antwortmail
- die E-Mails und Seiten des Antragsverfahrens

Diese Texte können Sie zusätzlich in weiteren Sprachen pflegen. Besucher sehen dann den Text in ihrer Sprache.

## Sprachen auswählen

Die **Hauptsprache** ist die Sprache der Organisation in Admidio (*Einstellungen → Allgemein → Regionaleinstellungen → Sprache*). In ihr
pflegen Sie die Texte wie bisher. Weitere Sprachen wählen Sie unter **Optionen → Weitere Sprachen für eigene Texte**.
Zur Auswahl stehen alle Sprachen, die Admidio kennt.

![Weitere Sprachen für eigene Texte](../images/15-sprachen.png)

Ohne weitere Sprachen sieht alles aus wie in den vorigen Kapiteln.

## Texte übersetzen

Sobald weitere Sprachen ausgewählt sind, hat jedes Textfeld einen Reiter je Sprache. Der erste Reiter ist die
Hauptsprache. Ein grüner Haken zeigt, dass es für diese Sprache einen Text gibt, ein leerer Kreis, dass er fehlt.
Unter jedem Feld steht, welcher Text erscheint, wenn es leer bleibt.

![Einleitungstext mit Reitern je Sprache](../images/16-texte-sprachen.png)

Die E-Mails und Seiten des Antragsverfahrens und die automatische Antwortmail haben dieselben Reiter. In der Liste
der Texte zeigt **Übersetzt in:**, für welche Sprachen es schon eine Übersetzung gibt.

![Aufnahme-Mail auf Englisch](../images/17-mail-sprachen.png)

Platzhalter wie `#user_first_name#` und die Zeichen für Links und Fettschrift funktionieren in allen Sprachen gleich.

## Welcher Text erscheint?

Admidio erkennt die Sprache des Besuchers an den Einstellungen seines Browsers. Für jeden Text gilt:

1. Text in der Sprache des Besuchers. Passt die Sprache nur ungefähr (z. B. „Deutsch (du)“ statt „Deutsch (Sie)“
   oder „Português (Brasil)“ statt „Português (Portugal)“), wird diese Sprache genommen.
2. Fehlt er, der englische Text, falls Englisch ausgewählt ist.
3. Fehlt auch dieser, der Text in der Hauptsprache.
4. Ist auch der leer, der Standardtext aus den Sprachdateien (nur bei Texten des Antragsverfahrens).

Ein Besucher mit französischem Browser sieht also den französischen Einleitungstext, ein Besucher mit spanischem
Browser den englischen oder, wenn es keinen gibt, den deutschen.

![Formular für einen Besucher mit französischem Browser](../images/18-formular-franzoesisch.png)

E-Mails an den Antragsteller (Bestätigung, Aufnahme, Absage) gehen in der Sprache, in der er das Formular
ausgefüllt hat. Die Benachrichtigung an den Vorstand kommt immer in der Hauptsprache.

## Sprache wieder abwählen

Wählen Sie eine Sprache ab, wird sie Besuchern nicht mehr angezeigt. Die Übersetzungen bleiben aber gespeichert und
sind wieder da, wenn Sie die Sprache erneut auswählen.

## Und die Sprachschlüssel?

Statt einer Übersetzung hier können Sie in einem Text auch einen Sprachschlüssel wie `#TVB_SEPA_MANDATE#`
verwenden und ihn in eigenen Sprachdateien unter `adm_my_files/languages/` übersetzen
(siehe [Kapitel 8](08-datensicherung-und-faq.md)). Für einzelne Begriffe ist das praktisch, für ganze Texte sind
die Reiter einfacher.

[← Inhalt](README.md) · [Zurück: Datensicherung und häufige Fragen](08-datensicherung-und-faq.md) · 🇬🇧 [English](../en/09-multilingual-texts.md)

---

DeclarationOfMembership für Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
