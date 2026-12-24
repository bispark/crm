<?php
/*
* Created on October 25, 2025
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Call_plus extends Base_Controller {

  function __construct() {

    parent::__construct();
    check_agent_or_manager_or_admin();
    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('users');
    $this->load->model('custom_fields');
    $this->load->model('call_plus_forms');


    $this->load->model('customers');
    $this->load->model('enquiries');

    $this->load->model('orders');
    $this->load->model('items');
    $this->load->model('shipments');
    $this->load->model('campaign_messages');
    $this->load->model('short_campaign_messages');
    $this->load->model('catalog_requests');
    $this->load->model('message_templates');
    $this->load->model('notes');
    $this->load->model('enquiry_notes');
    $this->load->model('call_logs');
    $this->load->model('missed_opportunities');
    $this->load->model('vehicle_details');



    $this->load->helper('engineering');
    $this->load->helper('campaign');
    $this->load->helper('short_campaign');
    $this->load->helper('call_plus');
    $this->load->helper('fixably');
    $this->load->helper('reg_data');
    $this->load->helper('catalog');
    $this->load->helper('fleet_addition');



    $error_delimiters = get_error_delimiters();
    $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

    //do not change this, object pointed to  form_obj is used by form_error helper!
    $this->form_validation = $this->user_validation;
    $this->call_plus_form = null;

  }

  function index() {

    $data =get_page_data();
    $data['selected_mi'] = 'call_plus';

    $data['sort_col'] = 'created';
    $data['sort_order'] = 'desc';

    $data['load_fixably_order_id'] = get_load_fixably_order_id();
    if($data['load_fixably_order_id']) {
      set_load_fixably_order_id('');
    }

    $data['load_fixably_customer_id'] = get_load_fixably_customer_id();
    if($data['load_fixably_customer_id']) {
      set_load_fixably_customer_id('');
    }

    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('call_plus_filter_call_date_dmy', "");
        $this->session->set_userdata('call_plus_filter_user_id', "");
        $this->session->set_userdata('call_plus_filter_status', "");
        $this->session->set_userdata('call_plus_filter_call_type_id', "");
        $this->session->set_userdata('call_plus_filter_search_text', "");

      }
      else {
        $filter_call_date_dmy = $this->input->post("filter_call_date_dmy");
        $this->session->set_userdata('call_plus_filter_call_date_dmy', $filter_call_date_dmy);

        $filter_user_id = $this->input->post("filter_user_id");
        $this->session->set_userdata('call_plus_filter_user_id', $filter_user_id);

        $filter_status = $this->input->post("filter_status");
        $this->session->set_userdata('call_plus_filter_status', $filter_status);

        $filter_call_type_id = $this->input->post("filter_call_type_id");
        $this->session->set_userdata('call_plus_filter_call_type_id', $filter_call_type_id);

        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('call_plus_filter_search_text', trim($search_text));

      }
    }

    $data["filter_call_date_dmy"] = $this->session->userdata('call_plus_filter_call_date_dmy');
    $data["filter_user_id"] = $this->session->userdata('call_plus_filter_user_id');
    $data["filter_status"] = $this->session->userdata('call_plus_filter_status');
    $data["filter_call_type_id"] = $this->session->userdata('call_plus_filter_call_type_id');
    $data["search_text"] = $this->session->userdata('call_plus_filter_search_text');



    $page = 1;

    $uris = array( 'call_plus', 'index', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('call_plus_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('call_plus_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('call_plus_sort_col');
    $sort_order = $this->session->userdata('call_plus_sort_order');
    $sort_col = $this->session->userdata('call_plus_sort_col');
    $sort_order = $this->session->userdata('call_plus_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;
    $user_id = (get_is_admin() || get_is_manager())  ? $data["filter_user_id"] : get_user_id();
    $filter_date_ymd = $data["filter_call_date_dmy"] ? date('Y-m-d', strtotime($data["filter_call_date_dmy"])) : '';
    $pending_status_yes_no = "";
    if($data["filter_status"]) {
      $pending_status_yes_no = ($data["filter_status"] == 'pending')? VALUE_YES : VALUE_NO;
    }

    $data['records'] = $this->call_plus_forms->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $user_id, $filter_date_ymd,   $pending_status_yes_no, $data["filter_call_type_id"],$data["search_text"]);

    foreach ($data['records']  as $record ) {
      $record->call_summary = "";
      if($record->call_id) {
        $record->call_summary = $this->call_logs->get_call_summary($record->call_id);
      }
      $record->caller_details_modified = VALUE_NO;
      $record->customer_details_modified = VALUE_NO;
      $record->fleets_modified = VALUE_NO;
      $record->action_items_completed = VALUE_NO;
      $record->campaigns_confimed = VALUE_NO;
      $record->reg_followup_done = VALUE_NO;

      $fields_modified = @explode(",", $record->fields_modified);
      if(!is_array($fields_modified )) {
        $fields_modified = array($fields_modified);
      }
      if (array_intersect($fields_modified, array('phone', 'phone2','email', /*'contact_name',*/ 'first_name', 'last_name', 'company',
      'job_title', 'lead', 'address1', 'address2', 'city', 'state', 'country', 'postcode'))) {
        $record->caller_details_modified = VALUE_YES;
      }
      if (array_intersect($fields_modified, array( 'account_type', 'customer_type'))) {
        $record->customer_details_modified = VALUE_YES;
      }

      if (array_intersect($fields_modified, call_plus_get_modifiable_fleets())) {
        $record->fleets_modified = VALUE_YES;
      }
      if (array_intersect($fields_modified, array('email_template_id', 'review_email_template_id', 'short_message_template_id','warranty_email_template_id', 'repair_email_template_id','note', 'catalog_request'))) {
        $record->action_items_completed = VALUE_YES;
      }
      if( str_contains($record->campaigns_reached, 'email_confirmed') ||
      str_contains($record->campaigns_reached, 'catalog_confirmed') ||
      str_contains($record->campaigns_reached, 'short_message_confirmed') ||
      str_contains($record->campaigns_reached, 'review_confirmed') ||
      str_contains($record->campaigns_reached, 'call_confirmed') ) {
        $record->campaigns_confimed = VALUE_YES;
      }

      if( str_contains($record->campaigns_reached, 'email_not_confirmed') ||
      str_contains($record->campaigns_reached, 'catalog_not_confirmed') ||
      str_contains($record->campaigns_reached, 'short_message_not_confirmed') ||
      str_contains($record->campaigns_reached, 'review_not_confirmed') ||
      str_contains($record->campaigns_reached, 'call_not_confirmed') ) {
        $record->campaigns_confimed = VALUE_YES;
      }
      if(in_array($record->reg_followup_action_id, array(Vehicle_details::REG_FOLLOWUP_SEND_EMAIL, Vehicle_details::REG_FOLLOWUP_SEND_MMS, Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP)) ) {
        $record->reg_followup_done = VALUE_YES;
      }

    }


    $total_rows = $this->call_plus_forms->count_records($user_id, $filter_date_ymd,   $pending_status_yes_no, $data['search_text']);

    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;


    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;
    $data['total_rows'] = $total_rows;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;


    $data['filter_users'] = $this->call_plus_forms->list_agents();

    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['filter_block'] = "";
    if(get_is_admin() || get_is_manager()) {
      $data['filter_block'] = $this->load->view('call_plus/filter_block', $data, true);
    }

    $data['script_block'] = $this->load->view('call_plus/script_list', array(), true);
    $data['page'] = $this->load->view('call_plus/list_call_plus_forms', $data, true);



    $this->_load($data);

  }


  public function view_call_log($call_uuid=""){

    if(!$call_uuid) {
      set_flash_message("Invalid call UUID.");
      redirect('call_plus/index');
    }
    $call_id= $this->call_plus_forms->get_call_id_by_uuid($call_uuid);
    if(!$call_id) {
      set_flash_message("No call Id for the call UUID $call_uuid found.");
      redirect('call_plus/index');
    }
    redirect('call_log/index/'.$call_id);
  }


  public function edit($call_uuid="", $force_edit = VALUE_NO){
    $data =get_page_data();
    $data['selected_mi'] = 'call_plus';

    if(!$call_uuid) {
      set_flash_message("Call UUID is missing - call plus form can not be loaded without call UUID.");
      redirect('call_plus/index');
    }



    $data['force_edit'] = $force_edit;




    $data['is_popup_view'] = false;
    $data['page_title'] = "Call Plus ~ $call_uuid";

    $data['show_nav_search_bar'] = false;
    set_left_navigation_collapsed(true);



    $customer_id = 0; //1016;
    $enquiry_id = 0;

    $data['vehicle_data_searched'] = false;


    $data['call_uuid'] = $call_uuid;
    $data['call_plus_form'] = $call_uuid?  $this->call_plus_forms->get_by_call_uuid($call_uuid) : null;


    /* view permission */
    if($data['call_plus_form']) {
      if(!get_can_edit_call_plus_form($data['call_plus_form']) && !get_can_view_call_plus_form($data['call_plus_form']) && !get_can_force_edit_call_plus_form($data['call_plus_form'])) {
        set_flash_message("Invalid authorization.");
        redirect('call_plus/index');
      }
    }


    $data['last_fleet_update_ts'] = 0;
    if($data['call_plus_form']) {
      $customer_id = $data['call_plus_form']->customer_id;
      $called_number =  $data['call_plus_form']->called_number ? $data['call_plus_form']->called_number : $data['call_plus_form']->phone;
      $data['page_title'] = "Call Plus ~ $called_number";

      //  if($data['call_plus_form']->is_pending == VALUE_YES) {
      $data['last_fleet_update_ts'] = $this->customers->get_last_fleet_update_ts($customer_id);
      //  }

      $enquiry_id = $data['call_plus_form']->enquiry_id;
    }


    //submitted forms can not be edited.
    $data['disabled'] = !is_null($data['call_plus_form']) && $data['call_plus_form']->is_pending == VALUE_NO ? 'disabled': '';
    $data['action_items_disabled'] = "";

    if($force_edit == VALUE_YES) {
      if(!get_can_force_edit_call_plus_form($data['call_plus_form'])) {
        set_flash_message("Invalid authorization, action not permitted.");
        redirect('call_plus/index');
      }
      if($data['call_plus_form'] && $data['call_plus_form']->is_pending == VALUE_NO) {
        $data['call_plus_form']->is_pending = VALUE_YES;
        $data['action_items_disabled'] = "disabled";
        $data['disabled'] = "";
      }
    }







    $customer_type_options_str = $this->custom_fields->get_value( Custom_fields::NAME_CUSTOMER_TYPE);
    $data['customer_type_options'] = $customer_type_options_str ? unserialize($customer_type_options_str): array();

    $account_type_options_str = $this->custom_fields->get_value( Custom_fields::NAME_ACCOUNT_TYPE);
    $data['account_type_options'] = $account_type_options_str ? unserialize($account_type_options_str): array();

    $lead_options_str = $this->custom_fields->get_value( Custom_fields::NAME_LEAD);
    $data['lead_options'] = $lead_options_str ? unserialize($lead_options_str): array();


    $fleet_custom_fields = $this->custom_fields->list_records( Custom_fields::FLEET_NAME_PREFIX);
    $data['fleets'] = array();
    $fleet_names =  array();
    foreach ($fleet_custom_fields as $field) {
      $options = unserialize($field->value);
      $brand = trim(str_replace("Fleet", "", $field->label));

      $data['fleets'][] = array('brand' => $brand, 'name' => $field->name, 'options' => $options);

      $fleet_names []= $field->name;
    }
    $data['customer_fleets'] = array();
    if($data['call_plus_form'] && $data['call_plus_form']->fleets) {
      $data['customer_fleets'] = unserialize($data['call_plus_form']->fleets);
    }



    //add fleets based on line item parts.
    if($customer_id) {
      $item_vehicle_types = $this->items->get_customer_vehicle_types($customer_id);

      foreach ($item_vehicle_types as $item_vehicle_type) {
        $vehicle_type = strtolower($item_vehicle_type);
        $customer_fleet_key = 'fleet-'.$vehicle_type;
        if(!isset($data['customer_fleets'][$customer_fleet_key]) || empty($data['customer_fleets'][$customer_fleet_key])) {
          $brand = ($vehicle_type == 'man' || $vehicle_type == 'daf') ? strtoupper($vehicle_type): ucfirst($vehicle_type);
          $data['customer_fleets'][$customer_fleet_key] = array($brand);
        }
      }
    }







    foreach ($fleet_names as $attribute_name) {
      $this->form_validation->set_rules($attribute_name."[]", 'fleet', "trim");
    }


    $data['is_other_call_type'] = false;
    if($this->input->post('call_type_id') == Call_plus_forms::CALL_TYPE_OTHER || ($data['call_plus_form'] && ($data['call_plus_form']->call_type_id == Call_plus_forms::CALL_TYPE_OTHER))) {
      $data['is_other_call_type'] = true;
    }
    $data['is_missed_opportunity_call_type'] = false;
    if($this->input->post('call_type_id') == Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY || ($data['call_plus_form'] && ($data['call_plus_form']->call_type_id == Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY))) {
      $data['is_missed_opportunity_call_type'] = true;
    }



    //$this->form_validation->set_rules('contact_name', 'contact name', $this->config->item('call_plus_contact_name_rules'));
    $this->form_validation->set_rules('cp_first_name', 'first name', $this->config->item('call_plus_first_name_rules'));
    $this->form_validation->set_rules('cp_last_name', 'last name', $this->config->item('call_plus_last_name_rules'));

    $this->form_validation->set_rules('email', 'email', $this->config->item('call_plus_email_rules'));
    $this->form_validation->set_rules('phone', 'phone', $this->config->item('call_plus_phone_rules'));
    $this->form_validation->set_rules('phone2', 'phone (2)', $this->config->item('call_plus_phone2_rules'));
    $this->form_validation->set_rules('job_title', 'job title', $this->config->item('call_plus_job_title_rules'));
    $this->form_validation->set_rules('cp_company', 'company', $this->config->item('call_plus_company_rules'));
    $this->form_validation->set_rules('cp_address1', 'address(1)', $this->config->item('call_plus_address1_rules'));
    $this->form_validation->set_rules('cp_address2', 'address(2)', $this->config->item('call_plus_address2_rules'));
    $this->form_validation->set_rules('cp_city', 'city', $this->config->item('call_plus_city_rules'));
    $this->form_validation->set_rules('cp_state', 'state', $this->config->item('call_plus_state_rules'));
    $this->form_validation->set_rules('cp_country', 'country', $this->config->item('call_plus_country_rules'));
    $this->form_validation->set_rules('cp_postcode', 'postcode', $this->config->item('call_plus_postcode_rules'));

    $this->form_validation->set_rules('customer_type', 'customer type', $this->config->item('call_plus_customer_type_rules'));
    $this->form_validation->set_rules('lead[]', 'lead', $this->config->item('call_plus_lead_rules'));
    $this->form_validation->set_rules('account_type', 'account type', $this->config->item('call_plus_account_type_rules'));

    $this->form_validation->set_rules('call_type_other_comments', 'other comments', $this->config->item('call_plus_call_type_other_comments_rules'));
    //  $this->form_validation->set_rules('missed_opportunity_fault', 'missed opportunity faults', $this->config->item('call_plus_missed_opportunity_fault_rules'));
    $part_description_rules = $data['is_missed_opportunity_call_type'] ? 'required' : '';
    $this->form_validation->set_rules('missed_opportunity_part_description', 'part description', $this->config->item('call_plus_missed_opportunity_part_description_rules')."|".$part_description_rules);
    //  $this->form_validation->set_rules('missed_opportunity_vehicle', 'missed opportunity vehicle', $this->config->item('call_plus_missed_opportunity_vehicle_rules'));

    $this->form_validation->set_rules('email_template_id', 'email template', 'trim');


    $this->form_validation->set_rules('reg_followup_comments', 'comments', $this->config->item('call_plus_reg_followup_comments_rules'));
    $this->form_validation->set_rules('reg_followup_message_template_id_email', 'message template', $this->config->item('call_plus_reg_followup_message_template_id_rules'));
    $this->form_validation->set_rules('reg_followup_message_template_id_mms', 'message template', $this->config->item('call_plus_reg_followup_message_template_id_rules'));
    $this->form_validation->set_rules('reg_followup_message_template_id_whatsapp', 'message template', $this->config->item('call_plus_reg_followup_message_template_id_rules'));


    $this->form_validation->set_rules('reg_followup_part_number', 'part number', $this->config->item('call_plus_reg_followup_part_number_rules'));
    $this->form_validation->set_rules('reg_followup_search_text', 'reg search text', $this->config->item('call_plus_reg_followup_search_text_rules'));
    $this->form_validation->set_rules('reg_followup_filter_make', 'make', $this->config->item('call_plus_reg_followup_filter_make_rules'));
    $this->form_validation->set_rules('reg_followup_filter_model', 'model', $this->config->item('call_plus_reg_followup_filter_model_rules'));
    $this->form_validation->set_rules('reg_followup_filter_year', 'year', $this->config->item('call_plus_reg_followup_filter_year_rules'));
    $this->form_validation->set_rules('reg_followup_all_products', 'all products', $this->config->item('call_plus_reg_followup_all_products_rules'));
    //hidden - from reg API searched data/response,
    $this->form_validation->set_rules('reg_followup_euro_status', 'euro status', 'trim');
    $this->form_validation->set_rules('reg_followup_make', 'make', 'trim');
    $this->form_validation->set_rules('reg_followup_model', 'model', 'trim');
    $this->form_validation->set_rules('reg_followup_year', 'year', 'trim');
    $this->form_validation->set_rules('reg_followup_vrm', 'vrm', 'trim');




    $data['edit_action'] = !is_null($data['call_plus_form']);




    if ($this->input->server('REQUEST_METHOD') === 'POST') {


      if ($this->form_validation->run()) { // validation ok

        $is_fleet_modified = false;
        $modified_fields =  array();
        foreach ($data['fleets'] as $fleet) {
          $cbx_fld_name = "is_".$fleet['name']."_modified";
          $is_modified = $this->input->post($cbx_fld_name);
          if($is_modified == 1) {
            $modified_fields[] = $fleet['name'];
            $is_fleet_modified = true;
          }
        }




        if($this->input->post('is_phone_modified') == 1) {
          $modified_fields[] = 'phone';
        }
        if($this->input->post('is_phone2_modified') == 1) {
          $modified_fields[] = 'phone2';
        }
        if($this->input->post('is_email_modified') == 1) {
          $modified_fields[] = 'email';
        }
        //  if($this->input->post('is_contact_name_modified') == 1) {
        //  $modified_fields[] = 'contact_name';
        //}
        if($this->input->post('is_first_name_modified') == 1) {
          $modified_fields[] = 'first_name';
        }
        if($this->input->post('is_last_name_modified') == 1) {
          $modified_fields[] = 'last_name';
        }
        if($this->input->post('is_company_modified') == 1) {
          $modified_fields[] = 'company';
        }

        if($this->input->post('is_address1_modified') == 1) {
          $modified_fields[] = 'address1';
        }
        if($this->input->post('is_address2_modified') == 1) {
          $modified_fields[] = 'address2';
        }
        if($this->input->post('is_city_modified') == 1) {
          $modified_fields[] = 'city';
        }
        if($this->input->post('is_state_modified') == 1) {
          $modified_fields[] = 'state';
        }
        if($this->input->post('is_country_modified') == 1) {
          $modified_fields[] = 'country';
        }

        if($this->input->post('is_postcode_modified') == 1) {
          $modified_fields[] = 'postcode';
        }


        if($this->input->post('is_job_title_modified') == 1) {
          $modified_fields[] = 'job_title';
        }

        if($this->input->post('is_account_type_modified') == 1) {
          $modified_fields[] = 'account_type';
        }

        if($this->input->post('is_customer_type_modified') == 1) {
          $modified_fields[] = 'customer_type';
        }

        if($this->input->post('is_lead_modified') == 1) {
          $modified_fields[] = 'lead';
        }



        if($this->input->post('is_email_template_selected') == 1) {
          $modified_fields[] = 'email_template_id';
        }
        if($this->input->post('is_review_email_template_selected') == 1) {
          $modified_fields[] = 'review_email_template_id';
        }
        if($this->input->post('is_repair_template_selected') == 1) {
          $modified_fields[] = 'repair_email_template_id';
        }
        if($this->input->post('is_warranty_template_selected') == 1) {
          $modified_fields[] = 'warranty_email_template_id';
        }
        if($this->input->post('is_short_message_template_selected') == 1) {
          $modified_fields[] = 'short_message_template_id';
        }
        if($this->input->post('is_callback_done') == 1) {
          $modified_fields[] = 'note';
        }
        if($this->input->post('is_catalog_request_done') == 1) {
          $modified_fields[] = 'catalog_request';
        }


        if($this->input->post('is_call_type_other_comments_modified') == 1) {
          $modified_fields[] = 'call_type_other_comments';
        }


        if($this->input->post('call_type_id') == Call_plus_forms::CALL_TYPE_ENQUIRY_24V && !$data['call_plus_form'] ) {
          $modified_fields[] = 'note';
        }


        $values = array();
        $values['fields_modified'] = @implode(",", $modified_fields);



        if(!$data['edit_action']) {
          $values['user_id'] = get_user_id();
        }


        $values['call_uuid'] = $call_uuid;

        /* IMPORTANT: phone,  first_name, last_name, email, company, job_title can come from original call plus form */

        //if(!$data['edit_action'] || ($data['edit_action'] && in_array('phone', $modified_fields))  ) {
        $values['phone'] = $this->input->post('phone');


        if(in_array('phone2', $modified_fields))   {
          $values['phone2'] = $this->input->post('phone2');

        }




        //}
        //  if(!$data['edit_action'] || ($data['edit_action'] && in_array('contact_name', $modified_fields))  ) {
        //  $values['contact_name'] = $this->input->post('contact_name');
        $values['first_name'] = $this->input->post('cp_first_name');
        $values['last_name'] = $this->input->post('cp_last_name');
        //  }
        //if(!$data['edit_action'] || ($data['edit_action'] && in_array('email', $modified_fields))  ) {
        $values['email'] = $this->input->post('email');
        //  }
        //if(in_array('company', $modified_fields))   {
        $values['company'] = $this->input->post('cp_company');
        //}
        if(in_array('address1', $modified_fields))   {
          $values['address1'] = $this->input->post('cp_address1');
        }
        if(in_array('address2', $modified_fields))   {
          $values['address2'] = $this->input->post('cp_address2');
        }
        if(in_array('city', $modified_fields))   {
          $values['city'] = $this->input->post('cp_city');
        }
        if(in_array('state', $modified_fields))   {
          $values['state'] = $this->input->post('cp_state');
        }
        if(in_array('postcode', $modified_fields))   {
          $values['postcode'] = $this->input->post('cp_postcode');

        }
        if(in_array('country', $modified_fields))   {
          $values['country'] = $this->input->post('cp_country');
        }
        if(isset($values['address1']) && (isset($values['city']) || isset($values['postcode']))) {
          if(!isset($values['country'])) {
            $values['country'] = "GB"; //default
          }
        }

        //if(in_array('job_title', $modified_fields))   {
        $values['job_title'] = $this->input->post('job_title');
        //  }

        $values['is_new_customer'] = $this->input->post('is_new_customer') == 1 ? VALUE_YES : VALUE_NO;


        if(!$customer_id) {
          //first by phone
          $customer_id = isset($values['phone']) && $values['phone'] ? $this->customers->get_customer_id_by_phone_approx($values['phone']) : 0;
          if(!$customer_id) {

            $customer_id = isset($values['phone2']) && $values['phone2'] ? $this->customers->get_customer_id_by_phone_approx($values['phone2']) : 0;

            if(!$customer_id) {
              $customer_id = isset($values['email']) && $values['email'] ? $this->customers->get_customer_id($values['email']) : 0;
            }
          }
          if(!$customer_id) {
            $values['is_new_customer'] = VALUE_YES;
          }
        }

        $is_customer =  $customer_id || (isset($values['email']) && $values['email']);
        $is_enquiry =  !$is_customer || $enquiry_id;



        $values['call_type_id'] = $this->input->post('call_type_id');

        $campaigns_reached = array();
        if($this->input->post('email_confirmed') == 1) {
          $campaigns_reached[] = 'email_confirmed';
        }
        if($this->input->post('catalog_confirmed') == 1) {
          $campaigns_reached[] = 'catalog_confirmed';
        }
        if($this->input->post('short_message_confirmed') == 1) {
          $campaigns_reached[] = 'short_message_confirmed';
        }
        if($this->input->post('review_confirmed') == 1) {
          $campaigns_reached[] = 'review_confirmed';
        }
        if($this->input->post('call_confirmed') == 1) {
          $campaigns_reached[] = 'call_confirmed';
        }


        if($this->input->post('email_not_confirmed') == 1) {
          $campaigns_reached[] = 'email_not_confirmed';
        }
        if($this->input->post('catalog_not_confirmed') == 1) {
          $campaigns_reached[] = 'catalog_not_confirmed';
        }
        if($this->input->post('short_message_not_confirmed') == 1) {
          $campaigns_reached[] = 'short_message_not_confirmed';
        }
        if($this->input->post('review_not_confirmed') == 1) {
          $campaigns_reached[] = 'review_not_confirmed';
        }
        if($this->input->post('call_not_confirmed') == 1) {
          $campaigns_reached[] = 'call_not_confirmed';
        }

        $values['campaigns_reached'] =  @implode(",", $campaigns_reached);



        $custom_selected_fleets = $data['customer_fleets'];
        foreach ($fleet_names as $attribute_name) {

          if(!in_array($attribute_name, $modified_fields)) {
            continue;
          }
          $custom_selected_fleets[$attribute_name] = array();
          $fleet_attr_value = 	$this->input->post($attribute_name."[]");
          if($fleet_attr_value) {
            $custom_selected_fleets[$attribute_name] = $fleet_attr_value;
          }

        }

        //  var_dump($data['customer_fleets']);
        //    var_dump("=======");
        //  var_dump($custom_selected_fleets);
        //  exit();


        $values['fleets'] = serialize($custom_selected_fleets);

        $values['welcome_box_sent'] = $this->input->post('welcome_box_sent');
        if(!$values['welcome_box_sent']) {
          $values['welcome_box_sent'] = VALUE_NO;
        }
        $values['welcome_pack_sent'] = $this->input->post('welcome_pack_sent');
        if(!$values['welcome_pack_sent']) {
          $values['welcome_pack_sent'] = VALUE_NO;
        }



        if(in_array('customer_type', $modified_fields))   {
          $values['customer_type'] = $this->input->post('customer_type');
        }
        if(in_array('lead', $modified_fields))   {
          $leads_arr = $this->input->post('lead');
          $values['lead'] = !empty($leads_arr) ? serialize($leads_arr) : '';
        }
        if(in_array('account_type', $modified_fields))   {
          $values['account_type'] = $this->input->post('account_type');
        }

        if(in_array('call_type_other_comments', $modified_fields))   {
          $values['call_type_other_comments'] = $this->input->post('call_type_other_comments');

        }


        $values['email_template_id'] = $this->input->post('email_template_id');
        $values['review_email_template_id'] = $this->input->post('review_email_template_id');
        $values['repair_email_template_id'] = $this->input->post('repair_email_template_id');
        $values['warranty_email_template_id'] = $this->input->post('warranty_email_template_id');
        $values['short_message_template_id'] = $this->input->post('short_message_template_id');
        $values['note'] = $this->input->post('note');



        //reg followup
        $values['reg_followup_comments'] = $this->input->post('reg_followup_comments');
        //  $values['reg_followup_message_template_id'] = $this->input->post('reg_followup_message_template_id');
        $values['reg_followup_part_number'] = $this->input->post('reg_followup_part_number');
        $values['reg_followup_search_text'] = $this->input->post('reg_followup_search_text');
        $values['reg_followup_filter_make'] = $this->input->post('reg_followup_filter_make');
        $values['reg_followup_filter_model'] = $this->input->post('reg_followup_filter_model');
        $values['reg_followup_filter_year'] = $this->input->post('reg_followup_filter_year');
        $values['reg_followup_all_products'] = $this->input->post('reg_followup_all_products') == 1 ? VALUE_YES : VALUE_NO;
        $values['reg_followup_action_id'] = $this->input->post('reg_followup_action_id');
        if(!$values['reg_followup_action_id']) {
          $values['reg_followup_action_id'] = Vehicle_details::REG_FOLLOWUP_NA;
        }

        $values['reg_followup_message_template_id'] = 0;
        if($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL) {
          $values['reg_followup_message_template_id'] = $this->input->post('reg_followup_message_template_id_email');
        }
        else if($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS) {
          $values['reg_followup_message_template_id'] = $this->input->post('reg_followup_message_template_id_mms');
        }
        else if($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP) {
          $values['reg_followup_message_template_id'] = $this->input->post('reg_followup_message_template_id_whatsapp');
        }

        if($values['reg_followup_search_text'] ||  $values['reg_followup_filter_make'] || $values['reg_followup_filter_model'] || $values['reg_followup_filter_year']) {
          $data['vehicle_data_searched'] = true;

        }


        if($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_NA || $values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_COMPLETE) {


          $values['reg_followup_part_number'] = "";
          $values['reg_followup_message_template_id'] = 0;
          $values['reg_followup_comments'] = "";
        }

        //var_dump($values['reg_followup_message_template_id']);
        //  exit();


        $call_plus_form_id = null;


        try {
          $custom_fields = $custom_selected_fleets;


          //if(isset($values['job_title']))  {
          //  $custom_fields['job-title'] = $values['job_title'];
          //}

          if(isset($values['account_type']))  {
            $custom_fields['internal-a-c-type'] = array($values['account_type']);
          }

          if(isset($values['customer_type']))  {
            $custom_fields['customer-type'] = array($values['customer_type']);
          }

          if(isset($values['lead']))  {
            $custom_fields['lead'] = $values['lead'] ? unserialize($values['lead']) :array();
            if(empty($custom_fields['lead'])) {
              throw new Exception("Select lead options.");

            }
          }

          $misc_custom_field_names = array();

          if(isset($values['welcome_box_sent']))  {
            $custom_fields['welcome-box-sent'] = $values['welcome_box_sent'] == VALUE_YES?  VALUE_YES: '0';
            $misc_custom_field_names[] = 'welcome-box-sent';
          }

          if(isset($values['welcome_pack_sent']))  {
            $custom_fields['welcome-pack-sent'] = $values['welcome_pack_sent'] == VALUE_YES? VALUE_YES: '0';
            $misc_custom_field_names[] = 'welcome-pack-sent';
          }

          if(isset($values['job_title']))  {
            $custom_fields['job-title'] = $values['job_title'];
            $misc_custom_field_names[] = 'job-title';
          }


          if(!$customer_id) {
            $custom_fields['created-by'] = get_first_name();
            $misc_custom_field_names[] = 'created-by';
            if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
              $custom_fields['created-by'] = 'cloudtalk';
            }
          }






          $custom_fields_fixably = array();
          $custom_fields_names = $this->custom_fields->list_names();
          foreach ($custom_fields as $key=>$val) {
            if(in_array($key, $custom_fields_names) || in_array($key, $misc_custom_field_names) ) {
              $custom_fields_fixably[$key] = $val;
            }
          }
          //  var_dump($custom_fields_fixably);
          //  exit();


          if($is_customer) {

            if($enquiry_id && !$customer_id) {
              $arr = $this->_copy_all_fields_to_customer ($values, $custom_fields_fixably,$fleet_names,   $misc_custom_field_names, $data);
              $values = $arr['values'];
              $custom_fields_fixably = $arr['custom_fields_fixably'];
            }



            fleet_addition_register_by_call_plus($call_uuid, $customer_id,  $custom_selected_fleets, $modified_fields);



            $new_customer_id = fixably_create_or_update_customer($values, $custom_fields_fixably, $customer_id);

            refresh_customers($new_customer_id);

            $values['customer_id'] = $new_customer_id;
            $customer_id = $new_customer_id;

          }
          if($is_enquiry) { //enquiry
            $values['enquiry_id'] = $this->_create_or_update_enquiry($values, $enquiry_id, $data['edit_action']);
          }

          //$values['call_type_other_comments'] = "";
          //  if($values['call_type_id'] == Call_plus_forms::CALL_TYPE_OTHER) {
          //  $values['call_type_other_comments'] = $this->input->post('call_type_other_comments');
          //}

          //  $values['missed_opportunity_fault'] = $this->input->post('missed_opportunity_fault');
          $values['missed_opportunity_part_description'] = "";
          if($values['call_type_id'] == Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY) {
            $values['missed_opportunity_part_description'] = $this->input->post('missed_opportunity_part_description');
          }
          //$values['missed_opportunity_vehicle'] = $this->input->post('missed_opportunity_vehicle');

          if(is_null($data['call_plus_form'])) {
            $call_plus_form_id =   $this->call_plus_forms->create($values);
          }
          else {
            $call_plus_form_id = $data['call_plus_form']->id;
            //refresh fields modified
            $fields_modified_now = $modified_fields;
            $fields_modified_before =  @explode(",", $data['call_plus_form']->fields_modified);
            $fields_modified = array_unique(array_merge($fields_modified_now, $fields_modified_before));
            $values['fields_modified'] = @implode(",", $fields_modified);


            $this->call_plus_forms->update($data['call_plus_form']->id, $values);
          }
          if($customer_id) {
            if($is_fleet_modified) {
              $fleet_update_ts = time();
              $this->customers->update($customer_id, array('fleet_update_ts' => $fleet_update_ts));

            }
            if(isset($values['phone2'])) {
              $this->customers->update($customer_id, array('phone2' => $values['phone2']));
            }

          }

          //a new customer got registered
          if($this->input->post("register_customer") ) {
            if($customer_id) {
              set_flash_message("New customer $customer_id registered successfully.");
            }
            else if($enquiry_id) {
              $enquiry_id_formatted = get_enquiry_number_formatted($enquiry_id);
              set_flash_message("Enquiry $enquiry_id_formatted registered successfully.");
            }

            redirect('call_plus/edit/'.$call_uuid);

          }
          $new_order_action = $this->input->post("submit_call_plus_form_and_create_new_order");
          $view_customer_action = $this->input->post("submit_call_plus_form_and_view_customer");


          if($view_customer_action || $new_order_action || $this->input->post("submit_call_plus_form") ) {

            if($values['call_type_id'] == Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY) {
              $this->_create_or_update_missed_opportunity($data['call_plus_form'], $values);
            }

            if($force_edit == VALUE_NO) {

              if($is_customer && $customer_id) {
                if($values['email_template_id'] && in_array('email_template_id', $modified_fields)) {
                  $this->_create_call_plus_email($customer_id, $values['email_template_id']);
                }

                if($values['review_email_template_id'] && in_array('review_email_template_id', $modified_fields)) {
                  $this->_create_call_plus_email($customer_id, $values['review_email_template_id']);
                }
                if($values['repair_email_template_id'] && in_array('repair_email_template_id', $modified_fields)) {
                  $this->_create_call_plus_email($customer_id, $values['repair_email_template_id']);
                }
                if($values['warranty_email_template_id'] && in_array('warranty_email_template_id', $modified_fields)) {
                  $this->_create_call_plus_email($customer_id, $values['warranty_email_template_id']);
                }
              }

              /*
              if(!$values['note'] && $values['call_type_id'] == Call_plus_forms::CALL_TYPE_ENQUIRY_24V) {
                $pattern = call_plus_get_callback_note_call_summary_pattern();
                $view_call_log_url = site_url('call_plus/view_call_log/'.$call_uuid);
                $values['note'] =  $pattern."$call_uuid: <br><a href='$view_call_log_url' >View Call Summary</a>";

                if(!in_array('note', $modified_fields)) {
                  $modified_fields[] = 'note';
                  $values['fields_modified'] = @implode(",", $modified_fields);
                  $this->call_plus_forms->update($call_plus_form_id,  array('note' =>$values['note'], 'fields_modified' => $values['fields_modified']));
                }
              }*/

              if(!$values['note'] && $values['call_type_id'] == Call_plus_forms::CALL_TYPE_ENQUIRY_24V) {
                $pattern = call_plus_get_callback_note_call_summary_pattern();
                $view_call_log_url = site_url('call_plus/view_call_log/'.$call_uuid);
                $values['note'] =  $pattern."$call_uuid: <br><a href='$view_call_log_url' >View Call Summary</a>";
                $this->call_plus_forms->update($call_plus_form_id,  array('note' =>$values['note']));
              }
              if(!$values['note'] && in_array('note', $modified_fields)) {
                $modified_fields = array_filter($modified_fields, function($value) {
                    return strtolower($value) !== 'note';
                });
                $this->call_plus_forms->update($call_plus_form_id,  array('fields_modified' => @implode(",", $modified_fields)));

              }

              if($values['note'] && in_array('note', $modified_fields)) {
                if($is_customer &&  $customer_id) {
                  $this->_create_call_plus_customer_note($customer_id, "Call plus ~ ".$values['note']);
                }
                else if($enquiry_id){
                  $this->_create_call_plus_enquiry_note($enquiry_id, "Call plus ~ ".$values['note']);
                }

              }
              if($values['short_message_template_id'] && in_array('short_message_template_id', $modified_fields)) {
                if($is_customer && $customer_id) {
                  $this->_create_call_plus_short_message_customer_or_enquiry($customer_id, "", $values['short_message_template_id']);
                }
                else if($enquiry_id){
                  $this->_create_call_plus_short_message_customer_or_enquiry("", $enquiry_id, $values['short_message_template_id']);
                }

              }


              ///from reg API searched data/response,
              $data['reg_followup_euro_status'] = $this->input->post('reg_followup_euro_status');
              $data['reg_followup_make'] = $this->input->post('reg_followup_make');
              $data['reg_followup_model'] = $this->input->post('reg_followup_model');
              $data['reg_followup_year'] = $this->input->post('reg_followup_year');
              $data['reg_followup_vrm'] = $this->input->post('reg_followup_vrm');


              $this->_do_reg_followup_actions($is_customer, $customer_id, $enquiry_id, $values, $data);


            }



            if($customer_id && $enquiry_id) {
              $this->enquiries->update( $enquiry_id, array('customer_id' => $customer_id));
            }


            $this->call_plus_forms->update($call_plus_form_id,  array('is_pending' => VALUE_NO));
            //$this->call_plus_forms->update($call_plus_form_id,  array('is_pending' => VALUE_YES));


            if($new_order_action && $customer_id) {
              $order_id = fixably_create_new_order($customer_id);
              //$order_view_url = get_order_view_url().$order_id;
              //redirect($order_view_url);
              //return;
              set_load_fixably_order_id($order_id);

            }
            if($view_customer_action) {
              set_load_fixably_customer_id($customer_id);
            }

            set_flash_message("Call plus form submitted successfully.");
            redirect('call_plus');


          }




        } catch (exception $excep) {
          $data['errors'][] = $excep->getMessage();

        }

      }

    }

    $data['customer_id'] = $customer_id;
    $data['enquiry_id'] = $enquiry_id;

    $data['email_templates'] = $this->message_templates->list_records( 'name', 'asc',  "", array('id', 'name','call_plus_type_id'), MESSAGE_TYPE_EMAIL, Message_templates:: CALL_PLUS_TYPE_EMAIL);
    $data['reivew_email_templates'] = $this->message_templates->list_records( 'name', 'asc',  "", array('id', 'name','call_plus_type_id'), MESSAGE_TYPE_EMAIL, Message_templates:: CALL_PLUS_TYPE_REVIEW);
    $data['repair_email_templates'] = $this->message_templates->list_records( 'name', 'asc',  "", array('id', 'name','call_plus_type_id'), MESSAGE_TYPE_EMAIL, Message_templates:: CALL_PLUS_TYPE_REPAIR);
    $data['warranty_email_templates'] = $this->message_templates->list_records( 'name', 'asc',  "", array('id', 'name','call_plus_type_id'), MESSAGE_TYPE_EMAIL, Message_templates:: CALL_PLUS_TYPE_WARRANTY);


    $data['short_message_templates'] = $this->message_templates->list_records( 'name', 'asc',  "", array('id', 'name','call_plus_type_id'),  MESSAGE_TYPE_MMS, '');



    $data['jobs_open_records'] = array();
    $data['jobs_completed_records'] = array();
    $data['recommened_products'] = array();
    $data['latest_email_reference'] = "";
    $data['latest_short_message_reference'] = "";
    $data['latest_catalog_template'] = "";
    $data['latest_review_reference'] = "";
    $data['latest_call_reference'] = "";

    $data['email_count_since_last_order'] = 0;
    $data['review_email_count_since_last_order'] = 0;
    $data['short_message_count_since_last_order'] = 0;
    $data['catalog_request_count_since_last_order'] = 0;
    $data['calls_count_since_last_order'] = 0;

    $data['customer_score'] = "";

    $data['traffic_light'] = "";
    $data['next_catalog_flow_template_name'] = "";
    $data['vehicle_type_product_assoc'] = array();
    $data['n_recommendations'] = 0;
    $data['unused_subcategory_urls'] = array();

    $data['last_campaign_update_color'] = '';
    $data['last_campaign_update_ts'] = 0;
    $data['is_second_or_subsequent_call'] = false;

    $last_call_phone1 = '';
    $last_call_phone2 =  '';




    if($customer_id) {

      $required_customer_fields = array('id', 'phone', 'phone2', 'catalog_flow_template_id', 'last_catalog_flow_template_id', 'catalog_flow_schedule_date', 'last_catalog_flow_catalog_ts', 'mercedes', 'man', 'volvo', 'daf', 'scania', 'iveco', 'renault');
      //$customer = $this->customers->get_by_pk($customer_id, array('phone', 'phone2'));
      $customer = $this->customers->get_by_pk($customer_id, $required_customer_fields);

      if($customer) {
        if($customer->phone) {
          $last_call_phone1 = $customer->phone;
        }
        if($customer->phone2) {
          $last_call_phone2 = $customer->phone2;
        }
      }

      $data['is_second_or_subsequent_call'] = $this->call_plus_forms->get_is_second_or_subsequent_call($customer_id);

      $camapign_reach_ymdhis_utc = $this->call_plus_forms->get_camapign_reach_ymdhis_utc_by_customer_id($customer_id);
      if($camapign_reach_ymdhis_utc) {
        $last_campaign_reach_update_ts = strtotime_utc($camapign_reach_ymdhis_utc);


        $max_elapsed_secs = 56 * $this->config->item('days_to_ts_factor');
        $time_elapsed_secs = time() - $last_campaign_reach_update_ts;
        $data['last_campaign_update_color'] = $time_elapsed_secs >= $max_elapsed_secs ? 'danger' : 'success';
        $data['last_campaign_update_ts'] = $last_campaign_reach_update_ts;
      }

      $jobs_open_records = $this->orders->list_open_orders_by_status(0, '', 'orders.created', 'desc', array(), array(), $customer_id);

      foreach ($jobs_open_records as $job_open_record) {
        $data['jobs_open_records'][] = get_open_jobs_particulars_updated($job_open_record);
      }

      $jobs_completed_records = $this->orders->list_recent_closed_orders_for_customer($customer_id, 3, array('id', 'service_type', 'reg_number'));
      foreach ($jobs_completed_records as $job_completed_record) {
        $job_completed_record->tracking_number = $this->shipments->get_tracking_number_by_order_id($job_completed_record->id);
        $data['jobs_completed_records'][] = get_part_details_updated(  $job_completed_record);
      }
      //  var_dump($data['jobs_completed_records']);
      //  exit();


      //$customer_id = 1038, 1034
      $rec =  get_recommended_products($customer_id);
      $data['vehicle_type_product_assoc'] = $rec['vehicle_type_product_assoc'];
      $data['unused_subcategory_urls'] = $rec['unused_subcategory_urls'];
      $data['n_recommendations'] = $rec['n_recommendations'];


      $latest_order_closed_ts = $this->orders->get_latest_order_closed_ts($customer_id);


      $o =  $this->campaign_messages->get_latest_customer_sent_ts_mail_ref($customer_id);

      if($o && $o->sent_ts > 0) {
        $durn = round((time() - $o->sent_ts)/(24*60*60));
        $data['latest_email_reference'] = $o->reference . " ($durn) Days";
      }
      $message_template_type = "";
      $data['email_count_since_last_order'] = $latest_order_closed_ts > 0 ? $this->campaign_messages->count_sent_customer_messages_since_ts($customer_id,$message_template_type, $latest_order_closed_ts) : 0;


      $message_template_type = Message_templates::CALL_PLUS_TYPE_REVIEW;
      $o =  $this->campaign_messages->get_latest_customer_sent_ts_mail_ref($customer_id,$message_template_type);

      if($o && $o->sent_ts > 0) {
        $durn = round((time() - $o->sent_ts)/(24*60*60));
        $data['latest_review_reference'] = $o->reference . " ($durn) Days";
      }

      $data['review_email_count_since_last_order'] = $latest_order_closed_ts > 0 ? $this->campaign_messages->count_sent_customer_messages_since_ts($customer_id, $message_template_type, $latest_order_closed_ts) : 0;



      $o =  $this->short_campaign_messages->get_latest_customer_sent_ts_message_ref($customer_id);
      if($o && $o->message_ts > 0) {
        $durn = round((time() - $o->message_ts)/(24*60*60));
        $data['latest_short_message_reference'] = $o->reference . " ($durn) Days";
      }

      $data['short_message_count_since_last_order'] = $latest_order_closed_ts > 0 ? $this->short_campaign_messages->count_sent_customer_short_messages_since_ts($customer_id,  $latest_order_closed_ts) : 0;

      $catalog_request = $this->catalog_requests->get_latest_sent_record($customer_id);
      if($catalog_request && $catalog_request->sent_ts > 0) {
        $durn = round((time() - $catalog_request->sent_ts)/(24*60*60));
        $data['latest_catalog_template'] = $catalog_request->template_name. " ($durn) Days";
      }

      $data['catalog_request_count_since_last_order'] = $latest_order_closed_ts > 0 ? $this->catalog_requests->count_sent_customer_catalog_requests_since_ts($customer_id,  $latest_order_closed_ts) : 0;



      if($last_call_phone1 || $last_call_phone2) {
        $ts_before_5_min = time() - (5 * 60) ; //to avoid selecting current-on-going call log.

        $latest_call_created = $this->call_logs->get_latest_call_created($last_call_phone1, $last_call_phone2, $ts_before_5_min);
        if($latest_call_created) {
          $latest_call_ts = strtotime_utc($latest_call_created);
          $data['latest_call_reference'] = round((time() - $latest_call_ts)/(24*60*60)). " Days";
        }



        if($latest_order_closed_ts > 0) {
          $data['calls_count_since_last_order'] = $this->call_logs->count_calls_since_ts($last_call_phone1, $last_call_phone2, $latest_order_closed_ts);

        }

      }


      //$data['calls_count_since_last_order'] = $latest_order_closed_ts > 0? $this->notes->count_calls_since_ts($customer_id,  $latest_order_closed_ts) : 0;


      $orders_with_service_types = $this->orders->list_closed_dates_and_service_types($customer_id);
      $o = get_customer_score($orders_with_service_types);
      $data['customer_score'] = $o->score;
      if($o->traffic_light) {
        $data['traffic_light'] = "signals/{$o->traffic_light}-60.png";
      }

      /*
      $required_customer_fields = array('id', 'catalog_flow_template_id', 'last_catalog_flow_template_id', 'catalog_flow_schedule_date', 'last_catalog_flow_catalog_ts', 'mercedes', 'man', 'volvo', 'daf', 'scania', 'iveco', 'renault');
      $customer = $this->customers->get_by_pk($customer_id, $required_customer_fields);

      $next_catalog_flow_template = get_next_catalog_flow_template($customer);
      */
    
      $next_catalog_flow_template = get_next_catalog_flow_template($customer);



      if($next_catalog_flow_template) {
        $data['next_catalog_flow_template_name'] =   $next_catalog_flow_template->template_name;
      }

    }

    $data['col_lg'] = "col-lg-12";
    //already exists  $data['call_uuid'] = $call_uuid;
    $data['customer_search_block'] = $this->load->view('call_plus/customer_search/search_block', $data, TRUE);


    $data['id_prefix'] = 'call_plus';
    $data['input_prefix'] = 'cp';
    $data['address_search_block'] = $this->load->view('address_search/search_block', $data, TRUE);

    $data['jobs_open_card'] =  $this->load->view('call_plus/jobs_open_card', $data, true);
    $data['jobs_completed_card'] =  $this->load->view('call_plus/jobs_completed_card', $data, true);
    $data['traffic_light_card'] =  $this->load->view('call_plus/traffic_light_card', $data, true);
    $data['call_type_card'] =  $this->load->view('call_plus/call_type_card', $data, true);
    $data['other_comments_card'] =  $this->load->view('call_plus/other_comments_card', $data, true);
    $data['caller_details_card'] =  $this->load->view('call_plus/caller_details_card', $data, true);
    $data['misc_fields_card'] =  $this->load->view('call_plus/misc_fields_card', $data, true);
    $data['fleet_card'] =  $this->load->view('call_plus/fleet_card', $data, true);
    $data['campaigns_card'] =  $this->load->view('call_plus/campaigns_card', $data, true);
    $data['action_items_card'] =  $this->load->view('call_plus/action_items_card', $data, true);



    $data['call_summary'] = "";
    $data['call_summary_created_ts'] = "";


    if($last_call_phone1 || $last_call_phone2) {
      $ts_before = $data['call_plus_form'] ? strtotime_utc($data['call_plus_form']->created) : time();

      $ret = $this->call_logs->get_by_phone_approx($last_call_phone1, $last_call_phone2, $ts_before);
      if($ret) {

        $data['call_summary'] = $ret->summary;
        $data['call_summary_created_ts'] = strtotime_utc($ret->created);
      }


    }



    $data['call_plus_instruction_1'] = $this->custom_fields->get_by_name(Custom_fields::NAME_CALL_PLUS_INSTRUCTION_1);
    $data['call_plus_instruction_2'] = $this->custom_fields->get_by_name(Custom_fields::NAME_CALL_PLUS_INSTRUCTION_2);
    $data['call_plus_instruction_3'] = $this->custom_fields->get_by_name(Custom_fields::NAME_CALL_PLUS_INSTRUCTION_3);

    $data['agent_guide_card'] =  $this->load->view('call_plus/agent_guide_card', $data, true);
    $data['call_summary_card'] =  $this->load->view('call_plus/call_summary_card', $data, true);

    $data['recommendation_card'] =  $this->load->view('call_plus/recommendation_card', $data, true);



    $data['search_text'] = $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_search_text : '';



    $arr = get_reg_data_block($data, $data['search_text'],
    $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_filter_make : '',
    $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_filter_model : '',
    $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_filter_year : '',
    $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_action_id : Vehicle_details::REG_FOLLOWUP_NA,
    $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_comments : '',
    $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_message_template_id : 0,
    $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_part_number : '',
    $data['call_plus_form'] ? $data['call_plus_form']->reg_followup_all_products : VALUE_NO
  );


  $data['make_model_year_filter_block'] = $arr['make_model_year_filter_block'];
  $data['action_capture_block'] = $arr['action_capture_block'];
  $data['reg_data_block'] = $arr['reg_data_block'];

  $data['reg_search_block'] =  $this->load->view('call_plus/vehicle_data/reg_search_block', $data, true);
  $data['vehicle_data_card'] =  $this->load->view('call_plus/vehicle_data/vehicle_data_card', $data, true);

  /////////



  $data['script_block1'] = $this->load->view('call_plus/script_edit', $data, true);
  $data['script_block2'] = $this->load->view('catalog_request/script', array(), true);
  $data['script_block3'] =  $this->load->view('address_search/script_address_search', $data, true);
  $data['script_block4'] =  $this->load->view('call_plus/customer_search/script_customer_search', $data, true);
  $data['script_block5'] =  $this->load->view('call_plus/vehicle_data/script_vehicle_data', $data, true);
  $data['script_block'] = $data['script_block1']. " ".$data['script_block2']." ".$data['script_block3']. " ".$data['script_block4'] . " ".$data['script_block5'];



  $data['vendor_js_files'] = array(
    'bootstrap-5-multiselect/dist/js/bootstrap-multiselect.min',
  );
  $data['vendor_css_files'] = array(
    'bootstrap-5-multiselect/dist/css/bootstrap-multiselect.min'
  );



  $data['page'] = $this->load->view('call_plus/main', $data, true);
  $this->_load($data);
}

