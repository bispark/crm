


<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle">
		<h1>To Do List</h1>
	</div>
	<button type="button" class="btn btn-primary edit_task_btn" data-id="">+ New Task</button>

</div>

<?php /*
<iframe src="https://dashboard.tawk.to/" width="100%" height="600px" frameborder="0"></iframe>
*/ ?>


    <?php show_flash_message()?>

		<section class="section dashboard mt-4">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>
                      <?php show_info("No tasks found.") ?>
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
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "title");?>
															<a href="<?= base_url('task/index').'/sort_col/title/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Title
															</a>
														</th>

													<th scope="col">Note </th>

													<?php if (get_is_admin()): ?>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
															<a href="<?= base_url('task/index').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Assignee
															</a>
														</th>
													<?php endif; ?>



														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "status_id");?>
															<a href="<?= base_url('task/index').'/sort_col/status_id/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Status
															</a>
														</th>


														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "review_ts");?>
															<a href="<?= base_url('task/index').'/sort_col/review_ts/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Review Date
															</a>
														</th>


													<th scope="col">Review Note</th>
													<th scope="col"> </th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $task):?>
													<tr>
														<td><?=$task->title ?></td>
														<td><?=$task->description ?></td>
														<?php if (get_is_admin()): ?>
			                        <td>
																<img style="width:32px;" src="<?=get_profile_image_url($task->user_id)?>" />
																<?= ucwords_null($task->first_name." ".$task->last_name)?>
															</td>
														<?php endif; ?>

														<td><?=get_task_status_label($task->status_id)?></td>

														<td>
															<?php if ($task->is_reviewed == VALUE_YES): ?>
																<?=utc_to_london_formatted_dmyhi($task->review_ts) ?>
															<?php else: ?>


															<?php endif; ?>
														</td>

														<td> <?=$task->review_note?></td>

														<td>
															<?php if (get_can_edit_task($task)): ?>
																<a href="#" class="edit_task_btn"   title="Edit" data-id="<?=$task->id?>"   ><i  class="bi bi-pencil-square ms-2"></i></a>
															<?php endif; ?>
															<?php if (get_can_delete_task($task)): ?>
																<a href="#" title="Delete" class="delete_task_btn"    data-id="<?=$task->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
