

<div class="pagetitle">
	<h1>Import Marketing Leads</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('marketing_lead')?>">Marketing Leads</a></li>
			<li class="breadcrumb-item active">Import Marketing Leads</li>
		</ol>
	</nav>
</div>

<?php show_flash_message()?>
<?php  if(isset($errors) && !empty($errors)): ?>
	<?php show_errors($errors)?>
<?php endif; ?>

<section class="section dashboard">
	<form action="<?=base_url('marketing_lead/upload/')?>" method="post" enctype="multipart/form-data">

<div class="card recent-sales  mt-3 " >
	<div class="card-body mt-3" >

	<div class="row ">
		<label for="marketing_lead_csv" class="col-md-4 col-lg-3 col-form-label">Marketing Leads (CSV):<br>
		<a href="<?=site_url('marketing_lead/download_sample_csv')?>">Download sample CSV file</a></label>
		<div class="col-md-8 col-lg-9">



			<input  name="marketing_lead_csv" id="marketing_lead_csv"  type="file" accept="text/csv" />
			<?=info_box("info_marketing_lead_csv", '') ?>
			<div class="clearfix"></div>
 		 	<?=error_box("check_marketing_lead_csv", form_error('marketing_lead_csv')) ?>
 		 	<div class="clearfix"></div>
			<div class="help-block crm-field-info-text"><?=get_valid_marketing_lead_csv_instruction()?></div>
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

<?=$import_logs_block ?>
