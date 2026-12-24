
<div class="pagetitle">
	<h1>Enquiries</h1>
</div>
<?php show_flash_message()?>
<?=$search_block?>
<?php show_errors($errors)?>




<section class="section dashboard">
	<h5 class="card-title mb-1"> </h5>


	<div class="row">

		<!-- Left side columns -->
		<div class="col-lg-12">
			<div class="row">
				<!-- Recent Sales -->
				<div class="col-12" >
					<div class="card recent-sales overflow-auto" >


							<div class="card-body sortable searchable fixed-columns" >
								<div class="row">
									<div class="col-4">
										<?php if (empty($records)): ?>
											<?php show_info("No records found") ?>
										<?php else: ?>
											<h5 class="card-title">
												<span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span>
											</h5>
										<?php endif;?>
									</div>

									<div class="col-7">
										<!-- style="padding: 20px 0 15px 0;" -->
										<div  class="pt-4">


											<?php /* if (get_is_admin()): */ ?>
						          <input type="radio"  name="enquiry_completion_status"   value="<?=Enquiries::FILTER_COMPLETED?>"  <?=$selected_completion_status_filter == Enquiries::FILTER_COMPLETED ? 'checked': ''?>/> Completed
						          <input type="radio"  name="enquiry_completion_status"   value="<?=Enquiries::FILTER_NOT_COMPLETED?>"  class="ms-2" <?=$selected_completion_status_filter == Enquiries::FILTER_NOT_COMPLETED ? 'checked': ''?>/> Not Completed
											<input type="radio"  name="enquiry_completion_status"   value="<?=Enquiries::FILTER_ALL?>"  class="ms-2" <?=!$selected_completion_status_filter || $selected_completion_status_filter == Enquiries::FILTER_ALL ? 'checked': ''?>/> All
											<?php /*endif; */ ?>

										</div>
						     </div>
									<div class="col-1">
                    <?php if (get_is_admin()): ?>
									   <a  class="export-link"  href="<?=site_url("enquiry/export")?>" >Export</a>
                   <?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<?php if (!empty($records)): ?>
										<thead>
											<tr>
												<th scope="col"></th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Enquiry Number
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "created");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Enquiry Date
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Company
													</a>
												</th>

												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_name");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/contact_name/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Contact
													</a>
												</th>
												<th scope="col">

													<?php $link_obj =get_link_obj($sort_col, $sort_order, "has_linkedin_profile");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/has_linkedin_profile/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Linkedin
													</a>


												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "job_title");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/job_title/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Job Title
													</a>
												</th>


												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Email
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Phone
													</a>
												</th>
												<th scope="col">
													Address
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "country");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/country/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Country
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "postcode");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/postcode/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Postcode
													</a>
												</th>

												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "industry");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/industry/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Industry
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "interest");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/interest/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Interest
													</a>
												</th>

												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "lead");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/lead/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Lead
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "vrm");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/vrm/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Registration Number
													</a>
												</th>
												<th scope="col">
													Message
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Customer Number
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "is_completed");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/is_completed/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Completed
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "agent_name");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/agent_name/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														CVE Agent
													</a>
												</th>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "agent_action");?>
													<a href="<?= base_url('enquiry/index').'/sort_col/agent_action/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Agent Action
													</a>
												</th>
												<th scope="col"></th>
											</tr>
										</thead>
								<?php endif; ?>
									<tbody>
										<?php foreach ($records as $enquiry):?>
											<tr>
												<td>
														<a title="notes" href="<?=site_url('enquiry/notes/'.$enquiry->id)?>"><i  class="bi bi-stickies ms-2"></i></a>
														<a title="messages" href="<?=site_url('enquiry/list_messages/'.$enquiry->id)?>"><i  class="bi bi-envelope ms-2"></i></a>
														<a title="mms" href="<?=site_url('enquiry/list_short_messages/'.$enquiry->id.'/any/'.MESSAGE_TYPE_MMS)?>"><i  class="bi bi-chat-left-text ms-2"></i></a>
														<a title="whatsapp" href="<?=site_url('enquiry/list_short_messages/'.$enquiry->id.'/any/'.MESSAGE_TYPE_WHATSAPP)?>"><i  class="bi bi-whatsapp ms-2"></i></a>

														<a href="#" class="edit_enquiry_btn" title="Edit" data-id="<?=$enquiry->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
														<a href="#" title="Delete" class="delete_enquiry_btn" data-id="<?=$enquiry->id?>" ><i  class="bi bi-trash ms-2 "></i></a>

													</td>
												<td><?=get_enquiry_number_formatted($enquiry->id) ?></td>
												<td><?=$enquiry->api_ts ? utc_to_london_formatted_dmyhi($enquiry->api_ts): utc_to_london_formatted_dmyhi(strtotime($enquiry->created)) ?></td>
												<td>

													<?php if (!$enquiry->customer_id): ?>
														<?=ucwords_null($enquiry->company)?>
													<?php else: ?>
														<a  href="<?=site_url('customer/details/'.$enquiry->customer_id)?>">
															<?=ucwords_null($enquiry->company)?>
														</a>
													<?php endif; ?>

												</td>
												<td><?=$enquiry->contact_name ? ucwords_null($enquiry->contact_name ) : ''?></td>
												<td>

							             <?= has_linkedin_profile_to_label($enquiry->has_linkedin_profile)?>

							              <?php if ($enquiry->has_linkedin_profile == VALUE_YES || $enquiry->has_linkedin_profile == VALUE_MAYBE): ?>
							                <a class="ms-3" target="_blank" href="<?=get_linkedin_profile_href($enquiry->company, $enquiry->contact_name)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
							              <?php endif; ?>



												</td>
												<td><?=ucwords_null($enquiry->job_title) ?></td>
												<td><?=$enquiry->email ?></td>
												<td><?=$enquiry->phone?></td>
												<td><?=$enquiry->address ?></td>
												<td><?=ucwords_null($enquiry->country) ?></td>
												<td><?=$enquiry->postcode ?></td>
												<td><?=$enquiry->industry ?></td>
												<td><?=$enquiry->interest ?></td>
												<td><?=$enquiry->lead ?></td>
												<td><?=$enquiry->vrm ?></td>
												<td><?=$enquiry->message ?></td>
												<td>
													<?php if ($enquiry->customer_id): ?>
	 												 <a target="_blank" href="<?=get_customer_view_url()."?q=".$enquiry->customer_id?>"><?=$enquiry->customer_id?></a>
	 											 <?php endif; ?>
												</td>
												<td><?=$enquiry->is_completed == VALUE_YES ? 'Yes': 'No' ?></td>
												<td>



													<?php if( $enquiry->user_id && ($enquiry->user_id != get_user_id()) && get_is_admin()): ?>
														<a target="_blank" href="<?=site_url("dashboard/index/".$enquiry->user_id)?>" >
															<img style="width:32px;" src="<?=get_profile_image_url($enquiry->user_id)?>" />
															<?= ucwords_null($enquiry->agent_name)?>

														</a>
													<?php else: ?>
														<img style="width:32px;" src="<?=get_profile_image_url($enquiry->user_id)?>" />
														<?= ucwords_null($enquiry->agent_name)?>
													<?php endif; ?>
												</td>
												<td><?=$enquiry->agent_action ?></td>

												<td>
														<a title="notes" href="<?=site_url('enquiry/notes/'.$enquiry->id)?>"><i  class="bi bi-stickies ms-2"></i></a>
														<a title="messages" href="<?=site_url('enquiry/list_messages/'.$enquiry->id)?>"><i  class="bi bi-envelope ms-2"></i></a>

														<a title="mms" href="<?=site_url('enquiry/list_short_messages/'.$enquiry->id.'/any/'.MESSAGE_TYPE_MMS)?>"><i  class="bi bi-chat-left-text ms-2"></i></a>
														<a title="whatsapp" href="<?=site_url('enquiry/list_short_messages/'.$enquiry->id.'/any/'.MESSAGE_TYPE_WHATSAPP)?>"><i  class="bi bi-whatsapp ms-2"></i></a>

														<a href="#" class="edit_enquiry_btn" title="Edit" data-id="<?=$enquiry->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
														<a href="#" title="Delete" class="delete_enquiry_btn" data-id="<?=$enquiry->id?>" ><i  class="bi bi-trash ms-2 "></i></a>

													</td>

												</tr>
											<?php endforeach; ?>

										</tbody>
									</table>

								</div> <!-- end of card body -->



						</div>
					</div><!-- End Recent Sales -->
				</div>
			</div><!-- End Left side columns -->


		</div><!-- End Right side columns -->


</section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>
			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
