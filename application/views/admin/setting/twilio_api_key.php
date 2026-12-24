

<script >
	var account_sid_rules = "<?= $this->config->item('setting_api_key_rules');?>";
	var api_key_rules = "<?= $this->config->item('setting_api_key_rules');?>";
	var api_secret_rules = "<?= $this->config->item('setting_api_key_rules');?>";

</script>

<div class="pagetitle">
	<h1>Twilio API Key</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/twilio_api_key/'), 'class="row my-4 needs-validation" novalidate'); ?>

			<div class="row mb-3">
				<label for="account_sid" class="col-md-4 col-lg-3 col-form-label">Account SID: <span class="crm-required">*</span></label>
				<div class="col-md-8 col-lg-6">
					<input type="text" name="account_sid" id="account_sid" class="form-control"  value="<?=  set_value('account_sid', $account_sid ? $account_sid:'')?>"
						onblur="crm.util.validate_input(this, 'account sid')"
					/>
					<?=info_box("info_account_sid", 'Find this from your Twilio Admin/Account settings.') ?>
					<div class="clearfix"></div>
					<?=error_box("check_account_sid", form_error('account_sid')) ?>
				</div>
		</div>

			<div class="row mb-3">
				<label for="api_key" class="col-md-4 col-lg-3 col-form-label">API Key: <span class="crm-required">*</span></label>
				<div class="col-md-8 col-lg-6">
					<input type="text" name="api_key" id="api_key" class="form-control"  value="<?=  set_value('api_key', $api_key ? $api_key:'')?>"
						onblur="crm.util.validate_input(this, 'api key')"
					/>
					<?=info_box("info_api_key", 'Find this from your Twilio Admin/Account settings.') ?>
					<div class="clearfix"></div>
					<?=error_box("check_api_key", form_error('api_key')) ?>
				</div>
		</div>

		<div class="row mb-3">
			<label for="api_secret" class="col-md-4 col-lg-3 col-form-label">API Secret: <span class="crm-required">*</span></label>
			<div class="col-md-8 col-lg-6">
				<input type="text" name="api_secret" id="api_secret" class="form-control"  value="<?=  set_value('api_secret', $api_secret ? $api_secret:'')?>"
					onblur="crm.util.validate_input(this, 'api secret')"
				/>
				<?=info_box("info_api_secret", 'Provided while creating an API key.') ?>
				<div class="clearfix"></div>
				<?=error_box("check_api_secret", form_error('api_secret')) ?>
			</div>
	</div>
		<div class="row mb-3">
			<div class="col-md-4 col-lg-9" style="text-align:right;">
		  	<input type="submit" name="save"  value="Save" class="btn btn-primary" />
				<input type="reset" name="reset"  value="Reset" class="btn btn-secondary" />
			</div>
		</div>

	</form><!-- end of form open -->
</section>
