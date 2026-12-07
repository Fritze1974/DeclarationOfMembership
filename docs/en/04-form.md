# 4. Form: fields, mandatory fields and info texts

[← Contents](README.md) · [Back: Menu entry: who sees it?](03-menu-entry.md) · [Next: Application procedure and emails →](05-application-procedure-and-emails.md) · 🇩🇪 [Deutsch](../de/04-formular.md)

## Display fields

Under **Display fields** you choose the Admidio profile fields that appear in the form. They are grouped by the
categories of the profile fields. There is also an **introduction text** above and a **final text** below the form.

![Display fields](../images/03-anzeigefelder-en.png)

If a field is missing, create it in Admidio first: *Preferences → Profile → Switch to profile field configuration*,
e.g. “Accession” or “IBAN”.

If **Username** is switched on, applicants choose their own login name. This only applies without the own application
procedure.

## Mandatory fields and info texts

Under **Mandatory fields and info texts** you set which fields must be filled in. Fields that are already mandatory in
Admidio (e.g. last name, first name, email) are locked and always mandatory.

Each category has an introduction and a final text, each field an **info text**. The info text appears below the field
and replaces the description of the profile field there. Without an info text the description appears.

![Mandatory fields and info texts of a category](../images/04-pflichtfelder-infotexte-en.png)

## Formatting in texts

In introduction, final and info texts you can use:

| Input | Result |
|---|---|
| `##https://www.example.org#Statutes##` | link with the text “Statutes” |
| `$$` … `%%` | bold on … off |
| `§§` | line break |

## What the form looks like

![Form for visitors](../images/09-formular-en.png)

On a phone the fields are stacked. The form follows the light or dark design.

![Form on a phone in dark mode](../images/10-formular-mobil-dunkel-en.png)

## Form options

| Option | Meaning |
|---|---|
| Organization | The application is made for this organization (with several organizations). |
| Kiosk mode | After sending, a new empty form starts right away, e.g. for a tablet at an information stand. |
| Automatic login name | A random login name is created for each application. Only without the field “Username”. |

[← Contents](README.md) · [Back: Menu entry: who sees it?](03-menu-entry.md) · [Next: Application procedure and emails →](05-application-procedure-and-emails.md) · 🇩🇪 [Deutsch](../de/04-formular.md)

---

DeclarationOfMembership for Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
