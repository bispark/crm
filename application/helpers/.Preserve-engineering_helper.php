<?php
/*
 * Created on February 10, 2025
 *
 * www.bispark.com
 *
 */

  function engineering_list_jobs_completed ($date_ymd, $sort_col="", $sort_order="", $status_names = array()) {
   $ci = & get_instance();
   $ci->load->model('orders');
   $ci->load->model('users');

   $ts = strtotime($date_ymd);

   $ts_from = strtotime("today", $ts);
   $ts_to   = strtotime("tomorrow", $ts_from) - 1;


   $records = $ci->orders->list_engineer_ids_by_status_and_job_completion_date($ts_from, $ts_to, $status_names);


   $engineer_ids = array();
   foreach ($records as $record) {
     if($record->engineer_id && !in_array($record->engineer_id, $engineer_ids)) {
       $engineer_ids[] = $record->engineer_id;
     }

     if($record->engineer2_id && !in_array($record->engineer2_id, $engineer_ids)) {
       $engineer_ids[] = $record->engineer2_id;
     }
   }


   $data_arr = array();
   foreach ($engineer_ids as $engineer_id) {
     $o = new stdClass();

     $o->engineer_id = $engineer_id;
     $o->full_name = $ci->users->get_full_name($o->engineer_id);

     $pt = engineering_compute_productive_time($engineer_id, $ts_from, $ts_to);
     $o->order_id_item_assoc = $pt['order_id_item_assoc'];
     $o->productive_time =   $pt['productive_time'];
     $o->engineer_order_ids =  $pt['engineer_order_ids'];

     $o->n_jobs =  count($o->engineer_order_ids);
     $o->warranty_score = engineering_compute_warranty_score($engineer_id, $date_ymd);
     $o->overall_score = engineering_compute_overall_score($engineer_id, $date_ymd, $o->productive_time, $o->warranty_score);
     $o->available_time =  engineering_get_availability_hours($engineer_id, $date_ymd);
     $data_arr[] = $o;
   }


   //unassigned
   $unassigned_o = engineering_get_unassigned_completed_jobs($ts_from, $ts_to);

   if(!is_null($unassigned_o)) {
     $data_arr[] = $unassigned_o;
   }


   //usort($records, '_compare');
   $is_field_type_string = $sort_col == 'full_name';
   usort($data_arr, array(new MySorter($sort_col, $sort_order, $is_field_type_string), 'compare'));



   return $data_arr;
 }


 function engineering_list_engineer_completed ($date_ymd_from, $date_ymd_to, $sort_col="", $sort_order="", $status_names=array()) {
   $ci = & get_instance();
   $ci->load->model('orders');
   $ci->load->model('users');

   $ts1 = get_day_timestamp_ranges($date_ymd_from);
   $ts2 = get_day_timestamp_ranges($date_ymd_to);


   $ts_from =  $ts1['ts_from'];
   $ts_to   =  $ts2['ts_to'];



   $records = $ci->orders->list_engineer_ids_by_status_and_job_completion_date($ts_from, $ts_to, $status_names);


   $engineer_ids = array();
   foreach ($records as $record) {
     if($record->engineer_id && !in_array($record->engineer_id, $engineer_ids)) {
       $engineer_ids[] = $record->engineer_id;
     }

     if($record->engineer2_id && !in_array($record->engineer2_id, $engineer_ids)) {
       $engineer_ids[] = $record->engineer2_id;
     }
   }


   $data_arr = array();
   foreach ($engineer_ids as $engineer_id) {
     $o = new stdClass();

     $o->engineer_id = $engineer_id;
     $o->full_name = $ci->users->get_full_name($o->engineer_id);

     $pt = engineering_compute_productive_time($engineer_id, $ts_from, $ts_to);
     $o->order_id_item_assoc = $pt['order_id_item_assoc'];
     $o->productive_time =   $pt['productive_time'];
     $o->engineer_order_ids =  $pt['engineer_order_ids'];

     $o->n_jobs =  count($o->engineer_order_ids);

     $data_arr[] = $o;
   }

   //unassigned
   $unassigned_o = engineering_get_unassigned_completed_jobs($ts_from, $ts_to);

   if(!is_null($unassigned_o)) {
     $data_arr[] = $unassigned_o;
   }




   //usort($records, '_compare');
   $is_field_type_string = $sort_col == 'full_name';
   usort($data_arr, array(new MySorter($sort_col, $sort_order, $is_field_type_string), 'compare'));


   return $data_arr;
 }

 function engineering_list_jobs_incomplete ($date_ymd_from, $date_ymd_to, $sort_col="", $sort_order="", $status_names = array(), $engineer_ids = array()) {
   $ci = & get_instance();
   $ci->load->model('orders');
   $ci->load->model('items');
   $ci->load->model('users');
   $ci->load->model('spares_shipments');

   $ts1 = get_day_timestamp_ranges($date_ymd_from);
   $ts2 = get_day_timestamp_ranges($date_ymd_to);



   $records = $ci->orders->list_incomplete_orders_with_details( $ts1['ts_from'], $ts2['ts_to'], $sort_col, $sort_order, $status_names, $engineer_ids);


   foreach ($records as $order) {
     $order->items = $ci->items->list_order_part_numbers_name_and_quantity($order->id,  $ci->config->item("order_item_exclude_patterns"));
     $order->in_spares_shipment = false;
     if($order->status_name == 'Awaiting Parts') {
       if($ci->spares_shipments->get_is_order_id_exists($order->id)) {
         $order->in_spares_shipment = true;
       }

     }

     $order->engineer2_full_name = "";

     $order->engineer_is_working = false;
     $order->engineer2_is_working = false;

     if($order->engineer2_id) {
       $order->engineer2_full_name =  $ci->users->get_full_name($order->engineer2_id);
       if(engineering_get_is_inprogress_status($order->status_name)) {
         $order->engineer2_is_working = $order->engineer2_inprogress == VALUE_YES ? true : false;
         $order->engineer_is_working = $order->engineer_inprogress == VALUE_YES ? true : false;
       }
     }



   }

   return $records;
 }

 function engineering_get_unassigned_completed_jobs($ts_from, $ts_to) {
   $ci = & get_instance();
   $ci->load->model('items');
   $ci->load->model('orders');
   $ci->load->model('parts_summary');

   $repair_time = 0;
   $warranty_time = 0;

   $default_repair_time =  2; //hrs`
   $default_warranty_time =  1; //hrs`

   $items_completed = $ci->items->list_items_unassigned_completed_orders($ts_from, $ts_to, $ci->config->item("order_item_exclude_patterns"));
   $part_numbers = array_unique(array_column($items_completed, 'part_number'));
   $parts_summary_records = $ci->parts_summary->list_part_numbers_and_time($part_numbers);
   $parts_summary_assoc = array();
   foreach ($parts_summary_records as $parts_summary) {
     $parts_summary_assoc[$parts_summary->part_number] = $parts_summary;
   }

   $order_id_item_assoc = array();

   foreach ($items_completed as $item) {

     $parts_summary = isset($parts_summary_assoc[$item->part_number]) ? $parts_summary_assoc[$item->part_number]: null;
     if ($item->warranty_reference_1 > 0 || $item->warranty_reference_2 > 0) {
       $part_warranty_time = 0;
       if($parts_summary) {
         $part_warranty_time = $parts_summary->warranty_time;
         if($parts_summary->warranty_time == 0) {
           $part_warranty_time =  ($parts_summary->never_use_default_time == VALUE_NO) ? $default_warranty_time : 0;
         }
       }

       $warranty_time =  $warranty_time + ($part_warranty_time * $item->quantity);


     }
     else {  //repair job
       if($item->total_price0 <= 40 ) {
         //excluding repiar jobs with value less than 40 GBP
         continue;

       }
       $part_repair_time = 0;
       if($parts_summary) {
         $part_repair_time = $parts_summary->repair_time;
         if($parts_summary->repair_time == 0) {
           $part_repair_time =  ($parts_summary->never_use_default_time == VALUE_NO) ? $default_repair_time : 0;
         }
       }

       $repair_time =  $repair_time + ($part_repair_time * $item->quantity);
     }

     if(!isset($order_id_item_assoc[$item->order_id])) {
       $order_id_item_assoc[$item->order_id] =  array();
     }
     $order_id_item_assoc[$item->order_id][] = $item;



   }

   $productive_time = $repair_time + $warranty_time;

   if(!empty($order_id_item_assoc)) {
     $o = new stdClass();

     $o->engineer_id = '';
     $o->full_name = 'None Assigned';


     $o->order_id_item_assoc = $order_id_item_assoc;
     $o->productive_time =   $productive_time;
     $o->engineer_order_ids =   array_keys($order_id_item_assoc);

     $o->n_jobs =  count($o->engineer_order_ids);
     $o->warranty_score =0;
     $o->overall_score = 0;
     $o->available_time =  0;

     return $o;

   }
   return null;
 }

 function engineering_compute_overall_score($engineer_id, $date_ymd, $productive_time, $warranty_score) {
   $ci = & get_instance();
   $ci->load->model('availabilities');


   $available_time = engineering_get_availability_hours($engineer_id, $date_ymd);

   $productivity_ratio = 0;

   if($available_time > 0) {
     $productivity_ratio = $productive_time/$available_time;
   }



   $overall_score =  (1 - $warranty_score) * $productivity_ratio;

   return round($overall_score, 2);
 }

 function engineering_compute_warranty_score($engineer_id, $date_ymd) {
   $ci = & get_instance();
   $ci->load->model('orders');

   $ts_day_start = strtotime("today", strtotime($date_ymd));
   $ts_day_end = strtotime("tomorrow", $ts_day_start) - 1;


   $to_ts = $ts_day_end;
   $from_ts = $to_ts - (14 * $ci->config->item('days_to_ts_factor'));

   $order_ids_completed = $ci->orders->list_order_ids_engineer_completed($engineer_id, $from_ts, $to_ts);
   $total_orders_completed = count($order_ids_completed);


   $total_warranties_completed = $total_orders_completed > 0 ?  $ci->orders->count_warranties_by_order_ids($order_ids_completed) : 0;
   //var_dump($total_warranties_completed );
   $warranty_score = 0;
   if($total_orders_completed > 0) {
     $warranty_score = round($total_warranties_completed/$total_orders_completed, 2);
   }
   return $warranty_score;
 }

 function engineering_compute_productive_time($engineer_id, $ts_from, $ts_to) {
   $ci = & get_instance();
   $ci->load->model('items');
   $ci->load->model('orders');
   $ci->load->model('parts_summary');

   $repair_time = 0;
   $warranty_time = 0;

   $default_repair_time =  2; //hrs`
   $default_warranty_time =  1; //hrs`


   $items_completed = $ci->items->list_items_engineer_completed($engineer_id, $ts_from, $ts_to, $ci->config->item("order_item_exclude_patterns"));




   $part_numbers = array_unique(array_column($items_completed, 'part_number'));

   $parts_summary_records = $ci->parts_summary->list_part_numbers_and_time($part_numbers);
   $parts_summary_assoc = array();
   foreach ($parts_summary_records as $parts_summary) {
     $parts_summary_assoc[$parts_summary->part_number] = $parts_summary;
   }


   $order_id_item_assoc = array();

   $engineer_order_ids = $ci->orders->list_order_ids_engineer_completed($engineer_id, $ts_from, $ts_to);


   foreach ($items_completed as $item) {

     $has_multiple_technician = $ci->orders->get_has_multiple_technicians($item->order_id);
     $parts_summary = isset($parts_summary_assoc[$item->part_number]) ? $parts_summary_assoc[$item->part_number]: null;
     if ($item->warranty_reference_1 > 0 || $item->warranty_reference_2 > 0) {
       $part_warranty_time = 0;
       if($parts_summary) {
          $part_warranty_time = $parts_summary->warranty_time;
          if($parts_summary->warranty_time == 0) {
            $part_warranty_time =  ($parts_summary->never_use_default_time == VALUE_NO) ? $default_warranty_time : 0;
          }
       }
       if($has_multiple_technician) {
         $part_warranty_time = $part_warranty_time * 0.5;
       }
       $warranty_time =  $warranty_time + ($part_warranty_time * $item->quantity);


     }
     else {  //repair job
       if($item->total_price0 <= 40 ) {
         //excluding repiar jobs with value less than 40 GBP
         continue;

       }
       $part_repair_time = 0;
       if($parts_summary) {
         $part_repair_time = $parts_summary->repair_time;
         if($parts_summary->repair_time == 0) {
           $part_repair_time =  ($parts_summary->never_use_default_time == VALUE_NO) ? $default_repair_time : 0;
         }
       }

       if($has_multiple_technician) {
         $part_repair_time = $part_repair_time * 0.5;
       }

       $repair_time =  $repair_time + ($part_repair_time * $item->quantity);
     }

     if(!isset($order_id_item_assoc[$item->order_id])) {
       $order_id_item_assoc[$item->order_id] =  array();
     }
     $order_id_item_assoc[$item->order_id][] = $item;

   }

   $productive_time = $repair_time + $warranty_time;



   return array('productive_time' => $productive_time,  'order_id_item_assoc' => $order_id_item_assoc, 'engineer_order_ids'=>$engineer_order_ids);



 }


