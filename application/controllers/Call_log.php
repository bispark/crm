<?php
/*
 * Created on January 14, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Call_log extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
   }


   public function index($call_id_arg="all")
   {
     $data =get_page_data();
     $data['selected_mi'] = 'call_log';
     $this->load->model('call_logs');
     $this->load->model('products');
     $this->load->helper('cloudtalk');
     $this->load->helper('call_plus');

     $data['sort_col'] = 'call_logs.api_ts';
     $data['sort_order'] = 'desc';
     $data['call_id_arg'] = $call_id_arg;

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       $form_name =  $this->input->post("form_name");
       if($form_name == 'filter_dmy_form') {
         $filter_dmy = $this->input->post("filter_dmy");
         $this->session->set_userdata('call_log_date_filter_dmy', $filter_dmy);
       }
       else {  //search_form
         if($this->input->post("clear")) {
           $this->session->set_userdata('call_log_search_text', "");
         }
         else {
           $search_text = $this->input->post("search_text");
           $this->session->set_userdata('call_log_search_text', trim($search_text));
         }
       }
     }

     $data["search_text"] = $this->session->userdata('call_log_search_text');
     $data["filter_dmy"] = $this->session->userdata('call_log_date_filter_dmy');



     $page = 1;


     $uris = array( 'call_log','index',$call_id_arg, 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('call_log_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('call_log_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('call_log_sort_col');
     $sort_order = $this->session->userdata('call_log_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;

     $from_ts= "";
     $to_ts = "";

     if($data["filter_dmy"]) {
       $default_tz= date_default_timezone_get();
     	 date_default_timezone_set('Europe/London');

       $filter_ymd = date('Y-m-d', strtotime($data["filter_dmy"]));
       $from_ts = strtotime($filter_ymd." 00:00:01");
       $to_ts = strtotime($filter_ymd." 23:59:59");
       if($default_tz) {
         date_default_timezone_set($default_tz);
       }
     }

     $user_id = "";
     $call_id = $call_id_arg == 'all' ? '' : $call_id_arg;
    

     $exclude_deleted = true;

     $data['records'] = $this->call_logs->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $data["search_text"], $user_id,$call_id, $from_ts, $to_ts, $exclude_deleted);


     $data['total_rows'] = $this->call_logs->count_records(  $data["search_text"], $user_id,$call_id, $from_ts, $to_ts, $exclude_deleted);

     $data['refresh_ids'] = array();
     foreach ($data['records'] as $record) {
       if(!$record->summary) {
         $data['refresh_ids'][] = $record->id;
       }
       $record->products = array();

       if($record->tags) {
         $call_tags = @explode(",", $record->tags);
         if(empty($call_tags)) {
           continue;
         }
         foreach ($call_tags as $call_tag) {
           $products = $this->products->list_records_by_tags(trim($call_tag));
           if(!empty($products)) {
             foreach ($products as $p) {
               if(!in_array($p, $record->products)) {
                 $record->products[] = $p;
               }
             }

           }
         }

       }
     }

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;

     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['script_block_1'] = $this->load->view('call_log/script', array(), true);
     $data['script_block_2'] = $this->load->view('customer/notes/script_notes', array(), true);
     $data['script_block'] =  $data['script_block_1']. " \n ". $data['script_block_2'];
     $data['search_block'] = $this->load->view('call_log/search_block', $data, true);
     $data['legend_block'] = $this->load->view('call_log/legend_block', $data, true);
     $data['page'] =   $this->load->view('call_log/list_call_logs', $data, true);

     $this->_load($data);
   }



 }
