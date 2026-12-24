<?php
/*
* Created on March 07, 2026
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');



class Insurance_quote extends Base_Controller {

  function __construct() {
    parent::__construct();
    check_manager_or_admin();
    $this->load->model('insurance_quotes');
    $this->load->helper('ups_capital');
  }


  public function index() {
    $data =get_page_data();
    $data['selected_mi'] = 'insurance_quote';


    $data['sort_col'] = 'shipped_ts';
    $data['sort_order'] = 'desc';
    $data['filter_status_id'] = Insurance_quotes:: STATUS_UNCONFIRMED;

    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      $filter_status_id = $this->input->post("filter_status_id");
      $this->session->set_userdata('insurance_quote_filter_status_id', $filter_status_id);
    }


    $page = 1;

    $uris = array('admin', 'insurance_quote', 'index', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('insurance_quote_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('insurance_quote_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('insurance_quote_sort_col');
    $sort_order = $this->session->userdata('insurance_quote_sort_order');
    $filter_status_id = $this->session->userdata('insurance_quote_filter_status_id');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    if ($filter_status_id) {
      $data['filter_status_id'] = $filter_status_id;
    }




    $offset = $page - 1;

    $data['records'] = $this->insurance_quotes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data['filter_status_id']);


    $total_rows = $this->insurance_quotes->count_records($data['filter_status_id']);

    $data['n_unconfirmed_quotes'] = $this->insurance_quotes->count_records(Insurance_quotes::STATUS_UNCONFIRMED);

    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;
    $data['total_rows'] = $total_rows;

    $data['num_display_entries'] = 6;
    $data['pagination_link_db'] = $pagination_link_db;


    $data['insurance_quote_status_assoc'] = ups_capital_get_insurance_quote_status_assoc();


    $data['script_block'] = $this->load->view('admin/insurance_quote/script', array(), true);
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['page'] = $this->load->view('admin/insurance_quote/list_insurance_quotes', $data, true);


    $this->_load($data);
  }


}
