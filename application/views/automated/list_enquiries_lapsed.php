
<script >
	var CBX_VALUE_KEY = "<?= $cbx_value_key ?>";
</script>

<?php
$selected_enquiry_ids = get_selected_entity_ids($cbx_value_key);
$selected_enquiry_ids_label = "";
if(count($selected_enquiry_ids) > 0) {
	$selected_enquiry_ids_label = count($selected_enquiry_ids)." selected";
}
?>
<div class="pagetitle">
	<h1>Lapsed Enquiries</h1>
</div>

<?php if (!empty($records)): ?>
	<?=$template_selection_block?>
<?php endif; ?>

<section class="section ">

        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
						<div class="row mb-3">

							<div class="col-12 col-sm-3 ">
								<div class="form-check mt-4 ">
									 <label class="col-form-label" for="country_filter">
										 Filter By Country
									 </label>
									 <select name="country_filter" id= "country_filter"  class="form-select" aria-label="" >
                      <option  value="" <?=!$country_filter? "selected" : ""?>>All </option>
                     <?php foreach ($enquiry_countries as $country): ?>
											 <?php
											 if(!$country) {
												 continue;
											 }
											 ?>
                       <option  value="<?=$country?>" <?=$country_filter == $country ? "selected" : ""?>><?=$country?></option>
                     <?php endforeach; ?>
                   </select>
								 </div>
							</div>



							<div class="col-12 col-sm-3 ">
								<div class="form-check mt-4 ">
									 <input class="form-check-input " type="checkbox" id="hide_enquiries_having_email_address" value="<?=Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_EMAIL_ADDRESS?>"  <?=$hide_enquiries_having_email_address == VALUE_YES ? 'checked': ''?> >
									 <label class="form-check-label" for="hide_enquiries_having_email_address">
										 Hide enquiries having email address.
									 </label>
								 </div>
							</div>

							<div class="col-12 col-sm-3 ">
								<div class="form-check mt-4 ">
									 <input class="form-check-input " type="checkbox" id="hide_enquiries_having_no_email_address" value="<?=Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_NO_EMAIL_ADDRESS?>"  <?=$hide_enquiries_having_no_email_address == VALUE_YES ? 'checked': ''?> >
									 <label class="form-check-label" for="hide_enquiries_having_no_email_address">
										 Hide enquiries having no email address.
									 </label>
								 </div>
							</div>

							<div class="col-12 col-sm-3 ">
								<div class="form-check mt-4 ">
									 <input class="form-check-input " type="checkbox" id="hide_enquiries_linked_to_customers" value="<?=Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_LINKED_TO_CUSTOMERS?>"  <?=$hide_enquiries_linked_to_customers == VALUE_YES ? 'checked': ''?> >
									 <label class="form-check-label" for="hide_enquiries_linked_to_customers">
										 Hide enquiries linked to customers.
									 </label>
								 </div>
							</div>


						</div> <!--end of row -->
					</div> <!-- end o card body-->
				</div> <!-- end o card-->
</section>


<?php show_flash_message()?>


<?php show_errors($errors)?>


<?php if (!empty($records)): ?>
	<?=$enquiries_lapsed_action_buttons_block_top?>
<?php endif; ?>