function _create_or_update_enquiry($args, $enquiry_id, $edit_action = false) {
  $values = array();

  /*if(isset($args['contact_name'])) {
  $values['contact_name'] = $args['contact_name'];
}*/

$values['contact_name'] = $this->_get_contact_name($args);

if(isset($args['phone'])) {
  $values['phone'] = $args['phone'];
}
if(isset($args['email'])) {
  $values['email'] = $args['email'];
}

if(!isset($values['email'])) {
  $values['email'] = generate_unique_email();
}

if(isset($args['company'])) {
  $values['company'] = $args['company'];
}



if(isset($args['country'])) {
  $values['country'] = $args['country'];
}
if(isset($args['postcode'])) {
  $values['postcode'] = $args['postcode'];
}
if(isset($args['job_title'])) {
  $values['job_title'] = $args['job_title'];
}
if(isset($args['address1'])) {
  $values['address'] = $args['address1'];
}


if(isset($args['fleets'])) {
  $interest = "";
  $customer_fleets = unserialize($args['fleets']);
  if(!empty($customer_fleets)) {
    foreach ($customer_fleets as $fleet_name => $fleet_options_array) {
      if(is_array($fleet_options_array) && !empty($fleet_options_array)) {
        $interest .= @implode(", ", $fleet_options_array);
      }
    }

  }
  if($interest) {
    $values['interest'] = $interest;
  }

}
if(isset($args['lead'])) {
  $leads_arr = unserialize($args['lead']);
  $values['lead'] = @implode(",", $leads_arr);
}
$values['is_completed'] = VALUE_YES;
if(!$edit_action) {
  $values['user_id'] = get_user_id();
}

$values['agent_action'] = "Completed during Call Plus.";


if(!$enquiry_id) {
  //find by phone first
  if(isset($values['phone']) && $values['phone']) {
    $enquiry_id = $this->enquiries->get_enquiry_id_by_phone_approx($values['phone']);
  }
  if(!$enquiry_id) {
    $enquiry = isset($values['email']) && $values['email'] ? $this->enquiries->get_by_email($values['email'], array('id')) : null;

    if(!is_null($enquiry)) {
      $enquiry_id = $enquiry->id;
    }

  }

}

if($enquiry_id) {
  $this->enquiries->update($enquiry_id, $values);
}
else {
  $enquiry_id = $this->enquiries->create($values);
  if(is_null($enquiry_id)) {
    throw new Exception ("Error while creating enquiry.");
  }
}


return $enquiry_id;

}



