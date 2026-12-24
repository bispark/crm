

<script >
	var api_key_rules = "<?= $this->config->item('setting_api_key_rules');?>";
	var api_enabled_rules = "trim";




</script>

<div class="pagetitle">
	<h1>Worksheet API Key</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/worksheet_api_key/'), 'class="row my-4 needs-validation" novalidate'); ?>



	<div class="row mb-3">
		<label for="api_key" class="col-md-4 col-lg-3 col-form-label">API Key: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-3">
			<input type="text" name="api_key" id="api_key" class="form-control"  value="<?=  set_value('api_key', $api_key ? $api_key:'')?>"
				onblur="crm.util.validate_input(this, 'API key')"
			/>
			<?=info_box("info_api_key", '') ?>
			<div class="clearfix"></div>
			<?=error_box("check_api_key", form_error('api_key')) ?>
		</div>
	</div>

	<div  class="row mb-3 mt-3" >
		<label for="api_enabled" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
		<div class="col-md-12 col-lg-6">
			<input  type="checkbox" name="api_enabled" id="api_enabled"   value="1" <?= $api_enabled == VALUE_YES?  'checked' : ''?>  /> Allow Worksheet API

			<?=info_box("info_api_enabled", 'Select to allow worksheet access.') ?>
			<div class="clearfix"></div>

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
