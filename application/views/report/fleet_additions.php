<?php
/*
 * Created on August 22, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<script >
	var CBX_VALUE_KEY = "<?= $cbx_value_key ?>";
</script>

<?php
$selected_fleet_addition_ids = get_selected_entity_ids($cbx_value_key);
$selected_fleet_addition_ids_label = "";
if(count($selected_fleet_addition_ids) > 0) {
	$selected_fleet_addition_ids_label = count($selected_fleet_addition_ids)." selected";

}
?>
<div class="pagetitle"><h1>Fleet Additions</h1></div>


<section class="section dashboard">
	<h5 class="card-title mb-1"> </h5>

	<?php show_flash_message()?>


	<?php show_errors($errors)?>
	<div class="row">

		<!-- Left side columns -->
		<div class="col-lg-12">
			<div class="row">
				<!-- Recent Sales -->
				<div class="col-12" >
					<div class="card recent-sales overflow-auto" >
						<?php if (empty($records)): ?>
                <?php show_info("No records found.")?>
						<?php else: ?>

							<div class="card-body sortable searchable fixed-columns" >
								<div class="row">
									<div class="col-6">
										<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
										<span class="badge bg-warning text-dark" id="selected_fleet_addition_ids_label" ><?=$selected_fleet_addition_ids_label?></span>
										<button onclick='$j("#delete_fleet_additions").trigger("click");'  style="display:<?=$selected_fleet_addition_ids_label ? 'inline' : 'none'?>;"  class="btn btn-primary ms-5 " id="delete_fleet_additions_top" title="Delete Selected" >Delete Selected</button>


									</div>
                  <div class="col-6">
										<?php /*
                    <?php if (get_is_admin()): ?>
									   <a  class="export-link"  href="<?=site_url("export/fleet_additions")?>" >Export</a>
                   <?php endif; ?>
									 */ ?>
									</div>

								</div>

								<table class="table table-borderless datatable">
									<thead>
										<tr>
											<th scope="col">
												<input type="checkbox"  name="select_all"   id="select_all" >
											</th>
                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                        <a href="<?= base_url('report/fleet_additions').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Company
                        </a>
                      </th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact Name
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_address1");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/shipping_address1/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Address
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_zip");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/shipping_zip/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Postcode
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_country");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>


                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Phone
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_type");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>
                      <th scope="col">
													Fleet Addition
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "fleet_additions.created");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/fleet_additions.created/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Fleet Addition Date
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "users.first_name");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/users.first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Agent
												</a>
											</th>

											<th scope="col">
												Performance
											</th>
											<th scope="col">
												Frequency
											</th>
											<th scope="col">
												Source
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "fleet_additions.is_actioned");?>
												<a href="<?= base_url('report/fleet_additions').'/sort_col/fleet_additions.is_actioned/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Actioned
												</a>
											</th>


										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<?php $text_clr =  $record->has_catalog_linked_to_vehicle_make ? 'green': '';  ?>
											<tr style="color:<?=$text_clr?>;">
												<td>
														<input type="checkbox"  name="ids[]" class="fleet-addition-id-cbx"  value="<?=$cbx_value_key?>|<?=$record->fleet_addition_id?>" <?= in_array($record->fleet_addition_id, $selected_fleet_addition_ids) ? "checked" : ""?> >

												</td>
                        <td>
                          <a  href="<?=site_url('customer/details/'.$record->id)?>">
                          <?=ucwords_null($record->company) ?>
                        </a>
                        </td>
												<td><?=ucwords_null($record->first_name ." ".$record->last_name)?></td>
                        <td><?=get_customer_address_formatted($record) ?></td>
                        <td><?=get_customer_zip($record)?></td>
                        <td><?=get_customer_country($record)?></td>

                        <td>
                          <a target="_blank" href="<?=get_customer_view_url()."?q=".$record->id?>"><?=$record->id?></a>

                        </td>
												<td><?=$record->email ?></td>
                        <td><?=get_customer_phones($record) ?></td>
                        <td><?=$record->customer_type?></td>
                        <?php $o = get_customer_grade($record->account_type); ?>
                        <td><?=$o->label?></td>
                        <td><?=$record->fleet_additions?></td>
												<td><?=date('d/m/Y', strtotime($record->fleet_addition_created))?></td>
												<td><?=ucwords_null($record->agent_first_name. " ".$record->agent_last_name)?></td>

												<td><?=$record->performance_badge?></td>
												<td><?=$record->score_badge?></td>
												<td><?=$record->call_uuid ? 'Call Plus' : 'Line Item'?></td>

												<td>

													 <input type="checkbox"  name="ids[]" class="crm_cbx"  value="<?=$record->fleet_addition_id?>" <?= $record->is_actioned == VALUE_YES ? "checked" : ""?> >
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
<?php if (!empty($records)): ?>
			<section class="section ">
					 <div class="row">
							<div class="card ">
								<div class="card-body">

									 <form action="<?=site_url('report/fleet_additions/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
										 <div class="row pt-3">
													<input type="hidden" name="selected_fleet_addition_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >

													<div class="col-12 col-sm-4">
													</div>
													<div class="col-12 col-sm-4">
													 <button type="submit"  onclick="return confirm_bulk_delete_action()" class="btn btn-primary mt-2 mt-sm-0" id="delete_fleet_additions" name="delete_fleet_additions" value="delete_fleet_additions" title="delete fleet additions" >Delete Selected</button>
												</div>
											</div> <!--end of row -->
										 </form>
									 </div>
								</div>
						</div>
			</section>
	<?php endif; ?>
