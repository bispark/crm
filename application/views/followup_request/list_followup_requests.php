

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Follow Up Requests</h1>
	</div>
	
	<button type="button" class="btn btn-primary edit_followup_request_btn" data-id="">+ New Follow Up Request</button>

</div>




    <?php show_flash_message()?>

		<section class="section dashboard">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <!-- Recent Sales -->
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>

												<?php show_info("No records found") ?>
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
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_closed_ts");?>
													 <a href="<?= base_url('followup_request/index').'/sort_col/order_closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Date Order Closed
													 </a>
												 </th>
												 <th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "order_closed_ts");?>
													<a href="<?= base_url('followup_request/index').'/sort_col/order_closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Day Since Order Closed
													</a>
												</th>
												<th scope="col">
												 <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
												 <a href="<?= base_url('followup_request/index').'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
													 <?=$link_obj->img?>
													 Job#
												 </a>
											 </th>

											 <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_company");?>
												<a href="<?= base_url('followup_request/index').'/sort_col/customer_company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer
												</a>
											 </th>

											<th scope="col">
											 <?php $link_obj =get_link_obj($sort_col, $sort_order, "part_name");?>
											 <a href="<?= base_url('followup_request/index').'/sort_col/part_name/sort_order/'.$link_obj->next_order.'/'?>">
												 <?=$link_obj->img?>
												 Product
											 </a>
										  </th>

											<th scope="col">
											 <?php $link_obj =get_link_obj($sort_col, $sort_order, "engineer_first_name");?>
											 <a href="<?= base_url('followup_request/index').'/sort_col/engineer_first_name/sort_order/'.$link_obj->next_order.'/'?>">
												 <?=$link_obj->img?>
												 Engineer
											 </a>
										  </th>

											<th scope="col">
												Reason
										  </th>
											<th scope="col">
												Conclusion
										  </th>
											<th scope="col">

										  </th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>

													<tr>
														<td>
															<?=$record->order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($record->order_closed_ts): 'na' ?>
														</td>

															<?php
															$n_days = 0;
															if ($record->order_closed_ts  > 0) {
																$n_days = floor ( (time() - $record->order_closed_ts)/(24*60*60));
															}
															$unit = $n_days  > 1 ? 'Days' : 'Day';
															?>

															<td>
																<?=$n_days  > 0 ? $n_days. " $unit" : ($record->order_closed_ts > 0 ? 'Today' : '')?>
															</td>




														<td>
															<a target="_blank" href="<?=get_order_view_url().$record->order_id?>">
	                            <?=$record->order_id?>
	                            </a>
														</td>
														<td>
															  <a  href="<?=site_url('customer/details/'.$record->customer_id)?>"><?=ucwords_null($record->customer_company)?> </a>
														</td>


														<td>
															<?=$record->part_name?> (<?=$record->part_number?>)
														</td>

														<td>
																<?=ucwords_null($record->engineer_first_name. " ".$record->engineer_last_name	)?>
														</td>

		                        <td>
															<?=$record->reason?>
														</td>
														<td>
															<?=$record->conclusion?>
														</td>

		                        <td>
																		<a href="#" class="edit_followup_request_btn" title="Edit" data-id="<?=$record->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>

																		<a href="#" title="Delete" class="delete_btn" data-id="<?=$record->id?>"><i  class="bi bi-trash ms-2 "></i></a>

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







				</div><!-- End of rows -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
