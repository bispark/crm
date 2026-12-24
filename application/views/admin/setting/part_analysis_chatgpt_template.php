

<script >
	var service_type_primary_part_analysis_chatgpt_template_id_rules = "<?= $this->config->item('setting_part_analysis_chatgpt_template_id_rules');?>";
	var service_type_secondary_part_analysis_chatgpt_template_id_rules = "<?= $this->config->item('setting_part_analysis_chatgpt_template_id_rules');?>";

  var overall_primary_part_analysis_chatgpt_template_id_rules = "<?= $this->config->item('setting_part_analysis_chatgpt_template_id_rules');?>";
	var overall_secondary_part_analysis_chatgpt_template_id_rules = "<?= $this->config->item('setting_part_analysis_chatgpt_template_id_rules');?>";

</script>

<div class="pagetitle">
	<h1>Part Analysis ChatGPT Template</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/part_analysis_chatgpt_template/'), 'class="row my-4 needs-validation" novalidate'); ?>

	<div class="row mb-3">
		<label for="service_type_primary_part_analysis_chatgpt_template_id" class="col-md-4 col-lg-3 col-form-label">Service Type Primary Part Analysis Template: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-4">
			<select name="service_type_primary_part_analysis_chatgpt_template_id" id= "service_type_primary_part_analysis_chatgpt_template_id"  class="form-select" aria-label="" >
				 <option  value="" <?=!$service_type_primary_part_analysis_chatgpt_template_id? "selected" : ""?>></option>

							 <?php foreach ($chatgpt_prompt_templates as $prompt_template): ?>
										<option  value="<?=$prompt_template->id?>" <?=$service_type_primary_part_analysis_chatgpt_template_id == $prompt_template->id ? "selected" : ""?>><?=ucwords_null($prompt_template->name)?></option>
							<?php endforeach; ?>

			</select>
			<?=info_box("info_service_type_primary_part_analysis_chatgpt_template_id", '') ?>

			<div class="clearfix"></div>
			<?=error_box("check_service_type_primary_part_analysis_chatgpt_template_id", form_error('service_type_primary_part_analysis_chatgpt_template_id')) ?>
		</div>
	</div>

	<div class="row mb-3">
		<label for="service_type_secondary_part_analysis_chatgpt_template_id" class="col-md-4 col-lg-3 col-form-label">Service Type Secondary Part Analysis Template: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-4">
			<select name="service_type_secondary_part_analysis_chatgpt_template_id" id= "service_type_secondary_part_analysis_chatgpt_template_id"  class="form-select" aria-label="" >
				 <option  value="" <?=!$service_type_secondary_part_analysis_chatgpt_template_id? "selected" : ""?>></option>

							 <?php foreach ($chatgpt_prompt_templates as $prompt_template): ?>
										<option  value="<?=$prompt_template->id?>" <?=$service_type_secondary_part_analysis_chatgpt_template_id == $prompt_template->id ? "selected" : ""?>><?=ucwords_null($prompt_template->name)?></option>
							<?php endforeach; ?>

			</select>
			<?=info_box("info_service_type_secondary_part_analysis_chatgpt_template_id", '') ?>

			<div class="clearfix"></div>
			<?=error_box("check_service_type_secondary_part_analysis_chatgpt_template_id", form_error('service_type_secondary_part_analysis_chatgpt_template_id')) ?>
		</div>
	</div>

	<div class="row mb-3">
		<label for="overall_primary_part_analysis_chatgpt_template_id" class="col-md-4 col-lg-3 col-form-label">Overall Primary Part Analysis Template: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-4">
			<select name="overall_primary_part_analysis_chatgpt_template_id" id= "overall_primary_part_analysis_chatgpt_template_id"  class="form-select" aria-label="" >
				 <option  value="" <?=!$overall_primary_part_analysis_chatgpt_template_id? "selected" : ""?>></option>

							 <?php foreach ($chatgpt_prompt_templates as $prompt_template): ?>
										<option  value="<?=$prompt_template->id?>" <?=$overall_primary_part_analysis_chatgpt_template_id == $prompt_template->id ? "selected" : ""?>><?=ucwords_null($prompt_template->name)?></option>
							<?php endforeach; ?>

			</select>
			<?=info_box("info_overall_primary_part_analysis_chatgpt_template_id", '') ?>

			<div class="clearfix"></div>
			<?=error_box("check_overall_primary_part_analysis_chatgpt_template_id", form_error('overall_primary_part_analysis_chatgpt_template_id')) ?>
		</div>
	</div>


	<div class="row mb-3">
		<label for="overall_secondary_part_analysis_chatgpt_template_id" class="col-md-4 col-lg-3 col-form-label">Overall Secondary Part Analysis Template: <span class="crm-required">*</span></label>
		<div class="col-md-8 col-lg-4">
			<select name="overall_secondary_part_analysis_chatgpt_template_id" id= "overall_secondary_part_analysis_chatgpt_template_id"  class="form-select" aria-label="" >
				 <option  value="" <?=!$overall_secondary_part_analysis_chatgpt_template_id? "selected" : ""?>></option>

							 <?php foreach ($chatgpt_prompt_templates as $prompt_template): ?>
										<option  value="<?=$prompt_template->id?>" <?=$overall_secondary_part_analysis_chatgpt_template_id == $prompt_template->id ? "selected" : ""?>><?=ucwords_null($prompt_template->name)?></option>
							<?php endforeach; ?>

			</select>
			<?=info_box("info_overall_secondary_part_analysis_chatgpt_template_id", '') ?>

			<div class="clearfix"></div>
			<?=error_box("check_overall_secondary_part_analysis_chatgpt_template_id", form_error('overall_secondary_part_analysis_chatgpt_template_id')) ?>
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
