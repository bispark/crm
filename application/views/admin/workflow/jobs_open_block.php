
<script>
function open_jobs_by_location(job_location_name, crm_engineer_id) {
  window.location.href = "<?=site_url('admin/workflow/jobs_open')?>/"+job_location_name+'/'+crm_engineer_id;
}
</script>
<div class="card info-card revenue-card shadow">



            <div class="card-body" >

                <div class=" d-flex justify-content-between align-items-center">
                  <h5 class="card-title">Jobs Open
                    <?php //if( (get_is_non_engineer() || get_is_senior_engineer()) && ($crm_engineer_id == 'none')):
                      if($view_complete_dashboard):
                      ?>

                    <?php if($is_upstairs): ?>
                      ~ Upstairs

                    <?php elseif($is_downstairs): ?>
                      ~ Downstairs
                    <?php else: ?>
                      ~ All
                    <?php endif; ?>
                  <?php endif; ?> <!-- end of non-engineer nav -->
                  </h5>
                  <?php //if( (get_is_non_engineer() || get_is_senior_engineer()) && ($crm_engineer_id == 'none')): 
                    if($view_complete_dashboard):
                    ?>

                      <?php if(!$is_upstairs_or_downstairs): ?>
                        <div class="col-3 col-sm-3 ">


                        <select onchange = "open_jobs_by_location(this.value, '<?=$crm_engineer_id?>')" name="job_location_filter" id= "job_location_filter"  class="form-select" aria-label="" >
                         <?php foreach ($job_location_filters as $job_location_name): ?>
                           <option  value="<?=$job_location_name?>" <?=$job_location_arg == $job_location_name ? "selected" : ""?>><?=ucwords_null($job_location_name)?> </option>
                         <?php endforeach; ?>

                        </select>

                      </div> <!-- end of col-6 -->
                        <div class="col-3 col-sm-3 ">
                          <form action="<?=site_url('admin/workflow/jobs_open/'.$job_location_arg.'/'.$crm_engineer_id)?>"  novalidate method="post" accept-charset="utf-8">
                            <input type="hidden" name="form_name" value="technician_filter_form" />

                          <select onchange = "this.form.submit();" name="filter_technician_id" id= "filter_technician_id"  class="form-select" aria-label="" >
                            <option  value="" <?=!$filter_technician_id? "selected" : ""?>>All Technicians </option>
                           <?php foreach ($technician_assoc as $technician_id=>$technician_name): ?>
                             <option  value="<?=$technician_id?>" <?=$filter_technician_id == $technician_id ? "selected" : ""?>><?=$technician_name?> </option>
                           <?php endforeach; ?>

                          </select>
                        </form>
                      </div> <!-- end of col-6 -->

                      <div class="col-6 col-sm-3 ">
                        <form action="<?=site_url('admin/workflow/jobs_open/'.$job_location_arg.'/'.$crm_engineer_id)?>"  novalidate method="post" accept-charset="utf-8">
                          <input type="hidden" name="form_name" value="status_filter_form" />

                        <select onchange = "this.form.submit();" name="filter_job_status" id= "filter_job_status"  class="form-select" aria-label="" >
                          <option  value="" <?=!$filter_job_status? "selected" : ""?>>All Statuses</option>
                         <?php foreach ($status_names as $status): ?>
                           <option  value="<?=$status?>" <?=$filter_job_status == $status ? "selected" : ""?>><?=$status?> </option>
                         <?php endforeach; ?>

                        </select>
                      </form>
                    </div> <!-- end of col-6 -->
                  <?php endif; ?>
              <?php endif; ?> <!-- end of non-engineer nav -->


            </div> <!-- end of flex div -->

            <div class="row">
              <div class="col-sm-12 col-md-3">
                <?php if (empty($records)): ?>
                  <h5 class="card-title"><span>No records found. </span></h5>
                <?php else: ?>
                <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
              <?php endif; ?>
              </div>

              <div class="col-sm-12 col-md-6">
                <?php if(get_is_non_engineer() || get_is_senior_engineer()): ?>
                  <button class="btn btn-outline-primary refresh-all-open-jobs mt-2"  data-order_id="" > Refresh All Open Jobs</button>
                  <?php if($last_all_open_orders_refresh_ts > 0): ?>
                    <span class="fw-light ms-3 mt-2"> Last refresh @<?=utc_to_london_formatted_dmyhi($last_all_open_orders_refresh_ts)?></span>
                  <?php endif; ?>
                <?php endif; ?> <!-- end of non-engineer nav -->
              </div>

              <div class="col-sm-12 col-md-3">
                <form action="<?=site_url('admin/workflow/jobs_open/'.$job_location_arg.'/'.$crm_engineer_id)?>"  novalidate method="post" accept-charset="utf-8">
                  <input type="hidden" name="form_name" value="part_search_form" />

                  <div  class="d-flex align-items-center  " style="width:100%">
                <input type="text" name="search_part" placeholder="Search" class="crm-search-input" title="Enter search keyword" value="<?=isset($search_part) ? $search_part: ''?>"/>
                <button type="submit" name="search_btn" title="Search" class="crm-search-button"><i class="bi bi-search"></i></button>
                <?php if(isset($search_part) && $search_part) :?>
                  <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
                <?php endif;?>
                  </div>

              </form>
              </div>


            </div> <!-- end of row -->


              <?php if (empty($records)): ?>
                <?php /*<p class="card-text">No records found. </p> */ ?>
              <?php else: ?>
