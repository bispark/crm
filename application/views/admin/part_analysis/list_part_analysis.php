<div class="d-flex justify-content-between align-items-center">

		<div class="pagetitle">
			<h1>Part Analysis ~ By <?=$time_period == Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE ? 'Custom Date' : 'Time Period'?></h1>
		</div>
		<div class="row mb-3">
			<div class="col-12 text-end">
				<div class="btn-group float-end" role="group" aria-label="master part or group analysis">
					<input type="radio" class="btn-check" name="analysis_type" value="master_part_number" id="by_master_part" autocomplete="off"
					onclick="window.location.href='<?=site_url($page_url.'by_master_part')?>'" <?=$analysis_type == "by_master_part" ? 'checked' : ''?>>
					<label class="btn btn-outline-primary" for="by_master_part">By Master Part</label>

					<input type="radio" class="btn-check" name="analysis_type"  value="primary_group_name" id="by_primary_group" autocomplete="off"
					onclick="window.location.href='<?=site_url($page_url.'by_primary_group')?>'" <?=$analysis_type == "by_primary_group" ? 'checked' : ''?>>
					<label class="btn btn-outline-primary" for="by_primary_group">By Primary Group</label>

					<input type="radio" class="btn-check" name="analysis_type"  value="secondary_group_name" id="by_secondary_group" autocomplete="off"
					onclick="window.location.href='<?=site_url($page_url.'by_secondary_group')?>'" <?=$analysis_type == "by_secondary_group" ? 'checked' : ''?>>
					<label class="btn btn-outline-primary" for="by_secondary_group">By Secondary Group</label>



				</div>
			</div> <!--end of col -->
		</div>


</div>
<?=$search_block?>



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
												<?php if($time_period != Part_analysis_summary :: TIME_PERIOD_CUSTOM_DATE): ?>
	                     		<h5 class="card-title"><span>Last update: <?=$last_update_ts > 0 ? utc_to_london_formatted_dmyhi($last_update_ts) : 'NA'?> </span></h5>
												<?php endif;?>
	                    </div>
											<div class="col-4">
		                    <?php if (get_is_admin()): ?>
											   <a  class="export-link"  href="<?=$export_url?>" >Export</a>
		                   <?php endif; ?>
											</div>

	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<?php if($analysis_type == "by_master_part"): ?>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "master_part_number");?>
															<a href="<?= base_url($page_url.$analysis_type).'/sort_col/master_part_number/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Master Part Number
															</a>
														</th>
													<?php else: ?>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_group_name");?>
															<a href="<?= base_url($page_url.$analysis_type).'/sort_col/part_group_name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Group
															</a>
														</th>

													<?php endif; ?>





														<th scope="col">
														Repair
														</th>
														<th scope="col">
															BER / U/S
														</th>
														<th scope="col">
															Outright
														</th>
														<th scope="col">
															New
														</th>
														<th scope="col">
															Warranty - Accepted | Duration ~ Days
														</th>
														<th scope="col">
															Warranty - Rejected | Duration ~ Days
														</th>

														<th scope="col">
															Exchange
														</th>

														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "total_quantity");?>
															<a href="<?= base_url($page_url.$analysis_type).'/sort_col/total_quantity/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Total
															</a>
														</th>
	                      </tr>
	                    </thead>
	                    <tbody>

												<?php foreach ($records as $record):?>
													<tr>
														<td>
															<?php
																$value ="";
																$arg_type = "";

																if($analysis_type == "by_primary_group") {
																	$value = !is_null($record->part_group_name) ? $record->part_group_name: 'None';
																	$arg_type = "primary_group_name";
																}
																else if($analysis_type == "by_secondary_group") {
																	$value = !is_null($record->part_group_name) ? $record->part_group_name: 'None';
																	$arg_type = "secondary_group_name";
																}
																else if ($analysis_type == "by_master_part") {
																	$value = !is_null($record->master_part_number) ? $record->master_part_number: 'None';
																	$arg_type = "master_part_number";
																}
															?>

															<a href="<?=site_url('admin/part_analysis/list_part_analysis_parts/'.$arg_type.'/'.safe_rawurlencode($value).'/'.$time_period.'/'.$ts_from.'/'.$ts_to)?>"><?=$value?></a>

														</td>
														<td> <?=$record->repair_quantity?>
															<?php if($show_prev): ?>
																(<?=$record->repair_quantity_prev?>)
															<?php endif; ?>
														</td>
														<td> <?=$record->ber_u_s_quantity?>
															<?php if($show_prev): ?>
																(<?=$record->ber_u_s_quantity_prev?>)
															<?php endif; ?>

														</td>
														<td> <?=$record->outright_quantity?>
															<?php if($show_prev): ?>
																(<?=$record->outright_quantity_prev?>)
															<?php endif; ?>
														</td>
														<td> <?=$record->new_quantity?>
															<?php if($show_prev): ?>
																(<?=$record->new_quantity_prev?>)
															<?php endif; ?>
														</td>
														<td> <?=$record->warranty_accepted_quantity?>
															<?php if($show_prev): ?>
																(<?=$record->warranty_accepted_quantity_prev?>)
															<?php endif; ?>

															| <?=$record->warranty_accepted_timeframe?>
															<?php if($show_prev): ?>
																(<?=$record->warranty_accepted_timeframe_prev?>)
															<?php endif; ?>
														</td>
														<td> <?=$record->warranty_rejected_quantity?>
															<?php if($show_prev): ?>
																(<?=$record->warranty_rejected_quantity_prev?>)
															<?php endif; ?>
															| <?=$record->warranty_rejected_timeframe?>
															<?php if($show_prev): ?>
																(<?=$record->warranty_rejected_timeframe_prev?>)
															<?php endif; ?>
														</td>
														<td> <?=$record->exchange_quantity?>
															<?php if($show_prev): ?>
																(<?=$record->exchange_quantity_prev?>)
															<?php endif; ?>
														</td>
														<td> <?=$record->total_quantity?>
															<?php if($show_prev): ?>
																(<?=$record->total_quantity_prev?>)
															<?php endif; ?>

														</td>

		                      </tr>
												<?php endforeach; ?>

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
