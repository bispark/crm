

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Email Flows</h1>
	</div>
	<button type="button" class="btn btn-primary edit_email_flow_btn" data-id="">+ New Email Flow</button>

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
	                        <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "name");?>
														<a href="<?= base_url('admin/email_flow/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
													</th>
													<th scope="col">
													 Description
												  </th>


	                        <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $email_flow):?>

													<tr>

														<td><?=$email_flow->name ?>
															<?php if($email_flow->is_default == VALUE_YES): ?>
															<span class="badge bg-success">Default</span>
															<?php endif; ?>
														</td>

														<td><?=$email_flow->description ?></td>

		                        <td>
															<a title="templates" href="<?=site_url('admin/email_flow/templates/'.$email_flow->id)?>"><i  class="bi bi-layers ms-2"></i></a>

																		<a href="#" class="edit_email_flow_btn" title="Edit" data-id="<?=$email_flow->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>

																		<a href="#" title="Delete" class="delete_btn" data-id="<?=$email_flow->id?>"><i  class="bi bi-trash ms-2 "></i></a>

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
