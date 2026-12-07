<?php
/**
 ***********************************************************************************************
 * Beitrittserklärung – automatische Antwortmail an neue Antragsteller bearbeiten
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 *
 * Parameters:
 *
 * mode : edit - (Default) Betreff und Text bearbeiten
 *        save - Betreff und Text speichern (POST, Antwort als JSON)
 ***********************************************************************************************
 */
use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Utils\SecurityUtils;
use Admidio\UI\Presenter\FormPresenter;
use Admidio\UI\Presenter\PagePresenter;
use AdmidioPlugin\DeclarationOfMembership\Helper;

$getMode = 'edit';

try {
    require_once(__DIR__ . '/../../../system/common.php');
    require(__DIR__ . '/../../../system/login_valid.php');

    $pPreferences = Helper::config();
    if (!Helper::isUserAuthorizedForPreferences($pPreferences)) {
        throw new Exception('SYS_NO_RIGHTS');
    }

    $getMode = admFuncVariableIsValid($_GET, 'mode', 'string', array(
        'defaultValue' => 'edit',
        'validValues' => array('edit', 'save')
    ));

    switch ($getMode) {
        case 'edit':
            $headline = $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_AUTOREPLYMAIL');
            $gNavigation->addUrl(CURRENT_URL, $headline);

            $page = PagePresenter::withHtmlIDAndHeadline('adm_declaration_of_membership_autoreplymail', $headline);
            $page->addTemplateFolder(Helper::templateDir());

            $form = new FormPresenter(
                'adm_declaration_of_membership_autoreply_form',
                'edit.text.plugin.declarationofmembership.tpl',
                SecurityUtils::encodeUrl(Helper::url('autoreplymail.php'), array('mode' => 'save')),
                $page
            );
            // ein Betreff und ein Text je Sprache; nur die Hauptsprache ist Pflicht
            foreach (Helper::languageTabs($pPreferences) as $language) {
                $main = $language['main'];
                $form->addInput('msg_subject' . $language['suffix'], $main ? $gL10n->get('SYS_SUBJECT') : Helper::languageLabel($gL10n->get('SYS_SUBJECT'), $language['code']), (string) ($pPreferences->config['emailnotification'][Helper::textKey('msg_subject', $language['code'])] ?? ''), array(
                    'maxLength' => 77,
                    'property' => $main ? FormPresenter::FIELD_REQUIRED : FormPresenter::FIELD_DEFAULT
                ));
                $form->addEditor('msg_body' . $language['suffix'], $main ? $gL10n->get('SYS_TEXT') : Helper::languageLabel($gL10n->get('SYS_TEXT'), $language['code']), (string) ($pPreferences->config['emailnotification'][Helper::textKey('msg_body', $language['code'])] ?? ''), array(
                    'toolbar' => 'AdmidioNoMedia',
                    'property' => $main ? FormPresenter::FIELD_REQUIRED : FormPresenter::FIELD_DEFAULT
                ));
            }
            $page->assignSmartyVariable('pdmLanguages', Helper::languageTabs($pPreferences));
            $form->addSubmitButton('adm_button_save', $gL10n->get('SYS_SAVE'), array('icon' => 'bi-check-lg'));

            $page->assignSmartyVariable('pdmTextDescription', $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_AUTOREPLYMAIL_DESC'));
            $page->assignSmartyVariable('pdmTextInfo', $gL10n->get('PLG_DECLARATION_OF_MEMBERSHIP_AUTOREPLYMAIL_INFO'));
            $form->addToHtmlPage();
            $gCurrentSession->addFormObject($form);
            $page->show();
            break;

        case 'save':
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
                throw new Exception('SYS_INVALID_PAGE_VIEW');
            }
            $textForm = $gCurrentSession->getFormObject((string) ($_POST['adm_csrf_token'] ?? ''));
            $formValues = $textForm->validate($_POST);

            foreach (Helper::languageTabs($pPreferences) as $language) {
                $pPreferences->config['emailnotification'][Helper::textKey('msg_subject', $language['code'])] = (string) ($formValues['msg_subject' . $language['suffix']] ?? '');
                $pPreferences->config['emailnotification'][Helper::textKey('msg_body', $language['code'])] = (string) ($formValues['msg_body' . $language['suffix']] ?? '');
            }
            $pPreferences->save();

            $gNavigation->deleteLastUrl();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array('status' => 'success', 'message' => $gL10n->get('SYS_SAVE_DATA'), 'url' => $gNavigation->getUrl()));
            break;
    }
} catch (Throwable $e) {
    if ($getMode === 'save') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('status' => 'error', 'message' => $e->getMessage()));
    } else {
        $gMessage->show($e->getMessage());
    }
}
