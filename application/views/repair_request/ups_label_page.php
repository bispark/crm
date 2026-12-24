<div class="container">

	<div class="col-lg-12 col-md-12 d-flex flex-column align-items-left ps-5">

		<?=$_header_block ?>

		<div class="  mb-4 d-flex justify-content-between align-items-center">

			<div class="pagetitle my-4">
				<h1>Repair Request Form</h1>
			</div>

		</div>





		<?php show_errors($errors)?>
		<?php show_flash_message();?>

		<div class="card mb-3 ">

			<div class="card-body">
				<h5 class="card-title">Download UPS Label</h5>

				<p class="card-text">
					Thanks for Choosing CV Electronics Ltd.
					<?php if($internal_reference): ?>
					We have arranged to collect your parcel on the <span class="fw-bold"><?=$internal_reference?></span>.
				<?php endif; ?>
					<br>
					You can access your UPS label below.
				</p>
				<?php /*
				<a href="<?=site_url('repair_request/download_ups_label/'.$tracking_number.'/customer')?>" class="btn btn-outline-primary">Download UPS Label</a>
				*/ ?>
				<a href="<?=site_url('repair_request/download_ups_label/'.$tracking_number.'/customer')?>" type="button" class="btn btn-outline-primary d-inline-flex align-items-center">
				  <img src="<?=IMAGE_URL?>ups-icon-128x128.png" alt="ups" width="64" height="64" class="me-2">
				  Download UPS Label
				</a>
       <p class="card-text mt-2"> Please print the label and secure it to your parcel. </p>
		 </div>

		</div> <!-- end of card -->

		<?=$insurance_options_block?>

		<div class="card">

			<div class="card-body">
				<p class="card-text mt-3">
					<span class="h5 fw-bold">
					Thanks again. We'll be in touch as soon as your parcel arrives.
					<br>In the meantime, you can track your order through our online portal -
				</span>

 				 <a href="https://cvelectronics.repairportal.com/" target="_blank"> Repair Portal <i  class="bi bi-arrow-up-right-square"></i> </a>
	  	 </p>
			</div> <!-- end of card body-->

	 </div> <!-- end of card -->


	</div> <!--end of col-12 -->


</div> <!-- end of container inside -->


<?=$_footer_block ?>
