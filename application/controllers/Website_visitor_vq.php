<?php
/*
 * Created on August 03, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Website_visitor_vq extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->model('vq_leads');
     $this->load->model('lead_sessions');
     $this->load->model('session_pages');
     $this->load->model('lead_contacts');

   }


   public function index() {
     //row select  feature
     $this->load->helper('automated');

     $data =get_page_data();
     $data['selected_mi'] = 'website_visitor_vq';
     $data['sort_col'] = 'api_ts';
     $data['sort_order'] = 'desc';

     $data['cbx_value_key'] = 'website_visitor_vq_leads';

     $page = 1;

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {
         $this->session->set_userdata('website_visitor_vq_search_text', "");
         $this->session->set_userdata('website_visitor_vq_date_from_dmy', "");
         $this->session->set_userdata('website_visitor_vq_date_to_dmy', "");
         $this->session->set_userdata('website_visitor_vq_filter_country', "");
       }
       else {
         $search_text = $this->input->post("search_text");
         $this->session->set_userdata('website_visitor_vq_search_text', trim($search_text));

         $date_from_dmy = $this->input->post("date_from_dmy");
         $this->session->set_userdata('website_visitor_vq_date_from_dmy', $date_from_dmy);

         $date_to_dmy = $this->input->post("date_to_dmy");
         $this->session->set_userdata('website_visitor_vq_date_to_dmy', $date_to_dmy);

         $filter_country = $this->input->post("filter_country");
         $this->session->set_userdata('website_visitor_vq_filter_country', $filter_country);
       }

     }

     $data["search_text"] = $this->session->userdata('website_visitor_vq_search_text');
     $data["date_from_dmy"] = $this->session->userdata('website_visitor_vq_date_from_dmy');
     $data["date_to_dmy"] = $this->session->userdata('website_visitor_vq_date_to_dmy');
     $data["filter_country"] = $this->session->userdata('website_visitor_vq_filter_country');



     $uris = array('website_visitor_vq', 'index', 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('website_visitor_vq_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('website_visitor_vq_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('website_visitor_vq_sort_col');
     $sort_order = $this->session->userdata('website_visitor_vq_sort_order');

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

     $data["countries"] = $this->vq_leads->get_country_count_assoc();
     $data["all_count"] = array_sum(array_values($data["countries"]));




     $data['records'] = $this->vq_leads->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $filter);

     foreach ($data['records'] as $record) {
       $record->n_contacts =  $this->lead_contacts->count_records(array($record->id));
     }


     $total_rows = $this->vq_leads->count_records($filter);

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;

     $data['max_api_ts'] = $this->vq_leads->get_latest_api_ts();

     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['filter_block'] = $this->load->view('website_visitor_vq/filter_block', $data, true);
     $data['script_block'] = $this->load->view('website_visitor_vq/script-vq-leads', array(), true);
     $data['page'] = $this->load->view('website_visitor_vq/list_website_visitors', $data, true);
     $this->_load($data);
   }

   public function activities($lead_id="") {
     $data =get_page_data();
     $data['selected_mi'] = 'website_visitor_vq';
     $data['sort_col'] = 'api_ts';
     $data['sort_order'] = 'desc';

      $data['vq_lead'] = $lead_id ? $this->vq_leads->get_by_pk($lead_id) : null;
      if(is_null($data['vq_lead'] )) {
        set_flash_message("Invalid lead id, error while retrieving lead details.");
        redirect('website_visitor_vq');
      }

     $page = 1;


     $uris = array('website_visitor_vq', 'activities',$lead_id, 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
       $this->session->set_userdata('website_visitor_vq_activities_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
       $this->session->set_userdata('website_visitor_vq_activities_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('website_visitor_vq_activities_sort_col');
     $sort_order = $this->session->userdata('website_visitor_vq_activities_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;
     $data['records'] = $this->session_pages->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], array($lead_id));

     $total_rows = $this->session_pages->count_records(array($lead_id));

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['script_block'] = $this->load->view('website_visitor_vq/script-session-pages', array(), true);
     $data['page'] = $this->load->view('website_visitor_vq/list_activities', $data, true);
     $this->_load($data);
   }

   public function contacts($lead_id="") {
     $data =get_page_data();
     $data['selected_mi'] = 'website_visitor_vq';
     $data['sort_col'] = 'first_name';
     $data['sort_order'] = 'asc';

      $data['vq_lead'] = $lead_id ? $this->vq_leads->get_by_pk($lead_id) : null;
      if(is_null($data['vq_lead'] )) {
        set_flash_message("Invalid lead id, error while retrieving lead details.");
        redirect('website_visitor_vq');
      }

     $page = 1;


     $uris = array('website_visitor_vq', 'contacts',$lead_id, 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
       $this->session->set_userdata('website_visitor_vq_contacts_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
       $this->session->set_userdata('website_visitor_vq_contacts_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('website_visitor_vq_contacts_sort_col');
     $sort_order = $this->session->userdata('website_visitor_vq_contacts_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;
     $data['records'] = $this->lead_contacts->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], array($lead_id));

     $total_rows = $this->lead_contacts->count_records(array($lead_id));

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['page'] = $this->load->view('website_visitor_vq/list_contacts', $data, true);
     $this->_load($data);
   }

 }
