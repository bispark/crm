<?php
/*
 * Created on November 23, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<div class="pagetitle"><h1>Mailchimp Campaigns</h1></div>
<section class="section ">
      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
             <form action="<?=site_url('report/mc_campaigns/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

                  <div class="row mb-3">
                      <label for="date_from_dmy" class="col-sm-3 col-form-label">Campaign Send Date:</label>
                      <div class="col-8 col-sm-3 ">
                        <input type="date" name="date_from_dmy" id="date_from_dmy"  value="<?=get_date_formatted_ymd($date_from_dmy)?>" class="my-2 my-sm-0 form-control"  >
                      </div>
                      <div class="col-8 col-sm-3 ">
                        <input type="date" name="date_to_dmy" id="date_to_dmy" value="<?=get_date_formatted_ymd($date_to_dmy)?>" class="my-2 my-sm-0 form-control"  >
                      </div>
                      <div class="col-sm-2">
                         <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                         <?php if($date_from_dmy || $date_to_dmy) :?>
                           <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                         <?php endif;?>
                      </div>
                  </div>

            </form>
            </div>
          </div>
      </div> <!--end of row-->
</section>

<section class="section dashboard">
	<h5 class="card-title mb-1"> </h5>

  <?php show_flash_message()?>
	<div class="row">

		<!-- Left side columns -->
		<div class="col-lg-12">
			<div class="row">
				<!-- Recent Sales -->
				<div class="col-12" >
					<div class="card recent-sales overflow-auto" >
						<?php if (empty($records)): ?>
                <?php show_info("No records found.")?>
						<?php else: ?>

							<div class="card-body sortable searchable fixed-columns" >
								<div class="row">
									<div class="col-6">
										<h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
									</div>
                  <div class="col-6">
                    <?php /*
                    <?php if (get_is_admin()): ?>
									   <a  class="export-link"  href="<?=site_url("export/mc_campaigns")?>" >Export</a>
                   <?php endif; ?>
                   */?>
									</div>

								</div>

								<table class="table table-borderless datatable">
									<thead>
										<tr>
                      <th scope="col">
                        Campaign Name
                      </th>

											<th scope="col">
												<?php $link_obj =get_link_obj($sort_col, $sort_order, "send_time");?>
												<a href="<?= base_url('report/mc_campaigns').'/sort_col/send_time/sort_order/'.$link_obj->next_order.'/'?>">
													<?=$link_obj->img?>
													Send Time
												</a>
											</th>

											<th scope="col">

											</th>



										</tr>
									</thead>
									<tbody>
										<?php foreach ($records as $campaigns):?>
                      <?php $campaign_send_ts = strtotime($campaigns->send_time)?>
											<tr>
                        <td>
                          <?=$campaigns->title?>
                        </td>
												<td><?=utc_to_london_formatted_dmyhi( $campaign_send_ts)?></td>

                        <td>
                          <a href="<?= base_url('report/spend_since_campaign')."/{$campaigns->id}/{$campaign_send_ts}"?>">

                            View Report
                          </a>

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
