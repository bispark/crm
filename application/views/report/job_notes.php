
<div class="pagetitle">
	<h1>Job Notes</h1>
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
										<?php if (get_is_admin()): ?>
											<a  class="export-link"  href="<?=site_url("export/job_notes")?>" >Export</a>
										<?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
					          <tr>

					            <th scope="col">
					              <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
					              <a href="<?= base_url('report/job_notes').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
					                <?=$link_obj->img?>
					                Job Number
					              </a>
					            </th>

											<th scope="col">
					              <?php $link_obj =get_link_obj($sort_col, $sort_order, "make");?>
					              <a href="<?= base_url('report/job_notes').'/sort_col/make/sort_order/'.$link_obj->next_order.'/'?>">
					                <?=$link_obj->img?>
					                Vehicle Make
					              </a>
					            </th>

					            <th scope="col">
					              Product Code
					            </th>
											<th scope="col">
					             Product Description
					            </th>


					            <th scope="col" >
					              Diagnosis Note
					            </th>
											<th scope="col" >
					              Resolution Note
					            </th>

											<?php /*
											<th scope="col" >
					              Detailed Note
					            </th> */ ?>

					          </tr>

					        </thead>
									<tbody>
										<?php foreach($records as $record): ?>

					          <tr>
											<td>
												<a target="_blank" href="<?=get_order_view_url().$record->id?>">
												<?=$record->id?>
												</a>
											</td>

											<td><?=$record->make?></td>

											<td >
											 <?php if(count($record->parts) > 1): ?>
												 <?php foreach ($record->part_numbers as $part_number): ?>
													 <div style="flex: 1; padding: 4px; border-bottom: 1px solid lightgrey">
													 	<?=$part_number?>
													</div>
												 <?php endforeach; ?>
											 <?php else: ?>
												 <?=$record->part_numbers[0]?>
											 <?php endif;?>
											 </td>

											 <td >

											 <?php if(count($record->parts) > 1): ?>
 												 <?php foreach ($record->part_names as $part_name): ?>
 													 <div style="flex: 1; padding: 4px; border-bottom: 1px solid lightgrey">
 													 	<?=$part_name?>
 													</div>
 												 <?php endforeach; ?>
 											 <?php else: ?>
 												 <?=$record->part_names[0]?>
 											 <?php endif;?>

 											 </td>


											 <td>
 					              <?php $cnt = 0;
												foreach ($record->diagnosis_notes as $note): ?>
													<?=$note->text?>
													<?php if($cnt < count($record->diagnosis_notes) - 1): ?>
 					                  <hr/>
 					                <?php endif; ?>
 					              <?php $cnt++; endforeach; ?>
 					            </td>

											<td>
											 <?php $cnt = 0;
											 foreach ($record->resolution_notes as $note): ?>
												 <?=$note->text?>
												 <?php if($cnt < count($record->resolution_notes) - 1): ?>
													 <hr/>
												 <?php endif; ?>
											 <?php $cnt++; endforeach; ?>
										 </td>

										 <?php /*

										 <td>
											<?php $cnt = 0;
											foreach ($record->detailed_notes as $note): ?>
												<?=$note->text?>
												<?php if($cnt < count($record->detailed_notes) - 1): ?>
													<hr/>
												<?php endif; ?>
											<?php $cnt++; endforeach; ?>
										</td>
										*/ ?>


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


</section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>