function engineering_get_availability_hours ($engineer_id, $date_ymd) {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->model('availabilities');

  $user = $ci->users->get_by_pk($engineer_id);

  //$hrs = $ci->availabilities->get_hours($engineer_id, $date_ymd);
  $hrs = 0;
  $availability = $ci->availabilities->get_by_user_id_date($engineer_id, $date_ymd);
  $is_off_day = get_is_weekend_or_off_day($user->availability_days, strtotime($date_ymd));
  if(is_null($availability)) {
    if(!$is_off_day) {
      $hrs = $user->availability_hours;
    }


  }
  else if($availability->status_id != Availabilities:: HOLIDAY) {
    $hrs = $availability->hours;
  }
  return $hrs;
}

function get_availability_id ($user_id, $date_ymd) {
  $ci = & get_instance();
  $ci->load->model('availabilities');
  return $ci->availabilities->get_availability_id($user_id, $date_ymd);
}

function engineering_get_status_stats ($data) {
  $ci = & get_instance();
  $ci->load->model('orders');

  $data['inspection_status_count'] = $ci->orders->count_by_status_names(array('Inspection'));
  $data['progress_status_count'] = $ci->orders->count_by_status_names(array('In Progress'));
  $data['awaiting_faults_status_count'] = $ci->orders->count_by_status_names(array('Awaiting Further Faults'));
  $data['awaiting_parts_status_count'] = $ci->orders->count_by_status_names(array('Awaiting Parts'));
  $data['more_info_status_count'] = $ci->orders->count_by_status_names(array('More Info or Quote'));
  $data['awaiting_customer_status_count'] = $ci->orders->count_by_status_names(array('Awaiting Customer'));


  return $data;

}