<section class="section dashboard">
	<h5 class="card-title"> </h5>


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
										<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span>
											<span class="badge bg-warning text-dark" id="selected_enquiry_ids_label" ><?=$selected_enquiry_ids_label?></span>
										</h5>
									</div>

									<div class="col-6">
										<?php if (get_is_admin()): ?>
											<a  class="export-link"  href="<?=site_url("export/lapsed_enquiries")?>" >Export</a>
										<?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>
											<th scope="col">
												<input type="checkbox"  name="select_all"   id="select_all" >
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.company");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.contact_name");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.contact_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.id");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Enquiry Number
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.api_ts");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.api_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Enquiry Date
												</a>
											</th>
											<th scope="col">

												<?php $link_obj =get_link_obj($sort_col, $sort_order, "has_linkedin_profile");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/has_linkedin_profile/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Linkedin
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "job_title");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/job_title/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Job Title
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.email");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>
											<th scope="col">
												Email Present Anywhere Else
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.phone");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Phone
												</a>
											</th>
											<th scope="col">
											 Address
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.country");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.postcode");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.postcode/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Postcode
												</a>
											</th>



											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.industry");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.industry/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Industry
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.interest");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.interest/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Interest
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.vrm");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.vrm/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Registration Number
												</a>
											</th>
											<th scope="col">
												Message
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.is_completed");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.is_completed/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Completed
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "enquiries.agent_action");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/enquiries.agent_action/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Agent Action
												</a>
											</th>
											<th scope="col">
												  <?php $link_obj =get_link_obj($sort_col, $sort_order, "latest_message_ts");?>
													<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/latest_message_ts/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Latest Message Date
													</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email_reference_90");?>
												<a href="<?= base_url('automated/lapsed_enquiries').'/sort_col/email_reference_90/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email Ref. Last 90 Days
												</a>
											</th>

											<th scope="col">
												Notes
											</th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $enquiry):?>
											<tr>
												<td>
													<input type="checkbox"  name="ids[]" class="enquiry-id-cbx"  value="<?=$cbx_value_key?>|<?=$enquiry->id?>" <?= in_array($enquiry->id, $selected_enquiry_ids) ? "checked" : ""?> >
												</td>

												<td><?=$enquiry->company ? ucwords_null($enquiry->company) : ''?>

													<?=$enquiry->customer_id?>
												</td>
												<td><?=$enquiry->contact_name ? ucwords_null($enquiry->contact_name ) : ''?></td>
												<td><?=get_enquiry_number_formatted($enquiry->id) ?></td>
												<td><?=$enquiry->api_ts ? utc_to_london_formatted_dmyhi($enquiry->api_ts): utc_to_london_formatted_dmyhi(strtotime($enquiry->created))?> </td>

												<td> <?= has_linkedin_profile_to_label($enquiry->has_linkedin_profile)?> </td>
												<td><?=ucwords_null($enquiry->job_title) ?></td>

												<td><?=$enquiry->email ?></td>
												<td><?=$enquiry->has_email_else_where ? 'Yes' : 'No' ?></td>
												<td><?=$enquiry->phone?></td>
												<td><?=$enquiry->address ?></td>
												<td><?=ucwords_null($enquiry->country) ?></td>
												<td><?=$enquiry->postcode ?></td>
												<td><?=$enquiry->industry ?></td>
												<td><?=$enquiry->interest ?></td>
												<td><?=$enquiry->vrm ?></td>
												<td  role="button" class="link-primary show-enquiry-btn" data-id = "<?=$enquiry->id?>"><?=$enquiry->message ?></td>
												<td><?=$enquiry->is_completed == VALUE_YES ? 'Yes': 'No' ?></td>
												<td><?=$enquiry->agent_action ?></td>
												<td><?=$enquiry->latest_message_ts > 0 ? utc_to_london_formatted_dmyhi($enquiry->latest_message_ts): 'na'?>
												<td><?=$enquiry->email_reference_90 ?> </td>
												<td>
												 <a href="#" class="edit_lapsed_enquiry_note_btn" title="Edit" data-enquiry_id="<?=$enquiry->id?>">
								           <i style="margin-left:10px" class="bi bi-pencil-square"></i>
								         </a>
												 <?php if ($enquiry->note): ?>
													 <?=$enquiry->note?>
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

</section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>
			<?php if (!empty($records)): ?>
				<?=$enquiries_lapsed_action_buttons_block_bottom?>
				<?php /*
						<section class="section ">
						     <div class="row">
						        <div class="card ">
						          <div class="card-body">

						             <form action="<?=site_url('automated/lapsed_enquiries')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						               <div class="row pt-3">
														 	 	<input type="hidden" name="selected_enquiry_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >
																<input type="hidden" name="selected_message_template_id" id ="selected_message_template_id" value="<?=$selected_message_template_id?>" >
																<input type="hidden" name="selected_sender_id" id ="selected_sender_id" value="<?=$selected_sender_id?>" >


																<div class="col-12 col-sm-3">
															 			<button type="submit" onclick="return confirm_send_mail()" class="btn btn-primary" name="send_lapsed_emails" value="send_lapsed_emails" title="send lapsed emails" >Send  Emails</button>
														 		</div>
																<div class="col-12 col-sm-3">
																	<div class="row pb-3" id="schedule_block" style="display:none;">
											               <div class="col-6">
											                <input type="date" name="schedule_date" id="schedule_date" class="form-control"  value="<?=date('Y-m-d')?>" />
											               </div>
											              <div class="col-4">
											                   <select name="schedule_hour" id="schedule_hour"  class="form-select">
																					 <?php $default_schedule_hour = get_default_schedule_hour(); ?>
																					 <?php for ($i=1; $i <= 24; $i++): ?>
											                       <?php $label = ($i > 12) ?  str_pad(($i - 12),2,"0",STR_PAD_LEFT). " PM" : str_pad($i,2,"0",STR_PAD_LEFT). " AM"; ?>
											                       <option <?=$i == $default_schedule_hour ? 'selected': ''?> value="<?=$i?>"><?=$label?></option>
											                     <?php endfor; ?>

											                    </select>
											              </div>
											            </div><!-- end of row -->
															 		<button type="submit" onclick="return schedule_action()" class="btn btn-primary mt-2 mt-sm-0" name="schedule_lapsed_emails" value="schedule_lapsed_emails" title="schedule lapsed emails" ><span id="schedule_btn_label">Schedule</span></button>
														 		</div>
																<div class="col-12 col-sm-3">
															 	 <button type="submit"  onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0" name="skip_lapsed_emails" value="skip_lapsed_emails" title="skip lapsed emails" >Skip 10+ Days</button>
														 	  </div>

																<div class="col-12 col-sm-3">
															 	 <button type="submit"  onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0" name="exclude_from_lapsed" value="exclude_from_lapsed" title="exclude from lapsed campaign" >Exclude from Lapsed</button>
														 	  </div>
														</div> <!--end of row -->
													 </form>
												 </div>
											</div>
									</div>
						</section>
						*/ ?>
				<?php endif; ?>


				<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
					<span id="dlg" class="closeable_dlg"></span>
				</form>
