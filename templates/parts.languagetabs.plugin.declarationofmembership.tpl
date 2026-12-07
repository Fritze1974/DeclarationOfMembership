{* Eigener Text mit einem Reiter je Sprache. Aufruf: {include 'parts.languagetabs.plugin.declarationofmembership.tpl' base='main_pretext'}
   Ohne weitere Sprachen erscheint das normale Eingabefeld. *}
{if count($pdmLanguages) <= 1}
    {include 'sys-template-parts/form.multiline.tpl' data=$elements[$base]}
{else}
    {$main = $elements[$base]}
    <div id="{$base}_group" class="admidio-form-group row mb-3">
        <label class="col-sm-3 col-form-label" for="{$base}">{$main.label}</label>
        <div class="col-sm-9">
            <ul class="nav nav-tabs pdm-language-tabs" role="tablist">
                {foreach $pdmLanguages as $language}
                    {$eid = "`$base``$language.suffix`"}
                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link{if $language@first} active{/if}" id="{$eid}_tab"
                            data-bs-toggle="tab" data-bs-target="#{$eid}_pane" role="tab"
                            aria-controls="{$eid}_pane" aria-selected="{if $language@first}true{else}false{/if}">
                            <span lang="{$language.code}">{$language.name}</span>
                            {if $language.main}
                                <span class="badge text-bg-secondary">{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_MAIN_LANGUAGE')}</span>
                            {else}
                                {$filled = ($elements[$eid].value|strip_tags|strip:'') neq ''}
                                <i class="bi {if $filled}bi-check-circle-fill text-success{else}bi-circle{/if} pdm-lang-state" aria-hidden="true"></i>
                                <span class="visually-hidden pdm-lang-state-text"
                                    data-filled="{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_FILLED')}"
                                    data-empty="{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_EMPTY')}">{if $filled}{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_FILLED')}{else}{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_TEXT_EMPTY')}{/if}</span>
                            {/if}
                        </button>
                    </li>
                {/foreach}
            </ul>
            <div class="tab-content">
                {foreach $pdmLanguages as $language}
                    {$eid = "`$base``$language.suffix`"}
                    {$data = $elements[$eid]}
                    <div class="tab-pane{if $language@first} show active{/if}" id="{$eid}_pane" role="tabpanel" aria-labelledby="{$eid}_tab">
                        <textarea id="{$eid}" name="{$eid}" class="form-control focus-ring border-top-0 rounded-top-0 {$data.class}"
                            lang="{$language.code}"{if !$language.main} aria-label="{$data.label}" data-pdm-lang-tab="{$eid}_tab"{/if}
                            {foreach $data.attributes as $itemvar}
                                {$itemvar@key}="{$itemvar}"
                            {/foreach}
                            >{$data.value}</textarea>
                        {if !$language.main}
                            <div class="form-text">{$language.hint}</div>
                        {/if}
                    </div>
                {/foreach}
            </div>
            {include file="sys-template-parts/parts/form.part.helptext.tpl" data=$main}
        </div>
    </div>
{/if}
