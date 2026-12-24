<?php
/*
* Created on June 05, 2023
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');



class Report extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_non_engineer_logged_in();
    $this->load->model('customers');

  }


  public function index($arg='')
  {
    return $this->fleet_spend();
  }
  public function new_accounts() {
    $data =get_page_data();
    $data['selected_mi'] = 'report-new-accounts';



    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('new_accounts_date_from_dmy', "");
        $this->session->set_userdata('new_accounts_date_to_dmy', "");
      }
      else {
        $date_from_dmy = $this->input->post("date_from_dmy");
        $this->session->set_userdata('new_accounts_date_from_dmy', $date_from_dmy);

        $date_to_dmy = $this->input->post("date_to_dmy");
        $this->session->set_userdata('new_accounts_date_to_dmy', $date_to_dmy);
      }
    }

    $data["date_from_dmy"] = $this->session->userdata('new_accounts_date_from_dmy');
    $data["date_to_dmy"] = $this->session->userdata('new_accounts_date_to_dmy');


    $data['sort_col'] = 'first_name';
    $data['sort_order'] = 'asc';

    $page = 1;

    $uris = array('report',  'new_accounts', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('new_accounts_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('new_accounts_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('new_accounts_sort_col');
    $sort_order = $this->session->userdata('new_accounts_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;
    $margin_secs = 24*60*60 - 1;
    $from_ts = $data["date_from_dmy"] ? strtotime($data["date_from_dmy"])  : '';
    $to_ts = $data["date_to_dmy"] ? strtotime($data["date_to_dmy"]) + $margin_secs : '';



    $data["records"] = $this->customers->list_records_for_reports($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $from_ts, $to_ts);
    $data['total_rows']= $this->customers->count_records_for_reports( $from_ts, $to_ts);


    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/new_accounts', $data, true);
    $this->_load($data);
  }


    public function feedback_stats() {
      $this->load->model('customers');
      $data =get_page_data();
      $data['selected_mi'] = 'report-feedback-stats';



      $data['sort_col'] = 'review_received_date';
      $data['sort_order'] = 'desc';

      $page = 1;

      $uris = array('report',  'feedback_stats', 'page');
      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(3);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('feedback_stats_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('feedback_stats_sort_order', $get['sort_order']);
      }


      $sort_col = $this->session->userdata('feedback_stats_sort_col');
      $sort_order = $this->session->userdata('feedback_stats_sort_order');

      if ($sort_col) {
        $data['sort_col'] = $sort_col;
      }
      if ($sort_order) {
        $data['sort_order'] = $sort_order;
      }

      $offset = $page - 1;


      $data["records"] = $this->customers->list_review_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);
      $data['total_rows']= $this->customers->count_review_records();


      $data['items_per_page'] = $items_per_page;
      $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
      $data['current_page'] = $page;
      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;
      $data['num_display_entries'] = 3;
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

      $data['customer_view_url'] = get_customer_view_url();
      $data['script_block'] = $this->load->view('customer/info/script_customer_info', array(), true);
      $data['page'] = $this->load->view('report/feedback_stats', $data, true);
      $this->_load($data);
    }


  public function customer_unsubscriptions() {
    $this->load->model('unsubscriptions');
    $data =get_page_data();
    $data['selected_mi'] = 'report-fleet-additions';



    $data['sort_col'] = 'unsubscriptions.created';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('report',  'customer_unsubscriptions', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('customer_unsubscriptions_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('customer_unsubscriptions_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('customer_unsubscriptions_sort_col');
    $sort_order = $this->session->userdata('customer_unsubscriptions_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;


    $data["records"] = $this->unsubscriptions->list_customer_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);
    $data['total_rows']= $this->unsubscriptions->count_customer_records();


    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/customer_unsubscriptions', $data, true);
    $this->_load($data);
  }

  public function enquiry_unsubscriptions() {
    $this->load->model('unsubscriptions');
    $data =get_page_data();
    $data['selected_mi'] = 'report-enquiry-unsubscriptions';



    $data['sort_col'] = 'unsubscriptions.created';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('report',  'enquiry_unsubscriptions', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('enquiry_unsubscriptions_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('enquiry_unsubscriptions_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('enquiry_unsubscriptions_sort_col');
    $sort_order = $this->session->userdata('enquiry_unsubscriptions_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;


    $data["records"] = $this->unsubscriptions->list_enquiry_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);
    $data['total_rows']= $this->unsubscriptions->count_enquiry_records();


    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['page'] = $this->load->view('report/enquiry_unsubscriptions', $data, true);
    $this->_load($data);
  }




  function next_contact_date ($report_type="all") {
    $this->load->model('orders');
    $this->load->helper('automated');

    $data =get_page_data();
    $data['selected_mi'] = 'report-next-contact-date';
    $data['sort_col'] = 'next_contact_ts';
    $data['sort_order'] = 'desc';
    $data['report_type'] = $report_type;

    $data['report_title'] = "Next Contact Date";
    if($report_type == 'calls') {
      $data['report_title'] = "Next Contact - Calls";
    }
    else  if($report_type == 'emails') {
      $data['report_title'] = "Next Contact - Emails";
    }
    else if($report_type == 'platinum') {
      $data['report_title'] = "Next Contact - Platinum";
    }



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('contact_date_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('contact_date_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('contact_date_filter_dmy');




    $uris = array('report',  'next_contact_date', $report_type, 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('next_contact_date_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('next_contact_date_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('next_contact_date_sort_col');
    $sort_order = $this->session->userdata('next_contact_date_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = get_next_contact_report_criteria($filter_ts, $report_type);



    $cols = array("id", "company","shipping_country", "account_type", "next_contact_ts", "total_closed", "total_spend", "lapsed_stage", "latest_order_closed_ts");

    $offset = $page - 1;



    $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "","", $cols, $criteria);
    //foreach ($data["records"] as $record) {
    // $record->closed_order_total =  $this->orders->count_closed( $record->id);
    //}



    $data['total_rows']= $this->customers->count_records("", "", "", $criteria);


    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/next_contact_date', $data, true);

    $this->_load($data);
  }


  function fleet_spend() {
    $this->load->model('items');
    $data =get_page_data();
    $data['selected_mi'] = 'report-fleet-spend';
    $data['sort_col'] = 'company';
    $data['sort_order'] = 'asc';

    $data['filter_vehicle_types'] =  get_fleet_brand_names();


    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('report_filter_vehicle_type', "");
      }
      else {
        $filter_vehicle_type = $this->input->post("filter_vehicle_type");
        $this->session->set_userdata('report_filter_vehicle_type', $filter_vehicle_type);
      }

    }

    $data["filter_vehicle_type"] = $this->session->userdata('report_filter_vehicle_type');

    $uris = array('report',  'fleet_spend', 'page');
    $items_per_page = get_table_rows_per_page();



    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('fleet_spend_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('fleet_spend_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('fleet_spend_sort_col');
    $sort_order = $this->session->userdata('fleet_spend_sort_order');

    if (  $sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }



    $offset = $page - 1;
    $data["records"] = array();
    $data['total_rows']= 0;

    $search_text=""; $from_ts=""; $to_ts=""; $cols = array();
    $criteria= "";
    if($data["filter_vehicle_type"]) {

      $criteria = " ".$data["filter_vehicle_type"]." <> ''";

    }

    $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $search_text, $from_ts, $to_ts,  $cols, $criteria  );
    $data['total_rows']= $this->customers->count_records($search_text, $from_ts, $to_ts,  $criteria);




    $data['items_per_page'] = $items_per_page;
    $data['current_page'] = $page;;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data["customer_fleet_spends"] = array();

    $customer_ids = array();
    foreach ($data['records'] as $customer) {
      $customer_ids[] = $customer->id;
    }
    if(!empty($customer_ids)) {
      $items = $this->items->list_items_by_customer_id($customer_ids);
      foreach($customer_ids as $customer_id) {
        $data["customer_fleet_spends"][$customer_id] = get_spends_assoc($items, $customer_id);
      }
    }

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/fleet_spend', $data, true);
    $this->_load($data);
  }

  function product_fleet_spend() {
    $this->load->model('items');
    $data =get_page_data();
    $data['selected_mi'] = 'report-product-fleet-spend';
    $data['sort_col'] = 'company';
    $data['sort_order'] = 'asc';

    $data['filter_vehicle_types'] =  get_fleet_brand_names();

    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('report_filter_vehicle_type_product_fleet_spend', "");
      }
      else {
        $filter_vehicle_type = $this->input->post("filter_vehicle_type");
        $this->session->set_userdata('report_filter_vehicle_type_product_fleet_spend', $filter_vehicle_type);
      }

    }

    $data["filter_vehicle_type"] = $this->session->userdata('report_filter_vehicle_type_product_fleet_spend');

    $uris = array('report',  'product_fleet_spend', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('product_fleet_spend_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('product_fleet_spend_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('product_fleet_spend_sort_col');
    $sort_order = $this->session->userdata('product_fleet_spend_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;
    $data["records"] = array();
    $data['total_rows']= 0;
    $search_text=""; $from_ts=""; $to_ts=""; $cols = array();
    $criteria= "";
    if($data["filter_vehicle_type"]) {

      $criteria = " ".$data["filter_vehicle_type"]." <> ''";

    }

    $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $search_text, $from_ts, $to_ts,  $cols, $criteria);
    $data['total_rows']= $this->customers->count_records($search_text, $from_ts, $to_ts,  $criteria);






    $data['items_per_page'] = $items_per_page;
    $data['current_page'] = $page;;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data["brand_assoc"] = array();
    $data["brand_category_totals_assoc"] = array();
    $data["brand_totals_assoc"] = array();
    $data["brand_spends"] = array();

    $customer_ids = array();
    foreach ($data['records'] as $customer) {
      $customer_ids[] = $customer->id;
    }
    if(!empty($customer_ids)) {
      $items = $this->items->list_items_by_customer_id($customer_ids);
      foreach($customer_ids as $customer_id) {
        $arr = get_usage_assoc($items, $customer_id);
        $data["brand_assoc"][$customer_id] = $arr["brand_assoc"];
        $data["brand_category_totals_assoc"][$customer_id] = $arr["brand_category_totals_assoc"];
        $data["brand_totals_assoc"][$customer_id] = $arr["brand_totals_assoc"];
        $data["brand_spends"][$customer_id]  = $arr["brand_spends"];

      }
    }

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/product_fleet_spend', $data, true);

    $this->_load($data);
  }

  function account_review_date () {
    $this->load->model('orders');
    $data =get_page_data();
    $data['selected_mi'] = 'report-account-review-date';
    $data['sort_col'] = 'account_review_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('account_review_date_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('account_review_date_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('account_review_date_filter_dmy');




    $uris = array('report',  'account_review_date', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('account_review_date_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('account_review_date_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('account_review_date_sort_col');
    $sort_order = $this->session->userdata('account_review_date_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "account_review_ts >= '$filter_ts' AND account_review_ts <> '0' AND account_review_completed=".VALUE_NO;


    $cols = array("id", "company", "account_type", "account_review_ts", "total_closed");

    $offset = $page - 1;

    $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "","", $cols, $criteria);
    $data['total_rows']= $this->customers->count_records("", "", "", $criteria);


    // foreach ($data["records"] as $record) {
    //  $record->closed_order_total =  $this->orders->count_closed( $record->id);
    //  }


    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/account_review_date', $data, true);

    $this->_load($data);
  }

  function next_performance_review_date () {

    $data =get_page_data();
    $data['selected_mi'] = 'report-next-performance-review-date';
    $data['sort_col'] = 'next_performance_review_date';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('next_performance_review_date_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('next_performance_review_date_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('next_performance_review_date_filter_dmy');




    $uris = array('report',  'next_performance_review_date', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('next_performance_review_date_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('next_performance_review_date_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('next_performance_review_date_sort_col');
    $sort_order = $this->session->userdata('next_performance_review_date_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ymd = $data["filter_dmy"] ? date('Y-m-d', strtotime($data["filter_dmy"])) : 0;
    $criteria = "next_performance_review_date >= '$filter_ymd' AND next_performance_review_date > '1970-01-01' ";


    $cols = array("id", "company", "next_performance_review_date");

    $offset = $page - 1;

    $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "","", $cols, $criteria);
    $data['total_rows']= $this->customers->count_records("", "", "", $criteria);


    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/next_performance_review_date', $data, true);

    $this->_load($data);
  }


  function welcome_call_date () {

    $data =get_page_data();
    $data['selected_mi'] = 'report-welcome-call-date';
    $data['sort_col'] = 'welcome_call_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('welcome_call_date_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('welcome_call_date_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('welcome_call_date_filter_dmy');




    $uris = array('report',  'welcome_call_date', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('welcome_call_date_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('welcome_call_date_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('welcome_call_date_sort_col');
    $sort_order = $this->session->userdata('welcome_call_date_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "welcome_call_ts >= '$filter_ts' AND welcome_call_ts <> '0' AND welcome_call_completed=".VALUE_NO;


    $cols = array("id", "company", "welcome_call_ts");

    $offset = $page - 1;

    $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "","", $cols, $criteria);
    $data['total_rows']= $this->customers->count_records("", "", "", $criteria);


    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/welcome_call_date', $data, true);

    $this->_load($data);
  }



  function callback_results () {
    $this->load->model('notes');
    $data =get_page_data();
    $data['selected_mi'] = 'report-callback-results';
    $data['sort_col'] = 'callback_result_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('callback_results_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('callback_results_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('callback_results_filter_dmy');




    $uris = array('report',  'callback_results', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('callback_results_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('callback_results_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('callback_results_sort_col');
    $sort_order = $this->session->userdata('callback_results_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "notes.callback_result_ts >= '$filter_ts' AND notes.callback_result_ts <> '0'";



    $offset = $page - 1;

    $data["records"] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "", $criteria);
    $data['total_rows']= $this->notes->count_records("", "", $criteria);



    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    //$data['page'] = $this->load->view('report/callback_results', $data, true);
    $data['title_block'] =  $this->load->view('report/callback/title_block', array('report_type'=>'customers'), true);
    $data['page'] = $this->load->view('report/callback/callback_results', $data, true);


    $this->_load($data);
  }

  function callback_results_enquiry () {
    $this->load->model('enquiry_notes');
    $data =get_page_data();
    $data['selected_mi'] = 'report-callback-results-enquiry';
    $data['sort_col'] = 'callback_result_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('callback_results_enquiry_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('callback_results_enquiry_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('callback_results_enquiry_filter_dmy');




    $uris = array('report',  'callback_results_enquiry', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('callback_results_enquiry_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('callback_results_enquiry_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('callback_results_enquiry_sort_col');
    $sort_order = $this->session->userdata('callback_results_enquiry_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "enquiry_notes.callback_result_ts >= '$filter_ts' AND enquiry_notes.callback_result_ts <> '0'";



    $offset = $page - 1;

    $data["records"] = $this->enquiry_notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "", $criteria);
    $data['total_rows']= $this->enquiry_notes->count_records("", "", $criteria);



    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['title_block'] =  $this->load->view('report/callback/title_block', array('report_type'=>'enquiries'), true);
    $data['page'] = $this->load->view('report/callback/callback_results_enquiry', $data, true);

    $this->_load($data);
  }

  function welcome_call_results () {
    $this->load->model('notes');
    $data =get_page_data();
    $data['selected_mi'] = 'report-welcome_call-results';
    $data['sort_col'] = 'welcome_call_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('welcome_call_results_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('welcome_call_results_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('welcome_call_results_filter_dmy');




    $uris = array('report',  'welcome_call_results', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('welcome_call_results_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('welcome_call_results_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('welcome_call_results_sort_col');
    $sort_order = $this->session->userdata('welcome_call_results_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "notes.welcome_call_ts >= '$filter_ts' AND notes.welcome_call_ts <> '0'";



    $offset = $page - 1;

    $data["records"] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "", $criteria);
    $data['total_rows']= $this->notes->count_records("", "", $criteria);



    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['page'] = $this->load->view('report/welcome_call_results', $data, true);

    $this->_load($data);
  }

  function lapsed_call_results () {
    $this->load->model('notes');
    $data =get_page_data();
    $data['selected_mi'] = 'report-lapsed_call-results';
    $data['sort_col'] = 'lapsed_call_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('lapsed_call_results_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('lapsed_call_results_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('lapsed_call_results_filter_dmy');




    $uris = array('report',  'lapsed_call_results', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('lapsed_call_results_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('lapsed_call_results_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('lapsed_call_results_sort_col');
    $sort_order = $this->session->userdata('lapsed_call_results_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "notes.lapsed_call_ts >= '$filter_ts' AND notes.lapsed_call_ts <> '0'";



    $offset = $page - 1;

    $data["records"] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "", $criteria);
    $data['total_rows']= $this->notes->count_records("", "", $criteria);



    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['page'] = $this->load->view('report/lapsed_call_results', $data, true);

    $this->_load($data);
  }


  function marketing_call_results () {
    $this->load->model('notes');
    $data =get_page_data();
    $data['selected_mi'] = 'report-marketing_call-results';
    $data['sort_col'] = 'marketing_call_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('marketing_call_results_filter_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('marketing_call_results_filter_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('marketing_call_results_filter_dmy');




    $uris = array('report',  'marketing_call_results', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('marketing_call_results_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('marketing_call_results_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('marketing_call_results_sort_col');
    $sort_order = $this->session->userdata('marketing_call_results_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "notes.marketing_call_ts >= '$filter_ts' AND notes.marketing_call_ts <> '0'";



    $offset = $page - 1;

    $data["records"] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "", $criteria);
    $data['total_rows']= $this->notes->count_records("", "", $criteria);



    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['page'] = $this->load->view('report/marketing_call_results', $data, true);

    $this->_load($data);
  }



  function welcome_call_spend() {
    $this->load->model('notes');
    $this->load->model('orders');
    $this->load->model('items');

    $data =get_page_data();
    $data['selected_mi'] = 'report-welcome-call-spend';
    $data['sort_col'] = 'welcome_call_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('welcome_call_spend_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('welcome_call_spend_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('welcome_call_spend_dmy');




    $uris = array('report',  'welcome_call_spend', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('welcome_call_spend_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('welcome_call_spend_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('welcome_call_spend_sort_col');
    $sort_order = $this->session->userdata('welcome_call_spend_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "notes.welcome_call_ts >= '$filter_ts' AND notes.welcome_call_ts <> '0'";



    $offset = $page - 1;

    $data["records"] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "", $criteria);
    $data['total_rows']= $this->notes->count_records("", "", $criteria);

    foreach ($data["records"] as $record) {
      // $record->spend = $this->items->get_customer_spend($record->customer_id, $record->welcome_call_ts);
      $record->last_order_closed_ts = $this->orders->get_latest_order_closed_ts($record->customer_id);
    }




    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['page'] = $this->load->view('report/welcome_call_spend', $data, true);

    $this->_load($data);
  }

  function lapsed_call_spend() {
    $this->load->model('notes');
    $this->load->model('orders');
    $this->load->model('items');

    $data =get_page_data();
    $data['selected_mi'] = 'report-lapsed-call-spend';
    $data['sort_col'] = 'lapsed_call_ts';
    $data['sort_order'] = 'desc';



    $page = 1;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("clear")) {
        $this->session->set_userdata('lapsed_call_spend_dmy', "");
      }
      else {
        $filter_dmy = $this->input->post("filter_dmy");
        $this->session->set_userdata('lapsed_call_spend_dmy', $filter_dmy);
      }

    }
    $data["filter_dmy"] = $this->session->userdata('lapsed_call_spend_dmy');




    $uris = array('report',  'lapsed_call_spend', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('lapsed_call_spend_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('lapsed_call_spend_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('lapsed_call_spend_sort_col');
    $sort_order = $this->session->userdata('lapsed_call_spend_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }

    $filter_ts = $data["filter_dmy"] ? strtotime($data["filter_dmy"]) : 0;
    $criteria = "notes.lapsed_call_ts >= '$filter_ts' AND notes.lapsed_call_ts <> '0'";



    $offset = $page - 1;

    $data["records"] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "", $criteria);
    $data['total_rows']= $this->notes->count_records("", "", $criteria);

    foreach ($data["records"] as $record) {
      // $record->spend = $this->items->get_customer_spend($record->customer_id, $record->lapsed_call_ts);
      $record->last_order_closed_ts = $this->orders->get_latest_order_closed_ts($record->customer_id);
      $record->open_order_count = $this->orders->count_open($record->customer_id);
    }




    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['page'] = $this->load->view('report/lapsed_call_spend', $data, true);

    $this->_load($data);
  }





  public function mc_campaigns() {
    $this->load->helper("mailchimp");
    $data =get_page_data();
    $data['selected_mi'] = 'report-mc-campaigns';



    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('mc_campaigns_date_from_dmy', "");
        $this->session->set_userdata('mc_campaigns_date_to_dmy', "");
      }
      else {
        $date_from_dmy = $this->input->post("date_from_dmy");
        $this->session->set_userdata('mc_campaigns_date_from_dmy', $date_from_dmy);

        $date_to_dmy = $this->input->post("date_to_dmy");
        $this->session->set_userdata('mc_campaigns_date_to_dmy', $date_to_dmy);
      }
    }

    $data["date_from_dmy"] = $this->session->userdata('mc_campaigns_date_from_dmy');
    $data["date_to_dmy"] = $this->session->userdata('mc_campaigns_date_to_dmy');


    $data['sort_col'] = 'send_time';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('report',  'mc_campaigns', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('mc_campaigns_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('mc_campaigns_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('mc_campaigns_sort_col');
    $sort_order = $this->session->userdata('mc_campaigns_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;
    $margin_secs = 24*60*60 - 1;
    $from_ts = $data["date_from_dmy"] ? strtotime($data["date_from_dmy"])  : '';
    $to_ts = $data["date_to_dmy"] ? strtotime($data["date_to_dmy"]) + $margin_secs : '';

    $data["records"] = array();
    $data['total_rows'] =0;
    $resp = fetch_mc_campaigns($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $from_ts, $to_ts);


    if(!$resp || !isset($resp->campaigns)) {
      loge ("Something failed, error while fetching mailchimp campaigns : ".print_r($resp, true));
    }else {

      foreach ($resp->campaigns as $campaign) {
        $o = new StdClass;
        $o->id = $campaign->id;
        $o->title = $campaign->settings->title ? $campaign->settings->title : $campaign->settings->subject_line ;
        $o->send_time = $campaign->send_time;
        $data["records"][] = $o;

      }

      $data['total_rows'] = $resp->total_items;

    }




    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();
    $data['page'] = $this->load->view('report/mc_campaigns', $data, true);
    $this->_load($data);
  }

  function spend_since_campaign($campaign_id = '', $campaign_send_ts=0) {
    $this->load->model("items");
    $this->load->model("orders");
    $this->load->helper("mailchimp");

    $data =get_page_data();
    $data['selected_mi'] = 'report-mc-campaigns';
    $data['sort_col'] = '';
    $data['sort_order'] = '';

    if(!$campaign_id) {
      set_flash_message('Campaign identifier not defined.');
      redirect('report/mc_campaigns');
    }
    $data["campaign_id"] = $campaign_id;
    $data["campaign_send_ts"] = $campaign_send_ts;

    $data["campaign_title"] = "";

    $info_resp = get_mc_campaign_info($campaign_id);
    if($info_resp && isset($info_resp->settings)) {
      $data["campaign_title"] = $info_resp->settings->title ? $info_resp->settings->title : $info_resp->settings->subject_line;
    }






    $page = 1;


    $uris = array('report',  'spend_since_campaign', $campaign_id, $campaign_send_ts, 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }


    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('spend_since_campaign_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('spend_since_campaign_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('spend_since_campaign_sort_col');
    $sort_order = $this->session->userdata('spend_since_campaign_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }


    $offset = $page - 1;

    $data["records"] = array();
    $data['total_rows'] =0;
    $resp = fetch_mc_campaign_sent_to ($campaign_id, $offset*$items_per_page, $items_per_page);

    if(!$resp || !isset($resp->total_items)) {
      loge ("Something failed, error while fetching mailchimp campaign sent-to : ".print_r($resp, true));
    }else {

      foreach ($resp->sent_to as $sent_to) {
        $customer = $this->customers->get_by_email($sent_to->email_address, array('id', 'company'));
        if(is_null($customer)) {
          continue;
        }
        $o = new StdClass;
        $o->company_name = $customer->company;
        $o->email = $sent_to->email_address;
        $o->customer_id = $customer->id;
        $o->customer_total_spend = $this->items->get_customer_spend($customer->id, $campaign_send_ts);
        $o->email_open_count = $sent_to->open_count;
        $o->open_order_count = $this->orders->count_open($customer->id);



        $data["records"][] = $o;

      }

      $data['total_rows'] = $resp->total_items;

    }





    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['page'] = $this->load->view('report/spend_since_campaign', $data, true);

    $this->_load($data);
  }

  function traffic_lights() {
    $this->load->model('orders');

    $data =get_page_data();
    $data['selected_mi'] = 'report-traffic-lights';
    $data['sort_col'] = 'max_closed_ts';
    $data['sort_order'] = 'desc';



    $page = 1;





    $uris = array('report',  'traffic_lights', 'page');
    $items_per_page = get_table_rows_per_page();


    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }
    //var_dump($page);
    //exit();

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('traffic_lights_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('traffic_lights_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('traffic_lights_sort_col');
    $sort_order = $this->session->userdata('traffic_lights_sort_order');

    if ($sort_col) {
      $data['sort_col'] =   $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] =$sort_order;
    }



    $offset = $page - 1;

    $data["records"] = $this->orders->list_latest_closed_orders($offset*$items_per_page, $items_per_page, $sort_col,$sort_order );
    $data['total_rows']= $this->orders->count_latest_closed_orders();

    foreach ($data["records"]  as $record) {
      $orders_with_service_types = $this->orders->list_closed_dates_and_service_types($record->customer_id);
      $o = get_customer_score($orders_with_service_types);
      $record->traffic_light = $o->traffic_light;
      $record->traffic_light_color = $o->traffic_light_color;
      $record->open_order_count = $this->orders->count_open($record->customer_id);
      $record->score_grade = $o->score_grade;
      $record->avg_days_per_order = $o->avg_days_per_order;
      $record->days_since_last_order = $o->days_since_last_order;


    }





    $data['items_per_page'] = $items_per_page;
    $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;
    $data['num_display_entries'] = 3;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['legend_block'] = $this->load->view('report/legend_block_traffic_lights', $data, true);
    $data['page'] = $this->load->view('report/traffic_lights', $data, true);

    $this->_load($data);
  }

  public function email_open() {
    $this->load->model('campaign_messages');

    $data =get_page_data();
    $data['selected_mi'] = 'report-email-open';

    $data['sort_col'] = 'modified';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('report',  'email_open', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('email_open_report_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('email_open_report_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('email_open_report_sort_col');
    $sort_order = $this->session->userdata('email_open_report_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;

    $data["records"] = $this->campaign_messages->list_sent_customer_messages_by_campaign_type($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);



    $data['total_rows']= $this->campaign_messages->count_sent_customer_messages_by_campaign_type();

    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['page'] = $this->load->view('report/email_open', $data, true);
    $this->_load($data);
  }

  public function product_codes() {
    $this->load->model('items');
    $this->load->model('excluded_parts');


    $data =get_page_data();
    $data['selected_mi'] = 'report-product_codes';

    $data['sort_col'] = 'part_number';
    $data['sort_order'] = 'asc';

    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('product_code_search_text', "");
      }
      else {
        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('product_code_search_text', trim($search_text));
      }

    }

    $data["search_text"] = $this->session->userdata('product_code_search_text');



    $page = 1;

    $uris = array('report',  'product_codes', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('product_codes_report_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('product_codes_report_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('product_codes_report_sort_col');
    $sort_order = $this->session->userdata('product_codes_report_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;
    $skip_excludes = true;
    $excluded_part_numbers = $this->excluded_parts->list_part_numbers();

    $data["records"] = $this->items->list_product_codes($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $skip_excludes, $excluded_part_numbers, $data["search_text"]);


    $data['total_rows']= $this->items->count_product_codes($skip_excludes, $excluded_part_numbers, $data["search_text"]);

    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['script_block'] = $this->load->view('report/script', array(), true);

    $data['search_action_url'] = site_url('report/product_codes/');
    $data['search_hint'] = 'Search by part number, part name, make, model, year.';
    $data['search_block'] = $this->load->view('report/search/search_block', $data, true);

    $data['page'] = $this->load->view('report/product_codes', $data, true);
    $this->_load($data);
  }

  public function part_numbers() {
    $this->load->model('items');
    $this->load->model('excluded_parts');


    $data =get_page_data();
    $data['selected_mi'] = 'report-part_numbers';

    $data['sort_col'] = 'part_number';
    $data['sort_order'] = 'asc';

    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('part_number_search_text', "");
      }
      else {
        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('part_number_search_text', trim($search_text));
      }

    }

    $data["search_text"] = $this->session->userdata('part_number_search_text');

    $page = 1;

    $uris = array('report',  'part_numbers', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('part_numbers_report_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('part_numbers_report_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('part_numbers_report_sort_col');
    $sort_order = $this->session->userdata('part_numbers_report_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;
    $skip_excludes = true;
    $excluded_part_numbers = $this->excluded_parts->list_part_numbers();


    $data["records"] = $this->items->list_part_numbers_for_report($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $skip_excludes, $excluded_part_numbers, $data["search_text"]);

    /*
    foreach ($data["records"] as $record) {
    $record->number_of_makes =  $this->items->count_vehicle_makes_having_part_number($record->part_number);
    $record->max_min_price_arr =  $this->items->get_max_min_price0($record->part_number);
  }*/

  $data['total_rows']= $this->items->count_part_numbers_for_report($skip_excludes, $excluded_part_numbers, $data["search_text"]);

  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
  $data['script_block'] = $this->load->view('report/script', array(), true);

  $data['search_action_url'] = site_url('report/part_numbers/');
  $data['search_hint'] = 'Search by part number, part name, term, vehicle type.';
  $data['search_block'] = $this->load->view('report/search/search_block', $data, true);

  $data['page'] = $this->load->view('report/part_numbers', $data, true);
  $this->_load($data);
}


