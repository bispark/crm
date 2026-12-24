
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Core Products</h1>
	</div>
	<button type="button" class="btn btn-primary edit_btn" data-id="">+ New Core Product</button>

</div>



	<?=$filter_block?>
    <?php show_flash_message()?>

		<section class="section dashboard">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <!-- Recent Sales -->
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >


	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
												<?php if (empty($records)): ?>
													<?php show_info("No records found") ?>
													<?php else: ?>
	                        <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
												<?php endif; ?>
											</div>

											<div class="col-6">
												<input type="checkbox"  id="show_completed"  value="<?=$session_key_show_completed?>"  <?=$show_completed == VALUE_YES ? 'checked': ''?>/> Show Completed

	                    </div>



	                	</div>
										<?php if (!empty($records)): ?>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
														<a href="<?= base_url('core_product/index').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Core Product Id
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_code");?>
														<a href="<?= base_url('core_product/index').'/sort_col/part_code/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															CVE Part Code
														</a>
													</th>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_name");?>
														<a href="<?= base_url('core_product/index').'/sort_col/part_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Part Name
														</a>
													</th>
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "core_product_group_name");?>
													 <a href="<?= base_url('core_product/index').'/sort_col/core_product_group_name/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Core Product Group
													 </a>
												 </th>


												 <th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "purchase_condition_id");?>
													<a href="<?= base_url('core_product/index').'/sort_col/purchase_condition_id/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Purchase Condition
													</a>
												</th>

												<th scope="col">
												 <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_tested");?>
												 <a href="<?= base_url('core_product/index').'/sort_col/is_tested/sort_order/'.$link_obj->next_order.'/'?>">
													 <?=$link_obj->img?>
													 Tested
												 </a>
											 </th>

												<th scope="col">
												 <?php $link_obj =get_link_obj($sort_col, $sort_order, "location");?>
												 <a href="<?= base_url('core_product/index').'/sort_col/location/sort_order/'.$link_obj->next_order.'/'?>">
													 <?=$link_obj->img?>
													 Location
												 </a>
											 </th>
												<th scope="col">
												 Engineering Note
											 </th>
											 <th scope="col">
												Job Number
											</th>
											<th scope="col">
											 Core Spares
										 </th>

											<th scope="col">
											 Completed
										 </th>




	                       <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $core_product):?>
													<?php $text_clr = $core_product->spares_shipment_id ? 'green': '';
													 $style= $text_clr? "color:$text_clr;": "";
													?>

													<tr >


														<td style="<?=$style?>">

															<?=core_product_get_id_formatted($core_product->id, $core_product->order_id)?>
														</td>
														<td style="<?=$style?>"><?=$core_product->part_code ?></td>
														<td style="<?=$style?>"><?=$core_product->part_name ?></td>
													  <td style="<?=$style?>"><?=$core_product->core_product_group_name ?></td>
														<td style="<?=$style?>"><?=get_core_product_purchase_conditions_label($core_product->purchase_condition_id) ?></td>
														<td style="<?=$style?>"><?=$core_product->is_tested == VALUE_YES ? 'Yes' : 'No'?></td>
														<td style="<?=$style?>"><?=$core_product->location ?></td>
														<td style="<?=$style?>"><?=$core_product->note ?></td>
														<td >
															<?php if($core_product->order_id > 0): ?>
															<a target="_blank" href="<?=get_order_view_url().$core_product->order_id?>">
															<?=$core_product->order_id?>
															</a>

														<?php endif; ?>
														</td>

														<td>
															<?php if($core_product->spares_shipment_id > 0): ?>
															<a  href="<?=site_url('collections/list_spares_shipment_parts/').$core_product->spares_shipment_id?>">
															<?=$core_product->spares_shipment_id?>
															</a>
														<?php endif; ?>
														</td>

														<td style=" text-align: center;"><input type="checkbox"   class="checkbox crm_core_product_cbx"  value="<?=$core_product->id?>" <?= $core_product->is_completed == VALUE_YES ? "checked" : ""?> ></td>


		                        <td>
															<?php if($core_product->is_completed == VALUE_NO): ?>
																<a href="#" class="btn btn-outline-primary edit_job_ber_btn" role="button" title="assign Job/BER" data-id="<?=$core_product->id?>">+ Job / BER</a>
																<br><br>
																<a href="#" class="edit_btn" title="Edit" data-id="<?=$core_product->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
														 <?php endif; ?>
															<?php if(get_is_admin()): ?>
																<a href="#" title="Delete" class="delete_btn" data-id="<?=$core_product->id?>"><i  class="bi bi-trash ms-2 "></i></a>
															<?php endif; ?>


		                        </td>
		                      </tr>
												<?php endforeach; ?>



	                    </tbody>
	                  </table>
										<?php endif; ?>

	                </div> <!-- end of card body -->



	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->







				</div><!-- End of rows -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
