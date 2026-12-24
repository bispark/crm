
<script >
<?php foreach ($fleets as $fleet): ?>
  <?php $fld_name = "fleet_".$fleet; ?>
   var <?=$fld_name?>_rules = "<?=$this->config->item('setting_fleet_ranking_rules');?>";
 <?php endforeach; ?>

</script>

<div class="pagetitle"><h1>Fleet Rankings</h1></div>
<?php show_flash_message()?>

<section class="section dashboard">

	<?php echo form_open(base_url('admin/setting/fleet_ranking/'), 'class="row my-4 needs-validation" novalidate'); ?>

	 <?php foreach ($fleet_rankings as $fleet=>$ranking): ?>
     <?php $fld_name = "fleet_".$fleet; ?>
		<div class="row mb-3">
			<label for="<?=$fld_name?>" class="col-6 col-md-4  col-form-label"><?=$fleet?>:</label>
			<div class="col-4 col-md-2">
				<input type="text" name="<?=$fld_name?>" id="<?=$fld_name?>" class="form-control"  value="<?=set_value($fld_name,$ranking)?>"
				onblur= "crm.util.validate_input(this, '<?=$fld_name?>')"
				/>
				<?=info_box("info_$fld_name", '') ?>
				<div class="clearfix"></div>
				<?=error_box("check_$fld_name", form_error($fld_name)) ?>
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