<?php /*
                <div class="row">
                  <div class="col-sm-12 col-md-3">
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
                  </div>

                  <div class="col-sm-12 col-md-6">
                    <?php if(get_is_non_engineer() || get_is_senior_engineer()): ?>
                      <button class="btn btn-outline-primary refresh-all-open-jobs mt-2"  data-order_id="" > Refresh All Open Jobs</button>
                      <?php if($last_all_open_orders_refresh_ts > 0): ?>
                        <span class="fw-light ms-3 mt-2"> Last refresh @<?=utc_to_london_formatted_dmyhi($last_all_open_orders_refresh_ts)?></span>
                      <?php endif; ?>
                    <?php endif; ?> <!-- end of non-engineer nav -->
                  </div>

                  <div class="col-sm-12 col-md-3">
                    <form action="<?=site_url('admin/workflow/jobs_open/'.$job_location.'/'.$crm_engineer_id)?>"  novalidate method="post" accept-charset="utf-8">
                      <input type="hidden" name="form_name" value="part_search_form" />

                      <div  class="d-flex align-items-center  " style="width:100%">
                    <input type="text" name="search_part" placeholder="Search" class="crm-search-input" title="Enter search keyword" value="<?=isset($search_part) ? $search_part: ''?>"/>
                    <button type="submit" name="search_btn" title="Search" class="crm-search-button"><i class="bi bi-search"></i></button>
                    <?php if(isset($search_part) && $search_part) :?>
                      <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
                    <?php endif;?>
                      </div>

                  </form>
                  </div>


                </div> <!-- end of row -->
                */ ?>
              <?php endif;?>

              <?php if (!empty($records)): ?>
                <?=$jobs_table_block_top?>
              <?php endif;?>

            </div> <!--end of card body -->

          </div> <!--end of card -->



          <?php if($is_upstairs_or_downstairs): ?>
            <div class="card info-card revenue-card shadow">
                <div class="card-body" >
                  <?php if (!empty($records)): ?>
                    <?=$jobs_table_block_bottom?>
                  <?php endif;?>
                </div> <!--end of card body -->
            </div> <!--end of card -->
        <?php endif; ?>


          <?php if (!empty($records)): ?>
          	<?php echo isset($pagination_block)? $pagination_block : ''?>
          <?php endif; ?>


          <script>


          setInterval(function(){
            if(!window.dlg_open) {

              window.location.reload(1);

            }
          }, 30000);



          </script>
