<div class="row ">

<div class="col-xl-12">
    <div class="row">
      <div class="col-lg-3">
        <div class="info-box card">
            <h3>Repair Order Score</h3>
          <p><?=$score_grade?></p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="info-box card">
          <h3>Average Time Between Repair</h3>
          <p><?=$avg_days_per_order?> Days</p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="info-box card">
          <h3>Days Since Last Repair</h3>
          <p><?=$days_since_last_order?> Days</p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="info-box card">
          <h3>Total Historical Spend</h3>
          <p>&#163; <?=number_format($spend,2)?></p>
        </div>
      </div>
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
              <?php if (empty($records)): ?>
                  <?php show_info("No orders found.") ?>
              <?php else: ?>

              <div class="card-body sortable searchable fixed-columns" >


                <table class="table table-borderless datatable table-striped">
                  <thead>
                    <tr>

                      <th scope="col">Order Closed Date</th>
                      <th scope="col"> Weekly Logged Score </th>

                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($records as $record):?>

                        <tr>

                         <td><?=$record->closed_ts > 0 ? date('d/m/Y', $record->closed_ts) : 'NA'?></td>
                          <td><?= $record->score?></td>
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
