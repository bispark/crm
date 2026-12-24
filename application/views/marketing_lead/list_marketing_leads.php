
<div class="pagetitle">
	<h1>Marketing Leads</h1>
</div>
<?php show_flash_message()?>
<?=$search_block?>
<?php show_errors($errors)?>




<section class="section dashboard">
	<div class="d-flex flex-row-reverse mb-3">
  	<div class="p-2">
			<a     href="<?=site_url("marketing_lead/upload")?>" >Import</a> |
			<a   href="<?=site_url("marketing_lead/upload")?>" >Import Logs</a>
		</div>
	</div>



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
												<a href="<?= base_url('marketing_lead/index').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Lead #
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "created");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Date
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_name");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/contact_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>
											<th scope="col">

												<?php $link_obj =get_link_obj($sort_col, $sort_order, "has_linkedin_profile");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/has_linkedin_profile/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Linkedin
												</a>


											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "job_title");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/job_title/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Job Title
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Phone
												</a>
											</th>
											<th scope="col">
												Address
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "city");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/city/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													City
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "country");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "postcode");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/postcode/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Postcode
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "industry");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/industry/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Industry
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "vehicles");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/vehicles/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Vehicles
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "campaign_name");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/campaign_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Campaign
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "sites");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/sites/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Sites
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "is_completed");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/is_completed/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Completed
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "agent_action");?>
												<a href="<?= base_url('marketing_lead/index').'/sort_col/agent_action/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Agent Action
												</a>
											</th>
											<th scope="col"></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $marketing_lead):?>
											<tr>
												<td>
														<a title="notes" href="<?=site_url('marketing_lead/notes/'.$marketing_lead->id)?>"><i  class="bi bi-stickies ms-2"></i></a>
														<a href="#" class="edit_btn" title="Edit" data-id = "<?=$marketing_lead->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
														<a href="#" title="Delete" class="delete_btn"  data-id = "<?=$marketing_lead->id?>" ><i  class="bi bi-trash ms-2 "></i></a>

													</td>
												<td><?=get_marketing_lead_number_formatted($marketing_lead->id) ?></td>
												<td><?=$marketing_lead->created ? utc_to_london_formatted_dmyhi(strtotime($marketing_lead->created)): '' ?></td>
												<td>

													<?php if (!$marketing_lead->customer_id): ?>
														<?=ucwords_null($marketing_lead->company)?>
													<?php else: ?>
														<a  href="<?=site_url('customer/details/'.$marketing_lead->customer_id)?>">
															<?=ucwords_null($marketing_lead->company)?>
														</a>
													<?php endif; ?>

												</td>
												<td><?=$marketing_lead->contact_name ? ucwords_null($marketing_lead->contact_name ) : ''?></td>
												<td>

							              <?php if($marketing_lead): ?>
							                <?php  if($marketing_lead->has_linkedin_profile == VALUE_YES):?>
							                  Yes
							                <?php endif; ?>
							                <?php  if($marketing_lead->has_linkedin_profile == VALUE_NO):?>
							                  No
							                <?php endif; ?>
							                <?php  if($marketing_lead->has_linkedin_profile == VALUE_MAYBE):?>
							                  Invited
							                <?php endif; ?>

							              <?php endif; ?>

							              <?php if ($marketing_lead->has_linkedin_profile == VALUE_YES || $marketing_lead->has_linkedin_profile == VALUE_MAYBE): ?>
							                <a class="ms-3" target="_blank" href="<?=get_linkedin_profile_href($marketing_lead->company, $marketing_lead->contact_name)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
							              <?php endif; ?>



												</td>
												<td><?=ucwords_null($marketing_lead->job_title) ?></td>
												<td><?=$marketing_lead->email ?></td>
												<td><?=$marketing_lead->phone?></td>
												<td><?=$marketing_lead->address ?></td>
												<td><?=ucwords_null($marketing_lead->city) ?></td>
												<td><?=ucwords_null($marketing_lead->country) ?></td>
												<td><?=$marketing_lead->postcode ?></td>
												<td><?=$marketing_lead->industry ?></td>
												<td><?=$marketing_lead->vehicles ?></td>
												<td><?=$marketing_lead->campaign_name ?></td>
												<td><?=$marketing_lead->sites ?></td>

												<td>
													<?php if ($marketing_lead->customer_id): ?>
	 												 <a target="_blank" href="<?=get_customer_view_url()."?q=".$marketing_lead->customer_id?>"><?=$marketing_lead->customer_id?></a>
	 											 <?php endif; ?>
												</td>
												<td><?=$marketing_lead->is_completed == VALUE_YES ? 'Yes': 'No' ?></td>
												<td><?=$marketing_lead->agent_action ?></td>

												<td>
														<a title="notes" href="<?=site_url('marketing_lead/notes/'.$marketing_lead->id)?>"><i  class="bi bi-stickies ms-2"></i></a>
														<a href="#" class="edit_btn" title="Edit" data-id = "<?=$marketing_lead->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
														<a href="#" title="Delete" class="delete_btn"  data-id = "<?=$marketing_lead->id?>" ><i  class="bi bi-trash ms-2 "></i></a>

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
