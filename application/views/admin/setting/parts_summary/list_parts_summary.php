
<div class="pagetitle">
	<h1>Productive Times</h1>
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

									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
												<a href="<?= base_url('admin/setting/parts_summary').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Part Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_name");?>
												<a href="<?= base_url('admin/setting/parts_summary').'/sort_col/part_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Part Description
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "product_created_ts");?>
												<a href="<?= base_url('admin/setting/parts_summary').'/sort_col/product_created_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Date Created
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "repair_time");?>
												<a href="<?= base_url('admin/setting/parts_summary').'/sort_col/repair_time/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Repair Time (Hours)
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "warranty_time");?>
												<a href="<?= base_url('admin/setting/parts_summary').'/sort_col/warranty_time/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Warranty Time (Hours)
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "never_use_default_time");?>
												<a href="<?= base_url('admin/setting/parts_summary').'/sort_col/never_use_default_time/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Can use default time
												</a>
											</th>
											<th scope="col">
											</th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>


												<td>
													<?=$record->part_number ?>

												</td>
												<td><?=$record->part_name?></td>
												<td><?= ($record->product_created_ts && $record->product_created_ts > 0 )? date('d/m/Y', $record->product_created_ts): ''?></td>

												<td><?=$record->repair_time?></td>
												<td><?=$record->warranty_time?></td>

												<td><?=$record->never_use_default_time == VALUE_YES ? 'No' : 'Yes'?></td>

												<td>
													<a href="#" class="edit_parts_summary_btn" title="Edit" data-id="<?=$record->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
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
