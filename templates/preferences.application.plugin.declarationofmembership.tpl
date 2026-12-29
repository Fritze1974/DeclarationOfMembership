<form {foreach $attributes as $attribute}
        {$attribute@key}="{$attribute}"
    {/foreach}>
    {include 'sys-template-parts/form.input.tpl' data=$elements['adm_csrf_token']}
    {include 'sys-template-parts/form.checkbox.tpl' data=$elements['application_active']}
    <div class="pdm-procedure-off" id="pdm_procedure_registration_note">
        <div class="row">
            <div class="col-sm-9 offset-sm-3">
                <div class="alert alert-info small mb-3" role="note">
                    <i class="bi bi-info-circle-fill me-1" aria-hidden="true"></i>{$pdmRegistrationNote}
                </div>
            </div>
        </div>
    </div>
    <div class="row d-none" id="pdm_procedure_unsaved">
        <div class="col-sm-9 offset-sm-3">
            <p class="small text-body-secondary mb-3"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>{$pdmUnsavedNote}</p>
        </div>
    </div>
    {* nur mit eigenem Antragsverfahren; ausgeschaltet sperrt das Script das fieldset, die Werte bleiben gespeichert *}
    <div class="pdm-procedure-on" id="pdm_procedure_application">
    <fieldset aria-label="{$pdmHeadingProcedure}">
    {include 'sys-template-parts/form.custom-content.tpl' data=$elements['application_status']}

    <h3 class="h6 fw-semibold border-bottom pb-2 mb-3"><i class="bi bi-people me-1" aria-hidden="true"></i>{$pdmHeadingRoles}</h3>
    {include 'sys-template-parts/form.select.tpl' data=$elements['applicant_role']}
    <div class="row mb-3">
        <div class="col-sm-9 offset-sm-3">
            <div class="alert alert-info small mb-2" role="note">
                <i class="bi bi-info-circle-fill me-1" aria-hidden="true"></i>{$pdmApplicantRoleHint}
            </div>
            {$pdmRoleLinks}
        </div>
    </div>
    {include 'sys-template-parts/form.select.tpl' data=$elements['member_role']}
    {if $pdmRoleLinks neq ''}
        <div class="row mb-3 mt-n2">
            <div class="col-sm-9 offset-sm-3">
                {$pdmRoleLinks}
                <p class="text-body-secondary small mb-0"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{$pdmRoleLinksNote}</p>
            </div>
        </div>
    {/if}
    <hr class="my-4">

    {include 'sys-template-parts/form.radio.tpl' data=$elements['optin']}
    {include 'sys-template-parts/form.input.tpl' data=$elements['optin_days']}
    {include 'sys-template-parts/form.radio.tpl' data=$elements['delete_refused']}
    {include 'sys-template-parts/form.radio.tpl' data=$elements['send_login']}
    {include 'sys-template-parts/form.radio.tpl' data=$elements['resolution']}
    {include 'sys-template-parts/form.custom-content.tpl' data=$elements['application_texts_link']}
    </fieldset>
    </div>
    {include 'sys-template-parts/form.button.tpl' data=$elements['adm_button_save_pdm_application']}
    <div class="form-alert" style="display: none;">&nbsp;</div>
</form>
{$javascript}