public function frequency_amber() {
  $this->load->model('customers');

  $data =get_page_data();
  $data['selected_mi'] = 'report-frequency-amber';

  $data['sort_col'] = 'created';
  $data['sort_order'] = 'desc';

  $page = 1;

  $uris = array('report',  'frequency_amber', 'page');
  $items_per_page =  get_table_rows_per_page();
  $get = $this->uri->uri_to_assoc(3);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
    $this->session->set_userdata('frequency_amber_report_sort_col', $get['sort_col']);
  }

  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
    $this->session->set_userdata('frequency_amber_report_sort_order', $get['sort_order']);
  }


  $sort_col = $this->session->userdata('frequency_amber_report_sort_col');
  $sort_order = $this->session->userdata('frequency_amber_report_sort_order');

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }

  $offset = $page - 1;

  $criteria =  " delay_percent >= '9' AND  delay_percent <= '11' ";

  $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], "", "", "", array(), $criteria);


  foreach ($data["records"] as $record) {
    $o = get_customer_score_by_customer_id($record->id);
    $record->score_badge = get_score_badge($o->score, $o->traffic_light_color);
    //$o = get_customer_performance_and_style($record->id);

    $o = get_performance_score_style($record->performance_score);
    $record->performance_badge = get_score_badge($record->performance_score, $o->color);

  }


  $data['total_rows']= $this->customers->count_records("","", "",  $criteria);

  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['legend_block'] = $this->load->view('report/legend_block_frequency_amber', $data, true);
  $data['page'] = $this->load->view('report/frequency_amber', $data, true);
  $this->_load($data);
}

