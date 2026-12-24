

<div class="d-flex justify-content-between align-items-center  mt-4">
			<div class="pagetitle "><h1>Scheduled Emails</h1>
				<nav>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?=site_url('auto_lapsed/index/'.Customers::AUTO_LAPSED_STAGE_1)?>">Auto Lapsed Reports</a></li>
						<li class="breadcrumb-item active">Scheduled Emails</li>
					</ol>
				</nav>

			</div>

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
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "campaigns.from_email");?>
														<a href="<?= base_url('auto_lapsed/scheduled_messages').'/sort_col/campaigns.from_email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															From
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "campaign_messages.to_email");?>
														<a href="<?= base_url('auto_lapsed/scheduled_messages').'/sort_col/campaign_messages.to_email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															To
														</a>
													</th>
													<th scope="col">
														Company
													</th>
													<th scope="col">
														Customer Number
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "campaign_messages.subject");?>
														<a href="<?= base_url('auto_lapsed/scheduled_messages').'/sort_col/campaign_messages.subject/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Subject
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "message_templates.reference");?>
														<a href="<?= base_url('auto_lapsed/scheduled_messages').'/sort_col/message_templates.reference/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Reference
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "campaigns.schedule_date");?>
														<a href="<?= base_url('auto_lapsed/scheduled_messages').'/sort_col/campaigns.schedule_date/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Date
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "campaign_messages.status_id");?>
														<a href="<?= base_url('auto_lapsed/scheduled_messages').'/sort_col/campaign_messages.status_id/sort_order/'.$link_obj->next_order.'/'?>">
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
															<a href="<?=site_url("auto_lapsed/view_message/".$message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>



															<?php if (get_can_delete_campaign($message->campaign_status_id) && get_can_delete_campaign_message($message->status_id)): ?>
																<a href="#" title="Delete" class="delete_btn" data-id ="<?=$message->id ?>"><i  class="bi bi-trash ms-2 "></i></a>
															<?php endif; ?>


														</td>

		                        <td>

															<?=$message->reply_to_email ?>

														</td>
														<td><?=$message->to_email ?></td>

														<td>
															<?php if($message->customer): ?>
																<a href="<?=site_url("customer/details/".$message->customer->id)?>">
																	<?=$message->customer->company ? ucwords_null($message->customer->company) : ''?>
																</a>
															<?php endif;?>
													  </td>

														<td>
															<?php if($message->customer): ?>
																<a target="_blank" href="<?=get_customer_view_url()."?q=".$message->customer->id?>"><?=$message->customer->id?></a>
															<?php endif;?>
														</td>

														<td><?=$message->subject ?></td>

														<td><?=$message->template_reference ?>

														<td><?=$message->schedule_date? get_scheduled_date_time_formatted($message->schedule_date, $message->schedule_hour): ''?></td>




														<td><?=get_campaign_message_status_label($message->status_id)?></td>
														<td>
															<a href="<?=site_url("auto_lapsed/view_message/".$message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>



															<?php if ( /*get_can_delete_campaign($message->campaign_status_id)*/ get_is_admin() && get_can_delete_campaign_message($message->status_id)): ?>
																<a href="#" title="Delete" class="delete_btn" data-id ="<?=$message->id ?>"><i  class="bi bi-trash ms-2 "></i></a>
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
