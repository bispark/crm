<?php
/*
* Created on Feburary 12, 2025
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Engineering extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_admin();
    $this->load->model('users');
    $this->load->model('orders');
    $this->load->model('items');
    $this->load->model('availabilities');
    $this->load->model('inprogress_time_slots');
    $this->load->helper('engineering');
  }

  public function index() {
    $this->jobs();
  }

  public function jobs() {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-engineering-jobs';

    $data['sort_col_incomplete'] = 'orders.created';
    $data['sort_order_incomplete'] = 'desc';

    $data['sort_col_complete'] = 'overall_score';
    $data['sort_order_complete'] = 'desc';

    $data['sort_col_engineer_completed'] = 'productive_time';
    $data['sort_order_engineer_completed'] = 'desc';



    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('dashboard_date_from', "");
        $this->session->set_userdata('dashboard_date_to', "");
      }
      else {

        $form_name = $this->input->post("form_name");
        if($form_name == 'technician_filter_form') {
          $filter_technician_id = $this->input->post("filter_technician_id");
          $this->session->set_userdata('engineering_filter_technician_id', $filter_technician_id);
        }
        else if($form_name == 'dashboard_date_filter_form') {
          $dashboard_date_from = $this->input->post("dashboard_date_from");
          $dashboard_date_to = $this->input->post("dashboard_date_to");

          $this->session->set_userdata('dashboard_date_from', $dashboard_date_from? trim($dashboard_date_from): '');
          $this->session->set_userdata('dashboard_date_to', $dashboard_date_to? trim($dashboard_date_to): '');

        }
        else if($form_name == 'status_filter_form') {
          $filter_job_status = $this->input->post("filter_job_status");
          $this->session->set_userdata('engineering_filter_job_status', $filter_job_status);
        }

      }

    }

    $uris = array('admin',  'engineering', 'jobs', 'page');
    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }



    if (isset ($get['sort_col_incomplete']) && !empty ($get['sort_col_incomplete'])) {

      $this->session->set_userdata('engineering_order_sort_col_incomplete', $get['sort_col_incomplete']);
    }
    if (isset ($get['sort_order_incomplete']) && !empty ($get['sort_order_incomplete'])) {

      $this->session->set_userdata('engineering_order_sort_order_incomplete', $get['sort_order_incomplete']);
    }

    if (isset ($get['sort_col_complete']) && !empty ($get['sort_col_complete'])) {

      $this->session->set_userdata('engineering_order_sort_col_complete', $get['sort_col_complete']);
    }
    if (isset ($get['sort_order_complete']) && !empty ($get['sort_order_complete'])) {

      $this->session->set_userdata('engineering_order_sort_order_complete', $get['sort_order_complete']);
    }


    if (isset ($get['sort_col_engineer_completed']) && !empty ($get['sort_col_engineer_completed'])) {

      $this->session->set_userdata('engineering_sort_col_engineer_completed', $get['sort_col_engineer_completed']);
    }
    if (isset ($get['sort_order_engineer_completed']) && !empty ($get['sort_order_engineer_completed'])) {

      $this->session->set_userdata('engineering_sort_order_engineer_completed', $get['sort_order_engineer_completed']);
    }


    $sort_col_incomplete = $this->session->userdata('engineering_order_sort_col_incomplete');
    $sort_order_incomplete = $this->session->userdata('engineering_order_sort_order_incomplete');

    $sort_col_complete = $this->session->userdata('engineering_order_sort_col_complete');
    $sort_order_complete = $this->session->userdata('engineering_order_sort_order_complete');

    $sort_col_engineer_completed = $this->session->userdata('engineering_sort_col_engineer_completed');
    $sort_order_engineer_completed = $this->session->userdata('engineering_sort_order_engineer_completed');


    if ($sort_col_incomplete) {
      $data['sort_col_incomplete'] = $sort_col_incomplete;
    }
    if ($sort_order_incomplete) {
      $data['sort_order_incomplete'] = $sort_order_incomplete;
    }


    if ($sort_col_complete) {
      $data['sort_col_complete'] = $sort_col_complete;
    }
    if ($sort_order_complete) {
      $data['sort_order_complete'] = $sort_order_complete;
    }

    if ($sort_col_engineer_completed) {
      $data['sort_col_engineer_completed'] = $sort_col_engineer_completed;
    }
    if ($sort_order_engineer_completed) {
      $data['sort_order_engineer_completed'] = $sort_order_engineer_completed;
    }


    $data['dashboard_date_from'] = $this->session->userdata('dashboard_date_from');
    $data['dashboard_date_to'] = $this->session->userdata('dashboard_date_to');



    if($data['dashboard_date_from'] && $data['dashboard_date_to'] && strtotime($data['dashboard_date_from']) > strtotime($data['dashboard_date_to'])) {
      $this->session->set_userdata('dashboard_date_from', $data['dashboard_date_to']);
      $data['dashboard_date_from'] = $this->session->userdata('dashboard_date_from');
    }

    $data['selected_job_type'] = $this->session->userdata('selected_job_type');


    if(!$data['selected_job_type']) {
      $data['selected_job_type'] = 'type_jobs_complete';
    }

    if(!$data['dashboard_date_from']) {
      $data['dashboard_date_from'] = date('Y-m-d');
    }
    if(!$data['dashboard_date_to']) {
      $data['dashboard_date_to'] = date('Y-m-d');
    }

    $data = engineering_get_status_stats($data);


    //today
    $now_ts = time();

    $ts_from = strtotime("today", $now_ts);
    $ts_to   = strtotime("tomorrow", $ts_from) - 1;

    $goods_in_records = $this->items->list_goods_in_by_ts(0, '',  'items.part_number',  'desc', $ts_from, $ts_to, $this->config->item("order_item_exclude_patterns"));

    $data['goods_in_repairs'] = array ();
    $data['goods_in_warranty'] = array ();
    foreach ($goods_in_records as $o) {
      $part_number = $o->part_number;
      if(strtolower($o->service_type)  ==  'warranty') {
        if(!isset($data['goods_in_warranty'][$part_number])) {
          $data['goods_in_warranty'][$part_number] = array($o->name, 0) ;
        }
        $data['goods_in_warranty'][$part_number][1] = $data['goods_in_warranty'][$part_number][1] + $o->quantity;
      }
      else {
        if(!isset($data['goods_in_repairs'][$part_number])) {
          $data['goods_in_repairs'][$part_number] = array($o->name, 0) ;
        }
        $data['goods_in_repairs'][$part_number][1] = $data['goods_in_repairs'][$part_number][1] + $o->quantity;
      }
    }



    $data["filter_technician_id"] = $this->session->userdata('engineering_filter_technician_id');
    $data["filter_job_status"] = $this->session->userdata('engineering_filter_job_status');


    $data['technician_assoc'] = get_technician_assoc();
    $data['status_names'] =get_order_status_names();

    $filtered_engineer_ids = array(); //array_keys($data['technician_assoc']);
    if($data["filter_technician_id"]) {
      $filtered_engineer_ids = array($data["filter_technician_id"]);
    }


    $filtered_status_names = $data['status_names'];
    if($data["filter_job_status"]) {
      $filtered_status_names = array($data["filter_job_status"]);
    }


    $data['jobs_completed'] = engineering_list_jobs_completed ($data['dashboard_date_to'], $data['sort_col_complete'], $data['sort_order_complete'], array());
    
    $data['jobs_incomplete'] = engineering_list_jobs_incomplete ($data['dashboard_date_from'], $data['dashboard_date_to'] , $data['sort_col_incomplete'], $data['sort_order_incomplete'], $filtered_status_names, $filtered_engineer_ids);

    $data['jobs_engineer_completed'] = engineering_list_engineer_completed ($data['dashboard_date_from'], $data['dashboard_date_to'] , $data['sort_col_engineer_completed'], $data['sort_order_engineer_completed'], array());



    $data['jobs_completed_block'] =  $this->load->view('admin/engineering/jobs_completed_block', $data, true);
    $data['jobs_incomplete_block'] =  $this->load->view('admin/engineering/jobs_incomplete_block', $data, true);
    $data['jobs_engineer_completed_block'] =  $this->load->view('admin/engineering/jobs_engineer_completed_block', $data, true);

    $data['jobs_block'] =  $this->load->view('admin/engineering/jobs_block', $data, true);

    $data['status_stats_block'] =  $this->load->view('admin/engineering/status_stats_block', $data, true);
    $data['goods_in_block'] =  $this->load->view('admin/engineering/goods_in_block', $data, true);

    $script_blocks = array();

    $script_blocks[] = $this->load->view('admin/availability/script', array(), true);
    $script_blocks[] = $this->load->view('admin/engineering/script', array(), true);

    $script_blocks[] = $this->load->view('admin/engineering/script', array(), true);

    $data['script_block'] = @implode("\n", $script_blocks);


    $data['page'] = $this->load->view('admin/engineering/dashboard', $data, true);
    $this->_load($data);
  }

  public function engineer_stats ($engineer_id = "", $ts_to ="") {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-engineering-jobs';



    $data["engineer"] = $engineer_id ?  $this->users->get_by_pk($engineer_id): null;
    if(!$data["engineer"]) {
      set_flash_message("Invalid engineer id, error while retrieving engineer details.");
      redirect('admin/engineering');

    }


    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('engineer_date_from', "");
        $this->session->set_userdata('engineer_date_to', "");
      }
      else {
        $engineer_date_from = $this->input->post("engineer_date_from");
        $engineer_date_to = $this->input->post("engineer_date_to");

        $this->session->set_userdata('engineer_date_from', $engineer_date_from? trim($engineer_date_from): '');
        $this->session->set_userdata('engineer_date_to', $engineer_date_to? trim($engineer_date_to): '');
      }

    } else {
      if($ts_to) {
        $date_ymd = date('Y-m-d', $ts_to);
        $this->session->set_userdata('engineer_date_from', $date_ymd);
        $this->session->set_userdata('engineer_date_to', $date_ymd);
      }

    }

    $data['engineer_date_from'] = $this->session->userdata('engineer_date_from');
    $data['engineer_date_to'] = $this->session->userdata('engineer_date_to');

    if(!$data['engineer_date_from']) {
      $data['engineer_date_from'] = date('Y-m-d');
    }
    if(!$data['engineer_date_to']) {
      $data['engineer_date_to'] = date('Y-m-d');
    }








  $data['products_serviced'] = $this->_get_products_serviced($engineer_id,$data['engineer_date_from'],$data['engineer_date_to']);

  $data['availabilities'] = $this->_get_availabilities($engineer_id,$data['engineer_date_from'],$data['engineer_date_to']);


  $now_ts =  time();

  $ts_from = strtotime("today", $now_ts);
  $ts_to   = strtotime("tomorrow", $ts_from) - 1;

  $days_secs = 24 * 60 *60;

  //thanks to stackoverflow
  $previous_week_ts = strtotime("-1 week +1 day");

  $start_week_ts = strtotime("last sunday midnight",$previous_week_ts);
  $end_week_ts = strtotime("next saturday",$start_week_ts);

  $o = engineering_compute_productive_time($engineer_id, $ts_from, $ts_to);
  $data['productive_time_today'] = $o['productive_time'];

  $o = engineering_compute_productive_time($engineer_id, $start_week_ts, $end_week_ts);
  $data['productive_time_last_week'] =  $o['productive_time'];

  $o = engineering_compute_productive_time($engineer_id,  $ts_from - 30*$days_secs, $ts_to);
  $data['productive_time_last_30_days'] = $o['productive_time'];


  $data['warranties_today'] = $this->orders->count_warranties_by_engineer_id($engineer_id, $ts_from, $ts_to);
  $data['warranties_last_week'] = $this->orders->count_warranties_by_engineer_id($engineer_id, $start_week_ts, $end_week_ts);
  $data['warranties_last_30_days'] = $this->orders->count_warranties_by_engineer_id($engineer_id, $ts_from - 30*$days_secs, $ts_to );


  $data['productive_time_block'] =  $this->load->view('admin/engineering/engineer/productive_time_block', $data, true);
  $data['warranties_stats_block'] =  $this->load->view('admin/engineering/engineer/warranties_stats_block', $data, true);

  $data['products_serviced_block'] =  $this->load->view('admin/engineering/engineer/products_serviced_block', $data, true);
  $data['availability_block'] =  $this->load->view('admin/engineering/engineer/availability_block', $data, true);



  $data['page'] = $this->load->view('admin/engineering/engineer/details_block', $data, true);
  $this->_load($data);

}

public function export_jobs() {
  $selected_job_type = $this->session->userdata('selected_job_type');
  $dashboard_date_from = $this->session->userdata('dashboard_date_from');
  $dashboard_date_to = $this->session->userdata('dashboard_date_to');

  if(!$dashboard_date_from) {
    $dashboard_date_from = date('Y-m-d');
  }
  if(!$dashboard_date_to) {
    $dashboard_date_to = date('Y-m-d');
  }


  if(!$selected_job_type || $selected_job_type == 'type_jobs_complete') {
    return $this->_export_jobs_complete($dashboard_date_from, $dashboard_date_to);
  }
  else if($selected_job_type == 'type_jobs_engineer_completed') {
    return $this->_export_engineer_completed($dashboard_date_from, $dashboard_date_to);
  }



  return $this->_export_jobs_incomplete($dashboard_date_from, $dashboard_date_to);

}


function _export_jobs_incomplete ($dashboard_date_from, $dashboard_date_to) {
  $sort_col = $this->session->userdata('sort_col_incomplete');
  $sort_order = $this->session->userdata('sort_order_incomplete');




  $filter_technician_id = $this->session->userdata('engineering_filter_technician_id');
  $filtered_engineer_ids =  array(); //array_keys(get_technician_assoc());
  if($filter_technician_id) {
    $filtered_engineer_ids = array($filter_technician_id);
  }


  $filter_job_status = $this->session->userdata('engineering_filter_job_status');
  $filtered_status_names = get_order_status_names();
  if($filter_job_status) {
    $filtered_status_names = array($filter_job_status);
  }

  $records = engineering_list_jobs_incomplete ($dashboard_date_from, $dashboard_date_to, $sort_col, $sort_order, $filtered_status_names, $filtered_engineer_ids);
  if (empty ($records)) {
    set_flash_message('No records found.');
    redirect("admin/engineering");
  }
  $col_names = array(
    "Company",	 "Job Number",	"Date / Time Received", "Status",	"Products", "Engineer Assigned"
  );
  $rows = array();
  foreach ($records as $order) {
    $row =  array();
    $row[] = $order->company ? ucwords_null($order->company) : '';
    //$row[] = ucwords_null($order->customer_first_name. " ".$order->customer_last_name);
    $row[] = $order->id;
    $row[] = $order->inside_ts > 0 ?  utc_to_london_formatted_dmyhi($order->inside_ts) : '';

    $row[] = $order->status_name;
    $products = array();
    foreach ($order->items as $item) {
      $products[] = $item->part_number.' ('.$item->total_quantity.') ~ '.$item->name;
    }

    $row[] = @implode(", ", $products);

    $row[] = ucwords_null($order->engineer_first_name. " ".$order->engineer_last_name);

    $rows[] = $row;
  }


  $names = array("jobs-incomplete");
  $names[] = $dashboard_date_to;

  $file_name = @implode("-", $names).".csv";
  export_records( $file_name, $col_names,$rows);
}


function _export_jobs_complete ($dashboard_date_from, $dashboard_date_to) {
  $sort_col = $this->session->userdata('sort_col_complete');
  $sort_order = $this->session->userdata('sort_order_complete');



  $records = engineering_list_jobs_completed ($dashboard_date_to, $sort_col, $sort_order, array());
  if (empty ($records)) {
    set_flash_message('No records found.');
    redirect("admin/engineering");
  }
  $col_names = array(
    "Engineer",	 "Jobs Completed",	"Engineering Time Available",	"Productive Time", "Warranty Score", "Products", "Overall Score"
  );
  $rows = array();

  foreach ($records as $record) {
    $row =  array();
    $row[] = ucwords_null($record->full_name);
    $row[] = $record->n_jobs;
    $row[] =$record->available_time;
    $row[] =$record->warranty_score;
    $products = array();
    foreach ($record->order_id_item_assoc as $order_id =>$items) {
      foreach ($items as $item) {
        $products[] = $item->part_number.' ('.$item->quantity.') ~ '.$order_id. ' | '.$item->name;
      }

    }
    $row[] = @implode(", ", $products);
    $row[] = $record->overall_score;



    $rows[] = $row;
  }


  $names = array("jobs-complete");
  $names[] = $dashboard_date_to;

  $file_name = @implode("-", $names).".csv";
  export_records( $file_name, $col_names,$rows);
}



function _export_engineer_completed ($dashboard_date_from, $dashboard_date_to) {
  $sort_col = $this->session->userdata('sort_col_engineer_completed');
  $sort_order = $this->session->userdata('sort_order_engineer_completed');

 $records = engineering_list_engineer_completed ($dashboard_date_from, $dashboard_date_to, $sort_col, $sort_order, array());


  if (empty ($records)) {
    set_flash_message('No records found.');
    redirect("admin/engineering");
  }
  $col_names = array(
    "Engineer",	 "Jobs Completed",		"Productive Time", "Products"
  );
  $rows = array();

  foreach ($records as $record) {
    $row =  array();
    $row[] = ucwords_null($record->full_name);
    $row[] = $record->n_jobs; //." | ".@implode(", ", array_keys($record->order_id_item_assoc));
    $row[] = $record->productive_time;

    $products = array();
    foreach ($record->order_id_item_assoc as $order_id =>$items) {
      foreach ($items as $item) {
        $products[] = $item->part_number.' ('.$item->quantity.') ~ '.$order_id. ' | '.$item->name;
      }

    }
    $row[] = @implode(", ", $products);




    $rows[] = $row;
  }


  $names = array("jobs-engineer-completed");
  $names[] = $dashboard_date_from;
  $names[] = $dashboard_date_to;

  $file_name = @implode("-", $names).".csv";
  export_records( $file_name, $col_names,$rows);
}




function export_products_serviced ($engineer_id = "") {
  $engineer = $engineer_id ? $this->users->get_by_pk($engineer_id): null;
  if(!$engineer) {
    set_flash_message("Invalid engineer id, error while retrieving engineer details.");
    redirect('admin/engineering');

  }

  /*

  $dashboard_date_to = $this->session->userdata('dashboard_date_to');
  if(!$dashboard_date_to) {
  $dashboard_date_to = date ('Y-m-d');
}

$data['dashboard_ts_to'] = strtotime($dashboard_date_to);

$dashboard_ts_to_start  = strtotime("today",   $data['dashboard_ts_to']);
$dashboard_ts_to_end   = strtotime("tomorrow", $dashboard_ts_to_start) - 1;
*/

