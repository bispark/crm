

<script >
	var auto_lapsed_schedule_interval_rules = "<?= $this->config->item('setting_auto_lapsed_schedule_interval_rules');?>";

</script>

<div class="pagetitle">
	<h1>Auto Lapsed Schedule</h1>
</div>

<?php show_flash_message()?>

<section class="section dashboard">
	<?php echo form_open(base_url('admin/setting/auto_lapsed_schedule_interval/'), 'class="row my-4 needs-validation" novalidate'); ?>


			<div class="row mb-3">
				<label for="auto_lapsed_schedule_interval" class="col-md-4 col-lg-3 col-form-label">Time Interval Between Email Flow Messages (in Days): <span class="crm-required">*</span></label>
				<div class="col-md-4 col-lg-2">
					<input type="text" name="auto_lapsed_schedule_interval" id="auto_lapsed_schedule_interval" class="form-control"  value="<?= $auto_lapsed_schedule_interval ? $auto_lapsed_schedule_interval: set_value('auto_lapsed_schedule_interval')?>"
						onblur="crm.util.validate_input(this, 'schedule interval')"
					/>
					<?=info_box("info_auto_lapsed_schedule_interval", 'Number of days between consecutive email flow messages.') ?>
					<div class="clearfix"></div>
					<?=error_box("check_auto_lapsed_schedule_interval", form_error('auto_lapsed_schedule_interval')) ?>
				</div>
		</div>
		<div class="row mb-3">
			<div class="col-md-4 col-lg-5" style="text-align:right;">
		  	<input type="submit" name="save"  value="Save" class="btn btn-primary" />
				<input type="reset" name="reset"  value="Reset" class="btn btn-secondary" />
			</div>
		</div>

	</form><!-- end of form open -->
</section>
