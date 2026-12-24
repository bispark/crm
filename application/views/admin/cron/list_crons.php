<style>
.card-title span {
    color: white;
  }
</style>

<div class="pagetitle">
	<h1>Cron Jobs</h1>
</div>

<section class="section">
      <div class="row align-items-top">
        <div class="col-lg-6">

          <div class="card">
            <div class="card-header">Cron-1 ~ Every 1 minute</div>
            <div class="card-body">

              <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_1_status)?>
                <?php if($cron_1_started): ?>
                  <span style="color:#899bbd" class="ms-2">Since @<?=$cron_1_started?></span>
                <?php endif; ?>

               </h5>

              <ul class="list-group">
                <li class="list-group-item">Fixably webhook events</li>
                <li class="list-group-item">One-to-one campaign emails (09:30 AM - 05:00 PM) & short messages (08.30 AM - 05:00 PM)</li>
                <li class="list-group-item">Supplier request emails</li>
                <li class="list-group-item">CSV imports</li>
              </ul><!-- End Default List group -->
            </div>
            <div class="card-footer">
              <?php if ($cron_1_last_message): ?>
              Last Job  <br>
              <?=$cron_1_last_message?>
            <?php endif; ?>
            </div>
          </div><!-- End Card with header and footer -->

        </div>  <!-- end of col -->


        <div class="col-lg-6">

          <div class="card">
            <div class="card-header">Cron-1-1 ~ Every 1 minute</div>
            <div class="card-body">
              <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_1_1_status)?>
                <?php if($cron_1_1_started): ?>
                  <span style="color:#899bbd" class="ms-2">Since @<?=$cron_1_1_started?></span>
                <?php endif; ?>
              </h5>
              <ul class="list-group">
                <li class="list-group-item">Refresh  all open orders when scheduled from Engineering dashboard.</li>


              </ul><!-- End Default List group -->
            </div>
            <div class="card-footer">
              <?php if ($cron_1_1_last_message): ?>
              Last Job  <br>
              <?=$cron_1_1_last_message?>
            <?php endif; ?>
            </div>
          </div><!-- End Card with header and footer -->

        </div> <!-- end of col -->

      </div> <!-- end of row -->

      <div class="row align-items-top">

        <div class="col-lg-6">

          <div class="card">
            <div class="card-header">Cron-5 ~ Every 5 minutes</div>
            <div class="card-body">
              <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_5_status)?>
                <?php if($cron_5_started): ?>
                  <span style="color:#899bbd" class="ms-2">Since @<?=$cron_5_started?></span>
                <?php endif; ?>
              </h5>
              <ul class="list-group">
                <li class="list-group-item">Refresh CVE CRM</li>
                <li class="list-group-item">Refresh CloudTalk Call logs</li>
                <li class="list-group-item">Register Auto Leaflets, send Auto Leaflets.</li>
                <li class="list-group-item">Get insurance quotes for new collections/deliveries</li>

              </ul><!-- End Default List group -->
            </div>
            <div class="card-footer">
              <?php if ($cron_5_last_message): ?>
              Last Job  <br>
              <?=$cron_5_last_message?>
            <?php endif; ?>
            </div>
          </div><!-- End Card with header and footer -->

        </div> <!-- end of col -->

        <div class="col-lg-6">

          <div class="card">
            <div class="card-header">Cron-15 ~ Every 15 minutes</div>
            <div class="card-body">
              <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_15_status)?>
                <?php if($cron_15_started): ?>
                  <span style="color:#899bbd" class="ms-2">Since @<?=$cron_15_started?></span>
                <?php endif; ?>
              </h5>
              <ul class="list-group">
                <?php /*
                <li class="list-group-item">Refresh VQ leads</li>
                */ ?>
                <li class="list-group-item">Refresh campaign notes</li>
              </ul><!-- End Default List group -->
            </div>
            <div class="card-footer">
              <?php if ($cron_15_last_message): ?>
              Last Job  <br>
              <?=$cron_15_last_message?>
            <?php endif; ?>
            </div>
          </div><!-- End Card with header and footer -->

        </div>  <!-- end of col -->

    </div> <!-- end of row -->

    <div class="row align-items-top">


      <div class="col-lg-6">

        <div class="card">
          <div class="card-header">Cron-30 ~ Every 30 minutes</div>
          <div class="card-body">
            <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_30_status)?>
              <?php if($cron_30_started): ?>
                <span style="color:#899bbd" class="ms-2">Since @<?=$cron_30_started?></span>
              <?php endif; ?>
            </h5>
            <ul class="list-group">
              <li class="list-group-item">One-to-many campaign (welcome) using short messages (08:30 AM - 05:00 PM) <br>for customers</li>

            </ul><!-- End Default List group -->
          </div>
          <div class="card-footer">
            <?php if ($cron_30_last_message): ?>
            Last Job  <br>
            <?=$cron_30_last_message?>
          <?php endif; ?>
          </div>
        </div><!-- End Card with header and footer -->

      </div> <!-- end of col -->

      <div class="col-lg-6">

        <div class="card">
          <div class="card-header">Cron-60 ~ Every 60 minutes</div>
          <div class="card-body">
            <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_60_status)?>
              <?php if($cron_60_started): ?>
                <span style="color:#899bbd" class="ms-2">Since @<?=$cron_60_started?></span>
              <?php endif; ?>
            </h5>
            <ul class="list-group">
              <li class="list-group-item">One-to-many campaign (welcome, lapsed) using emails (09:30 AM - 05:00 PM)  <br>for customers/enquiries</li>
              <li class="list-group-item">Auto lapsed emails (08:00 AM - 01:00 PM)  <br>for customers</li>


            </ul><!-- End Default List group -->
          </div>
          <div class="card-footer">
            <?php if ($cron_60_last_message): ?>
            Last Job  <br>
            <?=$cron_60_last_message?>
          <?php endif; ?>
          </div>
        </div><!-- End Card with header and footer -->



      </div>  <!-- end of col -->

  </div> <!-- end of row -->

  <div class="row align-items-top">


    <div class="col-lg-6">

      <div class="card">
        <div class="card-header">Cron-24 (early morning) ~ Every 24 hours</div>
        <div class="card-body">
          <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_24_status)?>
            <?php if($cron_24_started): ?>
              <span style="color:#899bbd" class="ms-2">Since @<?=$cron_24_started?></span>
            <?php endif; ?>
          </h5>
          <ul class="list-group">
            <li class="list-group-item">Refresh vehicle data</li>
            <li class="list-group-item">Refresh part analysis summary</li>
            <li class="list-group-item">Resume paused subscriptions</li>
            <li class="list-group-item">Link enquiries to customer when phone number or email address match</li>
            <li class="list-group-item">Database backup, retained for 5 days</li>
            <li class="list-group-item">Cleanup application logs</li>
          </ul><!-- End Default List group -->
        </div>
        <div class="card-footer">
          <?php if ($cron_24_last_message): ?>
          Last Job  <br>
          <?=$cron_24_last_message?>
        <?php endif; ?>
        </div>
      </div><!-- End Card with header and footer -->

    </div> <!-- end of col -->


    <div class="col-lg-6">

      <div class="card">
        <div class="card-header">Cron-24-1 (midnight) ~ Every 24 hours</div>
        <div class="card-body">
          <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_24_1_status)?>
            <?php if($cron_24_1_started): ?>
              <span style="color:#899bbd" class="ms-2">Since @<?=$cron_24_1_started?></span>
            <?php endif; ?>
          </h5>
          <ul class="list-group">
            <li class="list-group-item">Confirm all unconfirmed insurance quotes</li>

            <li class="list-group-item">Refresh part analysis by month</li>

          </ul><!-- End Default List group -->
        </div>
        <div class="card-footer">
          <?php if ($cron_24_1_last_message): ?>
          Last Job  <br>
          <?=$cron_24_1_last_message?>
        <?php endif; ?>
        </div>
      </div><!-- End Card with header and footer -->

    </div> <!-- end of col -->

</div> <!-- end of row -->



<div class="row align-items-top">


  <div class="col-lg-6">

    <div class="card">
      <div class="card-header">Cron-sunday ~ Every Sunday midnight</div>
      <div class="card-body">
        <h5 class="card-title" ><?=get_crm_refresh_status_label($cron_sunday_status)?>
          <?php if($cron_sunday_started): ?>
            <span style="color:#899bbd" class="ms-2">Since @<?=$cron_sunday_started?></span>
          <?php endif; ?>
        </h5>
        <ul class="list-group">

          <li class="list-group-item">Weekly AI summary ~ for different service types (for current year).</li>
          <li class="list-group-item">Overall AI analysis, send PDF by email.</li>

        </ul><!-- End Default List group -->
      </div>
      <div class="card-footer">
        <?php if ($cron_sunday_last_message): ?>
        Last Job  <br>
        <?=$cron_sunday_last_message?>
      <?php endif; ?>
      </div>
    </div><!-- End Card with header and footer -->

  </div> <!-- end of col -->


  <div class="col-lg-6">
  </div> <!-- end of col -->

</div> <!-- end of row -->




</section>