function get_part_number_average_time_by_order_ids($order_ids) {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('inprogress_time_slots');


  $part_durations = array();


  $order_id_durations_assoc = $ci->inprogress_time_slots->list_durations_by_order_ids_as_assoc($order_ids);
  foreach ($order_ids as $order_id) {
    if( !isset($order_id_durations_assoc[$order_id])) {
      continue;
    }
    $items =  $ci->items->list_order_part_numbers_and_quantity($order_id, $ci->config->item("order_item_exclude_patterns"));
    $part_quantity = array_sum(array_column($items, 'total_quantity'));

    if($part_quantity <= 0) {
      continue;
    }

    $duration = $order_id_durations_assoc[$order_id];
    if($duration <= 0) {
      continue;
    }
    $average_order_part_duration = $duration/$part_quantity;

    //$part_durations
    foreach ($items as $item) {
      if(!isset($part_durations[$item->part_number])) {
        $part_durations[$item->part_number] = array();
      }
      $part_durations[$item->part_number][] =  $average_order_part_duration;
    }


  }
  $part_number_average_time_assoc = array();
  foreach ( $part_durations as $part_number => $durations_arr) {
    $part_number_average_time_assoc[$part_number] = array_sum($durations_arr)/count($durations_arr);
  }

  return $part_number_average_time_assoc;
}

