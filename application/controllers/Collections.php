<?php
/*
 * Created on July 31, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Collections extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
   }


   public function index()
   {
     //$this->load->model('trackings');
     $this->load->model('orders');
     $this->load->model('shipments');
     $this->load->model('customers');
     $this->load->model('catalog_requests');
     $this->load->helper('collection');


     $data = get_page_data();

     $data['selected_mi'] = 'collections';
     $data['sort_col'] = 'order_id';
     $data['sort_order'] = 'desc';

     $this->session->set_userdata('collections_sort_col', $data['sort_col']);
     $this->session->set_userdata('collections_sort_order', $data['sort_order']);


     $page = 1;


     if ($this->input->server('REQUEST_METHOD') === 'POST') {

       if($this->input->post("clear")) {
         $this->session->set_userdata('collections_filter_search_text', "");
         $this->session->set_userdata('collections_filter_tracking_tag', "all");
         $this->session->set_userdata('collections_filter_status_names_comma_separated', "");
         $this->session->set_userdata('collections_filter_internal_reference', "all");
       }
       else {
         $filter_search_text = $this->input->post("filter_search_text");
         $this->session->set_userdata('collections_filter_search_text', trim($filter_search_text));

         $filter_tracking_tag = $this->input->post("filter_tracking_tag");
         $this->session->set_userdata('collections_filter_tracking_tag', $filter_tracking_tag);

         $filter_status_names = $this->input->post("filter_status_names[]");
         if(!$filter_status_names) {
           $filter_status_names = array('');
         }
         $this->session->set_userdata('collections_filter_status_names_comma_separated', @implode(",", $filter_status_names));


         $filter_internal_reference = $this->input->post("filter_internal_reference");
         $this->session->set_userdata('collections_filter_internal_reference', $filter_internal_reference);
       }



     }



     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }
     $this->session->set_userdata('collections_current_page', $page);

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('collections_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('collections_sort_order', $get['sort_order']);
     }

     $data = collection_get_collection_block_data($data);
     $data['collection_table_block'] =  $this->load->view('collections/collection_table_block', $data, true);

     $data['tab_type'] = COLLECTION_TYPE;

     $data['js_files'] = array('html2pdf.bundle.min');



     $data['script_block_1'] = $this->load->view('collections/script_collections', array(), true);
     $data['script_block_2'] = $this->load->view('collections/script_spares_shipments', array(), true);
     $data['script_block_3'] = $this->load->view('collections/script_pickups', array(), true);
     $data['script_block_4'] = $this->load->view('collections/repair_request/script_send_repair_request', array(), true);

     $data['script_block'] = $data['script_block_1']. " ".$data['script_block_2']. " ".$data['script_block_3'].  " ".$data['script_block_4'];


     $data['nav_block'] = $this->load->view('collections/nav_block', $data, true);
     $data['page'] = $this->load->view('collections/list_collections', $data, true);
     $this->_load($data);
   }

   function list_sent_repair_requests () {
     $this->load->helper('repair_request');

     $data =get_page_data();
     $data['selected_mi'] = 'collections';

     $uris = array('collections',  'list_sent_repair_requests', 'page');
     $status_ids = array($this->config->item('uk_collection_id'), $this->config->item('international_collection_id'));
     $data = repair_requests_get_collection_block($data, $uris, $status_ids);
     $data['page_url'] = site_url('collections/list_sent_repair_requests');

     $data['script_block'] = $this->load->view('collections/repair_request/script_send_repair_request', array(), true);


     $data['repair_request_list_block'] = $this->load->view('collections/repair_request/repair_request_list_block', $data, true);
     $data['page'] = $this->load->view('collections/repair_request/list_sent_repair_requests', $data, true);
     $this->_load($data);
   }

   function list_spares_shipments () {
     $this->load->model('spares_shipments');
     $this->load->model('shipments');

     $data =get_page_data();
     $data['selected_mi'] = 'collections';
     $data['sort_col'] = 'tracking_api_ts';
     $data['sort_order'] = 'desc';

     $page = 1;



     if ($this->input->server('REQUEST_METHOD') === 'POST') {

       if($this->input->post("clear")) {
         $this->session->set_userdata('collections_filter_tracking_tag', "");
        $this->session->set_userdata('spare_shipments_filter_completion_status', "");
       }
       else {
         $filter_tracking_tag = $this->input->post("filter_tracking_tag");
         $this->session->set_userdata('collections_filter_tracking_tag', $filter_tracking_tag);

         $filter_completion_status = $this->input->post("filter_completion_status");
         $this->session->set_userdata('spare_shipments_filter_completion_status', $filter_completion_status);
       }

     }

     $data["filter_tracking_tag"] = $this->session->userdata('collections_filter_tracking_tag');
  // $data["filter_completion_status"] = get_is_admin () ? $this->session->userdata('spare_shipments_filter_completion_status') : VALUE_NO;

    $data["filter_completion_status"] =  $this->session->userdata('spare_shipments_filter_completion_status') ;


     $uris = array('collections', 'list_spares_shipments', 'page');
     $items_per_page =  get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('spares_shipments_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('spares_shipments_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('spares_shipments_sort_col');
     $sort_order = $this->session->userdata('spares_shipments_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }




     $offset = $page - 1;


     $data["tracking_tags"] = $this->spares_shipments->get_tracking_tag_count_assoc();
    // $data["all_count"] = array_sum(array_values($data["tracking_tags"]));
     $filter_tracking_tag = $data["filter_tracking_tag"] == 'all' ? '' : $data["filter_tracking_tag"];


     $data['records'] = $this->spares_shipments->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $filter_tracking_tag, $data["filter_completion_status"] );

     /*$n = 1;
     foreach ($data['records'] as $record) {
       $record->row_number = ($page - 1)*$items_per_page + $n;
       $n++;
     }*/



     $total_rows = $this->spares_shipments->count_records($filter_tracking_tag, $data["filter_completion_status"] );

     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;
     $data['total_rows'] = $total_rows;

     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['script_block'] = $this->load->view('collections/script_spares_shipments', array(), true);
     $data['tab_type'] = CORE_SPARES_TYPE;
     $data['nav_block'] = $this->load->view('collections/nav_block', $data, true);
     $data['page'] = $this->load->view('collections/list_spares_shipments', $data, true);
     $this->_load($data);

   }

   function list_spares_shipment_parts ($spares_shipment_id="") {
     $this->load->model('spares_shipments');
     $this->load->model('core_products');
     $this->load->helper('core_product');

     $data =get_page_data();
     $data['selected_mi'] = 'collections';
     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';

     $data['spares_shipment_id'] = $spares_shipment_id;

     $data['spares_shipment'] = $spares_shipment_id? $this->spares_shipments->get_by_pk($spares_shipment_id) : null;

     if(is_null($data['spares_shipment'])) {
       set_flash_message("Invalid core spares identifier. No such data found.");
       redirect("collections/list_spares_shipments/");
     }

     $page = 1;



     $uris = array('collections', 'list_spares_shipment_parts', $spares_shipment_id, 'page');
     $items_per_page =  get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('spares_shipment_parts_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('spares_shipment_parts_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('spares_shipment_parts_sort_col');
     $sort_order = $this->session->userdata('spares_shipment_parts_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }

     $filter_core_product_group_id="";
     $is_completed='';

     $data['records'] = $this->core_products->list_records(0, '', $data['sort_col'], $data['sort_order'],$filter_core_product_group_id, $is_completed, $spares_shipment_id );

     $total_rows = count($data['records']);

     $data['script_block'] = $this->load->view('collections/spares_shipment_part/script_spares_shipment_parts', array(), true);
     $data['page'] = $this->load->view('collections/spares_shipment_part/list_spares_shipment_parts', $data, true);
     $this->_load($data);
   }

   function list_pickups () {

     $this->load->model('pickups');
     $this->load->helper('ups');

     $data =get_page_data();
     $data['selected_mi'] = 'collections';
     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';

     $page = 1;



     $uris = array('collections', 'list_pickups', 'page');
     $items_per_page =  get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('pickups_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('pickups_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('pickups_sort_col');
     $sort_order = $this->session->userdata('pickups_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }




     $offset = $page - 1;



     $data['records'] = $this->pickups->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'] );


     $data['total_rows'] = $this->pickups->count_records();
     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;

     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;



     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     $data['script_block'] = $this->load->view('collections/script_pickups', array(), true);
     $data['tab_type'] = PICKUP_TYPE;
     $data['refresh_block'] = $this->load->view('collections/refresh_block', $data, true);
     $data['page'] = $this->load->view('collections/list_pickups', $data, true);
     $this->_load($data);

   }

   function export_collections() {
     $this->load->model('orders');
     $this->load->model('fixably_notes');
     $this->load->model('catalog_requests');


     $sort_col = $this->session->userdata('collections_sort_col');
     if(!$sort_col) {
       $sort_col = 'order_id';
     }
     $sort_order = $this->session->userdata('collections_sort_order');
     if(!$sort_order) {
       $sort_order = 'desc';
     }

     $filter_tracking_tag = $this->session->userdata('collections_filter_tracking_tag');
     if($filter_tracking_tag  == 'all') {
       $filter_tracking_tag = "";
     }

     $filter_status_names = array();
     $filter_status_names_comma_separated = $this->session->userdata('collections_filter_status_names_comma_separated');
     if($filter_status_names_comma_separated) {
       $filter_status_names = @implode(",", $filter_status_names_comma_separated);
     }

     $filter_internal_reference = $this->session->userdata('collections_filter_internal_reference');
     if($filter_internal_reference == 'all') {
       $filter_internal_reference = "";
     }

      $status_ids = array($this->config->item('uk_collection_id'), $this->config->item('international_collection_id'));



     $records = $this->orders->list_collection_trackings('', '', $sort_col, $sort_order, $status_ids, $filter_tracking_tag, $filter_status_names, $filter_internal_reference);


     foreach ( $records as $record) {
       $record->issue_note = $this->fixably_notes->get_first_issue($record->order_id);
       $o = get_customer_score_by_customer_id($record->customer_id);
       $record->customer_score = $o->score;

       $record->catalog_reference_90 = "";
       if($record->customer_id) {
         $ts_from = time() - (90 * $this->config->item('days_to_ts_factor'));
         $catalog_requests = array_filter ($this->catalog_requests->list_internal_references_and_sent_ts($record->customer_id, $ts_from));

         $catalog_reference_90_arr = array();
         foreach ($catalog_requests as $catalog_request) {
           $internal_reference = $catalog_request->internal_reference ? $catalog_request->internal_reference : $catalog_request->template_name;
           $days = $catalog_request->sent_ts > 0 ? intval( (time() - $catalog_request->sent_ts) / $this->config->item('days_to_ts_factor')) : 0;
           $internal_reference .= " ($days)";
           $catalog_reference_90_arr[]  = $internal_reference;
         }
         if(!empty($catalog_reference_90_arr)) {
           $record->catalog_reference_90 = @implode(", ", $catalog_reference_90_arr);
         }

       }

     }


     if (empty ($records)) {
       set_flash_message('No records found.');
       redirect("collections/index/");
     }
     $col_names = array(	"Job Number", "Collection Type", "Queue Status",	"Issue Note", "Company","Frequency", "Email Ref. Last 90 Days", "Catalogue Ref. Last 90 Days", "Tracking Number","Collection Arranged", "Internal Reference", "Parcel Status", "Last Updated");

     $rows = array();
     foreach ($records as $record) {
       $row =  array();
       $row[] = $record->order_id;
       $row[] = get_collection_type_label($record->order_status_id);
       $row[] = $record->order_status_name;
       $row[] = $record->issue_note ? $record->issue_note : "";
       $row[] = ucwords_null($record->company). "\nCustomer # ".$record->customer_id."\n".ucwords_null($record->first_name. " ". $record->last_name). "\n".str_replace("<br>", "\n",get_customer_address_formatted($record));
      $row[] = $record->customer_score;
       $row[] = $record->email_reference_90;
       $row[] = $record->catalog_reference_90;
       $row[] = $record->shipment_tracking_number;
       $row[] = $record->collection_arranged == VALUE_YES ? 'Yes' : 'No';
       $row[] = $record->order_internal_reference;
       $row[] = get_parcel_status_label($record->tracking_tag);
       $row[] = $record->tracking_api_ts ? utc_to_london_formatted_dmyhi( $record->tracking_api_ts ) : '';


      $rows[] = $row;
     }




     $names = array("collections", date('d-m-Y H:i:s'));


     $file_name = @implode("-", $names).".csv";
     export_records( $file_name, $col_names,$rows);
   }

 }
