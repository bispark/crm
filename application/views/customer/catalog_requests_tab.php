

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
						<?php if (empty($catalog_requests)): ?>
							<?php show_info("No records found") ?>

						<?php else: ?>

							<div class="card-body sortable searchable fixed-columns" >


								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>
                      <th scope="col"> Template Name </th>
                      <th scope="col"> Date Sent </th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($catalog_requests as $record):?>
											<tr>

												<td>
													<?= $record->template_name?>
												</td>

												<td>
													<?= $record->sent_ts > 0 ? utc_to_london_formatted_dmyhi($record->sent_ts) : ''?>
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
