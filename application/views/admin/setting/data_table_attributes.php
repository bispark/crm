
<script >
  var table_rows_per_page_rules = "<?= $this->config->item('setting_data_table_rows_per_page'); ?>";

</script>

<div class="pagetitle"><h1>Data Table Attributes</h1></div>
<?php show_flash_message()?>

<section class="section dashboard">
  <?php echo form_open(base_url('admin/setting/data_table_attributes/'), 'class="row my-4 needs-validation" novalidate'); ?>
		<div class="row mb-3">
			<label for="table_rows_per_page" class="col-6 col-md-4  col-form-label">Table Rows per Page:</label>
			<div class="col-4 col-md-2">
				<input type="table_rows_per_page" name="table_rows_per_page" id="table_rows_per_page" class="form-control"  value="<?=set_value('table_rows_per_page', $table_rows_per_page)?>"
				onblur= "crm.util.validate_input(this, 'table rows/page')"
				/>
				<?=info_box("info_table_rows_per_page", '') ?>
				<div class="clearfix"></div>
				<?=error_box("check_table_rows_per_page", form_error('table_rows_per_page')) ?>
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
