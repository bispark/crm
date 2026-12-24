
<div class=" d-flex justify-content-between align-items-center">
  <h5 class="card-title">Follow-up </h5>
  <a href="#" class="edit_btn" title="Edit" data-customer_id="<?=$customer->id?>">
    <i style=" margin-left:10px" class="bi bi-pencil-square"></i>
  </a>

</div>
<ul class="list-group">
  <li class="list-group-item d-flex justify-content-between align-items-center">
    New Account Reviewed
    <span><?= $customer->account_review_ts > 0 ? date("d/m/Y", $customer->account_review_ts) : "" ?></span>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    New Account Reviewed - Completed
    <span><?= $customer->account_review_completed == VALUE_YES ? "Yes" : "No" ?></span>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Welcome Call
    <span><?= $customer->welcome_call_ts > 0 ? date("d/m/Y", $customer->welcome_call_ts) : "" ?></span>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Welcome Call - Completed
    <span><?=$customer->welcome_call_completed == VALUE_YES ? "Yes" : "No" ?></span>
  </li>



</ul><!-- End Default List group -->

<?php  if($show_review_section): ?>

    <div class=" d-flex justify-content-between align-items-center">
      <h5 class="card-title">Review </h5>
      <a href="#" class="edit_btn" title="Edit" data-customer_id="<?=$customer->id?>">
        <i style=" margin-left:10px" class="bi bi-pencil-square"></i>
      </a>
    </div>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between align-items-center">
        Last - Performance Review Date
        <span><?=  get_date_formatted_dmy($customer->last_performance_review_date) ?></span>
      </li>

      <li class="list-group-item d-flex justify-content-between align-items-center">
        Next - Performance Review Date
        <span><?=  get_date_formatted_dmy($customer->next_performance_review_date)  ?></span>
      </li>

    </ul>
<?php endif; ?>

<h5 class="card-title">  Next Contact Date</h5>
<ul class="list-group">
  <li class="list-group-item d-flex justify-content-between align-items-center">

    <div>
      <?php $next_contact_date = $customer->next_contact_ts > 0 ? date('d/m/Y', $customer->next_contact_ts) : "na"; ?>
      <span><?= $next_contact_date ?></span>
      <?php if(is_ts_overdue($customer->next_contact_ts)): ?>
        <span class="badge bg-danger rounded-pill">Overdue, required a call</span>
      <?php endif; ?>
    </div>
    <div>
    </div>
  </li>
</ul>


<h5 class="card-title">Onboarding</h5>
<ul class="list-group">
  <li class="list-group-item d-flex justify-content-center justify-content-md-start  ">
    <?php if(isset($customer->welcome_box_sent) && $customer->welcome_box_sent == VALUE_YES): ?>
      <span class="badge bg-success "><i class="bi bi-collection me-1  d-md-inline"></i> <h6>Welcome Box Sent</h6></span>
    <?php else: ?>
      <span class="badge bg-warning text-dark ms-1"><i class="bi bi-bag me-1  d-md-inline "></i> <h6>Welcome Box Pending </h6></span>
    <?php endif; ?>

    <?php if(isset($customer->welcome_pack_sent) && $customer->welcome_pack_sent == VALUE_YES): ?>
      <span class="badge bg-success ms-2" ><i class="bi bi-collection me-1  d-md-inline"></i><h6>Welcome Pack Sent</h6></span>
    <?php else: ?>
      <span class="badge bg-warning text-dark ms-1"><i class="bi bi-bag me-1  d-md-inline"></i> <h6>Welcome Pack Pending</h6></span>
    <?php endif; ?>

  </ul><!-- End Default List group -->
