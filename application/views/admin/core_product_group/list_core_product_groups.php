

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Core Product Groups</h1>
	</div>
	<button type="button" class="btn btn-primary edit_core_product_group_btn" data-id="">+ New Core Product Group</button>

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

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
														<a href="<?= base_url('admin/core_product_group/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
													</th>
													<th scope="col">Description</th>

	                        <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $core_product_group):?>

													<tr>
														<td><?=$core_product_group->name ?></td>
															<td><?=$core_product_group->description ?></td>

		                        <td>
																		<a href="#" class="edit_core_product_group_btn" title="Edit" data-id="<?=$core_product_group->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
																		<a href="#" title="Delete" class="delete_btn" data-id="<?=$core_product_group->id?>"><i  class="bi bi-trash ms-2 "></i></a>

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







				</div><!-- End of rows -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
