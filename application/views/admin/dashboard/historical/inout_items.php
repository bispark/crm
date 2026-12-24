
<div class="pagetitle">
	<h1><?=$type == 'in' ? 'Goods In' : 'Goods Out'?></h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/dashboard')?>">Dashboard</a></li>
			<li class="breadcrumb-item active"><?=$type == 'in' ? 'Goods In' : 'Goods Out'?></li>
		</ol>
	</nav>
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
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
												<a href="<?= base_url('admin/dashboard/inout_items/'.$type."/".$ts_from."/".$ts_to).'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Part Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "quantity");?>
												<a href="<?= base_url('admin/dashboard/inout_items/'.$type."/".$ts_from."/".$ts_to).'/sort_col/quantity/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Quantity #
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "total_price0");?>
												<a href="<?= base_url('admin/dashboard/inout_items/'.$type."/".$ts_from."/".$ts_to).'/sort_col/total_price0/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Price (&#163;) Excl. VAT
												</a>
											</th>



										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>
												<td><?=$record->part_number?></td>
												<td><?=$record->quantity?></td>
												<td><?=number_format($record->total_price0, 2, ".", ",")?></td>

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
