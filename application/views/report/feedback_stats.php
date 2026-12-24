<?php
/*
 * Created on April 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Product Review Stats</h1></div>


<section class="section dashboard">
	<h5 class="card-title mb-1"> </h5>

  <?php show_flash_message()?>
	<div class="row">

		<!-- Left side columns -->
		<div class="col-lg-12">
			<div class="row">
				<!-- Recent Sales -->
				<div class="col-12" >
					<div class="card recent-sales overflow-auto" >
						<?php if (empty($records)): ?>
                <?php show_info("No records found.")?>
						<?php else: ?>

							<div class="card-body sortable searchable fixed-columns" >
								<div class="row">
									<div class="col-6">
										<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
									</div>
                  <div class="col-6">
                    <?php if (get_is_admin()): ?>
									   <a  class="export-link"  href="<?=site_url("export/feedback_stats")?>" >Export</a>
                   <?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable">
									<thead>
										<tr>
											<?php /*
											<th scope="col">
											</th> */ ?>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "review_received_date");?>
												<a href="<?= base_url('report/feedback_stats').'/sort_col/review_received_date/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Review Received Date
												</a>
											</th>

                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                        <a href="<?= base_url('report/feedback_stats').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Company
                        </a>
                      </th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('report/feedback_stats').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact Name
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
												<a href="<?= base_url('report/feedback_stats').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>
											<?php /*
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "feedback_obtainer");?>
												<a href="<?= base_url('report/feedback_stats').'/sort_col/feedback_obtainer/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Feedback Obtained By
												</a>
											</th>
											*/ ?>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "platform");?>
												<a href="<?= base_url('report/feedback_stats').'/sort_col/platform/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Feedback Platform
												</a>
											</th>



                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "product_review");?>
												<a href="<?= base_url('report/feedback_stats').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Product Review
												</a>
											</th>



										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $customer):?>
											<tr>
												<?php /*
												<td>
													<a href="#" class="edit_btn" title="Edit" data-customer_id="<?=$customer->id?>">
							              <i style=" margin-left:10px" class="bi bi-pencil-square"></i>
							            </a>
												</td>
												*/ ?>

												<td><?=get_date_formatted_dmy($customer->review_received_date)?></td>
                        <td>
                          <a  href="<?=site_url('customer/details/'.$customer->id)?>">
                          	<?=ucwords_null($customer->company) ?>
                        	</a>
                        </td>
												<td><?=ucwords_null($customer->first_name ." ".$customer->last_name)?></td>


                        <td>
                          <a target="_blank" href="<?=$customer_view_url."?q=".$customer->id?>"><?=$customer->id?></a>

                        </td>
												<?php /*
												<td><?=$customer->feedback_obtainer ?></td>
												*/ ?>
												<td><?=$customer->platform ?></td>
												<td><?=$customer->product_review ?></td>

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
