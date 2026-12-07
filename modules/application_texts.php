<?php
/**
 ***********************************************************************************************
 * Beitrittserklärung – Texte des Antragsverfahrens bearbeiten (E-Mails und Seitentexte)
 *
 * Jeder Text wird auf einer eigenen Seite mit den Feldern msg_subject und msg_body bearbeitet,
 * denn nur Editorfelder dürfen HTML enthalten (es wird beim Speichern bereinigt).
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 *
 * Parameters:
 *
 * mode : list  - (Default) Übersicht aller Texte
 *        edit  - einen Text bearbeiten
 *        save  - einen Text speichern (POST, Antwort als JSON)
 *        reset - einen Text auf den Standardtext zurücksetzen (POST)
 * text : optin, notify, accept, refuse, saved_page, confirm_page
 ***********************************************************************************************
 */
use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Utils\SecurityUtils;
use Admidio\UI\Presenter\FormPresenter;
use Admidio\UI\Presenter\PagePresenter;
use AdmidioPlugin\DeclarationOfMembership\Helper;
use AdmidioPlugin\DeclarationOfMembership\Service\ApplicationService;

$getMode = 'list';

try {
    require_once(__DIR__ . '/../../../system/common.php');
    require(__DIR__ . '/../../../system/login_valid.php');

    $pPreferences = Helper::config();
    if (!Helper::isUserAuthorizedForPreferences($pPreferences)) {
        throw new Exception('SYS_NO_RIGHTS');
    }

    // die bearbeitbaren Texte: Schlüssel => array(Sprachschlüssel der Überschrift, E-Mail mit Betreff?)
    $texts = array(
        'optin'        => array('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_GROUP_OPTIN', true),
        'notify'       => array('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_GROUP_NOTIFY', true),
        'accept'       => array('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_GROUP_ACCEPT', true),
        'refuse'       => array('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_GROUP_REFUSE', true),
        'saved_page'   => array('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_GROUP_SAVED_PAGE', false),
        'confirm_page' => array('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_GROUP_CONFIRM_PAGE', false)
    );

    $getMode = admFuncVariableIsValid($_GET, 'mode', 'string', array(
        'defaultValue' => 'list',
        'validValues' => array('list', 'edit', 'save', 'reset')
    ));
    $getText = admFuncVariableIsValid($_GET, 'text', 'string');
    if ($getText !== '' && !array_key_exists($getText, $texts)) {
        throw new Exception('SYS_INVALID_PAGE_VIEW');
    }
    if ($getMode !== 'list' && $getText === '') {
        throw new Exception('SYS_INVALID_PAGE_VIEW');
    }
    if (in_array($getMode, array('save', 'reset'), true) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        throw new Exception('SYS_INVALID_PAGE_VIEW');
    }

    $applicationService = new ApplicationService($pPreferences);
    $urlPage = Helper::url('application_texts.php');

    // der aktuell wirksame Text (eigener Text oder Standardtext)
    $currentText = static function (string $key) use ($applicationService, $pPreferences): string {
        if ($key === 'saved_page'
            && trim(strip_tags((string) ($pPreferences->config['application_texts']['saved_page'] ?? ''))) === '') {
            $language = Helper::mainLanguage();
            return ApplicationService::getDefaultText($applicationService->isOptinEnabled() ? 'saved_page_optin' : 'saved_page', $language);
        }
        return $applicationService->getText($key, false);
    };
    // wurde ein eigener Text gespeichert?
    $isCustom = static function (string $key) use ($pPreferences, $texts): bool {
        $configKey = $texts[$key][1] ? $key . '_body' : $key;
        foreach ((array) $pPreferences->config['application_texts'] as $storedKey => $value) {
            $storedKey = (string) $storedKey;
            $isText = $storedKey === $configKey || str_starts_with($storedKey, $configKey . Helper::LANGUAGE_SEPARATOR)
                || ($texts[$key][1] && ($storedKey === $key . '_subject' || str_starts_with($storedKey, $key . '_subject' . Helper::LANGUAGE_SEPARATOR)));
            if ($isText && trim(strip_tags((string) $value)) !== '') {
                return true;
            }
        }
        return false;
    };

    switch ($getMode) {
        case 'list':
            $headline = $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_APPLICATION_TEXTS');
            $gNavigation->addUrl(CURRENT_URL, $headline);

            $page = PagePresenter::withHtmlIDAndHeadline('adm_declaration_of_membership_application_texts', $headline);
            $page->addCssFile(Helper::asset('app.css'));

            $html = '<p>' . $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_APPLICATION_TEXTS_INFO') . '</p>';
            foreach ($texts as $key => $definition) {
                $custom = $isCustom($key);
                $html .= '<section class="card admidio-field-group mb-4" aria-labelledby="pdm_text_' . $key . '">'
                    . '<div class="card-header d-flex flex-wrap align-items-center gap-2"><h2 class="h6 mb-0" id="pdm_text_' . $key . '">' . $gL10n->get($definition[0]) . '</h2>'
                    . '<span class="badge ' . ($custom ? 'text-bg-primary">' . $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_CUSTOM') : 'text-bg-secondary">' . $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_DEFAULT')) . '</span></div>'
                    . '<div class="card-body"><p class="text-body-secondary small">' . $gL10n->get($definition[0] . '_DESC') . '</p>';
                if ($definition[1]) {
                    $html .= '<p><strong>' . $gL10n->get('SYS_SUBJECT') . ':</strong> ' . SecurityUtils::encodeHTML($applicationService->getText($key . '_subject', false)) . '</p>';
                }
                $html .= '<div class="pdm-text-preview border rounded p-2 mb-3">' . $currentText($definition[1] ? $key . '_body' : $key) . '</div>';
                // weitere Sprachen, in denen der Text gepflegt ist
                $translated = array();
                foreach (Helper::textLanguages($pPreferences) as $language) {
                    if (trim(strip_tags((string) ($pPreferences->config['application_texts'][Helper::textKey($definition[1] ? $key . '_body' : $key, $language)] ?? ''))) !== '') {
                        $translated[] = '<span class="badge text-bg-info" lang="' . $language . '">' . SecurityUtils::encodeHTML(Helper::languageName($language)) . '</span>';
                    }
                }
                if (count($translated) > 0) {
                    $html .= '<p class="d-flex flex-wrap align-items-center gap-1">' . $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TRANSLATED_INTO') . ' ' . implode(' ', $translated) . '</p>';
                }
                $html .= ''
                    . '<div class="d-flex flex-wrap gap-2">'
                    . '<a class="btn btn-primary" href="' . SecurityUtils::encodeUrl($urlPage, array('mode' => 'edit', 'text' => $key)) . '"><i class="bi bi-pencil-square me-1" aria-hidden="true"></i>' . $gL10n->get('SYS_EDIT') . '</a>';
                if ($custom) {
                    $html .= '<form class="pdm-text-reset" method="post" action="' . SecurityUtils::encodeUrl($urlPage, array('mode' => 'reset', 'text' => $key)) . '">'
                        . '<input type="hidden" name="adm_csrf_token" value="' . $gCurrentSession->getCsrfToken() . '">'
                        . '<button type="submit" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>' . $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_RESET') . '</button></form>';
                }
                $html .= '</div></div></section>';
            }
            $page->addHtml($html);
            $page->addJavascript('
                $("form.pdm-text-reset").on("submit", function (event) {
                    if (!window.confirm(' . json_encode($gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_RESET_CONFIRM')) . ')) {
                        event.preventDefault();
                    }
                });', true);
            $page->show();
            break;

        case 'edit':
            $headline = $gL10n->get($texts[$getText][0]);
            $gNavigation->addUrl(CURRENT_URL, $headline);

            $page = PagePresenter::withHtmlIDAndHeadline('adm_declaration_of_membership_application_text_edit', $headline);
            $page->addTemplateFolder(Helper::templateDir());

            $form = new FormPresenter(
                'adm_declaration_of_membership_text_form',
                'edit.text.plugin.declarationofmembership.tpl',
                SecurityUtils::encodeUrl($urlPage, array('mode' => 'save', 'text' => $getText)),
                $page
            );
            // ein Text je Sprache: in der Hauptsprache der eigene Text oder der Standardtext (Pflicht),
            // in weiteren Sprachen nur die gespeicherte Übersetzung (leer = Text einer anderen Sprache, siehe Hinweis)
            $bodyKey = $texts[$getText][1] ? $getText . '_body' : $getText;
            foreach (Helper::languageTabs($pPreferences) as $language) {
                $main = $language['main'];
                if ($texts[$getText][1]) {
                    $form->addInput('msg_subject' . $language['suffix'], $main ? $gL10n->get('SYS_SUBJECT') : Helper::languageLabel($gL10n->get('SYS_SUBJECT'), $language['code']),
                        $main ? $applicationService->getText($getText . '_subject', false) : (string) ($pPreferences->config['application_texts'][Helper::textKey($getText . '_subject', $language['code'])] ?? ''),
                        array('maxLength' => 255, 'property' => $main ? FormPresenter::FIELD_REQUIRED : FormPresenter::FIELD_DEFAULT));
                }
                $form->addEditor('msg_body' . $language['suffix'], $main ? $gL10n->get('SYS_TEXT') : Helper::languageLabel($gL10n->get('SYS_TEXT'), $language['code']),
                    $main ? $currentText($bodyKey) : (string) ($pPreferences->config['application_texts'][Helper::textKey($bodyKey, $language['code'])] ?? ''),
                    array('toolbar' => 'AdmidioNoMedia', 'property' => $main ? FormPresenter::FIELD_REQUIRED : FormPresenter::FIELD_DEFAULT));
            }
            $page->assignSmartyVariable('pdmLanguages', Helper::languageTabs($pPreferences));
            $form->addSubmitButton('adm_button_save', $gL10n->get('SYS_SAVE'), array('icon' => 'bi-check-lg'));

            $page->assignSmartyVariable('pdmTextDescription', $gL10n->get($texts[$getText][0] . '_DESC'));
            $page->assignSmartyVariable('pdmTextInfo', $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_APPLICATION_TEXTS_INFO'));
            $form->addToHtmlPage();
            $gCurrentSession->addFormObject($form);
            $page->show();
            break;

        case 'save':
            $textForm = $gCurrentSession->getFormObject((string) ($_POST['adm_csrf_token'] ?? ''));
            $formValues = $textForm->validate($_POST);

            foreach (Helper::languageTabs($pPreferences) as $language) {
                if ($texts[$getText][1]) {
                    $pPreferences->config['application_texts'][Helper::textKey($getText . '_subject', $language['code'])] = (string) ($formValues['msg_subject' . $language['suffix']] ?? '');
                }
                $pPreferences->config['application_texts'][Helper::textKey($texts[$getText][1] ? $getText . '_body' : $getText, $language['code'])] = (string) ($formValues['msg_body' . $language['suffix']] ?? '');
            }
            $pPreferences->save();

            $gNavigation->deleteLastUrl();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array('status' => 'success', 'message' => $gL10n->get('SYS_SAVE_DATA'), 'url' => $gNavigation->getUrl()));
            break;

        case 'reset':
            SecurityUtils::validateCsrfToken((string) ($_POST['adm_csrf_token'] ?? ''));

            // Haupttext und alle Übersetzungen dieses Textes zurücksetzen
            $prefixes = $texts[$getText][1] ? array($getText . '_subject', $getText . '_body') : array($getText);
            foreach (array_keys((array) $pPreferences->config['application_texts']) as $storedKey) {
                foreach ($prefixes as $prefix) {
                    if ($storedKey === $prefix || str_starts_with((string) $storedKey, $prefix . Helper::LANGUAGE_SEPARATOR)) {
                        $pPreferences->config['application_texts'][$storedKey] = '';
                    }
                }
            }
            $pPreferences->save();

            admRedirect($urlPage);
            // => EXIT
    }
} catch (Throwable $e) {
    if ($getMode === 'save') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('status' => 'error', 'message' => $e->getMessage()));
    } else {
        $gMessage->show($e->getMessage());
    }
}
