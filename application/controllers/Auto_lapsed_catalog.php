<?php
/*
* Created on March 16, 2026
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Auto_lapsed_catalog extends Base_Controller {

  function __construct() {

    parent::__construct();
    check_non_engineer_logged_in();
    $this->load->model('users');
    $this->load->model('customers');

    $this->load->model('settings');
    $this->load->model('catalog_requests');
    $this->load->model('catalog_flow_templates');
    $this->load->helper('catalog');
    $this->load->helper('automated');




  }

  public function index() {
    $this->lapsed_customers();
  }


  public function lapsed_customers() {
    $data =get_page_data();
    $data['selected_mi'] = 'auto_lapsed_catalog_customers';




    $data['cbx_value_key'] = 'auto_lapsed_catalog_customers';

    $data['selected_sender_id'] = $this->session->userdata('automated_selected_sender_id');
    if(!$data['selected_sender_id']) {
      $data['selected_sender_id'] = get_user_id();
    }

    $data['hide_customers_having_catalog_sent_in_7_days'] = $this->settings->get_value(Settings::AUTO_LAPSED_CATALOG_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_CATALOG_IN_7_DAYS);
    if(!$data['hide_customers_having_catalog_sent_in_7_days']) {
      $data['hide_customers_having_catalog_sent_in_7_days'] = VALUE_YES;
      $this->settings->set_value(Settings::AUTO_LAPSED_CATALOG_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_CATALOG_IN_7_DAYS, $data['hide_customers_having_catalog_sent_in_7_days']);
    }

    $data['show_uk_customers_only'] = $this->settings->get_value(Settings::AUTO_LAPSED_CATALOG_SHOW_UK_CUSTOMERS_ONLY);
    if(!$data['show_uk_customers_only']) {
      $data['show_uk_customers_only'] = VALUE_YES;
      $this->settings->set_value(Settings::AUTO_LAPSED_CATALOG_SHOW_UK_CUSTOMERS_ONLY, $data['show_uk_customers_only']);
    }







    if ($this->input->server('REQUEST_METHOD') === 'POST') {


      if($this->input->post("filter_customer_type")) {
        $filter_customer_type = $this->input->post("filter_customer_type");
        $this->session->set_userdata('auto_lapsed_catalog_filter_customer_type', $filter_customer_type);


      } else {

        $selected_customer_ids = get_selected_entity_ids($data['cbx_value_key']);
        if(empty($selected_customer_ids)) {
          set_flash_message('Select customers.');
          redirect('auto_lapsed_catalog/lapsed_customers');
        }

        $selected_sender_id =$this->input->post('selected_sender_id');

        if($selected_sender_id) {
          $this->session->set_userdata('automated_selected_sender_id', $selected_sender_id);
          $data['selected_sender_id'] = $selected_sender_id;
        }


        if($this->input->post("skip_lapsed_catalogs")) {
          $auto_lapsed_skipped_ts = time() + (10 * 24*60*60);
          foreach ($selected_customer_ids as $customer_id) {
            $this->customers->update($customer_id, array('auto_lapsed_catalog_skipped_ts' => $auto_lapsed_skipped_ts));
          }
          //clear
          clear_selected_entity_ids($data['cbx_value_key']);

          set_flash_message('Customers skipped from lapsed catalog campaigns.');
          redirect('auto_lapsed_catalog/lapsed_customers');
        }


        if($this->input->post("send_lapsed_catalogs")) {
          //nothing required
        }


        $errors = array();
        $total_catalog_requests = 0;

        foreach ($selected_customer_ids as $customer_id) {
          $customer = $this->customers->get_by_pk($customer_id);
          $catalog_flow_template =  ($customer && $customer->catalog_flow_template_id) ? $this->catalog_flow_templates->get_by_pk_catalog_template_joined($customer->catalog_flow_template_id): null;
          if(!$catalog_flow_template) {
            $errors[] = "No catalogue template assigned to customer#ID $customer_id";
            continue;
          }
          try {
            $use_stannp = VALUE_YES;
            schedule_catalog_request ($customer, $catalog_flow_template, $data['selected_sender_id'], $use_stannp);
          }
          catch (exception $excep) {
            set_flash_message('Something failed, could not create the catalogue request.');
            $errors[] = $excep->getMessage();
            continue;
          }
/*

          $values = array ();

          $values['campaign_type_id'] = CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER_CATALOG;

          $values['template_id'] = $catalog_flow_template->catalog_template_id;
          $values['template_name'] = $catalog_flow_template->template_name;
          $values['customer_id'] = $customer->id;

          //$values['name_prefix'] = $this->input->post('name_prefix');
          $values['first_name'] = $customer->first_name;
          $values['last_name'] = $customer->last_name;
          $values['company'] = $customer->company;
          $customer_address_lines = get_customer_address_lines($customer);
          $values['address1'] = count($customer_address_lines) > 0 ? $customer_address_lines[0] : '';
          $values['address2'] = count($customer_address_lines) > 1 ? $customer_address_lines[1] : '';
          $values['city'] = get_customer_city($customer);

          $values['state'] = get_customer_state($customer);
          $values['postcode'] = get_customer_zip($customer);
          $values['country'] = get_customer_country($customer);
          $values['reason'] = "";
          $values['phone'] = $customer->phone;

          $values['is_first_class'] =  VALUE_NO;

          $values['user_id'] =   $data['selected_sender_id'];

          if(is_null($this->catalog_requests->create($values))) {
            set_flash_message('Something failed, could not create the catalogue request.');
            $errors[] = "Something failed, could not create the catalogue request - customer#ID $customer_id.";
            continue;
          }
          */

          $total_catalog_requests++;


        }

        //clear
        clear_selected_entity_ids($data['cbx_value_key']);


        if(!empty($errors)) {
          set_flash_message(@implode("<br>", $errors));

        }
        if($total_catalog_requests > 0) {
          $label = $total_catalog_requests > 1 ? 'catalogue requests' : 'catalogue request';
          set_flash_message("$total_catalog_requests lapsed $label created successfully.");
        }
        redirect('auto_lapsed_catalog/lapsed_customers/');

      }


    }



    $data['sort_col'] = 'customers.id';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('auto_lapsed_catalog',  'lapsed_customers', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('auto_lapsed_catalog_customers_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('auto_lapsed_catalog_customers_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('auto_lapsed_catalog_customers_sort_col');
    $sort_order = $this->session->userdata('auto_lapsed_catalog_customers_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $data["filter_customer_type"] = $this->session->userdata('auto_lapsed_catalog_filter_customer_type');

    if($data["filter_customer_type"] == 'all') {
      $data["filter_customer_type"] = "";
    }


    $offset = $page - 1;


    $show_uk_customers_only = $this->settings->get_value(Settings::AUTO_LAPSED_CATALOG_SHOW_UK_CUSTOMERS_ONLY);
    $should_hide_customers_catalog_sent_before_7_days = $this->settings->get_value(Settings::AUTO_LAPSED_CATALOG_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_CATALOG_IN_7_DAYS);

    $criteria = get_auto_lapsed_catalog_customer_criteria($data["filter_customer_type"], $should_hide_customers_catalog_sent_before_7_days, $show_uk_customers_only);


    $data["records"] = $this->customers->list_records_auto_lapsed_catalog($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $criteria);


    foreach ($data["records"] as $customer) {
      $customer = $this->_update_customer_fields($customer);
    }



    $data['total_rows']= $this->customers->count_records_autolapsed_catalog($criteria);

    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 6;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['customer_types'] = $this->customers->list_customer_types();


    $data['script_block'] = $this->load->view('auto_lapsed_catalog/script', array(), true);

    $data['users'] = $this->users->list_campaign_senders();
    $data['sender_selection_block'] = $this->load->view('auto_lapsed_catalog/sender_selection_block', $data, true);

    $data['legend_block'] = $this->load->view('automated/legend_block', $data, true);
    $data['page'] = $this->load->view('auto_lapsed_catalog/list_customers_lapsed', $data, true);
    $this->_load($data);
  }

/*
  function set_filter () {
    $filter_customer_type = $this->input->post("filter_customer_type");
    $this->session->set_userdata('auto_lapsed_catalog_filter_customer_type', $filter_customer_type);
    return $this->index();
  }
  */

  function scheduled_catalog_requests () {
    $data =get_page_data();
    $data['selected_mi'] = 'auto_lapsed_catalog_scheduled';

    $data['sort_col'] = 'catalog_requests.created';
    $data['sort_order'] = 'desc';

    $data['cbx_value_key'] = 'auto_lapsed_catalog_scheduled_catalog_requests';

    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      $selected_catalog_request_ids = get_selected_entity_ids($data['cbx_value_key']);
      if(empty($selected_catalog_request_ids)) {
        set_flash_message("Select catalogue requests.");
        redirect('auto_lapsed_catalog/scheduled_catalog_requests');
      }


      $errors = submit_catalog_requests($selected_catalog_request_ids);
      //clear
      clear_selected_entity_ids($data['cbx_value_key']);
      if(!empty($errors)) {
        set_flash_message(@implode("<br>", $errors));
      }

      redirect('auto_lapsed_catalog/scheduled_catalog_requests');
    }




    $page = 1;

    $uris = array( 'auto_lapsed_catalog', 'scheduled_catalog_requests', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('auto_lapsed_catalog_scheduled_requests_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('auto_lapsed_catalog_scheduled_requests_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('auto_lapsed_catalog_scheduled_requests_sort_col');
    $sort_order = $this->session->userdata('auto_lapsed_catalog_scheduled_requests_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;

    $search_text = "";
  	$status_ids=array(MESSAGE_STATUS_PENDING, MESSAGE_STATUS_ERROR);
  	$campaign_type_ids=array(CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER_CATALOG);

    $criteria = "catalog_requests.use_stannp = ".VALUE_YES." ";

    $data['records'] = $this->catalog_requests->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$search_text, $status_ids, $campaign_type_ids, $criteria);



    $data['total_rows'] = $this->catalog_requests->count_records( $search_text,  $status_ids, $campaign_type_ids, $criteria);


    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;


    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;


    $data['script_block'] = $this->load->view('catalog_request/script', array(), true);
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['page'] =   $this->load->view('auto_lapsed_catalog/list_scheduled_catalog_requests', $data, true);

    $this->_load($data);
  }



  function export() {

    $sort_col = $this->session->userdata('auto_lapsed_catalog_customers_sort_col');
    if(!$sort_col) {
      $sort_col = 'customers.id';
    }
    $sort_order = $this->session->userdata('auto_lapsed_catalog_customers_sort_order');
    if(!$sort_order) {
      $sort_order = 'desc';
    }

    $filter_customer_type = $this->session->userdata('auto_lapsed_catalog_filter_customer_type');

    if(!$filter_customer_type) {
      $filter_customer_type = '';
    }

    $show_uk_customers_only = $this->settings->get_value(Settings::AUTO_LAPSED_CATALOG_SHOW_UK_CUSTOMERS_ONLY);
    $should_hide_customers_catalog_sent_before_7_days = $this->settings->get_value(Settings::AUTO_LAPSED_CATALOG_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_CATALOG_IN_7_DAYS);

    $criteria = get_auto_lapsed_catalog_customer_criteria($filter_customer_type, $should_hide_customers_catalog_sent_before_7_days, $show_uk_customers_only);

    $records = $this->customers->list_records_auto_lapsed_catalog("", "", $sort_col, $sort_order,  $criteria);
    foreach ($records as $customer) {
      $customer = $this->_update_customer_fields($customer);
    }





    if (empty ($records)) {
      set_flash_message('No records found.');
      redirect("auto_lapsed_catalog/index/");
    }
    $col_names = array(	"Company", "Contact", "Email",	"Grade", "Customer Type","Customer Number", "Country", "Performance", "Frequency","Total Spend", "Latest Order Closed Date",  "Latest Catalogue Date",   "Fleet", "Suggested Next Catalogue Flow Template", "Suggested Next Schedule Date", "Catalogue Flow Template", "Schedule Date", "Catalogues Sent During Last 30 Days");

    $rows = array();
    foreach ($records as $record) {
      $row =  array();
      $row[] = $record->company ? ucwords_null($record->company) : 'na';

      $row[] = $record->first_name ? ucwords_null($record->first_name ." ". $record->last_name) : '';
      $row[] = $record->email;
      $o = get_customer_grade($record->account_type);
      $row[] = $o->label;

      $row[] = $record->customer_type;
      $row[] = $record->id;

      $row[] = get_customer_country($record);


      $row[] = $record->performance;
      $row[] = $record->score;
      $row[] = number_format($record->total_spend, 2);


      $row[] = $record->latest_order_closed_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_order_closed_ts): 'na';
      $row[] = $record->latest_catalog_ts > 0 ? utc_to_london_formatted_dmyhi($record->latest_catalog_ts): 'na';

      $row[] = @implode(", ", get_customer_fleets($record));
      $row[] = $record->next_catalog_template_name;


      $row[] = $record->next_schedule_ts > 0 ? date('d/m/Y', $record->next_schedule_ts): '';
      $row[] = $record->catalog_template_name ? $record->catalog_template_name : 'None';
      $row[] = $record->schedule_ts > 0 ? date('d/m/Y', $record->schedule_ts) : 'None';
      $row[] = $record->catalogs_sent_during_last_30_days;

      $rows[] = $row;
    }




    $names = array("auto-lapsed-catalogue");


    $file_name = @implode("-", $names).".csv";
    export_records( $file_name, $col_names,$rows);
  }


  function _update_customer_fields ($customer) {

    $o = get_customer_score_by_customer_id($customer->id);
    $customer->score = $o->score;
    $customer->performance = $customer->performance_score;
    $customer->score_badge = get_score_badge($o->score, $o->traffic_light_color);
    //$o = get_customer_performance_and_style($customer->id);

    $o = get_performance_score_style($customer->performance_score);
    $customer->performance_badge = get_score_badge($customer->performance_score, $o->color);

    $customer->catalog_template_name = "";

    if($customer->catalog_flow_template_id) {
      $catalog_flow_template = $this->catalog_flow_templates->get_by_pk_catalog_template_joined($customer->catalog_flow_template_id);
      $customer->catalog_template_name = $catalog_flow_template?  "[".$catalog_flow_template->priority."] ".$catalog_flow_template->template_name : '';
    }

    $next_catalog_flow_template = get_next_catalog_flow_template($customer);
    $customer->next_catalog_template_name = "";
    if($next_catalog_flow_template) {
      $customer->next_catalog_template_name = "[".$next_catalog_flow_template->priority."] ".$next_catalog_flow_template->template_name;
    }


    $customer->schedule_ts =  $customer->catalog_flow_schedule_date ? strtotime($customer->catalog_flow_schedule_date) : 0;

    $customer->next_schedule_ts =  get_next_schedule_ts_excluding_weekend($customer->last_catalog_flow_catalog_ts);



    $ts_before_30_days = time() - (30 * $this->config->item('days_to_ts_factor'));
    $customer->catalogs_sent_during_last_30_days = @implode(", ", $this->catalog_requests->get_catalog_request_template_names_sent_since_ts($customer->id, "", "", "", $ts_before_30_days));

    return $customer;

  }
}
