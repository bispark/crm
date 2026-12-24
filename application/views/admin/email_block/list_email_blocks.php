
<!--
<div class="pagetitle">
	<h1>email_blocks</h1>
</div> -->
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Email Blocks</h1>
	</div>
	<button type="button" class="btn btn-primary edit_btn" id="edit_btn_">+ New Email Block</button>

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
														<a href="<?= base_url('admin/email_block/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
													</th>
													<th scope="col">Image </th>

													<th scope="col">Image Alignment</th>

													<th scope="col">Fit Image to Screen Width</th>

													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $email_block):?>
													<tr>
		                        <td>
															<?php if($email_block->url): ?>
																<a href="<?=$email_block->url?>" target="_blank"><?=$email_block->name ?></a>
															<?php else: ?>
															<?=$email_block->name ?>
														<?php endif ?> <br><br>


															[[emailblock_<?=$email_block->name?>]] <br>
															{{emailblock_<?=$email_block->name?>}}

														</td>
														<td><img style="width:150px;" src="<?=get_email_block_image_url_for_email_block($email_block)?>" /></td>



														<td> <?=strtolower($email_block->alignment)?> </td>
														<td> <?=$email_block->fit_to_device_width == VALUE_YES ? 'Yes' : 'No'?> </td>


														<td>
															<a href="#" class="edit_btn" title="Edit" id="edit_btn_<?=$email_block->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
															<a href="#" title="Delete" class="delete_btn" id="delete_btn_<?=$email_block->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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