function _create_call_plus_email($customer_id, $message_template_id) {
  $from_name = get_first_name();
  $from_email = get_email();
  $is_scheduled = false;
  $schedule_date = date('Y-m-d');
  $schedule_hour = get_default_schedule_hour();
  $campaign_id = get_one_one_campaign_id(get_user_id(), get_first_name(),$from_name,  $from_email, $is_scheduled, $schedule_date, $schedule_hour);

  $enquiry_ids= array();
  $sender_id = "";
  $key_val_assoc = array();
  create_campaign_message($campaign_id, $message_template_id, array($customer_id), $enquiry_ids, $sender_id, $key_val_assoc);
}

function _create_call_plus_customer_note($customer_id,  $text) {
  $values = array();
  $values['note_type'] = 	Notes::TYPE_NONE;
  $values['callback_required'] =  VALUE_YES;
  $values['lapsed_call'] =  VALUE_NO;
  $values['welcome_call'] = VALUE_NO;
  $values['marketing_call'] = VALUE_NO;
  $values['cloudtalk_call'] = VALUE_NO;


  $values['customer_id'] = $customer_id;
  $values['user_id'] = get_user_id();

  $values['callback_result_text'] = "";
  $values['callback_result_ts'] =time();
  $values['text'] = $text;
  $note_id = $this->notes->create($values);
  if(is_null($note_id)) {
    throw new Exception ("Error while creating call_plus customer note.");
  }
}



