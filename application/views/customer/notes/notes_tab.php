

<div class="d-flex justify-content-between align-items-center  mt-4">
		<div class="pagetitle "></div>
		<button type="button" class="btn btn-outline-primary edit_note_btn" data-customer_id="<?=$customer->id?>" >+ New Note</button>
</div>


    <?php show_flash_message()?>

		<section class="section dashboard mt-4">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>
                      <?php show_info("No notes found.") ?>
									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>

	                	</div>


	                  <table class="table table-borderless datatable">
	                    <thead>
	                      <tr>
													<th scope="col"></th>
													<th scope="col">CVE Agent </th>
													<th scope="col">Note Date </th>
													<th scope="col">Original Note </th>


	                        <th scope="col">Call Back Required </th>
													<th scope="col">Call Back Result Note </th>
													<th scope="col">Call Back Result Tag </th>
													<th scope="col">Welcome Call </th>
													<th scope="col">Welcome Call Result Note </th>
													<th scope="col">Welcome Call Result Tag </th>

													<th scope="col">Lapsed Call </th>
													<th scope="col">Lapsed Call Result Note </th>
													<th scope="col">Lapsed Call Result Tag </th>

													<th scope="col">Marketing Email </th>
													<th scope="col">Marketing Email Result Note </th>
													<th scope="col">Marketing Email Result Tag </th>

													<th scope="col">CloudTalk AI </th>
													<th scope="col">CloudTalk Call Result Note </th>
													<th scope="col">CloudTalk Call Result Tag </th>
													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $note):?>
													<tr>
														<td>
															<a href="#" class="edit_note_btn"   title="Edit" data-customer_id="<?=$customer->id?>"  data-note_id="<?=$note->id?>" ><i  class="bi bi-pencil-square"></i></a>
															<a href="#" title="Delete" class="delete_note_btn"     data-note_id="<?=$note->id?>"><i  class="bi bi-trash "></i></a>
														</td>
		                        <td>
															<img style="width:32px;" src="<?=get_profile_image_url($note->user_id)?>" />
															<?= ucwords_null($note->first_name." ".$note->last_name)?>
														</td>

															<td><?=get_message_date_formatted_dmy_his(mysql_date_to_utc($note->created, '+0')) ?></td>
														<td>
															<?=$note->text ?>
															<?php if($note->call_plus_form_call_uuid && get_can_view_call_plus_form_by_uuid_user_id($note->call_plus_form_call_uuid, get_user_id())): ?>
																<br>
																<a target="_blank"  href="<?=site_url('call_plus/edit/'.$note->call_plus_form_call_uuid)?>" ><span class="badge bg-secondary">Call Plus <i  class="bi bi-arrow-up-right-square"></i></span> </a>
															<?php endif; ?>

														</td>

														<td><?=$note->callback_required == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$note->callback_result_text ? $note->callback_result_text: 'na' ?></td>
														<td><?=$note->callback_result_tag ? $note->callback_result_tag: 'na' ?></td>


														<td><?=$note->welcome_call == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$note->welcome_call_result_text ? $note->welcome_call_result_text: 'na' ?></td>
														<td><?=$note->welcome_call_result_tag ? $note->welcome_call_result_tag: 'na' ?></td>

														<td><?=$note->lapsed_call == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$note->lapsed_call_result_text ? $note->lapsed_call_result_text: 'na' ?></td>
														<td><?=$note->lapsed_call_result_tag ? $note->lapsed_call_result_tag: 'na' ?></td>

														<td><?=$note->marketing_call == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$note->marketing_call_result_text ? $note->marketing_call_result_text: 'na' ?></td>
														<td><?=$note->marketing_call_result_tag ? $note->marketing_call_result_tag: 'na' ?></td>

														<td><?=$note->cloudtalk_call == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$note->cloudtalk_call_result_text ? $note->cloudtalk_call_result_text: 'na' ?></td>
														<td><?=$note->cloudtalk_call_result_tag ? $note->cloudtalk_call_result_tag: 'na' ?></td>

														<td>
															<a href="#" class="edit_note_btn"   title="Edit" data-customer_id="<?=$customer->id?>"  data-note_id="<?=$note->id?>" ><i  class="bi bi-pencil-square"></i></a>
															<a href="#" title="Delete" class="delete_note_btn"   i  data-note_id="<?=$note->id?>"><i  class="bi bi-trash "></i></a>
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
