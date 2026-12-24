<div class="card info-card revenue-card shadow">


  <div class="card-body">
    <div class=" d-flex justify-content-between align-items-center">
      <h5 class="card-title">Queues </h5>


    </div>



    <ul class="list-group">

      <li class="list-group-item d-flex justify-content-between align-items-center">
        Awaiting Parts
        <span><?= $awaiting_parts_status_count ?></span>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        Awaiting Customer
        <span><?= $awaiting_customer_status_count ?></span>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        More Info / Quote
        <span><?= $more_info_status_count ?></span>
      </li>


    </ul><!-- End Default List group -->

  </div> <!--end of card body -->

</div>


<div class="card info-card revenue-card shadow">


  <div class="card-body">
    <div class=" d-flex justify-content-between align-items-center">
      <h5 class="card-title"> </h5>


    </div>



    <ul class="list-group">


      <li class="list-group-item d-flex justify-content-between align-items-center">
        <h5 class="card-title">Inspection Queue </h5>
        <span><?= $inspection_status_count ?></span>
      </li>

    </ul><!-- End Default List group -->

  </div> <!--end of card body -->

</div>
