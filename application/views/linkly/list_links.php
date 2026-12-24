

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Linkly ~ All Tracking Links</h1>
	</div>
</div>



		<?=$search_block?>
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
														<a href="<?= base_url('linkly/index').'/sort_col/name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Name
														</a>
													</th>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "clicks_today");?>
														<a href="<?= base_url('linkly/index').'/sort_col/clicks_today/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Today <?= $click_summmary ? " ($click_summmary->total_clicks_today)" : ''?>
														</a>
													</th>
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "clicks_previous_day");?>
													 <a href="<?= base_url('linkly/index').'/sort_col/clicks_previous_day/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Previous Day <?= $click_summmary ? " ($click_summmary->total_clicks_previous_day)" : ''?>
													 </a>
												 </th>
												 <th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "clicks_thirty_days");?>
													 <a href="<?= base_url('linkly/index').'/sort_col/clicks_thirty_days/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 30 Days <?= $click_summmary ? " ($click_summmary->total_clicks_thirty_days)" : ''?>
													 </a>
												 </th>
												 <th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "clicks_total");?>
													 <a href="<?= base_url('linkly/index').'/sort_col/clicks_total/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Total <?= $click_summmary ? " ($click_summmary->all_time_clicks_total)" : ''?>
													 </a>
												 </th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $link):?>

													<tr>
														<td><?=$link->name ?></td>
														<td><?=$link->clicks_today ?></td>
													  <td><?=$link->clicks_previous_day ?></td>
														<td><?=$link->clicks_thirty_days ?></td>
														<td><?=$link->clicks_total ?></td>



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
