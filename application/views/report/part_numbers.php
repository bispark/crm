
<div class="pagetitle">
	<h1>Part Numbers</h1>
</div>


<?=$search_block?>



<?php show_flash_message()?>


<?php show_errors($errors)?>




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
										<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
									</div>
									<div class="col-6">
										<?php if (get_is_admin()): ?>
											<a  class="export-link"  href="<?=site_url("export/part_numbers")?>" >Export</a>
										<?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
												<a href="<?= base_url('report/part_numbers').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Part Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
												<a href="<?= base_url('report/part_numbers').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Part Description
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "vehicle_type");?>
												<a href="<?= base_url('report/part_numbers').'/sort_col/vehicle_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Vehicle Type
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "product_term");?>
												<a href="<?= base_url('report/part_numbers').'/sort_col/product_term/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Product Term
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "max_price0");?>
												<a href="<?= base_url('report/part_numbers').'/sort_col/max_price0/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Price
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "number_of_makes");?>
												<a href="<?= base_url('report/part_numbers').'/sort_col/number_of_makes/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													On Make/Model Report
												</a>

											</th>






											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "product_created_ts");?>
												<a href="<?= base_url('report/part_numbers').'/sort_col/product_created_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Date Created
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "is_on_website");?>
												<a href="<?= base_url('report/part_numbers').'/sort_col/is_on_website/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													On Website
												</a>
											</th>



										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>


												<td>
													<?=$record->part_number ?>
													<?php /*
												<a href="<?=site_url("admin/product/details/".$record->part_number."/".$record->vehicle_details_id)?>" >

												</a>
												*/ ?>
												</td>
												<td><?=$record->name?></td>
												<td><?=$record->vehicle_type?></td>
												<td><?=$record->product_term?></td>
												<td>
													<?php if($record->min_price0 == $record->max_price0) : ?>
														<?= number_format( $record->max_price0, 2) ?>
													<?php else: ?>
														<?= number_format( $record->min_price0, 2)?> | <?=number_format( $record->max_price0, 2)?>
													<?php endif;?>
												</td>
												<td>  <?=$record->number_of_makes > 0 ? 'Yes' : 'No'?> </td>







												<td><?= ($record->product_created_ts && $record->product_created_ts > 0 )? date('d/m/Y', $record->product_created_ts): ''?></td>

												<td>
													<input type="checkbox"    name="<?=$record->part_number?>" class="is_on_website_cbx"  value="<?=$record->part_number?>" <?= $record->is_on_website == VALUE_YES ? "checked" : ""?> >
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
