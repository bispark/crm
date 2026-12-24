

<?php


function echo_date_cell($user_id, $month_records, $d) {
  $o = $month_records[$d];
  /* <i style="display:none;" class="bi bi-arrow-up-right-square me-4"></i> */
  $active_cls = $o->is_today?  'active' : '';
  $date_href = '<span class="'.$active_cls.'">'.$d.'</span>';
  echo '<li style="border: 1px solid lightgrey; " title="'.$o->reason.'">';
  //if($o->is_holiday) {
  //  echo $href.'<br><span class="badge rounded-pill bg-secondary">Holiday</span>';
  //}


  $status_badge = '<span  style="width:80px;" class="badge rounded-pill bg-'.$o->status_color.'">'.$o->status_label.'</span>';
//  $hours_span = $o->is_holiday ? '': '<span class="badge bg-primary">'.$o->hrs.'</span>';

  $hours_span = $o->hrs <= 0 ? '': '<span class="badge bg-primary">'.$o->hrs.'</span>';

  echo $status_badge.'<br>'.$date_href.'<br>'.$hours_span;

  $availability_id = $o->availability_id? $o->availability_id : '';

  echo '<a href="#" class="edit_availability_btn" title="Edit"  data-default_date_ts="'. $o->default_date_ts .'" data-id="'.$availability_id .'" data-user_id="'.$user_id.'" >';
  echo '<i  class="bi bi-pencil-square ms-2"></i>';
  echo '</a>';
 if($availability_id) {

   echo '<a href="#" class="delete_btn" title="Edit"   data-id="'.$availability_id .'" >';
   echo '<i  style="" class="bi bi-trash ms-2"></i>';
   echo '</a>';
 }

  echo '</li>';
}
?>
<section class="section dashboard">

  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
        <!-- Recent Sales -->
        <div class="col-12" >
          <div class="card recent-sales" >


            <div class="card-body " >

             <div class=" month mt-4">
               <ul style="list-style-type: none;">
                 <li class="prev">
                   <a style="color:white" href="<?=site_url('admin/availability/index/'.$user->id.'/'.$prev_month_ts)?>"> &#10094;</a>
                 </li>
                 <li class="next">
                   <a style="color:white" href="<?=site_url('admin/availability/index/'.$user->id.'/'.$next_month_ts)?>"> &#10095;</a>
                 </li>
                 <li>
                   <?=$month_name?><br>
                  <a style="color:white" href="<?=site_url('admin/availability/index/'.$user->id.'/'.$prev_year_ts)?>"> &#10094;</a>
                  <span ><?=$year?></span>
                  <a style="color:white" href="<?=site_url('admin/availability/index/'.$user->id.'/'.$next_year_ts)?>"> &#10095;</a>
                 </li>
               </ul>
             </div>


              <ul style="list-style-type: none;" class="weekdays">
                <li>Mo</li>
                <li>Tu</li>
                <li>We</li>
                <li>Th</li>
                <li>Fr</li>
                <li>Sa</li>
                <li>Su</li>
              </ul>

              <ul class="days">

                <?php
                $o = $month_records[1];
                $week_day = $o->week_day;
                if($week_day == 0) {
                  $week_day = 7;
                }
                for ($w = 1; $w < $week_day; $w++) {
                  echo "<li>&nbsp;</li>";
                }

                echo_date_cell($user->id, $month_records, 1);

                for ($d=2; $d <= $n_days; $d++) {
                  echo_date_cell($user->id, $month_records, $d);
                }

                $o = $month_records[$n_days];

                $week_day = $o->week_day;
                if($week_day == 0) {
                  $week_day = 7;
                }
                for ($w = $week_day+1; $w < 7; $w++) {
                  echo "<li>&nbsp;<br></li>";
                }
                ?>

              </ul>



            </div> <!-- end of card body -->


          </div>
        </div><!-- End Recent Sales -->



      </div>
    </div><!-- End Left side columns -->



  </div><!-- End row -->

</section>
