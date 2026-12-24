
<script >
	var CBX_VALUE_KEY = "<?= $cbx_value_key ?>";
</script>
<?php
$selected_customer_ids = get_selected_entity_ids($cbx_value_key);
$selected_customer_ids_label = "";
if(count($selected_customer_ids) > 0) {
	$selected_customer_ids_label = count($selected_customer_ids)." selected";
}
?>

<div class="d-flex justify-content-between align-items-center">
	<div class="pagetitle">
		<h1><?=$page_title?></h1>
	</div>
	<div class="row mb-3">
		<div class="col-12 text-end">
			<div class="btn-group float-end" role="group" aria-label="followup by customer number or by lead info">
				<input type="radio" class="btn-check" name="message_type_id" value="<?=MESSAGE_TYPE_EMAIL?>" id="by_email" autocomplete="off"
				onclick="window.location.href='<?=site_url('automated/welcome/'.$stage.'/'.MESSAGE_TYPE_EMAIL)?>'" <?=$message_type_id == MESSAGE_TYPE_EMAIL ? 'checked' : ''?>>
				<label class="btn btn-outline-primary" for="by_email">Email</label>

				<input type="radio" class="btn-check" name="message_type_id"  value="<?=MESSAGE_TYPE_MMS?>" id="by_mms" autocomplete="off"
				onclick="window.location.href='<?=site_url('automated/welcome/'.$stage.'/'.MESSAGE_TYPE_MMS)?>'" <?=$message_type_id == MESSAGE_TYPE_MMS ? 'checked' : ''?>>
				<label class="btn btn-outline-primary" for="by_mms">SMS</label>


				<input type="radio" class="btn-check" name="message_type_id"  value="<?=MESSAGE_TYPE_WHATSAPP?>" id="by_whatsapp" autocomplete="off"
				onclick="window.location.href='<?=site_url('automated/welcome/'.$stage.'/'.MESSAGE_TYPE_WHATSAPP)?>'" <?=$message_type_id == MESSAGE_TYPE_WHATSAPP ? 'checked' : ''?>>
				<label class="btn btn-outline-primary" for="by_whatsapp">WhatsApp</label>
			</div>
		</div> <!--end of col -->
	</div>
</div>

<?php if (!empty($records)): ?>
	<?=$template_selection_block?>
<?php endif; ?>

<?php show_flash_message()?>


<?php show_errors($errors)?>




