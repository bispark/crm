

<div class="d-flex justify-content-between align-items-center  mt-4">

		<?php if(!empty($category_template_assoc)): ?>

			<div>
				<?php /*
				<select name="select_template" id= "select_template"  class="form-select " aria-label="" >
					<option  value="" >Compose from template</option>

						<?php foreach ($message_templates as $message_template): ?>
							<option  data-customer-id = "<?=$customer->id?>" data-template-id = "<?=$message_template->id?>"  value="<?=$message_template->id?>" ><?=ucfirst_null($message_template->name)?></option>
						<?php endforeach; ?>

				</select>
				*/ ?>

				<select name="select_template" id= "select_template"  class="form-select" aria-label="" >
					 	<option  value="" >Compose from template</option>
						<?php foreach (array_keys($category_template_assoc) as $category): ?>
							 <optgroup label="<?=$category?>">
								 <?php foreach ($category_template_assoc[$category] as $message_template): ?>
											<option  data-customer-id = "<?=$customer->id?>" data-template-id = "<?=$message_template->id?>" value="<?=$message_template->id?>" ><?=ucfirst_null($message_template->name)?></option>
								<?php endforeach; ?>

							 </optgroup>
						<?php endforeach; ?>

				</select>
			</div>
		<?php else: ?>
			<div class="pagetitle "></div>
		<?php endif; ?>

		<button type="button" class="btn btn-outline-primary edit_btn" data-customer-id = "<?=$customer->id?>">Compose</button>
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
                      <?php show_info("No messages found.") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>

	                	</div>


	                  <table class="table table-borderless datatable">
	                    <thead>
	                      <tr>
													<th scope="col"></th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "reply_to_email");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/reply_to_email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Reply To
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "from_email");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/from_email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Sender
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "to_email");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/to_email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															To
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "subject");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/subject/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Subject
														</a>
													</th>




													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "template_reference");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/template_reference/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Reference
														</a>
													</th>



													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "schedule_date");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/schedule_date/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Schedule
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "sent_ts");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/sent_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Sent Date
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "open_count");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/open_count/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Open Count
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "status_id");?>
														<a href="<?= base_url('customer/details/'.$customer_id).'/messages/sort_col/status_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Status
														</a>
													</th>



													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $message):?>
													<tr>
														<td>
															<a href="<?=site_url("customer/view_message/".$customer->id."/".$message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>

															<?php if (get_can_edit_campaign_message($message->status_id)): ?>
																<a href="#" class="edit_btn" title="Edit"  data-customer-id = "<?=$customer->id?>" data-message-id ="<?=$message->id ?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
															<?php endif; ?>

															<?php if (get_can_delete_campaign_message($message->status_id)): ?>
																<a href="#" title="Delete" class="delete_btn" data-id="<?=$message->id?>"><i  class="bi bi-trash ms-2 "></i></a>
															<?php endif; ?>


														</td>

		                        <td>

															<?= $message->reply_to_email ?>


														</td>


														<td><?=$message->from_email ?></td>

														<td><?=$message->to_email ?></td>
														<td><?=$message->subject ?></td>
														<?php /*
														<td class=" text-truncate" style="max-width: 200px;">
															<?=strip_tags(substr($message->content, 0, 100));  ?>
														</td>
														*/ ?>
														<td><?=$message->template_reference ?>
														</td>

														<td><?=$message->schedule_date? get_scheduled_date_time_formatted($message->schedule_date, $message->schedule_hour): '' ?></td>

														<?php /*
														<td><?=get_message_date_formatted_dmy_his(mysql_date_to_utc($message->modified, $this->config->item('MYSQL_TZ_OFFSET')))?></td>
														*/ ?>
														<td><?=$message->sent_ts > 0 ? utc_to_london_formatted_dmyhi($message->sent_ts): ''?></td>
															<td><?=$message->open_count ?></td>



														<td><?=get_campaign_message_status_label($message->status_id)?></td>
														<td>
															<a href="<?=site_url("customer/view_message/".$customer->id."/".$message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>

															<?php if (get_can_edit_campaign_message($message->status_id)): ?>
																<a href="#" class="edit_btn" title="Edit"  data-customer-id = "<?=$customer->id?>" data-message-id ="<?=$message->id ?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
															<?php endif; ?>

															<?php if (get_can_delete_campaign_message($message->status_id)): ?>
																<a href="#" title="Delete" class="delete_btn" data-id="<?=$message->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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







	        </div><!-- End Right side columns -->

	      </div>
	    </section>
				<?php echo isset($pagination_block)? $pagination_block : ''?>


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