function get_available_hours_till_now($engineer_id, $completion_start_ts) {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->model('availabilities');
  //if($engineer_id == 13 ) {
  //  $completion_start_ts = strtotime("2025-02-26 14:20:00");
//  }


  $user = $ci->users->get_by_pk($engineer_id);


  $ts = $completion_start_ts;
  $delta_secs = 0;
  $is_start_day = true;


  $now_ymd = date('Y-m-d');
  $now_ts = time();

  $DEBUG_ENGINEER_ID = -1;

  while($ts < $now_ts) {
    $ts_ymd = date('Y-m-d', $ts);
    $availability_hrs = 0;


    $availability = $ci->availabilities->get_by_user_id_date($engineer_id, $ts_ymd);
    //if($engineer_id == 13 && !is_null($availability)) {
      //var_dump( $availability);
      //var_dump( $ts_ymd);
    //  exit();
    //}
    if(is_null($availability)) {
      $availability_hrs = $user->availability_hours;
      if(get_is_weekend_or_off_day($user->availability_days, $ts)) {
        $availability_hrs = 0;
      }

    }
    else {
      $availability_hrs = $availability->hours;
    }
    $availability_secs = $availability_hrs*60*60;

    $is_end_day =  $ts_ymd == $now_ymd;

    if($is_end_day ) { //now
      if($availability_hrs > 0) {

        $office_start_ts = strtotime(date('Y-m-d 07:30:00', $now_ts));
        $office_end_ts = strtotime(date('Y-m-d 16:00:00', $now_ts));

        $during_office_hrs = $ts >= $office_start_ts && $ts <= $office_end_ts;
        $before_office_hrs = $ts < $office_start_ts ;
        $after_office_hrs = $ts > $office_end_ts ;

        if($before_office_hrs && $now_ts > $office_start_ts) {
          $delta_secs =  $delta_secs + ($now_ts - $office_start_ts);
        }
        else if($during_office_hrs && $now_ts - $ts) {
          $delta_secs =  $delta_secs + ($now_ts - $ts);
        }

      }
      if($engineer_id ==$DEBUG_ENGINEER_ID) {

        var_dump('<br>LAST '.date('d/m/Y', $ts)." = Cumulative: ".  $delta_secs/(3600). " = availability: ".$availability_secs/(3600));
      }


      break;
    }

    if($is_start_day) {

      $office_start_ts = strtotime(date('Y-m-d 07:30:00', $ts));
      $office_end_ts = strtotime(date('Y-m-d 16:00:00', $ts));

      $during_office_hrs = $ts >= $office_start_ts && $ts <= $office_end_ts;
      $before_office_hrs = $ts < $office_start_ts ;
      $after_office_hrs = $ts > $office_end_ts ;


      if( $during_office_hrs) {
        $remaining_secs = $office_end_ts - $ts;
        if($remaining_secs > 0) {
           $availability_secs = ($availability_secs >= $remaining_secs) ?  $remaining_secs : 0;
        }
      }
      else if($before_office_hrs) {
        //retian whole day availability hrs for the day

      }
      else if($after_office_hrs) {
        $availability_secs = 0;
      }



      $delta_secs = $delta_secs + $availability_secs;
      if($engineer_id == $DEBUG_ENGINEER_ID) {

        var_dump("<br> FIRST = ".date('d/m/Y', $ts)." = Cumulative: ".  $delta_secs/(3600). " = availability: ".$availability_secs/(3600));
      }

      //fix $ts to start of next day office hour
      $ts =  strtotime(date('Y-m-d 07:30:00', $ts + 24*60*60));

      $is_start_day = false;
      continue;
    }


    $delta_secs = $delta_secs + $availability_secs;
    if($engineer_id == $DEBUG_ENGINEER_ID) {

      var_dump('<br>'.date('d/m/Y', $ts)." = Cumulative: ".  $delta_secs/(3600). " = availability: ".$availability_secs/(3600));
    }
    $ts = $ts +  24*60*60;

  }
  if($engineer_id == $DEBUG_ENGINEER_ID) {

    exit();
  }


  return $delta_secs;

}




