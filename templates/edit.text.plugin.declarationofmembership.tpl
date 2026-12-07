{* Bearbeiten eines Textes (automatische Antwortmail, Texte des Antragsverfahrens), mit einem Reiter je Sprache *}
<form {foreach $attributes as $attribute}
        {$attribute@key}="{$attribute}"
    {/foreach}>
    {include 'sys-template-parts/form.input.tpl' data=$elements['adm_csrf_token']}

    {if $pdmTextDescription neq ''}<p>{$pdmTextDescription}</p>{/if}
    {if $pdmTextInfo neq ''}<p class="text-body-secondary small">{$pdmTextInfo}</p>{/if}

    {if count($pdmLanguages) <= 1}
        {if isset($elements['msg_subject'])}
            {include 'sys-template-parts/form.input.tpl' data=$elements['msg_subject']}
        {/if}
        {include 'sys-template-parts/form.editor.tpl' data=$elements['msg_body']}
    {else}
        <ul class="nav nav-tabs pdm-language-tabs mb-3" role="tablist">
            {foreach $pdmLanguages as $language}
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link{if $language@first} active{/if}" id="pdm_lang_{$language@index}_tab"
                        data-bs-toggle="tab" data-bs-target="#pdm_lang_{$language@index}_pane" role="tab"
                        aria-controls="pdm_lang_{$language@index}_pane" aria-selected="{if $language@first}true{else}false{/if}">
                        <span lang="{$language.code}">{$language.name}</span>
                        {if $language.main}
                            <span class="badge text-bg-secondary">{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_MAIN_LANGUAGE')}</span>
                        {else}
                            {$filled = ($elements["msg_body`$language.suffix`"].value|strip_tags|strip:'') neq ''}
                            <i class="bi {if $filled}bi-check-circle-fill text-success{else}bi-circle{/if}" aria-hidden="true"></i>
                            <span class="visually-hidden">{if $filled}{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_FILLED')}{else}{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_EMPTY')}{/if}</span>
                        {/if}
                    </button>
                </li>
            {/foreach}
        </ul>
        <div class="tab-content">
            {foreach $pdmLanguages as $language}
                <div class="tab-pane{if $language@first} show active{/if}" id="pdm_lang_{$language@index}_pane" role="tabpanel"
                    aria-labelledby="pdm_lang_{$language@index}_tab">
                    {if !$language.main}
                        <p class="small text-body-secondary">{$language.hint}</p>
                    {/if}
                    {if isset($elements["msg_subject`$language.suffix`"])}
                        {include 'sys-template-parts/form.input.tpl' data=$elements["msg_subject`$language.suffix`"]}
                    {/if}
                    {include 'sys-template-parts/form.editor.tpl' data=$elements["msg_body`$language.suffix`"]}
                </div>
            {/foreach}
        </div>
    {/if}

    {include 'sys-template-parts/form.button.tpl' data=$elements['adm_button_save']}
    <div class="form-alert" style="display: none;">&nbsp;</div>
</form>
