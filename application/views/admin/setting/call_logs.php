
<script >
  var call_logs_highlight_tags_rules = "<?= $this->config->item('setting_call_logs_highlight_tags'); ?>";

</script>

<div class="pagetitle"><h1>Call Logs ~ Highlight Tags</h1></div>
<?php show_flash_message()?>

<section class="section dashboard">
  <?php echo form_open(base_url('admin/setting/call_logs/'), 'class="row my-4 needs-validation" novalidate'); ?>
		<div class="row mb-3">
			<label for="call_logs_highlight_tags_positive" class="col-6 col-md-4  col-form-label">Positive:</label>
			<div class="col-12 col-md-8">
				<input type="text" name="call_logs_highlight_tags_positive" id="call_logs_highlight_tags_positive" class="form-control"  value="<?=set_value('call_logs_highlight_tags_positive', $call_logs_highlight_tags_positive)?>"
				onblur= "crm.util.validate_input(this, 'call logs highlight tags (positive)')"
				/>
				<?=info_box("info_call_logs_highlight_tags_positive", 'Highlight call logs having these tags. Use commas to separate multiple tags.') ?>
				<div class="clearfix"></div>
				<?=error_box("check_call_logs_highlight_tags_positive", form_error('call_logs_highlight_tags_positive')) ?>
				<div class="clearfix"></div>
			</div>
		</div>

    <div class="row mb-3">
      <label for="call_logs_highlight_tags_negative" class="col-6 col-md-4  col-form-label">Negative:</label>
      <div class="col-12 col-md-8">
        <input type="text" name="call_logs_highlight_tags_negative" id="call_logs_highlight_tags_negative" class="form-control"  value="<?=set_value('call_logs_highlight_tags_negative', $call_logs_highlight_tags_negative)?>"
        onblur= "crm.util.validate_input(this, 'call logs highlight tags (negative)')"
        />
        <?=info_box("info_call_logs_highlight_tags_negative", 'Highlight call logs having these tags. Use commas to separate multiple tags.') ?>
        <div class="clearfix"></div>
        <?=error_box("check_call_logs_highlight_tags_negative", form_error('call_logs_highlight_tags_negative')) ?>
        <div class="clearfix"></div>
      </div>
    </div>


		<div class="row mt-5">
		 <label  class="col-7 col-md-4  col-form-label"></label>
		 <div class="col-5 col-md-8 ">
			 <button type="submit" class="btn btn-primary">Save</button>
		 </div>
		</div>

	</form><!-- end of form open -->
</section>
