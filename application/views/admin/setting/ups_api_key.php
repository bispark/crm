

<script >
	var client_id_rules = "<?= $this->config->item('setting_api_key_rules');?>";
	var client_secret_rules = "<?=$this->config->item('setting_api_key_rules');?>";
	var account_number_rules = "<?=$this->config->item('setting_api_key_rules');?>";



</script>

<div class="pagetitle">
	<h1>UPS API Key</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/ups_api_key/'), 'class="row my-4 needs-validation" novalidate'); ?>

	<div class="row mb-3">
		<label for="account_number" class="col-md-4 col-lg-3 col-form-label">Account Number: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-3">
			<input type="text" name="account_number" id="account_number" class="form-control"  value="<?=  set_value('account_number', $account_number ? $account_number:'')?>"
				onblur="crm.util.validate_input(this, 'account number')"
			/>
			<?=info_box("info_account_number", 'UPS account number.') ?>
			<div class="clearfix"></div>
			<?=error_box("check_account_number", form_error('account_number')) ?>
		</div>
	</div>


			<div class="row mb-3">
				<label for="client_id" class="col-md-4 col-lg-3 col-form-label">Client ID: <span class="crm-required">*</span></label>
				<div class="col-md-8 col-lg-9">
					<input type="text" name="client_id" id="client_id" class="form-control"  value="<?= set_value('client_id', $client_id ? $client_id: '')?>"
						onblur="crm.util.validate_input(this, 'client id')"
					/>
					<?=info_box("info_client_id", 'Find this from your UPS account settings.') ?>
					<div class="clearfix"></div>
					<?=error_box("check_client_id", form_error('client_id')) ?>
				</div>
		</div>

			<div class="row mb-3">
				<label for="client_secret" class="col-md-4 col-lg-3 col-form-label">Client Secret: <span class="crm-required">*</span></label>
				<div class="col-md-8 col-lg-9">
					<input type="text" name="client_secret" id="client_secret" class="form-control"  value="<?=  set_value('client_secret', $client_secret ? $client_secret: '')?>"
						onblur="crm.util.validate_input(this, 'client secrect')"
					/>
					<?=info_box("info_client_secret", 'Find this from your UPS account settings.') ?>
					<div class="clearfix"></div>
					<?=error_box("check_client_secret", form_error('client_secret')) ?>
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
