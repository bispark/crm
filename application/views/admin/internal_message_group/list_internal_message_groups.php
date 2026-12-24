
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Internal Message Groups</h1>
	</div>
	<button type="button" class="btn btn-primary edit_internal_message_group_btn" data-id="">+ New Internal Message Group</button>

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
	                      <h5 class="card-title"><?php /* <span>Showing <?=$total_rows?> records</span>*/ ?></h5>
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
	                        <th scope="col">Name </th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $internal_message_group):?>
													<tr>
		                        <td><?=$internal_message_group->name ?></td>

														<td>
															<a href="#" class="edit_internal_message_group_btn" title="Edit" data-id="<?=$internal_message_group->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
															<a href="#" title="Delete" class="internal_message_group_delete_btn" data-id="<?=$internal_message_group->id?>"><i  class="bi bi-trash  "></i></a>
        										</td>
		                      </tr>
												<?php endforeach; ?>

	                    </tbody>
	                  </table>

	                </div> <!-- end of card body -->

								<?php endif; ?>

	              </div>
	            </div>

	          </div>
	        </div><!-- End Left side columns -->

	        </div><!-- End Right side columns -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>
			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