function engineering_get_is_inprogress_status($status_name) {
	if($status_name) {
		return str_contains(strtolower($status_name), "progress");
	}
	return false;
}

function get_day_timestamp_ranges($date_ymd) {
	$now_ts = strtotime($date_ymd);
	$ts_from = strtotime("today", $now_ts);
	$ts_to   = strtotime("tomorrow", $ts_from) - 1;

	return array('ts_from' => $ts_from, 'ts_to' => $ts_to);
}

function get_order_queue_names () {
	return array ('Eng - In Progress', 'Eng - In Progress DAEC07', 'Eng - Awaiting Further Faults', 'Eng - Awaiting Parts', 'Inspection', 'More Info / Quote', 'Awaiting Customer');
}
function get_order_status_names () {
	return array ( 'In Progress', 'DAEC07 In Progress', 'SCEC01.1 - In Progress', 'Awaiting Further Faults', 'More Faults', 'Awaiting Parts', 'Inspection', 'More Info or Quote', 'Awaiting Customer','Eng - Update');
}

function get_technician_assoc() {
  $ci = & get_instance();
  $ci->load->model('users');
  $records = $ci->users->list_engineers();
  $technicain_assoc = array();
  foreach ($records as $record) {
    $technicain_assoc[$record->id] = ucwords_null($record->first_name. " ".$record->last_name);
  }
  return $technicain_assoc;
}

