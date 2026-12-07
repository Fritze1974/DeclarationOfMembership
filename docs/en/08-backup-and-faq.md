# 8. Backup and frequently asked questions

[← Contents](README.md) · [Back: Protection against spam and bots](07-spam-protection.md) · [Next: Custom texts in several languages →](09-multilingual-texts.md) · 🇩🇪 [Deutsch](../de/08-datensicherung-und-faq.md)

## Backup

The declaration of membership stores no files of its own. All data is in the Admidio database:

- settings and texts in the shared table for plugin settings,
- applicants and members as normal contacts with roles,
- applications not yet confirmed in a small table of their own.

The backup of Admidio (*Preferences → Update & backup*) or of your hosting provider therefore contains everything.
Own language files are in `adm_my_files/languages/`. Back up this folder too.

## Frequently asked questions

**The form is empty.**
No field is selected under **Display fields** yet.

**The form shows a key like `#TVB_SEPA_MANDATE#`.**
The key is missing in the language files under `adm_my_files/languages/` – or the file for that language is missing.
Check the spelling and add the key at least to `en.xml`.

**No emails arrive.**
Check the sender address under *Preferences → Email delivery* and whether Admidio can send emails (e.g. with a test
mail). The application list shows a note if an email could not be sent.

**Ordinary members see the menu entry.**
Set **Show menu entry to** to “Visitors who are not logged in and authorized roles” ([chapter 3](03-menu-entry.md)).

**An applicant lost the confirmation link.**
Delete the unconfirmed application in the application list. Then the person can apply again.

**Can I put the form on my website?**
Link the address from [chapter 1](01-installation.md). The link works even if the menu entry is hidden.

[← Contents](README.md) · [Back: Protection against spam and bots](07-spam-protection.md) · [Next: Custom texts in several languages →](09-multilingual-texts.md) · 🇩🇪 [Deutsch](../de/08-datensicherung-und-faq.md)

---

DeclarationOfMembership for Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
