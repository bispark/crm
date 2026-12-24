

<script >
	var delivery_confirmation_template_id_rules = "<?= $this->config->item('setting_delivery_confirmation_template_id_rules');?>";




</script>

<div class="pagetitle">
	<h1>Delivery Confirmation Template</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/delivery_confirmation_template/'), 'class="row my-4 needs-validation" novalidate'); ?>

	<div class="row mb-3">
		<label for="delivery_confirmation_template_id" class="col-md-4 col-lg-3 col-form-label">Delivery confirmation template: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-4">
			<select name="delivery_confirmation_template_id" id= "delivery_confirmation_template_id"  class="form-select" aria-label="" >
				 <option  value="" <?=!$delivery_confirmation_template_id? "selected" : ""?>></option>

							 <?php foreach ($message_templates as $message_template): ?>
										<option  value="<?=$message_template->id?>" <?=$delivery_confirmation_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
							<?php endforeach; ?>

			</select>
			<?=info_box("info_delivery_confirmation_template_id", '') ?>

			<div class="clearfix"></div>
			<?=error_box("check_delivery_confirmation_template_id", form_error('delivery_confirmation_template_id')) ?>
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
