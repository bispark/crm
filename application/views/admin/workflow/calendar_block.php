<script>
function list_engineers_available(ts) {
  window.location.href='<?=site_url('admin/availability/list_engineers_available/')?>'+ts;

}
</script>

<style>
.days li:hover {
   background: #e1e1e1;
}

</style>
<?php

function echo_date_cell( $month_records, $d, $max_engineer_availability_count) {
  $o = $month_records[$d];
  /* <i style="display:none;" class="bi bi-arrow-up-right-square me-4"></i> */
  $asigned_engineers = "";
  foreach ($o->engineer_records as $record) { //.$record->last_name
    $asigned_engineers .= ucwords_null($record->first_name. " ")." (".number_format($record->availability_hours, 1).") \n";
  }
  /*$n_diff = $max_engineer_availability_count - count($o->engineer_records);
  for ($i = 0; $i < $n_diff; $i++) {
    $asigned_engineers .= '\n';
  }*/

  $active_cls = $o->is_today?  'active' : '';
  $date_span = '<span class="'.$active_cls.'">'.$d.'</span>';
  echo '<li style="border: 1px solid lightgrey; cursor:pointer; " title="'.$asigned_engineers.'" onclick="list_engineers_available('.$o->default_date_ts.')">';

  $asigned_engineers = "";


  $total_hours = '<span  class="badge bg-primary">'.number_format($o->total_availability_hours, 1).' Hrs</span>' ;

   echo $date_span.'<br>'.$asigned_engineers.'<br>'.$total_hours;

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
                   <a style="color:white" href="<?=site_url('admin/workflow/engineers_available/'.$prev_month_ts)?>"> &#10094;</a>
                 </li>
                 <li class="next">
                   <a style="color:white" href="<?=site_url('admin/workflow/engineers_available/'.$next_month_ts)?>"> &#10095;</a>
                 </li>
                 <li>
                   <?=$month_name?><br>
                  <a style="color:white" href="<?=site_url('admin/workflow/engineers_available/'.$prev_year_ts)?>"> &#10094;</a>
                  <span ><?=$year?></span>
                  <a style="color:white" href="<?=site_url('admin/workflow/engineers_available/'.$next_year_ts)?>"> &#10095;</a>
                 </li>
               </ul>
             </div>


              <ul style="list-style-type: none;" class="weekdays" >
                <li>Mo</li>
                <li>Tu</li>
                <li>We</li>
                <li>Th</li>
                <li>Fr</li>
                <li>Sa</li>
                <li>Su</li>
              </ul>

              <ul class="days" >

                <?php
                $o = $month_records[1];
                $week_day = $o->week_day;
                if($week_day == 0) {
                  $week_day = 7;
                }
                for ($w = 1; $w < $week_day; $w++) {
                  echo "<li>&nbsp;</li>";
                }

                echo_date_cell( $month_records, 1, $max_engineer_availability_count);

                for ($d=2; $d <= $n_days; $d++) {
                  echo_date_cell( $month_records, $d, $max_engineer_availability_count);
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
