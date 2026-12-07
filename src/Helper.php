<?php
/**
 ***********************************************************************************************
 * Beitrittserklärung – gemeinsame Hilfsfunktionen
 *
 * Statische Methoden, damit sie nicht mit gleichnamigen Funktionen anderer Plugins kollidieren.
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */

namespace AdmidioPlugin\DeclarationOfMembership;

use Admidio\Infrastructure\Email;
use Admidio\Infrastructure\Language;
use Admidio\Infrastructure\Plugins\Plugin;
use Admidio\Infrastructure\Plugins\PluginRegistry;
use Admidio\Infrastructure\Utils\SecurityUtils;
use Admidio\Infrastructure\Utils\StringUtils;
use Admidio\Preferences\ValueObject\SettingsManager;
use Admidio\ProfileFields\Entity\ProfileField;
use Admidio\Users\Entity\User;
use AdmidioPlugin\DeclarationOfMembership\Config\ConfigTable;

if (!defined('ADMIDIO_PATH')) {
    exit('This page may not be called directly!');
}

final class Helper
{
    /** Kennung des Plugins = Name des Plugin-Ordners = com_name_intern */
    public const PLUGIN_ID = 'DeclarationOfMembership';

    /** Bootstrap-Icon des Plugins (Menü, Navigation) */
    public const ICON = 'bi-person-fill-add';

    private function __construct()
    {
    }

    /**
     * Das Plugin-Objekt von Admidio
     */
    public static function plugin(): Plugin
    {
        $plugin = PluginRegistry::get(self::PLUGIN_ID);
        if ($plugin === null) {
            throw new \Admidio\Infrastructure\Exception('SYS_NO_RIGHTS');
        }
        return $plugin;
    }

    /**
     * URL einer Seite unter modules/ (je nach Admidio-Einstellung unter plugins/… oder modules/…)
     *
     * @param string $page Dateiname, z. B. save.php
     * @param array<string,string> $params URL-Parameter
     */
    public static function url(string $page = 'index.php', array $params = array()): string
    {
        $url = self::plugin()->getUrl($page);
        return count($params) > 0 ? SecurityUtils::encodeUrl($url, $params) : $url;
    }

    /**
     * URL einer Datei unter assets/ (mit Versionsparameter gegen veraltete Browser-Caches)
     */
    public static function asset(string $file): string
    {
        return self::plugin()->getAssetUrl($file);
    }

    /**
     * Ordner mit den Smarty-Templates des Plugins
     */
    public static function templateDir(): string
    {
        return (string) self::plugin()->getDirectory(Plugin::DIR_TEMPLATES);
    }

    /**
     * Liest die Konfiguration der aktuellen Organisation. Fehlt sie (Plugin in dieser Organisation
     * zum ersten Mal benutzt) oder stammt sie von einer älteren Version, wird sie ergänzt –
     * vorhandene Einstellungen bleiben dabei erhalten.
     */
    public static function config(): ConfigTable
    {
        $pPreferences = new ConfigTable();
        if ($pPreferences->checkforupdate()) {
            $pPreferences->init();
        }
        $pPreferences->read();
        return $pPreferences;
    }

    /**
     * Besucher ohne Anmeldung: Die Beitrittserklärung wird immer für die in den Einstellungen
     * gewählte Organisation ausgefüllt. Weicht die Organisation der Sitzung ab, wird umgeschaltet.
     */
    public static function switchToRegistrationOrganization(ConfigTable $pPreferences): void
    {
        global $gValidLogin, $gCurrentOrgId, $gCurrentOrganization, $gProfileFields, $gCurrentSession, $gSettingsManager, $gDb;

        if ($gValidLogin) {
            return;
        }

        $regOrgId = (int) $pPreferences->getRegOrgId();
        if ($regOrgId <= 0 || $regOrgId === (int) $gCurrentOrgId) {
            return;
        }

        $gCurrentOrganization->readDataById($regOrgId);
        if ((int) $gCurrentOrganization->getValue('org_id') !== $regOrgId) {
            return;
        }
        $gCurrentOrgId = $regOrgId;

        $gProfileFields->readProfileFields($gCurrentOrgId);

        $gCurrentSession->setValue('ses_org_id', $gCurrentOrgId);
        $gCurrentSession->save();

        $gSettingsManager = new SettingsManager($gDb, $gCurrentOrgId);
    }

