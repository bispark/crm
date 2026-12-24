
<div class="pagetitle">
	<h1>Product Stats  ~ <?=$category?></h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/dashboard')?>">Dashboard</a></li>
			<li class="breadcrumb-item active">Product Stats</li>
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
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "year_week");?>
												<a href="<?= base_url('admin/dashboard/product_stats/'.$category).'/sort_col/year_week/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Week
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "total_quantity");?>
												<a href="<?= base_url('admin/dashboard/product_stats/'.$category).'/sort_col/total_quantity/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Total
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "total_value");?>
												<a href="<?= base_url('admin/dashboard/product_stats/'.$category).'/sort_col/total_value/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Value (&#163;) Excl. VAT
												</a>
											</th>





										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>
												<td><?=get_week_dates_formatted($record->year_week)?></td>
												<td><?=$record->total_quantity?></td>
												<td><?=number_format($record->total_value, 2, ".", ",") ?></td>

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