<section class="section dashboard">

	<?=$legend_block?>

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
											<span class="badge bg-warning text-dark" id="selected_customer_ids_label" ><?=$selected_customer_ids_label?></span>
										</h5>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>
											<th scope="col">
												<input type="checkbox"  name="select_all"   id="select_all" >
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Phone
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_type");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_country");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>
											<th scope="col">
													Performance
											</th>

											<th scope="col">
													Frequency
											</th>
											<th scope="col">
													Service Type
											</th>
											<th scope="col">

													Vehicle Make
											</th>
											<th scope="col">

													Product Term
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "latest_order_closed_ts");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/latest_order_closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Latest Order Closed Date
												</a>
											</th>

											<?php if ($stage == Customers::WELCOME_STAGE_2): ?>
												<th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "email_reference_90");?>
													<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/email_reference_90/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Email Ref. Last 90 Days
													</a>
												</th>
										<?php endif; ?>

										<?php if ($stage == Customers::WELCOME_STAGE_3): ?>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "welcome_email_ts");?>
												<a href="<?= base_url('automated/welcome/'.$stage.'/'.$message_type_id).'/sort_col/welcome_email_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Last Welcome Email
												</a>
											</th>
									<?php endif; ?>

											<th scope="col"></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $customer):?>
											<tr>
												<td>
													<input type="checkbox"  name="ids[]" class="customer-id-cbx"  value="<?=$cbx_value_key?>|<?=$customer->id?>" <?= in_array($customer->id, get_selected_entity_ids($cbx_value_key)) ? "checked" : ""?> >
												</td>
												<td>
													<a href="<?=site_url("customer/details/".$customer->id)?>">
														<?=$customer->company ? ucwords_null($customer->company) : ''?>
													</a> <br>

											  </td>


												<td><?=$customer->first_name ? ucwords_null($customer->first_name ." ". $customer->last_name) : ''?></td>
												<td><?=$customer->email ?></td>
												<td><?=get_customer_phones($customer) ?></td>
												<?php $o = get_customer_grade($customer->account_type); ?>
												<td><?=$o->label?></td>
												<td><?=$customer->customer_type ?></td>
												<td><a target="_blank" href="<?=get_customer_view_url()."?q=".$customer->id?>"><?=$customer->id?></a> </td>
												<td><?=$customer->billing_country ? $customer->billing_country : $customer->shipping_country?></td>
												<td><?=$customer->performance_badge?></td>
												<td><?=$customer->score_badge?></td>
												<td>
												<a target="_blank" href="<?=get_order_view_url()."/".$customer->latest_order_id?>"  title="Edit"  ><i  class="bi bi-pencil-square"></i></a>
												<?=ucwords_null ($customer->service_type)?>
												</td>
												<td><?=ucwords_null ($customer->vehicle_type)?> </td>
												<td><?=ucwords_null ($customer->product_term)?> </td>

												<td><?=$customer->latest_order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($customer->latest_order_closed_ts): 'na'?></td>
												<?php if ($stage == Customers::WELCOME_STAGE_2): ?>
													<td><?=$customer->email_reference_90 ?> </td>
												<?php endif; ?>

												<?php if ($stage == Customers::WELCOME_STAGE_3): ?>
													<?php
													$n_days = 0;
													if ($customer->welcome_email_ts  > 0) {
														$n_days = floor ( (time() - $customer->welcome_email_ts)/(24*60*60));
													}
													$unit = $n_days  > 1 ? 'Days' : 'Day';
													?>
													<td><?=$n_days  > 0 ? $n_days. " $unit" : ($customer->welcome_email_ts > 0 ? 'Today' : '')?></td>
												<?php endif; ?>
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
			<section class="section ">
			     <div class="row">
			        <div class="card ">
			          <div class="card-body">

			             <form action="<?=site_url('automated/welcome/'.$stage.'/'.$message_type_id)?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
			               <div class="row pt-3">
											 	 	<input type="hidden" name="selected_customer_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >
													<input type="hidden" name="selected_message_template_id" id ="selected_message_template_id" value="<?=$selected_message_template_id?>" >
													<input type="hidden" name="selected_sender_id" id ="selected_sender_id" value="<?=$selected_sender_id?>" >


													<div class="col-12 col-sm-4">
												 			<button type="submit" onclick="return confirm_send_mail()" class="btn btn-primary" name="send_welcome_emails" value="send_welcome_emails" title="send welcome emails" >Send Welcome <?=$message_type_id == MESSAGE_TYPE_EMAIL ? 'Emails' : 'Messages'?></button>
											 		</div>

													<?php if ($stage == Customers::WELCOME_STAGE_3): ?>
														<div class="col-12 col-sm-4">
													 		<button type="submit"  onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0" name="welcome_skip_till_next_order" value="welcome_skip_till_next_order" title="skip welcome emails" >Skip Till Next Order</button>
												 		</div>
												  <?php endif; ?>

													<?php if ($stage != Customers::WELCOME_STAGE_3): ?>
														<div class="col-12 col-sm-4">
													 		<button type="submit" onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0" name="set_sent_status" value="set_sent_status" title="set sent status" >Set Status as Sent</button>
												 		</div>
														<div class="col-12 col-sm-4">
													 	 <button type="submit"  onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0" name="welcome_emails_not_required" value="welcome_emails_not_required" title="Don't send welcome emails" >Don't Send</button>
												 	 </div>
												<?php endif; ?>

											</div> <!--end of row -->
										 </form>
									 </div>
								</div>
						</div>
			</section>
	<?php endif; ?>
