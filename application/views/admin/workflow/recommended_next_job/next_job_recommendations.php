<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle">
		<h1>Workflow</h1>
	</div>




</div>


		<section class="section dashboard mt-4">

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >


	                <div class="card-body sortable searchable fixed-columns" >


										<?php if (empty($engineers)): ?>
	                      <?php show_info("No records found.") ?>
										<?php else: ?>


                      <table class="table table-borderless datatable table-striped" >
                        <thead>
                          <tr>

                            <th scope="col">
                              <?php $link_obj =get_link_obj($sort_col, $sort_order,  "first_name");?>
                              <a href="<?= base_url('admin/workflow/next_job_recommendations').'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
                                <?=$link_obj->img?>
                                  Engineer
                              </a>
                            </th>



                            <th scope="col">
                            Current Jobs
                            </th>



                            <th scope="col">
                                Recommended Next Job
                            </th>


                            <th scope="col">
                              Products
                            </th>

                            <th scope="col">
                              Age Since Received
                            </th>
                            <th scope="col">
                              Last Note Date
                            </th>
                            <th scope="col">
                              Last Note
                            </th>
                            <th scope="col">
                              Score
                            </th>




                          </tr>

                        </thead>
                        <tbody>
                          <?php foreach ($engineers as $engineer):?>
                          <tr>


                            <td>
                                <?=ucwords_null($engineer->first_name. " ".$engineer->last_name)?>
                            </td>

                            <td>

                              <?php foreach ($engineer->current_order_ids as $order_id): ?>
                                <a target="_blank" href="<?=get_order_view_url().$order_id?>"><?=$order_id?></a><br>
                              <?php endforeach; ?>

                            </td>

                            <td>
															<?php if($engineer->next_order): ?>
															<a target="_blank" href="<?=get_order_view_url().$engineer->next_order->id?>"><?=$engineer->next_order->id?></a>

															<?php endif; ?>
                            </td>


                            <td>
															<?php if($engineer->next_order && !empty($engineer->next_order->parts)): ?>
								                <?=implode("<br>", $engineer->next_order->parts) ?>
								              <?php endif;?>
                            </td>

                            <td>

															<?php if($engineer->next_order): ?>
								                <?=get_time_elapsed_dh($engineer->next_order->inside_ts, time())?>
								              <?php endif;?>
                            </td>
                            <td>
															<?php if($engineer->next_order): ?>
                              	<?= $engineer->next_order->latest_fixably_note_ts > 0 ? utc_to_london_formatted_dmyhi(intval($engineer->next_order->latest_fixably_note_ts)): ''?>
															<?php endif; ?>
														</td>
                            <td>
															<?php if($engineer->next_order): ?>
																<?php $cnt = 0; foreach ($engineer->next_order->notes as $note): ?>
									                <?=$note->text?>
									                <?php if($cnt < count($engineer->next_order->notes) - 1): ?>
									                  <hr/>
									                <?php endif; ?>
									              <?php $cnt++; endforeach; ?>
															<?php endif; ?>
                            </td>
                            <td>
                              <?=$engineer->next_order ? number_format($engineer->next_order->priority_score, 2) : ''?>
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
