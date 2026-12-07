# 2. Zugriff und Berechtigungen

[← Inhalt](README.md) · [Zurück: Installation, Update und Entfernen](01-installation.md) · [Weiter: Menüeintrag: wer sieht ihn? →](03-menueeintrag.md) · 🇬🇧 [English](../en/02-permissions.md)

Die Karte **Berechtigungen** sehen nur Admidio-Administratoren.

![Berechtigungen](../images/08-berechtigungen.png)

| Einstellung | Bedeutung |
|---|---|
| Zugriffsberechtigung für Einstellungen | Diese Rollen dürfen die Einstellungen der Beitrittserklärung ändern. Administratoren dürfen es immer. |
| Antragsliste (Aufnehmen/Ablehnen) | Diese Rollen öffnen die Antragsliste, nehmen auf oder lehnen ab und erhalten eine E-Mail bei jedem neuen Antrag. Ist keine Rolle gewählt, erhalten die Rollen mit dem Admidio-Recht „Registrierungen verwalten“ die E-Mail. |

Bewährt hat sich:

| Rolle | Darf |
|---|---|
| Administrator | alles |
| Vorstand | Antragsliste: aufnehmen und ablehnen |
| Antragsteller | nichts – hier landen nur neue Anträge (siehe [Kapitel 5](05-antragsverfahren-und-mails.md)) |

Das Formular selbst darf jede Person ausfüllen, auch ohne Anmeldung. Wer den Menüeintrag sieht, legen Sie in
[Kapitel 3](03-menueeintrag.md) fest.

> **Tipp:** Die Rolle für Antragsteller sollte keine Rechte haben und nicht in Listen für Mitglieder auftauchen.

[← Inhalt](README.md) · [Zurück: Installation, Update und Entfernen](01-installation.md) · [Weiter: Menüeintrag: wer sieht ihn? →](03-menueeintrag.md) · 🇬🇧 [English](../en/02-permissions.md)

---

DeclarationOfMembership für Admidio · © rmb, Fritze1974 · [GPL-2.0-only](../../LICENSE)
