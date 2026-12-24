<?php
/*
 * Created on February 13, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>


<div class="d-flex justify-content-between align-items-center ">
	<div class="pagetitle" >
		<h1>Campaigns</h1>

	</div>


	<button type="button" class="btn btn-primary edit_btn" data-customer-id ="">+ Campaign</button>
</div>




<?php show_flash_message()?>




<section class="section dashboard mt-4">

		<div class="row">

			<!-- Left side columns -->
			<div class="col-lg-12">
				<div class="row">
					<div class="col-12" >
							<?php if (empty($records)): ?>
								<div class="card recent-sales overflow-auto mt-5" >
									<?php show_info("No campaigns found.") ?>
								</div>
							<?php else: ?>
						<div class="card recent-sales overflow-auto" >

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
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
												<a href="<?= base_url('campaign/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Campaign Name
												</a>
											</th>
											<th scope="col">Note </th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "schedule_date");?>
												<a href="<?= base_url('campaign/index').'/sort_col/schedule_date/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Schedule
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "from_name");?>
												<a href="<?= base_url('campaign/index').'/sort_col/from_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Agent (From)
												</a>
											</th>
											<th scope="col">Recipients Emails </th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "template_name");?>
												<a href="<?= base_url('campaign/index').'/sort_col/template_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Template
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "status_id");?>
												<a href="<?= base_url('campaign/index').'/sort_col/status_id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Status
												</a>
											</th>


											<th scope="col"></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $campaign):?>
											<tr>
												<td>
													<a href="<?=site_url('campaign/list_messages/'.$campaign->id)?>"><i  class="bi bi-envelope ms-2"></i></a>


													<?php if (get_can_edit_campaign($campaign->status_id,  $campaign->type_id)):?>
														<a href="#" class="edit_btn" title="Edit"  data-id = "<?=$campaign->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
													<?php endif; ?>


													<?php if (get_can_delete_campaign($campaign->status_id)): ?>
														<a href="#" title="Delete" class="delete_btn"  data-id = "<?=$campaign->id?>" ><i  class="bi bi-trash ms-2 "></i></a>
													<?php endif; ?>


												</td>

												<td>
													<?=$campaign->name ?>
												</td>
													<td><?=$campaign->note ?></td>

												<td><?=$campaign->schedule_date? get_scheduled_date_time_formatted($campaign->schedule_date, $campaign->schedule_hour): ''?></td>
												<td>
													<img style="width:32px;" src="<?=get_profile_image_url($campaign->user_id)?>" />
													<?= ucwords_null($campaign->first_name." ".$campaign->last_name)?>
												</td>
												<td ><?=$campaign->recipient_emails ?></td>
												<td><?=$campaign->template_name ?></td>
												<td><?=get_campaign_status_label($campaign->status_id)?> </td>



												<td>
													<a href="<?=site_url('campaign/list_messages/'.$campaign->id)?>"><i  class="bi bi-envelope ms-2"></i></a>


													<?php if (get_can_edit_campaign($campaign->status_id, $campaign->type_id)):?>
														<a href="#" class="edit_btn" title="Edit"  data-id = "<?=$campaign->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
													<?php endif; ?>


													<?php if (get_can_delete_campaign($campaign->status_id)): ?>
														<a href="#" title="Delete" class="delete_btn"  data-id = "<?=$campaign->id?>" ><i  class="bi bi-trash ms-2 "></i></a>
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
