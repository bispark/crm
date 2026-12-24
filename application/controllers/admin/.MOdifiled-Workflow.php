<?php
/*
* Created on Feburary 16, 2025
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Workflow extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_logged_in();
    $this->load->model('users');
    $this->load->model('settings');
    $this->load->model('orders');
    $this->load->model('items');
    $this->load->model('availabilities');
    $this->load->model('fixably_notes');
    $this->load->model('spares_shipments');
    $this->load->model('inprogress_engineer12_time_slots');
    $this->load->helper('engineering');
    $this->load->helper('workflow');
  }
  public function index ($job_location = Orders::JOB_LOCATION_NONE, $crm_engineer_id="none") {
    return $this->jobs_open($job_location, $crm_engineer_id);
  }
  public function engineer_jobs_open($crm_engineer_id="none") {
    $this->jobs_open(Orders::JOB_LOCATION_NONE, $crm_engineer_id);
  }

  public function jobs_open($job_location = Orders::JOB_LOCATION_NONE, $crm_engineer_id="none") {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-workflow-jobs-open';

    $data['view_complete_dashboard'] = false;
    $data['view_engineer_specific_jobs'] = false;

    if($crm_engineer_id != "none" ) {
      if(!get_is_admin() && get_is_non_engineer() ) {
          $crm_engineer_id =  "none";
      }
      else if (get_is_engineer() || get_is_senior_engineer()) {
        $crm_engineer_id = get_user_id();
      }
    }
    $data['crm_engineer_id'] = $crm_engineer_id;

    if(get_is_admin() ) {

      if($crm_engineer_id != 'none') {
        $data['view_engineer_specific_jobs'] = true;
      }
      else {
        $data['view_complete_dashboard'] = true;
      }

    }
    else if(get_is_non_engineer() ) {
        $data['view_complete_dashboard'] = true;
    }

    else if(get_is_engineer() && $crm_engineer_id != 'none') {
        $data['view_engineer_specific_jobs'] = true;
    }
    else if(get_is_senior_engineer()) {
      if($crm_engineer_id != 'none') {
        $data['view_engineer_specific_jobs'] = true;
      }
      else {
        $data['view_complete_dashboard'] = true;
      }

    }


/*
    if(!get_is_admin() ) {
      $crm_engineer_id = "none";
    }
    $crm_user_role = $crm_engineer_id == "none" ? get_role() : $this->users->get_role($crm_engineer_id);
    if( $crm_user_role != Users::ENGINEER_ROLE) {
      $crm_engineer_id = "none";
    }
    $data['crm_engineer_id'] = $crm_engineer_id;
    if(get_is_engineer() ||  ($data['crm_engineer_id'] != "none")) {
         $job_location = Orders::JOB_LOCATION_NONE;
    }
*/
   if($data['view_engineer_specific_jobs'] ) {
      $job_location = Orders::JOB_LOCATION_NONE;
   }


    $data['job_location'] = $job_location;
    $data['is_upstairs'] = $job_location == Orders::JOB_LOCATION_UPSTAIRS;
    $data['is_downstairs'] = $job_location == Orders::JOB_LOCATION_DOWNSTAIRS;
    $data['is_upstairs_or_downstairs'] = $data['is_upstairs'] || $data['is_downstairs'];
    $data['is_summary_block_collpased'] = false;
    $data['is_engineers_list_block_collapsed'] = true;



    //if($data['view_engineer_specific_jobs'] ) {
    //  $data['is_upstairs_or_downstairs'] = true;
    //  $data['is_summary_block_collpased'] = true;

    //}



    //logi("====== jobs_open called");
    $is_summary_block_collpased = workflow_get_is_summary_block_collpased();
    if($is_summary_block_collpased && $is_summary_block_collpased  == VALUE_YES) {
      $data['is_summary_block_collpased'] = true;
    }

    $is_engineers_list_block_collapsed = workflow_get_is_engineers_list_block_collapsed();
    if($is_engineers_list_block_collapsed && $is_engineers_list_block_collapsed  == VALUE_NO) {
      $data['is_engineers_list_block_collapsed'] = false;
    }



    $data['last_all_open_orders_refresh_ts'] = $this->settings->get_value(Settings::REFRESH_ALL_OPEN_ORDERS_TS);


    $now_ts =  time();


    $ts_from = strtotime("today", $now_ts);
    $ts_to   = strtotime("tomorrow", $ts_from) - 1;

    $data =  $this->_get_open_orders_by_status ($data);
    if($data['view_complete_dashboard']) {
      $data = engineering_get_status_stats($data);
    }


    $data['idle_engineers'] = array();
    $data['count_repairs_received_today'] = 0;
    $data['count_pending_repairs_received_today'] = 0;
    $data['count_warranties_received_today'] = 0;
    $data['count_pending_warranties_received_today'] = 0;
    $engineer_roles_available_today = array();

    if($data['view_complete_dashboard']) {
      $assoc = $this->_get_engineers_having_no_job_assigned_and_roles_available();
      $data['idle_engineers'] = $assoc['idle_engineers'];
      $engineer_roles_available_today = $assoc['engineer_roles_available_today'];

      $has_warranty_reference = false;
      $only_open_orders = false;
      $data['count_repairs_received_today'] = $this->orders->count_by_warranty_reference($ts_from, $ts_to, $has_warranty_reference, $only_open_orders);
      $only_open_orders = true;
      $data['count_pending_repairs_received_today'] = $this->orders->count_by_warranty_reference($ts_from, $ts_to, $has_warranty_reference, $only_open_orders);


      $has_warranty_reference = true;
      $only_open_orders = false;
      $data['count_warranties_received_today'] = $this->orders->count_by_warranty_reference($ts_from, $ts_to, $has_warranty_reference, $only_open_orders);
      $only_open_orders = true;
      $data['count_pending_warranties_received_today'] = $this->orders->count_by_warranty_reference($ts_from, $ts_to, $has_warranty_reference, $only_open_orders);

      $data['count_orders_received_today'] = $data['count_repairs_received_today'] + $data['count_warranties_received_today'];
      $data['count_completed_orders_today'] = $this->orders->count_completed_orders($ts_from, $ts_to);
    }



    $data['jobs_table_block_top'] = $this->load->view('admin/workflow/jobs_table_block', array_merge(array('block_name' => 'top'), $data), true);
    $data['jobs_table_block_bottom'] = $this->load->view('admin/workflow/jobs_table_block', array_merge(array('block_name' => 'bottom'), $data), true);

    $data['jobs_received_stats_block'] = "";
    $data['jobs_pending_stats_block'] = "";
    $data['top_status_stats_block'] = "";
    $data['status_stats_block'] = "";
    $data['engineers_idle_block'] = "";



    if($data['view_complete_dashboard']) {
      $data['jobs_received_stats_block'] =  $this->load->view('admin/workflow/jobs_received_stats_block', $data, true);
      $data['jobs_pending_stats_block'] =  $this->load->view('admin/workflow/jobs_pending_stats_block', $data, true);
      $data['status_stats_block'] =  $this->load->view('admin/engineering/status_stats_block', $data, true);
      $data['engineers_idle_block'] =  $this->load->view('admin/workflow/engineers_idle_block', $data, true);

      $data['top_status_stats_block'] =  $this->load->view('admin/workflow/top_status_stats_block', $data, true);


    }

    $data['engineers'] = array();
    $data['engineers_list_block'] = "";
    if(get_is_admin()) {
      $data['engineers'] = $this->_get_engineers_list($ts_from, $ts_to, $engineer_roles_available_today);
      $data['engineers_list_block'] = $this->load->view('admin/workflow/engineers_list_block', $data, true);
    }




    $data['jobs_open_block'] =  $this->load->view('admin/workflow/jobs_open_block', $data, true);

    $script_block_1 =$this->load->view('admin/engineering/script', array(), true);
    $script_block_2 = $this->load->view('admin/workflow/script', array(), true);
    $script_block_3 = $this->load->view('followup_request/script', array(), true);


    $data['script_block'] = $script_block_1 ." ".$script_block_2 ." ".$script_block_3;



    $data['page'] = $this->load->view('admin/workflow/dashboard', $data, true);
    $this->_load($data);
  }

  function engineer_incomplete_jobs($engineer_id="") {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-workflow-jobs-open';
    $data['sort_col'] = 'orders.created';
    $data['sort_order'] = 'asc';

    $data['user'] = $engineer_id ? $this->users->get_by_pk($engineer_id, array('id', 'first_name', 'last_name')) : null;
    if(is_null($data['user'])) {
      set_flash_message('No such engineer record found.', true);
      redirect('admin/workflow/jobs_open');
    }

    $uris = array('admin',  'workflow', 'engineer_incomplete_jobs',$engineer_id, 'page');

    $get = $this->uri->uri_to_assoc(5);




    $sort_col_key = 'workflow_engineer_incomplete_jobs_sort_col';
    $sort_order_key = 'workflow_engineer_incomplete_jobs_sort_order';

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata($sort_col_key, $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata($sort_order_key, $get['sort_order']);
    }


    $sort_col = $this->session->userdata($sort_col_key);
    $sort_order = $this->session->userdata($sort_order_key);
    if($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if($sort_order) {
      $data['sort_order'] = $sort_order;
    }
    $engineer_ids = array($engineer_id);
    $ts_from = 0;
    $ts_to = time();
    $status_names = array();
    $data['records'] = $this->orders->list_incomplete_orders_with_details($ts_from, $ts_to,  $sort_col, $sort_order, $status_names, $engineer_ids);


    $data['page'] = $this->load->view('admin/workflow/engineer_incomplete_job_list', $data, true);
    $this->_load($data);
  }



  function engineers_available ($ts="") {
    check_admin();

    $data =get_page_data();
    $data['selected_mi'] = 'admin-workflow-engineers-available';

    $data['ts'] = $ts ? $ts : time();

    $data['month_records'] = array();
    $data['month'] =   date('m', $data['ts']);

    $data['month_name']  = date('F', $data['ts']);
    $data['year']  = date('Y', $data['ts']);
    $data['n_days'] = cal_days_in_month(CAL_GREGORIAN, $data['month'], 	$data['year']);

    $data['next_year_ts'] = strtotime( ($data['year']+1). "-01-01");
    $data['prev_year_ts'] = strtotime( ($data['year']-1). "-01-01");

    $month_n = date('n', $data['ts']);
    $data['next_month_ts'] = strtotime('first day of +1 month', $data['ts']);
    $data['prev_month_ts'] = strtotime('first day of -1 month', $data['ts']);
    $data['max_engineer_availability_count'] = 0;

    for ($d = 1; $d <= $data['n_days']; $d++) {
      $o = new StdClass;
      $o->d = $d;
      $o->d_date = $data['year']."-".$data['month'] ."-".str_pad($d, 2, "0", STR_PAD_LEFT);
      $o->is_today =  $o->d_date == date('Y-m-d');
      $o->default_date_ts = strtotime($o->d_date);
      $o->week_day = date('w', $o->default_date_ts);
      $o->is_holiday =  $o->week_day == 0|| $o->week_day == 6;
      $exclude_emails = array($this->config->item('pseudo_mailchimp_account_email'));
      $records = $this->users->list_engineer_roles_available($o->d_date, 0, 1000, 'defined_availability_hours', 'desc', $exclude_emails);
      $o->total_availability_hours = 0;
      $o->engineer_records = array();

      foreach ($records as $record) {
   			/*if($o->week_day == 0 || $o->week_day == 6) {
   				$record->default_availability_hours = 0;
   			}*/

        if(get_is_weekend_or_off_day($record->availability_days, $o->default_date_ts)) {
  				$record->default_availability_hours = 0;
  			}

   			$record->availability_hours = $record->defined_availability_hours ? $record->defined_availability_hours : $record->default_availability_hours;

   			$o->total_availability_hours += $record->availability_hours;
   			if($record->availability_hours > 0) {
   				$o->engineer_records[] = $record;
   			}

   		}
      $n = count($o->engineer_records);
      if($n >  $data['max_engineer_availability_count']) {
          $data['max_engineer_availability_count'] =  $n;
      }



      $data['month_records']["$d"] = $o;

    }




    $data['css_files'] = array('calendar');
    $data['calendar_block'] = $this->load->view('admin/workflow/calendar_block', $data, true);
    $data['page'] = $this->load->view('admin/workflow/engineers_available', $data, true);
    $this->_load($data);

  }


  function next_job_recommendations() {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-workflow-list-next-job-recommendations';
    $data['sort_col'] = 'first_name';
    $data['sort_order'] = 'asc';



    $uris = array('admin',  'workflow', 'next_job_recommendations', 'page');

    $get = $this->uri->uri_to_assoc(4);




    $sort_col_key = 'workflow_next_job_recommendations_sort_col';
    $sort_order_key = 'workflow_next_job_recommendations_sort_order';

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata($sort_col_key, $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata($sort_order_key, $get['sort_order']);
    }


    $sort_col = $this->session->userdata($sort_col_key);
    $sort_order = $this->session->userdata($sort_order_key);
    if($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if($sort_order) {
      $data['sort_order'] = $sort_order;
    }




    $unassigned_orders = workflow_get_unassiged_orders_and_priority_score();

    usort($unassigned_orders, function($a, $b) {

        if ($a->priority_score == $b->priority_score) {
          return 0;
        }
        return  $a->priority_score < $b->priority_score ? 1 : -1;
    });



    $data['engineers'] = $this->users->list_engineers($data['sort_col'], $data['sort_order']);

    foreach ($data['engineers'] as $engineer) {
      $engineer->current_order_ids = $this->orders->list_engineer_current_order_ids($engineer->id);
      $engineer->next_order = workflow_get_recommended_next_job($engineer->id, $unassigned_orders);
    }


    //var_dump($engineers);
    //exit();
    $data['page'] = $this->load->view('admin/workflow/recommended_next_job/next_job_recommendations', $data, true);
    $this->_load($data);
  }



  function _get_open_orders_by_status ($data) {
    $data['sort_col'] = 'orders.created';
    $data['sort_order'] = 'desc';
    if($data['job_location'] != Orders:: JOB_LOCATION_NONE) {
      $data['sort_order'] = 'asc'; //oldest first
    }

    if($data['view_engineer_specific_jobs']) {
      $data["sort_col"] = 'inside_ts';
      $data['sort_order'] = 'asc';
    }



    if ($this->input->server('REQUEST_METHOD') === 'POST') {
        $form_name = $this->input->post("form_name");
        if($form_name == 'job_location_filter_form') {
          $filter_job_location_id = $this->input->post("filter_job_location_id");
          $this->session->set_userdata('workflow_filter_job_location_id', $filter_job_location_id);
        }

        else if($form_name == 'technician_filter_form') {
          $filter_technician_id = $this->input->post("filter_technician_id");
          $this->session->set_userdata('workflow_filter_technician_id', $filter_technician_id);
        }
        else if($form_name == 'status_filter_form') {
          $filter_job_status = $this->input->post("filter_job_status");
          $this->session->set_userdata('workflow_filter_job_status', $filter_job_status);
        }

        else if($form_name == 'part_search_form') {

          if($this->input->post("clear")) {
            $this->session->set_userdata('workflow_search_part', "");
          }
          else {
            $search_part = $this->input->post("search_part");
            $this->session->set_userdata('workflow_search_part', $search_part);
          }

        }


    }

    $data["filter_job_status"] = $this->session->userdata('workflow_filter_job_status');
    $data["filter_technician_id"] = $this->session->userdata('workflow_filter_technician_id');
    $data["filter_job_location_id"] = $this->session->userdata('workflow_filter_job_location_id');
    $data["search_part"] = $this->session->userdata('workflow_search_part');

    if($data['crm_engineer_id'] != 'none') {
      $data["filter_technician_id"] = $data['crm_engineer_id'];
    }
    /*
    if($data['crm_engineer_id'] && ($data['crm_engineer_id'] != "none")) {
      $data["filter_technician_id"] = $data['crm_engineer_id'];
    }*/




		$page = 1;

		$uris = array('admin',  'workflow', 'jobs_open', $data['job_location'], $data['crm_engineer_id'], 'page');
		$items_per_page =  get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(6);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

    $sort_col_key = 'workflow_order_sort_col-'.$data['job_location'].'-'.$data['crm_engineer_id'];
    $sort_order_key = 'workflow_order_sort_order-'.$data['job_location'].'-'.$data['crm_engineer_id'];

		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata($sort_col_key, $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata($sort_order_key, $get['sort_order']);
		}


		$sort_col = $this->session->userdata($sort_col_key);
		$sort_order = $this->session->userdata($sort_order_key);


		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}




	 $offset = $page - 1;
   $data['technician_assoc'] = get_technician_assoc();
   $data['status_names'] = get_order_status_names();
   $data['job_location_assoc'] =array(
     Orders::JOB_LOCATION_UPSTAIRS => 'Upstairs',
     Orders::JOB_LOCATION_DOWNSTAIRS => 'Downstairs'
 );


   $filtered_job_location_id = "";
   if($data["filter_job_location_id"]) {
     $filtered_job_location_id = $data["filter_job_location_id"];
   }


   $filtered_engineer_ids = array (); //array_keys($data['technician_assoc']);
   if($data["filter_technician_id"]) {
     $filtered_engineer_ids = array($data["filter_technician_id"]);
   }

   $filtered_status_names = $data['status_names'];
  /* if($data["filter_job_status"] && ($data['crm_engineer_id'] == "none")) {
     $filtered_status_names = array($data["filter_job_status"]);
   }*/

   if($data["filter_job_status"] && $data['view_complete_dashboard']) {
      $filtered_status_names = array($data["filter_job_status"]);
    }

   $customer_id = "";
   $job_location = "";

   if($data['job_location'] != Orders:: JOB_LOCATION_NONE) {
     $job_location = $data['job_location'];
     $filtered_status_names = array('In progress', 'In Progress', 'DAEC07 In Progress');
     $filtered_engineer_ids = array();
   }

   //$applied_job_location_filter = $job_location;
   if(!$job_location && get_is_non_engineer() && ($data['crm_engineer_id'] == 'none')) {
    $applied_job_location_filter = $filtered_job_location_id;
 }

  //if(!$job_location && $data['view_complete_dashboard']) {
  //  $applied_job_location_filter = $filtered_job_location_id;
//  }







   $priority_part_number_pattern = "priority";
   $order_ids_with_priority_parts = $this->items->list_open_order_ids_with_part_number_pattern('', '', $priority_part_number_pattern, $filtered_status_names, $filtered_engineer_ids, $customer_id, $applied_job_location_filter);


   $order_ids_with_searched_parts = array();

   if($data['search_part']) {
     $part_number_pattern = $data['search_part'];
     $exact_part = '';
     $order_ids_with_searched_parts = $this->items->list_open_order_ids_with_part_number_pattern('', '', $part_number_pattern , $filtered_status_names, $filtered_engineer_ids, $customer_id, $applied_job_location_filter, $exact_part);

   }

   $required_sort_col = ($data['sort_col'] == 'priority_score') ? '' : $data['sort_col'];

   $records = $this->orders->list_open_orders_by_status($offset*$items_per_page, $items_per_page, $required_sort_col, $data['sort_order'], $filtered_status_names, $filtered_engineer_ids, $customer_id, $applied_job_location_filter, $order_ids_with_searched_parts);



   $bottom_records = array();
   $top_records = array();

   foreach ($records as $record) {
     $record->priority_score = workflow_get_priority_score($record);

     $record->has_priority_part = false;
     if(in_array($record->id, $order_ids_with_priority_parts)) {
       $record->has_priority_part = true;
       $top_records[] = $record;
     }
     else {
       $bottom_records[] = $record;
     }
     $record = get_open_jobs_particulars_updated($record);

     $record->is_awaiting_parts = false;
     $record->in_spares_shipment = false;
     if($record->status_name == 'Awaiting Parts') {
       $record->is_awaiting_parts = true;
       if($this->spares_shipments->get_is_order_id_exists($record->id)) {
         $record->in_spares_shipment = true;
       }

     }

     $record->notes = $this->fixably_notes->list_notes_for_order($record->id, array(), 1);
     $record->diagnosis_note_count = $this->fixably_notes->count_order_notes_by_type($record->id, 'diagnosis');


     if($record->job_location == Orders::JOB_LOCATION_NONE && strtolower($record->status_name) == "in progress" ) {
       if(!empty($record->part_numbers)) {
         $job_location = $this->orders->get_job_location_by_part_numbers($record->part_numbers, $this->config->item("order_item_exclude_patterns"));

         if($job_location  != Orders::JOB_LOCATION_NONE) {
           $this->orders->update($record->id, array('job_location' => $job_location ));
           $record->job_location = $job_location;

         }
       }
     }
   }



   $data['records'] = array_merge($top_records, $bottom_records);

   if($data['sort_col'] == 'priority_score') {
     $is_field_type_string = false;
     usort($data['records'], array(new MySorter($data['sort_col'], $data['sort_order'], $is_field_type_string), 'compare'));
   }




   $total_rows = $this->orders->count_open_orders_by_status($filtered_status_names,  $customer_id, $applied_job_location_filter, $order_ids_with_searched_parts);

   $pagination_link_db = site_url().implode('/', $uris) . "/";

   $data['from_record'] = $offset*$items_per_page + 1;
   $data['to_record'] = $data['from_record'] + count($data['records']) -1;


   $data['current_page'] = $page;
   $data['items_per_page'] = $items_per_page;
   $data['total_rows'] = $total_rows;

   $data['num_display_entries'] = 3;
   $data['pagination_link_db'] = $pagination_link_db;

   $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

   return $data;
  }
  function _get_engineers_list($ts_from, $ts_to, $engineer_roles_available_today) {
    $available_engineer_ids = array_column($engineer_roles_available_today, 'engineer_id');

    $engineers = $this->users->list_engineers();
    //var_dump($engineers);
  //  exit();
    foreach ($engineers as $engineer) {
      $engineer->n_jobs_in_queue = $this->orders->count_engineer_incomplete_order_ids($engineer->id);
      $engineer->n_jobs_completed_today = $this->orders->count_order_ids_engineer_completed($engineer->id, $ts_from, $ts_to);
      $engineer->is_available = true;
      if(!in_array($engineer->id, $available_engineer_ids)) {
        $engineer->is_available = false;
      }
    }
    return $engineers;
  }

  function _get_engineers_having_no_job_assigned_and_roles_available () {
    $today_ymd = date('Y-m-d');
    $inprogress_engineer_ids =  $this->orders->list_engineer_ids_having_jobs_not_ended();
    $inprogress_engineer2_ids =  $this->orders->list_engineer2_ids_having_jobs_not_ended();


    $exclude_emails = array($this->config->item('pseudo_mailchimp_account_email'));
    $engineer_roles_available_today = $this->users->list_engineer_roles_available($today_ymd, 0, 1000, 'defined_availability_hours', 'desc', $exclude_emails);
    $idle_engineers = array();
    foreach ($engineer_roles_available_today as $record) {

      if(in_array($record->engineer_id, $inprogress_engineer_ids)) {

        continue;
      }
      if(in_array($record->engineer_id, $inprogress_engineer2_ids)) {
        //if($record->engineer_id == 18) {
        //  var_dump("++++");
        //  exit();
        //}
        continue;
      }

      $availability = $this->availabilities->get_by_user_id_date($record->engineer_id, $today_ymd);
      if(!is_null($availability)) {
        if($availability->status_id == Availabilities::HOLIDAY_AM && !is_7_30_12_hour_london()) {
          continue;
        }
        if($availability->status_id == Availabilities::HOLIDAY_PM && !is_12_16_hour_london()) {
          continue;
        }

      }


      $hrs = engineering_get_availability_hours($record->engineer_id, $today_ymd);


      if($hrs <= 0) {
        continue;
      }


      /*
      $idle_since = $this->_get_idle_since($record->engineer_id);
      if($idle_since) {
        $idle_since = $this->_get_duration_formatted($idle_since);
        $idle_engineers[] = array ("name" => ucwords_null($record->first_name. " ".mb_substr($record->last_name, 0, 1)),  "since" => $idle_since, 'engineer_id' => $record->engineer_id);
      }
      */

/* NOT computing now
      $last_job_inprogress_duration = $this->_get_last_job_inprogress_duration($record->engineer_id);

      $last_job_inprogress_duration = $this->_get_duration_formatted($last_job_inprogress_duration);
      */

      $last_paused_duration = $this->_get_latest_paused_duration($record->engineer_id);
      $last_paused_duration =  $last_paused_duration > 0 ? $this->_get_duration_formatted($last_paused_duration) : '';


      $idle_engineers[] = array ("name" => ucwords_null($record->first_name. " ".mb_substr($record->last_name, 0, 1)),  "last_inprogress_duration" => 0, "last_paused_duration" => $last_paused_duration, 'engineer_id' => $record->engineer_id);

    }


    return array('idle_engineers' => $idle_engineers, 'engineer_roles_available_today' => $engineer_roles_available_today);

  }

  function _get_idle_since ($engineer_id) {
    $max_completed_ts = $this->orders->get_latest_engineer_completed_ts($engineer_id);
    if($max_completed_ts <= 0) {
      $max_completed_ts = strtotime(date('Y-m-d 07:30:00'));
    }

    return  get_available_hours_till_now($engineer_id, $max_completed_ts);
  }

  function _get_last_job_inprogress_duration($engineer_id) {
      $last_completed_order_id = $this->orders->get_latest_engineer_completed_order_id($engineer_id);

      $total_engineer_durn_sec  = 0;
      if(!is_null($last_completed_order_id)) {
        $time_slots_engineer = $this->inprogress_engineer12_time_slots->get_records_by_order_id_engineer12_id(  $last_completed_order_id,  $engineer_id);
      //  $current_status_name  =  $this->orders->get_status_name($last_completed_order_id); NOT required, completed job


        $current_status_name = "";
        $total_engineer_durn_sec = _get_cumulative_inprogress_seconds($time_slots_engineer, $current_status_name);
      }


      return $total_engineer_durn_sec;
  }

  function _get_latest_paused_duration($engineer_id) {
    $latest_paused_time_slot = $this->inprogress_engineer12_time_slots->get_latest_paused_record($engineer_id);
    $paused_since = 0;
    if(!is_null($latest_paused_time_slot)) {
      $paused_since = engineering_get_net_working_seconds_between_ts($latest_paused_time_slot->end_ts, time());
    }
    return $paused_since;

  }
  function _get_duration_formatted($seconds) {
    $hrs = intval ($seconds/ 3600);
    $mins = intval (  ($seconds - (3600 * $hrs)) / 60 );
    return ($seconds > 0) ? str_pad($hrs, 2, '0', STR_PAD_LEFT). ":".str_pad($mins, 2, '0', STR_PAD_LEFT) : '';

  }

}
