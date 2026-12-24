
<script>
var PICKUPS_UPDATE_URL = '<?=site_url('collections/list_pickups')?>';

</script>

<?= $refresh_block ?>

<div class="row ">
		<?php show_flash_message()?>
	</div>

		<section class="section dashboard mt-2">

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


													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Company
														</a>
													</th>


													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_name");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/contact_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Contact Name
														</a>
													</th>


													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "address1");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/address1/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Address (1)
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "address2");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/address2/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Address (2)
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Phone
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "city");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/city/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															City
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "state");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/state/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															State
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "country");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/country/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Country
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "postcode");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/postcode/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Postcode
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "service_type_id");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/service_type_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															UPS Service Type
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "n_packages");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/n_packages/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															#Packages
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "weight_kg");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/weight_kg/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Total Weight (Kg)
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "pickup_date");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/pickup_date/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Pickup Date
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "collection_reference");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/collection_reference/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Collection Reference
														</a>
													</th>
													<th scope="col">
														Special Instruction
													</th>


													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "prn");?>
														<a href="<?= base_url('collections/list_pickups').'/sort_col/prn/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															PRN
														</a>
													</th>
													<th scope="col">Error</th>

													<th scope="col"></th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($records as $record):?>

													<tr>

														<td><?=ucwords_null($record->company)?></td>
														<td><?=ucwords_null($record->contact_name)?></td>

														<td><?=$record->address1 ?></td>
														<td><?=$record->address2?></td>
														<td><?=$record->phone ?></td>
														<td><?=ucwords_null($record->city)?></td>
														<td><?=ucwords_null($record->state)?></td>
														<td><?=ucwords_null($record->country)?></td>
														<td><?=$record->postcode?></td>
														<td><?=ups_get_service_type_label($record->service_type_id)?></td>
														<td><?=$record->n_packages?></td>
														<td><?=$record->weight_kg?></td>
														<td><?= $record->pickup_date ? get_date_formatted_dmy($record->pickup_date) : ''?><br>
															<?=str_pad( utc_to_london_hour($record->hr_earliest),2,"0",STR_PAD_LEFT)?>:<?=str_pad( $record->min_earliest,2,"0",STR_PAD_LEFT)?> - <?=str_pad( utc_to_london_hour($record->hr_latest),2,"0",STR_PAD_LEFT)?>:<?=str_pad( $record->min_latest,2,"0",STR_PAD_LEFT)?>

														</td>
														<td><?=$record->collection_reference?></td>
														<td><?=$record->special_instruction?></td>
														<td><?=$record->prn?></td>
														<td><?=$record->error?></td>


														<td>
															<?php if ($record->error): ?>
															<a href="#" class="edit_btn_pickup" title="Edit" data-id="<?=$record->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
															<a href="#" title="Delete" class="delete_btn_pickup" data-id="<?=$record->id?>"><i  class="bi bi-trash ms-2 "></i></a>
														<?php endif;?>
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
