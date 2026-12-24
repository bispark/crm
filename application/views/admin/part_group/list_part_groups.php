

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Part Groups</h1>
	</div>
	<button type="button" class="btn btn-primary edit_part_group_btn" data-id="">+ New Part Group</button>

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
														<a href="<?= base_url('admin/part_group/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "type_id");?>
														<a href="<?= base_url('admin/part_group/index').'/sort_col/type_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Type
														</a>
													</th>
	                        <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $part_group):?>

													<tr>
														<td><?=$part_group->name ?></td>
														<td><?=get_part_group_type_label($part_group->type_id) ?></td>
		                        <td>
																		<a href="#" class="edit_part_group_btn" title="Edit" data-id="<?=$part_group->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
																		<a href="#" title="Delete" class="delete_btn" data-id="<?=$part_group->id?>"><i  class="bi bi-trash ms-2 "></i></a>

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
