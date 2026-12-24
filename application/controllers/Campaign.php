<?php
/*
 * Created on February 13, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 exit ('No direct script access allowed');

 class Campaign extends Base_Controller {

   function __construct()
   {
     parent::__construct();
     check_non_engineer_logged_in();
     $this->load->model('campaigns');
     $this->load->model('campaign_messages');
   }


   public function index()
   {
     $data =get_page_data();
     $data['selected_mi'] = 'campaign';






     $data['sort_col'] = 'created';
     $data['sort_order'] = 'desc';



     $page = 1;

     $uris = array( 'campaign', 'index', 'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(3);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('campaign_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('campaign_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('campaign_sort_col');
     $sort_order = $this->session->userdata('campaign_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;

     //$type_ids = array();
     //if(get_email() == "bisparkdev@gmail.com") {
       $type_ids = array(CAMPAIGN_TYPE_GENERAL, CAMPAIGN_TYPE_WELCOME, CAMPAIGN_TYPE_LAPSED_CUSTOMER, CAMPAIGN_TYPE_FOLLOWUP, CAMPAIGN_TYPE_LAPSED_ENQUIRY);
    // }


     $data['records'] = $this->campaigns->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $type_ids);

     foreach ( $data['records'] as $record) {
       $record->recipient_emails = @implode('<br>', $this->campaign_messages->list_recipient_emails($record->id));
     }


     $data['total_rows'] = $this->campaigns->count_records($type_ids);


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;


     $data['script_block'] = $this->load->view('campaign/script', array(), true);
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



     $data['page'] =   $this->load->view('campaign/list_campaigns', $data, true);

     $this->_load($data);
   }

   function list_messages ($campaign_id="") {
     $data =get_page_data();
     $data['selected_mi'] = 'campaign';

     $data['sort_col'] = 'modified';
     $data['sort_order'] = 'desc';
     $data['campaign'] = $campaign_id ? $this->campaigns->get_by_pk($campaign_id) : null;
     if(is_null($data['campaign'])) {
       set_flash_message('Invalid campaign or no dataset found.');
       redirect('campaign/index');
     }



     $page = 1;

     $uris = array( 'campaign', 'list_messages', $campaign_id,'page');
     $items_per_page = get_table_rows_per_page();

     $get = $this->uri->uri_to_assoc(4);
     if (isset ($get['page']) && !empty ($get['page'])) {
       $page = $get['page'];
     }

     if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

       $this->session->set_userdata('campaign_messages_sort_col', $get['sort_col']);
     }
     if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

       $this->session->set_userdata('campaign_messages_sort_order', $get['sort_order']);
     }


     $sort_col = $this->session->userdata('campaign_messages_sort_col');
     $sort_order = $this->session->userdata('campaign_messages_sort_order');

     if ($sort_col) {
       $data['sort_col'] = $sort_col;
     }
     if ($sort_order) {
       $data['sort_order'] = $sort_order;
     }


     $offset = $page - 1;

     $callback_required = "";

     $data['records'] = $this->campaign_messages->list_records($offset*$items_per_page, $items_per_page, array($data['sort_col']), $data['sort_order'],$campaign_id);

     $data['total_rows'] = $this->campaign_messages->count_records( $campaign_id);


     $pagination_link_db = site_url().implode('/', $uris) . "/";

     $data['from_record'] = $offset*$items_per_page + 1;
     $data['to_record'] = $data['from_record'] + count($data['records']) -1;

     $data['current_page'] = $page;
     $data['items_per_page'] = $items_per_page;


     $data['num_display_entries'] = 3;
     $data['pagination_link_db'] = $pagination_link_db;


     $data['script_block'] = $this->load->view('campaign/messages/script', array(), true);
     $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

     $data['page'] =   $this->load->view('campaign/messages/list_messages', $data, true);

     $this->_load($data);
   }

   function view_message($message_id) {
     $this->load->model('campaigns');
     $this->load->model('campaign_messages');
     $this->load->helper('campaign');

     $data =get_page_data();
     $data['selected_mi'] = 'campaign';


     $data["message"] = $this->campaign_messages->get_by_pk($message_id);
     if(!$data["message"]) {
       set_flash_message("Invalid message id, error while retrieving message");
       redirect('campaign/list_messages');
     }
     $data['campaign'] = $this->campaigns->get_by_pk($data["message"]->campaign_id);


     $data["message"]->content = remove_campaign_tracker($data["message"]->id, $data["message"]->content);

     $data['schedule'] = "";
     if($data["campaign"]->schedule_date &&  $data["message"]->status_id == MESSAGE_STATUS_PENDING) {
       $data['schedule'] =   get_scheduled_date_time_formatted( $data['campaign']->schedule_date, $data['campaign']->schedule_hour);
     }
     $data['breadcrumb_items'] = array();

     $data['breadcrumb_items'][]= array('Campaigns'=>site_url('campaign'));
     $data['breadcrumb_items'][]= array('Campaign Messages'=> site_url('campaign/list_messages/'.$data['campaign']->id));
     $data['breadcrumb_items'][]= array('Message'=>'');



     $data['page'] = $this->load->view('customer/messages/message_view', $data, true);

     $this->_load($data);

   }



 }
