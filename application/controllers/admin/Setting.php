<?php
/*
 * Created on May 26, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');

  class Setting extends Base_Controller {

    function __construct()
    {
      parent::__construct();
      check_admin();
      $this->load->library('form_validation');
      $this->load->library('user_validation');
      $this->load->model('settings');

      $error_delimiters = get_error_delimiters();
      $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

      //do not change this, object pointed to  form_obj is used by form_error helper!
      $this->form_validation = $this->user_validation;

      $this->sort_col = "";
      $this->sort_order = "";
    }

    public function index() {

      return $this->fixably_api_key();
    }


    function fixably_api_key() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-fixably-api-key';
      $data['api_domain'] = $this->config->item('fixably_api_url');
      $data['api_key'] = $this->settings->get_value(Settings::FIXABLY_API_KEY);
      $this->form_validation->set_rules('api_key', 'api key', $this->config->item('setting_api_key_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::FIXABLY_API_KEY, $this->input->post('api_key'));


          $data['message'] = 'API key saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/fixably_api_key');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/fixably_api_key', $data, true);
      $this->_load($data);
    }

    function openai_api_key() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-openai-api-key';
      $data['api_key'] = $this->settings->get_value(Settings::OPENAI_API_KEY);
      $this->form_validation->set_rules('api_key', 'api key', $this->config->item('setting_api_key_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::OPENAI_API_KEY, $this->input->post('api_key'));


          $data['message'] = 'OPEN AI key saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/openai_api_key');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/openai_api_key', $data, true);
      $this->_load($data);
    }

    function tawlkto_api_key() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-tawlkto-api-key';
      $data['webhook_secret'] = $this->settings->get_value(Settings::TAWLKTO_WEBHOOK_SECRET);
      $this->form_validation->set_rules('webhook_secret', 'webhook secret', $this->config->item('setting_api_key_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::TAWLKTO_WEBHOOK_SECRET, $this->input->post('webhook_secret'));


          $data['message'] = 'Tawlkto webhook secret saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/tawlkto_api_key');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/tawlkto_api_key', $data, true);
      $this->_load($data);
    }


    function twilio_api_key() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-twilio-api-key';
      $data['account_sid'] = $this->settings->get_value(Settings::TWILIO_ACCOUNT_SID);
      $data['api_key'] = $this->settings->get_value(Settings::TWILIO_API_KEY);
      $data['api_secret'] = $this->settings->get_value(Settings::TWILIO_API_SECRET);

      $this->form_validation->set_rules('account_sid', 'account sid', $this->config->item('setting_api_key_rules'));
      $this->form_validation->set_rules('api_key', 'api key', $this->config->item('setting_api_key_rules'));
      $this->form_validation->set_rules('api_secret', 'api secret', $this->config->item('setting_api_key_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::TWILIO_ACCOUNT_SID, $this->input->post('account_sid'));
          $this->settings->set_value(Settings::TWILIO_API_KEY, $this->input->post('api_key'));
          $this->settings->set_value(Settings::TWILIO_API_SECRET, $this->input->post('api_secret'));


          $data['message'] = 'API key saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/twilio_api_key');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/twilio_api_key', $data, true);
      $this->_load($data);
    }

    function worksheet_api_key() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-worksheet-api-key';
      $data['api_key'] = $this->settings->get_value(Settings::WORKSHEET_API_KEY_ID);
      $data['api_enabled'] = $this->settings->get_value(Settings::WORKSHEET_API_KEY_ENABLED);


      $this->form_validation->set_rules('api_key', 'worksheet api key', $this->config->item('setting_api_key_rules'));
      $this->form_validation->set_rules('api_enabled', 'api key enabled', 'trim');



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::WORKSHEET_API_KEY_ID, $this->input->post('api_key'));
          $this->settings->set_value(Settings::WORKSHEET_API_KEY_ENABLED, $this->input->post('api_enabled') == 1 ? VALUE_YES : VALUE_NO);


          $data['message'] = 'Worksheet API key saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/worksheet_api_key');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/worksheet_api_key', $data, true);
      $this->_load($data);
    }


    function ups_api_key() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-ups-api-key';
      $data['client_id'] = $this->settings->get_value(Settings::UPS_CLIENT_ID);
      $data['client_secret'] = $this->settings->get_value(Settings::UPS_CLIENT_SECRET);
      $data['account_number'] = $this->settings->get_value(Settings::UPS_ACCOUNT_NUMBER);

      $this->form_validation->set_rules('client_id', 'client id', $this->config->item('setting_api_key_rules'));
      $this->form_validation->set_rules('client_secret', 'client secret', $this->config->item('setting_api_key_rules'));
      $this->form_validation->set_rules('account_number', 'account number', $this->config->item('setting_api_key_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::UPS_CLIENT_ID, $this->input->post('client_id'));
          $this->settings->set_value(Settings::UPS_CLIENT_SECRET, $this->input->post('client_secret'));
          $this->settings->set_value(Settings::UPS_ACCOUNT_NUMBER, $this->input->post('account_number'));


          $data['message'] = 'UPS API keys saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/ups_api_key');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/ups_api_key', $data, true);
      $this->_load($data);
    }

    function ups_capital_api_key() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-ups_capital_api-key';
      $data['client_id'] = $this->settings->get_value(Settings::UPS_CAPITAL_CLIENT_ID);
      $data['client_secret'] = $this->settings->get_value(Settings::UPS_CAPITAL_CLIENT_SECRET);
      $data['partner_id'] = $this->settings->get_value(Settings::UPS_CAPITAL_PARTNER_ID);

      $this->form_validation->set_rules('client_id', 'client id', $this->config->item('setting_api_key_rules'));
      $this->form_validation->set_rules('client_secret', 'client secret', $this->config->item('setting_api_key_rules'));
      $this->form_validation->set_rules('partner_id', 'partner ID', $this->config->item('setting_api_key_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::UPS_CAPITAL_CLIENT_ID, $this->input->post('client_id'));
          $this->settings->set_value(Settings::UPS_CAPITAL_CLIENT_SECRET, $this->input->post('client_secret'));
          $this->settings->set_value(Settings::UPS_CAPITAL_PARTNER_ID, $this->input->post('partner_id'));


          $data['message'] = 'UPS Capital API keys saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/ups_capital_api_key');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/ups_capital_api_key', $data, true);
      $this->_load($data);
    }

    function repair_request_templates() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-repair_request_templates';
      $data['repair_request_form_sender_template_id'] = $this->settings->get_value(Settings::REPAIR_REQUEST_FORM_SENDER_TEMPLATE_ID);
      $data['repair_request_ups_label_sender_template_id'] = $this->settings->get_value(Settings::REPAIR_REQUEST_UPS_LABEL_SENDER_TEMPLATE_ID);

      $this->form_validation->set_rules('repair_request_form_sender_template_id', 'form sender template', $this->config->item('setting_repair_request_form_sender_template_id_rules'));
      $this->form_validation->set_rules('repair_request_ups_label_sender_template_id', 'UPS label sender template', $this->config->item('setting_repair_request_ups_label_sender_template_id_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::REPAIR_REQUEST_FORM_SENDER_TEMPLATE_ID, $this->input->post('repair_request_form_sender_template_id'));
          $this->settings->set_value(Settings::REPAIR_REQUEST_UPS_LABEL_SENDER_TEMPLATE_ID, $this->input->post('repair_request_ups_label_sender_template_id'));


          $data['message'] = 'Repair request templates saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/repair_request_templates');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }
      $data['message_templates'] = $this->message_templates->list_records();

      $data['page'] = $this->load->view('admin/setting/repair_request_templates', $data, true);
      $this->_load($data);
    }

    function delivery_confirmation_template() {
      $this->load->model('message_templates');
      $data =get_page_data();
      $data['selected_mi'] = 'setting-delivery_confirmation_template';
      $data['delivery_confirmation_template_id'] = $this->settings->get_value(Settings::DELIVERY_CONFIRMATION_TEMPLATE_ID);

      $this->form_validation->set_rules('delivery_confirmation_template_id', 'Ship24 delivery confirmation template', $this->config->item('setting_delivery_confirmation_template_id_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::DELIVERY_CONFIRMATION_TEMPLATE_ID, $this->input->post('delivery_confirmation_template_id'));


          $data['message'] = 'Delivery confirmation template saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/delivery_confirmation_template');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }
      $data['message_templates'] = $this->message_templates->list_records();

      $data['page'] = $this->load->view('admin/setting/delivery_confirmation_template', $data, true);
      $this->_load($data);
    }


    function part_analysis_chatgpt_template() {
      $this->load->model('chatgpt_prompt_templates');
      $data =get_page_data();
      $data['selected_mi'] = 'setting-part_analysis_chatgpt_template';

      $data['service_type_primary_part_analysis_chatgpt_template_id'] = $this->settings->get_value(Settings::SERVICE_TYPE_PRIMARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID);
      $data['overall_primary_part_analysis_chatgpt_template_id'] = $this->settings->get_value(Settings::OVERALL_PRIMARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID);

      $data['service_type_secondary_part_analysis_chatgpt_template_id'] = $this->settings->get_value(Settings::SERVICE_TYPE_SECONDARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID);
      $data['overall_secondary_part_analysis_chatgpt_template_id'] = $this->settings->get_value(Settings::OVERALL_SECONDARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID);


      $this->form_validation->set_rules('service_type_primary_part_analysis_chatgpt_template_id', 'Service type primary part analysis ChatGPT template', $this->config->item('setting_part_analysis_chatgpt_template_id_rules'));
      $this->form_validation->set_rules('overall_primary_part_analysis_chatgpt_template_id', 'Overall primary part analysis ChatGPT template', $this->config->item('setting_part_analysis_chatgpt_template_id_rules'));

      $this->form_validation->set_rules('service_type_secondary_part_analysis_chatgpt_template_id', 'Service type secondary part analysis ChatGPT template', $this->config->item('setting_part_analysis_chatgpt_template_id_rules'));
      $this->form_validation->set_rules('overall_secondary_part_analysis_chatgpt_template_id', 'Overall secondary part analysis ChatGPT template', $this->config->item('setting_part_analysis_chatgpt_template_id_rules'));


      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::SERVICE_TYPE_PRIMARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID, $this->input->post('service_type_primary_part_analysis_chatgpt_template_id'));
          $this->settings->set_value(Settings::OVERALL_PRIMARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID, $this->input->post('overall_primary_part_analysis_chatgpt_template_id'));

          $this->settings->set_value(Settings::SERVICE_TYPE_SECONDARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID, $this->input->post('service_type_secondary_part_analysis_chatgpt_template_id'));
          $this->settings->set_value(Settings::OVERALL_SECONDARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID, $this->input->post('overall_secondary_part_analysis_chatgpt_template_id'));


          $data['message'] = 'Part analysis ChatGPT template saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/part_analysis_chatgpt_template');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }
      $data['chatgpt_prompt_templates'] = $this->chatgpt_prompt_templates->list_records();

      $data['page'] = $this->load->view('admin/setting/part_analysis_chatgpt_template', $data, true);
      $this->_load($data);
    }





    function auto_lapsed_schedule_interval() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-auto_lapsed_schedule_interval';
      $data['auto_lapsed_schedule_interval'] = $this->settings->get_value(Settings::AUTO_LAPSED_SCHEDULE_INTERVAL);
      $this->form_validation->set_rules('auto_lapsed_schedule_interval', 'schedule interval', $this->config->item('setting_auto_lapsed_schedule_interval_rules'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::AUTO_LAPSED_SCHEDULE_INTERVAL, $this->input->post('auto_lapsed_schedule_interval'));


          $data['message'] = 'Auto lapsed schedule interval saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/auto_lapsed_schedule_interval');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/auto_lapsed_schedule_interval', $data, true);
      $this->_load($data);
    }


    function report_exclusion() {
      $this->load->model('customers');
      $data =get_page_data();
      $data['selected_mi'] = 'setting-report-exclusions';

      if ($this->input->server('REQUEST_METHOD') === 'POST') {
        if($this->input->post("clear")) {
          $this->session->set_userdata('customer_exclusion_search_text', "");
        }
        else {
          $search_text = $this->input->post("search_text");
          $this->session->set_userdata('customer_exclusion_search_text', trim($search_text));
        }

      }

      $data["search_text"] = $this->session->userdata('customer_exclusion_search_text');

      $data['sort_col'] = 'account_ts';
      $data['sort_order'] = 'desc';

      $page = 1;

      $uris = array('admin', 'setting', 'report_exclusion', 'page');
      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(4);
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
      $cols = array('id', 'exclude', 'company', "first_name","last_name","phone","phone2", "email");
      $skip_excludes = false;
      $data["records"] = $this->customers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"],"", "", $cols,"",$skip_excludes);

      $data['total_rows']= $this->customers->count_records($data["search_text"],"", "", "", $skip_excludes);
      $data['items_per_page'] = $items_per_page;
      $pagination_link_db = site_url().implode('/', $uris) . "/";
      $data['current_page'] = $page;

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['num_display_entries'] = 3;
      $data['pagination_link_db'] = $pagination_link_db;
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



      $data['customer_view_url'] = get_customer_view_url();
      $data['script_block'] = $this->load->view('admin/setting/script', array(), true);
      $data['search_block'] = $this->load->view('admin/setting/report_exclusion_search_block', $data, true);
      $data['page'] = $this->load->view('admin/setting/report_exclusion', $data, true);


      $this->_load($data);
    }

    function order_item_exclusion() {
      $this->load->model('items');
      $this->load->model('vehicle_details');
      $this->load->model('products');
      $data =get_page_data();
      $data['selected_mi'] = 'setting-order-item-exclusions';

      if ($this->input->server('REQUEST_METHOD') === 'POST') {
        if($this->input->post("clear")) {
          $this->session->set_userdata('item_search_text', "");
        }
        else {
          $search_text = $this->input->post("search_text");
          $this->session->set_userdata('item_search_text', trim($search_text));
        }

      }

      $data["search_text"] = $this->session->userdata('item_search_text');

      $data['sort_col'] = 'items.created';
      $data['sort_order'] = 'desc';

      $page = 1;

      $uris = array('admin', 'setting', 'order_item_exclusion', 'page');
      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(4);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('order_item_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('order_item_sort_order', $get['sort_order']);
      }


      $sort_col = $this->session->userdata('order_item_sort_col');
      $sort_order = $this->session->userdata('order_item_sort_order');

      if ($sort_col) {
        $data['sort_col'] = $sort_col;
      }
      if ($sort_order) {
        $data['sort_order'] = $sort_order;
      }



      $offset = $page - 1;

      $skip_excludes = false;
      $data['records'] = $this->items->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],   $data["search_text"], $skip_excludes);

      foreach ($data['records'] as $record) {
        $record->vehicle_details = null;

        if($record->reg_number) {
          $record->vehicle_details = $this->vehicle_details->get_by_vrm($record->reg_number);
        }
        else if($record->chassis_number) {
         $record->vehicle_details = $this->vehicle_details->get_by_vin($record->chassis_number);
        }


        $record->product =  $this->products->get_by_part_number($record->part_number);
      }
      $data['total_rows'] = $this->items->count_records($data["search_text"], $skip_excludes);

      $data['items_per_page'] = $items_per_page;
      $pagination_link_db = site_url().implode('/', $uris) . "/";
      $data['current_page'] = $page;

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['num_display_entries'] = 3;
      $data['pagination_link_db'] = $pagination_link_db;
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


      $data['script_block'] = $this->load->view('admin/setting/script', array(), true);
      $data['search_block'] = $this->load->view('admin/setting/order_item_exclusion_search_block', $data, true);
      $data['page'] = $this->load->view('admin/setting/order_item_exclusion', $data, true);


      $this->_load($data);
    }

    function parts_exclusion() {
      $this->load->model('items');
      $this->load->model('excluded_parts');
      $data =get_page_data();
      $data['selected_mi'] = 'setting-parts-exclusions';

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




      $data['sort_col'] = 'part_number';
      $data['sort_order'] = 'desc';

      $page = 1;

      $uris = array('admin', 'setting', 'parts_exclusion', 'page');
      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(4);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('parts_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('parts_sort_order', $get['sort_order']);
      }


      $sort_col = $this->session->userdata('parts_sort_col');
      $sort_order = $this->session->userdata('parts_sort_order');

      if ($sort_col) {
        $data['sort_col'] = $sort_col;
      }
      if ($sort_order) {
        $data['sort_order'] = $sort_order;
      }



      $offset = $page - 1;


      $data['records'] = $this->items->list_distinct_parts($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"]);
      foreach ($data['records'] as $record) {
        $record->is_excluded = $this->excluded_parts->get_is_part_number_exists($record->part_number);
        $record->product = $this->products->get_by_part_number($record->part_number);
      }


      $data['total_rows'] = $this->items->count_distinct_parts($data["search_text"]);

      $data['items_per_page'] = $items_per_page;
      $pagination_link_db = site_url().implode('/', $uris) . "/";
      $data['current_page'] = $page;

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['num_display_entries'] = 3;
      $data['pagination_link_db'] = $pagination_link_db;
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


      $data['script_block'] = $this->load->view('admin/setting/script', array(), true);
      $data['search_block'] = $this->load->view('admin/setting/parts_exclusion_search_block', $data, true);
      $data['page'] = $this->load->view('admin/setting/parts_exclusion', $data, true);


      $this->_load($data);
    }

    function tracking_number_exclusion() {
      $this->load->model('shipments');

      $data =get_page_data();
      $data['selected_mi'] = 'setting-tracking-number-exclusions';

      if ($this->input->server('REQUEST_METHOD') === 'POST') {
        if($this->input->post("clear")) {
          $this->session->set_userdata('tracking_number_search_text', "");
        }
        else {
          $search_text = $this->input->post("search_text");
          $this->session->set_userdata('tracking_number_search_text', trim($search_text));
        }

      }

      $data["search_text"] = $this->session->userdata('tracking_number_search_text');




      $data['sort_col'] = 'tracking_number';
      $data['sort_order'] = 'desc';

      $page = 1;

      $uris = array('admin', 'setting', 'tracking_number_exclusion', 'page');
      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(4);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('tracking_number_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('tracking_number_sort_order', $get['sort_order']);
      }


      $sort_col = $this->session->userdata('tracking_number_sort_col');
      $sort_order = $this->session->userdata('tracking_number_sort_order');

      if ($sort_col) {
        $data['sort_col'] = $sort_col;
      }
      if ($sort_order) {
        $data['sort_order'] = $sort_order;
      }



      $offset = $page - 1;
      $criteria ="";

      if($data["search_text"]) {
        $criteria = "tracking_number like '%".$data["search_text"]."%'";
      }

      $filter = array();
      $data['records'] = $this->shipments->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $filter , $criteria, array('id', 'tracking_number', 'is_excluded'));



      $data['total_rows'] = $this->shipments->count_records($filter, $criteria);

      $data['items_per_page'] = $items_per_page;
      $pagination_link_db = site_url().implode('/', $uris) . "/";
      $data['current_page'] = $page;

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['num_display_entries'] = 3;
      $data['pagination_link_db'] = $pagination_link_db;
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


      $data['script_block'] = $this->load->view('admin/setting/script', array(), true);
      $data['search_block'] = $this->load->view('admin/setting/tracking_number_search_block', $data, true);
      $data['page'] = $this->load->view('admin/setting/list_tracking_numbers', $data, true);


      $this->_load($data);
    }

    function priority_weightages() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-priority_weightages';

      $data['weightage_order_time_received'] = $this->settings->get_value(Settings::WEIGHTAGE_ORDER_TIME_RECEIVED);
      $data['weightage_service_type'] = $this->settings->get_value(Settings::WEIGHTAGE_SERVICE_TYPE);
      $data['weightage_sales_note_time'] = $this->settings->get_value(Settings::WEIGHTAGE_SALES_NOTE_TIME);

    /*  if($data['weightage_order_time_received'] < 0) {
        $data['weightage_order_time_received'] = $this->config->item('setting_default_weightage_order_time_received');
      }
      if($data['weightage_service_type'] < 0) {
        $data['weightage_service_type'] = $this->config->item('setting_default_weightage_service_type');
      }
      if($data['weightage_sales_note_time'] < 0) {
        $data['weightage_sales_note_time'] = $this->config->item('setting_default_weightage_sales_note_time');
      }*/


      $this->form_validation->set_rules('weightage_order_time_received', 'weightage order time received', $this->config->item('setting_weightage_order_time_received_rules'));
      $this->form_validation->set_rules('weightage_service_type', 'weightage service type', $this->config->item('setting_weightage_service_type_rules'));
      $this->form_validation->set_rules('weightage_sales_note_time', 'weightage sales note time', $this->config->item('setting_weightage_sales_note_time_rules'));


      try {
        if ($this->form_validation->run()) { // validation ok
          $weightage_order_time_received = intval($this->input->post('weightage_order_time_received'));
          $weightage_service_type = intval($this->input->post('weightage_service_type'));
          $weightage_sales_note_time = intval($this->input->post('weightage_sales_note_time'));

          $total_weightage = $weightage_order_time_received + $weightage_service_type + $weightage_sales_note_time ;
          if($total_weightage < 100) {
              throw new Exception ("Sum of weightages needs to be 100%.");
          }

          $this->settings->set_value(Settings::WEIGHTAGE_ORDER_TIME_RECEIVED, $weightage_order_time_received );
          $this->settings->set_value(Settings::WEIGHTAGE_SERVICE_TYPE, $weightage_service_type);
          $this->settings->set_value(Settings::WEIGHTAGE_SALES_NOTE_TIME, $weightage_sales_note_time);


          $data['message'] = 'Priority weightages saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/priority_weightages');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/priority_weightages', $data, true);
      $this->_load($data);
    }


    function grade_contact_margin() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-contact-margin';

      $data['grades'] = array_keys(Settings::GRADE_CONTACT_MARGINS);


      $data["grade_margins"] = get_grade_margins();


      foreach ($data['grades'] as $grade) {
        if(!isset($data["grade_margins"][$grade])) {
          $data["grade_margins"][$grade] = Settings::GRADE_CONTACT_MARGINS[$grade];
        }
        $this->form_validation->set_rules($grade, $grade, $this->config->item('setting_contact_date_margin_rules'));

      }

      try {
        if ($this->form_validation->run()) { // validation ok

          $values = array();
          foreach ($data['grades'] as $grade) {
            $values[] = $grade.":".$this->input->post($grade);
          }


          $this->settings->set_value(Settings::CONTACT_DATE_MARGINS, @implode(",", $values));



          $data['message'] = 'Changes saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/grade_contact_margin');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/grade_contact_margin', $data, true);
      $this->_load($data);
    }

    function fleet_ranking() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-fleet-ranking';



      $data['fleet_rankings'] = get_fleet_rankings();
      asort($data['fleet_rankings']);
      $data['fleets'] = array_keys($data['fleet_rankings']);



      foreach ($data['fleets'] as $fleet) {
        $fld_name = "fleet_".$fleet;
        $this->form_validation->set_rules($fld_name, "$fleet rank", $this->config->item('setting_fleet_ranking_rules'));

      }

      try {
        if ($this->form_validation->run()) { // validation ok

          $values = array();
          foreach ($data['fleets'] as $fleet) {
            $fld_name = "fleet_".$fleet;
            $values[$fleet] = $this->input->post($fld_name);
          }


          $this->settings->set_value(Settings::FLEET_RANKINGS, serialize($values));



          $data['message'] = 'Changes saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/fleet_ranking');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/fleet_ranking', $data, true);
      $this->_load($data);
    }

    function subcategory_url () {
      $this->load->model('products');
      $this->load->model('subcategory_urls');

      $data =get_page_data();
      $data['selected_mi'] = 'setting-subcategory-url';

      $data['sort_col'] = 'subcategory_name';
      $data['sort_order'] = 'asc';





      $page = 1;

      $uris = array('admin', 'setting', 'subcategory_url', 'page');
      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(4);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('subcategory_url_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('subcategory_url_sort_order', $get['sort_order']);
      }


      $sort_col = $this->session->userdata('subcategory_url_sort_col');
      $sort_order = $this->session->userdata('subcategory_url_sort_order');

      if ($sort_col) {
        $data['sort_col'] = $sort_col;
      }
      if ($sort_order) {
        $data['sort_order'] = $sort_order;
      }



      $offset = $page - 1;

      $data["records"] = $this->products->list_subcategory($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);
      foreach ($data["records"] as $record) {
        if(!$record->subcategory_url_id) {
          $record->subcategory_url_id = $this->subcategory_urls->create(array('subcategory_name' => $record->subcategory_name, 'url'=>''));
          if(is_null($record->subcategory_url_id)) {
            set_flash_message("Something failed, could not create subcategory URL.");
            loge("Error in setting/subcategory_url, could not create subcategory URL - subcategory name: ".$record->subcategory_name);

            redirect('admin/product');
          }

        }

      }


      $data['total_rows']= $this->products->count_subcategory();
      $data['items_per_page'] = $items_per_page;
      $pagination_link_db = site_url().implode('/', $uris) . "/";
      $data['current_page'] = $page;

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['num_display_entries'] = 3;
      $data['pagination_link_db'] = $pagination_link_db;
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



      $data['script_block'] = $this->load->view('admin/setting/subcategory_url/script', array(), true);


      $data['page'] = $this->load->view('admin/setting/subcategory_url/list_subcategory_urls', $data, true);


      $this->_load($data);
    }


    function parts_summary() {
      $this->load->model('parts_summary');

      $data =get_page_data();
      $data['selected_mi'] = 'setting-part-summary';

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

      $uris = array('admin', 'setting', 'parts_summary', 'page');
      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(4);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('productive_time_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('productive_time_sort_order', $get['sort_order']);
      }


      $sort_col = $this->session->userdata('productive_time_sort_col');
      $sort_order = $this->session->userdata('productive_time_sort_order');

      if ($sort_col) {
        $data['sort_col'] = $sort_col;
      }
      if ($sort_order) {
        $data['sort_order'] = $sort_order;
      }



      $offset = $page - 1;

      $data["records"] = $this->parts_summary->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"]);

      $data['total_rows']= $this->parts_summary->count_records($data["search_text"]);
      $data['items_per_page'] = $items_per_page;
      $pagination_link_db = site_url().implode('/', $uris) . "/";
      $data['current_page'] = $page;

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['num_display_entries'] = 3;
      $data['pagination_link_db'] = $pagination_link_db;
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



      $data['script_block'] = $this->load->view('admin/setting/parts_summary/script', array(), true);

      $data['search_block'] = $this->load->view('admin/setting/parts_summary/search_block', $data, true);
      $data['page'] = $this->load->view('admin/setting/parts_summary/list_parts_summary', $data, true);


      $this->_load($data);
    }


    function data_table_attributes() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-data-table-attributes';

      $data['table_rows_per_page'] = $this->settings->get_value(Settings::DATA_TABLE_ROWS_PER_PAGE);
      if (!$data['table_rows_per_page']) {
        $data['table_rows_per_page'] = $this->config->item('table_rows_page');
      }
      $this->form_validation->set_rules('table_rows_per_page', 'rows per page', $this->config->item('setting_data_table_rows_per_page'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::DATA_TABLE_ROWS_PER_PAGE, $this->input->post('table_rows_per_page'));



          $data['message'] = 'Changes saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/data_table_attributes');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/data_table_attributes', $data, true);
      $this->_load($data);
    }


    function default_label_template() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-default-label-template';

      $data['default_label_template_product_name'] = $this->settings->get_value(Settings::DEFAULT_LABEL_TEMPLATE_PRODUCT_NAME);
      if (!$data['default_label_template_product_name']) {
        $data['default_label_template_product_name'] = $this->config->item('default_label_template_product_name');
      }

      $data['default_label_template_qrcode_path'] = $this->settings->get_value(Settings::DEFAULT_LABEL_TEMPLATE_QRCODE_PATH);
      if (!$data['default_label_template_qrcode_path']) {
        $data['default_label_template_qrcode_path'] = "";
      }



      $this->form_validation->set_rules('default_label_template_product_name', 'product name', $this->config->item('setting_default_label_template_product_name'));
      $this->form_validation->set_rules('default_label_template_qrcode_path', 'QR code path', $this->config->item('setting_default_label_template_qrcode_path'));


      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::DEFAULT_LABEL_TEMPLATE_PRODUCT_NAME, $this->input->post('default_label_template_product_name'));
          $this->settings->set_value(Settings::DEFAULT_LABEL_TEMPLATE_QRCODE_PATH, $this->input->post('default_label_template_qrcode_path'));



          $data['message'] = 'Changes saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/default_label_template');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/default_label_template', $data, true);
      $this->_load($data);
    }

    function call_plus_instructions() {
      $this->load->model('custom_fields');
      $this->load->helper('call_plus');

      $data =get_page_data();
      $data['selected_mi'] = 'setting-call-plus-instructions';

      $data['n_blocks'] = 3;

      $data['block_titles'] = array();
      $data['block_contents'] = array();
      $default_instruction_blocks = get_default_call_plus_instructions();
      for ($n= 0; $n < $data['n_blocks']; $n++) {
        $suffix = $n + 1;
        $name = 'call_plus_instruction_'.$suffix;
        $custom_field = $this->custom_fields->get_by_name($name);
        $data['block_titles'][$n] = "";
        $data['block_content'][$n] = "";

        if($custom_field && $custom_field->label) {
          $data['block_titles'][$n] = $custom_field->label;
          $data['block_content'][$n] = $custom_field->value;
        }
        else {
          $data['block_titles'][$n] = $default_instruction_blocks[$n]['label'];
          $data['block_content'][$n] = $default_instruction_blocks[$n]['value'];
        }


        $this->form_validation->set_rules($name."_title", 'title', 'trim');
        $this->form_validation->set_rules($name."_content", 'content', 'trim');
      }






      try {
        if ($this->form_validation->run()) { // validation ok

          for ($n= 0; $n < $data['n_blocks']; $n++) {
            $suffix = $n + 1;
            $name = 'call_plus_instruction_'.$suffix;
            $label = $this->input->post($name."_title");
            $value = $this->input->post($name."_content");


            $this->custom_fields->set_value($name, $label, $value);
          }


          $data['message'] = 'Changes saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/call_plus_instructions');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/call_plus_instructions', $data, true);
      $this->_load($data);
    }

    function call_logs() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-call-logs';

      $data['call_logs_highlight_tags_positive'] = $this->settings->get_value(Settings::CALL_LOGS_HIGHLIGHT_TAGS_POSITIVE);
      $data['call_logs_highlight_tags_negative'] = $this->settings->get_value(Settings::CALL_LOGS_HIGHLIGHT_TAGS_NEGATIVE);


      $this->form_validation->set_rules('call_logs_highlight_tags_positive', 'call logs highlight tags (positive)', $this->config->item('setting_call_logs_highlight_tags'));
      $this->form_validation->set_rules('call_logs_highlight_tags_negative', 'call logs highlight tags (negative)', $this->config->item('setting_call_logs_highlight_tags'));



      try {
        if ($this->form_validation->run()) { // validation ok

          $this->settings->set_value(Settings::CALL_LOGS_HIGHLIGHT_TAGS_POSITIVE, $this->input->post('call_logs_highlight_tags_positive'));
          $this->settings->set_value(Settings::CALL_LOGS_HIGHLIGHT_TAGS_NEGATIVE, $this->input->post('call_logs_highlight_tags_negative'));



          $data['message'] = 'Changes saved successfully.';

          set_flash_message($data['message']);

          redirect('admin/setting/call_logs');
        }


      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }

      $data['page'] = $this->load->view('admin/setting/call_logs', $data, true);
      $this->_load($data);
    }

    function refresh_crm() {
      $data =get_page_data();
      $data['selected_mi'] = 'setting-refresh-crm';
      $data["time_in_hours"] = 1;
      $data["refresh_type"] = 'all';


      $refresh_type = $this->settings->get_value(Settings::REFRESH_CRM_REFRESH_TYPE);
      if(in_array($refresh_type, array('all', 'mailchimp_campaign_notes',  'twilio_messages', 'parts', 'customer_dates', 'invoices', 'orders', 'customers',  'call_logs', 'custom_fields', 'catalog_templates', 'part_analysis_summary'))) {
        $data["refresh_type"] = $refresh_type;
      }


      $refresh_status_val = $this->settings->get_value(Settings::REFRESH_CRM_REQUEST_STATUS);
      if(!$refresh_status_val) {
  			$refresh_status_val = Settings:: JOB_NONE;
  		}

      $data['refresh_status_val'] = $refresh_status_val;

      $data['last_message'] = $this->settings->get_value(Settings::REFRESH_CRM_LAST_MESSAGE);
      $data['script_block'] = $this->load->view('admin/setting/script', array(), true);
      $data['page'] = $this->load->view('admin/setting/refresh_crm', $data, true);
      $this->_load($data);
    }

    function import() {
      $this->load->helper('import');
      $data =get_page_data();
      $data['selected_mi'] = 'setting-import';
      if ($this->input->server('REQUEST_METHOD') === 'POST') {


          $form_name = $this->input->post("form_name");
          if($form_name == 'enquiry_import_form') {
            $data = $this->_import_enquiries($data);

          }
          else if($form_name == 'leadinfo_companies_import_form') {
            $data = $this->_import_leadinfo($data, 'companies');
          }

          else if($form_name == 'leadinfo_page_views_import_form') {
            $data = $this->_import_leadinfo($data, 'page_views');
          }



      }

      $data['enquiries_block'] = $this->load->view('admin/setting/import/enquiries_block', $data, true);
      $data['leadinfo_companies_block'] = $this->load->view('admin/setting/import/leadinfo_companies_block', $data, true);
      $data['leadinfo_page_views_block'] = $this->load->view('admin/setting/import/leadinfo_page_views_block', $data, true);

      $data['page'] = $this->load->view('admin/setting/import/main', $data, true);
      $this->_load($data);
    }

    function _import_enquiries($data) {

      $rules = 'trim';
      if(empty($_FILES['enquiry_csv']['name'])) {
        $rules = 'trim|required';
      }
      $this->form_validation->set_rules('enquiry_csv', 'Enquiries file (in CSV format)', $rules);


      try {
        if ($this->form_validation->run()) { // validation ok

          if(!isset($_FILES['enquiry_csv']) || $_FILES['enquiry_csv']['size'] <= 0) {
            throw new Exception ("Invalid file or the file is empty");
          }

          $message = validate_enquiry_csv_upload('enquiry_csv');


          if($message) {
            throw new Exception ($message);
          }
          $csv_file = $_FILES['enquiry_csv']['tmp_name'];
          $error_messages = import_enquiries_csv($csv_file);
          if(!empty ($error_messages)) {
            throw new Exception (implode("<br>", $error_messages));
          }

          set_flash_message("Imported {$_FILES['enquiry_csv']['name']} successfully.");
          redirect('admin/setting/import');

        }
      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }
      return $data;

    }

    function _import_leadinfo($data, $type) {
      $fname = 'leadinfo_csv_'.$type;

      $rules = 'trim';
      if(empty($_FILES[$fname]['name'])) {
        $rules = 'trim|required';
      }
      $this->form_validation->set_rules($fname, 'Leadinfo file (in CSV format)', $rules);


      try {
        if ($this->form_validation->run()) { // validation ok



          if(!isset($_FILES[$fname]) || $_FILES[$fname]['size'] <= 0) {
            throw new Exception ("Invalid file or the file is empty");
          }

          $message = validate_leadinfo_csv_upload($fname);


          if($message) {
            throw new Exception ($message);
          }
          $csv_file = $_FILES[$fname]['tmp_name'];
          $error_messages = ($type == 'companies') ? import_leadinfo_companies_csv($csv_file) :
          import_leadinfo_page_views_csv($csv_file);

          if(!empty ($error_messages)) {
            throw new Exception (implode("<br>", $error_messages));
          }

          set_flash_message("Imported {$_FILES[$fname]['name']} successfully.");
          redirect('admin/setting/import');

        }
      } catch (exception $excep) {
        $data['errors'][] = $excep->getMessage();
      }
      return $data;

    }


    function download_enquiries_sample_csv() {
      download_sample_csv(IMPORT_SAMPLES_PATH, 'forminator-export-sample.csv');
    }

    function download_leadinfo_companies_csv() {
      download_sample_csv(IMPORT_SAMPLES_PATH, 'leadinfo-export-companies-sample.csv');
    }

    function download_leadinfo_page_views_csv() {
      download_sample_csv(IMPORT_SAMPLES_PATH, 'leadinfo-export-page-views-sample.csv');
    }





  }
