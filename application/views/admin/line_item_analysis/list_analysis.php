
<?php $page_title =  'Line Item Analysis ~ '. (!is_null($part_group) ? ucwords_null($part_group->name): 'All Parts'); ?>
<div class="pagetitle ">
	<h1><?=$page_title?></h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('admin/line_item_analysis/part_groups')?>">Primary Part Groups</a></li>
			<li class="breadcrumb-item active"><?=$page_title?></li>
		</ol>
	</nav>
</div>




    <?php show_flash_message()?>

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

	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable ">
	                    <thead>
	                      <tr>
	                        <th scope="col">
														Part Number
													</th>

													<th scope="col">
														Vehicle Registration Year
													</th>

													<th scope="col">
														Units Serviced
													</th>

													<th scope="col">
														Percentage
													</th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>
													<?php $part_summary = $part_number_summary_assoc[$record->part_number]; ?>
													<?php if($record->show_header_row): ?>

														<tr style="border:1px solid #e9ecef;background: #e9ecef;">


															<td>
																<?php if($part_summary->cve_remanufactured_year): ?>
																	Year CVE Remanufactured: <?=$part_summary->cve_remanufactured_year?>
																 <?php endif; ?>
															</td>
															<td>
																Highest Result: <?=$part_summary->highest_quantity_year?>
															</td>
															<td>
																Year Variance: <?=$part_summary->variance?>
															</td>
															<td>
																Significant Range ( >10% ): <?=@implode(", ", $part_summary->significant_range)?>
															</td>
			                      </tr>
													<?php endif;?>

													<tr>
														<td><b><?=$record->part_number_label?></b></td>
														<td><?=$record->reg_data_year?></td>
														<td><?=$record->year_total?></td>
														<td><?php
														$percentage = 0.0;
														if($part_summary->part_total > 0) {
															$percentage = $record->year_total*100/$part_summary->part_total;
														}?>

															<?=number_format($percentage, 2)?>%</td>
		                      </tr>
													<?php if($record->show_summary_row): ?>
														<tr>
															<td></td>
															<td><b>Total</b></td>
															<td><?=$part_summary->part_total?></td>
															<td></td>
			                      </tr>
													<?php endif;?>

												<?php endforeach; ?>



	                    </tbody>
	                  </table>

	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->







				</div><!-- End of rows -->


	    </section>



			<?php echo isset($pagination_block)? $pagination_block : ''?>
