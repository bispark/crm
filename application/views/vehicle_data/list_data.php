
<div class="pagetitle">
	<h1>Vehicle Data</h1>
	<img style="width:140px;"  src="<?=IMAGE_URL.'reg-lookup.png' ?>">
</div>

<?=$search_block ?>
<?php if (get_is_non_engineer()): ?>
<section class="section ">

        <div class="card mt-4" >
          <div class="card-body">
						<h5 class="card-title" >Followup</h5>


						<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
	            <div id="dlg">
								<?=$reg_followup_dlg ?>
							</div> <!--end of reg_followup_dlg -->
						</form>
          </div> <!-- end of card body -->
        </div> <!-- end of card -->


</section>
<?php endif; ?>

<?php show_flash_message()?>
<?php show_errors($errors)?>

<section class="section dashboard " id="vehicle_data">

		<div class="row">

			<!-- Left side columns -->
			<div class="col-lg-12">
			<?=$data_block?>

		  </div> <!-- End Left side columns -->



		</div>
	</section>
