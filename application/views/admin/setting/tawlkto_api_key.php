

<script >
	var webhook_secret_rules = "<?= $this->config->item('setting_api_key_rules');?>";

</script>

<div class="pagetitle">
	<h1>Tawlkto API Key</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/tawlkto_api_key/'), 'class="row my-4 needs-validation" novalidate'); ?>



			<div class="row mb-3">
				<label for="webhook_secret" class="col-md-4 col-lg-3 col-form-label">Webhook Secret: <span class="crm-required">*</span></label>
				<div class="col-md-8 col-lg-6">
					<input type="text" name="webhook_secret" id="webhook_secret" class="form-control"  value="<?=  set_value('webhook_secret', $webhook_secret ? $webhook_secret: '')?>"
						onblur="crm.util.validate_input(this, 'webhook secret')"
					/>
					<?=info_box("info_webhook_secret", 'Find this from your Tawlkto webhook settings.') ?>
					<div class="clearfix"></div>
					<?=error_box("check_webhook_secret", form_error('webhook_secret')) ?>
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
