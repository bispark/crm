



		<section class="section dashboard mt-4">
	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >


	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-sm-10">
													<?php if (!empty($chatgpt_queries)): ?>
	                      	<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
												<?php endif;?>
											</div>


	                	</div>

										<?php if (empty($chatgpt_queries)): ?>
	                      <?php show_info("No records found.") ?>
										<?php else: ?>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>


													<?php if(get_is_admin()): ?>
														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "crm_user_first_name");?>
															<a href="<?= base_url('chatgpt/index').'/sort_col/crm_user_first_name/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																User
															</a>
														</th>
												<?php endif; ?>



														<th scope="col">
																Query

														</th>

														<th scope="col">
																Response

														</th>


														<th scope="col">
															<?php $link_obj =get_link_obj($sort_col, $sort_order, "created");?>
															<a href="<?= base_url('chatgpt/index').'/sort_col/created/sort_order/'.$link_obj->next_order.'/'?>">
																<?=$link_obj->img?>
																Date
															</a>
														</th>

														<th scope="col"></th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($chatgpt_queries as $record):?>

													<tr>
														<?php if(get_is_admin()): ?>
														<td >
															<?=ucfirst_null($record->crm_user_first_name). " ".ucfirst_null($record->crm_user_first_name)?>
														</td>
														<?php endif;?>

														<td >
														<?=nl2br($record->chatgpt_prompt_direction_text)?> <br>
														<?=nl2br($record->query)?>
														</td>
														<td >

															<?= nl2br(get_truncated_text($record->response, 400))?>

															<a href="#"  data-chatgpt_query_id="<?=$record->id?>" class="copy_btn" >
																<i style=" margin-left:10px" class="bi bi-clipboard"></i>

															</a>
														</td>

														<td >

														<?= utc_to_london_formatted_dmyhi(strtotime_utc($record->created)) ?>
														</td>

														<td>
															<a href="<?=site_url("chatgpt/view_response/".$record->id)?>"><i  class="bi bi-arrow-up-right-square me-3"></i></a>
															<?php if(get_is_admin()): ?>
															 	<a href="#" title="Delete" class="delete_btn" data-id="<?=$record->id?>"><i  class="bi bi-trash "></i></a>
														 	<?php endif;?>
														</td>

		                      </tr>
												<?php endforeach; ?>

	                    </tbody>
	                  </table>

										<?php endif; ?>

	                </div> <!-- end of card body -->



	              </div>
	            </div><!-- End Recent Sales -->



	          </div>
	        </div><!-- End Left side columns -->


	        </div>

	    </section>


				<?php echo isset($pagination_block)? $pagination_block : ''?>
