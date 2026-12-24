<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Contact extends Base_Controller {


	 function __construct()
	 {
		 parent::__construct();
		 check_non_engineer_logged_in();
		 $this->load->model('contacts');


	 }


	 function index() {

		 $data =get_page_data();
		 $data['selected_mi'] = 'contact';

		 $data['sort_col'] = 'created';
		 $data['sort_order'] = 'desc';

		 $page = 1;

		 $uris = array( 'contact', 'index', 'page');
		 $items_per_page = get_table_rows_per_page();

		 $get = $this->uri->uri_to_assoc(3);
		 if (isset ($get['page']) && !empty ($get['page'])) {
			 $page = $get['page'];
		 }

		 if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			 $this->session->set_userdata('contact_sort_col', $get['sort_col']);
		 }
		 if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			 $this->session->set_userdata('contact_sort_order', $get['sort_order']);
		 }


		 $sort_col = $this->session->userdata('contact_sort_col');
		 $sort_order = $this->session->userdata('contact_sort_order');

		 if ($sort_col) {
			 $data['sort_col'] = $sort_col;
		 }
		 if ($sort_order) {
			 $data['sort_order'] = $sort_order;
		 }


		 $offset = $page - 1;

		 $data['records'] = $this->contacts->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);




		 $total_rows = $this->contacts->count_records();

		 $pagination_link_db = site_url().implode('/', $uris) . "/";

		 $data['from_record'] = $offset*$items_per_page + 1;
		 $data['to_record'] = $data['from_record'] + count($data['records']) -1;


		 $data['current_page'] = $page;
		 $data['items_per_page'] = $items_per_page;
		 $data['total_rows'] = $total_rows;

		 $data['num_display_entries'] = 3;
		 $data['pagination_link_db'] = $pagination_link_db;





		 $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



		 $data['script_block_1'] = $this->load->view('contact/script', array(), true);
		 $data['script_block_2'] = $this->load->view('catalog_request/script', array(), true);

		 $data['script_block'] = $data['script_block_1']. " ".$data['script_block_2'];

		 $data['page'] = $this->load->view('contact/list_contacts', $data, true);


		 $this->_load($data);

	 }


	 function list_short_messages($contact_id="" , $sm_status_filter = 'any', $message_type_id=MESSAGE_TYPE_MMS) {
		 $this->load->model('short_messages');
		 $this->load->model('message_templates');
		 $this->load->helper('template');
		 $data =get_page_data();
		 $data['selected_mi'] = 'contact';
		 $data['contact'] =  $contact_id ? $this->contacts->get_by_pk($contact_id) : null;
		 if(is_null($data['contact'])) {
			 set_flash_message('Invalid contact dataset.');
			 redirect('contact/index');
		 }



		 $data['sort_col'] = 'created';
		 $data['sort_order'] = 'desc';

		 $data['contact_id'] = $contact_id;
		 if($sm_status_filter == 'any') {
			 $sm_status_filter = MESSAGE_STATUS_RECEIVED;
		 }
		 $data['compose_to_phone'] = $data['contact']->phone;

		 if ($message_type_id) {
			 $this->session->set_userdata('short_message_message_type_id', $message_type_id);
		 }
		 $data['message_type_id'] = $this->session->userdata('short_message_message_type_id');
		 if(!$data['message_type_id']) {
			 $data['message_type_id'] = MESSAGE_TYPE_MMS;
		 }



		 $page = 1;

		 $uris = array( 'contact', 'list_short_messages', $contact_id,'any', $data['message_type_id'], 'page');

		 $data['method_url'] = 'contact/list_short_messages/'.$contact_id;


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
		 $enquiry_id= "";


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
		 $data['page'] = $this->load->view('contact/short_messages/list_short_messages', $data, true);
		 $this->_load($data);

	 }





 }
/* End of file Contact.php */
