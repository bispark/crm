<?php
/*
* Created on January 24, 2024
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Enquiry extends Base_Controller {

  function __construct()
  {
    parent::__construct();
    check_non_engineer_logged_in();
    $this->load->model('enquiries');

  }

  public function index() {
    $data =get_page_data();
    $data['selected_mi'] = 'enquiry';



    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('enquiry_search_text', "");
      }
      else {
        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('enquiry_search_text', $search_text? trim($search_text): '');
      }

    }

    $show_enquiry_id = $this->session->userdata('enquiry_list_this_id');
    if($show_enquiry_id) { //clear
      $this->session->set_userdata('enquiry_list_this_id', "");
    }


    $selected_completion_status_filter = $this->session->userdata(Enquiries::SELECTED_COMPLETION_STATUS_FILTER_KEY);
    if(!$selected_completion_status_filter) {

      $selected_completion_status_filter = Enquiries:: FILTER_ALL;
      if(!get_is_admin()) {
      //  $selected_completion_status_filter = Enquiries:: FILTER_NOT_COMPLETED;
      }

      $this->session->set_userdata(Enquiries::SELECTED_COMPLETION_STATUS_FILTER_KEY, $selected_completion_status_filter);
    }

    if($show_enquiry_id) {
      $selected_completion_status_filter = Enquiries:: FILTER_ALL;
    }

    $data['selected_completion_status_filter'] = $selected_completion_status_filter;



    $data["search_text"] = $this->session->userdata('enquiry_search_text');


    $data['sort_col'] = 'created';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('enquiry',  'index', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(3);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }


    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('enquiry_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('enquiry_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('enquiry_sort_col');
    $sort_order = $this->session->userdata('enquiry_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;

    $criteria = "";
    if($show_enquiry_id) {
      $criteria = "enquiries.id = '$show_enquiry_id'";
    }
    $cols = array();

    $data["records"] = $this->enquiries->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],  $data["search_text"], $cols,$criteria,  $data['selected_completion_status_filter']);


    $data['total_rows']= $this->enquiries->count_records( $data["search_text"],$criteria, $data['selected_completion_status_filter']);
    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['script_block'] = $this->load->view('enquiry/script', array(), true);
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

    $data['search_block'] = $this->load->view('enquiry/search_block', $data, true);
    $data['page'] = $this->load->view('enquiry/list_enquiries', $data, true);
    $this->_load($data);
  }
  function search() {
    $this->session->set_userdata('enquiry_search_text', $this->session->userdata('global_search_text'));
    $this->index();
  }

  function list_id($id="") {
    $this->session->set_userdata('enquiry_list_this_id', $id);
    $this->index();
  }

  function notes($enquiry_id="") {
    $this->load->model('enquiry_notes');
    $data =get_page_data();
    $data['selected_mi'] = 'enquiry';
    $data['enquiry'] =  $enquiry_id ? $this->enquiries->get_by_pk($enquiry_id) : null;
    if(is_null($data['enquiry'])) {
      set_flash_message('Invalid enquiry dataset.');
      redirect('enquiry/index');
    }


    $data['sort_col'] = 'modified';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array( 'enquiry', 'notes',  $enquiry_id,  'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('enquiry_notes_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('enquiry_notes_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('enquiry_notes_sort_col');
    $sort_order = $this->session->userdata('enquiry_notes_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;

    $callback_required = "";

    $data['records'] = $this->enquiry_notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$callback_required,$enquiry_id);



    $data['total_rows'] = $this->enquiry_notes->count_records($callback_required, $enquiry_id);


    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;


    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['script_block'] = $this->load->view('enquiry/notes/script_notes', array(), true);
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['page'] = $this->load->view('enquiry/notes/list_notes', $data, true);
    $this->_load($data);
  }

  function list_messages($enquiry_id="") {
    $this->load->model('campaign_messages');
    $data =get_page_data();
    $data['selected_mi'] = 'enquiry';
    $data['enquiry'] =  $enquiry_id ? $this->enquiries->get_by_pk($enquiry_id) : null;
    if(is_null($data['enquiry'])) {
      set_flash_message('Invalid enquiry dataset.');
      redirect('enquiry/index');
    }


    $data['sort_col'] = 'modified';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array( 'enquiry', 'list_messages',  $enquiry_id,  'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('enquiry_messages_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('enquiry_messages_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('enquiry_messages_sort_col');
    $sort_order = $this->session->userdata('enquiry_messages_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $offset = $page - 1;

    $campaign_id ="";
    $status_ids=array();
    $campaign_type_ids = array();
    $customer_id ="";


    $data['records'] = $this->campaign_messages->list_records($offset*$items_per_page, $items_per_page, array($data['sort_col']), $data['sort_order'],$campaign_id,$status_ids, $campaign_type_ids, $customer_id, $enquiry_id);



    $data['total_rows'] = $this->campaign_messages->count_records( $campaign_id, $status_ids, $campaign_type_ids, $customer_id, $enquiry_id);


    $pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['current_page'] = $page;
    $data['items_per_page'] = $items_per_page;


    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['script_block'] = $this->load->view('customer/messages/script_messages', array(), true);
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
    $data['page'] = $this->load->view('enquiry/messages/list_messages', $data, true);
    $this->_load($data);
  }
  function view_message($message_id) {
    $this->load->model('campaigns');
    $this->load->model('campaign_messages');
    $this->load->model('enquiry_messages');
    $this->load->helper('campaign');

    $data =get_page_data();
    $data['selected_mi'] = 'campaign';


    $data["message"] = $this->campaign_messages->get_by_pk($message_id);
    if(!$data["message"]) {
      set_flash_message("Invalid message id, error while retrieving message");
      redirect('enquiry/list_messages');
    }
    $data['campaign'] = $this->campaigns->get_by_pk($data["message"]->campaign_id);


    $data["message"]->content = remove_campaign_tracker($data["message"]->id, $data["message"]->content);

    $data['schedule'] = "";
    if($data["campaign"]->schedule_date &&  $data["message"]->status_id == MESSAGE_STATUS_PENDING) {
      $data['schedule'] =   get_scheduled_date_time_formatted( $data['campaign']->schedule_date, $data['campaign']->schedule_hour);
    }
    $enquiry_id = $this->enquiry_messages->get_enquiry_id_by_message_id($message_id);
    $data['breadcrumb_items'] = array();

    $data['breadcrumb_items'][]= array('Enquiries'=>site_url('enquiry'));
    $data['breadcrumb_items'][]= array('Enquiry Messages'=> site_url('enquiry/list_messages/'.$enquiry_id));
    $data['breadcrumb_items'][]= array('Message'=>'');



    $data['page'] = $this->load->view('customer/messages/message_view', $data, true);

    $this->_load($data);

  }


  function list_short_messages($enquiry_id="" , $sm_status_filter = 'any', $message_type_id=MESSAGE_TYPE_MMS) {
    $this->load->model('short_messages');
    $this->load->model('message_templates');
    $this->load->helper('template');
    $data =get_page_data();
    $data['selected_mi'] = 'enquiry';
    $data['enquiry'] =  $enquiry_id ? $this->enquiries->get_by_pk($enquiry_id) : null;
    if(is_null($data['enquiry'])) {
      set_flash_message('Invalid enquiry dataset.');
      redirect('enquiry/index');
    }



    $data['sort_col'] = 'created';
    $data['sort_order'] = 'desc';

    $data['enquiry_id'] = $enquiry_id;
    if($sm_status_filter == 'any') {
      $sm_status_filter = MESSAGE_STATUS_RECEIVED;
    }
    $data['compose_to_phone'] = $this->enquiries->get_phone($enquiry_id);

    if ($message_type_id) {
      $this->session->set_userdata('short_message_message_type_id', $message_type_id);
    }
    $data['message_type_id'] = $this->session->userdata('short_message_message_type_id');
    if(!$data['message_type_id']) {
      $data['message_type_id'] = MESSAGE_TYPE_MMS;
    }



      $page = 1;

      $uris = array( 'enquiry', 'list_short_messages', $enquiry_id,'any', $data['message_type_id'], 'page');

      $data['method_url'] = 'enquiry/list_short_messages/'.$enquiry_id;


      $items_per_page = get_table_rows_per_page();

      $get = $this->uri->uri_to_assoc(6);
      if (isset ($get['page']) && !empty ($get['page'])) {
        $page = $get['page'];
      }

      if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

        $this->session->set_userdata('short_message_sort_col', $get['sort_col']);
      }
      if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

        $this->session->set_userdata('short_message_sort_order', $get['sort_order']);
      }



      if($sm_status_filter) {
        $this->session->set_userdata('short_message_sm_filter', $sm_status_filter);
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
      $contact_id= "";


      $data['records'] =  $this->short_messages->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data['message_type_id'], $short_campaign_id="", $status_ids,  $campaign_type_ids, $customer_id, $enquiry_id, $contact_id);



      $data['total_rows'] =  $this->short_messages->count_records($data['message_type_id'], $short_campaign_id,  $status_ids, $campaign_type_ids,   $customer_id, $enquiry_id, $contact_id);


      $pagination_link_db = site_url().implode('/', $uris) . "/";

      $data['from_record'] = $offset*$items_per_page + 1;
      $data['to_record'] = $data['from_record'] + count($data['records']) -1;

      $data['current_page'] = $page;

      $data['items_per_page'] = $items_per_page;


      $data['num_display_entries'] = 3;
      $data['pagination_link_db'] = $pagination_link_db;


      $data['category_template_assoc'] = get_category_template_assoc(MESSAGE_TYPE_MMS);
      $data['pagination_block'] = $this->load->view('pagination_block', $data, true);
      $data['script_block'] = $this->load->view('short_message/shared/script', array(), true);

      $data['margin_top'] = 'mt-4';

      $data['template_selection_block'] = $this->load->view('short_message/shared/template_selection_block', $data, true);

      $data['message_box_menu'] = $this->load->view('short_message/shared/flat_message_box_menu', $data, true);
      $data['table_block'] = $this->load->view('short_message/shared/table_block', $data, true);
      $data['page'] = $this->load->view('enquiry/short_messages/list_short_messages', $data, true);
      $this->_load($data);

  }

  function export () {
    check_admin();

    $sort_col = $this->session->userdata('enquiry_sort_col');
    if(!$sort_col) {
      $sort_col = 'api_ts';
    }
    $sort_order = $this->session->userdata('enquiry_sort_order');

    if(!$sort_order) {
      $sort_order = 'desc';
    }

    $search_text = $this->session->userdata('enquiry_search_text');



    $completion_status_filter =   $this->session->userdata(Enquiries::SELECTED_COMPLETION_STATUS_FILTER_KEY);

    $criteria = "";
    $cols = array();
    $records = $this->enquiries->list_records('', '', $sort_col, $sort_order,  $search_text, $cols, $criteria, $completion_status_filter);

    if (empty ($records)) {
      set_flash_message('No records found.');
      redirect("enquiry/index");
    }


    $col_names = array(
    "Enquiry Number",	 "Enquiry Date",	"Company",	"Contact",	"Linkedin",	"Job Title",	"Email",	"Phone",	"Address",	"Country",	"Postcode","Industry", "Interest", "Registration Number", "Message", "Customer Number", "Completed", "CVE Agent", "Agent Action"
    );
    $rows = array();
    foreach ($records as $enquiry) {
      $row =  array();
      $row[] = get_enquiry_number_formatted($enquiry->id);
      $row[] = $enquiry->api_ts ? utc_to_london_formatted_dmyhi($enquiry->api_ts): utc_to_london_formatted_dmyhi(strtotime($enquiry->created));

      $row[] = ucwords_null($enquiry->company);


      $row[] = $enquiry->contact_name ? ucwords_null($enquiry->contact_name ) : '';

      $row[] = has_linkedin_profile_to_label($enquiry->has_linkedin_profile);

      $row[] = ucwords_null($enquiry->job_title);
      $row[] = $enquiry->email;
      $row[] = $enquiry->phone;
      $row[] = $enquiry->address;

      $row[] = ucwords_null($enquiry->country);
      $row[] = $enquiry->postcode;
      $row[] = $enquiry->industry;
      $row[] = $enquiry->interest;
      $row[] = $enquiry->vrm;
      $row[] = $enquiry->message;
      $row[] = $enquiry->customer_id ? $enquiry->customer_id : '';
      $row[] = $enquiry->is_completed == VALUE_YES ? 'Yes' : 'No';
      $row[] = $enquiry->agent_name;
      $row[] = $enquiry->agent_action;
      $rows[] = $row;
    }


    $names = array("enquiries");


    $file_name = @implode("-", $names).".csv";
    export_records( $file_name, $col_names,$rows);

  }

}
