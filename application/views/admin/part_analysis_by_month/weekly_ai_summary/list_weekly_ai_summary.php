

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle">
		<h1>Weekly AI Summary ~ <?=get_part_group_type_label($part_group_type_id)?></h1>
		<nav>
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?=site_url('admin/part_analysis_by_month/index/'.$part_group_type_id)?>">Part Analysis By Month</a></li>
				<li class="breadcrumb-item active">Weekly AI Summary ~ <?=get_part_group_type_label($part_group_type_id)?></li>
			</ol>
		</nav>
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
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "created");?>
													 <a href="<?= base_url('admin/part_analysis_by_month/weekly_ai_summary').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Date
													 </a>
												 </th>

												 <th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "year");?>
													 <a href="<?= base_url('admin/part_analysis_by_month/weekly_ai_summary').'/sort_col/year/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Year
													 </a>
												 </th>
												 <th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "service_type");?>
													<a href="<?= base_url('admin/part_analysis_by_month/weekly_ai_summary').'/sort_col/service_type/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Service Type
													</a>
												</th>

												<?php /*

												<th scope="col">
												 <?php $link_obj =get_link_obj($sort_col, $sort_order, "part_group_type_id");?>
												 <a href="<?= base_url('admin/part_analysis_by_month/weekly_ai_summary').'/sort_col/part_group_type_id/sort_order/'.$link_obj->next_order.'/'?>">
													 <?=$link_obj->img?>
													 Part Group Type
												 </a>
											 </th> */ ?>

												<th scope="col">
												 Query
											 </th>

											 <th scope="col">
											 Analysis
											 </th>


											<th scope="col">

										  </th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>

													<tr>
														<td>
															<?= utc_to_london_formatted_dmyhi(strtotime_utc($record->created)) ?>
														</td>
														<td>
															<?= $record->year ?>
														</td>
														<td>
															<?= ucwords_null($record->service_type) ?>
														</td>

<?php /*
														<td>
															<?= get_part_group_type_label($record->part_group_type_id) ?>
														</td> */ ?>

														<td role="button" class="link-primary show-analysis-btn" data-type="query" data-id = "<?=$record->id?>">
															<?= $record->query_short ?>
														</td>
														<td role="button" class="link-primary show-analysis-btn" data-type="response" data-id = "<?=$record->id?>">
															<?= $record->response_short ?>
														</td>


		                        <td>

																		<a href="#" title="Delete" class="delete_btn" data-id="<?=$record->id?>"><i  class="bi bi-trash ms-2 "></i></a>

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