function get_part_details_updated($record) {
  $ci = & get_instance();
  $ci->load->model('items');

  $items = $ci->items->list_order_part_numbers_name_and_quantity($record->id, $ci->config->item("order_item_exclude_patterns"));
  $record->parts = array();
  $record->part_numbers = array();
  foreach ($items as $item) {
    $record->parts[] = $item->part_number. " (".$item->total_quantity.')<br><span class=\"text-muted\">'.$item->name."</span>" ;
    $record->part_numbers[] = $item->part_number;
  }
  return $record;
}

function get_open_jobs_particulars_updated ($record) {
  $ci = & get_instance();
  $ci->load->model('users');

  $record = get_part_details_updated($record);

  $record->engineer_is_working = false;
  $record->engineer2_is_working = false;

  $record->engineer_on_job_duration = 0;
  $record->engineer2_on_job_duration = 0;

  $record->engineer2_full_name = "";

  if($record->engineer2_id) {
    $record->engineer2_full_name =  $ci->users->get_full_name($record->engineer2_id);

    if(engineering_get_is_inprogress_status($record->status_name)) {
      $record->engineer2_is_working = $record->engineer2_inprogress == VALUE_YES ? true : false;
      $record->engineer_is_working = $record->engineer_inprogress == VALUE_YES ? true : false;
    }

  }
  else {
    $record->engineer_is_working = $record->engineer_inprogress == VALUE_YES ? true : false;
  }

  if($record->job_assigned_ts > 0 || $record->job_assigned2_ts > 0) {
      $assoc = engineering_get_inprogress_durations ($record->id,  $record->engineer_id, $record->engineer2_id);
      if(isset($assoc['total_engineer_durn_sec'])) {
        $record->engineer_on_job_duration = $assoc['total_engineer_durn_sec'];
      }
      if(isset($assoc['total_engineer2_durn_sec'])) {
        $record->engineer2_on_job_duration = $assoc['total_engineer2_durn_sec'];
      }
  }

  /*
  if($record->engineer_id && $record->job_assigned_ts > 0) {
    $record->engineer_on_job_duration = get_available_hours_till_now ($record->engineer_id, $record->job_assigned_ts);
  }
  if($record->engineer2_id && $record->job_assigned2_ts > 0) {
    $record->engineer2_on_job_duration = get_available_hours_till_now ($record->engineer2_id, $record->job_assigned2_ts);
  }
  */

  return $record;
}

function engineering_get_inprogress_durations ($order_id,  $engineer_id, $engineer2_id) {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('inprogress_engineer12_time_slots');

  $time_slots_engineer = $engineer_id? $ci->inprogress_engineer12_time_slots->get_records_by_order_id_engineer12_id($order_id,  $engineer_id) : array();
  $time_slots_engineer2 = $engineer2_id? $ci->inprogress_engineer12_time_slots->get_records_by_order_id_engineer12_id($order_id,  $engineer2_id) : array();




  $status_name  = "";
  if(count($time_slots_engineer) > 0 || count($time_slots_engineer2) > 0) {
    $status_name = $ci->orders->get_status_name($order_id);
  }
  $total_engineer_durn_sec = _get_cumulative_inprogress_seconds($time_slots_engineer, $status_name);
  $total_engineer2_durn_sec = _get_cumulative_inprogress_seconds($time_slots_engineer2, $status_name);

  return array('total_engineer_durn_sec' => $total_engineer_durn_sec, 'total_engineer2_durn_sec' => $total_engineer2_durn_sec);

}

