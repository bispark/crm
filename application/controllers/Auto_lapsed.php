<?php
/*
* Created on April 03, 2025
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Auto_lapsed extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_non_engineer_logged_in();
    $this->load->model('users');
    $this->load->model('customers');

    $this->load->model('settings');
    $this->load->model('campaigns');
    $this->load->model('campaign_messages');
    $this->load->model('email_flow_templates');



    $this->load->helper('automated');
    $this->load->helper('campaign');
    $this->load->helper('template');




  }
  public function index($stage= Customers:: AUTO_LAPSED_STAGE_1) {
    $this->lapsed_customers($stage);
  }


  public function lapsed_customers($stage= Customers:: AUTO_LAPSED_STAGE_1) {
    $data =get_page_data();
    $data['selected_mi'] = 'auto_lapsed_customers_'.$stage;
    $data['stage'] = $stage;




    $data['cbx_value_key'] = 'auto_lapsed_customers_'.$stage;




    $data['show_latest_order_closed_date_column'] = $this->settings->get_value(Settings::LAPSED_CUSTOMER_SHOW_LATEST_ORDER_CLOSED_DATE_COLUMN);
    if(!$data['show_latest_order_closed_date_column']) {
      $data['show_latest_order_closed_date_column'] = VALUE_YES;
      $this->settings->set_value(Settings::LAPSED_CUSTOMER_SHOW_LATEST_ORDER_CLOSED_DATE_COLUMN, $data['show_latest_order_closed_date_column']);
    }

    $data['show_latest_note_date_column'] = $this->settings->get_value(Settings::LAPSED_CUSTOMER_SHOW_LATEST_NOTE_DATE_COLUMN);
    if(!$data['show_latest_note_date_column']) {
      $data['show_latest_note_date_column'] = VALUE_YES;
      $this->settings->set_value(Settings::LAPSED_CUSTOMER_SHOW_LATEST_NOTE_DATE_COLUMN, $data['show_latest_note_date_column']);
    }

    $data['show_latest_message_date_column'] = $this->settings->get_value(Settings::LAPSED_CUSTOMER_SHOW_LATEST_MESSAGE_DATE_COLUMN);
    if(!$data['show_latest_message_date_column']) {
      $data['show_latest_message_date_column'] = VALUE_YES;
      $this->settings->set_value(Settings::LAPSED_CUSTOMER_SHOW_LATEST_MESSAGE_DATE_COLUMN, $data['show_latest_message_date_column']);
    }

    $data['show_email_flow_template_column'] = $this->settings->get_value(Settings::LAPSED_CUSTOMER_SHOW_EMAIL_FLOW_TEMPLATE_COLUMN);
    if(!$data['show_email_flow_template_column']) {
      $data['show_email_flow_template_column'] = VALUE_NO;
      $this->settings->set_value(Settings::LAPSED_CUSTOMER_SHOW_EMAIL_FLOW_TEMPLATE_COLUMN, $data['show_email_flow_template_column']);
    }

    $data['show_schedule_date_column'] = $this->settings->get_value(Settings::LAPSED_CUSTOMER_SHOW_SCHEDULE_DATE_COLUMN);
    if(!$data['show_schedule_date_column']) {
      $data['show_schedule_date_column'] = VALUE_NO;
      $this->settings->set_value(Settings::LAPSED_CUSTOMER_SHOW_SCHEDULE_DATE_COLUMN, $data['show_schedule_date_column']);
    }

    $data['hide_customers_having_email_sent_in_7_days'] = $this->settings->get_value(Settings::LAPSED_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_EMAIL_IN_7_DAYS);
    if(!$data['hide_customers_having_email_sent_in_7_days']) {
      $data['hide_customers_having_email_sent_in_7_days'] = VALUE_YES;
      $this->settings->set_value(Settings::LAPSED_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_EMAIL_IN_7_DAYS, $data['hide_customers_having_email_sent_in_7_days']);
    }

    $data['show_gb_customers_only'] = $this->settings->get_value(Settings::LAPSED_CUSTOMER_SHOW_GB_CUSTOMERS_ONLY);
    if(!$data['show_gb_customers_only']) {
      $data['show_gb_customers_only'] = VALUE_YES;
      $this->settings->set_value(Settings::LAPSED_CUSTOMER_SHOW_GB_CUSTOMERS_ONLY, $data['show_gb_customers_only']);
    }


    $data['selected_sender_id'] = $this->session->userdata('automated_selected_sender_id');
    if(!$data['selected_sender_id']) {
      $data['selected_sender_id'] = get_user_id();
    }






    if ($this->input->server('REQUEST_METHOD') === 'POST') {



      $selected_customer_ids = get_selected_entity_ids($data['cbx_value_key']);
      if(empty($selected_customer_ids)) {
        set_flash_message('Select customers.');
        redirect('auto_lapsed/lapsed_customers/'.$stage);
      }

      $selected_sender_id =$this->input->post('selected_sender_id');

      if($selected_sender_id) {
        $this->session->set_userdata('automated_selected_sender_id', $selected_sender_id);
        $data['selected_sender_id'] = $selected_sender_id;
      }


      if($this->input->post("skip_lapsed_emails")) {
        $auto_lapsed_skipped_ts = time() + (10 * 24*60*60);
        foreach ($selected_customer_ids as $customer_id) {
          $this->customers->update($customer_id, array('auto_lapsed_skipped_ts' => $auto_lapsed_skipped_ts));
        }
        //clear
        clear_selected_entity_ids($data['cbx_value_key']);

        set_flash_message('Customers skipped from lapsed campaigns.');
        redirect('auto_lapsed/lapsed_customers/'.$stage);
      }







       if($this->input->post("send_lapsed_emails")) {
        //nothing required
      }





      $errors = array();
      $total_messages = 0;

      foreach ($selected_customer_ids as $customer_id) {
        $customer = $this->customers->get_by_pk($customer_id, array('id', 'email_flow_template_id', 'email_flow_schedule_date'));
        $email_flow_template =  ($customer && $customer->email_flow_template_id) ? $this->email_flow_templates->get_by_pk($customer->email_flow_template_id): null;
        if(!$email_flow_template) {
          $errors[] = "No message template assigned to customer#ID $customer_id";
          continue;
        }
        $message_template_id = $email_flow_template->message_template_id;
        $schedule_date = $customer->email_flow_schedule_date;
        if(!$schedule_date) {
          $schedule_date  = date('Y-m-d');
        }

        $schedule_hour = get_default_schedule_hour(CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER);

        $campaign_id = create_lapsed_campaign($message_template_id, $schedule_date, $schedule_hour, $stage, $data['selected_sender_id'], CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER);
        if(!$campaign_id) {
          set_flash_message('Something failed, could not create the campaign.');
          $errors[] = "Something failed, could not create the campaign - customer#ID $customer_id.";
          continue;
        }
        //  $email = $this->customers->get_email($customer_id);
        $enquiry_ids = array();
        $arr = create_or_update_campaign_messages($campaign_id, $message_template_id, array($customer_id),$enquiry_ids,  $data['selected_sender_id']);
        if(!empty($arr['invalid_email_errors'])) {
          $errors = array_merge($errors, $arr['invalid_email_errors']);
        }

        $n_messages =  $this->campaign_messages->count_records($campaign_id);
        //no messages, delete the campaign
        if($n_messages <= 0) {
          $this->campaigns->delete($campaign_id);
        }

        $total_messages = $total_messages + $n_messages;


      }

      //clear
      clear_selected_entity_ids($data['cbx_value_key']);
/*
      $n_messages = $this->campaign_messages->count_records($campaign_id);
      //no messages, delete the campaign
      if($n_messages <= 0) {
        $this->campaigns->delete($campaign_id);
      }*/

      if(!empty($errors)) {
        set_flash_message(@implode("<br>", $errors));

      }
      if($total_messages > 0) {
        $label = $total_messages > 1 ? 'messages' : 'message';
        set_flash_message("$total_messages lapsed $label scheduled.");
      }
      redirect('auto_lapsed/lapsed_customers/'.$stage);
    }



    $data['sort_col'] = 'customers.id';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('auto_lapsed',  'lapsed_customers', $stage, 'page');
    $items_per_page =  get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('auto_lapsed_customers_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('auto_lapsed_customers_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('auto_lapsed_customers_sort_col');
    $sort_order = $this->session->userdata('auto_lapsed_customers_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;




    $criteria = get_auto_lapsed_customer_criteria($stage);


    $data["records"] = $this->customers->list_records_auto_lapsed($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $criteria);

    foreach ($data["records"] as $customer) {
      $o = get_customer_score_by_customer_id($customer->id);
      $customer->score_badge = get_score_badge($o->score, $o->traffic_light_color);
      //$o = get_customer_performance_and_style($customer->id);

      $o = get_performance_score_style($customer->performance_score);
      $customer->performance_badge = get_score_badge($customer->performance_score, $o->color);

      $customer->lapsed_duration_label = get_lapsed_duration_label($stage, $customer->latest_order_closed_ts);

      $customer->message_template_name = "";

      if($customer->email_flow_template_id) {
        $email_flow_template = $this->email_flow_templates->get_by_pk_message_template_joined($customer->email_flow_template_id);
        $customer->message_template_name =   "[".$email_flow_template->priority."] ".$email_flow_template->template_name;
      }

      $next_email_flow_template = get_next_email_flow_template($customer);
      $customer->next_message_template_name = "";
      if($next_email_flow_template) {
        $customer->next_message_template_name = "[".$next_email_flow_template->priority."] ".$next_email_flow_template->template_name;
      }

 /*
      $effective_email_flow_template = get_effective_email_flow_template($customer);

      $customer->next_message_template_name = '';
      if($effective_email_flow_template) {
        $customer->next_message_template_name = "[".$effective_email_flow_template->priority."] ".$effective_email_flow_template->template_name;
      } */


     //$customer->next_schedule_ts = $customer->email_flow_schedule_date ? strtotime($customer->email_flow_schedule_date) : get_next_schedule_ts_excluding_weekend($customer->last_email_flow_email_ts);
     $customer->schedule_ts =  $customer->email_flow_schedule_date ? strtotime($customer->email_flow_schedule_date) : 0;

     $customer->next_schedule_ts =  get_next_schedule_ts_excluding_weekend($customer->last_email_flow_email_ts);



    }


    $data['total_rows']= $this->customers->count_records("","", "",  $criteria);

    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 6;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


    $data['message_type_id'] = MESSAGE_TYPE_EMAIL;

    $data['script_block'] = $this->load->view('auto_lapsed/script', array(), true);

    $data['users'] = $this->users->list_campaign_senders();
    $data['sender_selection_block'] = $this->load->view('auto_lapsed/sender_selection_block', $data, true);

    $data['legend_block'] = $this->load->view('automated/legend_block', $data, true);
    $data['page'] = $this->load->view('auto_lapsed/list_customers_lapsed', $data, true);
    $this->_load($data);
  }

  function scheduled_messages () {
    $data =get_page_data();
    $data['selected_mi'] = 'auto_lapsed_scheduled_messages';

    $data['sort_col'] = 'modified';
    $data['sort_order'] = 'desc';




    $page = 1;

    $uris = array( 'auto_lapsed', 'scheduled_messages', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('auto_lapsed_scheduled_messages_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('auto_lapsed_scheduled_messages_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('auto_lapsed_scheduled_messages_sort_col');
    $sort_order = $this->session->userdata('auto_lapsed_scheduled_messages_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;

    $campaign_id="";
    $status_ids=array(MESSAGE_STATUS_DRAFT,MESSAGE_STATUS_ERROR,  MESSAGE_STATUS_PENDING);
    $campaign_type_ids=array(CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER);

    $data['records'] = $this->campaign_messages->list_records($offset*$items_per_page, $items_per_page, array($data['sort_col']), $data['sort_order'],$campaign_id, $status_ids, $campaign_type_ids);

    foreach ($data['records'] as $record) {
      $record->customer = $this->customers->get_by_pk($record->customer_id, array('id', 'company'));
    }

    $data['total_rows'] = $this->campaign_messages->count_records( $campaign_id,  $status_ids, $campaign_type_ids);


    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;


    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;


    $data['script_block'] = $this->load->view('campaign/messages/script', array(), true);
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['page'] =   $this->load->view('auto_lapsed/list_messages', $data, true);

    $this->_load($data);
  }

  function view_message($message_id) {

    $data =get_page_data();
    $data['selected_mi'] = 'auto_lapsed_scheduled_messages';


    $data["message"] = $this->campaign_messages->get_by_pk($message_id);
    if(!$data["message"]) {
      set_flash_message("Invalid message id, error while retrieving message");
      redirect('auto_lapsed/scheduled_messages');
    }
    $data['campaign'] = $this->campaigns->get_by_pk($data["message"]->campaign_id);


    $data["message"]->content = remove_campaign_tracker($data["message"]->id, $data["message"]->content);

    $data['schedule'] = "";
    if($data["campaign"]->schedule_date &&  $data["message"]->status_id == MESSAGE_STATUS_PENDING) {
      $data['schedule'] =   get_scheduled_date_time_formatted( $data['campaign']->schedule_date, $data['campaign']->schedule_hour);
    }
    $data['breadcrumb_items'] = array();

    $data['breadcrumb_items'][]= array('Auto Lapsed Reports'=>site_url('auto_lapsed/index/'.Customers::AUTO_LAPSED_STAGE_1));
    $data['breadcrumb_items'][]= array('Scheduled Messages'=> site_url('auto_lapsed/scheduled_messages'));
    $data['breadcrumb_items'][]= array('Message'=>'');



    $data['page'] = $this->load->view('customer/messages/message_view', $data, true);

    $this->_load($data);

  }



}
