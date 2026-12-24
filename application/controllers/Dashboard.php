<?php
/*
* Created on May 27, 2023
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');

class Dashboard extends Base_Controller {

  function __construct() {

    parent::__construct();
    check_non_engineer_logged_in();


  }


  public function index($crm_user_id=""){
    $this->load->model('users');
    $this->load->model('customers');
    $this->load->model('notes');
    $this->load->model('orders');
    $this->load->model('call_logs');
    $this->load->model('enquiries');
    $this->load->model('tasks');
    $this->load->model('parts');

    if($crm_user_id && !get_is_admin() && !get_is_manager()) {
      if(get_user_id() != $crm_user_id) {
        $crm_user_id = "";
      }
    }


    $data =get_page_data();
    $data['selected_mi'] = 'dashboard';

    $data['is_popup_view'] = false;
    $data['page_title'] = 'Dashboard';
    $data['allow_edit'] = true;

    $data['show_nav_search_bar'] = true;
    if($crm_user_id && get_user_id() != $crm_user_id) { //viewing others dashboard
      $data['show_nav_search_bar'] = false;
      $data['show_nav'] = false;
      $user = $this->users->get_by_pk($crm_user_id);
      if($user) {
          $data['page_title'] = 'Dashboard ~ '.ucwords_null($user->first_name. " ".$user->last_name);
      }
      $data['allow_edit'] = false;
      $data['is_popup_view'] = true;
    }

    //Call_logs
    $now_ts = time();
    $w_span = 7;
    /*$week_day = date('w', $now_ts);
    if($week_day == 0) { //Sunday
    $w_span = 7;
    }
    if($week_day == 1) { //Monday
    $w_span = 8;
    }*/
    $from_ts =  time() - $w_span * 24 * 60 *60;
    $to_ts = "";
    $user_id = $crm_user_id ? $crm_user_id : get_user_id();
    $call_logs_limit = '';
    $exclude_deleted = true;
    $call_id ="";
    $data['call_logs'] = $this->call_logs->list_records(0, $call_logs_limit,  'created', 'desc', "", $user_id, $call_id, $from_ts, $to_ts, $exclude_deleted);
    $data['call_logs_count'] = $this->call_logs->count_records("", $user_id,$call_id, $from_ts,$to_ts, $exclude_deleted);



    $limit = '';
    $status_ids = array(Tasks::PENDING, Tasks::INPROGRESS);
    $data['user_tasks'] = $this->tasks->list_records( 0, $limit,  'created',  'desc', $user_id,  $status_ids);
    $data['user_tasks_count'] = $this->tasks->count_records( $user_id,  $status_ids);



    $assoc = get_user_notes ( $limit, $user_id);


    $data['user_notes_list'] = $assoc['notes'];
  	$data['all_notes_count'] =  $assoc['all_notes_count'];



    $completion_status_filter = Enquiries::FILTER_NOT_COMPLETED;
    $search_text= "";
    $cols= array();
    $criteria= "user_id = '".$user_id."'";
    $data['incomplete_enquiries'] = $this->enquiries->list_records(0,  $limit, 'api_ts', 'desc', $search_text, $cols, $criteria, $completion_status_filter);
    $data['incomplete_enquiries_count'] = $this->enquiries->count_records($search_text,  $criteria, $completion_status_filter);

    //"New Accounts - Incomplete". I would like a line entry for the User who created the account if any of the following fields are blank,
    //Contact Name, Address, Postcode, Email, Phone, Customer Type, Grade, Lead. Once the fields have been completed then they disappear.

    $search_text="";
    $from_ts = "";
    $to_ts= "";
    $cols = array();
    $skip_excludes = true;
  //  $criteria = " (created_user_id = ".get_user_id()." ) AND (first_name = '' OR email = '' OR  phone = '' OR billing_address1 = '' OR  billing_city = '' OR billing_zip = ''  OR customer_type = '' OR account_type = '' OR lead = '') ";

    $criteria = " (created_user_id = ".$user_id." ) AND (first_name = '' OR email = '' OR  phone = ''  OR customer_type = '' OR account_type = '' OR lead = '') ";
// $criteria = "";
    $data['incomplete_customers'] = $this->customers->list_records(0,  $limit, 'created',  'desc', $search_text, $from_ts, $to_ts, $cols, $criteria, $skip_excludes );
    $data['incomplete_customers_count'] = $this->customers->count_records($search_text, $from_ts, $to_ts, $criteria, $skip_excludes);


    $data['uk_collections'] = $this->orders->count_by_status_id(array($this->config->item('uk_collection_id')));
    $data['international_collections'] = $this->orders->count_by_status_id(array($this->config->item('international_collection_id')));
    $data['awaiting_order_number'] = $this->orders->count_by_status_id(array($this->config->item('awaiting_order_number_id')));
    $data['awaiting_payment'] = $this->orders->count_by_status_id(array($this->config->item('awaiting_payment_id')));
    $data['sales_processing'] = $this->orders->count_by_status_id($this->config->item('sales_processing_ids'));

    $limit = 10;
    $data['master_parts'] = $this->parts->list_master_parts(0,  $limit, 'part_number',  'asc');
    $data['master_parts_count'] = $this->parts->count_master_parts();
    $data['has_more_master_parts'] = $data['master_parts_count'] > $limit;

    $script_blocks = array();

  //  $script_blocks[] = $this->load->view('dashboard/script', array(), true);
    $script_blocks[] = $this->load->view('dashboard/notes/script', array(), true);
    $script_blocks[] = $this->load->view('customer/notes/script_notes', array(), true);
    $script_blocks[] = $this->load->view('enquiry/script', array(), true);
    $script_blocks[] = $this->load->view('enquiry/notes/script_notes', array(), true);
    $script_blocks[] = $this->load->view('vq_lead/notes/script_notes', array(), true);
    $script_blocks[] = $this->load->view('marketing_lead/notes/script_notes', array(), true);
    $script_blocks[] = $this->load->view('task/script', array(), true);

    $data['script_block'] = @implode("\n", $script_blocks);

    $data['collection_block'] = $this->load->view('dashboard/collection_block', $data, true);

    $data['call_logs_block'] =  $this->load->view('dashboard/call_logs_block', $data, true);
    $data['incomplete_accounts_block'] =  $this->load->view('dashboard/incomplete_accounts_block', $data, true);
    $data['incomplete_enquiries_block'] =  $this->load->view('dashboard/incomplete_enquiries_block', $data, true);
    $data['user_notes_block'] =  $this->load->view('dashboard/notes/user_notes_block', $data, true);
    $data['user_tasks_block'] =  $this->load->view('dashboard/user_tasks_block', $data, true);
    $data['master_parts_block'] =  $this->load->view('dashboard/master_parts_block', $data, true);

    $data['page'] = $this->load->view('dashboard/dashboard', $data, true);
    $this->_load($data);
    }
}
