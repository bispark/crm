

			<section class="section dashboard mt-4 mb-5">
				<div class=" d-flex justify-content-between  align-items-center">
					<h5 class="card-title text-nowrap" > Import Enquirires </h5>
				</div>

			<form name="" action="<?=base_url('admin/setting/import/')?>" method="post" enctype="multipart/form-data">

				<input type="hidden" name="form_name" value="enquiry_import_form" />

			<div class="row mb-3">
				<label for="enquiry_csv" class="col-md-4 col-lg-3 col-form-label">Contact Form Submissions (CSV):<br>

				<a href="<?=site_url('admin/setting/download_enquiries_sample_csv')?>">Download sample CSV file</a></label>
				<div class="col-md-8 col-lg-9">



					<input  name="enquiry_csv" id="enquiry_csv"  type="file" accept="text/csv" />
					<?=info_box("info_enquiry_csv", '') ?>
					<div class="clearfix"></div>
		 		 	<?=error_box("check_enquiry_csv", form_error('enquiry_csv')) ?>
		 		 	<div class="clearfix"></div>
					<div class="help-block crm-field-info-text"><?=get_valid_enquiry_csv_instruction()?></div>
				</div>
			</div>

			<div class="row mt-5">
			 <label  class="col-7 col-md-5  col-form-label"></label>
			 <div class="col-5 col-md-5 ">
				 <button type="submit" class="btn btn-primary">Import Enquiries</button>
			 </div>

			</div>


			</form><!-- end of form open -->
		</section>
