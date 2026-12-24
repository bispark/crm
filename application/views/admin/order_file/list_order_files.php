
<div class="pagetitle">
	<h1>File Uploads</h1>
</div>
<?php show_flash_message()?>
<?=$upload_block?>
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
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "file_name");?>
												<a href="<?= base_url('admin/order_file/index').'/sort_col/file_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													File Name
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "format");?>
												<a href="<?= base_url('admin/order_file/index').'/sort_col/format/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Format
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "upload_method");?>
												<a href="<?= base_url('admin/order_file/index').'/sort_col/upload_method/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Upload Method
												</a>
											</th>



											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "api_ts");?>
												<a href="<?= base_url('admin/order_file/index').'/sort_col/api_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
												Date / Time
												</a>
											</th>




										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>

												<td>
													<?= $record->file_name?>
												</td>
												<td>
													<?= $record->format?>
												</td>
												<td>
													<?= $record->upload_method == Order_files::UPLOAD_BY_WEB ? 'Web' : 'Email' ?>
												</td>

												<td>
													<?= utc_to_london_formatted_dmyhi($record->api_ts)?>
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
