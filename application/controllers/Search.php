<?php
/*
* Created on January 30, 2024
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Search extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    $this->load->model('customers');
    $this->load->model('enquiries');
    $this->load->model('marketing_leads');
    $this->load->model('vq_leads');
    $this->load->model('leadinfo_details');

  }

  public function index() {
    check_non_engineer_logged_in();
    $data =get_page_data();
    $data['selected_mi'] = 'dashboard';
    $data['show_nav_search_bar'] = true;


    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('global_search_text', "");
      }
      else {
        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('global_search_text', $search_text? trim($search_text): '');
      }

    }

    $data["search_text"] = $this->session->userdata('global_search_text');


    $data['sort_col'] = 'created';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('search',  'index', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }


    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('search_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('search_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('search_sort_col');
    $sort_order = $this->session->userdata('search_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }



    $offset = $page - 1;

    $customer_sort_col = $data['sort_col'];
    if($customer_sort_col == 'contact_name') {
      $customer_sort_col = 'first_name';
    }
    else if($customer_sort_col == 'customer_id') {
      $customer_sort_col = 'id';
    }
    else if($customer_sort_col == 'created') {
      $customer_sort_col = 'api_ts';
    }


    $data["customer_records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $customer_sort_col, $data['sort_order'], $data["search_text"]);
    $data['customer_total_rows']= $this->customers->count_records($data["search_text"]);
    $data['customer_from_record'] = $offset*$items_per_page + 1;
    $data['customer_to_record'] = $data['customer_from_record'] + count($data['customer_records']) -1;




    $criteria = "";
    $cols = array();
    $data["enquiry_records"] = $this->enquiries->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"],$cols, $criteria);
    $data['enquiry_total_rows']= $this->enquiries->count_records($data["search_text"], $criteria);
    $data['enquiry_from_record'] = $offset*$items_per_page + 1;
    $enquiries_page_total = count($data['enquiry_records']);
    $data['enquiry_to_record'] = $data['enquiry_from_record'] + $enquiries_page_total  -1;


    $data["marketing_lead_records"] = $this->marketing_leads->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"]);
    $data['marketing_lead_total_rows']= $this->marketing_leads->count_records($data["search_text"]);
    $data['marketing_lead_from_record'] = $offset*$items_per_page + 1;
    $marketing_leads_page_total = count($data['marketing_lead_records']);
    $data['marketing_lead_to_record'] = $data['marketing_lead_from_record'] + $marketing_leads_page_total -1;

    $vq_sort_col = $data['sort_col'];
    if($vq_sort_col == 'created') {
      $vq_sort_col = 'api_ts';
    }

    $filter = array ('is_potential' => VALUE_YES, 'search_text'=>$data["search_text"]);

    $data["vq_lead_records"] = $this->vq_leads->list_records($offset*$items_per_page, $items_per_page, $vq_sort_col, $data['sort_order'], $filter);
    $data['vq_lead_total_rows']= $this->vq_leads->count_records($filter);
    $data['vq_lead_from_record'] = $offset*$items_per_page + 1;
    $vq_leads_page_total = count($data['vq_lead_records']);
    $data['vq_lead_to_record'] = $data['vq_lead_from_record'] + $vq_leads_page_total -1;


    $leadinfo_sort_col = $data['sort_col'];
    if($leadinfo_sort_col == 'created') {
      $leadinfo_sort_col = 'first_visit_ts';
    }



    $data["leadinfo_records"] = $this->leadinfo_details->list_records($offset*$items_per_page, $items_per_page, $leadinfo_sort_col, $data['sort_order'], $filter);
    $data['leadinfo_total_rows']= $this->leadinfo_details->count_records($filter);
    $data['leadinfo_from_record'] = $offset*$items_per_page + 1;
    $leadinfo_page_total = count($data['leadinfo_records']);
    $data['leadinfo_to_record'] = $data['leadinfo_from_record'] + $leadinfo_page_total -1;




    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;
    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['total_rows'] = max($data['customer_total_rows'], $data['enquiry_total_rows'], $data['marketing_lead_total_rows'], $data['vq_lead_total_rows'], $data['leadinfo_total_rows']);


    $data['potentials_blocks'] = array(
      'enquiries_block' => $enquiries_page_total,
      'marketing_leads_block' => $marketing_leads_page_total,
      'vq_leads_block' => $vq_leads_page_total,
      'leadinfo_block' => $leadinfo_page_total
    );

    arsort($data['potentials_blocks']);

    $data['pagination_block'] = $this->load->view('search/pagination_block', $data, true);

    $data['customer_view_url'] = get_customer_view_url();

    $data['customers_block'] = $this->load->view('search/customers_block', $data, true);
    $data['enquiries_block'] = $this->load->view('search/enquiries_block', $data, true);
    $data['marketing_leads_block'] = $this->load->view('search/marketing_leads_block', $data, true);
    $data['vq_leads_block'] = $this->load->view('search/vq_leads_block', $data, true);
    $data['leadinfo_block'] = $this->load->view('search/leadinfo_block', $data, true);
    $data['page'] = $this->load->view('search/list_results', $data, true);
    $this->_load($data);
  }

function do ($search_text='') {
      $this->session->set_userdata('global_search_text', decode_special_characters (urldecode($search_text)));
      $this->index();
 }



}
