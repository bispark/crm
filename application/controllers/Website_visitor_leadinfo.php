<?php
/*
 * Created on March 18, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Website_visitor_leadinfo extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->model('leadinfo_details');
     $this->load->model('leadinfo_page_views');

   }


   public function index() {
     //row select  feature
     $this->load->helper('automated');

     $data =get_page_data();
     $data['selected_mi'] = 'website_visitor_leadinfo';
     $data['sort_col'] = 'last_visit_ts';
     $data['sort_order'] = 'desc';

     $data['cbx_value_key'] = 'website_visitor_leadinfo_leads';

     $page = 1;

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {
         $this->session->set_userdata('website_visitor_leadinfo_search_text', "");
         $this->session->set_userdata('website_visitor_leadinfo_date_from_dmy', "");
         $this->session->set_userdata('website_visitor_leadinfo_date_to_dmy', "");
         $this->session->set_userdata('website_visitor_leadinfo_filter_country', "");
       }
       else {
         $search_text = $this->input->post("search_text");
         $this->session->set_userdata('website_visitor_leadinfo_search_text', trim($search_text));

         $date_from_dmy = $this->input->post("date_from_dmy");
         $this->session->set_userdata('website_visitor_leadinfo_date_from_dmy', $date_from_dmy);

         $date_to_dmy = $this->input->post("date_to_dmy");
         $this->session->set_userdata('website_visitor_leadinfo_date_to_dmy', $date_to_dmy);

         $filter_country = $this->input->post("filter_country");
         $this->session->set_userdata('website_visitor_leadinfo_filter_country', $filter_country);
       }

     }

     $data["search_text"] = $this->session->userdata('website_visitor_leadinfo_search_text');
     $data["date_from_dmy"] = $this->session->userdata('website_visitor_leadinfo_date_from_dmy');
     $data["date_to_dmy"] = $this->session->userdata('website_visitor_leadinfo_date_to_dmy');
     $data["filter_country"] = $this->session->userdata('website_visitor_leadinfo_filter_country');



     $uris = array('website_visitor_leadinfo', 'index', 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('website_visitor_leadinfo_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('website_visitor_leadinfo_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('website_visitor_leadinfo_sort_col');
     $sort_order = $this->session->userdata('website_visitor_leadinfo_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }




     $offset = $page - 1;

     $filter = array ('search_text' => '', 'from_ts'=>'', 'to_ts'=>'', 'country' => '');

     $margin_secs = 24*60*60 - 1;
     $filter['from_ts'] = $data["date_from_dmy"] ? strtotime($data["date_from_dmy"])  : '';
     $filter['to_ts'] = $data["date_to_dmy"] ? strtotime($data["date_to_dmy"]) + $margin_secs : '';
     $filter['search_text'] = $data["search_text"];
     $filter['country'] = $data["filter_country"];

     $data["countries"] = $this->leadinfo_details->get_country_count_assoc();
     $data["all_count"] = array_sum(array_values($data["countries"]));




     $data['records'] = $this->leadinfo_details->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $filter);



     $total_rows = $this->leadinfo_details->count_records($filter);

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;

    // $data['max_api_ts'] = $this->leadinfo_details->get_latest_api_ts();

     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['filter_block'] = $this->load->view('website_visitor_leadinfo/filter_block', $data, true);
     $data['script_block'] = $this->load->view('website_visitor_leadinfo/script-leadinfo', array(), true);
     $data['page'] = $this->load->view('website_visitor_leadinfo/list_website_visitors', $data, true);
     $this->_load($data);
   }

   public function activities($leadinfo_details_id="") {
     $data =get_page_data();
     $data['selected_mi'] = 'website_visitor_leadinfo';
     $data['sort_col'] = 'visit_ts';
     $data['sort_order'] = 'desc';

      $data['leadinfo_detail'] = $leadinfo_details_id ? $this->leadinfo_details->get_by_pk($leadinfo_details_id) : null;
      if(is_null($data['leadinfo_detail'] )) {
        set_flash_message("Invalid lead id, error while retrieving lead details.");
        redirect('website_visitor_leadinfo');
      }

     $page = 1;


     $uris = array('website_visitor_leadinfo', 'activities',$leadinfo_details_id, 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
       $this->session->set_userdata('website_visitor_leadinfo_activities_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
       $this->session->set_userdata('website_visitor_leadinfo_activities_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('website_visitor_leadinfo_activities_sort_col');
     $sort_order = $this->session->userdata('website_visitor_leadinfo_activities_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;
     $data['records'] = $this->leadinfo_page_views->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], array($leadinfo_details_id));

     $total_rows = $this->leadinfo_page_views->count_records(array($leadinfo_details_id));

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['script_block'] = $this->load->view('website_visitor_leadinfo/script-session-pages', array(), true);
     $data['page'] = $this->load->view('website_visitor_leadinfo/list_activities', $data, true);
     $this->_load($data);
   }



 }
