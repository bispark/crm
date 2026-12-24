<?php
/*
* Created on May 28, 2023
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Customer extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    $this->load->model('customers');

  }

  public function index() {
    check_non_engineer_logged_in();
    $data =get_page_data();
    $data['selected_mi'] = 'customer';



    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('customer_search_text', "");
      }
      else {
        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('customer_search_text', $search_text? trim($search_text): '');
      }

    }

    $data["search_text"] = $this->session->userdata('customer_search_text');


    $data['sort_col'] = 'account_ts';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('customer',  'index', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('customer_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('customer_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('customer_sort_col');
    $sort_order = $this->session->userdata('customer_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;
    $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"]);

    $data['total_rows']= $this->customers->count_records($data["search_text"]);
    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();

    $data['search_block'] = $this->load->view('customer/search_block', $data, true);
    $data['page'] = $this->load->view('customer/list_customers', $data, true);
    $this->_load($data);
  }

  function search() {
    check_non_engineer_logged_in();
    $this->index();
  }

  function view ($customer_id="") {
    if(!get_is_logged_in()) {
      set_view_customer_id($customer_id);
      redirect('auth/login');
    }
    else {
      if($customer_id) {
        return $this->details($customer_id);
      }
      return $this->index();
    }

  }

  function details($customer_id, $selected_tab="info", $sm_status_filter = 'any', $message_type_id=MESSAGE_TYPE_MMS) {
    check_non_engineer_logged_in();
    $this->load->model('orders');
    $this->load->model('notes');
    $this->load->model('spares_shipments');
    $this->load->model('items');
    $this->load->model('invoices');
    $this->load->model('linked_accounts');
    $this->load->model('vq_leads');
    $this->load->model('leadinfo_details');
    $this->load->model('catalog_requests');
    $this->load->model('fleet_details');
    $this->load->helper('mailchimp');
    $this->load->helper('automated');
    $this->load->helper('engineering');



    $data =get_page_data();
    $data['selected_mi'] = 'customer';

    $data["customer"] = $this->customers->get_by_pk($customer_id);
    if(!$data["customer"]) {
      set_flash_message("Invalid customer id, error while retrieving customer details.");
      redirect('customer');

    }
    $data["has_website_activity_vq"] = $this->vq_leads->get_is_customer_id_exists($customer_id);
    $lapsed_stage = get_lapsed_stage($data["customer"]->latest_order_closed_ts);
    $data["customer_tags"] = get_customer_badge($data["customer"]->id, $data["customer"]->welcome_stage, $data["customer"]->welcome_email_status, $data["customer"]->welcome_mms_status, $lapsed_stage);



    $data["has_website_activity_leadinfo"] = $this->leadinfo_details->get_is_customer_id_exists($customer_id);

    //  var_dump($data["customer"]);
    //  exit();

    $data["has_fleet_info"] = $this->fleet_details->get_is_customer_id_exists($customer_id);

    $data["has_catalog_requests"] = $this->catalog_requests->count_sent_customer_catalog_requests_since_ts($customer_id, 0) > 0;

    if($selected_tab) {
      $this->session->set_userdata("selected_customer_details_tab", $selected_tab);
      $this->session->set_userdata("selected_customer_company", $data["customer"]->company);
    }

    $data['selected_tab'] = $this->session->userdata("selected_customer_details_tab");
    if(!$data['selected_tab']) {
      $data['selected_tab'] = "info";
    }

    if($data['selected_tab'] == "info") {
      //var_dump($data['customer']);
      //exit();
      $data['order_view_url'] = get_order_view_url();
      $data['customer_view_url'] = get_customer_view_url();

      $data["latest_order_closed_ts"] = $this->orders->get_latest_order_closed_ts($data["customer"]->id);


      $data['show_review_section'] = get_show_review_section($data['customer']->account_type);


      $data["open_collections"] = $this->orders->count_open($customer_id);
      $total_records = $this->orders->count_records(array('customer_id'=>$customer_id));
      $data["closed_collections"] = $total_records -   $data["open_collections"];


      $data['jobs_open_records'] = array();
      $jobs_open_records = $this->orders->list_open_orders_by_status(0, '', 'orders.created', 'desc', array(), array(), $customer_id);

      foreach ($jobs_open_records as $job_open_record) {
        $data['jobs_open_records'][] = get_open_jobs_particulars_updated($job_open_record);
      }


      $data['jobs_open_card'] = $this->load->view('customer/info/jobs_open_card', $data, TRUE);


      $data['spares_shipment_records'] = $this->spares_shipments->list_records(0, '', 'tracking_api_ts', 'desc',  'pending', '', $customer_id);



      $data['spares_shipment_card'] = $this->load->view('customer/info/spares_shipment_card', $data, TRUE);


      $data['latest_catalog_request'] = $this->catalog_requests->get_latest_sent_record($customer_id);



      $data["linked_accounts"] = array();
      $data["parent_customer_id"] = $customer_id;
      if( $this->linked_accounts->get_is_parent_id($customer_id)) {
        $data["linked_accounts"] = $this->linked_accounts->get_child_accounts($customer_id);
      }
      else {
          $linked_parent_account = $this->linked_accounts->get_parent_account($customer_id);
          if($linked_parent_account) {
            $data["linked_accounts"] = array_merge(
              array($linked_parent_account),
              $this->linked_accounts->get_child_accounts($linked_parent_account->linked_customer_id)
            );
              $data["parent_customer_id"] = $linked_parent_account->linked_customer_id;
          }

      }

    // $data['item_vehicle_types'] =  $this->items->get_customer_vehicle_types($customer_id);
    $data['brand_and_fleets'] = get_brand_and_fleets($data["customer"]);

      //
      $orders_with_service_types = $this->orders->list_closed_dates_and_service_types($customer_id);
      $o = get_customer_score($orders_with_service_types);
      $data['customer_score'] = $o->score;
      //var_dump($o);
      //exit();

      $data['traffic_light'] = "";
      if($o->traffic_light) {
        $data['traffic_light'] = "signals/{$o->traffic_light}-60.png";
      }

      //$o = get_customer_performance_and_style($customer_id);

      $o = get_performance_score_style($data['customer']->performance_score);
      $data['performance'] = $data['customer']->performance_score;

      $data['performance_light'] = "";
      if($o->light) {
        $data['performance_light'] = "signals/{$o->light}-60.png";
      }




      $data['collection_block'] = $this->load->view('customer/info/collection_block', $data, true);
      $data['fleet_card'] = $this->load->view('customer/info/fleet_card', $data, true);
      $data['linked_accounts'] = $this->load->view('customer/info/linked_accounts', $data, true);
      $data['marketing_card'] = $this->load->view('customer/info/marketing_card', $data, true);

      //$data['note_card'] = get_latest_note($customer_id);
      $data['notes'] = $this->notes->list_pending_call_notes( 0,  1, 'created', 'desc',  $customer_id, 'callback_required');
      $notes_card_label = "Call Back Note";
      if(empty($data['notes'])) {
        $notes_card_label = "Welcome Call Back Note";
        $data['notes'] = $this->notes->list_pending_call_notes( 0,  1, 'created', 'desc',  $customer_id, 'welcome_call');
      }
      if(empty($data['notes'])) {
        $notes_card_label = "Marketing Email Note";
        $data['notes'] = $this->notes->list_pending_call_notes( 0,  1, 'created', 'desc',  $customer_id, 'marketing_call');
      }
      if(empty($data['notes'])) {
        $notes_card_label = "Lapsed Call Back Note";
        $data['notes'] = $this->notes->list_pending_call_notes( 0,  1, 'created', 'desc',  $customer_id, 'lapsed_call');
      }
      if(empty($data['notes'])) {
        $notes_card_label = "CloudTalk AI Call Back Note";
        $data['notes'] = $this->notes->list_pending_call_notes( 0,  1, 'created', 'desc',  $customer_id, 'cloudtalk_call');
      }


      $data['notes_card_label'] =   $notes_card_label;

    	$data['note_card'] = $this->load->view('customer/info/note_card', $data, TRUE);
      $data['script_block1'] = $this->load->view('customer/info/script_customer_info', $data, true);
      $data['script_block2'] = $this->load->view('customer/notes/script_notes', array(), true);
      $data['script_block3'] = $this->load->view('catalog_request/script', array(), true);
      $data['script_block4'] = $this->load->view('short_message/shared/script', array(), true);

      $data['script_block'] = $data['script_block1']. " ".$data['script_block2']. " ".$data['script_block3'].  " ".$data['script_block4'];

      $data['vendor_js_files'] = array(
        'bootstrap-5-multiselect/dist/js/bootstrap-multiselect.min',
      );
      $data['vendor_css_files'] = array(
        'bootstrap-5-multiselect/dist/css/bootstrap-multiselect.min'
      );
      $data['tab_cont'] = $this->load->view('customer/info/info_tab', $data, true);
    }
    else if($data['selected_tab'] == "website_activity_vq") {
      $data = $this->_get_website_activity_vq_data($customer_id, $data);
      $data['script_block'] = $this->load->view('website_visitor_vq/script-session-pages', array(), true);
      $data['tab_cont'] = $this->load->view('customer/website_activity_vq/activity_tab', $data, true);
    }
    else if($data['selected_tab'] == "website_activity_leadinfo") {
      $data = $this->_get_website_activity_leadinfo_data($customer_id, $data);
      $data['script_block'] = $this->load->view('website_visitor_leadinfo/script-session-pages', array(), true);
      $data['tab_cont'] = $this->load->view('customer/website_activity_leadinfo/activity_tab', $data, true);
    }
    else if($data['selected_tab'] == "mailchimp_insights") {
      $data = $this->_get_mc_insights($data["customer"]->email, $data);
      $data['tab_cont'] = $this->load->view('customer/mailchimp/insights_tab', $data, true);
    }
    else if($data['selected_tab'] == "order_history") {
      $data = $this->_get_order_history($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/order_history/order_history_tab', $data, true);
    }
    else if($data['selected_tab'] == "notes") {
      $data = $this->_get_notes_data($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/notes/notes_tab', $data, true);
    }
    else if($data['selected_tab'] == "spends") {

      $data = $this->_get_spends_data ($customer_id, $data);
      $data['date_filter'] =  $this->load->view('customer/spends/date_filter', $data, true);
      $data['tab_cont'] = $this->load->view('customer/spends/spends_tab', $data, true);
    }
    else if($data['selected_tab'] == "usage") {
      $data = $this->_get_usage_data ($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/usage_tab', $data, true);
    }

    else if($data['selected_tab'] == "recommendation") {
      $data = $this->_get_recommendation_data ($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/recommendation_tab', $data, true);
    }

    else if($data['selected_tab'] == "messages") {
      $data = $this->_get_messages_data($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/messages/messages_tab', $data, true);
    }
    else if($data['selected_tab'] == "short_messages_mms" || $data['selected_tab'] == "short_messages_whatsapp") {
      $data = $this->_get_short_messages_data($customer_id,  $sm_status_filter, $message_type_id, $data);
      $data['tab_cont'] = $this->load->view('customer/short_messages/short_messages_tab', $data, true);
    }
/*
    else if($data['selected_tab'] == "messages_OLD") {
      $data = $this->_get_messages_data_OLD($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/messages/messages_tab_OLD', $data, true);
    }*/

    else if($data['selected_tab'] == "score") {
      $data = $this->_get_score_data($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/score_tab', $data, true);
    }

    else if($data['selected_tab'] == "core_request") {
      $this->load->helper('core_request');
      //$data = $this->_get_core_request_data($customer_id, $data);
      $show_all_customer_cbx = true;
      $uris = array( 'customer', 'details', $customer_id, 'core_request', 'page');
      $data = get_core_request_page_data ($data, $uris, $show_all_customer_cbx, $customer_id) ;
      $data['tab_cont'] = $this->load->view('customer/core_requests/core_request_tab', $data, true);
    }
    else if($data['selected_tab'] == "collections") {
      $data = $this->_get_collections($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/collections/collections_tab', $data, true);
    }
    else if($data['selected_tab'] == "fleet_detail") {
      $data = $this->_get_fleet_details($customer_id, $data);
      $data['tab_cont'] = $this->load->view('customer/fleet_detail/fleet_details_tab', $data, true);
    }

    else if($data['selected_tab'] == "catalog_request") {
      $data['catalog_requests'] = $this->catalog_requests->list_sent_records_by_customer_id($customer_id);
      $data['tab_cont'] = $this->load->view('customer/catalog_requests_tab', $data, true);

    }

    $data['css_files'] = array ("../assets/vendor/boxicons/css/boxicons.min");
    $data['nav_items'] = $this->load->view('customer/nav_items', $data, true);
    $data['tab_nav'] = $this->load->view('customer/tab_nav', $data, true);
    $data['page'] = $this->load->view('customer/customer_details', $data, true);

    $this->_load($data);
  }

  function view_message($customer_id, $campaign_message_id) {
    check_non_engineer_logged_in();
    $this->load->model('campaigns');
    $this->load->model('campaign_messages');
    $this->load->model('customers');
    $this->load->helper('campaign');

    $data =get_page_data();
    $data['selected_mi'] = 'customer';

    $data["customer"] = $this->customers->get_by_pk($customer_id);
    if(!$data["customer"]) {
      set_flash_message("Invalid customer id, error while retrieving customer details");
      redirect('customer');
    }
    $data["message"] = $this->campaign_messages->get_by_pk($campaign_message_id);
    if(!$data["message"]) {
      set_flash_message("Invalid message id, error while retrieving message");
      redirect('customer/details/'.$data["customer"]->id."/messages");
    }
    $data["message"]->content = remove_campaign_tracker($data["message"]->id, $data["message"]->content);

    $data['campaign'] = $this->campaigns->get_by_pk($data["message"]->campaign_id);

    $data['schedule'] = "";
    if( $data["campaign"]->schedule_date && ($data["message"]->status_id == MESSAGE_STATUS_DRAFT || $data["message"]->status_id == MESSAGE_STATUS_PENDING) ) {

      $data['schedule'] =   get_scheduled_date_time_formatted($data["campaign"]->schedule_date, $data["campaign"]->schedule_hour );
    }


    $data['breadcrumb_items'] = array();

    $data['breadcrumb_items'][]= array('Customers'=>site_url('customer'));
    $data['breadcrumb_items'][]= array('Messages'=> site_url('customer/details/'.$customer_id.'/messages'));
    $data['breadcrumb_items'][]= array('Message'=>'');




    $data['page'] = $this->load->view('customer/messages/message_view', $data, true);

    $this->_load($data);


  }

  function view_supplier_request($customer_id, $supplier_request_id) {
    check_non_engineer_logged_in();
    $this->load->helper('core_request');

    $data =get_page_data();
    $data['selected_mi'] = 'customer';
    $redirect_url = 'customer/details/'.$customer_id."/core_request";
    $data = get_supplier_request_view_data($data,$supplier_request_id, $redirect_url);
    $data['send_href_url'] = site_url('customer/send_supplier_request/'.$customer_id.'/'.$supplier_request_id);

    $data['page'] = $this->load->view('customer/core_requests/supplier_request_view', $data, true);

    $this->_load($data);
  }
  function send_supplier_request($customer_id, $supplier_request_id) {
    check_non_engineer_logged_in();
    $this->load->helper('core_request');


    $redirect_url = 'customer/details/'.$customer_id."/core_request";

    core_request_send_supplier_request( $supplier_request_id, $redirect_url);


  }

  function exclude_from_reports() {
    check_non_engineer_logged_in();
    $customer_id = $this->input->post('customer_id');
    $this->customers->update ($customer_id, array("exclude" => VALUE_YES));
    redirect('customer');
  }



  function _get_website_activity_vq_data ($customer_id, $data) {
    $this->load->model('vq_leads');
    $this->load->model('session_pages');
    $this->load->model('lead_sessions');
    $this->load->model('lead_contacts');

    $data['vq_lead'] = $customer_id ? $this->vq_leads->get_by_customer_id($customer_id) : null;
    $data['lead_ids'] = $customer_id ? $this->vq_leads->get_lead_ids_by_customer_id($customer_id) : array();

    if(is_null($data['vq_lead']) || empty(  $data['lead_ids'])) {
      set_flash_message("No website activity found for the customer.");
      redirect('customer/view/'.$customer_id);
    }

    $data['sort_col'] = 'api_ts';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array( 'customer', 'details', $customer_id, 'website_activity_vq', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('website_activity_vq_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('website_activity_vq_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('website_activity_vq_sort_col');
    $sort_order = $this->session->userdata('website_activity_vq_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;

    //$data['records'] = $this->session_pages->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data['vq_lead']->id);

    //$data['total_rows'] = $this->session_pages->count_records($data['vq_lead']->id);

    $data['records'] = $this->session_pages->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data['lead_ids']);

    $data['total_rows'] = $this->session_pages->count_records($data['lead_ids']);



    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;


    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data["n_contacts"] = $this->lead_contacts->count_records($data['lead_ids']);
    $data["contacts"] = array();
    if($data["n_contacts"] > 0) {
      $data["contacts"] = $this->lead_contacts->list_records( 0, 1,  'first_name', 'asc',$data['lead_ids']);

    }
    $data["total_duration"] = $this->lead_sessions->get_total_duration($data['lead_ids']);



    $data['lead_details'] = $this->load->view('customer/website_activity_vq/lead_details', $data, true);

    return $data;
  }

  function _get_website_activity_leadinfo_data ($customer_id, $data) {
    $this->load->model('leadinfo_details');
    $this->load->model('leadinfo_page_views');



    $data['leadinfo'] = $customer_id ? $this->leadinfo_details->get_by_customer_id($customer_id) : null;
    $data['leadinfo_details_ids'] = $customer_id ? $this->leadinfo_details->get_leadinfo_details_ids_by_customer_id($customer_id) : array();

    if(is_null($data['leadinfo']) || empty(  $data['leadinfo_details_ids'])) {
      set_flash_message("No website activity found for the customer.");
      redirect('customer/view/'.$customer_id);
    }

    $data['sort_col'] = 'visit_ts';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array( 'customer', 'details', $customer_id, 'website_activity_leadinfo', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('website_activity_leadinfo_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('website_activity_leadinfo_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('website_activity_leadinfo_sort_col');
    $sort_order = $this->session->userdata('website_activity_leadinfo_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;


    $data['records'] =  $this->leadinfo_page_views->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data['leadinfo_details_ids']);

    $data['total_rows'] = $this->leadinfo_page_views->count_records($data['leadinfo_details_ids']);



    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;


    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data["n_contacts"] = 0; //$this->lead_contacts->count_records($data['lead_ids']);
    $data["contacts"] = array();
    if($data["n_contacts"] > 0) {
      $data["contacts"] =  array(); //$this->lead_contacts->list_records( 0, 1,  'first_name', 'asc',$data['lead_ids']);

    }
    $data["total_duration"] = $this->leadinfo_page_views->get_total_duration($data['leadinfo_details_ids']);



    $data['lead_details'] = $this->load->view('customer/website_activity_leadinfo/lead_details', $data, true);

    return $data;
  }


  function _get_mc_insights($email, $data) {
    $this->load->helper('mailchimp');

    $uris = array('customer',  'details', 'customer_id', 'mailchimp_insights', 'page');

    $get = $this->uri->uri_to_assoc(5);
    $page = 1;
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    $items_per_page = 50;
    $offset = ($page - 1)*$items_per_page;





    $data['next_page'] = $page + 1;
    $data['prev_page'] = $page - 1;

    $data['insights'] = null;
    $data['activities'] = array();
    $insights = new StdClass;
    try {
      $insights = get_mc_insights($email);

      $o = list_mc_open_activites($email, $offset, $items_per_page);
      //var_dump($o);
      //exit();
      $data['activities'] = $o->open_activities;
      if(count($data['activities']) < $items_per_page) {
        $data['next_page'] = 0;

      }
      if(count($data['activities']) <= 0) {
        $data['prev_page'] = 1;
      }

    }
    catch (Exception $e) {
      loge("Error in _get_mc_insights: ".$e->getMessage());
    }
    $data["avg_open_rate"] = isset($insights->stats) && isset($insights->stats->avg_open_rate) ? $insights->stats->avg_open_rate : 0.0;
    $data["avg_click_rate"] = isset($insights->stats) && isset($insights->stats->avg_click_rate) ? $insights->stats->avg_click_rate : 0.0;

    //$data["status"] = $data["customer"]->subscribed == VALUE_YES ? "Subscribed" : "Not Subscribed";

    $data["status"] = isset($insights->status) ? ucfirst($insights->status) : '';


    $data['mailchimp_profile_url'] =isset($insights->contact_id)  ? "{$this->config->item('mailchimp_admin_url')}audience/contact-profile?contact_id={$insights->contact_id}" : "#";

    return $data;
  }


  function _get_order_history($customer_id, $data) {
    $this->load->model('items');
    $this->load->model('products');
    $this->load->model('excluded_parts');
    $this->load->model('vehicle_details');

    $data['sort_col'] = 'items.order_id';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('customer',  'details', $customer_id, 'order_history', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('order_history_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('order_history_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('order_history_sort_col');
    $sort_order = $this->session->userdata('order_history_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }




    $offset = $page - 1;


    $data['records'] = $this->items->list_items_with_vehicle_details($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $customer_id);

    $total_rows = $this->items->count_items_with_vehicle_details($customer_id);


    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;
    $data['total_rows'] = $total_rows;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;



    $data['n_orders'] = $this->orders->count_closed($customer_id);
    $data['spend'] =  $this->items->get_customer_spend($customer_id);

    //$o = get_customer_performance_and_style($customer_id);
    $data['performance'] = $data['customer']->performance_score;

    $orders = $this->orders->list_closed_dates_and_service_types($customer_id);
    $o = get_customer_score($orders);
    $data['customer_score'] = $o ? $o->score : '';




    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['order_stats_block'] = $this->load->view('customer/order_history/order_stats_block', $data, true);
    $data['order_list_block'] = $this->load->view('customer/order_history/order_list_block', $data, true);
    return $data;
  }


  function _get_collections($customer_id, $data) {
    /*
    $this->load->model('shipments');
    $this->load->model('repair_requests');
    $this->load->model('campaign_messages');

    $data['sort_col'] = 'orders.id';
    $data['sort_order'] = 'desc';


    $uris = array('customer',  'details', $customer_id, 'collections', 'page');


    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('cusotmer_collections_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('cusotmer_collections_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('cusotmer_collections_sort_col');
    $sort_order = $this->session->userdata('cusotmer_collections_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $status_ids = array($this->config->item('uk_collection_id'), $this->config->item('international_collection_id'));


    $data['records'] = $this->shipments->list_order_collections($customer_id, $data['sort_col'],$data['sort_order'], $status_ids );

    foreach ($data['records'] as $record) {
      $summary = $this->campaign_messages->get_summary_by_custom_key_value(Repair_requests::CAMPAIGN_MESSAGE_CUSTOM_KEY, $record->repair_request_id);
      $record->total_open_count = $summary ? $summary->total_open_count : 0;
      $record->latest_sent_ts = $summary ? $summary->latest_sent_ts : 0;
      $record->request_form_sent = ($record->message_status_id  == MESSAGE_STATUS_SENT || $record->total_open_count > 0) ? 'Yes' : 'No';
    }


    $data['total_rows'] = count($data['records']);



    $data['script_block'] = $this->load->view('collections/repair_request/script_send_repair_request', array(), true);
    $data['collection_list_block'] = $this->load->view('customer/collections/collection_list_block', $data, true);
    return $data;
    */

    $this->load->helper('repair_request');
    $uris = array('customer',  'details', $customer_id, 'collections', 'page');
    $status_ids = array();
    $data = repair_requests_get_collection_block($data, $uris,$status_ids, $customer_id);

    $data['page_url'] = site_url('customer/details/'.$customer_id.'/collections');

    //$data['collection_list_block'] = $this->load->view('customer/collections/collection_list_block', $data, true);
    $data['repair_request_list_block'] = $this->load->view('collections/repair_request/repair_request_list_block', $data, true);

    return $data;
  }

  function _get_fleet_details($customer_id, $data) {
    $this->load->helper('fleet_detail');
    $data['sort_col'] = 'created';
    $data['sort_order'] = 'desc';

    $data['customer_id'] = $customer_id;

    $uris = array('customer',  'details', $customer_id, 'fleet_detail', 'page');
    $data = fleet_detail_get_data($data, $uris, $customer_id);




    $data['page_url'] = site_url('customer/details/'.$customer_id.'/fleet_detail');


    $data['fleet_details_list_block'] = $this->load->view('customer/fleet_detail/fleet_details_list_block', $data, true);

    return $data;
  }


function _get_notes_data ($customer_id, $data) {
   $this->load->helper('call_plus');
  $data['sort_col'] = 'created';
  $data['sort_order'] = 'desc';

  $page = 1;

  $uris = array( 'customer', 'details', $customer_id, 'notes', 'page');
  $items_per_page = get_table_rows_per_page();

  $get = $this->uri->uri_to_assoc(5);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $this->session->set_userdata('notes_sort_col', $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $this->session->set_userdata('notes_sort_order', $get['sort_order']);
  }


  $sort_col = $this->session->userdata('notes_sort_col');
  $sort_order = $this->session->userdata('notes_sort_order');

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }


  $offset = $page - 1;

  $callback_required = "";

  $data['records'] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$callback_required,$customer_id);

  foreach ($data['records'] as $record) {
    $record->call_plus_form_call_uuid = get_submitted_form_call_uuid_by_note_id($record->id);
  }

  $data['total_rows'] = $this->notes->count_records($callback_required, $customer_id);


  $pagination_link_db = site_url().implode('/', $uris) . "/";

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['current_page'] = $page;
  $data['items_per_page'] = $items_per_page;


  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['script_block'] = $this->load->view('customer/notes/script_notes', array(), true);
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
  
  return $data;
}

function _get_spends_data ($customer_id, $data) {
  $ymd_from = date("Y")."-01-01";
  $ymd_to = date('Y-m-d');
  $data["total_spend"] = 0;
  $data['assoc'] = array(
    "Mercedes" => 0, "Man" => 0, "Volvo" => 0, "DAF" => 0, "Renault" => 0, "Iveco" => 0, "Scania" => 0
  );

  if ($this->input->server('REQUEST_METHOD') === 'POST') {
    $custom_range_cbx_checked = $this->input->post("custom_range_cbx");
    $this->session->set_userdata('custom_range_cbx_checked', $custom_range_cbx_checked);

    $year_from = $this->input->post("spends_year_from");
    $this->session->set_userdata('spends_year_from', $year_from);


    $spend_date_from_dmy = $this->input->post("spend_date_from_dmy");
    $this->session->set_userdata('spend_date_from_dmy', $spend_date_from_dmy);

    $spend_date_to_dmy = $this->input->post("spend_date_to_dmy");
    $this->session->set_userdata('spend_date_to_dmy', $spend_date_to_dmy);
  }

  $data["custom_range_cbx_checked"] = $this->session->userdata('custom_range_cbx_checked');
  $data["spends_year_from"] = $this->session->userdata('spends_year_from');

  $data["spend_date_from_dmy"] = $this->session->userdata('spend_date_from_dmy');
  $data["spend_date_to_dmy"] = $this->session->userdata('spend_date_to_dmy');



  if($data["custom_range_cbx_checked"]) {
    if($data["spend_date_from_dmy"]) {
      $ymd_from = get_date_formatted_ymd($data["spend_date_from_dmy"]);
    }
    if($data["spend_date_to_dmy"]) {
      $ymd_to = get_date_formatted_ymd($data["spend_date_to_dmy"]);
    }


  }
  else {
    if($data["spends_year_from"]) {
      $ymd_from = $data["spends_year_from"]."-01-01";
    }
  }

  $data['spends_title'] = "Customer spending during ".get_date_formatted_dmy($ymd_from)." - ".get_date_formatted_dmy($ymd_to);


  $items = $this->items->list_items_by_customer_id(array($customer_id), strtotime($ymd_from), strtotime($ymd_to." 23:59:59"));
  $data['assoc'] = get_spends_assoc($items, $customer_id);
  $data["total_spend"] = array_sum($data['assoc']);

  return $data;
}

function _get_usage_data ($customer_id, $data) {


  $items = $this->items->list_items_by_customer_id(array($customer_id));
  //var_dump($items);
  //exit();
  $arr = get_usage_assoc($items, $customer_id);

  $data["brand_assoc"] = $arr["brand_assoc"];
  $data["brand_category_totals_assoc"] = $arr["brand_category_totals_assoc"];
  $data["brand_totals_assoc"] = $arr["brand_totals_assoc"];

return $data;

}
function _get_recommendation_data ($customer_id, $data) {

  $ret = get_recommended_products($customer_id);
  $data['vehicle_type_product_assoc'] = $ret['vehicle_type_product_assoc'];
  $data['unused_subcategory_urls'] = $ret['unused_subcategory_urls'];
  $data['n_recommendations'] = $ret['n_recommendations'];

  return $data;
}

function _get_messages_data ($customer_id, $data) {
  $this->load->helper('template');
  $this->load->model('campaign_messages');
  $this->load->model('message_templates');

  $data['sort_col'] = 'modified';
  $data['sort_order'] = 'desc';

  $data['customer_id'] = $customer_id;


  $page = 1;

  $uris = array( 'customer', 'details', $customer_id, 'messages', 'page');
  $items_per_page = get_table_rows_per_page();

  $get = $this->uri->uri_to_assoc(5);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $this->session->set_userdata('campaign_messages_sort_col', $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $this->session->set_userdata('campaign_messages_sort_order', $get['sort_order']);
  }


  $sort_col = $this->session->userdata('campaign_messages_sort_col');
  $sort_order = $this->session->userdata('campaign_messages_sort_order');

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }


  $offset = $page - 1;


  $campaign_id ="";
  $status_ids=array();
  $campaign_type_ids=array();

  $data['records'] = $this->campaign_messages->list_records($offset*$items_per_page, $items_per_page, array($data['sort_col']), $data['sort_order'],$campaign_id,$status_ids, $campaign_type_ids, $customer_id);


  $data['total_rows'] = $this->campaign_messages->count_records( $campaign_id, $status_ids,$campaign_type_ids, $customer_id);





  $pagination_link_db = site_url().implode('/', $uris) . "/";

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['current_page'] = $page;
  $data['items_per_page'] = $items_per_page;


  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;


  //$data["message_templates"] = $this->message_templates->list_records('name', 'asc');
  $data['category_template_assoc'] = get_category_template_assoc(MESSAGE_TYPE_EMAIL);
  $data['script_block'] = $this->load->view('customer/messages/script_messages', array(), true);
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


  return $data;
}

function _get_short_messages_data($customer_id, $sm_status_filter, $message_type_id, $data) {
  $this->load->model('short_messages');
  $this->load->model('message_templates');
  $this->load->helper('template');


  $data['sort_col'] = 'created';
  $data['sort_order'] = 'desc';

  $data['customer_id'] = $customer_id;
  if($sm_status_filter == 'any') {
    $sm_status_filter = MESSAGE_STATUS_RECEIVED;
  }
  $data['compose_to_phone'] = $this->customers->get_phone($customer_id);

  if($sm_status_filter) {
    $this->session->set_userdata('short_message_sm_filter', $sm_status_filter);
  }
  if($message_type_id) {
    $this->session->set_userdata('short_message_message_type_id', $message_type_id);
  }

  $sm_status_filter = $this->session->userdata('short_message_sm_filter');
  $message_type_id = $this->session->userdata('short_message_message_type_id');

  if(!$sm_status_filter) {
    $sm_status_filter = MESSAGE_STATUS_RECEIVED;
  }
  if(!$message_type_id) {
    $message_type_id = MESSAGE_TYPE_MMS;
  }

  $data['sm_status_filter'] = $sm_status_filter;
  $data['message_type_id'] = $message_type_id;





  $page = 1;

  $uris = array( 'customer', 'details', $customer_id, $data['selected_tab'],'any', $message_type_id, 'page');

  $data['method_url'] = 'customer/details/'.$customer_id.'/'.$data['selected_tab'];


  $items_per_page = get_table_rows_per_page();

  $get = $this->uri->uri_to_assoc(7);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $this->session->set_userdata('short_message_sort_col', $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $this->session->set_userdata('short_message_sort_order', $get['sort_order']);
  }




  $sort_col = $this->session->userdata('short_message_sort_col');
  $sort_order = $this->session->userdata('short_message_sort_order');


  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }





  $offset = $page - 1;

  $short_campaign_id= "";
  $status_ids= $sm_status_filter == MESSAGE_STATUS_PROCESSING ? get_short_message_outbox_status_ids() : array($sm_status_filter);
  $campaign_type_ids= array();

  $enquiry_id= "";
  $contact_id= "";


  $data['records'] = $this->short_messages->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data['message_type_id'], $short_campaign_id="", $status_ids,  $campaign_type_ids, $customer_id, $enquiry_id, $contact_id);




  $data['total_rows'] = $this->short_messages->count_records($data['message_type_id'], $short_campaign_id,  $status_ids, $campaign_type_ids,   $customer_id, $enquiry_id, $contact_id);



  $pagination_link_db = site_url().implode('/', $uris) . "/";

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['current_page'] = $page;
  $data['items_per_page'] = $items_per_page;


  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;



  $data['category_template_assoc'] = get_category_template_assoc($data['message_type_id']);
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
  $data['script_block'] = $this->load->view('short_message/shared/script', array(), true);

  $data['margin_top'] = 'mt-3';
  $data['template_selection_block'] = $this->load->view('short_message/shared/template_selection_block', $data, true);
  $data['message_box_menu'] = $this->load->view('short_message/shared/flat_message_box_menu', $data, true);
  $data['table_block'] = $this->load->view('short_message/shared/table_block', $data, true);

  return $data;

}

function _get_score_data ($customer_id, $data) {
  $data['records'] = $this->orders->list_closed_dates_and_service_types($customer_id);
  $n_orders = count($data['records']);

  $o = get_customer_score($data['records']);


  $data['score_grade'] =   $o->score_grade;
  $data['avg_days_per_order'] = $o->avg_days_per_order;
  $data['days_since_last_order'] = $o->days_since_last_order;



  $data['spend'] = 0.0;
  $seconds_in_day = 60*60*24;

  foreach (  $data['records'] as $record) {
    //$week_days_since_last_order = round(($this->_get_end_of_next_sunday($record->api_ts) - $record->api_ts)/$seconds_in_day);
    //$elapsed_days_in_between = round (($record->api_ts - end($data['records'])->api_ts)/$seconds_in_day);
    //30.04.2024
    $week_days_since_last_order = round(($this->_get_end_of_next_sunday($record->closed_ts) - $record->closed_ts)/$seconds_in_day);
    $elapsed_days_in_between = round (($record->closed_ts - end($data['records'])->closed_ts)/$seconds_in_day);


    $avg_days_per_order = round($elapsed_days_in_between/$n_orders);
    $score_grade =   $n_orders > 1 ? 'A': 'B';
    $record->score = $score_grade.$avg_days_per_order.'('.$week_days_since_last_order.')';
    $data['spend'] += $record->total_price;
    $n_orders--;
  }



  return $data;
}


function _get_end_of_next_sunday($ts) {
  $seconds_in_day = 60*60*24;
  $ts_start = strtotime("today", $ts);
  $ts_end =  strtotime("tomorrow", $ts_start) - 1;
  $day_num = date("w", $ts_end);
  return  $day_num == 0 ? $ts_end :  $ts_end +  (7 - $day_num) * $seconds_in_day;

}


}