function _create_call_plus_enquiry_note($enquiry_id,  $text) {
  $values = array();
  $values['callback_required'] =  VALUE_YES;
  $values['enquiry_id'] = $enquiry_id;
  $values['user_id'] = get_user_id();


  $values['text'] = $text;
  $note_id = $this->enquiry_notes->create($values);
  if(is_null($note_id)) {
    throw new Exception ("Error while creating call_plus enquiry note.");
  }
}

function _create_call_plus_short_message_customer_or_enquiry($customer_id, $enquiry_id, $short_message_template_id) {
  $from_phone = $this->config->item('short_code_phone');
  $from_name = get_first_name();
  $is_scheduled = false;
  $schedule_date = date('Y-m-d');
  $schedule_hour = get_default_schedule_hour();
  $short_campaign_id = get_one_one_short_campaign_id(get_user_id(), get_first_name(),$from_name,  $from_phone, $is_scheduled, $schedule_date, $schedule_hour);

  $key_val_assoc = array();
  create_short_campaign_message (MESSAGE_TYPE_MMS, $short_campaign_id, $short_message_template_id, $customer_id, $enquiry_id, $key_val_assoc);

}


function _copy_all_fields_to_customer ($values, $custom_fields_fixably, $fleet_names,  $misc_custom_field_names, $data) {
  $values['phone'] = $this->input->post('phone');
  $values['phone2'] = $this->input->post('phone2');
  $values['email'] = $this->input->post('email');
  //$values['contact_name'] = $this->input->post('contact_name');
  $values['first_name'] = $this->input->post('cp_first_name');
  $values['last_name'] = $this->input->post('cp_last_name');
  $values['job_title'] = $this->input->post('job_title');
  $values['company'] = $this->input->post('cp_company');
  $values['address1'] = $this->input->post('cp_address1');
  $values['address2'] = $this->input->post('cp_address2');
  $values['city'] = $this->input->post('cp_city');
  $values['state'] = $this->input->post('cp_state');
  $values['postcode'] = $this->input->post('cp_postcode');
  $values['country'] = $this->input->post('cp_country');



  $custom_selected_fleets = $data['customer_fleets'];
  foreach ($fleet_names as $attribute_name) {
    $custom_selected_fleets[$attribute_name] = array();
    $fleet_attr_value = 	$this->input->post($attribute_name."[]");
    if($fleet_attr_value) {
      $custom_selected_fleets[$attribute_name] = $fleet_attr_value;
    }

  }

  $custom_fields = $custom_selected_fleets;
  $custom_fields['job-title'] =$this->input->post('job_title');

  $leads_arr = $this->input->post('lead');
  $custom_fields['lead'] = $leads_arr;



  $custom_fields_names = $this->custom_fields->list_names();
  foreach ($custom_fields as $key=>$val) {
    if(in_array($key, $custom_fields_names) || in_array($key, $misc_custom_field_names) ) {
      $custom_fields_fixably[$key] = $val;
    }
  }
  return array('values' => $values, 'custom_fields_fixably' => $custom_fields_fixably);
}

