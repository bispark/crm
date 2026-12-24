
<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle">
		<h1>Missed Opportunities</h1>
	</div>
	<button type="button" class="btn btn-primary edit_btn" data-id="">+ New Opportunity</button>

</div>




    <?php show_flash_message()?>

		<section class="section dashboard mt-4">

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
														<a href="<?= base_url('missed_opportunity/index').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Date
														</a>
													</th>
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "part_description");?>
													 <a href="<?= base_url('missed_opportunity/index').'/sort_col/part_description/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Part Description
													 </a>
												 </th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "fault");?>
														<a href="<?= base_url('missed_opportunity/index').'/sort_col/fault/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Fault
														</a>
													</th>

	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "vehicle");?>
														<a href="<?= base_url('missed_opportunity/index').'/sort_col/vehicle/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Vehicle
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
														<a href="<?= base_url('missed_opportunity/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Company
														</a>
													</th>

													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_name");?>
														<a href="<?= base_url('missed_opportunity/index').'/sort_col/contact_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Customer Name
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
														<a href="<?= base_url('missed_opportunity/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Phone
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
														<a href="<?= base_url('missed_opportunity/index').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Customer Number
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "user_first_name");?>
														<a href="<?= base_url('missed_opportunity/index').'/sort_col/user_first_name/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															CVE Agent
														</a>
													</th>

													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $missed_opportunity):?>
													<tr>

														<td>
															<?php /*
														<?=get_message_date_formatted_dmy_his(mysql_date_to_utc($missed_opportunity->created, '+0')) ?>
														*/ ?>
														<?= get_date_formatted_dmy($missed_opportunity->created) ?>

														</td>


														<td><?=$missed_opportunity->part_description ?></td>
														<td><?=$missed_opportunity->fault ?></td>
														<td><?=$missed_opportunity->vehicle ?></td>
														<td>

															<?php if (!$missed_opportunity->customer_id): ?>
																<?=ucwords_null($missed_opportunity->company)?>
															<?php else: ?>
																<a  href="<?=site_url('customer/details/'.$missed_opportunity->customer_id)?>">
																	<?=ucwords_null($missed_opportunity->company)?>
																</a>
															<?php endif; ?>


														</td>

														<td><?=$missed_opportunity->contact_name ? ucwords_null($missed_opportunity->contact_name ) : ''?></td>
														<td><?=$missed_opportunity->phone ?></td>
														<td>
															<?php if ($missed_opportunity->customer_id): ?>
			 												 <a target="_blank" href="<?=get_customer_view_url()."?q=".$missed_opportunity->customer_id?>"><?=$missed_opportunity->customer_id?></a>
			 											 <?php endif; ?>

														</td>

														<td>
															<img style="width:32px;" src="<?=get_profile_image_url($missed_opportunity->user_id)?>" />
															<?= ucwords_null($missed_opportunity->user_first_name." ".$missed_opportunity->user_last_name)?>
														</td>
														<td>
															<a href="#" class="edit_btn" title="Edit" data-id ="<?=$missed_opportunity->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
															<a href="#" title="Delete" class="delete_btn" data-id ="<?=$missed_opportunity->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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
