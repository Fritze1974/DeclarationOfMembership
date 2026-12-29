{* Auswahl der Mitgliedschaft und zusätzlicher Verbände im Antrag. Ohne JavaScript sind alle Angaben sichtbar, geprüft wird auf dem Server. *}
{foreach $pdmChoiceGroups as $group}
    {assign var="prefix" value="pdm_choice_`$group.id`_"}
    {assign var="selected" value=$pdmChoiceValues["`$prefix`option"]|default:''}
    <div class="card admidio-field-group pdm-choice" role="group" aria-labelledby="{$prefix}title" data-birthday="{$pdmBirthdayField}" data-age-required="{if $pdmAgeRequired}1{/if}">
        <div class="card-header text-break" id="{$prefix}title">{$group.title|escape:'html'}{if $group.required}<span class="visually-hidden"> ({$l10n->get('SYS_REQUIRED_INPUT')})</span>{/if}</div>
        <div class="card-body">
            {if $group.required}
                {if $group.text neq ''}<p>{$group.text|escape:'html'}</p>{/if}
            {else}
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input focus-ring pdm-choice-switch" type="checkbox" role="switch" name="{$prefix}on" id="{$prefix}on" value="1"{if ($pdmChoiceValues["`$prefix`on"]|default:'') eq '1'} checked{/if}>
                    <label class="form-check-label fw-normal" for="{$prefix}on">{$group.text|escape:'html'}</label>
                </div>
            {/if}
            <div class="pdm-choice-options">
                {foreach $group.options as $optionId => $option}
                    <div class="form-check py-2{if !$option@first} border-top{/if}">
                        <input class="form-check-input focus-ring" type="radio" name="{$prefix}option" id="{$prefix}{$optionId|escape:'html'}" value="{$optionId|escape:'html'}"
                            data-age-from="{$option.age_from}" data-age-to="{$option.age_to}" data-age-date="{$option.age_date|default:''|escape:'html'}" data-related="{if $option.related}1{elseif $option.related_optional|default:false}optional{/if}"{if $selected eq $optionId} checked{/if}>
                        <label class="form-check-label d-flex flex-wrap justify-content-between column-gap-3" for="{$prefix}{$optionId|escape:'html'}">
                            <span class="text-break">{$option.name|escape:'html'}</span>
                            {if $option.price neq ''}<span class="fw-semibold">{$option.price|escape:'html'}</span>{/if}
                        </label>
                        {if $option.text neq ''}<div class="small text-body-secondary">{$option.text|escape:'html'}</div>{/if}
                        {if $option.proof}<div class="small text-body-secondary">{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_PROOF_NEEDED')}</div>{/if}
                    </div>
                {/foreach}
                <p class="small text-body-secondary mb-0 mt-2 pdm-choice-age" role="status" data-refused="{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_AGE_CHOOSE')|escape:'html'}" hidden>{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_AGE_MISMATCH')}</p>
                <fieldset class="pdm-choice-related border-top pt-3 mt-2">
                    <legend class="h6">{$group.related_title|escape:'html'}</legend>
                    <p class="small text-body-secondary pdm-choice-optional">{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_PAYER_MEMBER_DESC')}</p>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="{$prefix}last_name">{$l10n->get('SYS_LASTNAME')}</label>
                            <input class="form-control focus-ring" type="text" name="{$prefix}last_name" id="{$prefix}last_name" maxlength="100" autocomplete="off" data-required="1" value="{$pdmChoiceValues["`$prefix`last_name"]|default:''|escape:'html'}">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="{$prefix}first_name">{$l10n->get('SYS_FIRSTNAME')}</label>
                            <input class="form-control focus-ring" type="text" name="{$prefix}first_name" id="{$prefix}first_name" maxlength="100" autocomplete="off" data-required="1" value="{$pdmChoiceValues["`$prefix`first_name"]|default:''|escape:'html'}">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="{$prefix}number">{$group.number_label|escape:'html'}{if !$group.number_required} ({$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_IF_KNOWN')}){/if}</label>
                            <input class="form-control focus-ring" type="text" name="{$prefix}number" id="{$prefix}number" maxlength="50" autocomplete="off" data-required="{if $group.number_required}1{/if}" value="{$pdmChoiceValues["`$prefix`number"]|default:''|escape:'html'}">
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>
{/foreach}
