<?php
/*
 * Created on November 23, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Spends Since Campaign </h1>
  <?php if($campaign_title): ?><nav>
    <ol class="breadcrumb">
            <li class="breadcrumb-item active"><?=$campaign_title?></li>
    </ol>
  </nav>

  <?php endif; ?>

</div>


    <section class="section dashboard mt-4">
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
                          <a  class="export-link"  href="<?=site_url("export/spend_since_campaign/".$campaign_id."/".$campaign_send_ts)?>" >Export</a>
                        <?php endif; ?>
                      </div>

	                	</div>


	                  <table class="table table-borderless datatable table-striped">
	                    <thead>
	                      <tr>


                          <th scope="col">
                              Company
                          </th>
                          <th scope="col">
                              Customer Number
                          </th>

                          <th scope="col">

                              Email Opened

                          </th>

                          <th scope="col">

                              Open Order Total

                          </th>



                          <th scope="col">
                                Spends Since Campaign
                          </th>


	                      </tr>
	                    </thead>
	                    <tbody>
												<?php foreach ($records as $sent_report):?>
													<tr>
                            <td>
                              <a  href="<?=site_url('customer/details/'.$sent_report->customer_id)?>">
                              <?=ucwords_null($sent_report->company_name) ?>
                            </a>
                            </td>
                            <td><a target="_blank" href="<?=get_customer_view_url()."?q=".$sent_report->customer_id?>"><?=$sent_report->customer_id?></a> </td>


                            <td><?=$sent_report->email_open_count > 0 ? 'Yes' : 'No'?></td>
                            <td><?=$sent_report->open_order_count?></td>
                            <td><?=number_format($sent_report->customer_total_spend, 2)?></td>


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
