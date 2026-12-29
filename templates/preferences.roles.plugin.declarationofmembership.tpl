{* Karte „Rollen und Berechtigungen“; die Rollen für Antragsteller und Aufnahme stehen in der Karte „Antragsverfahren“ *}
<form {foreach $attributes as $attribute}
        {$attribute@key}="{$attribute}"
    {/foreach}>
    {include 'sys-template-parts/form.input.tpl' data=$elements['adm_csrf_token']}

    {if $pdmIsAdministrator}
        <h3 class="h6 fw-semibold border-bottom pb-2 mb-3"><i class="bi bi-key me-1" aria-hidden="true"></i>{$pdmHeadingAccess}</h3>
        <div class="pdm-procedure-on" id="pdm_procedure_approvers">
        {include 'sys-template-parts/form.select.tpl' data=$elements['access_applications']}
        {if $pdmRoleLinks neq ''}
            <div class="row mb-3 mt-n2"><div class="col-sm-9 offset-sm-3">{$pdmRoleLinks}</div></div>
        {/if}
        </div>
        <div {if !$pdmKeepRecords}class="pdm-procedure-on" {/if}id="pdm_procedure_privacy">
        {include 'sys-template-parts/form.select.tpl' data=$elements['access_privacy']}
        {if $pdmRoleLinks neq ''}
            <div class="row mb-3 mt-n2"><div class="col-sm-9 offset-sm-3">{$pdmRoleLinks}</div></div>
        {/if}
        </div>
        {include 'sys-template-parts/form.select.tpl' data=$elements['access_preferences']}
        {if $pdmRoleLinks neq ''}
            <div class="row mb-3 mt-n2"><div class="col-sm-9 offset-sm-3">{$pdmRoleLinks}</div></div>
        {/if}
    {/if}

    <h3 class="h6 fw-semibold border-bottom pb-2 mb-3 mt-4"><i class="bi bi-menu-button-wide me-1" aria-hidden="true"></i>{$pdmHeadingMenu}</h3>
    {include 'sys-template-parts/form.radio.tpl' data=$elements['menu_visibility']}
    {include 'sys-template-parts/form.select.tpl' data=$elements['menu_roles']}
    {if $pdmRoleLinks neq ''}
        <div class="row mb-3 mt-n2"><div class="col-sm-9 offset-sm-3">{$pdmRoleLinks}</div></div>
    {/if}

    {if $pdmRoleLinksNote neq ''}
        <p class="text-body-secondary small mb-3"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{$pdmRoleLinksNote}</p>
    {/if}
    {include 'sys-template-parts/form.button.tpl' data=$elements['adm_button_save_pdm_roles']}
    <div class="form-alert" style="display: none;">&nbsp;</div>
</form>
{$javascript}
