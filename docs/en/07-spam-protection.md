# 7. Protection against spam and bots

[← Contents](README.md) · [Back: Application list: accept and refuse](06-application-list.md) · [Next: Backup and frequently asked questions →](08-backup-and-faq.md) · 🇩🇪 [Deutsch](../de/07-spamschutz.md)

A public form attracts bots. The declaration of membership protects itself in several ways. The setting is under
**Options → Bot protection** (see picture in [chapter 3](03-menu-entry.md)).

| Choice | How it works |
|---|---|
| ALTCHA (invisible, no external services) | The browser solves a small calculation in the background. Visitors see nothing of it. Everything runs on your server, without cookies and without third-party services. JavaScript must be enabled. |
| Admidio image captcha | the captcha from the Admidio settings, if it is enabled there for registration |

In addition the plugin always checks:

- an invisible trap field that only bots fill in,
- a minimum time for filling in the form,
- a limit of 5 applications per sender and 50 applications in total per hour (only a keyed checksum of the IP address
  is stored for this, for one hour),
- a security token, so the form can only be sent from your site.

With confirmation by email ([chapter 5](05-application-procedure-and-emails.md)) only applications with an email
address that really exists reach the board.

[← Contents](README.md) · [Back: Application list: accept and refuse](06-application-list.md) · [Next: Backup and frequently asked questions →](08-backup-and-faq.md) · 🇩🇪 [Deutsch](../de/07-spamschutz.md)

---

DeclarationOfMembership for Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
