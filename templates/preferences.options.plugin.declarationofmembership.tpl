<form {foreach $attributes as $attribute}
        {$attribute@key}="{$attribute}"
    {/foreach}>
    {include 'sys-template-parts/form.input.tpl' data=$elements['adm_csrf_token']}
    {include 'sys-template-parts/form.radio.tpl' data=$elements['kiosk_mode']}
    <div class="pdm-procedure-off" id="pdm_procedure_auto_login_name">
        {include 'sys-template-parts/form.radio.tpl' data=$elements['auto_login_name']}
    </div>
    {include 'sys-template-parts/form.select.tpl' data=$elements['captcha']}
    {include 'sys-template-parts/form.button.tpl' data=$elements['adm_button_save_pdm_options']}
    <div class="form-alert" style="display: none;">&nbsp;</div>
</form>
{$javascript}
