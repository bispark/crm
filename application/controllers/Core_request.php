<?php
/*
 * Created on January 17, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Core_request extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
   }


   public function index()
   {
     $data =get_page_data();
    $data['selected_mi'] = 'core_request';
     $this->load->model('supplier_requests');
     $this->load->model('orders');
     $this->load->helper('core_request');


     $show_all_customer_cbx = false;
     $customer_id = "";
     $uris = array( 'core_request', 'index', 'page');
     $data = get_core_request_page_data ($data, $uris, $show_all_customer_cbx, $customer_id) ;


     /*
     $data['sort_col'] = 'supplier_requests.modified';
     $data['sort_order'] = 'desc';

     if ($this->input->server('REQUEST_METHOD') === 'POST') {


       if($this->input->post("filter_all_customers")) {
         $show_all_customers = $this->input->post("show_all_customers");
         $this->session->set_userdata('supplier_request_show_all_customers', $show_all_customers);

       }

       if($this->input->post("clear")) {
         $this->session->set_userdata('supplier_request_filter_status_id', "");
       }
       else {
         $filter_status_id = $this->input->post("filter_status_id");
         $this->session->set_userdata('supplier_request_filter_status_id', $filter_status_id);
       }

     }
     $data["filter_status_id"] = $this->session->userdata('supplier_request_filter_status_id');
     $data["show_all_customers"] = $this->session->userdata('supplier_request_show_all_customers');


     $page = 1;

     //$uris = array( 'customer', 'details', $customer_id, 'core_request', 'page');
     $uris = array( 'core_request','index', 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('core_request_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('core_request_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('core_request_sort_col');
     $sort_order = $this->session->userdata('core_request_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;

     $callback_required = "";

     $data['has_open_orders'] = false; //$this->orders->count_open($customer_id) > 0;
     $for_customer_id = ""; // $data["show_all_customers"] ? '' : $customer_id;

     $data['records'] = $this->supplier_requests->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $for_customer_id, $data["filter_status_id"]);


     $data['total_rows'] = $this->supplier_requests->count_records( $for_customer_id, $data["filter_status_id"]);
     $data['total_rows_all'] = $this->supplier_requests->count_records( $for_customer_id);


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;


     $data['script_block'] = $this->load->view('customer/core_requests/script_core_request', array(), true);
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     */


     $data['page'] =   $this->load->view('core_request/list_core_requests', $data, true);

     $this->_load($data);
   }

   function view_supplier_request($supplier_request_id) {
     check_non_engineer_logged_in();
     $this->load->helper('core_request');

     $data =get_page_data();
     $data['selected_mi'] = 'core_request';
     $redirect_url = "core_request/index";
     $data = get_supplier_request_view_data($data,$supplier_request_id, $redirect_url);
     $data['send_href_url'] = site_url('core_request/send_supplier_request/'.$supplier_request_id);

     $data['page'] = $this->load->view('customer/core_requests/supplier_request_view', $data, true);

     $this->_load($data);
   }
   function send_supplier_request($supplier_request_id) {
     check_non_engineer_logged_in();
     $this->load->helper('core_request');

     $redirect_url = 'core_request';

     core_request_send_supplier_request( $supplier_request_id, $redirect_url);
   }


 }
