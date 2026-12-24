<?php
/*
* Created on January 17, 2024
*
* Bispark Software Services
* www.bispark.com
*/


function get_core_request_page_data ($data, $uris, $show_all_customer_cbx, $customer_id="") {
  $ci = & get_instance();
  $ci->load->model('supplier_requests');
  $ci->load->model('orders');

  $data['sort_col'] = 'supplier_requests.modified';
  $data['sort_order'] = 'desc';

  if ($ci->input->server('REQUEST_METHOD') === 'POST') {

    if($ci->input->post("filter_all_customers")) {
      $show_all_customers = $ci->input->post("show_all_customers");
      $ci->session->set_userdata('supplier_request_show_all_customers', $show_all_customers);

    }

    if($ci->input->post("clear")) {
      $ci->session->set_userdata('supplier_request_filter_status_id', "");
    }
    else {
      $filter_status_id = $ci->input->post("filter_status_id");
      $ci->session->set_userdata('supplier_request_filter_status_id', $filter_status_id);
    }

  }
  $data["filter_status_id"] = $ci->session->userdata('supplier_request_filter_status_id');
  $data["show_all_customers"] = $ci->session->userdata('supplier_request_show_all_customers');
  if(!$show_all_customer_cbx) {
    $data["show_all_customers"] = false;
  }


  $page = 1;

//  $uris = array( 'customer', 'details', $customer_id, 'core_request', 'page');
  $items_per_page = get_table_rows_per_page();

  $get = $ci->uri->uri_to_assoc(count($uris));
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $ci->session->set_userdata('core_request_sort_col', $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $ci->session->set_userdata('core_request_sort_order', $get['sort_order']);
  }


  $sort_col = $ci->session->userdata('core_request_sort_col');
  $sort_order = $ci->session->userdata('core_request_sort_order');

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }


  $offset = $page - 1;

  $callback_required = "";

  $data['has_open_orders'] =  $ci->orders->count_open($customer_id) > 0;
  $for_customer_id = $data["show_all_customers"] ? '' : $customer_id;

  $data['records'] = $ci->supplier_requests->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $for_customer_id, $data["filter_status_id"]);


  $data['total_rows'] = $ci->supplier_requests->count_records( $for_customer_id, $data["filter_status_id"]);
  $data['total_rows_all'] = $ci->supplier_requests->count_records( $for_customer_id);


  $pagination_link_db = site_url().implode('/', $uris) . "/";

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['current_page'] = $page;
  $data['items_per_page'] = $items_per_page;


  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;


  $data['script_block'] = $ci->load->view('customer/core_requests/script_core_request', array(), true);
  $data['pagination_block'] = $ci->load->view('pagination_block', $data, true);


  return $data;
}


function get_supplier_request_view_data($data, $supplier_request_id, $redirect_url) {
  $ci = & get_instance();
  $ci->load->model('core_requests');
  $ci->load->model('supplier_requests');




  $data["supplier_request"] = $ci->supplier_requests->get_by_pk($supplier_request_id);
  if(!$data["supplier_request"]) {
    set_flash_message("Invalid supplier request, error while retrieving message");
    redirect( $redirect_url);
  }
  $data["core_request"] = $ci->core_requests->get_by_pk($data["supplier_request"]->core_request_id);



  return $data;
}
function core_request_send_supplier_request( $supplier_request_id, $redirect_url) {
    $ci = & get_instance();
  $ci->load->model('supplier_requests');
  $supplier_request = $ci->supplier_requests->get_by_pk($supplier_request_id);
  if(!$supplier_request) {
    set_flash_message("Invalid supplier request, error while retrieving the dataset.");
    redirect($redirect_url);
  }
  if(!$supplier_request->status_id == Supplier_requests::DRAFT) {
    set_flash_message("The request is not in draft state.");
    redirect($redirect_url);
  }
  $ci->supplier_requests->update($supplier_request_id, array('status_id'=>Supplier_requests::PENDING));
  redirect($redirect_url);

}
