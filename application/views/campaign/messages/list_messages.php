

<div class="d-flex justify-content-between align-items-center  mt-4">
			<div class="pagetitle "><h1>Campaign Messages - <?=ucwords_null($campaign->name)?></h1>
				<nav>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?=site_url('campaign')?>">Campaigns</a></li>
						<li class="breadcrumb-item active">Campaign Messages</li>
					</ol>
				</nav>

			</div>
			<?php if (get_can_edit_campaign($campaign->status_id)): ?>
				<button type="button" class="btn btn-outline-primary edit_emails_btn" data-campaign_id = "<?=$campaign->id?>">Add Recipients Emails</button>
			<?php endif; ?>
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
													<th scope="col">From </th>
													<th scope="col">To </th>
													<th scope="col">Subject </th>
													<th scope="col">Reference</th>
													<th scope="col">Date</th>
													<th scope="col">Open Count</th>
	                        <th scope="col">Status</th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $message):?>
													<tr>
														<td>
															<a href="<?=site_url("campaign/view_message/".$message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>



															<?php if (get_can_delete_campaign($campaign->status_id) && get_can_delete_campaign_message($message->status_id)): ?>
																<a href="#" title="Delete" class="delete_btn" data-id ="<?=$message->id ?>"><i  class="bi bi-trash ms-2 "></i></a>
															<?php endif; ?>


														</td>

		                        <td>

															<?=$message->reply_to_email ?>

														</td>
														<td><?=$message->to_email ?></td>
														<td><?=$message->subject ?></td>
														<?php /*
														<td class=" text-truncate" style="max-width: 200px;">
															<?=strip_tags(substr($message->content, 0, 100));  ?>
														</td>
														*/ ?>
														<td><?=$message->template_reference ?>
														<?php /*
														<td><?=get_scheduled_date_time_formatted($campaign->schedule_date, $campaign->schedule_hour)?></td>
														*/ ?>


														<td><?=$message->sent_ts > 0 ? utc_to_london_formatted_dmyhi($message->sent_ts): ''?></td>



														<td><?=$message->open_count ?></td>
														<td><?=get_campaign_message_status_label($message->status_id)?></td>
														<td>
															<a href="<?=site_url("campaign/view_message/".$message->id)?>"><i  class="bi bi-arrow-up-right-square ms-2"></i></a>



															<?php if (get_can_delete_campaign($campaign->status_id) && get_can_delete_campaign_message($message->status_id)): ?>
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


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
