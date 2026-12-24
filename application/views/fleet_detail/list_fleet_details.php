
<div class="pagetitle">
	<h1>Fleet Info</h1>
</div>
<?php show_flash_message()?>
<?=$upload_block?>
<?=$filter_block?>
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
									</div>
									<div class="col-6">
										<button type="button" class="btn btn-outline-primary edit_btn_approach mt-3" data-id="">Bulk Edit ~ Approach</button>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>
											<th scope="col"></th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "fleet_number");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/fleet_number/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Fleet Number
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "specification");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/specification/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Specification
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "reg_number");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/reg_number/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Registration Number
												</a>
											</th>

											<th scope="col">
												Previous Order
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "year");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/year/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
												Year
												</a>
											</th>

											<th scope="col">

												<?php $link_obj =get_link_obj($sort_col, $sort_order, "make");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/make/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Make
												</a>
											</th>



											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "haulier");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/haulier/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Haulier
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "livery");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/livery/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Livery
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>
											<?php /*
											<th scope="col">
													Product Code In Significant Range
											</th>
											*/ ?>
											<th scope="col">
													Part Groups with Significant Range
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "approach");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/approach/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Approach
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "approach_date");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/approach_date/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Date
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "has_linkedin_profile");?>
												<a href="<?= base_url('fleet_detail/index').'/sort_col/has_linkedin_profile/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Linkedin
												</a>
											</th>

											<th scope="col"></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>
												<td>
														<a href="#" class="edit_btn" title="Edit" data-id = "<?=$record->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
														<a href="#" title="Delete" class="delete_btn"  data-id = "<?=$record->id?>" ><i  class="bi bi-trash ms-2 "></i></a>
												</td>
												<td>
													<?= $record->fleet_number?>
												</td>
												<td>
													<?= $record->specification?>
												</td>
												<td>
													<?= $record->reg_number?>
												</td>
												<td>
													<?php if($record->customer_id): ?>
														<?=$record->has_previous_order == VALUE_YES ?  'Yes' : 'No'?>
													<?php endif;?>
												</td>
												<td>
													<?= $record->year?>
												</td>
												<td>
													<?= $record->make?>
												</td>
												<td>
													<?= $record->haulier?>
												</td>
												<td>
													<?= $record->livery?>
												</td>
												<td>
													<?php if($record->customer_id): ?>
														 <a target="_blank" href="<?=get_customer_view_url()."?q=".$record->customer_id?>"><?=$record->customer_id?></a>
													<?php endif;?>
												</td>
												<?php /*
												<td>
													<?= @implode (", ", $record->product_codes_in_significant_range)?>
												</td>
												*/ ?>

												<td>
													<?= @implode (", ", $record->primary_group_names)?>
												</td>

												<td>
													<?= $record->approach?>
												</td>
												<td>
													<?= $record->approach_date ? date('d/m/Y', strtotime($record->approach_date)) : ''?>
												</td>
												<td>
													<?= $record->has_linkedin_profile == VALUE_YES ? 'Yes' : 'No'?>
												</td>

												 <td>
														<a href="#" class="edit_btn" title="Edit" data-id = "<?=$record->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
														<a href="#" title="Delete" class="delete_btn"  data-id = "<?=$record->id?>" ><i  class="bi bi-trash ms-2 "></i></a>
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
