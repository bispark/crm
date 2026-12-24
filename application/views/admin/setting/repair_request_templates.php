

<script >
	var repair_request_form_sender_template_id_rules = "<?= $this->config->item('setting_repair_request_form_sender_template_id_rules');?>";
	var repair_request_ups_label_sender_template_id_rules = "<?=$this->config->item('setting_repair_request_ups_label_sender_template_id_rules');?>";




</script>

<div class="pagetitle">
	<h1>Repair Request Templates</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/repair_request_templates/'), 'class="row my-4 needs-validation" novalidate'); ?>

	<div class="row mb-3">
		<label for="repair_request_form_sender_template_id" class="col-md-4 col-lg-3 col-form-label">Form sender template: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-4">
			<select name="repair_request_form_sender_template_id" id= "repair_request_form_sender_template_id"  class="form-select" aria-label="" >
				 <option  value="" <?=!$repair_request_form_sender_template_id? "selected" : ""?>></option>

							 <?php foreach ($message_templates as $message_template): ?>
										<option  value="<?=$message_template->id?>" <?=$repair_request_form_sender_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
							<?php endforeach; ?>

			</select>
			<?=info_box("info_repair_request_form_sender_template_id", '.') ?>
			<div class="clearfix"></div>
			<?=error_box("check_repair_request_form_sender_template_id", form_error('repair_request_form_sender_template_id')) ?>
		</div>
	</div>


			<div class="row mb-3">
				<label for="repair_request_ups_label_sender_template_id" class="col-md-4 col-lg-3 col-form-label">UPS label sender template: <span class="crm-required">*</span></label>
				<div class="col-md-8 col-lg-4">
					<select name="repair_request_ups_label_sender_template_id" id= "repair_request_ups_label_sender_template_id"  class="form-select" aria-label="" >
						 <option  value="" <?=!$repair_request_ups_label_sender_template_id? "selected" : ""?>></option>


									 <?php foreach ($message_templates as $message_template): ?>
												<option  value="<?=$message_template->id?>" <?=$repair_request_ups_label_sender_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
									<?php endforeach; ?>



					</select>
					<?=info_box("info_repair_request_ups_label_sender_template_id", '') ?>
					<div class="clearfix"></div>
					<?=error_box("check_repair_request_ups_label_sender_template_id", form_error('repair_request_ups_label_sender_template_id')) ?>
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