function engineering_get_net_working_seconds_between_ts($ts1, $ts2) {
  $ci = & get_instance();

  $start_ymd = date('Y-m-d', $ts1);
  $end_ymd = date('Y-m-d', $ts2);

  $delta_secs = 0;

  $dates_ymd = get_dates_between($start_ymd, $end_ymd);

  foreach($dates_ymd as $date_ymd) {
    $ts_date = strtotime($date_ymd);
    if(get_is_weekend($ts_date)) {
      continue;
    }

    $office_start_ts = strtotime(date('Y-m-d 07:30:00', $ts_date));
    $office_end_ts = strtotime(date('Y-m-d 16:00:00', $ts_date));

    $working_ts1 = 0;
    $working_ts2 = 0;



    if($ts1 < $office_start_ts) {
      $working_ts1 = $office_start_ts;
    }
    if($ts1 >= $office_start_ts && $ts1 <= $office_end_ts) {
      $working_ts1 = $ts1;
    }
    if($ts1 > $office_end_ts) {
      $working_ts1 = 0;
    }

    if($ts2 < $office_start_ts) {
      $working_ts2 = 0;
    }
    if($ts2 >= $office_start_ts && $ts2 <= $office_end_ts) {
      $working_ts2 = $ts2;
    }
    if($ts2 > $office_end_ts) {
      $working_ts2 = $office_end_ts;
    }



    if($working_ts1 > 0 && $working_ts2 > 0) {
      $delta_secs = $delta_secs + ($working_ts2 - $working_ts1);
    }


  }

  return $delta_secs;
}

function _get_cumulative_inprogress_seconds ($time_slots, $status_name) {
  $total_engineer_durn_sec = 0;
  foreach ($time_slots as $time_slot) {
    if($time_slot->start_ts > 0) {
      $slot_durn = 0;
      if($time_slot->end_ts > 0) {
      //  $slot_durn = $time_slot->end_ts - $time_slot->start_ts;
        $slot_durn = engineering_get_net_working_seconds_between_ts($time_slot->start_ts, $time_slot->end_ts);
      }
      else {
        if(engineering_get_is_inprogress_status($status_name)) {
      //    $slot_durn = time() - $time_slot->start_ts;
        $slot_durn = engineering_get_net_working_seconds_between_ts($time_slot->start_ts, time());

        }
      }
      $total_engineer_durn_sec += $slot_durn;
    }
  }
  return $total_engineer_durn_sec;
}

function get_job_delay_color($inside_ts) {
  $days =0;
  if($inside_ts > 0) {
    $days = intval( (time() - $inside_ts) / (60*60*24));
  }
  if($days >= 2 &&  $days <= 3) {
    return "orange";
  }
  if($days >= 4) {
    return "red";
  }
  return "";
}



function workflow_get_expanded_note_ids() {
  $ci = & get_instance();
  $expanded_note_ids_str = $ci->session->userdata('workflow_expanded_note_ids');
  $expanded_note_ids = array();
  if($expanded_note_ids_str) {
    $expanded_note_ids = @explode(",", $expanded_note_ids_str);
  }
  return $expanded_note_ids;
}
function workflow_get_is_expanded_note_id($note_id) {
  $expanded_note_ids = workflow_get_expanded_note_ids();
  return in_array($note_id, $expanded_note_ids);
}
function workflow_toggle_expanded_note_id($note_id) {
  $ci = & get_instance();
  $expanded_note_ids = workflow_get_expanded_note_ids();
  if(in_array($note_id, $expanded_note_ids)) {
    $expanded_note_ids = array_diff($expanded_note_ids, array($note_id));
  }
  else {
      $expanded_note_ids[] = $note_id;
  }
  $ci->session->set_userdata('workflow_expanded_note_ids', @implode(",", $expanded_note_ids));

}
function workflow_update_product_skills ($completed_order_id) {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('items');
  $ci->load->model('user_skills');

  $order = $ci->orders->get_by_pk($completed_order_id, array('engineer_id', 'engineer2_id'));
  $user_ids = array();
  if($order->engineer_id) {
    $user_ids[] = $order->engineer_id;
  }
  if($order->engineer2_id) {
    $user_ids[] = $order->engineer2_id;
  }
  if(empty($user_ids)) {
    return;
  }
  $exclude_items = $ci->config->item("order_item_exclude_patterns");
  $exclude_items[] = "priority";

  $items = $ci->items->list_order_part_numbers_name_and_quantity($completed_order_id,  $exclude_items);
  foreach ($items as $item) {
    foreach ($user_ids as $user_id) {
      if(!$ci->user_skills->get_is_user_id_part_number_exists($user_id, $item->part_number))
        if(!$ci->user_skills->create(array('user_id' => $user_id, 'part_number_or_pattern' => $item->part_number))) {
          loge("workflow_update_product_skills: error while creating product skill");
        }
      }
    }
}

