
<!--
<div class="pagetitle">
	<h1>products</h1>
</div> -->
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Products</h1>
	</div>
	<button type="button" class="btn btn-primary edit_product_btn" data-id="">+ New Product</button>

</div>

<?php show_flash_message()?>
<?=$search_block?>
<?php show_errors($errors)?>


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
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col"></th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "part_number");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/part_number/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Part Number
														</a>
													</th>
													<th scope="col">Image </th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Part Name
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "category");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/category/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
														  Category
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "subcategory");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/subcategory/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
														  Subcategory
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "tags");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/tags/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
														  Tags
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "oem_part_numbers");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/oem_part_numbers/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															OEM Part Numbers
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "equivalent_part_numbers");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/equivalent_part_numbers/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Equivalent Part Numbers
														</a>
													</th>


													<th scope="col">
														Linked Part Numbers
													</th>

	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "description");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/description/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Part Description
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "faults");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/faults/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Faults
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "services");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/services/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Services
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "additional_services");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/additional_services/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Additional Services
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "price");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/price/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Price
														</a>
													</th>
													<th scope="col">
														Vehicle Type
													</th>
													<th scope="col">


														<?php $link_obj =get_link_obj($sort_col, $sort_order, "sequence");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/sequence/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Sequence
														</a>
	                        </th>
	                        <th scope="col">Repair</th>
													<th scope="col">Exchange</th>
													<th scope="col">New</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "is_recomended");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/is_recomended/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Recommended
														</a>

													</th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $product):?>
													<tr>
														<td>
																<a href="<?=site_url("admin/product/details/".rawurlencode($product->part_number))?>" ><i  class="bi bi-arrow-up-right-square ms-2"></i> </a>
															<a href="<?=site_url('admin/product/linked_products/'.$product->id)?>"  title="linked products" ><i  class="bi bi-link h5 ms-2"></i></a>
															<a href="#" class="edit_product_btn" title="Edit" data-id="<?=$product->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
															<a onclick="return confirm('Are you sure you want to proceed with this action?')" href="<?=site_url('admin/product/duplicate/'.$product->id)?>"  title="duplicate" ><i  class="bi bi-back ms-2"></i></a>


															<a href="#" title="Delete" class="delete_product_btn" data-id="<?=$product->id?>"><i  class="bi bi-trash ms-2 "></i></a>
        										</td>
		                        <td>
															<?php if($product->url): ?>
																<a href="<?=$product->url?>" target="_blank"><?=$product->part_number ?></a>
															<?php else: ?>
															<?=$product->part_number ?>
														<?php endif ?> <br><br>
														[[product_<?=$product->part_number?>]] <br><br>
														<?php /*
														Image URL: <br>
														<?=get_large_product_image_url_for_product($product)?>
														*/ ?>

														</td>
														<td><img style="width:32px;" src="<?=get_product_image_url_for_product($product)?>" /></td>
														<td><?=$product->name ?></td>
														<td><?=$product->category ?></td>
														<td><?=$product->subcategory ?></td>
														<td><?=$product->tags ?></td>
														<td><?=$product->oem_part_numbers ?></td>
														<td><?=$product->equivalent_part_numbers ?></td>
														<td><?= !empty($product->linked_part_numbers) ? @implode(", ", $product->linked_part_numbers) : ''?></td>
														<td><?=$product->description ?></td>
														<td><?=$product->faults ?></td>
														<td><?=$product->services ?></td>
														<td><?=$product->additional_services ?></td>
														<td><?=$product->price ?></td>
														<td><?=$product->vehicle_type ?></td>
														<td><?=$product->sequence ?></td>
														<td><?=$product->is_repair == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$product->is_exchange == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$product->is_new == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$product->is_recomended == VALUE_YES ? "Yes" : "No"?></td>
														<td>
															<a href="<?=site_url("admin/product/details/".rawurlencode($product->part_number))?>" ><i  class="bi bi-arrow-up-right-square ms-2"></i> </a>

															<a href="<?=site_url('admin/product/linked_products/'.$product->id)?>"  title="linked products" ><i  class="bi bi-link h5 ms-2"></i></a>
															<a href="#" class="edit_product_btn" title="Edit" data-id="<?=$product->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
															<a onclick="return confirm('Are you sure you want to proceed with this action?')" href="<?=site_url('admin/product/duplicate/'.$product->id)?>"  title="duplicate" ><i  class="bi bi-back ms-2"></i></a>

															<a href="#" title="Delete" class="delete_product_btn" data-id="<?=$product->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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







				</div><!-- End of row -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
