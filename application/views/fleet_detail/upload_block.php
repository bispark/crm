<section class="section dashboard">
	<form action="<?=base_url('fleet_detail/upload/')?>" method="post" enctype="multipart/form-data">

<div class="card recent-sales  mt-3 " >
	<div class="card-body mt-3" >

	<div class="row ">
		<label for="fleet_detail_csv" class="col-md-4 col-lg-3 col-form-label">Fleet Info (CSV):<br>
		<a href="<?=site_url('fleet_detail/download_sample_csv')?>">Download sample CSV file</a></label>
		<div class="col-md-8 col-lg-9">



			<input  name="fleet_detail_csv" id="fleet_detail_csv"  type="file" accept="text/csv" />
			<?=info_box("info_fleet_detail_csv", '') ?>
			<div class="clearfix"></div>
 		 	<?=error_box("check_fleet_detail_csv", form_error('fleet_detail_csv')) ?>
 		 	<div class="clearfix"></div>
			<div class="help-block crm-field-info-text"><?=get_valid_fleet_detail_csv_instruction()?></div>
		</div>
	</div>

	<div class="row mt-3">
	 <label  class="col-7 col-md-5  col-form-label"></label>
	 <div class="col-5 col-md-5 ">
		 <button type="submit" class="btn btn-primary">Upload</button>
	 </div>
	</div>

</div> <!-- end of card body -->
</div> <!-- end of card -->


	</form><!-- end of form open -->
</section>
