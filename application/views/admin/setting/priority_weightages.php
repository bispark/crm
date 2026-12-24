
<script >
  var weightage_order_time_received_rules = "<?= $this->config->item('setting_weightage_order_time_received_rules'); ?>";
	var weightage_service_type_rules = "<?= $this->config->item('setting_weightage_service_type_rules'); ?>";
	var weightage_sales_note_time_rules = "<?= $this->config->item('setting_weightage_sales_note_time_rules'); ?>";
</script>

<div class="pagetitle"><h1>Priority Weightages</h1></div>
<?php show_flash_message()?>
<?php show_errors($errors)?>

<section class="section dashboard">
  <p class="mb-2 mt-4 text-muted">Weightage are in percentage. </p>
	<?php echo form_open(base_url('admin/setting/priority_weightages/'), 'class="row my-4 needs-validation" novalidate'); ?>


		<div class="row mb-3">
			<label for="weightage_order_time_received" class="col-6 col-md-4  col-form-label">Weightage (A) ~ Order Date/Time Received:</label>
			<div class="col-4 col-md-2">
				<input type="text" name="weightage_order_time_received" id="weightage_order_time_received" class="form-control"  value="<?=set_value('weightage_order_time_received', $weightage_order_time_received)?>"
				onblur= "crm.util.validate_input(this, 'weightage order time received')"
				/>
				<?=info_box("info_weightage_order_time_received", 'in percentage') ?>
				<div class="clearfix"></div>
				<?=error_box("check_weightage_order_time_received", form_error('weightage_order_time_received')) ?>
				<div class="clearfix"></div>
			</div>
		</div>

    <div class="row mb-3">
			<label for="weightage_service_type" class="col-6 col-md-4  col-form-label">Weightage (B) ~ Repair/Warrenty:</label>
			<div class="col-4 col-md-2">
				<input type="text" name="weightage_service_type" id="weightage_service_type" class="form-control"  value="<?=set_value('weightage_service_type', $weightage_service_type)?>"
				onblur= "crm.util.validate_input(this, 'weightage reapir/warranty')"
				/>
				<?=info_box("info_weightage_service_type", 'in percentage') ?>
				<div class="clearfix"></div>
				<?=error_box("check_weightage_service_type", form_error('weightage_service_type')) ?>
				<div class="clearfix"></div>
			</div>
		</div>

    <div class="row mb-3">
      <label for=" weightage_sales_note_time" class="col-6 col-md-4  col-form-label">Weightage (C) ~ Last Sales Notes Date/Time:</label>
      <div class="col-4 col-md-2">
        <input type="text" name="weightage_sales_note_time" id="weightage_sales_note_time" class="form-control"  value="<?=set_value(' weightage_sales_note_time', $weightage_sales_note_time)?>"
        onblur= "crm.util.validate_input(this, 'weightage sales note time')"
        />
        <?=info_box("info_weightage_sales_note_time", 'in percentage') ?>
        <div class="clearfix"></div>
        <?=error_box("check_weightage_sales_note_time", form_error('weightage_sales_note_time')) ?>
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
