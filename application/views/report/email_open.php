
<div class="pagetitle">
	<h1>Email Open Report</h1>
</div>


<?php show_flash_message()?>


<?php show_errors($errors)?>




<section class="section dashboard">
	<h5 class="card-title"> </h5>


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
									<div class="col-6">
										<?php if (get_is_admin()): ?>
											<a  class="export-link"  href="<?=site_url("export/email_open")?>" >Export</a>
										<?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
												<a href="<?= base_url('report/email_open').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('report/email_open').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('report/email_open').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
												<a href="<?= base_url('report/email_open').'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_type");?>
												<a href="<?= base_url('report/email_open').'/sort_col/customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
												<a href="<?= base_url('report/email_open').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_country");?>
												<a href="<?= base_url('report/email_open').'/sort_col/shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "subject");?>
												<a href="<?= base_url('report/email_open').'/sort_col/subject/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Subject
												</a>
											</th>
											<?php /*

											<th scope="col">
													Performance
											</th>
											<th scope="col">
													Frequency
											</th>
											*/ ?>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "created");?>
												<a href="<?= base_url('report/email_open').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email Sent Date
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "open_count");?>
												<a href="<?= base_url('report/email_open').'/sort_col/open_count/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Open Count
												</a>
											</th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $message):?>
											<tr>

												<td>
													<a href="<?=site_url("customer/details/".$message->customer_id)?>">
														<?=$message->customer_company ? ucwords_null($message->customer_company) : ''?>
													</a>
											  </td>


												<td><?=$message->customer_first_name ? ucwords_null($message->customer_first_name ." ". $message->customer_last_name) : ''?></td>
												<td><?=$message->customer_email ?></td>
												<?php $o = get_customer_grade($message->customer_account_type); ?>
												<td><?=$o->label?></td>
												<td><?=$message->customer_type?></td>
												<td><a target="_blank" href="<?=get_customer_view_url()."?q=".$message->customer_id?>"><?=$message->customer_id?></a> </td>
												<td><?=$message->customer_shipping_country ?  $message->customer_shipping_country : $message->customer_billing_country?></td>
												<td><?=$message->subject?></td>
												<?php /*
												<td><?=$message->performance_badge?></td>
												<td><?=$message->score_badge?></td>
												*/ ?>
												<td><?=$message->sent_ts > 0 ? utc_to_london_formatted_dmyhi($message->sent_ts): ''?></td>
												<td><?=$message->open_count?></td>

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
