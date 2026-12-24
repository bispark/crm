<?php
/*
* Created on June 26, 2026
*
* www.bispark.com
*
*/

function part_analysis_get_close_ts_values ($time_period, $ts_from="", $ts_to="") {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');

  $from_closed_ts_this = 0;
  $to_closed_ts_this = "";

  $from_closed_ts_prev = 0;
  $to_closed_ts_prev = "";

  if($time_period == Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE && $ts_from && $ts_to) {

    $from_closed_ts_this = $ts_from;
    $to_closed_ts_this = $ts_to;

  }

  else if($time_period == Part_analysis_summary::TIME_PERIOD_THIS_WEEK) {
    $secs_of_week = 7 * 24 * 60 * 60;
    $this_week_start_ts = strtotime("next Monday") - $secs_of_week;
    $from_closed_ts_this = $this_week_start_ts;
    $this_week_end_ts = $this_week_start_ts + $secs_of_week;
    $to_closed_ts_this = $this_week_end_ts;

    $prev_week_start_ts = $this_week_start_ts - $secs_of_week;
    $from_closed_ts_prev = $prev_week_start_ts;
    $prev_week_end_ts = $prev_week_start_ts + $secs_of_week;
    $to_closed_ts_prev = $prev_week_end_ts;
  }
  else if($time_period == Part_analysis_summary::TIME_PERIOD_THIS_MONTH) {

    $this_month_start_ts = strtotime('first day of this month');
    $from_closed_ts_this = $this_month_start_ts;
    $this_month_end_ts = strtotime('last day of this month');
    $to_closed_ts_this = $this_month_end_ts;

    $prev_month_start_ts = strtotime('first day of previous month');
    $from_closed_ts_prev = $prev_month_start_ts;
    $prev_month_end_ts = strtotime('last day of previous month');
    $to_closed_ts_prev = $prev_month_end_ts;
  }
  else if($time_period == Part_analysis_summary::TIME_PERIOD_THIS_YEAR) {

    $this_year_start_ts = strtotime('first day of January this year');
    $from_closed_ts_this = $this_year_start_ts;
    $this_year_end_ts = strtotime('last day of December this year');
    $to_closed_ts_this = $this_year_end_ts;

    $prev_year_start_ts = strtotime('last day of December this year');
    $from_closed_ts_prev = $prev_year_start_ts;
    $prev_year_end_ts = strtotime('last day of December last year');
    $to_closed_ts_prev = $prev_year_end_ts;
  }


  return array(
    'from_closed_ts_this'=> $from_closed_ts_this,
    'to_closed_ts_this'=> $to_closed_ts_this,
    'from_closed_ts_prev'=> $from_closed_ts_prev,
    'to_closed_ts_prev'=> $to_closed_ts_prev,
  );

}

function part_analysis_compute_warranty_timeframe($service_type, $from_closed_ts = 0, $to_closed_ts='', $skip_excludes = false, $master_part_number='', $primary_group_id = '', $secondary_group_id = '') {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('orders');
  $ci->load->model('part_groups');

  if(!$master_part_number && !$primary_group_id && !$secondary_group_id ) {
    return 0;
  }


  $orders = $ci->items->list_orders_by_part_group_service_type( $service_type, $from_closed_ts, $to_closed_ts, $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id);


  //var_dump($orders);
  //exit();
  $order_time_since_last_warranty =  array();
  foreach ($orders as $order) {
    $order_closed_ts_now = $order->closed_ts;
    $order_closed_ts_warranty_reference_1 = 0;
    $order_closed_ts_warranty_reference_2 = 0;
    if($order->warranty_reference_1) {
      $order_closed_ts_warranty_reference_1 = $ci->orders->get_order_closed_ts($order->warranty_reference_1);
    }
    if($order->warranty_reference_2) {
      $order_closed_ts_warranty_reference_2 = $ci->orders->get_order_closed_ts($order->warranty_reference_2);
    }
    $order_closed_ts_before = max($order_closed_ts_warranty_reference_1, $order_closed_ts_warranty_reference_2);
    if($order_closed_ts_now > 0 && $order_closed_ts_before > 0) {
      $order_time_since_last_warranty[] = $order_closed_ts_now - $order_closed_ts_before;
    }

  }
  //var_dump($order_time_since_last_warranty);


  $timeframe_avarage = 0;
  if (!empty($order_time_since_last_warranty)) {
    $timeframe_avarage = array_sum($order_time_since_last_warranty) / count($order_time_since_last_warranty);
    $timeframe_avarage = round($timeframe_avarage/ (24*60*60));
  }
  return   $timeframe_avarage;
}

function part_analysis_refresh_summary() {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');
  $ci->load->model('settings');

  $ci->part_analysis_summary->truncate();


  logi("_part_analysis_refresh_service_type_quantities: started");
  _part_analysis_refresh_service_type_quantities();

  logi("_part_analysis_refresh_warranty_timeframes: started");
  _part_analysis_refresh_warranty_timeframes();

  $ci->settings->set_value(Settings::PART_ANALYSIS_LAST_UPDATE_TS, time());

  return $ci->part_analysis_summary->n_rows();

}