function notes_history() {
  $this->load->model('notes');

  $data =get_page_data();
  $data['selected_mi'] = 'report-notes-history';



  if ($this->input->server('REQUEST_METHOD') === 'POST') {
    if($this->input->post("clear")) {
      $this->session->set_userdata('notes_history_date_from_dmy', "");
      $this->session->set_userdata('notes_history_date_to_dmy', "");
    }
    else {
      $date_from_dmy = $this->input->post("date_from_dmy");
      $this->session->set_userdata('notes_history_date_from_dmy', $date_from_dmy);

      $date_to_dmy = $this->input->post("date_to_dmy");
      $this->session->set_userdata('notes_history_date_to_dmy', $date_to_dmy);
    }
  }

  $data["date_from_dmy"] = $this->session->userdata('notes_history_date_from_dmy');
  $data["date_to_dmy"] = $this->session->userdata('notes_history_date_to_dmy');


  $data['sort_col'] = 'created';
  $data['sort_order'] = 'desc';

  $page = 1;

  $uris = array('report',  'notes_history', 'page');
  $items_per_page = get_table_rows_per_page();

  $get = $this->uri->uri_to_assoc(3);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $this->session->set_userdata('notes_history_sort_col', $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $this->session->set_userdata('notes_history_sort_order', $get['sort_order']);
  }


  $sort_col = $this->session->userdata('notes_history_sort_col');
  $sort_order = $this->session->userdata('notes_history_sort_order');

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }

  $offset = $page - 1;
  $margin_secs = 24*60*60 - 1;
  $from_ts = $data["date_from_dmy"] ? strtotime($data["date_from_dmy"])  : '';
  $to_ts = $data["date_to_dmy"] ? strtotime($data["date_to_dmy"]) + $margin_secs : '';

  $customer_id="";
  $callback_required="";
  $cond1 = "";
  $cond2 = "";

  if($from_ts) {
    $cond1 = "unix_timestamp (notes.created) >= $from_ts";
  }
  if($to_ts) {
    $cond2 = "unix_timestamp (notes.created) <= $to_ts";
  }

  $criteria = "$cond1$cond2";
  if($cond1 && $cond2) {
    $criteria = "$cond1 AND $cond2";
  }


  $data["records"] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $sort_col, $sort_order, $callback_required, $customer_id, $criteria);

  $data['total_rows']= $this->notes->count_records($callback_required, $customer_id, $criteria);



  $data['items_per_page'] = $items_per_page;
  $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;
  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;
  $data['num_display_entries'] = 3;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['customer_view_url'] = get_customer_view_url();
  $data['page'] = $this->load->view('report/notes_history', $data, true);
  $this->_load($data);

}


