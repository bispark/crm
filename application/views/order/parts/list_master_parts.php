

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle">
		<h1>Master Parts</h1>
	</div>

</div>
<?=$search_block?>



    <?php show_flash_message()?>

		<section class="section dashboard mt-4">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>
                      <?php show_info("No master parts found.") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>
											<div class="col-6">
		                    <?php if (get_is_admin()): ?>
											   <a  class="export-link"  href="<?=site_url("order_item/export_master_parts")?>" >Export</a>
		                   <?php endif; ?>
											</div>

	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>

														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
															<a href="<?= base_url('order_item/list_master_parts').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Part Name
															</a>
														</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
															<a href="<?= base_url('order_item/list_master_parts').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Part Number
															</a>
														</th>





														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "master_part_number");?>
															<a href="<?= base_url('order_item/list_master_parts').'/sort_col/master_part_number/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Master Part Number
															</a>
														</th>

	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $parts):?>
													<tr>


														<td><?=$parts->name ?></td>

														<td><?=$parts->part_number ?></td>
														<td><?=$parts->master_part_number ?></td>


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


	        </div>

	    </section>
				<?php echo isset($pagination_block)? $pagination_block : ''?>
