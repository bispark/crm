

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>Contacts</h1>
	</div>
	<button type="button" class="btn btn-primary edit_contact_btn" data-id="">+ New Contact</button>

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
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
														<a href="<?= base_url('contact/index').'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Contact Id
														</a>
													</th>
													<th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
														<a href="<?= base_url('contact/index').'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Phone
														</a>
													</th>


	                        <th scope="col">
														<?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
														<a href="<?= base_url('contact/index').'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
															<?=$link_obj->img?>
															Email
														</a>
													</th>
													<th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
													 <a href="<?= base_url('contact/index').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Name
													 </a>
												 </th>
												 <th scope="col">
													 <?php $link_obj =get_link_obj($sort_col, $sort_order, "company");?>
													 <a href="<?= base_url('contact/index').'/sort_col/company/sort_order/'.$link_obj->next_order.'/'?>">
														 <?=$link_obj->img?>
														 Company
													 </a>
												 </th>

												 <th scope="col">
													<?php $link_obj =get_link_obj($sort_col, $sort_order, "address1");?>
													<a href="<?= base_url('contact/index').'/sort_col/address1/sort_order/'.$link_obj->next_order.'/'?>">
														<?=$link_obj->img?>
														Address (1)
													</a>
												</th>

												<th scope="col">
												 <?php $link_obj =get_link_obj($sort_col, $sort_order, "address2");?>
												 <a href="<?= base_url('contact/index').'/sort_col/address2/sort_order/'.$link_obj->next_order.'/'?>">
													 <?=$link_obj->img?>
													 Address (2)
												 </a>
											 </th>

											 <th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "city");?>
												<a href="<?= base_url('contact/index').'/sort_col/city/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													City
												</a>
											</th>

											<th scope="col">
											 <?php $link_obj =get_link_obj($sort_col, $sort_order, "state");?>
											 <a href="<?= base_url('contact/index').'/sort_col/state/sort_order/'.$link_obj->next_order.'/'?>">
												 <?=$link_obj->img?>
												 State
											 </a>
										 </th>
											<th scope="col">
											 <?php $link_obj =get_link_obj($sort_col, $sort_order, "country");?>
											 <a href="<?= base_url('contact/index').'/sort_col/country/sort_order/'.$link_obj->next_order.'/'?>">
												 <?=$link_obj->img?>
												 Country
											 </a>
										 </th>
										 <th scope="col">
											<?php $link_obj =get_link_obj($sort_col, $sort_order, "postcode");?>
											<a href="<?= base_url('contact/index').'/sort_col/postcode/sort_order/'.$link_obj->next_order.'/'?>">
												<?=$link_obj->img?>
												Postcode
											</a>
										</th>

	                       <th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $contact):?>

													<tr>

														<td>
															<a title="catalogue request" class="edit_single_catalog_request_btn" data-contact_id= <?=get_contact_id_formatted($contact->id)?> href="#"><i  class="bi bi-card-image ms-2" ></i></a>

															<?php if ($contact->phone): ?>
																<a title="mms" href="<?=site_url('contact/list_short_messages/'.$contact->id.'/any/'.MESSAGE_TYPE_MMS)?>"><i  class="bi bi-chat-left-text ms-2"></i></a>
																<a title="whatsapp" href="<?=site_url('contact/list_short_messages/'.$contact->id.'/any/'.MESSAGE_TYPE_WHATSAPP)?>"><i  class="bi bi-whatsapp ms-2"></i></a>
															<?php endif; ?>

																		<a href="#" class="edit_contact_btn" title="Edit" data-id="<?=$contact->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
																		<?php if($contact->can_delete == VALUE_YES): ?>
																			<a href="#" title="Delete" class="delete_contact_btn" data-id="<?=$contact->id?>"><i  class="bi bi-trash ms-2 "></i></a>
																		<?php endif; ?>

		                        </td>
														<td>
															<?=get_contact_id_formatted($contact->id)?>
														</td>
														<td><?=$contact->phone ?></td>
														<td><?=$contact->email ?></td>
													  <td><?=ucwords_null($contact->first_name. " ".$contact->last_name)?></td>
		                        <td><?=ucwords_null($contact->company)?></td>
														<td><?=$contact->address1 ?></td>
														<td><?=$contact->address2?></td>
														<td><?=ucwords_null($contact->city)?></td>
														<td><?=ucwords_null($contact->state)?></td>
														<td><?=ucwords_null($contact->country)?></td>
														<td><?=$contact->postcode?></td>


		                        <td>
															<a title="catalogue request" class="edit_single_catalog_request_btn" data-contact_id= <?=get_contact_id_formatted($contact->id)?> href="#"><i  class="bi bi-card-image ms-2" ></i></a>

															<?php if ($contact->phone): ?>
																<a title="mms" href="<?=site_url('contact/list_short_messages/'.$contact->id.'/any/'.MESSAGE_TYPE_MMS)?>"><i  class="bi bi-chat-left-text ms-2"></i></a>
																<a title="whatsapp" href="<?=site_url('contact/list_short_messages/'.$contact->id.'/any/'.MESSAGE_TYPE_WHATSAPP)?>"><i  class="bi bi-whatsapp ms-2"></i></a>
															<?php endif; ?>

																		<a href="#" class="edit_contact_btn" title="Edit" data-id="<?=$contact->id?>"><i  class="bi bi-pencil-square ms-2"></i></a>
																		<?php if($contact->can_delete == VALUE_YES): ?>
																			<a href="#" title="Delete" class="delete_contact_btn" data-id="<?=$contact->id?>"><i  class="bi bi-trash ms-2 "></i></a>
																		<?php endif; ?>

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







				</div><!-- End of rows -->


	    </section>

			<?php echo isset($pagination_block)? $pagination_block : ''?>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