public function catalog_sent_dates($report_type="customer_report") {
  $this->load->model('catalog_requests');
  $this->load->helper('catalog');

  $data =get_page_data();
  $data['selected_mi'] = 'report-catalog-sent-dates';
  $data['report_type'] = $report_type;




  $page = 1;

  $uris = array('report',  'catalog_sent_dates', $report_type, 'page');
  $items_per_page = get_table_rows_per_page();

  $get = $this->uri->uri_to_assoc(4);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $this->session->set_userdata('catalog_sent_dates_sort_col_'.$report_type, $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $this->session->set_userdata('catalog_sent_dates_sort_order_'.$report_type, $get['sort_order']);
  }


  $sort_col = $this->session->userdata('catalog_sent_dates_sort_col_'.$report_type);
  $sort_order = $this->session->userdata('catalog_sent_dates_sort_order_'.$report_type);

  $data['sort_col'] = 'catalog_requests.sent_ts';
  if($report_type == 'customer_not_sent_report') {
    $data['sort_col'] = "customers.id";
  }
  else if($report_type == 'customers_last_catalog_report') {
    $data['sort_col'] = "latest_sent_ts";
  }
  $data['sort_order'] = 'desc';

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
    if($report_type == 'customers_last_catalog_report' && $data['sort_col'] == 'sent_ts') {
      $data['sort_col'] = "latest_sent_ts";
    }
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }

  $offset = $page - 1;

  $data['records'] = array();
  $data['total_rows'] = 0;
  if($report_type == 'customer_report' ) {

    $data['records'] = $this->catalog_requests->list_records_for_customer_report($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);
    foreach ($data['records'] as $record) {
      $record = catalog_update_customer_fleet_and_performance($record);

    }
    $data['total_rows'] = $this->catalog_requests->count_records_for_customer_report();

  }
  else if($report_type == 'customers_last_catalog_report') {
    $data['records'] = $this->catalog_requests->list_records_for_customers_last_catalog_report($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);

    foreach ($data['records'] as $record) {
      $record = catalog_update_customer_fleet_and_performance($record);
      $o = $this->catalog_requests->get_latest_sent_record($record->customer_id);
      $record->latest_template_name = is_null($o) ? '': $o->template_name;

    }
    $data['total_rows'] = $this->catalog_requests->count_records_for_customers_last_catalog_report();

  }
  else if($report_type == 'non_customer_report') {
    $data['records'] = $this->catalog_requests->list_records_for_non_customer_report($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);
    $data['total_rows'] = $this->catalog_requests->count_records_for_non_customer_report();

  }
  else {  //customer_not_sent_report
    $catalog_sent_customer_ids = $this->catalog_requests->list_customer_ids_from_catalogs_sent();

    $data['records'] = $this->customers->list_records_catalog_not_sent($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $catalog_sent_customer_ids );
    foreach ($data['records'] as $record) {
      /*$record->customer_fleets = get_customer_fleets($record);
      $o = get_customer_score_by_customer_id($record->id);
      $record->customer_score_badge = $o->score;

      $o = get_performance_score_style($record->performance_score);
      $record->performance_badge = get_score_badge($record->performance_score, $o->color);
      */
      $record->customer_id = $record->id;
      $record = catalog_update_customer_fleet_and_performance($record);

    }

    $data['total_rows'] = $this->customers->count_records_catalog_not_sent($catalog_sent_customer_ids);
  }








  $data['items_per_page'] = $items_per_page;
  $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;
  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;
  $data['num_display_entries'] = 3;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['customer_view_url'] = get_customer_view_url();
  $data['report_block'] = $this->load->view("report/catalog_sent_dates/".$report_type, $data, true);

  $data['page'] = $this->load->view("report/catalog_sent_dates/main", $data, true);
  $this->_load($data);
}


