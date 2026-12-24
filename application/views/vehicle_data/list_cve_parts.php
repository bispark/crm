

<div class="pagetitle">
	<h1>CV Electronics Parts</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('vehicle_data')?>">Vehicle Data</a></li>
			<li class="breadcrumb-item active">CV Electronics Parts</li>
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
								<?php if(!empty($subcategories)): ?>
									<div class="card">
				            <div class="card-body">
				              <h5 class="card-title"><?=ucwords($category)?></h5>
											<?php foreach ($subcategories as $subcat): ?>
												<?php $disabled = ($subcategory == $subcat) ? 'disabled' : ''; ?>

												 <a  href="<?=site_url('vehicle_data/cve_parts/'.$make.'/'.$model.'/'.$year.'/'.$category.'/'.$subcat)?>" class="btn btn-outline-secondary me-3 <?=$disabled?>" role="button" ><?=ucwords($subcat)?></a>

											<?php endforeach; ?>
				            </div>
				          </div>
							<?php endif; ?>
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>

											<?php show_info("No records found or part numbers may have been excluded.") ?>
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
                          <th scope="col"></th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
														<a href="<?= base_url($uri_str).'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Part Number
														</a>
													</th>

													<th scope="col"> <!-- image --> </th>
	                        <th scope="col">
																Description
													</th>
                          <th scope="col">
															OEM Part Numbers
													</th>
													
													<th scope="col">
															Services
													</th>


													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $product):?>
													<tr>
														<td>
															<a href="<?=site_url("admin/product/details/".$product->part_number)?>" ><i  class="bi bi-arrow-up-right-square me-2"></i> </a>
														</td>
		                        <td>
															<?php if($product->url): ?>
																<a href="<?=$product->url?>" target="_blank"><?=$product->part_number ?></a>
															<?php else: ?>
															<?=$product->part_number ?>
														<?php endif ?> <br><br>

														</td>
														<td><img style="width:96px;"  src="<?=get_product_image_url_for_product($product)?>" /></td>

														<td><?=$product->description ?></td>
														 <td><?=$product->oem_part_numbers ?></td>
                            <td><?=$product->services ?></td>

														<td>

                              <a href="<?=site_url("admin/product/details/".$product->part_number)?>" ><i  class="bi bi-arrow-up-right-square me-2"></i> </a>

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

			<?php echo isset($pagination_block)? $pagination_block : ''?>
