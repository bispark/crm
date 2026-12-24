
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
<style>
      .custom-checkbox .form-check-input:checked {
        background-color: red;
        border-color: red;
      }
    </style>

<div class="pagetitle">

<?php /*
	<h1>Auto Lapsed ~ Stage <?=$stage?> </h1>
	*/ ?>
	<h1>Auto Lapsed Reports </h1>
</div>

<?php if (!empty($records)): ?>
	<?=$sender_selection_block?>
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
									<div class="col-8 col-sm-3">
										<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span>
											<span class="badge bg-warning text-dark" id="selected_customer_ids_label" ><?=$selected_customer_ids_label?></span>
										</h5>
									</div>

									<div class="col-8 col-sm-8">
										<!-- style="padding: 20px 0 15px 0;" -->
										<div  class="pt-4">


						          <input type="checkbox"  id="show_latest_order_closed_date_column"  value="<?=Settings::LAPSED_CUSTOMER_SHOW_LATEST_ORDER_CLOSED_DATE_COLUMN?>"  <?=$show_latest_order_closed_date_column == VALUE_YES ? 'checked': ''?>/> Latest Order Closed Date
						          <input type="checkbox"  id="show_latest_note_date_column"  value="<?=Settings::LAPSED_CUSTOMER_SHOW_LATEST_NOTE_DATE_COLUMN?>"  class="ms-2" <?=$show_latest_note_date_column == VALUE_YES ? 'checked': ''?>/> Latest Note Date
											<input type="checkbox"  id="show_latest_message_date_column"  value="<?=Settings::LAPSED_CUSTOMER_SHOW_LATEST_MESSAGE_DATE_COLUMN?>"  class="ms-2" <?=$show_latest_message_date_column == VALUE_YES ? 'checked': ''?>/> Latest Message Date
											<input type="checkbox"  id="show_email_flow_template_column"  value="<?=Settings::LAPSED_CUSTOMER_SHOW_EMAIL_FLOW_TEMPLATE_COLUMN?>"  class="ms-2" <?=$show_email_flow_template_column == VALUE_YES ? 'checked': ''?>/> Email Flow Template
											<input type="checkbox"  id="show_schedule_date_column"  value="<?=Settings::LAPSED_CUSTOMER_SHOW_SCHEDULE_DATE_COLUMN?>"  class="ms-2" <?=$show_schedule_date_column == VALUE_YES ? 'checked': ''?>/> Schedule Date




										</div>
						     </div>

									<div class="col-4 col-sm-1">
										<?php if (get_is_admin()): ?>
											<a  class="export-link"  href="<?=site_url("export/auto_lapsed_customers/".$stage)?>" >Export</a>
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
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.first_name");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.email");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.account_type");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.customer_type");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.id");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.shipping_country");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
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
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.total_spend/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Total Spend
												</a>
											</th>

											<?php if($show_latest_order_closed_date_column == VALUE_YES): ?>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.latest_order_closed_ts");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.latest_order_closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Latest Order Closed Date
												</a>
											</th>
										<?php endif; ?>

										<?php if ($show_latest_note_date_column == VALUE_YES): ?>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.latest_note_ts");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.latest_note_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Latest Note Date
												</a>
											</th>
											<?php endif; ?>


											<?php if ($show_latest_message_date_column == VALUE_YES): ?>
												<th scope="col">
													  <?php $link_obj =get_link_obj($sort_col, $sort_order, "latest_message_ts");?>
														<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/latest_message_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Latest Message Date
														</a>
												</th>
										  <?php endif; ?>



											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.email_reference_90");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.email_reference_90/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email Ref. Last 90 Days
												</a>
											</th>

											<th scope="col">
													Fleet
											</th>
											<th scope="col">
													Suggested Next Email Flow Template
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.last_email_flow_email_ts");?>
												<a href="<?= base_url('auto_lapsed/lapsed_customers/'.$stage).'/sort_col/customers.last_email_flow_email_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Suggested Next Schedule Date
												</a>
											</th>


											<?php if($show_email_flow_template_column == VALUE_YES): ?>
												<th scope="col">
														Email Flow Template
												</th>
											<?php endif; ?>

											<?php if($show_schedule_date_column == VALUE_YES): ?>
												<th scope="col">
														Schedule Date
												</th>
											<?php endif; ?>

											<th scope="col"></th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $customer):?>
											<tr>
												<td>
													<input  type="checkbox"  name="ids[]" class="customer-id-cbx"  value="<?=$cbx_value_key?>|<?=$customer->id?>" <?= in_array($customer->id, $selected_customer_ids) ? "checked" : ""?> >
													<?php if($customer->message_template_name && $customer->schedule_ts > 0): ?>
														<i class="bi bi-square-fill" style="color:purple;"></i>
													<?php endif; ?>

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


												<td><?=$customer->email_reference_90 ?> </td>

												<td><?=@implode(", ", get_customer_fleets($customer))?></td>

												<td><?=$customer->next_message_template_name?></td>

												<td>

													<?=date('d/m/Y', $customer->next_schedule_ts)?>
												</td>

												<?php if($show_email_flow_template_column == VALUE_YES): ?>
													<td><?=$customer->message_template_name ? $customer->message_template_name : 'None'?></td>
												<?php endif;?>

												<?php if($show_schedule_date_column == VALUE_YES): ?>
													<td>
														<?=$customer->schedule_ts > 0 ? date('d/m/Y', $customer->schedule_ts) : 'None'?>
													</td>
											 <?php endif;?>



												<td>
													<a href="#" class="edit_customer_email_flow_btn" title="Edit" data-customer_id="<?=$customer->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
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
						<section class="section ">
						     <div class="row">
						        <div class="card ">
						          <div class="card-body">

						             <form action="<?=site_url('auto_lapsed/lapsed_customers/'.$stage)?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						               <div class="row pt-3">
														 	 	<input type="hidden" name="selected_customer_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >
																<input type="hidden" name="selected_sender_id" id ="selected_sender_id" value="<?=$selected_sender_id?>" >


																<div class="col-12 col-sm-4">
																	<button   class="btn btn-primary edit_customer_email_flow_btn" name="set_email_flow"  title="set email flow" >Set Email Flow</button>

																</div>
																<div class="col-12 col-sm-4">
																	<?php /*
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
																	*/ ?>

																	<button type="submit" onclick="return confirm_mail_action()" class="btn btn-primary mt-2 mt-sm-0"  name="send_lapsed_emails" value="send_lapsed_emails" title="send lapsed emails" >Send Emails</button>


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

				<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
					<span id="dlg" class="closeable_dlg"></span>
				</form>