public function job_notes() {
  $this->load->model('orders');
  $this->load->model('items');
  $this->load->model('fixably_notes');

  $data =get_page_data();
  $data['selected_mi'] = 'report-job-notes';

  $data['sort_col'] = 'modified';
  $data['sort_order'] = 'desc';

  $page = 1;

  $uris = array('report',  'job_notes', 'page');
  $items_per_page = get_table_rows_per_page();
  $get = $this->uri->uri_to_assoc(3);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
    $this->session->set_userdata('job_notes_report_sort_col', $get['sort_col']);
  }

  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
    $this->session->set_userdata('job_notes_report_sort_order', $get['sort_order']);
  }


  $sort_col = $this->session->userdata('job_notes_report_sort_col');
  $sort_order = $this->session->userdata('job_notes_report_sort_order');

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }

  $offset = $page - 1;

  $filter = array('is_closed' => VALUE_YES, 'is_draft' => VALUE_NO);
  $cols = array('id', 'make');

  $data["records"] = $this->orders->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $filter, $cols);

foreach ($data["records"] as $record) {
  $items = $this->items->list_order_part_numbers_name_and_quantity($record->id, $this->config->item("order_item_exclude_patterns"));
  $record->parts = array();
  $record->part_numbers = array();
  $record->part_names = array();
  foreach ($items as $item) {
    $record->parts[] = $item->part_number. " ~ ".$item->name;
    $record->part_numbers[] = $item->part_number;
    $record->part_names[] = $item->name;
  }
  $record->diagnosis_notes = $this->fixably_notes->list_notes_for_order($record->id, array('diagnosis'));
  $record->resolution_notes = $this->fixably_notes->list_notes_for_order($record->id, array('resolution'));
  $record->detailed_notes = $this->fixably_notes->list_notes_for_order($record->id, array('detailed'));
}

  $data['total_rows']= $this->orders->count_records($filter);

  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['page'] = $this->load->view('report/job_notes', $data, true);
  $this->_load($data);
}

