# 1. Installation, update and removal

[← Contents](README.md) · [Next: Access and permissions →](02-permissions.md) · 🇩🇪 [Deutsch](../de/01-installation.md)

## Requirements

- Admidio 6
- PHP 8.2 or newer, MySQL/MariaDB or PostgreSQL
- HTTPS for your Admidio site
- For emails (confirmation, acceptance, refusal): a sender address in Admidio under *Preferences → Email delivery*
  or an administrator email address in the organization settings

## Install

1. Download the ZIP file of the [latest release](https://github.com/rmbinder/DeclarationOfMembership/releases/latest).
2. In Admidio, upload the ZIP file under *Administration → Plugin manager*.
   Alternatively copy the folder `DeclarationOfMembership` to `plugins/` by SFTP, so that
   `plugins/DeclarationOfMembership/plugin.json` exists.
3. Click **“Activate plugin”** for the declaration of membership.

![The declaration of membership in the plugin manager](../images/01-pluginmanager-en.png)

Admidio creates the settings, a table for applications that are not yet confirmed and the menu entry
**“ONLINE - Declaration of Membership” under “Extensions”**.

You find the settings under *Preferences → Extensions → ONLINE - Declaration of Membership* or with the **Preferences** button on
the page of the declaration of membership.

![The settings of the declaration of membership](../images/02-einstellungen-en.png)

The link for your club website is:

```
https://YOUR-DOMAIN/plugins/DeclarationOfMembership/modules/index.php
```

## First steps

1. Choose [display fields and mandatory fields](04-form.md). Without display fields the form stays empty.
2. Decide whether applications become **Admidio registrations** or go through the **own application procedure**
   ([chapter 5](05-application-procedure-and-emails.md)).
3. Set the [permissions](02-permissions.md) and the [menu entry](03-menu-entry.md).
4. Send a test application with your own email address.

## Update

1. Upload the new ZIP under *Administration → Plugin manager* and choose **“Replace installed plugin”**.
2. Click **“Update plugin”** for the declaration of membership. Only then does the plugin manager show the new version.

Settings, texts and applications are kept. New settings get their default values.

## Update from version 3.x (Admidio 5)

1. Update Admidio to version 6 as usual. Admidio moves the old plugin from `adm_plugins/` to `plugins/`. The plugin
   manager then shows it as not compatible with Admidio 6.
2. Upload the ZIP of version 4.0 under *Administration → Plugin manager* and choose **“Replace installed plugin”**.
3. Install and activate the plugin.

All settings of version 3.x (display fields, mandatory fields, texts, options, auto-reply mail, permissions) are kept.
The existing menu entry is taken over with its position and its visibility. The old installation script
`system/install.php` and the uninstallation in the plugin settings are no longer needed: the plugin manager does both.

## Removal

*Administration → Plugin manager → Remove* deletes the settings of the plugin, the menu entry and the applications that
were never confirmed, including the data entered there. Registrations, contacts and members are kept.

[← Contents](README.md) · [Next: Access and permissions →](02-permissions.md) · 🇩🇪 [Deutsch](../de/01-installation.md)

---

DeclarationOfMembership for Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
