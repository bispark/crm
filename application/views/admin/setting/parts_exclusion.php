

<div class="pagetitle">
	<h1>Parts Exclusions</h1>
</div>

<?=$search_block?>


		<section class="section dashboard">
			<h5 class="card-title mb-1">
					<?php if (!empty($records)): ?>
				  <span>Select parts to be excluded. </span>

				<?php endif; ?>

			</h5>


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

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
												<tr>
													<th scope="col" ></th>


														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
															<a href="<?= base_url('admin/setting/parts_exclusion').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Part Number
															</a>
														</th>


														<th scope="col">
																Name
														</th>

	                      </tr>


	                    </thead>
	                    <tbody>
												<?php foreach ($records as $item):?>
													<tr>
		                        <td><input type="checkbox"  name="part_numbers[]" class="crm_parts_cbx"  value="<?=$item->part_number?>" <?= $item->is_excluded == VALUE_YES ? "checked" : ""?> ></td>

														<td><?=$item->part_number ?> </td>

														<td>
															<img style="width:32px;" src="<?=get_product_image_url_for_product($item->product)?>" />
															<?=$item->product  ? $item->product->name : '' ?>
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

	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>
