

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
														<th scope="col">
																Sender
														</th>
													<th scope="col">
																	Customer / Enquiry / Contact <br> Number
													</th>

													<th scope="col">
															Message
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "message_ts");?>
														<a href="<?= base_url($method_url).'/sort_col/message_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Date
														</a>
													</th>

													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):
														$highlight_cls = ( $record->short_message->is_read == VALUE_NO) ? 'fw-bolder' : '';
													?>
													<tr>

														<td>
																<a href="<?=site_url("short_message/view_conversations/".$record->short_message->id)?>"><i  class="bi bi-chat-left-dots ms-2"></i></a>
																<?php if (get_can_respond_short_message($record->short_message->from_phone, $record->short_message->status_id)): ?>
																	<a href="#" title="Reply" class="edit_short_message_btn"  data-message-type-id = "<?=$record->short_message->message_type_id?>" data-compose-to-phone ="<?=$record->short_message->from_phone?>" ><i  class="bi bi-reply ms-2 "></i></a>
																<?php endif; ?>
														</td>

														<td>
															<?php
															$label ="";
															if($record->n_conversations > 1) {
																$label =", CVE ".$record->n_conversations;
															}
															?>
															<?php if ($record->short_message->customer_company): ?>
															 <a  href="<?=site_url('customer/details/'.$record->short_message->customer_id)?>"><?=ucwords_null($record->short_message->customer_company)?> </a><?=$label?>
														 <?php elseif($record->short_message->enquiry_company): ?>
															 <?= $record->short_message->enquiry_company?><?=$label?>

														 <?php elseif($record->short_message->contact_company): ?>
															<?= $record->short_message->contact_company?><?=$label?>
														 <?php else: ?>
															 <span class="<?=$highlight_cls?>"><?=$record->from_phone ?><?=$label?></span>
														 <?php endif; ?>
													 </td>
													 <td>
															<?php if ($record->short_message->customer_id): ?>
															 <a target="_blank" href="<?=get_customer_view_url()."?q=".$record->short_message->customer_id?>"><?=$record->short_message->customer_id?></a>
														 <?php elseif($record->short_message->enquiry_id): ?>
															 <?= get_enquiry_number_formatted($record->short_message->enquiry_id) ?>
														 <?php else: ?>

															 <?= $record->short_message->contact_id ? get_contact_id_formatted($record->short_message->contact_id) : ''?>
														 <?php endif; ?>
													 </td>



														<td> <a class="<?=$highlight_cls?> " href="<?=site_url("short_message/view_message/".$record->short_message->id)?>">
														 	<?=substr($record->short_message->content, 0, 70) ?>...
																</a>
													  </td>
														<td>
															<span class="<?=$highlight_cls?>">
															<?=$record->short_message->message_ts > 0 ? utc_to_london_formatted_dmyhi($record->short_message->message_ts): ''?>
														 </span>
														</td>
														<td>
																<a href="<?=site_url("short_message/view_conversations/".$record->short_message->id)?>"><i  class="bi bi-chat-left-dots ms-2"></i></a>
															<?php if (get_can_respond_short_message($record->short_message->from_phone, $record->short_message->status_id)): ?>
																<a href="#" title="Reply" class="edit_short_message_btn" data-message-type-id = "<?=$record->short_message->message_type_id?>"  data-compose-to-phone ="<?=$record->short_message->from_phone?>" ><i  class="bi bi-reply ms-2 "></i></a>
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
