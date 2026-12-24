

<div class="row ">

<div class="col-xl-12">
    <div class="row">
      <div class="col-lg-4">
        <div class="info-box card">
            <h3>Average Open Rate</h3>
          <p><?= number_format($avg_open_rate, 2) ?>%</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="info-box card">
          <h3>Average Click Rate</h3>
          <p><?= number_format($avg_click_rate, 2) ?>%</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="info-box card">
          <h3>Status</h3>
          <p><?=$status?></p>
        </div>
      </div>
    </div>

    <div>

      <form action="<?=base_url("customer/exclude_from_reports")?>" class=" needs-validation" onsubmit="return confirm('Are you sure you wish to exclude this customer from reports?');" novalidate="" method="post" accept-charset="utf-8">

        <input type="hidden" value="<?=$customer->id?>" name="customer_id" />
        <input  style="float: right;" type="submit" name="exclude_from_report"  value="Exclude This From Reports" class="btn btn-primary me-4" />
<a href="<?=$mailchimp_profile_url?>" target="_blank" class="me-4 mt-2 mb-2" style="float: right;">Visit Mailchimp Profile</a>
      </form>
    </div>


  </div> <!-- end of col -->
</div> <!--end of row -->

<section class="section dashboard mt-4">

    <div class="row">

      <!-- Left side columns -->
      <div class="col-lg-12">
        <div class="row">
          <div class="col-12" >
            <div class="card recent-sales overflow-auto" >
              <?php if (empty($activities)): ?>
                  <?php show_info("No campaigns found.") ?>
              <?php else: ?>

              <div class="card-body sortable searchable fixed-columns" >


                <table class="table table-borderless datatable table-striped">
                  <thead>
                    <tr>
                      <th scope="col">Campaign Name</th>
                      <th scope="col">Activity</th>
                      <th scope="col"> Date </th>

                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($activities as $activity):?>

                        <tr>
                         <td><?=isset($activity->campaign_title) ? $activity->campaign_title: 'No Campaign Title' ?></td>
                         <td><?=ucfirst($activity->activity_type)?></td>
                          <td><?=get_message_date_formatted_dmy_his($activity->created_at_timestamp)?></td>
                        </tr>

                    <?php endforeach; ?>

                  </tbody>
                </table>
              </div> <!-- end of card body -->
            <?php endif; ?>

            <div class="card-body" >

              <nav aria-label="Page navigation">
                <ul class="pagination justify-content-end">
                  <?php if($prev_page > 0): ?>
                    <li class="page-item">
                      <a class="page-link" href="<?=base_url('customer/details/'.$customer->id.'/mailchimp_insights/page/'.$prev_page)?>">
                        <i class="bi bi-chevron-left"></i>
                      </a>
                    </li>

                  <?php endif;?>
                  <?php if($next_page > 0): ?>
                    <li class="page-item">
                      <a class="page-link" href="<?=base_url('customer/details/'.$customer->id.'/mailchimp_insights/page/'.$next_page)?>">
                        <i class="bi bi-chevron-right"></i>
                      </a>
                    </li>
                  <?php endif;?>

                </ul>
              </nav>
          </div>

            </div>
          </div><!-- End Recent Sales -->

        </div>
      </div><!-- End Left side columns -->
      </div><!-- End Right side columns -->




    </div>
  </section>