    /**
     * Darf der Benutzer die Einstellungen des Plugins bearbeiten?
     * Administratoren immer, sonst Mitglieder der unter „Berechtigungen“ gewählten Rollen.
     */
    public static function isUserAuthorizedForPreferences(?ConfigTable $pPreferences = null): bool
    {
        global $gCurrentUser, $gValidLogin;

        if (!$gValidLogin) {
            return false;
        }
        if ($gCurrentUser->isAdministrator()) {
            return true;
        }

        $pPreferences ??= self::config();
        foreach ((array) ($pPreferences->config['access']['preferences'] ?? array()) as $roleId) {
            if ((int) $roleId > 0 && $gCurrentUser->isMemberOfRole((int) $roleId)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Trennzeichen zwischen dem Schlüssel eines eigenen Textes und dem Sprachcode seiner Übersetzung,
     * z. B. main_pretext_l10n_fr. Der Haupttext hat keinen Sprachcode.
     */
    public const LANGUAGE_SEPARATOR = '_l10n_';

    /**
     * Hauptsprache der eigenen Texte: die Sprache der Organisation. In ihr stehen die Texte ohne Sprachcode.
     */
    public static function mainLanguage(): string
    {
        return (string) $GLOBALS['gSettingsManager']->getString('system_language');
    }

    /**
     * Sprachen, in denen eigene Texte zusätzlich gepflegt werden (ohne Hauptsprache). Es zählen nur Sprachen,
     * die Admidio kennt.
     *
     * @return array<int,string> Sprachcodes, z. B. array('en', 'fr')
     */
    public static function textLanguages(ConfigTable $pPreferences): array
    {
        $available = $GLOBALS['gL10n']->getAvailableLanguages();
        $main = self::mainLanguage();
        $languages = array();
        foreach ((array) ($pPreferences->config['options']['languages'] ?? array()) as $language) {
            $language = (string) $language;
            if ($language !== '' && $language !== $main && isset($available[$language]) && !in_array($language, $languages, true)) {
                $languages[] = $language;
            }
        }
        return $languages;
    }

    /**
     * Name einer Sprache in dieser Sprache, z. B. „Français“ oder „Deutsch (Sie)“
     */
    public static function languageName(string $language): string
    {
        $name = (string) ($GLOBALS['gL10n']->getAvailableLanguages()[$language] ?? $language);
        // Admidio führt die Sprachen als „Englischer Name - eigener Name“
        $position = strpos($name, ' - ');
        return $position === false ? $name : substr($name, $position + 3);
    }

    /**
     * Schlüssel eines eigenen Textes in einer Sprache (die Hauptsprache hat keinen Sprachcode)
     */
    public static function textKey(string $key, string $language): string
    {
        return $language === '' || $language === self::mainLanguage() ? $key : $key . self::LANGUAGE_SEPARATOR . $language;
    }

    /**
     * Ist der Schlüssel die Übersetzung eines eigenen Textes?
     */
    public static function isTranslationKey(string $key): bool
    {
        return str_contains($key, self::LANGUAGE_SEPARATOR);
    }

    /**
     * Reihenfolge, in der die Sprachen eines eigenen Textes für einen Besucher versucht werden:
     * seine Sprache (auch du/Sie oder Länderfassung derselben Sprache), dann Englisch, dann die Hauptsprache.
     *
     * @param string|null $language Sprache des Besuchers oder Empfängers; ohne Angabe die aktuelle Sprache
     * @return array<int,string>
     */
    public static function languageOrder(ConfigTable $pPreferences, ?string $language = null): array
    {
        $main = self::mainLanguage();
        $languages = self::textLanguages($pPreferences);
        $language ??= isset($GLOBALS['gL10n']) ? (string) $GLOBALS['gL10n']->getLanguage() : $main;
        $base = strtolower(strtok($language, '-'));

        $order = array();
        if ($language === $main || in_array($language, $languages, true)) {
            $order[] = $language;
        } else {
            foreach (array_merge(array($main), $languages) as $candidate) {
                if (strtolower(strtok($candidate, '-')) === $base) {
                    $order[] = $candidate;
                    break;
                }
            }
        }
        if ($main === 'en' || in_array('en', $languages, true)) {
            $order[] = 'en';
        }
        $order[] = $main;
        return array_values(array_unique($order));
    }

    /**
     * Eigener Text in der Sprache des Besuchers (siehe languageOrder()). Ist keine passende Übersetzung
     * gepflegt, wird der Text der Hauptsprache verwendet.
     *
     * @param string $section z. B. main_texts, cat_texts, field_texts, application_texts, emailnotification
     * @param string $key     Schlüssel des Textes in der Hauptsprache
     * @param string|null $language Sprache des Empfängers; ohne Angabe die aktuelle Sprache
     */
    public static function localizedText(ConfigTable $pPreferences, string $section, string $key, ?string $language = null): string
    {
        $values = (array) ($pPreferences->config[$section] ?? array());
        foreach (self::languageOrder($pPreferences, $language) as $candidate) {
            $text = (string) ($values[self::textKey($key, $candidate)] ?? '');
            if (trim(strip_tags($text)) !== '') {
                return $text;
            }
        }
        return (string) ($values[$key] ?? '');
    }

    /**
     * Sprachen für die Reiter eines eigenen Textes in den Einstellungen: zuerst die Hauptsprache, dann die
     * gewählten Sprachen. Je Sprache: Code, Endung der Feld-ID, Name, Hauptsprache ja/nein und der Hinweis,
     * welcher Text bei leerem Feld erscheint.
     *
     * @return array<int,array{code:string,suffix:string,name:string,main:bool,hint:string}>
     */
    public static function languageTabs(ConfigTable $pPreferences): array
    {
        global $gL10n;

        $main = self::mainLanguage();
        $languages = self::textLanguages($pPreferences);
        $tabs = array(array('code' => $main, 'suffix' => '', 'name' => self::languageName($main), 'main' => true, 'hint' => ''));
        foreach ($languages as $language) {
            $fallback = ($language !== 'en' && in_array('en', $languages, true))
                ? $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_LANGUAGE_FALLBACK_TWO', array(self::languageName($language), self::languageName('en'), self::languageName($main)))
                : $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_LANGUAGE_FALLBACK_ONE', array(self::languageName($language), self::languageName($main)));
            $tabs[] = array('code' => $language, 'suffix' => self::LANGUAGE_SEPARATOR . $language, 'name' => self::languageName($language), 'main' => false, 'hint' => $fallback);
        }
        return $tabs;
    }

    /**
     * Aktualisiert beim Tippen das Zeichen im Reiter einer Sprache (ausgefüllt oder leer)
     */
    public static function languageTabsJavascript(): string
    {
        return '
            $(document).on("input", "[data-pdm-lang-tab]", function () {
                var tab = document.getElementById(this.getAttribute("data-pdm-lang-tab"));
                if (!tab) { return; }
                var filled = this.value.trim() !== "";
                var icon = tab.querySelector(".pdm-lang-state");
                if (icon) {
                    icon.classList.toggle("bi-check-circle-fill", filled);
                    icon.classList.toggle("text-success", filled);
                    icon.classList.toggle("bi-circle", !filled);
                }
                var text = tab.querySelector(".pdm-lang-state-text");
                if (text) { text.textContent = filled ? text.dataset.filled : text.dataset.empty; }
            });';
    }

    /**
     * Bezeichnung des Eingabefelds einer Übersetzung, z. B. „Einleitungstext (Français)“
     */
    public static function languageLabel(string $label, string $language): string
    {
        return $label . ' (' . self::languageName($language) . ')';
    }

    /**
     * Mehrsprachige Texte: Besteht ein Text nur aus einem Sprachschlüssel (z. B. EGV_HINWEIS_BANK), wird er
     * in der Sprache des Besuchers ausgegeben. Eigene Schlüssel legt man in adm_my_files/languages/ an
     * (de.xml, de-DE.xml, en.xml …); fehlt eine Sprache, nimmt Admidio Englisch. Unbekannte Schlüssel
     * bleiben unverändert stehen.
     */
    public static function translate(?string $text): string
    {
        global $gL10n;

        $text = (string) $text;
        $key = trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($key === '' || !isset($gL10n) || !Language::isTranslationStringId($key)) {
            return $text;
        }
        $translated = $gL10n->get($key);
        return $translated === '#' . $key . '#' ? $text : $translated;
    }

    /**
     * Wandelt die Auszeichnungen der Einleitungs-, Schluss- und Infotexte in HTML um:
     * ##URL#Text## → Link, $$ … %% → fett, §§ → Zeilenumbruch.
     * Links sind nur mit http(s), mailto oder relativen Adressen erlaubt.
     */
    public static function createHtml(?string $str): string
    {
        $str = self::translate($str);
        if ($str === '') {
            return '';
        }

        $str = (string) preg_replace_callback('=##([^>].*)##=siU', static function (array $match): string {
            $inner = $match[1];
            $cutPos = strpos($inner, '#');
            if ($cutPos === false) {
                return $match[0];
            }
            $url = trim(substr($inner, 0, $cutPos));
            $text = substr($inner, $cutPos + 1);
            if (!preg_match('~^(https?://|mailto:|/|\./|\.\./|[a-z0-9._-]+(\.php|\.html?)?(\?|#|$))~i', $url)) {
                return SecurityUtils::encodeHTML($text);
            }
            return '<a href="' . SecurityUtils::encodeHTML($url) . '" target="_blank" rel="noopener noreferrer">' . $text . '</a>';
        }, $str);

        return str_replace(array('$$', '%%', '§§'), array('<strong>', '</strong>', '<br>'), $str);
    }

    /**
     * Sendet die automatische Antwortmail an den neuen Antragsteller, wenn
     * 1. das Modul aktiviert ist,
     * 2. eine Absender- oder Administrator-E-Mail-Adresse festgelegt ist und
     * 3. der Antragsteller eine E-Mail-Adresse angegeben hat.
     * Ein Fehler beim Versand wird protokolliert, aber nicht gemeldet, weil die Daten bereits gespeichert sind.
     */
    public static function sendAutoreplyMail(ConfigTable $pPreferences, User $user): void
    {
        global $gSettingsManager, $gCurrentOrganization, $gLogger;

        if (empty($pPreferences->config['emailnotification']['access_to_module'])) {
            return;
        }

        $senderEmail = $gSettingsManager->getString('mail_sender_email') !== ''
            ? $gSettingsManager->getString('mail_sender_email')
            : (string) $gCurrentOrganization->getValue('org_email_administrator');
        $receiverEmail = (string) $user->getValue('EMAIL');

        if ($senderEmail === '' || $receiverEmail === '') {
            return;
        }

        try {
            $email = new Email();
            $email->setSender($senderEmail, $gCurrentOrganization->getValue('org_longname'));
            $email->addRecipient($receiverEmail, (string) $user->getValue('FIRST_NAME'), (string) $user->getValue('LAST_NAME'));
            $replaces = array(
                '#user_first_name#' => (string) $user->getValue('FIRST_NAME'),
                '#user_last_name#' => (string) $user->getValue('LAST_NAME'),
                '#organization_name#' => (string) $gCurrentOrganization->getValue('org_longname'),
                '#organization_shortname#' => (string) $gCurrentOrganization->getValue('org_shortname')
            );
            $email->setSubject(StringUtils::strMultiReplace(self::translate(self::localizedText($pPreferences, 'emailnotification', 'msg_subject')), $replaces));
            $email->setText(StringUtils::strMultiReplace(self::translate(self::localizedText($pPreferences, 'emailnotification', 'msg_body')), $replaces));
            $email->setHtmlMail();
            $result = $email->sendEmail();
            if ($result !== true) {
                throw new \RuntimeException(is_string($result) ? $result : 'unknown error');
            }
        } catch (\Throwable $e) {
            $gLogger->warning('DeclarationOfMembership: automatic reply mail could not be sent: ' . $e->getMessage());
        }
    }

    /**
     * Ist ein Profilfeld in der Beitrittserklärung eine Pflichteingabe? Das ist der Fall, wenn
     * 1. das Feld in den Plugin-Einstellungen unter „Pflichtfelder“ markiert ist oder
     * 2. in Admidio bei „Erforderliche Eingabe“ „Ja“ oder „Nur bei Registrierung und im eigenen Profil“ steht.
     */
    public static function isRequiredFormField(ConfigTable $pPreferences, ProfileField $field): bool
    {
        if (in_array($field->getValue('usf_id'), (array) $pPreferences->config['fields']['required_fields'])) {
            return true;
        }
        $requiredInput = (int) $field->getValue('usf_required_input');
        return $requiredInput === 1 || $requiredInput === 2;
    }

    /**
     * Bereinigt eine Eingabe vor dem Speichern:
     * - einzeilige Felder: geschützte/schmale Leerzeichen, Tabulatoren und unsichtbare Zeichen werden zu
     *   normalen Leerzeichen, mehrere Leerzeichen zu einem, außen getrimmt;
     * - IBAN-Felder: Großbuchstaben, ohne Leerzeichen.
     */
    public static function normalizeValue(ProfileField $field, mixed $value): mixed
    {
        if (!is_string($value) || !in_array($field->getValue('usf_type'), array('TEXT', 'PHONE', 'EMAIL', 'URL', 'NUMBER', 'DECIMAL'), true)) {
            return $value;
        }

        $value = preg_replace('/[\p{Z}\t\x{200B}\x{FEFF}]+/u', ' ', $value) ?? $value;
        $value = trim($value);

        if (self::isIbanField($field)) {
            $value = strtoupper(str_replace(' ', '', $value));
        }
        return $value;
    }

    /**
     * Ist das Profilfeld ein IBAN-Feld (interner Name oder Bezeichnung enthält „IBAN“)?
     */
    public static function isIbanField(ProfileField $field): bool
    {
        return $field->getValue('usf_type') === 'TEXT'
            && (stripos((string) $field->getValue('usf_name_intern'), 'IBAN') !== false
                || stripos((string) $field->getValue('usf_name', 'database'), 'IBAN') !== false);
    }

    /**
     * Prüft die Prüfziffer einer IBAN (ISO 13616, Modulo 97). Erwartet die IBAN ohne Leerzeichen in Großbuchstaben.
     */
    public static function isValidIbanChecksum(string $iban): bool
    {
        if (!preg_match('/^[A-Z]{2}\d{2}[A-Z0-9]{11,30}$/', $iban)) {
            return false;
        }
        $rearranged = substr($iban, 4) . substr($iban, 0, 4);
        $remainder = 0;
        foreach (str_split($rearranged) as $char) {
            $digits = ctype_alpha($char) ? (string) (ord($char) - 55) : $char;
            foreach (str_split($digits) as $digit) {
                $remainder = ($remainder * 10 + (int) $digit) % 97;
            }
        }
        return $remainder === 1;
    }

    /**
     * Formatiert eine IBAN in Vierergruppen (DE89 3704 0044 0532 0130 00).
     */
    public static function formatIban(string $iban): string
    {
        return trim(chunk_split($iban, 4, ' '));
    }
}
