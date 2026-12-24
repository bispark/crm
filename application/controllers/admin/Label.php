<?php
/*
* Created on December 18, 2025
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Label extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_admin();

    $this->load->model('orders');
    $this->load->model('label_templates');
    $this->load->helper('automated');
    $this->load->helper('engineering');
    $this->load->helper('label');

    $this->cbx_value_key = 'label_orders';
  }
  public function index () {
    $data =get_page_data();
    $data['selected_mi'] = 'label';

    $data['cbx_value_key'] = $this->cbx_value_key;

    $now_ts =  time();


    $ts_from = strtotime("today", $now_ts);
    $ts_to   = strtotime("tomorrow", $ts_from) - 1;

    $data['sort_col'] = 'orders.created';
    $data['sort_order'] = 'desc';

    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      $form_name = $this->input->post("form_name");

      if($form_name == 'technician_filter_form') {
        $filter_technician_id = $this->input->post("filter_technician_id");
        $this->session->set_userdata('label_filter_technician_id', $filter_technician_id);
      }
      else if($form_name == 'status_filter_form') {
        $filter_job_status = $this->input->post("filter_job_status");
        $this->session->set_userdata('label_filter_job_status', $filter_job_status);
      }


    }

    $data["filter_job_status"] = $this->session->userdata('label_filter_job_status');
    $data["filter_technician_id"] = $this->session->userdata('label_filter_technician_id');

    if(!$data["filter_job_status"]) {
      $data["filter_job_status"] = "Inspection";
    }



    $page = 1;

    $uris = array('admin',  'label', 'index', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('label_order_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('label_order_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('label_order_sort_col');
    $sort_order = $this->session->userdata('label_order_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;
    $data['technician_assoc'] = get_technician_assoc();
    $data['status_names'] = get_order_status_names();





    $filtered_engineer_ids = array (); //array_keys($data['technician_assoc']);
    if($data["filter_technician_id"]) {
      $filtered_engineer_ids = array($data["filter_technician_id"]);
    }

    $filtered_status_names = $data['status_names'];
    if($data["filter_job_status"]) {
      if($data["filter_job_status"] != 'all') {
          $filtered_status_names = array($data["filter_job_status"]);
      }

    }


    $data['records'] = $this->orders->list_open_orders_by_status($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $filtered_status_names, $filtered_engineer_ids);


    foreach ($data['records'] as $record) {
      $record = get_open_jobs_particulars_updated($record);

    }





    $total_rows = $this->orders->count_open_orders_by_status($filtered_status_names);

    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;


    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;
    $data['total_rows'] = $total_rows;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;

    //$data['label_templates'] = $this->label_templates->list_records();

    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['script_block'] = $this->load->view('admin/label/script', array(), true);
    $data['filter_block'] = $this->load->view('admin/label/filter_block', $data, true);
    $data['page'] = $this->load->view('admin/label/list_open_jobs', $data, true);
    $this->_load($data);
  }

  function export_to_print($order_id) {
    $this->_export_to_print(array($order_id));
  }
  function export_to_print_multiple() {
    $selected_order_ids = get_selected_entity_ids($this->cbx_value_key);
    if(empty($selected_order_ids)) {
      set_flash_message('Select jobs.');
      redirect('admin/label');
    }
    $orders_missing_label_templates = array();
    $total_labels_generated = 0;
    $order_ids = array();
    foreach ($selected_order_ids as $order_id) {
      $label_template_ids = label_get_order_label_template_ids($order_id);
      if(empty($label_template_ids)) {
        $orders_missing_label_templates[] = $order_id;
        continue;
      }
      $order_ids[] = $order_id;
      $total_labels_generated++;
    }

    clear_selected_entity_ids($this->cbx_value_key);

    $message ="";
    if($total_labels_generated > 0) {
      $message = "$total_labels_generated labels  printed.";
    }

    if(!empty($orders_missing_label_templates)) {
      $message .= " No label templates  set for the following orders: ".@implode(", ", $orders_missing_label_templates);

    }
    if($message) {
        set_flash_message($message);
    }
    if(!empty($order_ids)) {
      return $this->_export_to_print($order_ids);
    }
    redirect('admin/label');
  }


  function _export_to_print($order_ids) {
    $col_names = array(
    "Job Number",	 "Product",	"QR"
    );

    $rows =  array();
    foreach ($order_ids as $order_id) {
      $label_template_ids = label_get_order_label_template_ids($order_id);
      if(empty($label_template_ids)) {
        continue;
      }
      foreach ($label_template_ids as $label_template_id) {
        $template = null;
        if(label_get_is_default_label_template_id($label_template_id)) {
          $part_number = label_get_part_number_from_default_label_templaet_id($label_template_id);
          $template = label_get_default_label_template($part_number);
        }
        else {
          $template = $this->label_templates->get_by_pk($label_template_id);
        }

        if($template) {
          $row = array();
          $row[] = $order_id;
          $row[] = $template->product_name;
          $row[] = $template->qrcode_path;

          $rows[] = $row;

          $this->orders->increase_label_count($order_id);

        }
      }
      label_clear_order_label_template_ids($order_id);
    }



    $file_name = "labels.csv";
    export_records( $file_name, $col_names,$rows);
  }

}
