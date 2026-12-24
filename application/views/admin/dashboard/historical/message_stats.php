
<div class="pagetitle">
	<h1>Email Stats</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/dashboard')?>">Dashboard</a></li>
			<li class="breadcrumb-item active">Email Stats</li>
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
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "sent_date");?>
												<a href="<?= base_url('admin/dashboard/message_stats').'/sort_col/sent_date/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Date
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "sent_count");?>
												<a href="<?= base_url('admin/dashboard/message_stats').'/sort_col/sent_count/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Sent #
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "open_count");?>
												<a href="<?= base_url('admin/dashboard/message_stats').'/sort_col/open_count/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Opened (%)
												</a>
											</th>





										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $record):?>
											<tr>
												<td><?=date ('d/m/Y', strtotime($record->sent_date))?></td>
												<td><?=$record->sent_count?></td>
												<td><?=$record->sent_count > 0 ? round (100*$record->open_count/$record->sent_count) : 0?></td>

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
