
<div class="container">

	<div class="col-lg-12 col-md-12 d-flex flex-column align-items-left ps-5">

		<?=$_header_block ?>

		<div class=" mt-4 mb-4 d-flex justify-content-between align-items-center">

			<div class="pagetitle my-4">
				<h1>Something failed</h1>
			</div>

		</div>




		<?php $flash_the_message = false; show_flash_message($flash_the_message);?>


	</div> <!--end of col-12 -->


</div> <!-- end of container inside -->

<?=$_footer_block ?>
