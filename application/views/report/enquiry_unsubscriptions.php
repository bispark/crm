<?php
/*
 * Created on July 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Enquiry Unsubscriptions</h1></div>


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
									   <a  class="export-link"  href="<?=site_url("export/enquiry_unsubscriptions")?>" >Export</a>
                   <?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable">
									<thead>
										<tr>
                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                        <a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Company
                        </a>
                      </th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_name");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/contact_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Enquiry Number
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "job_title");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/job_title/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Job Title
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>

                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
												Phone
												</a>
											</th>
											<th scope="col">
												Address
											</th>


                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "country");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "postcode");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/postcode/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Postcode
												</a>
											</th>

                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "industry");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/industry/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Industry
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "interest");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/interest/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Interest
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "unsubscription_ts");?>
												<a href="<?= base_url('report/enquiry_unsubscriptions').'/sort_col/unsubscription_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Unsubscription Date
												</a>
											</th>


										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $enquiry):?>
											<tr>
                        <td>

                          <?=ucwords_null($enquiry->company) ?>
                        </td>
												<td><?=$enquiry->contact_name ? ucwords_null($enquiry->contact_name ) : ''?></td>
												<td><?=get_enquiry_number_formatted($enquiry->id) ?></td>
												<td><?=ucwords_null($enquiry->job_title) ?></td>
												<td><?=$enquiry->email ?>
													<?php if($enquiry->subscription_resume_date): ?>
														<hr>
														Paused till <?=date('d/m/Y', strtotime($enquiry->subscription_resume_date))?>
													<?php endif;?>
													<?php if($enquiry->other_name): ?>
														<hr>
														<span class="fw-bold" > Better contact:</span> <br>
														<?=$enquiry->other_name?> | <?=$enquiry->other_email?>
													<?php endif; ?>
												</td>
												<td><?=$enquiry->phone?></td>
												<td><?=$enquiry->address ?></td>
												<td><?=ucwords_null($enquiry->country) ?></td>
												<td><?=$enquiry->postcode ?></td>
												<td><?=$enquiry->industry ?></td>
												<td><?=$enquiry->interest ?></td>
												<td><?=$enquiry->unsubscription_ts ?  date('d/m/Y', $enquiry->unsubscription_ts): '' ?></td>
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