$engineer_date_from = $this->session->userdata('engineer_date_from');
$engineer_date_to = $this->session->userdata('engineer_date_to');

if(!$engineer_date_from) {
  $engineer_date_from = date('Y-m-d');
}
if(!$engineer_date_to) {
  $engineer_date_to = date('Y-m-d');
}



$records = $this->_get_products_serviced ($engineer_id, $engineer_date_from, $engineer_date_to);
if (empty ($records)) {
  set_flash_message('No records found.');
  redirect("admin/engineering/engineer_stats/".$engineer_id);
}
$col_names = array(
  "Part Number",	 "Description",	"Repairs",	"Warranties" ,	"Success Rate", "Average Time"
);
$rows = array();
foreach ($records as $record) {
  $row =  array();
  $row[] = $record->part_number;
  $row[] = $record->name;
  $row[] = $record->repair_count;
  $row[] = $record->warranty_count;
  $row[] = $record->success_rate;
  $row[] = gmdate("H: i", intval($record->part_average_time));
  $products = array();

  $rows[] = $row;
}


$names = array("products-serviced");
$names[] = ucwords_null($engineer->first_name."-".$engineer->last_name);

$file_name = @implode("-", $names).".csv";
export_records( $file_name, $col_names,$rows);
}

function _get_products_serviced ($engineer_id, $ymd_from, $ymd_to) {

  $ts_from  = strtotime("today",   strtotime($ymd_from));
  $ts_to   = strtotime("tomorrow", strtotime($ymd_to)) - 1;


  $completed_order_ids = $this->orders->list_order_ids_engineer_completed($engineer_id, $ts_from, $ts_to);



  $part_number_average_time_assoc =  get_part_number_average_time_by_order_ids($completed_order_ids);




  $records = !empty($completed_order_ids) ? $this->items->list_part_numbers_by_engineer_id($engineer_id, $completed_order_ids,  $this->config->item("order_item_exclude_patterns")) : array();

  //var_dump($records);
  //exit();
  foreach ($records as $record) {
    $is_warranty_count = false;
    $record->repair_count = $this->items->count_parts_by_order_ids_part_number($completed_order_ids, $record->part_number, $is_warranty_count);

    $is_warranty_count = true;
    $record->warranty_count = $this->items->count_parts_by_order_ids_part_number($completed_order_ids, $record->part_number, $is_warranty_count);


    $record->success_rate =  0;

    if($record->repair_count > 0) {
      $ratio =  $record->warranty_count/$record->repair_count;
      $record->success_rate =  round((1 - $ratio)*100, 2);
    }

    $record->part_average_time = 0;
    if(isset($part_number_average_time_assoc[$record->part_number])) {
      $record->part_average_time  = $part_number_average_time_assoc[$record->part_number];
    }

  }
  return $records;
}

function _get_availabilities($engineer_id, $ymd_from, $ymd_to) {

  $user = $this->users->get_by_pk($engineer_id);
  $availability_records = $this->availabilities->list_records (0, '', 'date', 'asc', $engineer_id, $ymd_from, $ymd_to);

  $next_date = date('Y-m-d', strtotime(' +1 day', strtotime($ymd_to)));
//  var_dump($next_date);

  $records = array();
  $period = new DatePeriod(
    new DateTime($ymd_from),
    new DateInterval('P1D'),
    new DateTime($next_date)
  //  DatePeriod::INCLUDE_END_DATE
  );

  foreach ($period as $key => $value) {

    $date_ymd = $value->format('Y-m-d');
    $records[] = get_availability_details ($user, $date_ymd, $availability_records);

  }

  return $records;

}

}