function _create_or_update_missed_opportunity($call_plus_form, $args) {

  $values = array ();
  $values['customer_id'] = isset($args['customer_id']) ? $args['customer_id'] : 0;
  $values['part_description'] = isset($args['missed_opportunity_part_description']) ? $args['missed_opportunity_part_description'] : '';
  //$values['fault'] = isset($args['missed_opportunity_fault']) ? $args['missed_opportunity_fault'] : '';

  $values['company'] =  isset($args['company']) ? $args['company'] : '';

  //$values['vehicle'] = isset($args['missed_opportunity_vehicle']) ? $args['missed_opportunity_vehicle'] : '';
  $values['phone'] = isset($args['phone']) ? $args['phone'] : '';
  //  $values['contact_name'] = isset($args['contact_name']) ? $args['contact_name'] : '';
  $values['contact_name'] = $this->_get_contact_name($args);
  $values['user_id'] = get_user_id();
  if($call_plus_form->missed_opportunity_id) {
    $this->missed_opportunities->update($call_plus_form->missed_opportunity_id, $values);
  }
  else {
    $missed_opportunity_id = $this->missed_opportunities->create($values);
    $this->call_plus_forms->update($call_plus_form->id, array('missed_opportunity_id' =>$missed_opportunity_id));
  }

}

