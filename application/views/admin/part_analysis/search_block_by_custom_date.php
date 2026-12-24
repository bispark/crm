


<section class="section ">

        <div class="card ">
          <div class="card-body">

						<form action="<?=site_url('admin/part_analysis/by_custom_date/'.$analysis_type)?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						   <div class="row  mt-4 mb-2">

    							<div class="col-lg-3 col-12  d-flex align-items-center">

    								<input type="text" name="search_text" placeholder="Search by <?=$analysis_type == "by_master_part"? 'master part number':'group name'?>" class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>

    						    <?php if($search_text) :?>
    						      <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
    						    <?php endif;?>
    						 </div>




                  <div class="col-lg-9 col-12  d-flex justify-content-start">

                    <label for="date_from_dmy" class="me-5 col-form-label">Custom Dates:</label>
                    <div class=" me-5  ">
                      <input type="date" name="date_from_dmy" id="date_from_dmy"  value="<?=get_date_formatted_ymd($date_from_dmy)?>" class="my-2 my-sm-0 form-control"  >
                    </div>
                    <div class=" me-5 ">
                      <input type="date" name="date_to_dmy" id="date_to_dmy" value="<?=get_date_formatted_ymd($date_to_dmy)?>" class="my-2 my-sm-0 form-control"  >
                    </div>

                    <button  type="submit" class="btn btn-outline-primary  me-5"><i class="bi bi-arrow-right"></i></button>

                  </div> <!-- end of col -->

            </div> <!-- end of row -->
				</form>


</div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
