# 5. Application procedure and emails

[← Contents](README.md) · [Back: Form: fields, mandatory fields and info texts](04-form.md) · [Next: Application list: accept and refuse →](06-application-list.md) · 🇩🇪 [Deutsch](../de/05-antragsverfahren-und-mails.md)

## Registration or own application procedure?

| | Admidio registration (default) | Own application procedure |
|---|---|---|
| Where does the application go? | under *Administration → Registrations* | into the role “Applicants” and the [application list](06-application-list.md) |
| Login for applicants | as with Admidio registrations | no, only a contact |
| Confirmation by email | no | optional (double opt-in) |
| Acceptance | through the Admidio registrations | one click in the application list |

## Set up the own application procedure

1. Under *Groups & roles*, create a role **Applicants** without rights.
2. Under **Application procedure**, switch on **Use own application procedure**.
3. Choose the **applicant role** and the **member role**. The two roles must be different.
4. Save. If something is still missing (e.g. sender address, email field), the card shows a red note.

![Application procedure](../images/05-antragsverfahren-en.png)

| Setting | Meaning |
|---|---|
| Confirmation by email (double opt-in) | Applicants get a link. Only after the click does the application reach the board. The email field must be displayed and mandatory. |
| Validity of the confirmation link (days) | After that, unconfirmed applications are deleted automatically. |
| Delete refused applicants | Yes: delete with all data. No: only remove from the applicant role. |
| Send login data on acceptance | On acceptance the new member gets a login name and password by email. System notifications must be enabled for this. |

The link in the confirmation email first opens a page with a button. Only the click confirms the application. So virus
scanners that open links in advance cannot confirm an application by mistake.

![Page to confirm the application](../images/14-bestaetigung-en.png)

## Texts of the application procedure

**Edit texts** leads to all texts: confirmation email, notification of the board, acceptance email, refusal email, the
text after submitting and the text after confirmation. A badge shows whether the default text or an own text applies.
**Restore default text** brings back the text that comes with the plugin.

![Texts of the application procedure](../images/11-texte-en.png)

All texts can contain placeholders:

| Placeholder | is replaced by |
|---|---|
| `#user_first_name#`, `#user_last_name#` | first and last name of the applicant |
| `#organization_name#`, `#organization_shortname#` | name and short name of the organization |
| `#confirmation_link#`, `#confirmation_days#` | confirmation link and validity (confirmation email only) |
| `#user_email#`, `#applications_link#` | applicant’s email and link to the application list (notification only) |

## Auto-reply mail

Independent of the application procedure, every applicant can get an immediate acknowledgement. Switch on the access
under **Auto-reply mail** and set subject and text. With confirmation by email, the auto-reply goes out only after the
link was clicked.

![Auto-reply mail](../images/07-antwortmail-en.png)

[← Contents](README.md) · [Back: Form: fields, mandatory fields and info texts](04-form.md) · [Next: Application list: accept and refuse →](06-application-list.md) · 🇩🇪 [Deutsch](../de/05-antragsverfahren-und-mails.md)

---

DeclarationOfMembership for Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
