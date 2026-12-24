
<div class="pagetitle "><h1>Marketing Lead Notes</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('marketing_lead')?>">Marketing Leads</a></li>
			<li class="breadcrumb-item active">Marketing Lead Notes</li>
		</ol>
	</nav>
</div>

<div class="d-flex justify-content-between align-items-center  " >
		<div class="pagetitle "></div>
		<button type="button" class="btn btn-outline-primary edit_marketing_lead_note_btn" data-marketing_lead_id="<?=$marketing_lead->id?>" >+ New Note</button>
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
													<th scope="col">CVE Agent </th>
													<th scope="col">Note Date </th>
													<th scope="col">Original Note </th>
	                        <th scope="col">Call Back Required </th>
													<th scope="col">Call Back Result Note </th>
													<th scope="col">Call Back Result Tag </th>


													<th scope="col"></th>
	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $marketing_lead_note):?>
													<tr>
		                        <td>
															<img style="width:32px;" src="<?=get_profile_image_url($marketing_lead_note->user_id)?>" />
															<?= ucwords_null($marketing_lead_note->first_name." ".$marketing_lead_note->last_name)?></td>

															<td><?=get_message_date_formatted_dmy_his(mysql_date_to_utc($marketing_lead_note->created, '+0')) ?></td>
														<td><?=$marketing_lead_note->text ?></td>
														<td><?=$marketing_lead_note->callback_required == VALUE_YES ? "Yes" : "No"?></td>
														<td><?=$marketing_lead_note->callback_result_text ? $marketing_lead_note->callback_result_text: 'na' ?></td>
														<td><?=$marketing_lead_note->callback_result_tag ? $marketing_lead_note->callback_result_tag: 'na' ?></td>



														<td>
															<a href="#" class="edit_marketing_lead_note_btn"   title="Edit" data-marketing_lead_id="<?=$marketing_lead->id?>"  data-note_id="<?=$marketing_lead_note->id?>" ><i  class="bi bi-pencil-square"></i></a>
															<a href="#" title="Delete" class="delete_marketing_lead_note_btn"    data-note_id="<?=$marketing_lead_note->id?>"><i  class="bi bi-trash ms-2 "></i></a>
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

	    </section>
				<?php echo isset($pagination_block)? $pagination_block : ''?>


			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>
