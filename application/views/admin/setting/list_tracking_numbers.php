

<div class="pagetitle">
	<h1>Tracking Number Exclusions</h1>
</div>

<?=$search_block?>


		<section class="section dashboard">
			<h5 class="card-title mb-1">
					<?php if (!empty($records)): ?>
				  <span>Select tracking numbers to be excluded from collections. </span>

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
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "tracking_number");?>
															<a href="<?= base_url('admin/setting/tracking_number_exclusion').'/sort_col/tracking_number/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Tracking Number
															</a>
														</th>




	                      </tr>


	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>
													<tr>
		                        <td><input type="checkbox"  name="tracking_numbers[]" class="crm_tracking_number_cbx"  value="<?=$record->tracking_number?>" <?= $record->is_excluded == VALUE_YES ? "checked" : ""?> ></td>

														<td><?=$record->tracking_number ?> </td>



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
