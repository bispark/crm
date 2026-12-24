

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle"><h1>Engineers Available ~ <?=date("d/m/Y", $ts)?></h1>
		<nav>
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?=site_url('admin/workflow/engineers_available')?>">Engineers Calendar</a></li>
				<li class="breadcrumb-item active">Engineers Available ~ <?=date("d/m/Y", $ts)?></li>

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

										<?php show_info("No engineers available.", 'mt-3') ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                        <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>

											<div class="col-6">
												 <h5 class="card-title"><span>Total Available Hours: <?=$total_availability_hours?></span></h5>
										 </div>

	                	</div>

	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
														<a href="<?= base_url('admin/availability/list_engineers_available/'.$ts).'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															User
														</a>
													</th>
													<?php /*
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "role");?>
													 <a href="<?= base_url('admin/availability/list_engineers_available/'.$ts).'/sort_col/role/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Role
													 </a>
												 </th> */ ?>
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "default_availability_hours");?>
													 <a href="<?= base_url('admin/availability/list_engineers_available/'.$ts).'/sort_col/default_availability_hours/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Hours
													 </a>
												 </th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>

													<tr>
														<td>

															<a  href="<?=site_url("admin/availability/index/".$record->engineer_id)?>" ><i  class="bi bi-calendar2-check  me-2 "></i></a>

															<?=ucwords_null($record->first_name. " ".$record->last_name) ?>



														</td>
													


														<td>
															<?php if($record->availability_status_id) :?>
																<?=get_availability_status_label($record->availability_status_id);?> -
															<?php endif;?>
															<?=number_format($record->availability_hours, 1)?>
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



				</div><!-- End row -->
	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>
