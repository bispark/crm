<?php
/*
 * Created on October 22, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Short_message extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->model('short_messages');
     $this->load->model('short_message_attachments');
     $this->load->model('message_templates');
   }


   public function index($sm_status_filter_arg="any", $message_type_id=MESSAGE_TYPE_MMS)
   {
     $this->load->helper('template');
     $data =get_page_data();

     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';

     $page = 1;
     if($sm_status_filter_arg == 'any') {
       $sm_status_filter_arg = MESSAGE_STATUS_DRAFT;
     }

     if ($message_type_id) {
       $this->session->set_userdata('short_message_message_type_id', $message_type_id);
     }
     $data['message_type_id'] = $this->session->userdata('short_message_message_type_id');
     if(!$data['message_type_id']) {
       $data['message_type_id'] = MESSAGE_TYPE_MMS;
     }

     $data['selected_mi'] = $data['message_type_id'] == MESSAGE_TYPE_MMS? 'short_message_mms' : 'short_message_whatsapp';


     $uris = array('short_message', 'index', $sm_status_filter_arg, $data['message_type_id'], 'page');
     $data['method_url'] = 'short_message/index';

     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(5);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('short_message_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('short_message_sort_order', $get['sort_order']);
     }



     if($sm_status_filter_arg) {
       $this->session->set_userdata('short_message_sm_filter', $sm_status_filter_arg);
     }




     $sort_col = $this->session->userdata('short_message_sort_col');
     $sort_order = $this->session->userdata('short_message_sort_order');
     $sm_status_filter = $this->session->userdata('short_message_sm_filter');


     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }
     if(!$sm_status_filter) {
       $sm_status_filter = MESSAGE_STATUS_RECEIVED;
     }

     $data['sm_status_filter'] = $sm_status_filter;




     $offset = $page - 1;

     $short_campaign_id= "";
     $status_ids= $sm_status_filter == MESSAGE_STATUS_PROCESSING ? get_short_message_outbox_status_ids() : array($sm_status_filter);
     $campaign_type_ids= array();
     $customer_id= "";
     $enquiry_id= "";
     $contact_id ="";



     $data['records'] = $this->short_messages->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data['message_type_id'], $short_campaign_id="", $status_ids,  $campaign_type_ids, $customer_id, $enquiry_id, $contact_id);

     foreach ($data['records'] as $record) {

       $record = $this->_update_customer_enquiry_contact_details ($record, $record->to_phone);
     }




     $data['total_rows'] = $this->short_messages->count_records($data['message_type_id'], $short_campaign_id,  $status_ids, $campaign_type_ids,   $customer_id, $enquiry_id, $contact_id);



     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;


     $data['category_template_assoc'] = get_category_template_assoc($data['message_type_id']);
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    // $data['script_block'] = $this->load->view('short_message/shared/script', array(), true);

     //$script_blocks[] = $this->load->view('short_message/shared/script', array(), true);
     //$script_blocks[] = $this->load->view('contact/script', array(), true);

     $data['script_block'] = $this->_get_script_block ();

     $data['margin_top'] = 'mt-3';

     $data['template_selection_block'] = $this->load->view('short_message/shared/template_selection_block', $data, true);
     $data['message_box_menu'] = $this->load->view('short_message/grouped_message_box_menu', $data, true);
     $data['table_block'] = $this->load->view('short_message/shared/table_block', $data, true);

     $data['page'] = $this->load->view('short_message/list_messages', $data, true);
     $this->_load($data);
   }

   public function inbox($message_type_id=MESSAGE_TYPE_MMS)
   {
     $this->load->helper('template');
     $data =get_page_data();

     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';

    $data['sm_status_filter'] = MESSAGE_STATUS_RECEIVED;
    $data['message_type_id'] = $message_type_id;
    if(!$data['message_type_id']) {
      $data['message_type_id'] = MESSAGE_TYPE_MMS;
    }

    $data['selected_mi'] = $data['message_type_id'] == MESSAGE_TYPE_MMS? 'short_message_mms' : 'short_message_whatsapp';


     $page = 1;


     $uris = array('short_message', 'inbox', $message_type_id, 'page');
     $data['method_url'] = 'short_message/inbox/'.$message_type_id;

     $items_per_page =  get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('short_message_inbox_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('short_message_inbox_sort_order', $get['sort_order']);
     }




     $sort_col = $this->session->userdata('short_message_inbox_sort_col');
     $sort_order = $this->session->userdata('short_message_inbox_sort_order');


     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }




     $offset = $page - 1;
     $status_ids= array(MESSAGE_STATUS_RECEIVED);


     $data['records'] = $this->short_messages->list_grouped_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$message_type_id,  $status_ids);

     foreach ($data['records'] as $record) {

       $customer_id = "";
       $enquiry_id = "";
       $contact_id = "";

       $arr = $this->short_messages->list_records(0, '', 'created','desc',$message_type_id,  "", array(),  array(), $customer_id, $enquiry_id, $contact_id, $record->latest_message_id);

       $record->short_message = !empty($arr) ? $arr[0] : null;

       if($record->short_message) {
         $record->short_message = $this->_update_customer_enquiry_contact_details($record->short_message, $record->short_message->from_phone);
       }

     }


     $data['total_rows'] = $this->short_messages->count_grouped_records($message_type_id,  $status_ids);



     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;


     $data['category_template_assoc'] =  get_category_template_assoc($message_type_id);
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
     //$data['script_block'] = $this->load->view('short_message/shared/script', array(), true

      $data['script_block'] = $this->_get_script_block ();
      $data['margin_top'] = 'mt-3';

     $data['template_selection_block'] = $this->load->view('short_message/shared/template_selection_block', $data, true);
     $data['message_box_menu'] = $this->load->view('short_message/grouped_message_box_menu', $data, true);
     $data['table_block'] = $this->load->view('short_message/table_block_grouped', $data, true);

     $data['page'] = $this->load->view('short_message/list_messages', $data, true);
     $this->_load($data);
   }

   function view_message($short_message_id) {
     $this->load->model('short_campaigns');
     $this->load->model('short_messages');
     $this->load->model('short_message_attachments');
     $this->load->model('short_campaign_messages');
     $this->load->helper('short_campaign');

     $data =get_page_data();



     $data["short_message"] = $this->short_messages->get_by_pk($short_message_id);
     if(!$data["short_message"]) {
       set_flash_message("Invalid message id, error while retrieving message");
       redirect('short_message/index');
     }

     $data['message_type_id'] = $data["short_message"]->message_type_id;
     $data['selected_mi'] = $data['message_type_id'] == MESSAGE_TYPE_MMS? 'short_message_mms' : 'short_message_whatsapp';

      $data['short_message_attachments'] = $this->short_message_attachments->list_records($short_message_id);

     if($data["short_message"]->is_read == VALUE_NO) {
       $this->short_messages->update($short_message_id, array('is_read'=> VALUE_YES));
     }

     $short_campaign_id = $this->short_campaign_messages->get_short_campaign_id_by_short_message_id($short_message_id);
     $data['short_campaign'] = $short_campaign_id ? $this->short_campaigns->get_by_pk($short_campaign_id) : null;



     $data['schedule'] = "";
     if($data["short_campaign"] && $data["short_campaign"]->schedule_date &&  $data["short_message"]->status_id == MESSAGE_STATUS_PENDING) {
       $data['schedule'] =   get_scheduled_date_time_formatted( $data['short_campaign']->schedule_date, $data['short_campaign']->schedule_hour);
     }


     $data['attachments'] = $this->load->view('short_message/aligned_attachments', $data, true);
     $data['script_block'] = $this->load->view('short_message/script_aligned_attachments', array(), true);
     $data['page'] = $this->load->view('short_message/message_view', $data, true);

     $this->_load($data);

   }

   function view_conversations($short_message_id) {
     $this->load->model('short_campaigns');
     $this->load->model('short_messages');
     $this->load->model('short_campaign_messages');
     $this->load->helper('short_campaign');

     $data =get_page_data();



     $record = $this->short_messages->get_by_pk($short_message_id);
     if(!$record) {
       set_flash_message("Invalid message id, error while retrieving message");
       redirect('short_message/index');
     }

     $data['message_type_id'] = $record->message_type_id;
     $data['selected_mi'] = $data['message_type_id'] == MESSAGE_TYPE_MMS? 'short_message_mms' : 'short_message_whatsapp';




     $data['short_messages'] = $this->short_messages->list_conversations($record->message_type_id, $record->from_phone, $record->to_phone);



     foreach ($data['short_messages'] as $short_message) {
       if($short_message->is_read == VALUE_NO) {
         $this->short_messages->update($short_message->id, array('is_read'=> VALUE_YES));
       }
       $short_message->short_campaign = null;
       $short_message->schedule = null;
       $short_message->attachments = '';

       if($short_message->status_id != MESSAGE_STATUS_RECEIVED) {
         $short_campaign_id = $this->short_campaign_messages->get_short_campaign_id_by_short_message_id($short_message->id);
         if($short_campaign_id) {
           $short_message->short_campaign = $this->short_campaigns->get_by_pk($short_campaign_id);
         }
         if($short_message->short_campaign && $short_message->short_campaign->schedule_date &&  $short_message->status_id == MESSAGE_STATUS_PENDING) {
           $short_message->schedule =   get_scheduled_date_time_formatted( $short_message->short_campaign->schedule_date, $short_message->short_campaign->schedule_hour);
         }

       }
       $short_message_attachments = $this->short_message_attachments->list_records($short_message->id);
       $short_message->attachments =  $this->load->view('short_message/aligned_attachments', array('short_message_attachments' => $short_message_attachments, 'image_width' => 75), true);



     }


     $data['script_block'] = $this->load->view('short_message/script_aligned_attachments', array(), true);
     $data['page'] = $this->load->view('short_message/message_view_grouped', $data, true);

     $this->_load($data);

   }

   function _get_script_block () {
      $script_blocks = array();
     $script_blocks[] = $this->load->view('short_message/shared/script', array(), true);
     $script_blocks[] = $this->load->view('contact/script', array(), true);

     return @implode("\n", $script_blocks);
   }

   function _update_customer_enquiry_contact_details ($short_message, $phone) {
     $this->load->model('customers');
     $this->load->model('enquiries');
     $this->load->model('contacts');
     if(!$short_message->customer_id && !$short_message->enquiry_id && !$short_message->contact_id) {

       $short_message->customer_id = $this->customers->get_customer_id_by_phone_approx($phone);
       if($short_message->customer_id) {
         $short_message->customer_company = $this->customers->get_company($short_message->customer_id);
       }
       if(!$short_message->customer_id) {
         $short_message->enquiry_id = $this->enquiries->get_enquiry_id_by_phone_approx($phone);
         if($short_message->enquiry_id) {
           $short_message->enquiry_company = $this->enquiries->get_company($short_message->enquiry_id);
         }
         if(!$short_message->contact_id) {
           $short_message->contact_id = $this->contacts->get_contact_id_by_phone_approx($phone);
           if($short_message->contact_id) {
             $short_message->contact_company = $this->contacts->get_company($short_message->contact_id);
           }
         }
       }
     }

     return $short_message;
   }


 }