function _part_analysis_refresh_service_type_quantities() {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');
  _part_analysis_refresh_by_service_type("by_master_part",  Part_analysis_summary::TIME_PERIOD_ALL_TIME);
  _part_analysis_refresh_by_service_type("by_master_part",  Part_analysis_summary::TIME_PERIOD_THIS_WEEK);
  _part_analysis_refresh_by_service_type("by_master_part",  Part_analysis_summary::TIME_PERIOD_THIS_MONTH);
  _part_analysis_refresh_by_service_type("by_master_part",  Part_analysis_summary::TIME_PERIOD_THIS_YEAR);

  _part_analysis_refresh_by_service_type("by_primary_group",  Part_analysis_summary::TIME_PERIOD_ALL_TIME);
  _part_analysis_refresh_by_service_type("by_primary_group",  Part_analysis_summary::TIME_PERIOD_THIS_WEEK);
  _part_analysis_refresh_by_service_type("by_primary_group",  Part_analysis_summary::TIME_PERIOD_THIS_MONTH);
  _part_analysis_refresh_by_service_type("by_primary_group",  Part_analysis_summary::TIME_PERIOD_THIS_YEAR);

  _part_analysis_refresh_by_service_type("by_secondary_group",  Part_analysis_summary::TIME_PERIOD_ALL_TIME);
  _part_analysis_refresh_by_service_type("by_secondary_group",  Part_analysis_summary::TIME_PERIOD_THIS_WEEK);
  _part_analysis_refresh_by_service_type("by_secondary_group",  Part_analysis_summary::TIME_PERIOD_THIS_MONTH);
  _part_analysis_refresh_by_service_type("by_secondary_group",  Part_analysis_summary::TIME_PERIOD_THIS_YEAR);

}

function _part_analysis_refresh_by_service_type($analysis_type, $time_period = Part_analysis_summary::TIME_PERIOD_ALL_TIME) {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('part_analysis_summary');

  $skip_excludes = true;
  $grouped_column = $analysis_type == "by_master_part" ? "parts.master_part_number" : "part_groups.name";


  $by_primary_group = false;
  $by_secondary_group = false;

  if($analysis_type == 'by_primary_group') {
    $by_primary_group = true;
  }
  if($analysis_type == 'by_secondary_group') {
    $by_secondary_group = true;
  }

  $close_ts_values = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_ALL_TIME);

  if($time_period == Part_analysis_summary::TIME_PERIOD_THIS_WEEK) {
    $close_ts_values = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_THIS_WEEK);
  }
  else
  if($time_period == Part_analysis_summary::TIME_PERIOD_THIS_MONTH) {
    $close_ts_values = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_THIS_MONTH);
  }
  else
  if($time_period == Part_analysis_summary::TIME_PERIOD_THIS_YEAR) {
    $close_ts_values = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_THIS_YEAR);
  }



  $this_records  = $ci->items->list_part_analysis(0, '', '', '', '', $close_ts_values['from_closed_ts_this'], $close_ts_values['to_closed_ts_this'], $skip_excludes, $grouped_column, $by_primary_group, $by_secondary_group);


  foreach($this_records as $record) {
    $is_prev = false;
    _part_analysis_create_or_update_service_type_quantities($record, $analysis_type, $time_period, $is_prev);
  }
  if($time_period != Part_analysis_summary::TIME_PERIOD_ALL_TIME) {
    $prev_records  = $ci->items->list_part_analysis(0, '', '', '', '', $close_ts_values['from_closed_ts_prev'], $close_ts_values['to_closed_ts_prev'], $skip_excludes, $grouped_column, $by_primary_group, $by_secondary_group);

    foreach($prev_records as $record) {
      $is_prev = true;
      _part_analysis_create_or_update_service_type_quantities($record, $analysis_type, $time_period, $is_prev);
    }
  }

}

function _part_analysis_refresh_warranty_timeframes() {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');
  $ci->load->model('part_groups');

  $close_ts_values_all_time = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_ALL_TIME);
  $close_ts_values_this_week = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_THIS_WEEK);
  $close_ts_values_this_month = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_THIS_MONTH);
  $close_ts_values_this_year = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_THIS_YEAR);

  $skip_excludes = true;
  _part_analysis_refresh_warranty_timeframes_by_master_part_number($skip_excludes, $close_ts_values_all_time, $close_ts_values_this_week, $close_ts_values_this_month, $close_ts_values_this_year);
  _part_analysis_refresh_warranty_timeframes_by_primary_group_id($skip_excludes, $close_ts_values_all_time, $close_ts_values_this_week, $close_ts_values_this_month, $close_ts_values_this_year);
  _part_analysis_refresh_warranty_timeframes_by_secondary_group_id($skip_excludes, $close_ts_values_all_time, $close_ts_values_this_week, $close_ts_values_this_month, $close_ts_values_this_year);
}



