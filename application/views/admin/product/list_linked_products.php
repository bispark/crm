

<script >
	var part_numbers_rules = "<?= $this->config->item('linked_product_part_numbers_rules'); ?>";


</script>

<div class="pagetitle">
	<h1>Linked Products</h1>
</div>

<p class="mb-2 mt-4 text-muted">Enter part number(s) into the text field and click Add. </p>
<?php echo form_open(base_url('admin/product/link_product/'.$product_id), 'class="row mb-4 needs-validation" novalidate'); ?>


		<div class="row mb-3">

			<div class="col-sm-6">
				<?= form_textarea( array(
					'name' => 'part_numbers',
							'id'          => 'part_numbers',
						'value'       =>	'',
							'rows'        => '2',
							'cols'        => '7',
							'class' => "form-control",
							'onblur'=>"crm.util.validate_input(this, 'part numbers', null,{parent_product_id: \$j('input#parent_product_id').val()})"

				));?>

				<?=info_box("info_part_numbers", 'Use comma to separate multiple part numbers.') ?>
				<div class="clearfix"></div>
				<?=error_box("check_part_numbers", form_error('part_numbers')) ?>
				<div class="clearfix"></div>
			</div>
			<div class="col-sm-6">
				<input type="hidden"  name="parent_product_id" id="parent_product_id" value="<?=$product_id?>" />
		  	<input type="submit" name="add"  value="Add" class="btn btn-primary  my-3 my-sm-0" />
			</div>
	 </div>

</form><!-- end of form open -->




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

											<?php show_info("No products are linked.") ?>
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
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "description");?>
														<a href="<?= base_url('admin/product/index').'/sort_col/description/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Part Description
														</a>
													</th>



													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $product):?>
													<tr>

		                        <td>
														<?=$product->part_number ?>
														</td>
														<td><img style="width:32px;" src="<?=get_product_image_url_for_product($product)?>" /></td>
														<td><?=$product->name ?></td>

														<td><?=$product->description ?></td>

														<td>
																<a href="<?=site_url('admin/product/unlink_product/'.$product->linked_product_id)?>" title="Unlink" ><i  class="bi bi-x ms-2 "></i></a>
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

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
