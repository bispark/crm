<?php
/*
 * Created on December 21, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Traffic Lights</h1></div>



    <section class="section dashboard mt-4">
      <?=$legend_block?>
        <?php show_flash_message()?>

	      <div class="row">

	        <!-- Left side columns -->
	        <div class="col-lg-12">
	          <div class="row">
	            <div class="col-12" >
	              <div class="card recent-sales overflow-auto" >
									<?php if (empty($records)): ?>

                      <?php show_info("No records found.") ?>

									<?php else: ?>

	                <div class="card-body sortable searchable fixed-columns" >
	                  <div class="row">
	                    <div class="col-6">
	                      <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
	                    </div>
                      <div class="col-6">
                        <?php if (get_is_admin()): ?>
                          <a  class="export-link"  href="<?=site_url("export/traffic_lights")?>" >Export</a>
                        <?php endif; ?>
                      </div>

	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>
													<th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "max_closed_ts");?>
                            <a href="<?= base_url('report/traffic_lights').'/sort_col/max_closed_ts/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Latest Order Closed Date
                            </a>
                          </th>



                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_company");?>
                            <a href="<?= base_url('report/traffic_lights').'/sort_col/customer_company/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Company
                            </a>
                          </th>
                          <th scope="col">
                            Open Order Total
                          </th>


                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_id");?>
                            <a href="<?= base_url('report/traffic_lights').'/sort_col/customer_id/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Customer Number
                            </a>
                          </th>

                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_account_type");?>
                            <a href="<?= base_url('report/traffic_lights').'/sort_col/customer_account_type/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                              Grade
                            </a>
                          </th>

                          <th scope="col">
                            Repair Order Score
                          </th>

                          <th scope="col">
                            Average Time Between Repairs (Days)
                          </th>
                          <th scope="col">
                            Days Since Last Repair
                          </th>



                          <th scope="col">
                            <?php $link_obj =get_link_obj($sort_col, $sort_order, "customer_total_spend");?>
                            <a href="<?= base_url('report/traffic_lights').'/sort_col/customer_total_spend/sort_order/'.$link_obj->next_order.'/'?>">
                              <?=$link_obj->img?>
                                Spend
                            </a>

                          </th>

                          <th scope="col">
                                Traffic Light
                          </th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $record):?>
													<tr>

                            <td><?=$record->max_closed_ts > 0 ? utc_to_london_formatted_dmyhi($record->max_closed_ts): 'na'?></td>

		                        <td>
                              <a  href="<?=site_url('customer/details/'.$record->customer_id)?>">
                              <?=ucwords_null($record->customer_company) ?>
                            </a>
                            </td>

                            <td><?=$record->open_order_count?> </td>


                            <td><a target="_blank" href="<?=get_customer_view_url()."?q=".$record->customer_id?>"><?=$record->customer_id?></a> </td>

                            <?php $o = get_customer_grade($record->customer_account_type); ?>
                            <td><?=$o->label?></td>
                            <td><?=$record->score_grade?></td>
                            <td><?=$record->avg_days_per_order?></td>
                            <td><?=$record->days_since_last_order?></td>
                            <td><?=number_format($record->customer_total_spend, 2)?></td>

                            <td>
                              <?php if ($record->traffic_light): ?>
                              <i class="bi bi-circle-fill" style="color:<?=$record->traffic_light_color?>;"></i>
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


	        </div><!-- End Right side columns -->

	      </div>
	    </section>
			<?php echo isset($pagination_block)? $pagination_block : ''?>
