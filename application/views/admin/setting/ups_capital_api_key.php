

<script >
	var client_id_rules = "<?= $this->config->item('setting_api_key_rules');?>";
	var client_secret_rules = "<?=$this->config->item('setting_api_key_rules');?>";
	var partner_id_rules = "<?=$this->config->item('setting_api_key_rules');?>";



</script>

<div class="pagetitle">
	<h1>UPS Capital API Key</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/ups_capital_api_key/'), 'class="row my-4 needs-validation" novalidate'); ?>

	<div class="row mb-3">
		<label for="partner_id" class="col-md-4 col-lg-3 col-form-label">Partner ID: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-3">
			<input type="text" name="partner_id" id="partner_id" class="form-control"  value="<?=  set_value('partner_id', $partner_id ? $partner_id:'')?>"
				onblur="crm.util.validate_input(this, 'partner ID')"
			/>
			<?=info_box("info_partner_id", 'UPS Capital partner ID.') ?>
			<div class="clearfix"></div>
			<?=error_box("check_partner_id", form_error('partner_id')) ?>
		</div>
	</div>


			<div class="row mb-3">
				<label for="client_id" class="col-md-4 col-lg-3 col-form-label">Client ID: <span class="crm-required">*</span></label>
				<div class="col-md-8 col-lg-9">
					<input type="text" name="client_id" id="client_id" class="form-control"  value="<?= set_value('client_id', $client_id ? $client_id: '')?>"
						onblur="crm.util.validate_input(this, 'client id')"
					/>
					<?=info_box("info_client_id", 'Find this from your UPS Capital account settings.') ?>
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
					<?=info_box("info_client_secret", 'Find this from your UPS Capital account settings.') ?>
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