function workflow_get_recommended_next_job($user_id, $sorted_unassigned_orders) {
  $ci = & get_instance();
  $ci->load->model('user_skills');

  $user_part_numbers_patterns = $ci->user_skills->list_user_part_numbers_or_pattern($user_id);
  foreach ($sorted_unassigned_orders as $order) {
    foreach ($order->part_numbers as $order_part_number) {
      if (_workflow_get_is_user_skill_matches_part_number($user_part_numbers_patterns, $order_part_number)) {
        return $order;
      }
    }
  }
  return null;
}
function workflow_get_unassiged_orders_and_priority_score() {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->model('orders');
  $ci->load->model('items');
  $ci->load->model('fixably_notes');

  $unassigned_orders = $ci->orders->list_open_orders_pending_assignment(array('id', 'inside_ts', 'service_type', 'latest_fixably_note_ts'));

  $day_secs = 24*60*60;
  foreach ($unassigned_orders as $order) {
    $time_elapsed_seconds = get_time_elapsed_net_seconds($order->inside_ts, time());
    $order->time_elapsed_days = intval($time_elapsed_seconds/$day_secs);
    $order->received_time_weightage = _workflow_get_received_time_weightage($order->time_elapsed_days);

    $order->repair_warranty_weightage = 0;
    if(str_starts_with (strtolower($order->service_type), 'warranty')) {
      $order->repair_warranty_weightage = 100;
    }

    $order->sales_note_weightage = 0;

    $fixably_note = $ci->fixably_notes->get_latest_order_note_by_team_id($order->id, Users::TEAM_SALES);

    $order->sales_note_elapsed_days = 0;
    if($fixably_note) {
      $sales_note_elapsed_seconds = get_time_elapsed_net_seconds($fixably_note->api_ts, time());
      $order->sales_note_elapsed_days = round($sales_note_elapsed_seconds/$day_secs);
      $order->sales_note_weightage = _workflow_get_sales_note_weightage($order->sales_note_elapsed_days);
    }
    $order->priority_score = $order->received_time_weightage * 0.6 + $order->repair_warranty_weightage * 0.2 + $order->sales_note_weightage * 0.2;

    //items
    $order = get_part_details_updated($order);
    $order->notes = $ci->fixably_notes->list_notes_for_order($order->id, array(), 1);
  }
  return $unassigned_orders;
}

function _workflow_get_sales_note_weightage($working_days) {
  $weightage = 0;
	switch (true) {
    case ($working_days < 0.5):
		$weightage = 0;
		break;

		case ($working_days >= 0.5 && $working_days < 1):
		$weightage = 17;
		break;

		case ($working_days == 1):
		$weightage = 33;
		break;

    case ($working_days == 2):
    $weightage = 66;
    break;

    case ($working_days >= 3):
    $weightage = 100;
    break;

		default:
		break;
	}
	return $weightage;

}

function _workflow_get_received_time_weightage($working_days) {
  $weightage = 0;
	switch ($working_days) {
		case 1:
		$weightage = 20;
		break;

		case 2:
		$weightage = 40;
		break;

    case 3:
    $weightage = 60;
    break;

    case 4:
    $weightage = 80;
    break;

    case 5:
    $weightage = 100;
    break;

		default:
    $weightage = 0;
		break;
	}
	return $weightage;
}
function _workflow_get_is_user_skill_matches_part_number($skills, $order_part_number) {
  foreach ($skills as $part_numbers_pattern) {
    $part_numbers_pattern = str_replace('*', '', $part_numbers_pattern);
    if(str_starts_with($order_part_number, $part_numbers_pattern)) {
      return true;
    }
  }
  return false;
}


/////////


class MySorter {
  private $sort_col = "";
  private $sort_order = "";
  private $is_field_type_string = false;

  function __construct( $sort_col, $sort_order, $is_field_type_string =false ) {
    $this->sort_col = $sort_col;
    $this->sort_order = $sort_order;
    $this->is_field_type_string = $is_field_type_string;
  }

  function compare( $a, $b ) {
    if(!$this->sort_col || !$this->sort_order) {
      return 0;
    }

    if ($a->{$this->sort_col} == $b->{$this->sort_col})  {
      return 0;
    }
    if($this->is_field_type_string) {
      $val =   strcmp($a->{$this->sort_col},  $b->{$this->sort_col});
      return ($this->sort_order == 'asc') ? $val : -1 * $val;
    }


    $val =  ($this->sort_order == 'asc') ? 1 : -1;

    return ($a->{$this->sort_col} < $b->{$this->sort_col}) ? $val : -1*$val;

  }
}
