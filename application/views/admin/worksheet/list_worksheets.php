

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Report Data</h1>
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
														<a href="<?= base_url('admin/worksheet/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
													</th>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "modified");?>
														<a href="<?= base_url('admin/worksheet/index').'/sort_col/modified/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Last Update
														</a>
													</th>


	                        <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $worksheet):?>

													<tr>
														<td><?=$worksheet->name ?>
															<a href="<?=site_url("admin/worksheet/list_data/".$worksheet->id)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
														</td>
														<td><?=utc_to_london_formatted_dmyhi($worksheet->api_ts) ?></td>

		                        <td>
															<?php if(get_is_admin()): ?>
																<a href="#" title="Delete" class="delete_worksheet_btn" data-id="<?=$worksheet->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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







				</div><!-- End of rows -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
