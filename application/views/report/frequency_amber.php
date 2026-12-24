
<div class="pagetitle">
	<h1>Frequency Amber</h1>
</div>


<?php show_flash_message()?>


<?php show_errors($errors)?>




<section class="section dashboard">
	<?=$legend_block?>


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
											<a  class="export-link"  href="<?=site_url("export/frequency_amber")?>" >Export</a>
										<?php endif; ?>
									</div>

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
												<a href="<?= base_url('report/frequency_amber').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('report/frequency_amber').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('report/frequency_amber').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "account_type");?>
												<a href="<?= base_url('report/frequency_amber').'/sort_col/account_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Grade
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_type");?>
												<a href="<?= base_url('report/frequency_amber').'/sort_col/customer_type/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Type
												</a>
											</th>


											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
												<a href="<?= base_url('report/frequency_amber').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "shipping_country");?>
												<a href="<?= base_url('report/frequency_amber').'/sort_col/shipping_country/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Country
												</a>
											</th>

											<th scope="col">
													Performance
											</th>
											<th scope="col">
													Frequency
											</th>

											<th scope="col">
													Fleet
											</th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $customer):?>
											<tr>

												<td>
													<a href="<?=site_url("customer/details/".$customer->id)?>">
														<?=$customer->company ? ucwords_null($customer->company) : ''?>
													</a>
											  </td>


												<td><?=$customer->first_name ? ucwords_null($customer->first_name ." ". $customer->last_name) : ''?></td>
												<td><?=$customer->email ?></td>
												<?php $o = get_customer_grade($customer->account_type); ?>
												<td><?=$o->label?></td>
												<td><?=$customer->customer_type?></td>
												<td><a target="_blank" href="<?=get_customer_view_url()."?q=".$customer->id?>"><?=$customer->id?></a> </td>
												<td><?=get_customer_country($customer)?></td>
												<td><?=$customer->performance_badge?>
<?php /*
<br>==<?= $customer->delay_percent?> ==
*/ ?>
												</td>
												<td><?=$customer->score_badge?></td>

												<td><?=@implode(", ", get_customer_fleets($customer))?></td>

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
