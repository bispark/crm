
<div class="pagetitle">
	<h1>Subcategory Pages</h1>
</div>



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
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "subcategory_name");?>
												<a href="<?= base_url('admin/setting/subcategory_url').'/sort_col/subcategory_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Name
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "subcategory_url");?>
												<a href="<?= base_url('admin/setting/subcategory_url').'/sort_col/subcategory_url/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													URL
												</a>
											</th>



										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>


												<td>
													<?=$record->subcategory_name ?>
												</td>
												<td>
													<?php if($record->subcategory_url): ?>
														<a href="<?=$record->subcategory_url?>" target="_blank"><?=$record->subcategory_url?></a>
													<?php endif; ?>
												</td>
												<td>
													<a href="#" class="edit_subcategory_url_btn" title="Edit" data-id="<?=$record->subcategory_url_id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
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
