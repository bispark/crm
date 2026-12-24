<div class="container">

	<div class="col-lg-12 col-md-12 d-flex flex-column align-items-left ">

		<?=$header_block ?>

		<div class=" ms-4 mt-4 mb-4 d-flex justify-content-between align-items-center">

			<div class="pagetitle my-4">
				<h1>
				Delivery Details
				</h1>
			</div>



		</div>


		<?php show_errors($errors)?>

		<?php if($tracking): ?>
			<?=$tracking_status_block?>
		<?php endif; ?>

		<ul >

	 <?php if($description): ?>
			<li class="list-group-item d-flex justify-content-between align-items-center">
				<span><?=$description?></span>
				<span ></span>
			</li>
		<?php endif; ?>

		<?php if($reason_description): ?>
	 		<li class="list-group-item d-flex justify-content-between align-items-center">
	 			<span><?=$reason_description?></span>
	 			<span ></span>
	 		</li>
	 	<?php endif; ?>

		<?php if($action_description): ?>
	 		<li class="list-group-item d-flex justify-content-between align-items-center">
	 			<span><?=$action_description?></span>
	 			<span ></span>
	 		</li>
	 	<?php endif; ?>



	</ul><!-- End Default List group -->



	<?=$parts_block?>

	<?=$footer_block?>

	</div> <!--end of col-12 -->


</div> <!-- end of container inside -->
