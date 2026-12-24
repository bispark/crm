<div class="card info-card revenue-card shadow">


  <div class="card-body row">


    <div class="col-3">

      <ul class="list-group">
        <li class="d-flex justify-content-between align-items-center">
           Received 
          <span class="me-5"><?= $count_orders_received_today ?></span>
        </li>
        <li class=" d-flex justify-content-between align-items-center">
           Completed
          <span class="me-5"><?= $count_completed_orders_today ?></span>
        </li>
      </ul><!-- End Default List group -->

    </div>
    <div class="col-3">
      <ul class="list-group">
        <li class="d-flex justify-content-between align-items-center">
          In Progress
          <span class="me-5"><?= $progress_status_count ?></span>
        </li>
        <li class=" d-flex justify-content-between align-items-center">
          More / Info
          <span class="me-5"><?= $more_info_status_count ?></span>
        </li>
      </ul><!-- End Default List group -->

    </div>
    <div class="col-3">
      <ul class="list-group">
        <li class="d-flex justify-content-between align-items-center">
          Eng Update
          <span class="me-5"><?= $eng_update_status_count ?></span>
        </li>
        <li class=" d-flex justify-content-between align-items-center">
          Awaiting Customer
          <span class="me-5"><?= $awaiting_customer_status_count ?></span>
        </li>
      </ul><!-- End Default List group -->

    </div>
    <div class="col-3">
      <ul class="list-group">
        <li class="d-flex justify-content-between align-items-center">
          Awaiting Parts
          <span class="me-5"><?= $awaiting_parts_status_count ?></span>
        </li>
        <li class=" d-flex justify-content-between align-items-center">
          Inspection Queue
          <span class="me-5"><?= $inspection_status_count ?></span>
        </li>
      </ul><!-- End Default List group -->

    </div>


  </div> <!--end of card body -->

</div>
