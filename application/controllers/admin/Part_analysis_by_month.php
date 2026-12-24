<?php
/*
* Created on August 31, 2025
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Part_analysis_by_month extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_admin();

    $this->load->model('items');
    $this->load->model('orders');
    $this->load->model('settings');
    $this->load->model('part_groups');
    $this->load->model('part_analysis_summary');
    $this->load->model('service_type_summary');
    $this->load->model('holidays');
    $this->load->helper('part_analysis');
  }

  public function index($part_group_type_id = Part_groups::TYPE_PRIMARY) {

    $data =get_page_data();
    $data['selected_mi'] = 'part_analysis_by_month';

    $data['part_group_type_id'] = $part_group_type_id;


    $data['current_year'] = intval(date('Y'));
    $data['current_month'] = date('n');

    $data['years'] = array();
    $min_order_year = part_analysis_get_minimum_order_year();

    for ($y =   $data['current_year']; $y >= $min_order_year; $y--) {
      $data['years'][] = $y;
    }

    $data['service_types'] = $this->items->part_analysis_service_types();

    $month_names_assoc = part_analysis_get_month_names_assoc();
    $data['month_names'] = $month_names_assoc['month_names'];
    $data['month_names_full'] = $month_names_assoc['month_names_full'];


    $data['sort_col'] =  "part_group_name";
    $data['sort_order'] = 'asc';

    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('pa_by_month_filter_service_type_'.$part_group_type_id, '');
        $this->session->set_userdata('pa_by_month_filter_year_'.$part_group_type_id, '');
        $this->session->set_userdata('pa_by_month_filter_month_'.$part_group_type_id, '');
      }
      else {
        $filter_service_type = $this->input->post("filter_service_type");
        $this->session->set_userdata('pa_by_month_filter_service_type_'.$part_group_type_id, $filter_service_type);

        $filter_year = $this->input->post("filter_year");
        $this->session->set_userdata('pa_by_month_filter_year_'.$part_group_type_id, $filter_year);

        $filter_month = $this->input->post("filter_month");
        $this->session->set_userdata('pa_by_month_filter_month_'.$part_group_type_id, $filter_month);
      }

    }


    $data["filter_service_type"] = $this->session->userdata('pa_by_month_filter_service_type_'.$part_group_type_id);
    $data["filter_year"] = $this->session->userdata('pa_by_month_filter_year_'.$part_group_type_id);
    $data["filter_month"] = $this->session->userdata('pa_by_month_filter_month_'.$part_group_type_id);




    if(!$data["filter_service_type"]) {
      $data["filter_service_type"] = "Repair";
    }
    if(!$data["filter_year"]) {
      $data["filter_year"] = $data['current_year'];
    }

    $data['is_current_year_report'] =  $data["filter_year"] == $data['current_year'];


    $get = $this->uri->uri_to_assoc(4);



    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('pa_by_month_sort_col_'.$part_group_type_id, $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('pa_by_month_sort_order_'.$part_group_type_id, $get['sort_order']);
    }



    $sort_col = $this->session->userdata('pa_by_month_sort_col_'.$part_group_type_id);
    $sort_order = $this->session->userdata('pa_by_month_sort_order_'.$part_group_type_id);




    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }



    $data['table_block'] = "";
    $data['ts_from'] = 0;
    $data['ts_to'] = 0;

    $current_holidays = array();

    if($data['filter_month']) {

      $data['ts_from'] = strtotime($data["filter_year"]."-".$data['filter_month']."-01");
      $data['ts_to'] = strtotime(date('Y-m-t', $data['ts_from']));

      $current_holidays = $this->holidays->get_by_year_month($data['filter_year'], $data['filter_month']);



      $records_assoc = part_analysis_get_part_group_name_weekly_records_assoc ($data["filter_service_type"], $data["filter_year"], $data['filter_month'], $data['sort_order'], $data['part_group_type_id']);

      $data['records'] = array_values($records_assoc);
      $data['table_block'] = $this->load->view('admin/part_analysis_by_month/weeks_block', $data, true);

    }
    else  {
      $data['records'] = $this->service_type_summary->list_records($data['sort_order'], $data["filter_service_type"], $data["filter_year"], $data['part_group_type_id']);

      $data['ts_from'] = strtotime($data["filter_year"]."-01-01");
      $data['ts_to'] = strtotime($data["filter_year"]."-12-31");


      $is_current_year_report =  $data["filter_year"] == $data['current_year'];
      $data['part_group_name_weekly_records_assoc'] =  array();
      if($is_current_year_report) {
        //debug
      //  $data['current_month'] = 6;
        $data['part_group_name_weekly_records_assoc'] = part_analysis_get_part_group_name_weekly_records_assoc ($data["filter_service_type"], $data["filter_year"], $data['current_month'], $data['sort_order']);
      }

      $data['has_current_month_records'] = !empty($data['part_group_name_weekly_records_assoc']);

      $data['table_block'] =   $this->load->view('admin/part_analysis_by_month/months_block', $data, true);

    }


    $data['last_update_ts'] = $this->settings->get_value(Settings::PART_ANALYSIS_BY_MONTH_LAST_UPDATE_TS);
    $data['vendor_js_files'] = array('jquery-ui-1.14.2/jquery-ui.min', 'multidatespicker/jquery-ui.multidatespicker');
    $data['vendor_css_files'] = array('jquery-ui-1.14.2/jquery-ui.min', 'multidatespicker/jquery-ui.multidatespicker');

    //Month is 0-indexed in JavaScript
    $data['script_block'] = $this->load->view('admin/part_analysis_by_month/script', array('current_holidays' =>$current_holidays, 'js_year' => $data['filter_year'], 'js_month' => intval($data['filter_month']) - 1), true);

    $data['calendar_modal'] = $this->load->view('admin/part_analysis_by_month/calendar_modal', $data, true);
    $data['filter_block'] = $this->load->view('admin/part_analysis_by_month/filter_block', $data, true);
    $data['page'] = $this->load->view('admin/part_analysis_by_month/main', $data, true);
    $this->_load($data);

  }
  function weekly_ai_summary($part_group_type_id = Part_groups:: TYPE_PRIMARY) {
    $this->load->model('service_type_ai_analysis');
    $data =get_page_data();
		$data['selected_mi'] = 'part_analysis_by_month';

		$data['sort_col'] = 'created';
		$data['sort_order'] = 'desc';

    $data['part_group_type_id'] = $part_group_type_id;

		$page = 1;

		$uris = array( 'admin','part_analysis_by_month', 'weekly_ai_summary',$part_group_type_id, 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(5);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('pa_weekly_ai_summary_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('pa_weekly_ai_summary_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('pa_weekly_ai_summary_sort_col');
		$sort_order = $this->session->userdata('pa_weekly_ai_summary_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}


	  $offset = $page - 1;

		$data['records'] = $this->service_type_ai_analysis->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $part_group_type_id);

		$total_rows = $this->service_type_ai_analysis->count_records($part_group_type_id);

		$pagination_link_db = site_url().implode('/', $uris) . "/";

		$data['from_record'] = $offset*$items_per_page + 1;
		$data['to_record'] = $data['from_record'] + count($data['records']) -1;


		$data['current_page'] = $page;
		$data['items_per_page'] = $items_per_page;
		$data['total_rows'] = $total_rows;

		$data['num_display_entries'] = 3;
		$data['pagination_link_db'] = $pagination_link_db;





		$data['pagination_block'] = $this->load->view('pagination_block', $data, true);



		$data['script_block'] = $this->load->view('admin/part_analysis_by_month/weekly_ai_summary/script', array(), true);
		$data['page'] = $this->load->view('admin/part_analysis_by_month/weekly_ai_summary/list_weekly_ai_summary', $data, true);


		$this->_load($data);

  }

  function export($part_group_type_id = Part_groups:: TYPE_PRIMARY) {
    $filter_service_type = $this->session->userdata('pa_by_month_filter_service_type_'.$part_group_type_id);
    $filter_year = $this->session->userdata('pa_by_month_filter_year_'.$part_group_type_id);
    $filter_month = $this->session->userdata('pa_by_month_filter_month_'.$part_group_type_id);

    $current_year = intval(date('Y'));
    $current_month = date('n');


    if( !$filter_service_type) {
      $filter_service_type = "Repair";
    }
    if( !$filter_year) {
       $filter_year =$current_year;
    }



    $sort_col = $this->session->userdata('pa_by_month_sort_col_'.$part_group_type_id);
    $sort_order = $this->session->userdata('pa_by_month_sort_order_'.$part_group_type_id);


    if(!$sort_col) {
      $sort_col = "part_group_name";
    }

    if(!$sort_order) {
      $sort_order = 'asc';
    }


    $ret = part_analysis_export_analysis_by_month($filter_service_type, $filter_year, $filter_month, $sort_order, $part_group_type_id);

    $part_group_type = $part_group_type_id == Part_groups:: TYPE_PRIMARY ? "primary" : "secondary";
    $names = array("part-analysis-by-month-".$part_group_type,$filter_year);
    if($ret['month_name']) {
      $names[] = $ret['month_name'];
    }

    $file_name = @implode("-", $names).".csv";
    export_records( $file_name,  $ret['col_names'], $ret['rows']);
  }





}
