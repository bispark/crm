
<div class="pagetitle">
	<h1>Customers</h1>
</div>
<?php show_flash_message()?>



<?=$search_block?>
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

								</div>

								<table class="table table-borderless datatable table-striped">
									<thead>
										<tr>
											<th scope="col"></th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
												<a href="<?= base_url('customer/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Company
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
												<a href="<?= base_url('customer/index').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Contact
												</a>
											</th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
												<a href="<?= base_url('customer/index').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Customer Number
												</a>
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
												<a href="<?= base_url('customer/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Email
												</a>
											</th>
											<th scope="col">
												<?php /*
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "address1");?>
												<a href="<?= base_url('customer/index').'/sort_col/address1/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Address
												</a> */ ?>
												Address
											</th>
											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
												<a href="<?= base_url('customer/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Phone
												</a>
											</th>
											<th scope="col"></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $customer):?>
											<tr>
												<td><a href="<?=site_url("customer/details/".$customer->id)?>"><i  class="bi bi-arrow-up-right-square"></i></a></td>

												<td><?=$customer->company ? ucwords_null($customer->company) : ''?></td>
												<td><?=$customer->first_name ? ucwords_null($customer->first_name ." ". $customer->last_name) : ''?></td>
												<td><a target="_blank" href="<?=$customer_view_url."?q=".$customer->id?>"><?=$customer->id?></a> </td>
												<td><?=$customer->email ?></td>
												<td><?=get_customer_address_formatted($customer) ?></td>
												<td><?=get_customer_phones($customer)?>
												</td>

												<td><a href="<?=site_url("customer/details/".$customer->id)?>"><i  class="bi bi-arrow-up-right-square"></i></a></td>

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