function _do_reg_followup_actions($is_customer, $customer_id, $enquiry_id, $values, $data) {

  if($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL) {
    if(!$values['reg_followup_message_template_id'] || !$values['reg_followup_part_number'] ) {
      logi("call_plus - _do_reg_followup_actions: no message template id or no part number. ".print_r($values, true));
      return;
    }

    if($is_customer && $customer_id) {
      reg_data_create_followup_campaign( $values['reg_followup_message_template_id'],  $customer_id, "", $values['reg_followup_comments'], $values['reg_followup_part_number'],   $data );
    }
    else if($enquiry_id){
      reg_data_create_followup_campaign( $values['reg_followup_message_template_id'],  "", $enquiry_id, $values['reg_followup_comments'], $values['reg_followup_part_number'],   $data );
    }

  }
  else if($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS || $values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP) {
    if(!$values['reg_followup_message_template_id'] || !$values['reg_followup_part_number'] ) {
      logi("call_plus - _do_reg_followup_actions: no message template id or no part number. ".print_r($values, true));
      return;
    }

    $message_type_id = ($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS) ? MESSAGE_TYPE_MMS : MESSAGE_TYPE_WHATSAPP;
    if($is_customer && $customer_id) {
      reg_data_create_followup_short_campaign($message_type_id, $values['reg_followup_message_template_id'],  $customer_id, "", $values['reg_followup_comments'], $values['reg_followup_part_number'],   $data );
    }
    else if($enquiry_id){
      reg_data_create_followup_short_campaign($message_type_id, $values['reg_followup_message_template_id'],  "", $enquiry_id, $values['reg_followup_comments'], $values['reg_followup_part_number'],   $data );
    }


  }

  else if($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_NA) {

    if($data['vehicle_data_searched']) {
      if($is_customer && $customer_id) {
        reg_data_create_customer_note($customer_id, "Reg Followup: No action required.", "N/A");
      }
      else if($enquiry_id){
        reg_data_create_enquiry_note($enquiry_id, "Reg Followup: No action required.", "N/A");
      }
    }

  }
  else if($values['reg_followup_action_id'] == Vehicle_details::REG_FOLLOWUP_COMPLETE) {
    if($is_customer && $customer_id) {
      reg_data_create_customer_note($customer_id, "Reg Followup: Complete.", "Complete");
    }
    else if($enquiry_id){
      reg_data_create_enquiry_note($enquiry_id, "Reg Followup: Complete.", "Complete");
    }

  }

}

function _get_contact_name ($args) {
  $names = array();
  if(isset($args['first_name'])) {
    $names[] = $args['first_name'];
  }
  if(isset($args['last_name'])) {
    $names[] = $args['last_name'];
  }

  return !empty($names)? @implode(" ", $names) : "" ;
}

}
