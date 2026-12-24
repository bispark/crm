<div class="pagetitle "><h1>Enquiry Messages</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('enquiry')?>">Enquiries</a></li>
			<li class="breadcrumb-item active">Enquiry Messages</li>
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
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/reply_to_email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Reply To
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "from_email");?>
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/from_email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Sender
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "to_email");?>
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/to_email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															To
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "subject");?>
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/subject/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Subject
														</a>
													</th>


													<?php /*
													<th scope="col">Content </th>
													*/ ?>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "template_reference");?>
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/template_reference/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Reference
														</a>
													</th>



													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "schedule_date");?>
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/schedule_date/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Schedule
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "sent_ts");?>
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/sent_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Sent Date
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "open_count");?>
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/open_count/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Open Count
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "status_id");?>
														<a href="<?= base_url('enquiry/list_messages/'.$enquiry->id).'/sort_col/status_id/sort_order/'.$link_obj->next_order.'/'?>">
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
															<a href="<?=site_url("enquiry/view_message/".$message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>

															<?php if (get_can_edit_campaign_message($message->status_id)): ?>
																<a href="#" class="edit_btn" title="Edit"  data-enquiry-id = "<?=$message->enquiry_id?>"  data-message-id ="<?=$message->id ?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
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
														<td><?=$message->template_reference ?></td>

														<td><?=$message->schedule_date? get_scheduled_date_time_formatted($message->schedule_date, $message->schedule_hour): '' ?></td>

														<?php /*
														<td><?=get_message_date_formatted_dmy_his(mysql_date_to_utc($message->modified, $this->config->item('MYSQL_TZ_OFFSET')))?></td>
														*/ ?>
														<td><?=$message->sent_ts > 0 ? utc_to_london_formatted_dmyhi($message->sent_ts): ''?></td>
															<td><?=$message->open_count ?></td>



														<td><?=get_campaign_message_status_label($message->status_id)?></td>
														<td>
															<a href="<?=site_url("enquiry/view_message/".$message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>

															<?php if (get_can_edit_campaign_message($message->status_id)): ?>
																<a href="#" class="edit_btn" title="Edit"  data-enquiry-id = "<?=$message->enquiry_id?>"  data-message-id ="<?=$message->id ?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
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

				</div><!-- End of row -->

	    </section>
				<?php echo isset($pagination_block)? $pagination_block : ''?>

				<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
					<span id="dlg" class="closeable_dlg"></span>
				</form>
