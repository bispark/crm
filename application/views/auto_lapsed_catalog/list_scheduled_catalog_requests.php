
<script >
	var CBX_VALUE_KEY = "<?= $cbx_value_key ?>";
</script>

<?php
$selected_catalog_request_ids = get_selected_entity_ids($cbx_value_key);
$selected_catalog_request_ids_label = "";
if(count($selected_catalog_request_ids) > 0) {
	$selected_catalog_request_ids_label = count($selected_catalog_request_ids)." selected";

}
?>
<div class="d-flex justify-content-between align-items-center  mt-4">
			<div class="pagetitle "><h1>Scheduled Catalogue Requests</h1>
				<nav>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?=site_url('auto_lapsed_catalog/index')?>">Auto Lapsed Catalogues</a></li>
						<li class="breadcrumb-item active">Scheduled Catalogue Requests</li>
					</ol>
				</nav>

			</div>

</div>

<?php show_flash_message()?>


<?php show_errors($errors)?>

		<section class="section dashboard">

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
													<span class="badge bg-warning text-dark" id="selected_catalog_request_ids_label" ><?=$selected_catalog_request_ids_label?></span>
													<button onclick='$j("#send_to_stannp").trigger("click");'  style="display:<?=$selected_catalog_request_ids_label ? 'inline' : 'none'?>;"  class="btn btn-primary ms-5 " id="send_to_stannp_top" title="send to stannp" >Send to Stannp</button>
											</div>
											<div class="col-6">
		                    <?php if (get_is_admin()): ?>
											   <a  class="export-link"  href="<?=site_url("catalog_request/export")?>" >Export</a>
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
 													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
 													 <a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
 														 <?=$link_obj->img?>
 														  Customer Number
 													 </a>
 												 </th>

													<th scope="col">
 													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
 													 <a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
 														 <?=$link_obj->img?>
 														 Company
 													 </a>
 												 </th>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
														<a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Contact
														</a>
													</th>
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "address1");?>
													 <a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/address1/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Address (1)
													 </a>
												 </th>

												 <th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "address2");?>
													<a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/address2/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Address (2)
													</a>
												</th>

												<th scope="col">
												 <?php $link_obj =get_link_obj($sort_col, $sort_order, "city");?>
												 <a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/city/sort_order/'.$link_obj->next_order.'/'?>">
													 <?=$link_obj->img?>
													 City
												 </a>
											 </th>

											 <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "state");?>
												<a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/state/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													State
												</a>
											</th>
											 <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "country");?>
												<a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>
											<th scope="col">
											 <?php $link_obj =get_link_obj($sort_col, $sort_order, "postcode");?>
											 <a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/postcode/sort_order/'.$link_obj->next_order.'/'?>">
												 <?=$link_obj->img?>
												 Postcode
											 </a>
										 </th>
										 <th scope="col">
											<?php $link_obj =get_link_obj($sort_col, $sort_order, "template_name");?>
											<a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/template_name/sort_order/'.$link_obj->next_order.'/'?>">
												<?=$link_obj->img?>
												Template
											</a>
										</th>
										<th scope="col">
										 <?php $link_obj =get_link_obj($sort_col, $sort_order, "user_first_name");?>
										 <a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/user_first_name/sort_order/'.$link_obj->next_order.'/'?>">
											 <?=$link_obj->img?>
											 Agent
										 </a>
									 </th>



								<th scope="col">
									<?php $link_obj =get_link_obj($sort_col, $sort_order, "catalog_flow_schedule_date");?>
									<a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/catalog_flow_schedule_date/sort_order/'.$link_obj->next_order.'/'?>">
										<?=$link_obj->img?>
										Schedule Date
									</a>
								</th>
								<th scope="col">
								 <?php $link_obj =get_link_obj($sort_col, $sort_order, "use_stannp");?>
								 <a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/use_stannp/sort_order/'.$link_obj->next_order.'/'?>">
									 <?=$link_obj->img?>
									 Using Stannp
								 </a>
							 </th>
								<th scope="col">
								 <?php $link_obj =get_link_obj($sort_col, $sort_order, "status_id");?>
								 <a href="<?= base_url('auto_lapsed_catalog/scheduled_catalog_requests').'/sort_col/status_id/sort_order/'.$link_obj->next_order.'/'?>">
									 <?=$link_obj->img?>
									 Status
								 </a>
							 </th>



	                        <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $catalog_request):?>

													<tr>
														<td>
															<?php if($catalog_request->status_id != MESSAGE_STATUS_SENT && $catalog_request->use_stannp == VALUE_YES):?>
																<input type="checkbox"  name="ids[]" class="catalog-request-id-cbx"  value="<?=$cbx_value_key?>|<?=$catalog_request->id?>" <?= in_array($catalog_request->id, $selected_catalog_request_ids) ? "checked" : ""?> >
															<?php endif; ?>
														</td>
														<td>
															<?= $catalog_request->customer_id?>
														</td>
														<td>
															<?php if($catalog_request->customer_id): ?>
																<a href="<?=site_url("customer/details/".$catalog_request->customer_id)?>">
																<?=ucwords_null($catalog_request->company) ?>

																</a>

															<?php else: ?>
																<?=ucwords_null($catalog_request->company) ?>
															<?php endif; ?>


														</td>
														<td><?=$catalog_request->first_name ||  $catalog_request->last_name  ? ucwords_null($catalog_request->first_name." ". $catalog_request->last_name): '' ?></td>

		                        <td><?=$catalog_request->address1 ?></td>
														<td><?=$catalog_request->address2?></td>
														<td><?=ucwords_null($catalog_request->city)?></td>
														<td><?=ucwords_null($catalog_request->state)?></td>
														<td><?=ucwords_null($catalog_request->country)?></td>
														<td><?=$catalog_request->postcode?></td>
														<td><?=$catalog_request->template_name?></td>
														<td><?=ucwords_null($catalog_request->user_first_name." ", $catalog_request->user_last_name)?></td>

														<td><?=$catalog_request->catalog_flow_schedule_date? get_date_formatted_dmy($catalog_request->catalog_flow_schedule_date): ''?></td>

														<td><?=$catalog_request->use_stannp == VALUE_YES? 'Yes' : 'No'?></td>

														<td>
															<?=catalog_request_status_label($catalog_request->status_id)?>
															<?php if($catalog_request->status_id == MESSAGE_STATUS_ERROR): ?>
																<br>
																<?= $catalog_request->error?>
															<?php endif; ?>
														</td>
														<td>

																		<?php if($catalog_request->status_id != MESSAGE_STATUS_SENT && $catalog_request->use_stannp == VALUE_YES): ?>
																			<?php /*
																			<a href="#" class="edit_single_catalog_request_btn" title="Edit" data-id="<?=$catalog_request->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
																			*/ ?>
																			<a href="#" title="Delete" class="delete_catalog_request_btn" data-id="<?=$catalog_request->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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







				</div><!-- End of rows -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>

			<?php if (!empty($records)): ?>
						<section class="section ">
						     <div class="row">
						        <div class="card ">
						          <div class="card-body">

						             <form action="<?=site_url('auto_lapsed_catalog/scheduled_catalog_requests/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						               <div class="row pt-3">
														 	 	<input type="hidden" name="selected_catalog_request_ids" value="<?=get_selected_entity_ids_str($cbx_value_key)?>" >


																<div class="col-12 col-sm-4">
																	<?php /*
																	<h5 class="card-title mb-3"><span>Auto catalogues (leaflets) will not be sent to Stannp, but will be marked as sent.</span></h5>
																	*/ ?>
																 <button type="submit"  onclick="return confirm_stannp_action()" class="btn btn-primary mt-2 mt-sm-0" id="send_to_stannp" name="send_to_stannp" value="send_to_stannp" title="send to stannp" >Send to Stannp</button>
														 	</div>
														</div> <!--end of row -->
													 </form>
												 </div>
											</div>
									</div>
						</section>
				<?php endif; ?>