public function fleet_additions() {
  $this->load->model('fleet_additions');
  $this->load->model('catalog_requests');
  $this->load->helper('automated');

  $data =get_page_data();
  $data['selected_mi'] = 'report-fleet-additions';

  $data['cbx_value_key'] = 'fleet_addition';

  if ($this->input->server('REQUEST_METHOD') === 'POST') {

    if($this->input->post("delete_fleet_additions")) {
       $selected_fleet_addition_ids = get_selected_entity_ids($data['cbx_value_key']);
       if(empty($selected_fleet_addition_ids)) {
        set_flash_message("Select fleet additions.");
      }
      else {
        $this->fleet_additions->delete_bulk($selected_fleet_addition_ids);
        clear_selected_entity_ids($data['cbx_value_key']);
        set_flash_message("Deleted fleet additions: ".@implode(", ", $selected_fleet_addition_ids));
      }

      redirect('report/fleet_additions');
    }


  }



  $data['sort_col'] = 'fleet_additions.created';
  $data['sort_order'] = 'desc';

  $page = 1;

  $uris = array('report',  'fleet_additions', 'page');
  $items_per_page = get_table_rows_per_page();

  $get = $this->uri->uri_to_assoc(3);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $this->session->set_userdata('fleet_additions_sort_col', $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $this->session->set_userdata('fleet_additions_sort_order', $get['sort_order']);
  }


  $sort_col = $this->session->userdata('fleet_additions_sort_col');
  $sort_order = $this->session->userdata('fleet_additions_sort_order');

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }

  $offset = $page - 1;

 //var_dump($this->fleet_additions->xxx());
 //exit();

  $data["records"] = $this->fleet_additions->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);

  $vehicle_make_label_assoc = get_vehicle_make_label_assoc();

  foreach ($data["records"] as $record) {
    $fleet_additions = @explode(",", $record->added_vehicle_types);

    $fleet_additions = array_map( function ($f) {
      return in_array($f, array('man', 'daf'))? strtoupper($f) : ucfirst($f);
    }, $fleet_additions);

    $record->fleet_additions = @implode(", ", $fleet_additions );

    $o = get_customer_score_by_customer_id($record->id);
    $record->score_badge = get_score_badge($o->score, $o->traffic_light_color);

    $o = get_performance_score_style($record->performance_score);
    $record->performance_badge = get_score_badge($record->performance_score, $o->color);



    $customer_id = $record->id;
    $days_60_secs = 60*24*60*60;
    $vehicle_make_ids = $this->catalog_requests->get_catalog_template_vehicle_make_ids_sent_after_ts($customer_id, time() - $days_60_secs);

    $record->has_catalog_linked_to_vehicle_make = false;
    if(!empty($vehicle_make_ids)) {
      $fleet_additions_lower_case = array_map('strtolower', $fleet_additions);

      foreach ($vehicle_make_ids as $vehicle_make_id) {
        if(isset($vehicle_make_label_assoc[$vehicle_make_id])) {
          $vehicle_make = $vehicle_make_label_assoc[$vehicle_make_id];
          if(in_array(strtolower($vehicle_make), $fleet_additions_lower_case)) {
            $record->has_catalog_linked_to_vehicle_make = true;
            break;
          }
        }
      }

    }

  }


  $data['total_rows']= $this->fleet_additions->count_records();


  $data['items_per_page'] = $items_per_page;
  $data['pagination_link_db'] = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;
  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;
  $data['num_display_entries'] = 3;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['script_block'] = $this->load->view('report/script_fleet_additions', array(), true);

  $data['page'] = $this->load->view('report/fleet_additions', $data, true);
  $this->_load($data);
}



}
