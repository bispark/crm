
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
									<?php if (empty($records_by_reg_year)): ?>

												<?php show_info("No records found") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">

	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable ">
	                    <thead>
												<tr style="border:1px solid #e9ecef;background: #e9ecef;">
													<th colspan="1">
														Part Group ~ <?=ucwords_null($part_group->name)?>
													</th>

													<th colspan="2">
														Part Numbers ~ <br>
														<?=@implode(", ", $part_numbers)?>
													</th>


												</tr>
	                      <tr>

	                        <th scope="col">
														CVE Manufactured Year
														~ Job Closed Date
													</th>



													<th scope="col">
														Vehicle Registration Year
													</th>

													<th scope="col">
														Units Serviced
													</th>




	                      </tr>
	                    </thead>
	                    <tbody>

												<?php foreach ($records_by_reg_year as $record):?>

													<tr>

														<td><?=$record->latest_order_closed_year?></td>
														<td><?=$record->reg_data_year?></td>
														<td><?=$record->year_total?></td>

		                      </tr>


												<?php endforeach; ?>



	                    </tbody>
	                  </table>




										<?=$closed_order_year_2025_table?>
										<?=$closed_order_year_2026_table?>






	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->







				</div><!-- End of rows -->


	    </section>



			<?php echo isset($pagination_block)? $pagination_block : ''?>
