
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
<div class="pagetitle">
	<?php $grade_type_label = get_customer_grade_category_label($grade_type);
	$country_type_label = get_customer_country_type_label($customer_country);
	$country_type_label_str = $country_type_label ? " ($country_type_label)" : "";
	?>
	<h1>Lapsed Stage <?=$stage?> <?=$grade_type_label ? "~ $grade_type_label" : ""?><?=$country_type_label_str?></h1>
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
									<div class="col-4">
										<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span>
											<span class="badge bg-warning text-dark" id="selected_customer_ids_label" ><?=$selected_customer_ids_label?></span>
										</h5>
									</div>

									<div class="col-7">
										<!-- style="padding: 20px 0 15px 0;" -->
										<div  class="pt-4">


						          <input type="checkbox"  id="show_latest_order_closed_date_column"  value="<?=Settings::LAPSED_CUSTOMER_SHOW_LATEST_ORDER_CLOSED_DATE_COLUMN?>"  <?=$show_latest_order_closed_date_column == VALUE_YES ? 'checked': ''?>/> Latest Order Closed Date
						          <input type="checkbox"  id="show_latest_note_date_column"  value="<?=Settings::LAPSED_CUSTOMER_SHOW_LATEST_NOTE_DATE_COLUMN?>"  class="ms-2" <?=$show_latest_note_date_column == VALUE_YES ? 'checked': ''?>/> Latest Note Date
											<input type="checkbox"  id="show_latest_message_date_column"  value="<?=Settings::LAPSED_CUSTOMER_SHOW_LATEST_MESSAGE_DATE_COLUMN?>"  class="ms-2" <?=$show_latest_message_date_column == VALUE_YES ? 'checked': ''?>/> Latest Message Date


										</div>
						     </div>

									<div class="col-1">
										<?php if (get_is_admin()): ?>
											<a  class="export-link"  href="<?=site_url("export/lapsed_customers/".$stage.'/'.$grade_type.'/'.$customer_country)?>" >Export</a>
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
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.company");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.first_name");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.email");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.account_type");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.customer_type");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.id");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.shipping_country");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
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
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.total_spend");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.total_spend/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Total Spend
												</a>
											</th>

											<?php if($show_latest_order_closed_date_column == VALUE_YES): ?>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.latest_order_closed_ts");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.latest_order_closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Latest Order Closed Date
												</a>
											</th>
										<?php endif; ?>

										<?php if ($show_latest_note_date_column == VALUE_YES): ?>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.latest_note_ts");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.latest_note_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Latest Note Date
												</a>
											</th>
											<?php endif; ?>


											<?php if ($show_latest_message_date_column == VALUE_YES): ?>
												<th scope="col">
													  <?php $link_obj =get_link_obj($sort_col, $sort_order, "latest_message_ts");?>
														<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/latest_message_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Latest Message Date
														</a>
												</th>
										  <?php endif; ?>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.lapsed_stage_ts");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.lapsed_stage_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Lapsed
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.email_reference_90");?>
												<a href="<?= base_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country).'/sort_col/customers.email_reference_90/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email Ref. Last 90 Days
												</a>
											</th>

											<th scope="col">
													Fleet
											</th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $customer):?>
											<tr>
												<td>
													<input type="checkbox"  name="ids[]" class="customer-id-cbx"  value="<?=$cbx_value_key?>|<?=$customer->id?>" <?= in_array($customer->id, $selected_customer_ids) ? "checked" : ""?> >
												</td>

												<td>
													<a href="<?=site_url("customer/details/".$customer->id)?>">
														<?=$customer->company ? ucwords_null($customer->company) : ''?>
													</a>
											  </td>


												<td><?=$customer->first_name ? ucwords_null($customer->first_name ." ". $customer->last_name) : ''?></td>
												<td><?=$customer->email ?></td>
												<?php $o = get_customer_grade($customer->account_type); ?>
												<td><?=$o->label?></td>
												<td><?=$customer->customer_type?></td>
												<td><a target="_blank" href="<?=get_customer_view_url()."?q=".$customer->id?>"><?=$customer->id?></a> </td>
												<td><?=get_customer_country($customer)?></td>


												<td><?=$customer->performance_badge?></td>
												<td><?=$customer->score_badge?></td>
												<td><?=number_format($customer->total_spend, 2)?></td>
												<?php if($show_latest_order_closed_date_column == VALUE_YES): ?>
													<td><?=$customer->latest_order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($customer->latest_order_closed_ts): 'na'?></td>
												<?php endif; ?>

												<?php if ($show_latest_note_date_column == VALUE_YES): ?>
													<td><?=$customer->latest_note_ts > 0 ? utc_to_london_formatted_dmyhi($customer->latest_note_ts): 'na'?></td>
												<?php endif; ?>

												<?php if ($show_latest_message_date_column == VALUE_YES): ?>
													<td><?=$customer->latest_message_ts > 0 ? utc_to_london_formatted_dmyhi($customer->latest_message_ts): 'na'?></td>
												<?php endif; ?>

												<td><?=$customer->lapsed_duration_label ?> </td>
												<td><?=$customer->email_reference_90 ?> </td>

												<td><?=@implode(", ", get_customer_fleets($customer))?></td>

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

						             <form action="<?=site_url('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country)?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						               <div class="row pt-3">
														 	 	<input type="hidden" name="selected_customer_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >
																<input type="hidden" name="selected_message_template_id" id ="selected_message_template_id" value="<?=$selected_message_template_id?>" >
																<input type="hidden" name="selected_sender_id" id ="selected_sender_id" value="<?=$selected_sender_id?>" >


																<div class="col-12 col-sm-4">
															 			<button type="submit" onclick="return confirm_send_mail()" class="btn btn-primary" name="send_lapsed_emails" value="send_lapsed_emails" title="send lapsed emails" >Send  Emails</button>
														 		</div>
																<div class="col-12 col-sm-4">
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
																<div class="col-12 col-sm-4">
															 	 <button type="submit"  onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0" name="skip_lapsed_emails" value="skip_lapsed_emails" title="skip lapsed emails" >Skip 10+ Days</button>
														 	</div>
														</div> <!--end of row -->
													 </form>
												 </div>
											</div>
									</div>
						</section>
				<?php endif; ?>
