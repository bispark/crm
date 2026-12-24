
<div class="pagetitle">
	<h1>Leadinfo</h1>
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
												<a href="<?= base_url('leadinfo/index').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Lead Number
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_visit_ts");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/first_visit_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													 Last Visited
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_name");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/contact_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "has_linkedin_profile");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/has_linkedin_profile/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Linkedin
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "job_title");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/job_title/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Job Title
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Phone
												</a>
											</th>
											<th scope="col">
												Address
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "country");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "postcode");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/postcode/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Postcode
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "industry");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/industry/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Industry
												</a>
											</th>
											<th scope="col">
												<?php /*
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "sales_volume");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/size/sales_volume/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Sales Volume
												</a> */ ?>

												Sales Volume
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "tags");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/tags/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Tags
												</a>
											</th>
											<th scope="col">Comments</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>



											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "is_completed");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/is_completed/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Completed
												</a>
											</th>



											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "agent_action");?>
												<a href="<?= base_url('leadinfo/index').'/sort_col/agent_action/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Agent Action
												</a>
											</th>
											<th scope="col"></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $leadinfo):?>
											<tr>
												<td>
														<a title="notes" href="<?=site_url('leadinfo/notes/'.$leadinfo->id)?>"><i  class="bi bi-stickies ms-2"></i></a>
														<a href="#" class="edit_btn" title="Edit" data-id="<?=$leadinfo->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
														<a href="#" title="Delete" class="delete_btn" data-id="<?=$leadinfo->id?>" ><i  class="bi bi-trash ms-2 "></i></a>

												</td>
												<td><?=get_leadinfo_number_formatted($leadinfo->id) ?></td>
												<td><?=$leadinfo->first_visit_ts > 0 ? utc_to_london_formatted_dmyhi($leadinfo->first_visit_ts): '' ?></td>
												<td>
													<?php if (!$leadinfo->customer_id): ?>
														<?=ucwords_null($leadinfo->company)?>
													<?php else: ?>
														<a  href="<?=site_url('customer/details/'.$leadinfo->customer_id)?>">
															<?=ucwords_null($leadinfo->company)?>
														</a>
													<?php endif; ?>
												</td>
												<td><?=$leadinfo->contact_name ? ucwords_null($leadinfo->contact_name ) : ''?></td>
												<td>

							              <?php if($leadinfo): ?>
							                <?php  if($leadinfo->has_linkedin_profile == VALUE_YES):?>
							                  Yes
							                <?php endif; ?>
							                <?php  if($leadinfo->has_linkedin_profile == VALUE_NO):?>
							                  No
							                <?php endif; ?>
							                <?php  if($leadinfo->has_linkedin_profile == VALUE_MAYBE):?>
							                  Invited
							                <?php endif; ?>


							              <?php endif; ?>

							              <?php if ($leadinfo->has_linkedin_profile == VALUE_YES || $leadinfo->has_linkedin_profile == VALUE_MAYBE): ?>
							                <a class="ms-3" target="_blank" href="<?=get_linkedin_profile_href($leadinfo->company, $leadinfo->contact_name)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
							              <?php endif; ?>



												</td>
												<td><?=ucwords_null($leadinfo->job_title) ?></td>
												<td><?=$leadinfo->email ?></td>
												<td><?=$leadinfo->phone?></td>
												<td><?=$leadinfo->address1 ?></td>
												<td><?=ucwords_null($leadinfo->country) ?></td>
												<td><?=$leadinfo->postcode ?></td>
												<td><?=$leadinfo->industry ?></td>
												<td><?=$leadinfo->sales_volume ?></td>
												<td><?=$leadinfo->tags ?></td>
												<td><?=$leadinfo->comments ?></td>
												<td>
													<?php if ($leadinfo->customer_id): ?>
	 												 <a target="_blank" href="<?=get_customer_view_url()."?q=".$leadinfo->customer_id?>"><?=$leadinfo->customer_id?></a>
	 											 <?php endif; ?>
												</td>





												<td><?=$leadinfo->is_completed == VALUE_YES ? 'Yes': 'No' ?></td>
												<td><?=$leadinfo->agent_action ?></td>

												<td>
														<a title="notes" href="<?=site_url('leadinfo/notes/'.$leadinfo->id)?>"><i  class="bi bi-stickies ms-2"></i></a>
														<a href="#" class="edit_btn" title="Edit" data-id="<?=$leadinfo->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
														<a href="#" title="Delete" class="delete_btn" data-id="<?=$leadinfo->id?>" ><i  class="bi bi-trash ms-2 "></i></a>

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
