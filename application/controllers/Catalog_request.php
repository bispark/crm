<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on July 11, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Catalog_request extends Base_Controller {
	 function __construct() {
		 parent::__construct();
		 check_non_engineer_logged_in();
		 $this->load->model('catalog_requests');
		 $this->load->model('settings');
		 $this->load->helper('stannp');
		 $this->load->helper('automated');
		 $this->load->helper('catalog');
	 }


	 function index() {
		 $data =get_page_data();
		 $data['selected_mi'] = 'catalog_request';

		 $data['cbx_value_key'] = 'catalog_request';

		 $data['hide_non_stannp_catalog_requests'] = $this->settings->get_value(Settings::CATALOG_REQUESTS_HIDE_NON_STANNP_REQUESTS);
     if(!$data['hide_non_stannp_catalog_requests']) {
       $data['hide_non_stannp_catalog_requests'] = VALUE_YES;
       $this->settings->set_value(Settings::CATALOG_REQUESTS_HIDE_NON_STANNP_REQUESTS, $data['hide_non_stannp_catalog_requests']);
     }




		 if ($this->input->server('REQUEST_METHOD') === 'POST') {
			 if($this->input->post("clear")) {
				 $this->session->set_userdata('catalog_request_search_text', "");
				 $this->session->set_userdata('catalog_request_date_from_dmy', "");
         $this->session->set_userdata('catalog_request_date_to_dmy', "");
			 }
			 else {
				 $search_text = $this->input->post("search_text");
				 $this->session->set_userdata('catalog_request_search_text', $search_text ? trim($search_text) : '');

				 $date_from_dmy = $this->input->post("date_from_dmy");
				 $this->session->set_userdata('catalog_request_date_from_dmy', $date_from_dmy);

				 $date_to_dmy = $this->input->post("date_to_dmy");
				 $this->session->set_userdata('catalog_request_date_to_dmy', $date_to_dmy);
			 }
			 if($this->input->post("delete_catalog_requests")) {
				  $selected_catalog_request_ids = get_selected_entity_ids($data['cbx_value_key']);
					if(empty($selected_catalog_request_ids)) {
 					 set_flash_message("Select catalogue requests.");
 				 }
				 else {
					 $this->catalog_requests->delete_bulk($selected_catalog_request_ids);
					 clear_selected_entity_ids($data['cbx_value_key']);
					 set_flash_message("Deleted catalogue requests: ".@implode(", ", $selected_catalog_request_ids));
				 }

				 redirect('catalog_request/index');
			 }

			 if($this->input->post("send_to_stannp")) {
				 $selected_catalog_request_ids = get_selected_entity_ids($data['cbx_value_key']);
				 if(empty($selected_catalog_request_ids)) {
					 set_flash_message("Select catalogue requests.");
					 redirect('catalog_request/index');
				 }

				 $errors = submit_catalog_requests($selected_catalog_request_ids, get_user_id());
				 //clear
				 clear_selected_entity_ids($data['cbx_value_key']);
				 if(!empty($errors)) {
					 set_flash_message(@implode("<br>", $errors));

				 }
				 redirect('catalog_request/index');
			 }

		 }



		 $data['sort_col'] = 'created';
		 $data['sort_order'] = 'desc';

		 $page = 1;

		 $uris = array( 'catalog_request', 'index', 'page');
		 $items_per_page = get_table_rows_per_page();

		 $get = $this->uri->uri_to_assoc(3);
		 if (isset ($get['page']) && !empty ($get['page'])) {
			 $page = $get['page'];
		 }

		 if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			 $this->session->set_userdata('catalog_request_sort_col', $get['sort_col']);
		 }
		 if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			 $this->session->set_userdata('catalog_request_sort_order', $get['sort_order']);
		 }


		 $sort_col = $this->session->userdata('catalog_request_sort_col');
		 $sort_order = $this->session->userdata('catalog_request_sort_order');

		 if ($sort_col) {
			 $data['sort_col'] = $sort_col;
		 }
		 if ($sort_order) {
			 $data['sort_order'] = $sort_order;
		 }

		 $data["search_text"] = $this->session->userdata('catalog_request_search_text');
		 $data["date_from_dmy"] = $this->session->userdata('catalog_request_date_from_dmy');
     $data["date_to_dmy"] = $this->session->userdata('catalog_request_date_to_dmy');

		 $offset = $page - 1;

		 $hide_non_stannp_catalog_requests = $this->settings->get_value(Settings::CATALOG_REQUESTS_HIDE_NON_STANNP_REQUESTS);

		 $status_ids=array();
		 $campaign_type_ids=array();
		 $criteria = $this->_get_criteria();



		 $data['records'] = $this->catalog_requests->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"], $status_ids,$campaign_type_ids, $criteria);

		 $ts_before_30_days = time() - (30 * $this->config->item('days_to_ts_factor'));
		 foreach ($data['records'] as $record) {
			 $record->catalogs_sent_during_last_30_days = "";
			 if($record->customer_id || $record->enquiry_id || $record->marketing_lead_id || $record->contact_id) {
				 $record->catalogs_sent_during_last_30_days = @implode(", ", $this->catalog_requests->get_catalog_request_template_names_sent_since_ts($record->customer_id, $record->enquiry_id, $record->marketing_lead_id, $record->contact_id, $ts_before_30_days));
			 }

		 }


		 $total_rows = $this->catalog_requests->count_records($data["search_text"], $status_ids,$campaign_type_ids, $criteria);

		 $pagination_link_db = site_url().implode('/', $uris) . "/";

		 $data['from_record'] = $offset*$items_per_page + 1;
		 $data['to_record'] = $data['from_record'] + count($data['records']) -1;


		 $data['current_page'] = $page;
		 $data['items_per_page'] = $items_per_page;
		 $data['total_rows'] = $total_rows;

		 $data['num_display_entries'] = 3;
		 $data['pagination_link_db'] = $pagination_link_db;

		 $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



		 $data['script_block'] = $this->load->view('catalog_request/script', array(), true);
		 $data['search_block'] = $this->load->view('catalog_request/search_block', $data, true);


		 $data['vendor_js_files'] = array(
       'bootstrap-5-multiselect/dist/js/bootstrap-multiselect.min',
     );
     $data['vendor_css_files'] = array(
       'bootstrap-5-multiselect/dist/css/bootstrap-multiselect.min'
     );

		 $data['page'] = $this->load->view('catalog_request/list_catalog_requests', $data, true);


		 $this->_load($data);
	 }

	 function export() {
		 check_admin();
		 $sort_col = $this->session->userdata('catalog_request_sort_col');
		 $sort_order = $this->session->userdata('catalog_request_sort_order');
		 $search_text = $this->session->userdata('catalog_request_search_text');

		 if(!$sort_col) {
			 $sort_col = 'created';
		 }

		 if(!$sort_order) {
			 $sort_order = 'desc';
		 }


		 $status_ids=array();
		 $campaign_type_ids=array();
		 $criteria =  $this->_get_criteria();

		 $records = $this->catalog_requests->list_records('', '', $sort_col, $sort_order, $search_text, $status_ids, $campaign_type_ids, $criteria);

		 if (empty ($records)) {
			 set_flash_message('No records found.');
			 redirect("catalog_request/index");
		 }


		 $col_names = array(
			 'Customer / Enquiry / Marketing Lead / Contact Id',	 	"Company",	"Contact",	"Address (1)",	"Address (2)",	"City", "State", "Country", "Postcode", "Template", "Agent", "Reason","Internal Reference","First Class","Caller ID", "Using Stannp", "Status","Submit Date", "Catalogues Sent During Last 30 Days"
		 );

		 $ts_before_30_days = time() - (30 * $this->config->item('days_to_ts_factor'));
		 $rows = array();
		 foreach ($records as $record) {

			 $row =  array();


			 $cemc_number = "";
			 if($record->customer_id) {
				 $cemc_number = $record->customer_id;
			 }
			 else if($record->enquiry_id) {
				 $cemc_number = get_enquiry_number_formatted($record->enquiry_id);
			 }
			 else if($record->marketing_lead_id) {
				 $cemc_number = get_marketing_lead_number_formatted($record->marketing_lead_id);
			 }
			 else if($record->contact_id) {
				 $cemc_number = get_contact_id_formatted($record->contact_id);
			 }


			 $row[] = $cemc_number;
			 $row[] = ucwords_null($record->company);
			 $row[] = $record->first_name ||  $record->last_name  ? ucwords_null($record->first_name." ", $record->last_name): '';
			 $row[] = $record->address1;
			 $row[] = $record->address1;
			 $row[] = ucwords_null($record->city);
			 $row[] = ucwords_null($record->state);
			 $row[] = ucwords_null($record->country);
			 $row[] = $record->postcode;
			 $row[] = $record->template_name;
			 $row[] =  ucwords_null($record->user_first_name." ", $record->user_last_name);
			 $row[]  =  $record->reason;
			 $row[]  =  $record->internal_reference;
			 $row[]  =  $record->is_first_class == VALUE_YES ? 'Yes' : 'No';
			 $row[]  =  $record->phone;
			 $row[] =  $record->use_stannp == VALUE_YES ? 'Yes' : 'No';

			 $status = catalog_request_status_label($record->status_id, false);
			 if($record->status_id == MESSAGE_STATUS_ERROR) {
				 $status .= $record->error;
			 }

			 $row[] =  $status;
			 $row[] = $record->sent_ts > 0 ? utc_to_london_formatted_dmyhi($record->sent_ts): '';
			 $row[] =  @implode(", ", $this->catalog_requests->get_catalog_request_template_names_sent_since_ts($record->customer_id, $record->enquiry_id, $record->marketing_lead_id, $record->contact_id, $ts_before_30_days));
			 $rows[] = $row;
		 }


		 $file_name = "catalogue-requests.csv";
		 export_records( $file_name, $col_names,$rows);
	 }

	 function _get_criteria() {
		 $criterias = array();
		 $hide_non_stannp_catalog_requests = $this->settings->get_value(Settings::CATALOG_REQUESTS_HIDE_NON_STANNP_REQUESTS);
		 $date_from_dmy = $this->session->userdata('catalog_request_date_from_dmy');
		 $date_to_dmy = $this->session->userdata('catalog_request_date_to_dmy');


		 if($hide_non_stannp_catalog_requests == VALUE_YES) {
			 $criterias[] = "catalog_requests.use_stannp  = ".VALUE_YES;
		 }

		 if($date_from_dmy) {
			 $criterias[] = " ( FROM_UNIXTIME(catalog_requests.sent_ts, '%Y-%m-%d') >= '$date_from_dmy') ";
		 }
		 if($date_to_dmy) {
			 $criterias[] = " ( FROM_UNIXTIME(catalog_requests.sent_ts, '%Y-%m-%d') <= '$date_to_dmy') ";
		 }

//var_dump(implode(" AND ", $criterias));
//exit();
		 return @implode(" AND ", $criterias);
	 }




 }
/* End of file Catalog_request.php */
