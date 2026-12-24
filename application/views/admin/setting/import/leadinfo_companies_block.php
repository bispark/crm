

<section class="section dashboard mt-4 mb-5">

	<div class=" d-flex justify-content-between  align-items-center">
		<h5 class="card-title text-nowrap" > Import Leadinfo Companies</h5>
	</div>

	<form action="<?=base_url('admin/setting/import/')?>" method="post" enctype="multipart/form-data">
		<input type="hidden" name="form_name" value="leadinfo_companies_import_form" />

	<div class="row mb-3">
		<label for="leadinfo_csv_companies" class="col-md-4 col-lg-3 col-form-label">Leadinfo exported file (CSV):<br>

		<a href="<?=site_url('admin/setting/download_leadinfo_companies_csv')?>">Download Leadinfo companies CSV file</a></label>
		<div class="col-md-8 col-lg-9">



			<input  name="leadinfo_csv_companies" id="leadinfo_csv_companies"  type="file" accept="text/csv" />
			<?=info_box("info_leadinfo_csv_companies", '') ?>
			<div class="clearfix"></div>
 		 	<?=error_box("check_leadinfo_csv_companies", form_error('leadinfo_csv_companies')) ?>
 		 	<div class="clearfix"></div>
			<div class="help-block crm-field-info-text"><?=get_valid_leadinfo_csv_instruction()?></div>
		</div>
	</div>

	<div class="row mt-5">
	 <label  class="col-7 col-md-5  col-form-label"></label>
	 <div class="col-5 col-md-5 ">
		 <button type="submit" class="btn btn-primary">Import Leadinfo Companies</button>
	 </div>
	</div>


	</form><!-- end of form open -->
</section>
