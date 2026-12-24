<?php
/*
 * Created on April 15, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Customer Unsubscriptions</h1></div>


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
									   <a  class="export-link"  href="<?=site_url("export/customer_unsubscriptions")?>" >Export</a>
                   <?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable">
									<thead>
										<tr>
                      <th scope="col">
                        <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
                        <a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
                          <?=$link_obj->img?>
                          Company
                        </a>
                      </th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact Name
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_address1");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/shipping_address1/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Address
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_zip");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/shipping_zip/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Postcode
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_country");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>

                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "account_ts");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/account_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Date A/c Opened
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Phone
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_type");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>
                      <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "lead");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/lead/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Lead
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "unsubscription_ts");?>
												<a href="<?= base_url('report/customer_unsubscriptions').'/sort_col/unsubscription_ts/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Unsubscription Date
												</a>
											</th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $customer):?>
											<tr>
                        <td>
                          <a  href="<?=site_url('customer/details/'.$customer->id)?>">
                          <?=ucwords_null($customer->company) ?>
                        </a>
                        </td>
												<td><?=ucwords_null($customer->first_name ." ".$customer->last_name)?></td>
                        <td><?=get_customer_address_formatted($customer) ?></td>
                        <td><?=get_customer_zip($customer)?></td>
                        <td><?=get_customer_country($customer)?></td>
                        <td><?=date('d/m/Y',$customer->account_ts)?></td>
                        <td>
                          <a target="_blank" href="<?=$customer_view_url."?q=".$customer->id?>"><?=$customer->id?></a>

                        </td>
												<td><?=$customer->email ?>
													<?php if($customer->subscription_resume_date): ?>
														<hr>
														Paused till <?=date('d/m/Y', strtotime($customer->subscription_resume_date))?>
													<?php endif;?>
													<?php if($customer->other_name): ?>
														<hr>
														<span class="fw-bold" > Better contact:</span> <br>
														<?=$customer->other_name?> | <?=$customer->other_email?>
													<?php endif; ?>
												</td>
                        <td><?=get_customer_phones($customer) ?></td>
                        <td><?=$customer->customer_type?></td>
                        <?php $o = get_customer_grade($customer->account_type); ?>
                        <td><?=$o->label?></td>
                        <td><?=$customer->lead?></td>
												<td><?=$customer->unsubscription_ts ?  date('d/m/Y', $customer->unsubscription_ts): '' ?></td>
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
