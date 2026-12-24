<?php
/*
* Created on February 24, 2024
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Automated extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_non_engineer_logged_in();
    $this->load->model('users');
    $this->load->model('customers');
    $this->load->model('enquiries');
    $this->load->model('orders');
    $this->load->model('items');
    $this->load->model('notes');
    $this->load->model('settings');
    $this->load->model('campaigns');
    $this->load->model('campaign_messages');
    $this->load->model('message_templates');
    $this->load->helper('automated');
    $this->load->helper('campaign');
    $this->load->helper('template');


  }
  public function index() {
    $this->welcome( Customers::WELCOME_STAGE_1, MESSAGE_TYPE_EMAIL);
  }

  public function welcome( $stage=Customers::WELCOME_STAGE_1, $message_type_id='') {
    $this->load->model('short_campaigns');
    $this->load->model('short_campaign_messages');
    $this->load->model('short_messages');
    $this->load->helper('short_campaign');

    $data =get_page_data();
    $data['stage'] = $stage;

    $data['selected_mi'] = 'automated_welcome_'.$stage;

    $data['cbx_value_key'] = 'automated_welcome';

    if ($message_type_id) {
      $this->session->set_userdata('automated_welcome_message_type_id', $message_type_id);
    }
    $data['message_type_id'] = $this->session->userdata('automated_welcome_message_type_id');
    if(!$data['message_type_id']) {
      $data['message_type_id'] = MESSAGE_TYPE_EMAIL;
    }

    $settings_template_id_key = "settings_template_id";
    if($data['message_type_id'] == MESSAGE_TYPE_EMAIL) {
      $settings_template_id_key = Settings::WELCOME_TEMPLATE_ID_EMAIL;
    }
    else if($data['message_type_id'] == MESSAGE_TYPE_MMS) {
      $settings_template_id_key = Settings::WELCOME_TEMPLATE_ID_MMS;
    }
    else if($data['message_type_id'] == MESSAGE_TYPE_WHATSAPP) {
      $settings_template_id_key = Settings::WELCOME_TEMPLATE_ID_WHATSAPP;
    }

    $data['selected_message_template_id'] = $this->settings->get_value($settings_template_id_key);

    $word = "";
    $word_plural = "messages";

    if($data['message_type_id'] == MESSAGE_TYPE_EMAIL) {
      $word =  "email";
      $word_plural = "emails";
    }
    else if($data['message_type_id'] == MESSAGE_TYPE_MMS) {
      $word =  "mms";
    }
    else if($data['message_type_id'] == MESSAGE_TYPE_WHATSAPP) {
      $word =  "whatsapp";
    }




    $data['selected_sender_id'] = $this->session->userdata('automated_selected_sender_id');
    if(!$data['selected_sender_id']) {
      $data['selected_sender_id'] = get_user_id();
    }



    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      if($this->input->post("welcome_emails_not_required") ) {
        $selected_customer_ids = get_selected_entity_ids($data['cbx_value_key']);
        if(empty($selected_customer_ids)) {
          set_flash_message("Select customers to exclude from sending welcome $word.");
          redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);
        }
        foreach ($selected_customer_ids as $customer_id) {

          if($data['message_type_id'] == MESSAGE_TYPE_EMAIL) {
              $this->customers->update($customer_id, array( 'welcome_email_status'=>MESSAGE_STATUS_NEVER_SEND, 'welcome_email_ts'=> time()));

          }
          else if($data['message_type_id'] == MESSAGE_TYPE_MMS || $data['message_type_id'] == MESSAGE_TYPE_WHATSAPP) {
                $this->customers->update($customer_id, array( 'welcome_mms_status'=>MESSAGE_STATUS_NEVER_SEND, 'welcome_mms_ts'=> time()));

            }
        }
        $n_customers = count($selected_customer_ids);
        $label = $n_customers > 1 ? 'Customers' : 'Customer';
        set_flash_message("$n_customers $label excluded from welcome campaign successfully.");
        clear_selected_entity_ids($data['cbx_value_key']);
        redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);

      }
      else if($this->input->post("set_sent_status")) {
        $selected_customer_ids = get_selected_entity_ids($data['cbx_value_key']);
        if(empty($selected_customer_ids)) {
          set_flash_message('Select customers to set sent status.');
          redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);
        }
        foreach ($selected_customer_ids  as $customer_id) {

          if($data['message_type_id'] == MESSAGE_TYPE_EMAIL) {
              $this->customers->update($customer_id, array( 'welcome_email_status'=>MESSAGE_STATUS_SENT, 'welcome_email_ts'=> time()));

          }
          else if($data['message_type_id'] == MESSAGE_TYPE_MMS || $data['message_type_id'] == MESSAGE_TYPE_WHATSAPP) {
                $this->customers->update($customer_id, array( 'welcome_mms_status'=>MESSAGE_STATUS_SENT, 'welcome_mms_ts'=> time()));

            }


        }
        //clear
        clear_selected_entity_ids($data['cbx_value_key']);
        set_flash_message("Welcome $word status set as Sent.");

          redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);

      }

      else if($this->input->post("welcome_skip_till_next_order")) {

        $selected_customer_ids = get_selected_entity_ids($data['cbx_value_key']);
        if(empty($selected_customer_ids)) {
          set_flash_message("Select customers to skip welcome $word.");
          redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);
        }


        foreach ($selected_customer_ids as $customer_id) {
          $this->customers->update($customer_id, array('welcome_skip_till_next_order' => VALUE_YES));
        }
        //clear
        clear_selected_entity_ids($data['cbx_value_key']);

        set_flash_message("Customers skipped from welcome stage $stage campaigns.");
        redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);
      }
      else if($this->input->post("send_welcome_emails")) {

        $selected_customer_ids = get_selected_entity_ids($data['cbx_value_key']);
        if(empty($selected_customer_ids)) {
          set_flash_message("Select customers to send welcome $word.");
          redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);
        }

        $selected_message_template_id =$this->input->post('selected_message_template_id');

        $this->settings->set_value($settings_template_id_key, $selected_message_template_id);
        $data['selected_message_template_id'] = $selected_message_template_id;



        if(!$data['selected_message_template_id']) {

          set_flash_message("Select a welcome $word template.");
          redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);
        }


        $selected_sender_id =$this->input->post('selected_sender_id');

        if($selected_sender_id) {
          $this->session->set_userdata('automated_selected_sender_id', $selected_sender_id);
          $data['selected_sender_id'] = $selected_sender_id;
        }

        $errors = array();
        $n_messages = 0;

        if($data['message_type_id'] == MESSAGE_TYPE_EMAIL) {

          $campaign_id = create_welcome_campaign($data['selected_message_template_id'], $data['selected_sender_id']);
          if(!$campaign_id) {
            set_flash_message('Something failed, could not create the campaign.');
            redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);
          }

          foreach ($selected_customer_ids as $customer_id) {
            //$email = $this->customers->get_email($customer_id);
            $enquiry_ids = array();
            $arr = create_or_update_campaign_messages($campaign_id, $data['selected_message_template_id'], array($customer_id),$enquiry_ids,  $data['selected_sender_id']);
            if(!empty($arr['invalid_email_errors'])) {
              $errors = array_merge($errors, $arr['invalid_email_errors']);
            }

            if(!empty($arr['campaign_message_id_assoc'])) {
              foreach ($arr['campaign_message_id_assoc'] as $item) {
                if($item['customer_id'] == $customer_id) {
                  $this->customers->update($customer_id, array( 'welcome_email_status'=>MESSAGE_STATUS_PENDING, 'welcome_email_ts'=> time()));
                }
              }
            }

          }

          $n_messages = $this->campaign_messages->count_records($campaign_id);
          //no messages, delete the campaign
          if($n_messages <= 0) {
            $this->campaigns->delete($campaign_id);
          }

        }
        else if($data['message_type_id'] == MESSAGE_TYPE_MMS || $data['message_type_id'] == MESSAGE_TYPE_WHATSAPP ) {

         $key_val_assoc = array();
         $enquiry_id = "";
       	 $short_campaign_id = get_welcome_short_campaign_id($data['message_type_id'], $data['selected_message_template_id'], $data['selected_sender_id']);
         if(!$short_campaign_id) {
           set_flash_message('Something failed, could not create the campaign.');
           redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);
         }
         foreach ($selected_customer_ids as $customer_id) {
           try {
             create_short_campaign_message ($data['message_type_id'], $short_campaign_id, $data['selected_message_template_id'], $customer_id, $enquiry_id, $key_val_assoc);
             $this->customers->update($customer_id, array( 'welcome_mms_status'=>MESSAGE_STATUS_PENDING, 'welcome_mms_ts'=> time()));

           }
          catch (exception $excep) {
           $errors[] = $excep->getMessage();

         }
         $n_messages = $this->short_campaign_messages->count_records($short_campaign_id);
         //no messages, delete the campaign
         if($n_messages <= 0) {
           $this->short_campaigns->delete($short_campaign_id);
         }

         }
        }


        /////////////////////////

        //clear
        clear_selected_entity_ids($data['cbx_value_key']);



        if(!empty($errors)) {
          set_flash_message(@implode("<br>", $errors));

        }
        if($n_messages > 0) {
          $label = $n_messages > 1 ? "$word_plural": "$word";
          set_flash_message("$n_messages welcome $label scheduled.");
        }
        redirect('automated/welcome/'.$stage.'/'.$data['message_type_id']);


      }
    }



    $data['sort_col'] = 'id';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('automated',  'welcome', $stage,$message_type_id, 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('automated_welcome_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('automated_welcome_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('automated_welcome_sort_col');
    $sort_order = $this->session->userdata('automated_welcome_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;

    $criteria = get_welcome_stage_criteria($stage);


    $data["records"] = $this->customers->list_records_lapsed($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $criteria);

    foreach ($data["records"] as $customer) {

      $customer->service_type = $this->orders->get_latest_closed_order_service_type($customer->id);

      //$o =$this->orders->get_latest_closed_order($record->customer_id, array('id', 'api_ts'));
      //30.04.2024
      $o =$this->orders->get_latest_closed_order($customer->id, array('id', 'closed_ts'));

      $customer->latest_order_id = is_null($o) ? '' : $o->id ;

      $for_latest_order = false;
      if($stage == Customers :: WELCOME_STAGE_3) {
        $for_latest_order = true;
      }

      $assoc = get_customer_vehicle_type_and_product_term($customer->id, $for_latest_order);
      $customer->vehicle_type = $assoc["vehicle_type"];
      $customer->product_term = $assoc["product_term"];
      if($customer->vehicle_type == "multiple") {
        $customer->vehicle_type = "Multiple";
      }
      if($customer->product_term == "multiple") {
        $customer->product_term = "Multiple";
      }



      $o = get_customer_score_by_customer_id($customer->id);
      $customer->score_badge = get_score_badge($o->score, $o->traffic_light_color);

      //$o = get_customer_performance_and_style($customer->id);
      $o = get_performance_score_style($customer->performance_score);
      $customer->performance_badge = get_score_badge($customer->performance_score, $o->color);

    }
    $data['total_rows']= $this->customers->count_records("","", "",  $criteria);


    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['page_title'] = "Welcome Stage $stage";
    if ($stage == Customers::WELCOME_STAGE_3) {
      $data['page_title'] = "Welcome Stage Final";
    }


    $data = $this->_setup_template_selection_block($data);
    $data['script_block'] = $this->load->view('automated/customer_script', array(), true);


    $data['legend_block'] = $this->load->view('automated/legend_block', $data, true);

    $data['page'] = $this->load->view('automated/list_customers_pending_welcome', $data, true);
    $this->_load($data);
  }


  public function lapsed_customers($stage=1, $grade_type= Customers:: ANY_GRADE, $customer_country=Customers::ANY_COUNTRY) {
    $data =get_page_data();
    $data['selected_mi'] = 'automated_lapsed_customers_'.$stage.'_'.$grade_type.'_'.$customer_country;
    $data['stage'] = $stage;
    $data['grade_type'] = $grade_type;
    $data['customer_country'] = $customer_country;



    $data['cbx_value_key'] = 'automated_lapsed_customers_'.$stage.'_'.$grade_type.'_'.$customer_country;

    $lapsed_template_id_key = Settings::LAPSED_CUSTOMER_EMAIL_TEMPLATE_ID_1;
    if($stage == 2) {
      $lapsed_template_id_key = Settings::LAPSED_CUSTOMER_EMAIL_TEMPLATE_ID_2;
    }
    else if($stage == 3) {
      $lapsed_template_id_key = Settings::LAPSED_CUSTOMER_EMAIL_TEMPLATE_ID_3;
    }


    $data['selected_message_template_id'] = $this->settings->get_value($lapsed_template_id_key);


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

    $data['selected_sender_id'] = $this->session->userdata('automated_selected_sender_id');
    if(!$data['selected_sender_id']) {
      $data['selected_sender_id'] = get_user_id();
    }




    if ($this->input->server('REQUEST_METHOD') === 'POST') {



      $selected_customer_ids = get_selected_entity_ids($data['cbx_value_key']);
      if(empty($selected_customer_ids)) {
        set_flash_message('Select customers.');
        redirect('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country);
      }

      $selected_sender_id =$this->input->post('selected_sender_id');

      if($selected_sender_id) {
        $this->session->set_userdata('automated_selected_sender_id', $selected_sender_id);
        $data['selected_sender_id'] = $selected_sender_id;
      }


      if($this->input->post("skip_lapsed_emails")) {
        $skipped_ts = time() + (10 * 24*60*60);
        foreach ($selected_customer_ids as $customer_id) {
          $this->customers->update($customer_id, array('skipped_ts' => $skipped_ts));
        }
        //clear
        clear_selected_entity_ids($data['cbx_value_key']);

        set_flash_message('Customers skipped from lapsed campaigns.');
        redirect('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country);
      }


      $selected_message_template_id =$this->input->post('selected_message_template_id');
      $this->settings->set_value($lapsed_template_id_key, $selected_message_template_id);
      $data['selected_message_template_id'] = $selected_message_template_id;

      if(!$data['selected_message_template_id']) {
        set_flash_message('Select a lapsed email template.');
        redirect('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country);
      }





      $schedule_date = date('Y-m-d');
      $schedule_hour = get_default_schedule_hour();


      if($this->input->post("schedule_lapsed_emails")) {

        $schedule_date = $this->input->post('schedule_date');
        $schedule_hour = $this->input->post('schedule_hour');

      }

      else if($this->input->post("send_lapsed_emails")) {
        //nothing required
      }



      $campaign_id = create_lapsed_campaign($data['selected_message_template_id'], $schedule_date, $schedule_hour, $stage, $data['selected_sender_id'], CAMPAIGN_TYPE_LAPSED_CUSTOMER);
      if(!$campaign_id) {
        set_flash_message('Something failed, could not create the campaign.');
        redirect('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country);
      }


      $errors = array();

      foreach ($selected_customer_ids as $customer_id) {
        //  $email = $this->customers->get_email($customer_id);
        $enquiry_ids = array();
        $arr = create_or_update_campaign_messages($campaign_id, $data['selected_message_template_id'], array($customer_id),$enquiry_ids,  $data['selected_sender_id']);
        if(!empty($arr['invalid_email_errors'])) {
          $errors = array_merge($errors, $arr['invalid_email_errors']);
        }


      }

      //clear
      clear_selected_entity_ids($data['cbx_value_key']);

      $n_messages = $this->campaign_messages->count_records($campaign_id);
      //no messages, delete the campaign
      if($n_messages <= 0) {
        $this->campaigns->delete($campaign_id);
      }

      if(!empty($errors)) {
        set_flash_message(@implode("<br>", $errors));

      }
      if($n_messages > 0) {
        $label = $n_messages > 1 ? 'messages' : 'message';
        set_flash_message("$n_messages lapsed $label scheduled.");
      }
      redirect('automated/lapsed_customers/'.$stage.'/'.$grade_type.'/'.$customer_country);
    }



    $data['sort_col'] = 'customers.id';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('automated',  'lapsed_customers', $stage, $grade_type, $customer_country, 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(6);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('automated_lapsed_customers_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('automated_lapsed_customers_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('automated_lapsed_customers_sort_col');
    $sort_order = $this->session->userdata('automated_lapsed_customers_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;



    $criteria = get_lapsed_customer_criteria($stage, $grade_type, $customer_country);
    $data["records"] = $this->customers->list_records_lapsed($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $criteria);

    foreach ($data["records"] as $customer) {
      $o = get_customer_score_by_customer_id($customer->id);
      $customer->score_badge = get_score_badge($o->score, $o->traffic_light_color);
      //$o = get_customer_performance_and_style($customer->id);

      $o = get_performance_score_style($customer->performance_score);
      $customer->performance_badge = get_score_badge($customer->performance_score, $o->color);


      $customer->lapsed_duration_label = get_lapsed_duration_label($stage, $customer->latest_order_closed_ts);

    }


    $data['total_rows']= $this->customers->count_records("","", "",  $criteria);

    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data = $this->_setup_template_selection_block($data);
    $data['script_block'] = $this->load->view('automated/customer_script', array(), true);
    $data['legend_block'] = $this->load->view('automated/legend_block', $data, true);
    $data['page'] = $this->load->view('automated/list_customers_lapsed', $data, true);
    $this->_load($data);
  }

  public function lapsed_enquiries() {
    $data =get_page_data();
    $data['selected_mi'] = 'automated_lapsed_enquiries';

    $data['cbx_value_key'] = 'automated_lapsed_enquiries';



    $lapsed_template_id_key = Settings::LAPSED_ENQUIRY_EMAIL_TEMPLATE_ID;


    $data['selected_message_template_id'] = $this->settings->get_value($lapsed_template_id_key);

    $data['selected_sender_id'] = $this->session->userdata('automated_selected_sender_id');
    if(!$data['selected_sender_id']) {
      $data['selected_sender_id'] = get_user_id();
    }

    $data['country_filter'] = automated_get_lapsed_enquiry_country_filter();
    if(!$data['country_filter']) {
      $data['country_filter'] = "";
    }



    $data['hide_enquiries_having_email_address'] = $this->settings->get_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_EMAIL_ADDRESS);
    if(!$data['hide_enquiries_having_email_address']) {
      $data['hide_enquiries_having_email_address'] = VALUE_YES;
      $this->settings->set_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_EMAIL_ADDRESS, $data['hide_enquiries_having_email_address']);
    }

    $data['hide_enquiries_having_no_email_address'] = $this->settings->get_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_NO_EMAIL_ADDRESS);
    if(!$data['hide_enquiries_having_no_email_address']) {
      $data['hide_enquiries_having_no_email_address'] = VALUE_YES;
      $this->settings->set_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_NO_EMAIL_ADDRESS, $data['hide_enquiries_having_no_email_address']);
    }

    $data['hide_enquiries_linked_to_customers'] = $this->settings->get_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_LINKED_TO_CUSTOMERS);
    if(!$data['hide_enquiries_linked_to_customers']) {
      $data['hide_enquiries_linked_to_customers'] = VALUE_YES;
      $this->settings->set_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_LINKED_TO_CUSTOMERS, $data['hide_enquiries_linked_to_customers']);
    }





    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      $selected_enquiry_ids = get_selected_entity_ids($data['cbx_value_key']);
      if(empty($selected_enquiry_ids)) {
        set_flash_message('Select enquiries.');
        redirect('automated/lapsed_enquiries');
      }

      $selected_sender_id =$this->input->post('selected_sender_id');

      if($selected_sender_id) {
        $this->session->set_userdata('automated_selected_sender_id', $selected_sender_id);
        $data['selected_sender_id'] = $selected_sender_id;
      }

      if($this->input->post("exclude_from_lapsed")) {

        foreach ($selected_enquiry_ids as $enquiry_id) {
          $this->enquiries->update($enquiry_id, array('exclude_from_lapsed' => VALUE_YES));
        }
        //clear
        clear_selected_entity_ids($data['cbx_value_key']);

        set_flash_message('Enquiries excluded from lapsed campaigns.');
        redirect('automated/lapsed_enquiries');
      }


      if($this->input->post("skip_lapsed_emails")) {
        $skipped_ts = time() + (10 * 24*60*60);
        foreach ($selected_enquiry_ids as $enquiry_id) {
          $this->enquiries->update($enquiry_id, array('skipped_ts' => $skipped_ts));
        }
        //clear
        clear_selected_entity_ids($data['cbx_value_key']);

        set_flash_message('Enquiries skipped from lapsed campaigns.');
        redirect('automated/lapsed_enquiries');
      }


      $selected_message_template_id =$this->input->post('selected_message_template_id');
      $this->settings->set_value($lapsed_template_id_key, $selected_message_template_id);
      $data['selected_message_template_id'] = $selected_message_template_id;

      if(!$data['selected_message_template_id']) {
        set_flash_message('Select a lapsed email template.');
        redirect('automated/lapsed_enquiries');
      }





      $schedule_date = date('Y-m-d');
      $schedule_hour = get_default_schedule_hour();


      if($this->input->post("schedule_lapsed_emails")) {

        $schedule_date = $this->input->post('schedule_date');
        $schedule_hour = $this->input->post('schedule_hour');

      }

      else if($this->input->post("send_lapsed_emails")) {
        //nothing required
      }



      $campaign_id = create_lapsed_campaign($data['selected_message_template_id'], $schedule_date, $schedule_hour, '', $data['selected_sender_id'],  CAMPAIGN_TYPE_LAPSED_ENQUIRY);
      if(!$campaign_id) {
        set_flash_message('Something failed, could not create the campaign.');
        redirect('automated/lapsed_enquiries');
      }



      $errors = array();
      foreach ($selected_enquiry_ids as $enquiry_id) {
        $customer_ids = array();
        $arr = create_or_update_campaign_messages($campaign_id, $data['selected_message_template_id'], $customer_ids, array($enquiry_id),  $data['selected_sender_id']);
        if(!empty($arr['invalid_email_errors'])) {
          $errors = array_merge($errors, $arr['invalid_email_errors']);
        }


      }
      //clear
      clear_selected_entity_ids($data['cbx_value_key']);

      $n_messages = $this->campaign_messages->count_records($campaign_id);
      //no messages, delete the campaign
      if($n_messages <= 0) {
        $this->campaigns->delete($campaign_id);
      }

      if(!empty($errors)) {
        set_flash_message(@implode("<br>", $errors));

      }
      if($n_messages > 0) {
        $label = $n_messages > 1 ? 'messages' : 'message';
        set_flash_message("$n_messages lapsed $label scheduled.");
      }
      redirect('automated/lapsed_enquiries');
    }



    $data['sort_col'] = 'enquiries.id';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('automated',  'lapsed_enquiries',  'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('automated_lapsed_enquiries_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('automated_lapsed_enquiries_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('automated_lapsed_enquiries_sort_col');
    $sort_order = $this->session->userdata('automated_lapsed_enquiries_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;
    $criteria = get_lapsed_enquiry_criteria();


    $before_next_stage_ts =  time() - (28 * $this->config->item('days_to_ts_factor'));

    $data["records"] = $this->enquiries->list_records_lapsed($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $before_next_stage_ts, $criteria);

    foreach ($data["records"] as $record) {
      $record = update_records_with_has_email_else_where($record);
    }

    $data['total_rows']= $this->enquiries->count_lapsed_records( $before_next_stage_ts, $criteria);

    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data = $this->_setup_template_selection_block($data);
    $data['script_block'] = $this->load->view('automated/enquiry_script', array(), true);

    $data['enquiry_countries'] = $this->enquiries->list_countries();

    $data['enquiries_lapsed_action_buttons_block_top'] = $this->load->view('automated/enquiries_lapsed_action_buttons_block', array_merge(array('action_block_suffix'=>'top'), $data), true);
    $data['enquiries_lapsed_action_buttons_block_bottom'] = $this->load->view('automated/enquiries_lapsed_action_buttons_block', array_merge(array('action_block_suffix'=>'bottom'), $data), true);

    $data['page'] = $this->load->view('automated/list_enquiries_lapsed', $data, true);
    $this->_load($data);
  }


  private function _setup_template_selection_block($data) {

  /************** FIX THIS in lapsed_enquiries */
  if(!isset($data['message_type_id'])) {
      $data['message_type_id'] = MESSAGE_TYPE_EMAIL;

  }
  /****************/

    $data['category_template_assoc'] = get_category_template_assoc($data['message_type_id']);

    $data['users'] = $this->users->list_campaign_senders();


    $data['template_selection_block'] = $this->load->view('automated/template_selection_block', $data, true);


    return $data;

  }

}
