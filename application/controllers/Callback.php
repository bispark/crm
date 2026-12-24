<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on July 28, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Callback extends Base_Controller {


	 function __construct()
	 {
		 parent::__construct();
		 check_non_engineer_logged_in();
		 $this->load->model('notes');
		 $this->load->model('orders');
		 $this->load->model('enquiry_notes');
		 $this->load->model('call_logs');
		 $this->load->helper('call_plus');


	 }
	 function index() {
		 return $this->customer_notes();
	 }


	 function customer_notes() {

		 $data =get_page_data();
		 $data['selected_mi'] = 'callback';

		 $data['tab_type'] = "CUSTOMER_NOTES";

		 $data['sort_col'] = 'created';
		 $data['sort_order'] = 'desc';

		 $data['callback_required_setting_key'] = 'customer_notes_callback_required';
		 $data['callback_completed_setting_key'] = 'customer_notes_callback_completed';

		 $page = 1;

		 $uris = array( 'callback', 'customer_notes', 'page');
		 $items_per_page = get_table_rows_per_page();

		 $get = $this->uri->uri_to_assoc(3);
		 if (isset ($get['page']) && !empty ($get['page'])) {
			 $page = $get['page'];
		 }

		 if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			 $this->session->set_userdata('callback_customer_sort_col', $get['sort_col']);
		 }
		 if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			 $this->session->set_userdata('callback_customer_sort_order', $get['sort_order']);
		 }


		 $sort_col = $this->session->userdata('callback_customer_sort_col');
		 $sort_order = $this->session->userdata('callback_customer_sort_order');

		 if ($sort_col) {
			 $data['sort_col'] = $sort_col;
		 }
		 if ($sort_order) {
			 $data['sort_order'] = $sort_order;
		 }

		 $data['show_callback_required'] = $this->session->userdata($data['callback_required_setting_key']);
		 $data['show_callback_completed'] = $this->session->userdata($data['callback_completed_setting_key']);

		 if(!$data['show_callback_required'] && !$data['show_callback_completed']) {
			 $data['show_callback_required'] = VALUE_YES;
			 $this->session->set_userdata($data['callback_required_setting_key'], $data['show_callback_required']);
		 }

		 $ret = $this->_get_callback_required($data);

		 $callback_required = $ret[0];
		 $callback_completed = $ret[1];


		 $offset = $page - 1;

		 $customer_id = "";
		 $criteria = "notes.text not like '%Reg Followup: No action required%'";

		 if($callback_completed)  {
			 $criteria = "($criteria) AND (callback_completed = $callback_completed)";
		 }


	   $data['records'] = $this->notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$callback_required, $customer_id, $criteria);

		 foreach ($data['records'] as $record) {
			 /*$record->last_call_ts = 0;
			 $o = $this->notes->get_latest_call_ts($record->customer_id);
			 if($o) {
         $record->last_call_ts = max($o->max_welcome_call_ts, $o->max_lapsed_call_ts,$o->max_marketing_call_ts,$o->max_cloudtalk_call_ts);

       }*/

			 $record->last_call_ts = 0;
			 $created = $this->call_logs->get_latest_call_created($record->customer_phone, $record->customer_phone2);
			 if($created) {
         $record->last_call_ts = strtotime_utc($created);
       }


			 $record->note_ts = strtotime_utc($record->created);
			 $record->open_order_ids = $this->orders->list_open_order_ids($record->customer_id);

			 $record->call_plus_form_call_uuid = get_submitted_form_call_uuid_by_note_id($record->id);

		 }


	   $total_rows = $this->notes->count_records($callback_required, $customer_id, $criteria);


		 $pagination_link_db = site_url().implode('/', $uris) . "/";

		 $data['from_record'] = $offset*$items_per_page + 1;
		 $data['to_record'] = $data['from_record'] + count($data['records']) -1;


		 $data['current_page'] = $page;
		 $data['items_per_page'] = $items_per_page;
		 $data['total_rows'] = $total_rows;

		 $data['num_display_entries'] = 3;
		 $data['pagination_link_db'] = $pagination_link_db;





		 $data['pagination_block'] = $this->load->view('pagination_block', $data, true);


		 $script_blocks = array();

		 $script_blocks[] = $this->load->view('customer/notes/script_notes', array(), true);
		 $script_blocks[] = $this->load->view('callback/script', $data, true);
		 $data['script_block'] = @implode("\n", $script_blocks);

		 $data['customer_enquiry_tab'] = $this->load->view('callback/customer_enquiry_tab', $data, true);
		 $data['header_block'] = $this->load->view('callback/header_block', $data, true);
		 $data['page'] = $this->load->view('callback/list_customer_notes', $data, true);


		 $this->_load($data);

	 }

	 function enquiry_notes() {

		 $data =get_page_data();
		 $data['selected_mi'] = 'callback';

		 $data['tab_type'] = "ENQUIRY_NOTES";

		 $data['sort_col'] = 'created';
		 $data['sort_order'] = 'desc';

		 $data['callback_required_setting_key'] = 'enquiry_notes_callback_required';
		 $data['callback_completed_setting_key'] = 'enquiry_notes_callback_completed';

		 $page = 1;

		 $uris = array( 'callback', 'enquiry_notes', 'page');
		 $items_per_page = get_table_rows_per_page();

		 $get = $this->uri->uri_to_assoc(3);
		 if (isset ($get['page']) && !empty ($get['page'])) {
			 $page = $get['page'];
		 }

		 if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			 $this->session->set_userdata('callback_enquiry_sort_col', $get['sort_col']);
		 }
		 if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			 $this->session->set_userdata('callback_enquiry_sort_order', $get['sort_order']);
		 }


		 $sort_col = $this->session->userdata('callback_enquiry_sort_col');
		 $sort_order = $this->session->userdata('callback_enquiry_sort_order');

		 if ($sort_col) {
			 $data['sort_col'] = $sort_col;
		 }
		 if ($sort_order) {
			 $data['sort_order'] = $sort_order;
		 }

		 $data['show_callback_required'] = $this->session->userdata($data['callback_required_setting_key']);
		 $data['show_callback_completed'] = $this->session->userdata($data['callback_completed_setting_key']);



		 if(!$data['show_callback_required'] && !$data['show_callback_completed']) {
			 $data['show_callback_required'] = VALUE_YES;
			 $this->session->set_userdata($data['callback_required_setting_key'], $data['show_callback_required']);
		 }

		 $ret = $this->_get_callback_required($data);
		 $callback_required = $ret[0];
		 $callback_completed = $ret[1];


		 $offset = $page - 1;

		 $enquiry_id="";
		 $criteria = "";

		 if($callback_completed)  {
			 $criteria = " callback_completed = $callback_completed";
		 }


	   $data['records'] = $this->enquiry_notes->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$callback_required, $enquiry_id, $criteria);

		 foreach ($data['records'] as $record) {
			 $record->last_call_ts = 0;
			 $created = $this->call_logs->get_latest_call_created($record->enquiry_phone);
			 if($created) {
         $record->last_call_ts = strtotime_utc($created);
       }

			 $record->note_ts = strtotime_utc($record->created);
			 $record->open_order_ids = $record->enquiry_customer_id?  $this->orders->list_open_order_ids($record->enquiry_customer_id): array();
		 }


	   $total_rows = $this->enquiry_notes->count_records($callback_required, $enquiry_id, $criteria);


		 $pagination_link_db = site_url().implode('/', $uris) . "/";

		 $data['from_record'] = $offset*$items_per_page + 1;
		 $data['to_record'] = $data['from_record'] + count($data['records']) -1;


		 $data['current_page'] = $page;
		 $data['items_per_page'] = $items_per_page;
		 $data['total_rows'] = $total_rows;

		 $data['num_display_entries'] = 3;
		 $data['pagination_link_db'] = $pagination_link_db;





		 $data['pagination_block'] = $this->load->view('pagination_block', $data, true);





		 $script_blocks = array();

		 $script_blocks[] = $this->load->view('enquiry/notes/script_notes', array(), true);
		 $script_blocks[] = $this->load->view('callback/script', $data, true);
		 $data['script_block'] = @implode("\n", $script_blocks);

		 $data['customer_enquiry_tab'] = $this->load->view('callback/customer_enquiry_tab', $data, true);
		 $data['header_block'] = $this->load->view('callback/header_block', $data, true);
		 $data['page'] = $this->load->view('callback/list_enquiry_notes', $data, true);


		 $this->_load($data);

	 }

 function _get_callback_required($data) {
	 $callback_required = "";
	 $callback_completed = "";
	 if($data['show_callback_required'] == VALUE_YES && $data['show_callback_completed'] == VALUE_YES) {
		 $callback_required = VALUE_YES;
		 $callback_completed = VALUE_YES;
	 }
	 else if($data['show_callback_required'] == VALUE_YES) {
			$callback_required = VALUE_YES;
			$callback_completed = VALUE_NO;
	 }
	 else if($data['show_callback_completed'] == VALUE_YES) {
			$callback_required = VALUE_NO;
			$callback_completed = VALUE_YES;
	 }
	 return array($callback_required, $callback_completed);
 }


 }
/* End of file Callback.php */
