# 9. Custom texts in several languages

[← Contents](README.md) · [Back: Backup and FAQ](08-backup-and-faq.md) · 🇩🇪 [Deutsch](../de/09-mehrsprachige-texte.md)

Admidio translates the labels of the form (field names, buttons, hints) itself. Your **custom texts**, however, are
written by you. These are:

- the introductory and closing text of the form
- the texts before and after a category and the info texts below the fields
- the automatic reply mail
- the e-mails and pages of the application procedure

You can maintain these texts in additional languages. Visitors then see the text in their language.

## Choose languages

The **main language** is the language of the organization in Admidio (*Preferences → General → Regional settings → Language*). You maintain
the texts in it as before. Choose additional languages under **Options → Additional languages for custom texts**.
All languages known to Admidio are available.

![Additional languages for custom texts](../images/15-sprachen-en.png)

Without additional languages everything looks as in the previous chapters.

## Translate texts

As soon as additional languages are selected, every text field has one tab per language. The first tab is the main
language. A green check mark shows that there is a text for this language, an empty circle that it is missing.
Below each field you can read which text appears if it stays empty.

![Introduction text with one tab per language](../images/16-texte-sprachen-en.png)

The e-mails and pages of the application procedure and the automatic reply mail have the same tabs. In the list of
texts, **Translated into:** shows the languages that already have a translation.

![Acceptance mail in English](../images/17-mail-sprachen-en.png)

Placeholders such as `#user_first_name#` and the characters for links and bold text work the same in all languages.

## Which text appears?

Admidio detects the language of a visitor from the browser settings. For each text:

1. The text in the visitor's language. If the language only roughly matches (e.g. "Deutsch (du)" instead of
   "Deutsch (Sie)" or "Português (Brasil)" instead of "Português (Portugal)"), that language is used.
2. If it is missing, the English text, if English is selected.
3. If that is missing too, the text in the main language.
4. If that is empty as well, the default text from the language files (only for texts of the application procedure).

So a visitor with a French browser sees the French introduction, a visitor with a Spanish browser sees the English
one or, if there is none, the German one.

![Form for a visitor with a French browser](../images/18-formular-franzoesisch.png)

E-mails to the applicant (confirmation, acceptance, refusal) are sent in the language in which the form was filled
in. The notification to the board is always sent in the main language.

## Deselect a language

If you deselect a language, it is no longer shown to visitors. The translations stay stored, however, and are back
when you select the language again.

## What about language keys?

Instead of a translation here, you can also use a language key such as `#TVB_SEPA_MANDATE#` in a text and translate
it in your own language files in `adm_my_files/languages/` (see [chapter 8](08-backup-and-faq.md)). This is handy
for single terms; for whole texts the tabs are easier.

[← Contents](README.md) · [Back: Backup and FAQ](08-backup-and-faq.md) · 🇩🇪 [Deutsch](../de/09-mehrsprachige-texte.md)

---

DeclarationOfMembership for Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
