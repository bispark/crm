

<?php

$conversational_view = in_array($sm_status_filter, array(MESSAGE_STATUS_RECEIVED) );

 $show_schedule_column = in_array($sm_status_filter, array(MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PROCESSING) );
 $show_from_column = in_array($sm_status_filter, array(MESSAGE_STATUS_RECEIVED) );
$show_to_column = in_array($sm_status_filter, array(MESSAGE_STATUS_DRAFT,  MESSAGE_STATUS_PROCESSING, MESSAGE_STATUS_SENT) );
$show_sent_date_column = in_array($sm_status_filter, array(MESSAGE_STATUS_SENT,  MESSAGE_STATUS_RECEIVED) );

$show_status_column = in_array($sm_status_filter, array(MESSAGE_STATUS_PROCESSING) );

 ?>
		<section class="section dashboard mt-3">

			<div class="row mb-3">

				<div class="col-md-8 col-lg-9">


		 </div>
	 </div>

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >


	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row mb-2 mt-3">
												<?=$message_box_menu ?>

											<div class="col-sm-12 col-md-6">
												<?php if (!empty($records)): ?>
											 	<h5 class="card-title"><span class="text-end">Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
											 <?php endif; ?>
										 </div>

	                	</div>

										<?php if (empty($records)): ?>
	                      <?php show_info("No messages found.", 'mt-3') ?>
										<?php else: ?>
	                  <table class="table table-borderless datatable">
											<thead>
	                      <tr>
													<th scope="col"></th>

													<?php if($show_from_column): ?>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "from_phone");?>
															<a href="<?= base_url($method_url.'/'.$sm_status_filter.'/'.$message_type_id).'/sort_col/from_phone/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Sender
															</a>
														</th>


												 <?php endif; ?>

												 <?php if($show_to_column): ?>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "to_phone");?>
														<a href="<?= base_url($method_url.'/'.$sm_status_filter.'/'.$message_type_id).'/sort_col/to_phone/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															To
														</a>
													</th>
													<?php endif; ?>

													<th scope="col">

															<?php $link_obj =get_link_obj($sort_col, $sort_order, "entity_company");?>
															<a href="<?= base_url($method_url.'/'.$sm_status_filter.'/'.$message_type_id).'/sort_col/entity_company/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Company
															</a>
														</th>


													<th scope="col">
																<?php $link_obj =get_link_obj($sort_col, $sort_order, "entity_number");?>
																<a href="<?= base_url($method_url.'/'.$sm_status_filter.'/'.$message_type_id).'/sort_col/entity_number/sort_order/'.$link_obj->next_order.'/'?>">
																	<?=$link_obj->img?>
																	Customer / Enquiry / Contact <br> Number
																</a>

													</th>

													<th scope="col">
															Message
													</th>


													<?php if($show_schedule_column): ?>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "schedule_date");?>
															<a href="<?= base_url($method_url.'/'.$sm_status_filter.'/'.$message_type_id).'/sort_col/schedule_date/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Schedule
															</a>
														</th>
												<?php endif; ?>

												<?php if($show_sent_date_column): ?>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "message_ts");?>
														<a href="<?= base_url($method_url.'/'.$sm_status_filter.'/'.$message_type_id).'/sort_col/message_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															<?php /* ($sm_status_filter == MESSAGE_STATUS_SENT) ?  'Sent Date' : 'Received Date'; */ ?>
															Date
														</a>
													</th>
												<?php endif; ?>


												<?php  if($show_status_column): ?>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "status_id");?>
														<a href="<?= base_url($method_url.'/'.$sm_status_filter.'/'.$message_type_id).'/sort_col/status_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Status
														</a>
													</th>
												<?php endif; ?>



													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $short_message):
														$highlight_cls =  ($sm_status_filter == MESSAGE_STATUS_RECEIVED && $short_message->is_read == VALUE_NO) ? 'fw-bolder' : '';
													?>
													<tr>
														<td>

															<?php if($conversational_view): ?>
																<a href="<?=site_url("short_message/view_conversations/".$short_message->id)?>"><i  class="bi bi-chat-left-dots ms-2"></i></a>
															<?php else: ?>
																<a href="<?=site_url("short_message/view_message/".$short_message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>
															<?php endif; ?>

															<?php if (get_can_edit_short_message($short_message->status_id)): ?>
																<a href="#" class="edit_btn" title="Edit"   data-message-type-id = "<?=$short_message->message_type_id?>" data-message-id ="<?=$short_message->id ?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
															<?php endif; ?>

															<?php if (get_can_delete_short_message($short_message->status_id)): ?>
																<a href="#" title="Delete" class="delete_btn" data-message-id ="<?=$short_message->id ?>"><i  class="bi bi-trash ms-2 "></i></a>
															<?php endif; ?>

															<?php if (get_can_respond_short_message($short_message->from_phone, $short_message->status_id)): ?>
																<a href="#" title="Reply" class="edit_short_message_btn"   data-message-type-id = "<?=$short_message->message_type_id?>" data-compose-to-phone ="<?=$short_message->from_phone?>" ><i  class="bi bi-reply ms-2 "></i></a>
															<?php endif; ?>




														</td>


														<?php if($show_from_column): ?>
		                         	<td><span class="<?=$highlight_cls?>"><?=$short_message->from_phone ?></span></td>

														<?php endif; ?>

														<?php if($show_to_column): ?>
															<td><?=$short_message->to_phone ?></td>
														<?php endif; ?>

														<td>
															<?php if ($short_message->customer_company): ?>
															 <a  href="<?=site_url('customer/details/'.$short_message->customer_id)?>"><?=ucwords_null($short_message->customer_company)?> </a><br>
														 <?php elseif($short_message->enquiry_company): ?>
                               <?= $short_message->enquiry_company?>
                               <?php else: ?>
															 <?= $short_message->contact_company?>
														 <?php endif; ?>
													 </td>
													 <td>
															<?php if ($short_message->customer_id): ?>
															 <a target="_blank" href="<?=get_customer_view_url()."?q=".$short_message->customer_id?>"><?=$short_message->customer_id?></a>
														 <?php elseif($short_message->enquiry_id ): ?>
															 <?= get_enquiry_number_formatted($short_message->enquiry_id) ?>
                             <?php elseif($short_message->contact_id): ?>
                             <?= get_contact_id_formatted($short_message->contact_id) ?>
                             <?php endif; ?>

													 </td>

														<td> <a class="<?=$highlight_cls?> " href="<?=site_url("short_message/view_message/".$short_message->id)?>">
														 	<?=substr($short_message->content, 0, 70) ?>...
																</a>
													  </td>

														<?php if($show_schedule_column): ?>
															<td> <?=$short_message->schedule_date? get_scheduled_date_time_formatted($short_message->schedule_date, $short_message->schedule_hour): '' ?></td>
														<?php endif; ?>


														<?php if($show_sent_date_column): ?>
															<td>
																<span class="<?=$highlight_cls?>">
																<?=$short_message->message_ts > 0 ? utc_to_london_formatted_dmyhi($short_message->message_ts): ''?>
															 </span>
															</td>
														<?php endif; ?>

													<?php  if($show_status_column): ?>

														<td><?=get_short_message_status_label($short_message->status_id)?></td>
													<?php endif; ?>

														<td>
															<?php if($conversational_view): ?>
																<a href="<?=site_url("short_message/view_conversations/".$short_message->id)?>"><i  class="bi bi-chat-left-dots ms-2"></i></a>
															<?php else: ?>
																<a href="<?=site_url("short_message/view_message/".$short_message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>
															<?php endif; ?>


															<?php if (get_can_edit_short_message($short_message->status_id)): ?>
																<a href="#" class="edit_short_message_btn" title="Edit"  data-message-type-id = "<?=$short_message->message_type_id?>"  data-message-id ="<?=$short_message->id ?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
															<?php endif; ?>

															<?php if (get_can_respond_short_message($short_message->from_phone, $short_message->status_id)): ?>
																<a href="#" title="Reply" class="edit_short_message_btn"   data-message-type-id = "<?=$short_message->message_type_id?>" data-compose-to-phone ="<?=$short_message->from_phone?>" ><i  class="bi bi-reply ms-2 "></i></a>
															<?php endif; ?>

															<?php if (get_can_delete_short_message($short_message->status_id)): ?>
																<a href="#" title="Delete" class="delete_btn" data-message-id ="<?=$short_message->id ?>"><i  class="bi bi-trash ms-2 "></i></a>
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

				<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
					<span id="dlg" class="closeable_dlg"></span>
				</form>
