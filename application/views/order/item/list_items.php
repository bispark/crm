<div class="d-flex justify-content-between align-items-center mb-3">

	<div class="pagetitle">
		<h1>Line Items</h1>
	</div>
	<?php if (get_is_admin()): ?>
		<a href="<?=site_url('admin/line_item_analysis')?>" class="btn btn-outline-primary" data-id=""><i class="bi bi-bar-chart-line me-3" ></i>Line Item Analysis</a>
	<?php endif; ?>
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
                      <?php show_info("No line items found.") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>
											<div class="col-6">
		                    <?php if (get_is_admin()): ?>
											   <a  class="export-link"  href="<?=site_url("order_item/export_line_items")?>" >Export</a>
		                   <?php endif; ?>
											</div>

	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col" ></th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Order Number
															</a>
														</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Customer
															</a>
														</th>





														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Part Number
															</a>
														</th>


														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Name
															</a>
														</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "service_type");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/service_type/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Service Type
															</a>
														</th>



														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "vehicle_type");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/vehicle_type/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Vehicle Type
															</a>
														</th>


														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "reg_number");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/reg_number/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Reg Number
															</a>
														</th>

														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "chassis_number");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/chassis_number/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Chassis Number
															</a>
														</th>

														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "make");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/make/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Make
															</a>
														</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "model");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/model/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Model
															</a>
														</th>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "year");?>
															<a href="<?= base_url('order_item/list_line_items').'/sort_col/year/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Year
															</a>
														</th>
													<th scope="col"> </th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $order_item):?>
													<tr>
														<td>
															<?php if($order_item->product): ?>
																<?php $vehicle_details_id = $order_item->vehicle_details ? $order_item->vehicle_details->id : ''; ?>
																<a href="<?=site_url("admin/product/details/".$order_item->product->part_number."/".$vehicle_details_id)?>" ><i  class="bi bi-arrow-up-right-square me-2"></i> </a>
															<?php endif; ?>
														</td>

														<td>
															<a target="_blank" href="<?=get_order_view_url().$order_item->order_id?>">
															<?=$order_item->order_id?>
															</a>

														</td>
														<td>
																<a href="<?=site_url('customer/details/'.$order_item->customer_id)?>">
																<?php if ($order_item->customer_first_name || $order_item->customer_last_name) : ?>
																	<?=$order_item->customer_first_name ? ucwords_null($order_item->customer_first_name ." ". $order_item->customer_last_name) : ''?>
																<?php else: ?>
																<?=$order_item->customer_company ? ucwords_null($order_item->customer_company) : ''?>
																<?php endif; ?>
															</a>
														</td>
														<td><?=$order_item->part_number ?><br>

															<img style="width:32px;" src="<?=get_product_image_url_for_product($order_item->product)?>" />
														</td>

														<td><?=$order_item->product ? $order_item->product->name : $order_item->name ?></td>
														<td> <?=$order_item->service_type?></td>
														<?php /*
														<td> <?=$order_item->faults?></td>
														<td> <?=$order_item->additional_services?></td>
														*/ ?>

														<td><?=$order_item->vehicle_type ?></td>
														<?php /*
														<td><?=$order_item->chassis_number ?></td>
														<td><?=$order_item->reg_number ?></td>
														*/ ?>
															<td><?=$order_item->vrm ?></td>
														<td><?=$order_item->vin ?></td>


														<td><?=$order_item->make ?></td>
														<td><?=$order_item->model ?></td>
														<td><?=$order_item->year ?></td>


														<td>
															<?php if($order_item->product): ?>
																<?php $vehicle_details_id = $order_item->vehicle_details ? $order_item->vehicle_details->id : ''; ?>
																<a href="<?=site_url("admin/product/details/".$order_item->product->part_number."/".$vehicle_details_id)?>" ><i  class="bi bi-arrow-up-right-square me-2"></i> </a>
															<?php endif; ?>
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


	        </div>

	    </section>
				<?php echo isset($pagination_block)? $pagination_block : ''?>
