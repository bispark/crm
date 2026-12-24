<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Call Backs</h1>
		<?=$customer_enquiry_tab?>
	</div>

	<button type="button" class="btn btn-primary edit_customer_or_enquiry_callback_note_btn" data-id="">+ New Note</button>

</div>

<section class="section ">

        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
						<div class="row mb-3">
							<div class="col-sm-4 ">
								<div class="form-check mt-4 ">
									 <input class="form-check-input toggle_callback_settings" type="checkbox" id="show_callback_required" value="<?=$callback_required_setting_key?>"  <?=$show_callback_required == VALUE_YES ? 'checked': ''?> >
									 <label class="form-check-label" for="show_callback_required">
										 Call back required.
									 </label>
								 </div>
							</div>

              <div class="col-sm-4 ">
								<div class="form-check mt-4 ">
									 <input class="form-check-input toggle_callback_settings" type="checkbox" id="show_callback_completed" value="<?=$callback_completed_setting_key?>"  <?=$show_callback_completed == VALUE_YES ? 'checked': ''?> >
									 <label class="form-check-label" for="show_callback_completed">
										 Call back completed.
									 </label>
								 </div>
							</div>


						</div> <!--end of row -->
					</div> <!-- end o card body-->
				</div> <!-- end o card-->
</section>

<?php show_flash_message()?>
