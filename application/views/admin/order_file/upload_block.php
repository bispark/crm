<style>
#drop_zone {
  border: 2px dashed #ccc;
  border-radius: 8px;
  padding: 40px;
  text-align: center;
  background-color: #f9f9f9;
  cursor: pointer;
  transition: background-color 0.2s, border-color 0.2s;
}

/* Highlight style when a file is dragged over the zone */
#drop_zone.active {
  border-color: #007bff;
  background-color: #e6f2ff;
}


</style>

<section class="section dashboard">
	<form id="upload_form" action="<?=base_url('admin/order_file/upload/')?>" method="post" enctype="multipart/form-data">

<div class="card recent-sales  mt-3 " >
	<div class="card-body mt-3" >

	<div class="row ">

		<div class="col-md-12 col-lg-12" id="drop_zone">
      Drop files here or &nbsp;&nbsp;
			<input multiple type="file" name="order_files[]" id="file_input" accept="<?=@implode(",",$this->config->item('order_file_allowed_types'))?>">

			<?=info_box("info_order_files", '') ?>
			<div class="clearfix"></div>
 		 	<?=error_box("check_order_files", form_error('order_files[]')) ?>
 		 	<div class="clearfix"></div>
			<div class="help-block crm-field-info-text"><?=get_valid_order_file_instruction()?></div>
		</div>
	</div>



	<div class="row mt-3">
		<label class="col-md-4 col-lg-3 col-form-label"></label>
	 <div class="col-md-8 col-lg-9">
		 You can also upload via email: <span class="fw-bold">files@cvelectronics.info</span>
     <a href="#"  class="copy_btn mb-2" onclick="  navigator.clipboard.writeText('files@cvelectronics.info')">
 			<i style=" " class="bi bi-clipboard"></i>
 		</a>

      <button id="refresh_order_uploads" class="btn "  > <i class="bi bi-arrow-counterclockwise"></i></button>
	 </div>
	</div>

</div> <!-- end of card body -->
</div> <!-- end of card -->


	</form><!-- end of form open -->
</section>
