<?php
/*
* Created on August 31, 2025
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Part_analysis extends Base_Controller {

  function __construct()
  {
    parent::__construct();
  //  check_admin();

    $this->load->model('items');
    $this->load->model('orders');
    $this->load->model('part_groups');
    $this->load->model('part_analysis_summary');
    $this->load->model('settings');
    $this->load->helper('part_analysis');
  }

  public function index($analysis_type="") {
     $this->by_time_period($analysis_type);
  }

  public function by_time_period($analysis_type="")
  {
    $data =get_page_data();
    $data['selected_mi'] = 'part_analysis_by_time_period';

    $data['last_update_ts'] = $this->settings->get_value(Settings::PART_ANALYSIS_LAST_UPDATE_TS);


    $last_analysis_type =$this->session->userdata('part_analysis_analysis_type');
    if(!$analysis_type) {
      $analysis_type = $last_analysis_type;
      if(!$last_analysis_type) {
        $analysis_type = "by_master_part";
      }
    }

    $this->session->set_userdata('part_analysis_analysis_type', $analysis_type);

    $data['analysis_type'] = $analysis_type;
    $by_primary_group = false;
    $by_secondary_group = false;

    if($analysis_type == 'by_primary_group') {
      $by_primary_group = true;
    }
    if($analysis_type == 'by_secondary_group') {
      $by_secondary_group = true;
    }

    $data['sort_col'] =  "master_part_number";
    if( $analysis_type == 'by_primary_group' || $analysis_type == 'by_secondary_group') {
      $data['sort_col'] = "part_group_name";
    }

    $data['sort_order'] = 'asc';


    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('pa_by_time_period_search_text', "");
      }
      else {
        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('pa_by_time_period_search_text', trim($search_text));

        $time_period = $this->input->post("time_period");
        $this->session->set_userdata('pa_by_time_period_time_period', $time_period);



      }

    }

    $data["search_text"] = $this->session->userdata('pa_by_time_period_search_text');
    $data['time_period'] = $this->session->userdata('pa_by_time_period_time_period');
    if(!$data['time_period']) {
      $data['time_period'] = Part_analysis_summary:: TIME_PERIOD_ALL_TIME;
    }

    $data['ts_from'] = 0;
    $data['ts_to'] = 0;
    $data['show_prev'] = $data['time_period'] != Part_analysis_summary:: TIME_PERIOD_ALL_TIME ;

    $page = 1;


    $uris = array('admin','part_analysis', 'by_time_period',$analysis_type, 'page');
    $items_per_page =  get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('pa_by_time_period_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('pa_by_time_period_sort_order', $get['sort_order']);
    }

    if($analysis_type != $last_analysis_type) {
      //clear sort columns
      $this->session->set_userdata('pa_by_time_period_sort_col', '');
      $this->session->set_userdata('pa_by_time_period_sort_order', 'asc');
    }

    $sort_col = $this->session->userdata('pa_by_time_period_sort_col');
    if(!$sort_col) {
      $sort_col = "master_part_number";
      if($analysis_type == 'by_primary_group' || $analysis_type == 'by_secondary_group') {
        $sort_col = "part_group_name";
      }


      $this->session->set_userdata('pa_by_time_period_sort_col', $sort_col);
    }

    $sort_order = $this->session->userdata('pa_by_time_period_sort_order');




    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;

    $data['records']  = $this->part_analysis_summary->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data['time_period'], $data["search_text"],  $by_primary_group, $by_secondary_group);



    $total_rows = $this->part_analysis_summary->count_records($data['time_period'], $data["search_text"],   $by_primary_group, $by_secondary_group);



    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;
    $data['total_rows'] = $total_rows;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;


    //$data['script_block'] = $this->load->view('admin/part_analysis/script', array(), true);

    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['search_block'] = $this->load->view('admin/part_analysis/search_block_by_time_period', $data, true);
    $data['page_url'] = 'admin/part_analysis/by_time_period/';
    $data['export_url'] = site_url('admin/part_analysis/export_by_time_period/'.$analysis_type.'/'.$data['time_period']);

    $data['page'] = $this->load->view('admin/part_analysis/list_part_analysis', $data, true);
    $this->_load($data);
  }

  function by_custom_date($analysis_type="") {
    $data =get_page_data();
    $data['selected_mi'] = 'part_analysis_by_custom_date';
    $data['time_period'] = Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE;


    $last_analysis_type =$this->session->userdata('part_analysis_analysis_type');
    if(!$analysis_type) {
      $analysis_type = $last_analysis_type;
      if(!$last_analysis_type) {
        $analysis_type = "by_master_part";
      }
    }

    $this->session->set_userdata('part_analysis_analysis_type', $analysis_type);

    $data['analysis_type'] = $analysis_type;

    $data['sort_col'] =  "master_part_number";
    if( $analysis_type == 'by_primary_group' || $analysis_type == 'by_secondary_group') {
      $data['sort_col'] = "part_groups.name";
    }

    $data['sort_order'] = 'asc';


    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('pa_by_custom_date_search_text', "");
      }
      else {
        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('pa_by_custom_date_search_text', trim($search_text));

        $date_from_dmy = $this->input->post("date_from_dmy");
        $date_to_dmy = $this->input->post("date_to_dmy");


        $this->session->set_userdata('pa_by_custom_date_date_from_dmy', $date_from_dmy);
        $this->session->set_userdata('pa_by_custom_date_date_to_dmy', $date_to_dmy);

      }

    }

    $data["search_text"] = $this->session->userdata('pa_by_custom_date_search_text');
    $data["date_from_dmy"] = $this->session->userdata('pa_by_custom_date_date_from_dmy');
    $data["date_to_dmy"] = $this->session->userdata('pa_by_custom_date_date_to_dmy');


    if(!$data["date_from_dmy"]) {
      $data["date_from_dmy"] = date('Y-m-d H:i:s', time());
    }
    if(!$data["date_to_dmy"]) {
      $data["date_to_dmy"] = date('Y-m-d H:i:s', time());
    }

//todo
    $data['ts_from'] = $data["date_from_dmy"] ? strtotime($data["date_from_dmy"]) : 0;
    $data['ts_to'] = $data["date_to_dmy"] ? strtotime($data["date_to_dmy"]) : 0;




    $page = 1;


    $uris = array('admin','part_analysis', 'custom_date',$analysis_type, 'page');
    $items_per_page =  get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('pa_by_custom_date_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('pa_by_custom_dates_sort_order', $get['sort_order']);
    }

    if($analysis_type != $last_analysis_type) {
      //clear sort columns
      $this->session->set_userdata('pa_by_custom_date_sort_col', '');
      $this->session->set_userdata('pa_by_custom_date_sort_order', 'asc');
    }

    $sort_col = $this->session->userdata('pa_by_custom_date_sort_col');
    if(!$sort_col) {
      $sort_col = "master_part_number";
      if($analysis_type == 'by_primary_group' || $analysis_type == 'by_secondary_group') {
        $sort_col = "part_groups.name";
      }


      $this->session->set_userdata('pa_by_custom_date_sort_col', $sort_col);
    }

    $sort_order = $this->session->userdata('pa_by_custom_date_sort_order');




    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;

    $skip_excludes = true;
    $grouped_column = $analysis_type == "by_master_part" ? "parts.master_part_number" : "part_groups.name";

    $close_ts_values = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE, $data['ts_from'], $data['ts_to']);

    $sort_col_no_alias = $data['sort_col'];

    $by_primary_group = false;
    $by_secondary_group = false;

    if($analysis_type == 'by_primary_group') {
      $by_primary_group = true;
    }
    if($analysis_type == 'by_secondary_group') {
      $by_secondary_group = true;
    }

    $data['records']  = $this->items->list_part_analysis($offset*$items_per_page, $items_per_page, $sort_col_no_alias, $data['sort_order'], $data["search_text"], $close_ts_values['from_closed_ts_this'], $close_ts_values['to_closed_ts_this'], $skip_excludes, $grouped_column, $by_primary_group, $by_secondary_group);

    foreach ($data['records'] as $record) {
      $this->_update_warranty_timeframe_for_custom_date ($record, $analysis_type, Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE, $close_ts_values['from_closed_ts_this'], $close_ts_values['to_closed_ts_this'], $skip_excludes);

    }


    $total_rows = $this->items->count_part_analysis($data["search_text"], $close_ts_values['from_closed_ts_this'], $close_ts_values['to_closed_ts_this'], $skip_excludes, $grouped_column, $by_primary_group, $by_secondary_group);


    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;
    $data['total_rows'] = $total_rows;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;

    $data['show_prev'] = false;


    //$data['script_block'] = $this->load->view('admin/part_analysis/script', array(), true);

    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['page_url'] = 'admin/part_analysis/by_custom_date/';
    $data['export_url'] = site_url('admin/part_analysis/export_by_custom_date/'.$analysis_type.'/'.$data['ts_from'].'/'.$data['ts_to']);

    $data['search_block'] = $this->load->view('admin/part_analysis/search_block_by_custom_date', $data, true);
    $data['page'] = $this->load->view('admin/part_analysis/list_part_analysis', $data, true);
    $this->_load($data);

  }

  function list_part_analysis_parts($arg_type="", $arg_value="", $time_period="", $ts_from=0, $ts_to=0, $service_type='all') {
    $this->load->model('users');


    $data =get_page_data();
    $data['selected_mi'] = 'part_analysis';


    if(!$arg_type || !$arg_value) {
      set_flash_message('inputs - master part number or group name missing!');
      redirect('admin/part_analysis/index');
    }

    $arg_value = safe_rawurldecode($arg_value);
    $data['arg_type'] = $arg_type;
    $data['arg_value'] = $arg_value;
    $data['time_period'] = $time_period;
    $data['ts_from'] = $ts_from;
    $data['ts_to'] = $ts_to;
    $data['service_type'] = safe_rawurldecode($service_type);




    if(!$data['time_period']) {
      $data['time_period'] = Part_analysis_summary:: TIME_PERIOD_ALL_TIME;
    }

    $data['sort_col'] = 'part_number';
    $data['sort_order'] = 'asc';

    $page = 1;


    $uris = array( 'admin', 'part_analysis', 'list_part_analysis_parts', $arg_type, $arg_value, $time_period,$ts_from, $ts_to, $service_type, 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(10);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }


    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata("part_analysis_parts_$arg_type-sort_col", $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata("part_analysis_parts_$arg_type-sort_order", $get['sort_order']);
    }


    $sort_col = $this->session->userdata("part_analysis_parts_$arg_type-sort_col");
    $sort_order = $this->session->userdata("part_analysis_parts_$arg_type-sort_order");

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }



    $offset = $page - 1;

    $close_ts_values = part_analysis_get_close_ts_values($data['time_period'], $ts_from, $ts_to);
    $master_part_number = "";
    $primary_group_name = "";
    $secondary_group_name = "";

    if($arg_type == 'master_part_number') {
      $master_part_number = $arg_value;
    }
    elseif($arg_type == 'primary_group_name') {
      $primary_group_name = $arg_value;
    }
    elseif($arg_type == 'secondary_group_name') {
      $secondary_group_name = $arg_value;
    }


    $skip_excludes = true;

    if($data['service_type'] == 'all') {
      $data['service_type'] ="";
    }



    $data['records'] = $this->items->list_part_analysis_for_parts($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $close_ts_values['from_closed_ts_this'], $close_ts_values['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_name,  $secondary_group_name, $data['service_type']);


  foreach ($data['records'] as $record) {
    $record->engineer_full_name = "";
    $record->engineer2_full_name = "";
    if($record->engineer_id) {
      $record->engineer_full_name = $this->users->get_full_name($record->engineer_id);
    }
    if($record->engineer2_id) {
      $record->engineer2_full_name = $this->users->get_full_name($record->engineer2_id);
    }

  }

  $data['total_rows'] = $this->items->count_part_analysis_for_parts($close_ts_values['from_closed_ts_this'], $close_ts_values['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_name,  $secondary_group_name, $data['service_type']  );


  $pagination_link_db = site_url().implode('/', $uris) . "/";

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['current_page'] = $page;
  $data['items_per_page'] = $items_per_page;


  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;



  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
  $data['page'] = $this->load->view('admin/part_analysis/list_part_analysis_parts', $data, true);

  $this->_load($data);

}

function export_by_time_period($analysis_type, $time_period) {
  if(!$analysis_type || !$time_period) {
    set_flash_message('inputs - analysis type or time period missing!');
    redirect('admin/part_analysis/index');
  }

  $search_text = $this->session->userdata('pa_by_time_period_search_text');
  $sort_col = $this->session->userdata('pa_by_time_periodsort_col');
  $sort_order = $this->session->userdata('pa_by_time_period_sort_order');

  if(!$sort_col) {
    $sort_col =  "master_part_number";
    if( $analysis_type == 'by_primary_group' || $analysis_type == 'by_secondary_group') {
      $sort_col = "part_group_name";
    }
  }

  if(!$sort_order) {
    $sort_order = 'asc';
  }

  $by_primary_group = false;
  $by_secondary_group = false;
  if($analysis_type == 'by_primary_group') {
    $by_primary_group = true;
  }
  if($analysis_type == 'by_secondary_group') {
    $by_secondary_group = true;
  }

  $records  = $this->part_analysis_summary->list_records('', '', $sort_col, $sort_order,  $time_period,  $search_text, $by_primary_group, $by_secondary_group);

  $grouped_column_title = $analysis_type == "by_master_part" ? "Master Part Number": "Group Name";

  $col_names = array(
    $grouped_column_title,	 	"Repair",	"BER / U/S", "Outright","New", "Warranty - Accepted | Duration ~ Days",	"Warranty - Rejected | Duration ~ Days",	"Exchange", "Total"
  );

  $rows = array();
  foreach ($records as $record) {

    $row =  array();

    $row[] = $analysis_type == "by_master_part" ? $record->master_part_number: $record->part_group_name;
    $row[] = $record->repair_quantity;
    $row[] = $record->ber_u_s_quantity;
    $row[] = $record->outright_quantity;
    $row[] = $record->new_quantity;
    $row[] = $record->warranty_accepted_quantity . ' | '.$record->warranty_accepted_timeframe;
    $row[] = $record->warranty_rejected_quantity . ' | '.$record->warranty_rejected_timeframe;
    $row[] = $record->exchange_quantity;
    $row[] = $record->total_quantity;


    $rows[] = $row;
  }

  $names = array("part-analysis",$analysis_type, $time_period);

  $file_name = @implode("-", $names).".csv";
  export_records( $file_name, $col_names,$rows);
}

function export_by_custom_date($analysis_type,  $ts_from="0", $ts_to="0") {
  if(!$analysis_type ) {
    set_flash_message('inputs - analysis type or time period missing!');
    redirect('admin/part_analysis/by_custom_date');
  }


  $search_text = $this->session->userdata('pa_by_custom_date_search_text');
  $sort_col = $this->session->userdata('pa_by_custom_date_sort_col');
  $sort_order = $this->session->userdata('pa_by_custom_date_sort_order');

  if(!$sort_col) {
    $sort_col =  "master_part_number";
    if( $analysis_type == 'by_primary_group' || $analysis_type == 'by_secondary_group') {
      $sort_col = "part_groups.name";
    }
  }

  if(!$sort_order) {
    $sort_order = 'asc';
  }



  $skip_excludes = true;
  $grouped_column = $analysis_type == "by_master_part" ? "parts.master_part_number" : "part_groups.name";
  $close_ts_values = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE , $ts_from, $ts_to);

  $by_primary_group = false;
  $by_secondary_group = false;
  if($analysis_type == 'by_primary_group') {
    $by_primary_group = true;
  }
  if($analysis_type == 'by_secondary_group') {
    $by_secondary_group = true;
  }

  $records  = $this->items->list_part_analysis('', '', $sort_col, $sort_order, $search_text, $close_ts_values['from_closed_ts_this'], $close_ts_values['to_closed_ts_this'], $skip_excludes, $grouped_column, $by_primary_group, $by_secondary_group);
  foreach ($records as $record) {
    $this->_update_warranty_timeframe_for_custom_date ($record, $analysis_type, Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE,  $close_ts_values['from_closed_ts_this'], $close_ts_values['to_closed_ts_this'], $skip_excludes);
  }

  if (empty ($records)) {
    set_flash_message('No records found.');
    redirect('admin/part_analysis/by_custom_date');
  }

  $grouped_column_title = $analysis_type == "by_master_part" ? "Master Part Number": "Group Name";

  $col_names = array(
    $grouped_column_title,	 	"Repair",	"BER / U/S", "Outright","New", "Warranty - Accepted | Duration ~ Days",	"Warranty - Rejected | Duration ~ Days",	"Exchange", "Total"
  );
  $rows = array();
  foreach ($records as $record) {

    $row =  array();

    $row[] = $analysis_type == "by_master_part" ? $record->master_part_number: $record->part_group_name;
    $row[] = $record->repair_quantity;
    $row[] = $record->ber_u_s_quantity;
    $row[] = $record->outright_quantity;
    $row[] = $record->new_quantity;
    $row[] = $record->warranty_accepted_quantity . ' | '.$record->warranty_accepted_timeframe;
    $row[] = $record->warranty_rejected_quantity . ' | '.$record->warranty_rejected_timeframe;
    $row[] = $record->exchange_quantity;
    $row[] = $record->total_quantity;


    $rows[] = $row;
  }

  $names = array("part-analysis",$analysis_type, "by_custom_date");

  $file_name = @implode("-", $names).".csv";
  export_records( $file_name, $col_names,$rows);
}

function _update_warranty_timeframe_for_custom_date ($record, $analysis_type, $time_period, $from_closed_ts, $to_closed_ts, $skip_excludes) {
  $master_part_number ='';
  $primary_group_id = '';
  $secondary_group_id = '';
  if($analysis_type == 'by_primary_group') {
    $primary_group_id = $record->part_group_name ? $this->part_groups->get_group_id_by_name($record->part_group_name): null;
  }
  else if($analysis_type == 'by_secondary_group') {
    $secondary_group_id = $record->part_group_name ? $this->part_groups->get_group_id_by_name($record->part_group_name) : null;
  }
  else {
    $master_part_number = $record->master_part_number;
  }

  if($time_period == Part_analysis_summary::TIME_PERIOD_CUSTOM_DATE) {
    $record->warranty_accepted_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Accepted", $from_closed_ts, $to_closed_ts, $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );
    $record->warranty_rejected_timeframe = part_analysis_compute_warranty_timeframe("Warranty - Rejected", $from_closed_ts, $to_closed_ts, $skip_excludes, $master_part_number, $primary_group_id, $secondary_group_id );

  }
  else {
    $warranty_timeframe = null;
    if($master_part_number) {
      $warranty_timeframe = $this->part_analysis_summary->get_by_time_period_id_master_part_number($time_period, $master_part_number);
    }
    else if($primary_group_id) {
      $warranty_timeframe = $this->part_analysis_summary->get_by_time_period_id_primary_group_id($time_period, $primary_group_id);
    }
    else if($secondary_group_id) {
      $warranty_timeframe = $this->part_analysis_summary->get_by_time_period_id_secondary_group_id($time_period, $secondary_group_id);
    }
    $record->warranty_accepted_timeframe =  0;
    $record->warranty_rejected_timeframe = 0;

    if(!is_null($warranty_timeframe)) {
      $record->warranty_accepted_timeframe = $warranty_timeframe->warranty_accepted_timeframe;
      $record->warranty_rejected_timeframe =  $warranty_timeframe->warranty_rejected_timeframe;

    }


  }
  return $record;
}



}
