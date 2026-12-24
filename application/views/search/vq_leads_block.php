<section class="section dashboard">
	<h5 class="card-title mb-1">VQ Leads</h5>


	<div class="row">

		<!-- Left side columns -->
		<div class="col-lg-12">
			<div class="row">
				<!-- Recent Sales -->
				<div class="col-12" >
					<div class="card recent-sales overflow-auto" >
						<?php if (empty($vq_lead_records)): ?>
							<?php show_info("No records found") ?>

						<?php else: ?>

							<div class="card-body sortable searchable fixed-columns" >
								<div class="row">
									<div class="col-6">
										<h5 class="card-title"><span>Showing <?=$vq_lead_from_record?>-<?=$vq_lead_to_record?> of <?=$vq_lead_total_rows?></span></h5>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>
											<th scope="col"></th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
												<a href="<?= base_url('search/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "contact_name");?>
												<a href="<?= base_url('search/index').'/sort_col/contact_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
												<a href="<?= base_url('search/index').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('search/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>
											<th scope="col">

												Address
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
												<a href="<?= base_url('search/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Phone
												</a>
											</th>
											<th scope="col"></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($vq_lead_records as $vq_lead):?>
											<tr>
												<td><a href="<?=site_url("vq_lead/search")?>"><i  class="bi bi-arrow-up-right-square"></i></td>

												<td><?=$vq_lead->company ? ucwords_null($vq_lead->company) : ''?></td>
												<td><?=$vq_lead->contact_name ? ucwords_null($vq_lead->contact_name ) : ''?></td>
												<td> <?php if($vq_lead->customer_id): ?>
														<a target="_blank" href="<?=$customer_view_url."?q=".$vq_lead->customer_id?>"><?=$vq_lead->customer_id?></a> </td>
													<?php endif; ?>
												<td><?=$vq_lead->email ?></td>
												<td><?=get_customer_address_formatted($vq_lead) ?></td>
												<td><?=$vq_lead->phone?></td>

												<td><a href="<?=site_url("vq_lead/search")?>"><i  class="bi bi-arrow-up-right-square"></i></td>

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
