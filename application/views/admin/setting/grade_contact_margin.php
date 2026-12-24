
<script >
  var PLATINUM_rules = "<?= $this->config->item('setting_contact_date_margin_rules'); ?>";
	var GOLD_rules = "<?= $this->config->item('setting_contact_date_margin_rules'); ?>";
	var SILVER_rules = "<?= $this->config->item('setting_contact_date_margin_rules'); ?>";
	var COPPER_rules = "<?= $this->config->item('setting_contact_date_margin_rules'); ?>";
	var BRONZE_rules = "<?= $this->config->item('setting_contact_date_margin_rules'); ?>";
</script>

<div class="pagetitle"><h1>Contact Date Margins</h1></div>
<?php show_flash_message()?>

<section class="section dashboard">
  <p class="mb-2 mt-4 text-muted">Values are in days. </p>
	<?php echo form_open(base_url('admin/setting/grade_contact_margin/'), 'class="row my-4 needs-validation" novalidate'); ?>

	 <?php foreach (Settings::GRADE_CONTACT_MARGINS as $grade=>$default_margin): ?>
		<div class="row mb-3">
			<label for="<?=$grade?>" class="col-6 col-md-4  col-form-label"><?=$grade?>:</label>
			<div class="col-4 col-md-2">
				<input type="<?=$grade?>" name="<?=$grade?>" id="<?=$grade?>" class="form-control"  value="<?=set_value($grade, $grade_margins ? $grade_margins[$grade] : $default_margin)?>"
				onblur= "crm.util.validate_input(this, '<?=$grade?>')"
				/>
				<?=info_box("info_$grade", '') ?>
				<div class="clearfix"></div>
				<?=error_box("check_$grade", form_error($grade)) ?>
				<div class="clearfix"></div>
			</div>
		</div>
	<?php endforeach; ?>

		<div class="row mt-5">
		 <label  class="col-7 col-md-5  col-form-label"></label>
		 <div class="col-5 col-md-5 ">
			 <button type="submit" class="btn btn-primary">Save</button>
		 </div>
		</div>

	</form><!-- end of form open -->
</section>
