<?php
function _get_total_month_quanity($record, $month_number) {
 return $record->order_month == $month_number ? $record->total_quantity: 0;
}
function _get_total_week_quanity($current_month_records, $row_cnt, $week_number) {
	if(isset($current_month_records[$row_cnt])) {
		$row_record = $current_month_records[$row_cnt];

		return $row_record->order_week == $week_number ? $row_record->total_quantity: 0;
	}
 return 0;
}
?>

<div class="d-flex justify-content-between align-items-center pb-3">

		<div class="pagetitle">
			<h1>Part Analysis By Month ~ <?=get_part_group_type_label($part_group_type_id)?></h1>
		</div>
    <a href="<?=site_url('admin/part_analysis_by_month/weekly_ai_summary/'.$part_group_type_id)?>" >Weekly AI Summary</a>

</div>
<?=$filter_block?>

    <?php show_flash_message()?>

		<section class="section dashboard mt-4">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>
                      <?php show_info("No  items found.") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-4">
	                      <h5 class="card-title"><span>Total: <?=count($records)?></span> <span class="ms-5">Service Type: <?=$filter_service_type?></span></h5>
	                    </div>
											<div class="col-4 mt-2">
                        <?php if($filter_month): ?>


                          <button type="button" class="btn btn-outline-primary"  data-bs-toggle="modal" data-bs-target="#calendar_modal">
                            <i class="bi bi-pencil-square me-2"></i>Holidays
                          </button>


                        <?php else: ?>
  										   		<h5 class="card-title"><span>Last update: <?=$last_update_ts > 0 ? utc_to_london_formatted_dmyhi($last_update_ts) : 'NA'?> </span></h5>
                        <?php endif; ?>
	                    </div>
											<div class="col-4">
		                    <?php if (get_is_admin()): ?>
											   <a  class="export-link"  href="<?=site_url('admin/part_analysis_by_month/export/'.$part_group_type_id)?>" >Export</a>
		                   <?php endif; ?>
											</div>

	                	</div>


	                  <?=$table_block?>

	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->


	        </div>

	    </section>
				<?php echo isset($pagination_block)? $pagination_block : ''?>
        <?php if($filter_month): ?>
          <?=$calendar_modal?>
        <?php endif; ?>
