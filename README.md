# DeclarationOfMembership

'DeclarationOfMembership' is an Admidio plugin. It creates an online membership declaration.

Version 4.0 requires Admidio 6.0 or newer and PHP 8.2 or newer. For Admidio 5 use version 3.0.2.

### Documentation

- [Handbuch (Deutsch)](docs/de/README.md)
- [Manual (English)](docs/en/README.md)

### Installation

1. Open Administration > Plugin manager and upload the zip file of the plugin.
   (Alternatively copy the folder 'DeclarationOfMembership' into the folder 'plugins' of Admidio.)
2. Install the plugin in the plugin manager. A menu item is created under 'Extensions'.
3. The settings can be found under Settings > Extensions > ONLINE - Declaration of Membership.

### Update from version 3.x

After the update to Admidio 6 the old plugin is shown in the plugin manager as not compatible.

1. Upload the zip file of version 4.0 in the plugin manager and select 'Replace installed plugin'.
2. Install the plugin.

The settings of version 3.x are kept, and the existing menu item is taken over
(position and visibility stay unchanged). The file system/install.php is no longer needed.

### Application procedure (optional)

Without the application procedure every declaration is saved as a registration of Admidio, as before.
With the application procedure (Settings > Extensions > ONLINE - Declaration of Membership > Application procedure)
the applicant is saved as a contact without login in an applicant role. Optionally the applicant has to confirm
the e-mail address first (double opt-in). Authorized roles accept or refuse the applicants in the list of applications;
accepted applicants become members of the selected member role.

### Menu item

By default the rights of the menu administration of Admidio apply. With the option 'Show menu item for:
guests without login and authorized roles' the menu item is shown to visitors who are not logged in,
to administrators, to the roles with access to the settings or the list of applications and to additionally
selected roles. Logged-in members do not see it then; the link to the form still works for everybody.

### Custom texts in several languages

All custom texts (introductory and closing texts, info texts, the automatic reply mail and the texts of the
application procedure) are maintained in the main language of the organization. Under Options you can choose
additional languages; every text then gets one tab per language. Visitors see the text in their browser language,
otherwise the English text if English is selected, otherwise the text in the main language. E-mails to the
applicant are sent in the language in which the form was filled in.

### Spam protection

The form is protected by an invisible honeypot field, a minimum time for filling in the form and a limit of
5 declarations per sender and 50 declarations in total per hour. In addition either the invisible ALTCHA
(proof of work in the browser, runs on your own server, no cookies, no third parties; default) or the image captcha
of Admidio is used. The ALTCHA libraries are bundled under libs/altcha-php and assets/altcha (MIT license).

### Uninstallation

Remove the plugin in the plugin manager. All settings of the plugin and unconfirmed applications are deleted;
registrations and members that were already saved are kept.
