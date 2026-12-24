


<section class="section ">

        <div class="card ">
          <div class="card-body">

						<form action="<?=site_url('admin/part_analysis/by_time_period/'.$analysis_type)?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						   <div class="row  mt-4 mb-2">

    							<div class="col-lg-3 col-12  d-flex align-items-center">

    								<input type="text" name="search_text" placeholder="Search by <?=$analysis_type == "by_master_part"? 'master part number':'group name'?>" class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>

    						    <?php if($search_text) :?>
    						      <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
    						    <?php endif;?>
    						 </div>

                <div class="col-lg-9 col-12  d-flex align-items-center mt-4 mt-md-0">

                  <div class="form-check ms-0 ms-md-5 ">
                    <input class="form-check-input" type="radio" name="time_period" id="all_time" value="<?=Part_analysis_summary::TIME_PERIOD_ALL_TIME?>" <?=$time_period == Part_analysis_summary::TIME_PERIOD_ALL_TIME ? 'checked' : ''?>>
                    <label class="form-check-label" for="all_time">
                      All Time
                    </label>
                  </div>
                  <div class="form-check ms-2 ms-md-5">
                    <input class="form-check-input" type="radio" name="time_period" id="this_week" value="<?=Part_analysis_summary::TIME_PERIOD_THIS_WEEK?>" <?=$time_period == Part_analysis_summary::TIME_PERIOD_THIS_WEEK ? 'checked' : ''?>>
                    <label class="form-check-label" for="this_week">
                      This Week
                    </label>
                  </div>

                  <div class="form-check ms-2 ms-md-5">
                    <input class="form-check-input" type="radio" name="time_period" id="this_month" value="<?=Part_analysis_summary::TIME_PERIOD_THIS_MONTH?>" <?=$time_period == Part_analysis_summary::TIME_PERIOD_THIS_MONTH ? 'checked' : ''?>>
                    <label class="form-check-label" for="this_month">
                      This Month
                    </label>
                  </div>
                  <div class="form-check ms-2 ms-md-5">
                    <input class="form-check-input" type="radio" name="time_period" id="this_year" value="<?=Part_analysis_summary::TIME_PERIOD_THIS_YEAR?>" <?=$time_period == Part_analysis_summary::TIME_PERIOD_THIS_YEAR ? 'checked' : ''?>>
                    <label class="form-check-label" for="this_year">
                      This Year
                    </label>
                  </div>



                   <button  type="submit" name="top_submit_button"   class="btn btn-outline-primary ms-2 ms-md-5 "><i class="bi bi-arrow-right"></i></button>
                 </div> <!--end of col -->

						</div> <!--end of row -->



				</form>


 </div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
