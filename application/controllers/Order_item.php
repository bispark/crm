<?php
/*
 * Created on April 12, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Order_item extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->model('orders');
     $this->load->model('items');
     $this->load->model('excluded_parts');
     $this->load->model('vehicle_details');
     $this->load->model('products');
     $this->load->model('parts');
   }

   public function index() {
     return $this->list_line_items();
   }

   public function list_line_items()
   {
     $data =get_page_data();
     $data['selected_mi'] = 'order_item';
     $data['sort_col'] = 'items.created';
     $data['sort_order'] = 'desc';

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {
         $this->session->set_userdata('line_item_search_text', "");
       }
       else {
         $search_text = $this->input->post("search_text");
         $this->session->set_userdata('line_item_search_text', trim($search_text));
       }

     }

     $data["search_text"] = $this->session->userdata('line_item_search_text');


     $page = 1;


     $uris = array('order_item', 'list_line_items', 'page');
     $items_per_page =  get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('line_item_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('line_item_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('line_item_sort_col');
     $sort_order = $this->session->userdata('line_item_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }




     $offset = $page - 1;
     $skip_excludes = true;
     $excluded_part_numbers = $this->excluded_parts->list_part_numbers();

     $data['records'] = $this->items->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"], $skip_excludes, $excluded_part_numbers);

     foreach ($data['records'] as $record) {
       $record->vehicle_details = null;
       if($record->chassis_number) {
        $record->vehicle_details = $this->vehicle_details->get_by_vin($record->chassis_number);
       }
       else if($record->reg_number) {
         $record->vehicle_details = $this->vehicle_details->get_by_vrm($record->reg_number);
       }


       $record->product =  $this->products->get_by_part_number($record->part_number);
     }

     $total_rows = $this->items->count_records($data["search_text"], $skip_excludes, $excluded_part_numbers);


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['search_block'] = $this->load->view('order/item/search_block', $data, true);
     $data['page'] = $this->load->view('order/item/list_items', $data, true);
     $this->_load($data);
   }

   public function list_master_parts()
   {
     $data =get_page_data();
     $data['selected_mi'] = 'order_item';
     $data['sort_col'] = 'name';
     $data['sort_order'] = 'asc';

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {
         $this->session->set_userdata('master_part_search_text', "");
       }
       else {
         $search_text = $this->input->post("search_text");
         $this->session->set_userdata('master_part_search_text', trim($search_text));
       }

     }

     $data["search_text"] = $this->session->userdata('master_part_search_text');


     $page = 1;


     $uris = array('order_item', 'list_master_parts', 'page');
     $items_per_page =  get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('master_part_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('master_part_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('master_part_sort_col');
     $sort_order = $this->session->userdata('master_part_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


    // $x = $this->items->count_part_analysis();
    // var_dump($x);
     //exit();

     $offset = $page - 1;
     $data['records'] = $this->parts->list_master_parts($offset*$items_per_page, $items_per_page, $data['sort_col'],  $data['sort_order'], $data["search_text"]);

     $total_rows = $this->parts->count_master_parts($data["search_text"]);



     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['search_block'] = $this->load->view('order/parts/search_block', $data, true);
     $data['page'] = $this->load->view('order/parts/list_master_parts', $data, true);
     $this->_load($data);
   }

   function export_line_items() {
      $search_text = $this->session->userdata('line_item_search_text');
      $sort_col = $this->session->userdata('line_item_sort_col');
      if(!$sort_col) {
        $sort_col = 'items.created';
      }
      $sort_order = $this->session->userdata('line_item_sort_order');
      if(!$sort_order) {
        $sort_order = 'desc';
      }
      $excluded_part_numbers = $this->excluded_parts->list_part_numbers();
       $skip_excludes = true;

      $records = $this->items->list_records('', '', $sort_col,   $sort_order, $search_text, $skip_excludes, $excluded_part_numbers);

     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("order_item");
     }


     $col_names = array(
     "Order Number",	 "Customer",	"Part Number",	"Name",	"Service Type",	"Vehicle Type",	"Reg Number",	"Chassis Number",	"Make",	"Model","Year"
     );
     $rows = array();
     foreach ($records as $order_item) {
       $order_item->vehicle_details = null;
       if($order_item->chassis_number) {
        $order_item->vehicle_details = $this->vehicle_details->get_by_vin($order_item->chassis_number);
       }
       else if($order_item->reg_number) {
         $order_item->vehicle_details = $this->vehicle_details->get_by_vrm($order_item->reg_number);
       }


       $order_item->product =  $this->products->get_by_part_number($order_item->part_number);

       $row =  array();
       $row[] = $order_item->order_id;
       if ($order_item->customer_first_name || $order_item->customer_last_name) {
         $row[] = ucwords_null($order_item->customer_first_name ." ". $order_item->customer_last_name);
       }
       else {
          $row[] = $order_item->customer_company? ucwords_null($order_item->customer_company) : "";
       }

       $row[] = $order_item->part_number;
       $row[] = $order_item->product ? $order_item->product->name : $order_item->name;
       $row[] = $order_item->service_type;
       $row[] = $order_item->vehicle_type;

       $row[] = $order_item->vrm;
       $row[] = $order_item->vin;
       $row[] = $order_item->make;
       $row[] = $order_item->model;
       $row[] = $order_item->year;

       $rows[] = $row;
     }


     $file_name = "line-items.csv";
     export_records( $file_name, $col_names,$rows);
   }


   function export_master_parts() {
      $search_text = $this->session->userdata('master_part_search_text');
      $sort_col = $this->session->userdata('master_part_sort_col');
      if(!$sort_col) {
        $sort_col = 'name';
      }
      $sort_order = $this->session->userdata('master_part_sort_order');
      if(!$sort_order) {
        $sort_order = 'asc';
      }

    $records = $this->parts->list_master_parts('',  '', $sort_col,  $sort_order,$search_text);
     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("order_item/list_master_parts");
     }


     $col_names = array("Part Name",	 	"Part Number",	"Master Part Number");

     $rows = array();
     foreach ($records as $part) {

       $row =  array();
       $row[] = $part->name;

       $row[] = $part->part_number;
       $row[] = $part->master_part_number;

       $rows[] = $row;
     }


     $file_name = "master_parts.csv";
     export_records( $file_name, $col_names,$rows);
   }



 }
