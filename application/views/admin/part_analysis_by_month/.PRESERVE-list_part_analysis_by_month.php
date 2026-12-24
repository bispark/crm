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
<div class="d-flex justify-content-between align-items-center">

		<div class="pagetitle">
			<h1>Part Analysis By Month</h1>
		</div>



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
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>
											<div class="col-4">

	                    </div>
											<div class="col-4">
		                    <?php if (get_is_admin()): ?>
											   <a  class="export-link"  href="<?=site_url('admin/part_analysis/export_by_month')?>" >Export</a>
		                   <?php endif; ?>
											</div>

	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>

														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_groups.name");?>
															<a href="<?= base_url('admin/part_analysis/by_month').'/sort_col/part_groups.name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Group
															</a>
														</th>
														<?php foreach ($month_names as $month_number=>$month_name): ?>
															<?php if(!empty($current_month_records) && $month_number > $current_month) : ?>
																<th scope="col">
																W1
																</th>
																<th scope="col">
																W2
																</th>
																<th scope="col">
																W3
																</th>
																<th scope="col">
																W4
																</th>
																<?php break; ?>
															<?php endif; ?>

															<?php if(!$is_current_year_report ||  ($is_current_year_report && $month_number <= $current_month)): ?>

																<th scope="col">
																<?=$month_name?>
																</th>
														<?php endif;?>

														<?php endforeach;?>

	                      </tr>
	                    </thead>
	                    <tbody>

												<?php $row_cnt = 0; foreach ($records as $record):?>
													<tr>
														<td>
															<?php
															 $primary_group_name = !is_null($record->part_group_name) ? $record->part_group_name: 'None';
															?>
															<a href="<?=site_url('admin/part_analysis/list_part_analysis_parts/primary_group_name/'.safe_rawurlencode($primary_group_name))?>"><?=$primary_group_name?></a>
														</td>
														<?php foreach ($month_names as $month_number=>$month_name): ?>
															<?php if(!$is_current_year_report ||  ($is_current_year_report && $month_number <= $current_month)): ?>
																<td>
																<?=_get_total_month_quanity($record, $month_number)?>
															 </td>
														 <?php endif;?>

														 <?php if(!empty($current_month_records) && $month_number == $current_month) : ?>
															 <td>
															 	<?=_get_total_week_quanity($current_month_records, $row_cnt, 1)?>
															 </td>
															  <td>
																<?=_get_total_week_quanity($current_month_records, $row_cnt, 2)?>
															 </td>
															  <td>
																<?=_get_total_week_quanity($current_month_records, $row_cnt, 3)?>
															 </td>
															 <td>
																<?=_get_total_week_quanity($current_month_records, $row_cnt, 4)?>
															 </td>

															 <?php break; ?>
															<?php endif; ?>

														<?php endforeach;?>


		                      </tr>
												<?php $row_cnt++ ; endforeach; ?>

	                    </tbody>
	                  </table>

	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->


	        </div>

	    </section>
				<?php echo isset($pagination_block)? $pagination_block : ''?>
