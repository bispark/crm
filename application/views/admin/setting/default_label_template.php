
<script >
  var default_label_template_product_name_rules = "<?= $this->config->item('setting_default_label_template_product_name'); ?>";
  var default_label_template_qrcode_path_rules = "<?= $this->config->item('setting_default_label_template_qrcode_path'); ?>";
</script>

<div class="pagetitle"><h1>Default Label Template</h1></div>
<?php show_flash_message()?>

<section class="section dashboard">
  <?php echo form_open(base_url('admin/setting/default_label_template/'), 'class="row my-4 needs-validation" novalidate'); ?>
		<div class="row mb-3">
			<label for="default_label_template_product_name" class="col-6 col-md-4  col-form-label">Default Product Name: <span class="crm-required">*</span></label>
			<div class="col-12 col-md-6">
				<input type="default_label_template_product_name" name="default_label_template_product_name" id="default_label_template_product_name" class="form-control"  value="<?=set_value('default_label_template_product_name', $default_label_template_product_name)?>"
				onblur= "crm.util.validate_input(this, 'default product name')"
				/>
				<?=info_box("info_default_label_template_product_name", '') ?>
				<div class="clearfix"></div>
				<?=error_box("check_default_label_template_product_name", form_error('default_label_template_product_name')) ?>
				<div class="clearfix"></div>
			</div>
		</div>

    <div class="row mb-3">
			<label for="default_label_template_qrcode_path" class="col-6 col-md-4  col-form-label">Default QR Code Path: <span class="crm-required">*</span></label>
			<div class="col-12 col-md-6">
				<input type="default_label_template_qrcode_path" name="default_label_template_qrcode_path" id="default_label_template_qrcode_path" class="form-control"  value="<?=set_value('default_label_template_qrcode_path', $default_label_template_qrcode_path)?>"
				onblur= "crm.util.validate_input(this, 'default qrcode path')"
				/>
				<?=info_box("info_default_label_template_qrcode_path", '') ?>
				<div class="clearfix"></div>
				<?=error_box("check_default_label_template_qrcode_path", form_error('default_label_template_qrcode_path')) ?>
				<div class="clearfix"></div>
			</div>
		</div>


		<div class="row mt-5">
		 <label  class="col-7 col-md-5  col-form-label"></label>
		 <div class="col-5 col-md-5 ">
			 <button type="submit" class="btn btn-primary">Save</button>
		 </div>
		</div>

	</form><!-- end of form open -->
</section>