function _part_analysis_refresh_warranty_timeframes_by_master_part_number($skip_excludes, $close_ts_values_all_time, $close_ts_values_this_week, $close_ts_values_this_month, $close_ts_values_this_year) {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');



  $master_part_numbers = $ci->part_analysis_summary->list_master_part_numbers_by_time_period(Part_analysis_summary::TIME_PERIOD_ALL_TIME);
  foreach ($master_part_numbers as $master_part_number) {
    $primary_group_id="";
    $secondary_group_id="";

    //all time
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_all_time['from_closed_ts_this'], $close_ts_values_all_time['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_all_time['from_closed_ts_this'], $close_ts_values_all_time['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_ALL_TIME, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe );
  }

  $master_part_numbers = $ci->part_analysis_summary->list_master_part_numbers_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_WEEK);
  foreach ($master_part_numbers as $master_part_number) {
    $primary_group_id="";
    $secondary_group_id="";

    //this_week
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_week['from_closed_ts_this'], $close_ts_values_this_week['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_week['from_closed_ts_this'], $close_ts_values_this_week['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_week['from_closed_ts_prev'], $close_ts_values_this_week['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_week['from_closed_ts_prev'], $close_ts_values_this_week['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_WEEK, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }

  $master_part_numbers = $ci->part_analysis_summary->list_master_part_numbers_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_MONTH);
  foreach ($master_part_numbers as $master_part_number) {
    $primary_group_id="";
    $secondary_group_id="";

    //this_month
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_month['from_closed_ts_this'], $close_ts_values_this_month['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_month['from_closed_ts_this'], $close_ts_values_this_month['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_month['from_closed_ts_prev'], $close_ts_values_this_month['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_month['from_closed_ts_prev'], $close_ts_values_this_month['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_MONTH, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }

  $master_part_numbers = $ci->part_analysis_summary->list_master_part_numbers_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_YEAR);
  foreach ($master_part_numbers as $master_part_number) {
    $primary_group_id="";
    $secondary_group_id="";

    //this_year
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_year['from_closed_ts_this'], $close_ts_values_this_year['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_year['from_closed_ts_this'], $close_ts_values_this_year['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_year['from_closed_ts_prev'], $close_ts_values_this_year['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_year['from_closed_ts_prev'], $close_ts_values_this_year['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_YEAR, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }


}

function _part_analysis_refresh_warranty_timeframes_by_primary_group_id($skip_excludes, $close_ts_values_all_time, $close_ts_values_this_week, $close_ts_values_this_month, $close_ts_values_this_year) {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');



  $primary_group_ids = $ci->part_analysis_summary->list_primary_group_ids_by_time_period(Part_analysis_summary::TIME_PERIOD_ALL_TIME);
  foreach ($primary_group_ids as $primary_group_id) {
    $master_part_number = "";
    $secondary_group_id ="";

    //all time
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_all_time['from_closed_ts_this'], $close_ts_values_all_time['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_all_time['from_closed_ts_this'], $close_ts_values_all_time['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_ALL_TIME, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe );

  }

  $primary_group_ids = $ci->part_analysis_summary->list_primary_group_ids_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_WEEK);
  foreach ($primary_group_ids as $primary_group_id) {
    $master_part_number = "";
    $secondary_group_id ="";

    //this_week
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_week['from_closed_ts_this'], $close_ts_values_this_week['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_week['from_closed_ts_this'], $close_ts_values_this_week['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_week['from_closed_ts_prev'], $close_ts_values_this_week['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_week['from_closed_ts_prev'], $close_ts_values_this_week['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_WEEK, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }

  $primary_group_ids = $ci->part_analysis_summary->list_primary_group_ids_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_MONTH);
  foreach ($primary_group_ids as $primary_group_id) {
    $master_part_number = "";
    $secondary_group_id ="";

    //this_month
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_month['from_closed_ts_this'], $close_ts_values_this_month['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_month['from_closed_ts_this'], $close_ts_values_this_month['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_month['from_closed_ts_prev'], $close_ts_values_this_month['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_month['from_closed_ts_prev'], $close_ts_values_this_month['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_MONTH, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }

  $primary_group_ids = $ci->part_analysis_summary->list_primary_group_ids_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_YEAR);
  foreach ($primary_group_ids as $primary_group_id) {
    $master_part_number = "";
    $secondary_group_id ="";

    //this_year
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_year['from_closed_ts_this'], $close_ts_values_this_year['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_year['from_closed_ts_this'], $close_ts_values_this_year['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_year['from_closed_ts_prev'], $close_ts_values_this_year['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_year['from_closed_ts_prev'], $close_ts_values_this_year['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_YEAR, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }
}

function _part_analysis_refresh_warranty_timeframes_by_secondary_group_id($skip_excludes, $close_ts_values_all_time, $close_ts_values_this_week, $close_ts_values_this_month, $close_ts_values_this_year) {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');



  $secondary_group_ids = $ci->part_analysis_summary->list_secondary_group_ids_by_time_period(Part_analysis_summary::TIME_PERIOD_ALL_TIME);
  foreach ($secondary_group_ids as $secondary_group_id) {
    $master_part_number = "";
    $primary_group_id ="";

    //all time
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_all_time['from_closed_ts_this'], $close_ts_values_all_time['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_all_time['from_closed_ts_this'], $close_ts_values_all_time['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_ALL_TIME, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe );

  }

  $secondary_group_ids = $ci->part_analysis_summary->list_secondary_group_ids_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_WEEK);
  foreach ($secondary_group_ids as $secondary_group_id) {
    $master_part_number = "";
    $primary_group_id ="";

    //this_week
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_week['from_closed_ts_this'], $close_ts_values_this_week['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_week['from_closed_ts_this'], $close_ts_values_this_week['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_week['from_closed_ts_prev'], $close_ts_values_this_week['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_week['from_closed_ts_prev'], $close_ts_values_this_week['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_WEEK, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }

  $secondary_group_ids = $ci->part_analysis_summary->list_secondary_group_ids_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_MONTH);
  foreach ($secondary_group_ids as $secondary_group_id) {
    $master_part_number = "";
    $primary_group_id ="";

    //this_month
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_month['from_closed_ts_this'], $close_ts_values_this_month['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_month['from_closed_ts_this'], $close_ts_values_this_month['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_month['from_closed_ts_prev'], $close_ts_values_this_month['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_month['from_closed_ts_prev'], $close_ts_values_this_month['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_MONTH, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }

  $secondary_group_ids = $ci->part_analysis_summary->list_secondary_group_ids_by_time_period(Part_analysis_summary::TIME_PERIOD_THIS_YEAR);
  foreach ($secondary_group_ids as $secondary_group_id) {
    $master_part_number = "";
    $primary_group_id ="";

    //this_year
    $warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_year['from_closed_ts_this'], $close_ts_values_this_year['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_year['from_closed_ts_this'], $close_ts_values_this_year['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

    $warranty_accepted_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $close_ts_values_this_year['from_closed_ts_prev'], $close_ts_values_this_year['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $warranty_rejected_timeframe_prev = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $close_ts_values_this_year['from_closed_ts_prev'], $close_ts_values_this_year['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );


    _part_analysis_create_or_update_warranty_timeframe(Part_analysis_summary::TIME_PERIOD_THIS_YEAR, $master_part_number, $primary_group_id, $secondary_group_id, $warranty_accepted_timeframe, $warranty_rejected_timeframe, $warranty_accepted_timeframe_prev, $warranty_rejected_timeframe_prev );

  }
}

function _part_analysis_create_or_update_warranty_timeframe($time_period_id, $master_part_number="", $primary_group_id="", $secondary_group_id="", $warranty_accepted_timeframe = 0, $warranty_rejected_timeframe = 0, $warranty_accepted_timeframe_prev = 0, $warranty_rejected_timeframe_prev = 0) {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');

  try {
    $values = array();

    $values['time_period_id'] = $time_period_id;
    $values['master_part_number'] = $master_part_number;
    $values['primary_group_id'] = $primary_group_id;
    $values['secondary_group_id'] = $secondary_group_id;


    $values['warranty_accepted_timeframe'] = $warranty_accepted_timeframe;
    $values['warranty_rejected_timeframe'] = $warranty_rejected_timeframe;
    $values['warranty_accepted_timeframe_prev'] = $warranty_accepted_timeframe_prev;
    $values['warranty_rejected_timeframe_prev'] = $warranty_rejected_timeframe_prev;

    $warranty_timeframe = null;
    if( $master_part_number) {
      $warranty_timeframe = $ci->part_analysis_summary->get_by_time_period_id_master_part_number($time_period_id, $master_part_number);
    }
    else
    if( $primary_group_id) {
      $warranty_timeframe = $ci->part_analysis_summary->get_by_time_period_id_primary_group_id($time_period_id, $primary_group_id);
    }
    else if( $secondary_group_id) {
      $warranty_timeframe = $ci->part_analysis_summary->get_by_time_period_id_secondary_group_id($time_period_id, $secondary_group_id);
    }
    if(is_null($warranty_timeframe)) {
      $ci->part_analysis_summary->create($values);
    }
    else {
      $ci->part_analysis_summary->update($warranty_timeframe->id, $values);
    }

  }
  catch (exception $excep) {
    loge("Error in _part_analysis_create_or_update_warranty_timeframe: ".$excep->getMessage());
  }

}

function _part_analysis_create_or_update_service_type_quantities($record, $analysis_type, $time_period_id, $is_prev = false) {
  $ci = & get_instance();
  $ci->load->model('part_analysis_summary');
  $ci->load->model('part_groups');

  $master_part_number ='';
  $primary_group_id = '';
  $secondary_group_id = '';
  $part_group_name = isset($record->part_group_name) && !is_null($record->part_group_name) ? $record->part_group_name : "";
  if($analysis_type == 'by_primary_group' && $part_group_name) {
    $primary_group_id = $ci->part_groups->get_group_id_by_name($part_group_name);
  }
  else if($analysis_type == 'by_secondary_group' && $part_group_name) {
    $secondary_group_id = $ci->part_groups->get_group_id_by_name($part_group_name);
  }
  else if(!is_null($record->master_part_number)){
    $master_part_number = $record->master_part_number;
  }



  if(!$primary_group_id && !$secondary_group_id && !$master_part_number) {
    loge('part_analysis_refresh_service_type_quantities: no groups ids, master part numner');
    return;
  }

  $values = array();
  $values['time_period_id'] = $time_period_id;
  $values['master_part_number'] = $master_part_number;
  $values['primary_group_id'] = $primary_group_id;
  $values['secondary_group_id'] = $secondary_group_id;
  $values['part_group_name'] = $part_group_name;

  $repair_quantity_col = !$is_prev ? 'repair_quantity' : 'repair_quantity_prev';
  $ber_u_s_quantity_col = !$is_prev ? 'ber_u_s_quantity' : 'ber_u_s_quantity_prev';
  $outright_quantity_col = !$is_prev ? 'outright_quantity' : 'outright_quantity_prev';
  $new_quantity_col = !$is_prev ? 'new_quantity' : 'new_quantity_prev';
  $warranty_accepted_quantity_col = !$is_prev ? 'warranty_accepted_quantity' : 'warranty_accepted_quantity_prev';
  $warranty_rejected_quantity_col = !$is_prev ? 'warranty_rejected_quantity' : 'warranty_rejected_quantity_prev';
  $exchange_quantity_col = !$is_prev ? 'exchange_quantity' : 'exchange_quantity_prev';
  $total_quantity_col = !$is_prev ? 'total_quantity' : 'total_quantity_prev';


  $values[$repair_quantity_col] = $record->repair_quantity;
  $values[$ber_u_s_quantity_col] = $record->ber_u_s_quantity;
  $values[$outright_quantity_col] = $record->outright_quantity;
  $values[$new_quantity_col] = $record->new_quantity;
  $values[$warranty_accepted_quantity_col] = $record->warranty_accepted_quantity;
  $values[$warranty_rejected_quantity_col] = $record->warranty_rejected_quantity;
  $values[$exchange_quantity_col] = $record->exchange_quantity;
  $values[$total_quantity_col] = $record->total_quantity;



  $part_analysis_summary = null;
  if( $master_part_number) {
    $part_analysis_summary = $ci->part_analysis_summary->get_by_time_period_id_master_part_number($time_period_id, $master_part_number);
  }
  else
  if( $primary_group_id) {
    $part_analysis_summary = $ci->part_analysis_summary->get_by_time_period_id_primary_group_id($time_period_id, $primary_group_id);
  }
  else if( $secondary_group_id) {
    $part_analysis_summary = $ci->part_analysis_summary->get_by_time_period_id_secondary_group_id($time_period_id, $secondary_group_id);
  }
  if(is_null($part_analysis_summary)) {
    $ci->part_analysis_summary->create($values);
  }
  else {
    $ci->part_analysis_summary->update($part_analysis_summary->id, $values);
  }

}


function part_analysis_get_total_month_quantity($record, $month_number) {
  $fld = "m".$month_number."_quantity";
  return isset($record->{$fld}) ?  $record->{$fld}: 0;
}
function part_analysis_get_total_week_quantity($record,  $week_number) {
  $fld = "w".$week_number."_quantity";
  return  isset($record->{$fld}) ? $record->{$fld}: 0;
}

function part_analysis_get_start_week_number_by_year_month ($year, $month_number) {
  $ts = strtotime("$year-$month_number-01");
  return intval(date('W', $ts));
}
function part_analysis_get_end_week_number_by_year_month ($year, $month_number) {
  $last_day = (int)date('t', strtotime("$year-$month_number-01"));
  $ts = strtotime("$year-$month_number-$last_day");
  return intval(date('W', $ts));
}


function part_analysis_get_month_names_assoc() {
  $month_names = array();
  $month_names_full = array();
  for ($m =1; $m <= 12; $m++) {
    $date_obj = DateTime::createFromFormat('!m', $m);
    $month_names[$m] = $date_obj->format('M');
    $month_names_full[$m] = $date_obj->format('F');
  }
  return array('month_names' => $month_names, 'month_names_full' => $month_names_full);
}

function part_analysis_get_minimum_order_year() {
  $ci = & get_instance();
  $ci->load->model('orders');

  $min_api_ts = $ci->orders->get_minimum_api_ts();

  return date('Y', $min_api_ts);
}
function part_analysis_export_analysis_by_month($service_type, $year, $month="", $sort_order='asc', $part_group_type_id = Part_groups::TYPE_PRIMARY) {
  $ci = & get_instance();
  $ci->load->model('service_type_summary');

  $month_names_assoc = part_analysis_get_month_names_assoc();
  $month_names = $month_names_assoc['month_names'];
  $month_names_full = $month_names_assoc['month_names_full'];

  $current_year = intval(date('Y'));
  $current_month = date('n');

  $is_current_year_report =  $year == $current_year;



  $records = array();

  $col_names = array(
    $part_group_type_id == Part_groups::TYPE_PRIMARY ? 'Primary Group' : 'Secondary Group',
  );

  $rows = array();

  if($month) {
    $records_assoc  = part_analysis_get_part_group_name_weekly_records_assoc ($service_type, $year, $month,   $sort_order, $part_group_type_id);
    $records = array_values($records_assoc);

    $year_week_month_week_assoc = get_year_week_month_week_assoc($year, $month);
    $n_weeks = count($year_week_month_week_assoc);

    $col_names[] = "W1";
    $col_names[] = "W2";
    $col_names[] = "W3";
    $col_names[] = "W4";
    if($n_weeks > 4) {
      $col_names[] = "W5";
    }

    foreach ($records as $record) {
      $row =  array();
      $row[] = $record->part_group_name;
      $row[] = part_analysis_get_total_week_quantity($record, 1);
      $row[] = part_analysis_get_total_week_quantity($record, 2);
      $row[] = part_analysis_get_total_week_quantity($record, 3);
      $row[] = part_analysis_get_total_week_quantity($record, 4);
      if($n_weeks > 4) {
      $row[] = part_analysis_get_total_week_quantity($record, 5);
      }

      $rows[] = $row;
    }


  }
  else  {

    $records = $ci->service_type_summary->list_records($sort_order, $service_type, $year, $part_group_type_id);

    $part_group_name_weekly_records_assoc =  array();
    $year_week_month_week_assoc = array();
    if($is_current_year_report) {
        $part_group_name_weekly_records_assoc = part_analysis_get_part_group_name_weekly_records_assoc ($service_type, $year, $current_month, $sort_order, $part_group_type_id);
        $year_week_month_week_assoc = get_year_week_month_week_assoc($year, $current_month);
    }
    $n_weeks = count($year_week_month_week_assoc);



    foreach ($month_names as $month_number=>$month_name) {

       if($is_current_year_report && $month_number == $current_month) {

         $col_names[] = $month_name . "- MTD";
         $col_names[] = "W1";
         $col_names[] = "W2";
         $col_names[] = "W3";
         $col_names[] = "W4";
         if($n_weeks > 4) {
           $col_names[] = "W5";
         }
       }
       else if(!$is_current_year_report ||  ($is_current_year_report && $month_number <= $current_month)) {
         $col_names[] = $month_name;
       }

     }
     $col_names[] = 'YTD';

     foreach ($records as $record) {
       $row =  array();
       $total_qty = 0;
       $row[] = $record->part_group_name;
       foreach ($month_names as $month_number=>$month_name) {
         if($is_current_year_report && $month_number == $current_month) {
           $qty = part_analysis_get_total_month_quantity($record, $month_number);
           $row[] = $qty;
           $weekly_record = isset($part_group_name_weekly_records_assoc[$record->part_group_name]) ? $part_group_name_weekly_records_assoc[$record->part_group_name] : null;
           $row[] = $weekly_record ? part_analysis_get_total_week_quantity($weekly_record, 1) : 0;
           $row[] = $weekly_record ? part_analysis_get_total_week_quantity($weekly_record, 2) : 0;
           $row[] = $weekly_record ? part_analysis_get_total_week_quantity($weekly_record, 3) : 0;
           $row[] = $weekly_record ? part_analysis_get_total_week_quantity($weekly_record, 4) : 0;
           if($n_weeks > 4) {
             $row[] = $weekly_record ? part_analysis_get_total_week_quantity($weekly_record, 5) : 0;
           }
           $total_qty = $total_qty + $qty;
         }
         else if(!$is_current_year_report ||  ($is_current_year_report && $month_number <= $current_month)) {
           $qty = part_analysis_get_total_month_quantity($record, $month_number);
           $row[] = $qty;
           $total_qty = $total_qty + $qty;
         }

       }
       $row[] = $total_qty;
       $rows[] = $row;
     }
  }


  $month_name = $month ? $month_names_full[$month]: '';

  return array('col_names' => $col_names, 'rows' => $rows, 'month_name'=>$month_name);

}

function part_analysis_generate_weekly_overall_ai_summary($year, $part_group_type_id=Part_groups::TYPE_PRIMARY) {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('service_type_ai_analysis');
  $ci->load->model('settings');
  $ci->load->helper('chatgpt');


  $settings_key = ($part_group_type_id == Part_groups::TYPE_PRIMARY) ? Settings::OVERALL_PRIMARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID: Settings::OVERALL_SECONDARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID;
  $chatgpt_prompt_template_id = $ci->settings->get_value($settings_key);


  $chatgpt_prompt_template = $chatgpt_prompt_template_id ? $ci->chatgpt_prompt_templates->get_by_pk($chatgpt_prompt_template_id) : null;
  if(is_null($chatgpt_prompt_template_id)) {
      throw new Exception ("part_analysis_generate_weekly_overall_ai_summary(".get_part_group_type_label($part_group_type_id)."): no prompt template defined.");
  }

  $template_cont = $chatgpt_prompt_template->content;
  if(!$template_cont) {
    throw new Exception ("part_analysis_generate_weekly_overall_ai_summary".get_part_group_type_label($part_group_type_id).": chatgpt prompt template is empty.");
  }

  $csvs = array();
  $service_types =  $ci->items->part_analysis_service_types();
  foreach ($service_types as $service_type) {
    $month="";
    $sort_order='asc';
    $ret = part_analysis_export_analysis_by_month($service_type, $year, $month, $sort_order, $part_group_type_id);

    if(!$ret || empty($ret['col_names']) || empty($ret['rows'])) {
      continue;
    }
    $csvs[] = "Service Type: $service_type";
    $csvs[]  = get_export_records_as_csv($ret['col_names'],$ret['rows']);
    $csvs[] = "\n\n";

  }


  if(empty($csvs)) {
    throw new Exception ("part_analysis_generate_weekly_overall_ai_summary".get_part_group_type_label($part_group_type_id).": no CSV records generated.");
  }

  $values = array();
  $values['service_type'] = 'all';
  $values['year'] = $year;
  $values['part_group_type_id'] = $part_group_type_id;

  $values['csv']  = @implode("\n", $csvs);

  $values['query'] =  $template_cont."\n".$values['csv'];



  $ret = array();
  try {
    $values['response'] =  chatgpt_get_response($values['query']);

    if (!$ci->db->conn_id || !@mysqli_ping($ci->db->conn_id)) {
      $ci->db->close();
      $ci->db->initialize();
    }
    $id = $ci->service_type_ai_analysis->create($values);


    if(!$id) {
      throw new Exception ("Error in part_analysis_generate_weekly_overall_ai_summary".get_part_group_type_label($part_group_type_id).": could not create the dataset.");
    }

      _part_analysis_send_overall_summary_by_email($values['response'], $part_group_type_id);


  }
  catch(exception $excep) {
    loge("Error in part_analysis_generate_weekly_overall_ai_summary ".get_part_group_type_label($part_group_type_id).": ".$excep->getMessage());
  }


}

function part_analysis_generate_weekly_service_type_ai_summary($service_type, $year, $part_group_type_id = Part_groups::TYPE_PRIMARY) {
  $ci = & get_instance();
  $ci->load->model('service_type_ai_analysis');
  $ci->load->model('settings');
  $ci->load->helper('chatgpt');


  $month="";
  $sort_order='asc';
  $ret = part_analysis_export_analysis_by_month($service_type, $year, $month, $sort_order, $part_group_type_id);

  if(!$ret || empty($ret['col_names']) || empty($ret['rows'])) {
      throw new Exception ("part_analysis_generate_weekly_service_type_ai_summary".get_part_group_type_label($part_group_type_id).": no analysis records generated - $service_type ");
  }


  $values = array();
  $values['service_type'] = $service_type;
  $values['year'] = $year;
  $values['part_group_type_id'] = $part_group_type_id;

  $settings_key = ($part_group_type_id == Part_groups::TYPE_PRIMARY)? Settings::SERVICE_TYPE_PRIMARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID:  Settings::SERVICE_TYPE_SECONDARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID;

  $chatgpt_prompt_template_id = $ci->settings->get_value($settings_key);


  $chatgpt_prompt_template = $chatgpt_prompt_template_id ? $ci->chatgpt_prompt_templates->get_by_pk($chatgpt_prompt_template_id) : null;
  if(is_null($chatgpt_prompt_template_id)) {
      throw new Exception ("part_analysis_generate_weekly_service_type_ai_summary".get_part_group_type_label($part_group_type_id).": no prompt template defined.");
  }

  $template_cont = $chatgpt_prompt_template->content;
  if(!$template_cont) {
    throw new Exception ("part_analysis_generate_weekly_service_type_ai_summary".get_part_group_type_label($part_group_type_id).": chatgpt prompt template is empty.");
  }

  $values['csv']  = get_export_records_as_csv($ret['col_names'],$ret['rows']);


  $from_arr = array ('[[current_month_name]]', '[[csv]]');
  $to_arr = array (date('F'), $values['csv']);
  $values['query'] =  @str_replace($from_arr, $to_arr, $template_cont);

  $ret = array();
  try {
    $values['response'] =  chatgpt_get_response($values['query']);

    if (!$ci->db->conn_id || !@mysqli_ping($ci->db->conn_id)) {
      $ci->db->close();
      $ci->db->initialize();
    }
    $id = $ci->service_type_ai_analysis->create($values);
    if(!$id) {
      throw new Exception ("Error in part_analysis_generate_weekly_service_type_ai_summary".get_part_group_type_label($part_group_type_id).": could not create the dataset.");
    }


  }
  catch(exception $excep) {
    loge("Error in part_analysis_generate_weekly_service_type_ai_summary".get_part_group_type_label($part_group_type_id).": ".$excep->getMessage());
  }
  return;

}

function part_analysis_get_part_group_name_weekly_records_assoc ($service_type, $year, $month, $sort_order = 'asc', $part_group_type_id = Part_groups::TYPE_PRIMARY) {
  $ci = & get_instance();
  $ci->load->model('items');

  $records = $ci->items->list_part_groups_service_type_summary_by_week( $service_type, $year, $month, $part_group_type_id);

//var_dump($records);
//exit();
 $year_week_month_week_assoc = get_year_week_month_week_assoc($year, $month);


  $part_group_records = array();
  foreach ($records as $record) {
    if(!isset($part_group_records[$record->part_group_name])) {
       $o = new stdClass();
       $o->part_group_name = $record->part_group_name;
      $part_group_records[$record->part_group_name] = $o;
    }
    $o = $part_group_records[$record->part_group_name];

    if(!isset($year_week_month_week_assoc[$record->order_week])) {
      continue;
    }

    $week_number_of_month = $year_week_month_week_assoc[$record->order_week];

    if($week_number_of_month == 1) {
      $o->w1_quantity = $record->total_quantity;
    }
    if($week_number_of_month == 2) {
      $o->w2_quantity = $record->total_quantity;

    }
    if($week_number_of_month == 3) {
      $o->w3_quantity = $record->total_quantity;

    }
    if($week_number_of_month == 4) {
      $o->w4_quantity = $record->total_quantity;
    }
    if($week_number_of_month == 5) {
      $o->w5_quantity = $record->total_quantity;
    }


  }
  if($sort_order == 'asc') {
    ksort($part_group_records);
  } else {
    krsort($part_group_records);
  }

  return $part_group_records;
}

function part_analysis_refresh_service_type_summary($refresh_past_years = false) {
  $ci = & get_instance();
  $ci->load->model('settings');
  $ci->load->model('service_type_summary');

  if($refresh_past_years) {
    $ci->service_type_summary->truncate();
  }

  $n_service_type_records = $ci->service_type_summary->count_year_records();


  $current_year = intval(date('Y'));
  $min_order_year = part_analysis_get_minimum_order_year();

  $from_year = ($n_service_type_records == 0) ? $min_order_year : $current_year;

  $n_records = 0;
  for($year = $from_year; $year <= $current_year; $year++) {
    $part_group_type_id = Part_groups::TYPE_PRIMARY;
    $n = _part_analysis_create_or_update_service_type_summary($year, $part_group_type_id);
    $n_records = $n_records + $n;


    $part_group_type_id = Part_groups::TYPE_SECONDARY;

    $n = _part_analysis_create_or_update_service_type_summary($year, $part_group_type_id);
    $n_records = $n_records + $n;



  }
  $ci->settings->set_value(Settings::PART_ANALYSIS_BY_MONTH_LAST_UPDATE_TS, time());
  return $n_records;
}

function _part_analysis_create_or_update_service_type_summary($year, $part_group_type_id = Part_groups::TYPE_PRIMARY) {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('service_type_summary');
  $n_records = 0;

  $part_analysis_service_types = $ci->items->part_analysis_service_types();
  foreach ($part_analysis_service_types as $service_type) {
    $records = _part_analysis_get_monthly_records_for_service_type($service_type, $year, $part_group_type_id);


    foreach ($records as $record) {
      if(!$record->part_group_id) {
        continue;
      }
      $service_type_summary = $ci->service_type_summary->get_by_service_type_part_group_id_year($service_type, $record->part_group_id, $year);
      $service_type_summary_id = $service_type_summary ? $service_type_summary->id : null;
      if(is_null($service_type_summary_id)) {
        $values = array();
        $values['service_type'] = $service_type;
        $values['part_group_id'] = $record->part_group_id;
        $values['year'] = $year;
        $service_type_summary_id = $ci->service_type_summary->create($values);
      }
      for ($month = 1; $month <= 12; $month++) {
        if(isset($record->{"m".$month."_quantity"})) {
          $ci->service_type_summary->update($service_type_summary_id, array('m'.$month.'_quantity' => $record->{"m".$month."_quantity"}));
          $n_records++;
        }
      }
    }
  }

  return $n_records;
}

function _part_analysis_get_monthly_records_for_service_type ($service_type, $year, $part_group_type_id = Part_groups::TYPE_PRIMARY) {
  $ci = & get_instance();
  $ci->load->model('items');


  $month = "";
  $records = $ci->items->list_part_groups_parts_summary_by_year_month($service_type, $year,$month, $part_group_type_id );

  $part_group_records = array();
  foreach ($records as $record) {
    if(!isset($part_group_records[$record->part_group_id])) {
      $o = new stdClass();
      $o->part_group_id = $record->part_group_id;
      $part_group_records[$record->part_group_id] = $o;
    }
    $o = $part_group_records[$record->part_group_id];
    if($record->order_month == 1) {
      $o->m1_quantity = $record->total_quantity;
    }
    if($record->order_month == 2) {
      $o->m2_quantity = $record->total_quantity;
    }
    if($record->order_month == 3) {
      $o->m3_quantity = $record->total_quantity;
    }
    if($record->order_month == 4) {
      $o->m4_quantity = $record->total_quantity;
    }
    if($record->order_month == 5) {
      $o->m5_quantity = $record->total_quantity;
    }
    if($record->order_month == 6) {
      $o->m6_quantity = $record->total_quantity;
    }
    if($record->order_month == 7) {
      $o->m7_quantity = $record->total_quantity;
    }
    if($record->order_month == 8) {
      $o->m8_quantity = $record->total_quantity;
    }
    if($record->order_month == 9) {
      $o->m9_quantity = $record->total_quantity;
    }
    if($record->order_month == 10) {
      $o->m10_quantity = $record->total_quantity;
    }
    if($record->order_month == 11) {
      $o->m11_quantity = $record->total_quantity;
    }
    if($record->order_month == 12) {
      $o->m12_quantity = $record->total_quantity;
    }
  }


  return array_values($part_group_records);
}

function _part_analysis_send_overall_summary_by_email($md_cont, $part_group_type_id) {
  $ci = & get_instance();
  $ci->load->library('parse_down');
  $ci->load->library('pdf_util');

  //$label_download_url = site_url('auth/download_overall_analysis/'.$tracking_number.'/'.$required_attachment_name);

  $html_cont =  $ci->parse_down->to_html($md_cont);

  $temp_dir = sys_get_temp_dir();
  $temp_file_path = $temp_dir.DIRECTORY_SEPARATOR. "overall-analysis-".date('Y-m-d-h-i')."-".get_part_group_type_label($part_group_type_id).".pdf";


  $ci->pdf_util->to_pdf($html_cont, $temp_file_path);

  $from_email = $ci->config->item('webmaster_email');
  $from_name = $ci->config->item('application_name');

  $reply_to_email =$ci->config->item('webmaster_email');
  $reply_to_name = $ci->config->item('application_name');

  $to_email = $ci->config->item('overall_part_analysis_receiver_email');
  $subject= "Overall ".get_part_group_type_label($part_group_type_id)." part analysis @".utc_to_london_formatted_dmyhi(time());

  $message = "Overall part anlaysis (PDF) attached.";
  $type = 'plain';

	//var_dump("$from_email, $reply_to_email, $to_email, $subject, $message");
  //var_dump(file_get_contents($temp_file_path));
	//exit();
  return @send_mail($from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $message, $type, $temp_file_path);


}
