

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Catalog Templates</h1>
	</div>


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
	                  <div class="row my-3">

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>

													<th scope="col">
	                          <?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
														<a href="<?= base_url('admin/catalog_template/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
	                        </th>





													<th scope="col">
														 <?php $link_obj =get_link_obj($sort_col, $sort_order, "vehicle_make_id");?>
														 <a href="<?= base_url('admin/catalog_template/index').'/sort_col/vehicle_make_id/sort_order/'.$link_obj->next_order.'/'?>">
															 <?=$link_obj->img?>
															 Vehicle Make
														 </a>
													</th>

													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $catalog_template):?>
													<tr>

		                        <td><?=$catalog_template->name ?></td>
														<td><?=get_vehicle_make_label($catalog_template->vehicle_make_id) ?></td>

														<td>
															<a href="#" class="edit_btn" title="Edit" data-id="<?=$catalog_template->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
																<a href="#" title="Delete" class="delete_btn" data-id="<?=$catalog_template->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
