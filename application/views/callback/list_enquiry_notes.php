
	<?=$header_block?>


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
													<th scope="col"></th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
														<a href="<?= base_url('callback/enquiry_notes').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Call Date
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
														<a href="<?= base_url('callback/enquiry_notes').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Agent
														</a>
													</th>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiry_company");?>
														<a href="<?= base_url('callback/enquiry_notes').'/sort_col/enquiry_company/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Company
														</a>
													</th>
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiry_contact_name");?>
													 <a href="<?= base_url('callback/enquiry_notes').'/sort_col/enquiry_contact_name/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Contact
													 </a>
												 </th>
												 <th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiry_phone");?>
													 <a href="<?= base_url('callback/enquiry_notes').'/sort_col/enquiry_phone/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Phone
													 </a>
												 </th>

												 <th scope="col">
													Call Back Note
												</th>
												<?php if($show_callback_completed == VALUE_YES): ?>

													<th scope="col">
													Call Back Result Text
													</th>
												<?php endif; ?>

												<th scope="col">
												 Last Call From Enquiry
											 </th>

											 <th scope="col">
												Open Orders
											</th>

											<th scope="col">
											 <?php $link_obj =get_link_obj($sort_col, $sort_order, "created");?>
											 <a href="<?= base_url('callback/enquiry_notes').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
												 <?=$link_obj->img?>
												 Time Lapsed
											 </a>
										 </th>

	                       <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>

													<tr>
														<td>
															 <a href="#" class="edit_enquiry_note_btn"   title="Edit" data-enquiry_id="<?=$record->enquiry_id?>"  data-note_id="<?=$record->id?>" ><i  class="bi bi-pencil-square"></i></a>
														</td>
														<td>
															<?=utc_to_london_formatted_dmyhi($record->note_ts)?>
														</td>
														<td>
															<?=ucwords_null($record->first_name. " ".$record->last_name)?>
														</td>

														<td>
															<?php if($record->enquiry_customer_id): ?>
																<a href="<?=site_url("customer/details/".$record->enquiry_customer_id)?>">
																	<?=$record->enquiry_company ? ucwords_null($record->enquiry_company) : ''?>
																</a>
															<?php else: ?>
																<?=$record->enquiry_company ? ucwords_null($record->enquiry_company) : ''?>
															<?php endif; ?>

		                        </td>
														<td>
															<?=$record->enquiry_contact_name ? ucwords_null($record->enquiry_contact_name) : ''?>
														</td>
														<td>
									              <a href="tel:<?=$record->enquiry_phone?>"><?=$record->enquiry_phone?></a>
														</td>
														<td>
															<?=$record->text?>
														</td>
														<?php if($show_callback_completed == VALUE_YES): ?>

															<td>
																<?=$record->callback_result_text?>
															</td>
													 <?php endif; ?>
														<td>
															<?=$record->last_call_ts > 0 ? utc_to_london_formatted_dmyhi($record->last_call_ts) : ''?>
														</td>
														<td>
															<?php foreach ($record->open_order_ids as $order_id): ?>
																<a target="_blank" href="<?=get_order_view_url().$order_id?>">
																	<?=$order_id?>
																</a> <br>
															<?php endforeach; ?>
														</td>

														<td>
																<?=get_time_elapsed_dh($record->note_ts, time())?>
														</td>

														<td>
															  <a href="#" class="edit_enquiry_note_btn"   title="Edit" data-enquiry_id="<?=$record->enquiry_id?>"  data-note_id="<?=$record->id?>" ><i  class="bi bi-pencil-square"></i></a>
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
