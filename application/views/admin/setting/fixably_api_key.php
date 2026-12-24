

<script >
	var api_key_rules = "<?= $this->config->item('setting_api_key_rules');?>";

</script>

<div class="pagetitle">
	<h1>Fixably API Key</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/fixably_api_key/'), 'class="row my-4 needs-validation" novalidate'); ?>

			<div class="row mb-3">
				<label for="api_domain" class="col-md-4 col-lg-3 col-form-label">Domain: </label>
				<div class="col-md-8 col-lg-6">
					 <?=$api_domain?>
					<?=info_box("info_api_domain", '') ?>
					<div class="clearfix"></div>
					<?=error_box("check_api_domain", form_error('api_domain')) ?>
				</div>
			</div>

			<div class="row mb-3">
				<label for="api_key" class="col-md-4 col-lg-3 col-form-label">Key: <span class="crm-required">*</span></label>
				<div class="col-md-8 col-lg-6">
					<input type="text" name="api_key" id="api_key" class="form-control"  value="<?=  set_value('api_key', $api_key ? $api_key: '')?>"
						onblur="crm.util.validate_input(this, 'api key')"
					/>
					<?=info_box("info_api_key", 'Find this from your Fixably account settings.') ?>
					<div class="clearfix"></div>
					<?=error_box("check_api_key", form_error('api_key')) ?>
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
