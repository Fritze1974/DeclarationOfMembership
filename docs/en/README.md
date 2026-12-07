# Manual: Declaration of membership for Admidio

🇩🇪 [Deutsch](../de/README.md) · 🇬🇧 **English**

This manual is for boards and Admidio administrators. It describes version 4.0 of the plugin DeclarationOfMembership
(ONLINE - Declaration of Membership) for Admidio 6.

The pictures come from the fictional **Turnverein Beispielstadt e. V.**, a German sports club. It uses the own
application procedure with confirmation by email and asks for accession date,
IBAN and a SEPA direct debit mandate in addition to the basic data. Names, addresses and email addresses are made up. The club's own texts are German, so they appear in German in the
English pictures as well.
Colors and fonts look a little different in your Admidio depending on the design.

## Contents

1. [Installation, update and removal](01-installation.md)
2. [Access and permissions](02-permissions.md)
3. [Menu entry: who sees it?](03-menu-entry.md)
4. [Form: fields, mandatory fields and info texts](04-form.md)
5. [Application procedure and emails](05-application-procedure-and-emails.md)
6. [Application list: accept and refuse](06-application-list.md)
7. [Protection against spam and bots](07-spam-protection.md)
8. [Backup and frequently asked questions](08-backup-and-faq.md)
9. [Custom texts in several languages](09-multilingual-texts.md)

## Who does what?

| Role | Typical person | May in the declaration of membership |
|---|---|---|
| Admidio administrator | webmaster | everything: settings, permissions, handling applications |
| Preferences | e.g. secretary | set fields, texts and options |
| Application list | board | accept or refuse applications, notification about new applications |
| Applicants | new prospects | nothing – the role only collects open applications |
| Visitors | everyone | fill in the form |

## Terms

- **Display field** – an Admidio profile field that appears in the form.
- **Info text** – a short note below a field, only for this form.
- **Own application procedure** – applications go into an applicant role and are accepted or refused in the
  application list, instead of becoming Admidio registrations.
- **Confirmation by email (double opt-in)** – the application only counts once the link in the email was clicked.

---

DeclarationOfMembership for Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
