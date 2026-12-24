
<script >
	var CBX_VALUE_KEY = "<?= $cbx_value_key ?>";
</script>

<?php
$selected_customer_ids = get_selected_entity_ids($cbx_value_key);
$selected_customer_ids_label = "";
if(count($selected_customer_ids) > 0) {
	$selected_customer_ids_label = count($selected_customer_ids)." selected";
}

$show_latest_order_closed_date_column = VALUE_YES;

$show_catalog_flow_template_column = VALUE_YES;
$show_latest_catalog_date_column = VALUE_YES;
$show_schedule_date_column = VALUE_YES;

?>
<style>
      .custom-checkbox .form-check-input:checked {
        background-color: red;
        border-color: red;
      }
    </style>

<div class="pagetitle">


	<h1>Auto Lapsed Catalogues </h1>
</div>


<?=$sender_selection_block?>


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
									
						     </div>

									<div class="col-4 col-sm-1">
										<?php if (get_is_admin()): ?>
											<a  class="export-link"  href="<?=site_url("auto_lapsed_catalog/export")?>" >Export</a>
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
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.first_name");?>
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.email");?>
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.account_type");?>
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.customer_type");?>
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.id");?>
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.shipping_country");?>
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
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
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.total_spend/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Total Spend
												</a>
											</th>

											<?php if($show_latest_order_closed_date_column == VALUE_YES): ?>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.latest_order_closed_ts");?>
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.latest_order_closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Latest Order Closed Date
												</a>
											</th>
										<?php endif; ?>




											<?php if ($show_latest_catalog_date_column == VALUE_YES): ?>
												<th scope="col">
													  <?php $link_obj =get_link_obj($sort_col, $sort_order, "latest_catalog_ts");?>
														<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/latest_catalog_ts/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Latest Catalogue Date
														</a>
												</th>
										  <?php endif; ?>





											<th scope="col">
													Fleet
											</th>
											<th scope="col">
													Suggested Next Catalogue Flow Template
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customers.last_catalog_flow_email_ts");?>
												<a href="<?= base_url('auto_lapsed_catalog/lapsed_customers').'/sort_col/customers.last_catalog_flow_catalog_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Suggested Next Schedule Date
												</a>
											</th>


											<?php if($show_catalog_flow_template_column == VALUE_YES): ?>
												<th scope="col">
														Catalogue Flow Template
												</th>
											<?php endif; ?>

											<?php if($show_schedule_date_column == VALUE_YES): ?>
												<th scope="col">
														Schedule Date
												</th>
											<?php endif; ?>

											<th scope="col">Catalogues Sent During Last 30 Days</th>

											<th scope="col"></th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $customer):?>
											<tr>
												<td>
													<input  type="checkbox"  name="ids[]" class="customer-id-cbx"  value="<?=$cbx_value_key?>|<?=$customer->id?>" <?= in_array($customer->id, $selected_customer_ids) ? "checked" : ""?> >
													<?php if($customer->catalog_template_name && $customer->schedule_ts > 0): ?>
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



												<?php if ($show_latest_catalog_date_column == VALUE_YES): ?>
													<td><?=$customer->latest_catalog_ts > 0 ? utc_to_london_formatted_dmyhi($customer->latest_catalog_ts): 'na'?></td>
												<?php endif; ?>




												<td><?=@implode(", ", get_customer_fleets($customer))?></td>

												<td><?=$customer->next_catalog_template_name?></td>

												<td>

													<?=date('d/m/Y', $customer->next_schedule_ts)?>
												</td>

												<?php if($show_catalog_flow_template_column == VALUE_YES): ?>
													<td><?=$customer->catalog_template_name ? $customer->catalog_template_name : 'None'?></td>
												<?php endif;?>

												<?php if($show_schedule_date_column == VALUE_YES): ?>
													<td>
														<?=$customer->schedule_ts > 0 ? date('d/m/Y', $customer->schedule_ts) : 'None'?>
													</td>
											 <?php endif;?>

											 <td>
												 <?=$customer->catalogs_sent_during_last_30_days?>
											 </td>

												<td>
													<a href="#" class="edit_customer_catalog_flow_btn" title="Edit" data-customer_id="<?=$customer->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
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

						             <form action="<?=site_url('auto_lapsed_catalog/lapsed_customers')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						               <div class="row pt-3">
														 	 	<input type="hidden" name="selected_customer_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >
																<input type="hidden" name="selected_sender_id" id ="selected_sender_id" value="<?=$selected_sender_id?>" >


																<div class="col-12 col-sm-4">
																	<button   class="btn btn-primary edit_customer_catalog_flow_btn" name="set_catalog_flow"  title="set email flow" >Set Catalogue Flow</button>

																</div>
																<div class="col-12 col-sm-4">


																	<button type="submit" onclick="return confirm_catalog_action()" class="btn btn-primary mt-2 mt-sm-0"  name="send_lapsed_catalogues" value="send_lapsed_catalogues" title="send lapsed catalogues" >Add  Catalogue Requests</button>


																</div>
																<div class="col-12 col-sm-4">
															 	 <button type="submit"  onclick="return confirm_catalog_action()" class="btn btn-primary mt-2 mt-sm-0" name="skip_lapsed_catalogs" value="skip_lapsed_catalogs" title="skip lapsed catalogues" >Skip 10+ Days</button>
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
