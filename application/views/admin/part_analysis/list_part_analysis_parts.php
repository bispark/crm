<div class="pagetitle ">
	<?php $title_label = $arg_value; ?>
	<h1><?=$title_label?></h1>

	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item">
				<?php if(!$service_type): ?>
					<a href="<?=$time_period == Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE ? site_url('admin/part_analysis/by_custom_date') : site_url('admin/part_analysis/index')?>">
					Part Analysis ~ By <?=$time_period == Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE ? 'Custom Date' : 'Time Period'?>
					</a>
			<?php else: ?>

				<?php if($arg_type == 'primary_group_name'): ?>
				<a href="<?=site_url('admin/part_analysis_by_month/index/'.Part_groups::TYPE_PRIMARY)?>">
				Part Analysis By Month (Primary)
				</a>
			<?php elseif($arg_type == 'secondary_group_name'): ?>
				<a href="<?=site_url('admin/part_analysis_by_month/index/'.Part_groups::TYPE_SECONDARY)?>">
				Part Analysis By Month (Secondary)
				</a>
			<?php endif; ?>

			<?php endif; ?>

			</li>
			<li class="breadcrumb-item active"><?=$title_label?></li>
		</ol>
	</nav>

</div>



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
	                    <div class="col-6">
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>


	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
														<a href="<?= base_url('admin/part_analysis/list_part_analysis_parts/'.$arg_type.'/'.$arg_value.'/'.$time_period.'/'.$ts_from.'/'.$ts_to.'/'.$service_type).'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															 Part Number
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
														<a href="<?= base_url('admin/part_analysis/list_part_analysis_parts/'.$arg_type.'/'.$arg_value.'/'.$time_period.'/'.$ts_from.'/'.$ts_to.'/'.$service_type).'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Job#
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "closed_ts");?>
														<a href="<?= base_url('admin/part_analysis/list_part_analysis_parts/'.$arg_type.'/'.$arg_value.'/'.$time_period.'/'.$ts_from.'/'.$ts_to.'/'.$service_type).'/sort_col/closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Closed Date
														</a>
													</th>
													<th scope="col">
														Closed Week

													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_company");?>
														<a href="<?= base_url('admin/part_analysis/list_part_analysis_parts/'.$arg_type.'/'.$arg_value.'/'.$time_period.'/'.$ts_from.'/'.$ts_to.'/'.$service_type).'/sort_col/customer_company/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Customer
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "quantity");?>
														<a href="<?= base_url('admin/part_analysis/list_part_analysis_parts/'.$arg_type.'/'.$arg_value.'/'.$time_period.'/'.$ts_from.'/'.$ts_to.'/'.$service_type).'/sort_col/quantity/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Quantity
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "service_type");?>
														<a href="<?= base_url('admin/part_analysis/list_part_analysis_parts/'.$arg_type.'/'.$arg_value.'/'.$time_period.'/'.$ts_from.'/'.$ts_to.'/'.$service_type).'/sort_col/service_type/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Service Type
														</a>
													</th>

													<th scope="col">
														Technician(s)
													</th>







	                      </tr>
	                    </thead>
	                    <tbody>

												<?php foreach ($records as $record):?>
													<tr>

														<td> <?=$record->part_number?></td>
														<td>
															<a target="_blank" href="<?=get_order_view_url().$record->order_id?>">
	                            <?=$record->order_id?>
	                            </a>
														</td>

														<td> <?=$record->closed_ts > 0 ? date('M-y', $record->closed_ts) : ''?></td>
														<td> <?=$record->closed_ts > 0 ? get_month_week_from_ts( $record->closed_ts) : ''?></td>
														<td> <?=$record->customer_company?></td>
														<td> <?=$record->quantity?></td>
														<td> <?=$record->service_type?></td>
														<td>
															<?php if($record->engineer_full_name): ?>
																<a href="<?=site_url('admin/engineering/engineer_stats/'.$record->engineer_id) ?>">
																	<?=$record->engineer_full_name?>
																</a>
															<?php endif; ?>
															<?php if($record->engineer2_full_name): ?>
																| <a href="<?=site_url('admin/engineering/engineer_stats/'.$record->engineer2_id) ?>">
																	<?=$record->engineer2_full_name?>
																</a>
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
