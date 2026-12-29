{* Aufnahme prüfen: Angaben aus dem Antrag bestätigen oder ändern (modules/applications.php?mode=check) *}
<form {foreach $attributes as $attribute}
        {$attribute@key}="{$attribute}"
    {/foreach}>
    {include 'sys-template-parts/form.input.tpl' data=$elements['adm_csrf_token']}
    {include 'sys-template-parts/form.input.tpl' data=$elements['user_uuid']}
    <p class="fs-5 text-break">{$pdmName|escape:'html'}{if $pdmBirthday neq ''} <span class="fs-6 text-body-secondary">({$l10n->get('SYS_BIRTHDAY')}: {$pdmBirthday|escape:'html'})</span>{/if}</p>
    <p>{$l10n->get('PLG_DECLARATION_OF_MEMBERSHIP_CHECK_DESC')}</p>
    {foreach $pdmGroups as $group}
        <div class="card admidio-field-group pdm-confirm" data-related="{$group.related|escape:'html'}" data-proof="{$group.proof|escape:'html'}">
            <div class="card-header text-break">{$group.title|escape:'html'}</div>
            <div class="card-body">
                <p class="mb-2 text-break">{$group.applied|escape:'html'}</p>
                {if $group.consent neq ''}<p class="mb-2 small text-body-secondary">{$group.consent|escape:'html'}</p>{/if}
                {if $group.payerHint neq ''}<p class="mb-2 text-break"><i class="bi bi-search me-1" aria-hidden="true"></i>{$group.payerHint|escape:'html'}</p>{/if}
                {foreach $group.hints as $hint}
                    <p class="mb-2"><span class="badge text-bg-warning fw-normal text-wrap text-start ms-0">{$hint|escape:'html'}</span></p>
                {/foreach}
                <div class="pdm-confirm-option mt-3">{include 'sys-template-parts/form.select.tpl' data=$elements[$group.names.option]}</div>
                {if isset($group.names.payer)}{include 'sys-template-parts/form.select.tpl' data=$elements['payer']}{/if}
                {if isset($group.names.last_name)}
                    <fieldset class="pdm-confirm-related">
                        <legend class="h6">{$group.relatedTitle|escape:'html'}</legend>
                        {include 'sys-template-parts/form.input.tpl' data=$elements[$group.names.last_name]}
                        {include 'sys-template-parts/form.input.tpl' data=$elements[$group.names.first_name]}
                        {include 'sys-template-parts/form.input.tpl' data=$elements[$group.names.number]}
                    </fieldset>
                {/if}
                {if isset($group.names.proven)}<div class="pdm-confirm-proof">{include 'sys-template-parts/form.checkbox.tpl' data=$elements[$group.names.proven]}</div>{/if}
            </div>
        </div>
    {/foreach}
    {if isset($elements['resolution_date'])}
        <div class="card admidio-field-group"><div class="card-body">{include 'sys-template-parts/form.input.tpl' data=$elements['resolution_date']}</div></div>
    {/if}
    <div class="form-alert" style="display: none;">&nbsp;</div>
    <div class="d-grid d-sm-block mt-3">{include 'sys-template-parts/form.button.tpl' data=$elements['adm_button_accept']}</div>
</form>
