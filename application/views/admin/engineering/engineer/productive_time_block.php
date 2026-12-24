<div class="card info-card revenue-card shadow">


  <div class="card-body">
    <div class=" d-flex justify-content-between align-items-center">
      <h5 class="card-title">Productive Time (Hours) </h5>
    </div>

    <ul class="list-group">

      <li class="list-group-item d-flex justify-content-between align-items-center">
        Today
        <span><?= $productive_time_today ?></span>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        Last Week
        <span><?= $productive_time_last_week ?></span>
      </li>

      <li class="list-group-item d-flex justify-content-between align-items-center">
        Last 30 Days
        <span><?= $productive_time_last_30_days ?></span>
      </li>


    </ul><!-- End Default List group -->

  </div> <!--end of card body -->

</div>
