

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Line Item Groups</h1>
	</div>
	<button type="button" class="btn btn-primary edit_line_item_group_btn" data-id="">+ New Line Item Group</button>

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
													<th scope="col"></th>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
														<a href="<?= base_url('admin/line_item_analysis/line_item_groups').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
													</th>

													<th scope="col">
														 Vehicle Makes
													</th>

													<th scope="col">
													</th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $line_item_group):?>

													<tr>
														<td>
															<a href="<?=site_url('admin/line_item_analysis/index/'.$line_item_group->id)?>"  ><i  class="bi bi-bar-chart-line ms-2"></i></a>
													 </td>
														<td><?=$line_item_group->name ?></td>
														<td><?=$line_item_group->vehicle_types ?></td>
														<td>
																<a href="<?=site_url('admin/line_item_analysis/index/'.$line_item_group->id)?>"  ><i  class="bi bi-bar-chart-line ms-2"></i></a>
																<a href="#" class="edit_line_item_group_btn" title="Edit"  data-id = "<?=$line_item_group->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
																<a href="#" title="Delete" class="delete_btn" data-id="<?=$line_item_group->id?>"><i  class="bi bi-trash ms-2 "></i></a>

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



			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
