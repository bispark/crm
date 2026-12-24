<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on January 09, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_core_request extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_non_engineer_logged_in(true);
		 $this->load->library('form_validation');
		 $this->load->library('user_validation');
		 $this->load->library('auth_util');
		 $this->load->model('orders');
		 $this->load->model('core_requests');
		 $this->load->model('supplier_requests');
		 $this->load->model('suppliers');


		 $error_delimiters = get_error_delimiters();
		 $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		 //do not change this, object pointed to  form_obj is used by form_error helper!
		 $this->form_validation = $this->user_validation;

	 }


	 function edit($status_id, $customer_id="", $id = '') {
		 $data = get_page_data();
		 $data['customer_id'] = $customer_id;
		 $data['customer'] = $customer_id ?  $this->customers->get_by_pk($customer_id) : null;
		 /*if(is_null($data['customer'] )) {
			 respond_error("Invalid customer identifier, no dataset found.");
		 }*/


		 $data['core_request'] = $id ?  $this->core_requests->get_by_pk($id) : null;

		 $data['order_ids'] = $this->orders->list_open_order_ids($customer_id);


		 $data['edit_action'] = $data['core_request'] ?  true : false;




		 $this->form_validation->set_rules('job_number', 'job number', $this->config->item('core_request_job_number_rules'));
		 $this->form_validation->set_rules('quantity', 'quantity', $this->config->item('core_request_quantity_rules'));
		 $this->form_validation->set_rules('part_number', 'part number', $this->config->item('core_request_part_number_rules'));
		 $this->form_validation->set_rules('note', 'note', $this->config->item('core_request_note_rules'));
		 $this->form_validation->set_rules('part_description', 'part description', $this->config->item('core_request_part_description_rules'));

		 $this->form_validation->set_rules('selected_supplier_ids', 'suppliers', 'trim|required');

		 //respond_error($this->input->post('selected_supplier_ids'));

		 try {
			 if ($this->form_validation->run()) { // validation ok

				 $values_cr = array ();
				 $values_cr['user_id'] = get_user_id();

				 $values_cr['job_number'] = $this->input->post('job_number');
				 $values_cr['customer_id'] = $this->orders->get_customer_id($values_cr['job_number']);
				 if(!$values_cr['customer_id']) {
					 respond_error("Invalid customer identifier, no dataset found.");
				 }
				 $values_cr['part_description'] = $this->input->post('part_description', false);
				 $values_cr['part_number'] = $this->input->post('part_number');
				 $values_cr['note'] = $this->input->post('note', false);
				 $values_cr['quantity'] = $this->input->post('quantity');

				 $order = $this->orders->get_by_pk($values_cr['job_number']);
				 $values_cr['make'] = $order->make;
				 $values_cr['model'] = $order->model;
				 $values_cr['chassis_number'] = $order->chassis_number;
				 $values_cr['from_name'] = ucwords_null(get_first_name(). " ".get_last_name());
				 $values_cr['from_email'] = get_email();
				 $values_cr['subject'] = "CV Electronics Enquiry — {$values_cr['job_number']}";

				 //future
				 /*
				 $values_cr['reply_to_name'] = $this->config->item('core_request_reply_name');
				 $values_cr['reply_to_email'] = $this->config->item('core_request_reply_email');
				 */

				 $values_cr['reply_to_name'] = $values_cr['from_name'];
				 $values_cr['reply_to_email'] = $values_cr['from_email'];



				 $core_request_id = $id;
				 if (!$data['edit_action']) {

					 $ret = $this->core_requests->create($values_cr);


					 if(!$ret) {
						 throw new Exception ("Error while creating core request");
					 }
					 $core_request_id  = $ret;

					 $data['message'] = 'Core request created successfully.';
				 }
				 else {

					 $this->core_requests->update($core_request_id, $values_cr);
					 $data['message'] = 'Core request updated successfully.';
				 }


				 $upload_errors = $this->_do_upload($core_request_id);
				 if(!empty($upload_errors)) {
					 $data['message'] =  " <br/>Attachment upload errors: ". implode("<br/>", $upload_errors);
					 $this->core_requests->delete($core_request_id);
					 throw new Exception ($data['message']);
				 }



				 //update suppliers to be sent
				 //$supplier_ids_str = $this->input->post('selected_supplier_ids');
				 $supplier_ids = $this->_get_selected_supplier_ids();
				 foreach ($supplier_ids as $supplier_id) {
					 $supplier = $this->suppliers->get_by_pk($supplier_id);
					 if(!$supplier) {
						 continue;
					 }
					 $values = array ();
					 $values['supplier_id'] = $supplier_id;
					 $values['core_request_id'] = $core_request_id;
					 $values['status_id'] = $status_id;
					 $values['content'] = $this->load->view('customer/core_requests/mail_template',
					 array_merge($values_cr,
					 array(
						 'supplier_name'=>$supplier->first_name,
						 'avatar' => '<img width="96px" src="'.get_profile_image_url(get_user_id()).'" />',

				 		)), TRUE);

					 $values['to_name'] = ucwords_null($supplier->first_name. " ". $supplier->last_name);
					 $values['to_email'] = $supplier->email;

					 $supplier_request = $this->supplier_requests->get_by_supplier_id_core_request_id($supplier_id, $core_request_id);
					 if(is_null($supplier_request)) {
						 $this->supplier_requests->create($values);
					 }
					 else {
						 $this->supplier_requests->update($supplier_request->id, $values);
					 }

				 }


				 //clear supplier cbxes
				 $this->_set_selected_supplier_ids(array());
				 set_flash_message($data['message']);

				 respond_success();

			 }
		 } catch (exception $excep) {
			 $data['errors'][] = $excep->getMessage();
		 }
		 $data['supplier_ids_str'] = $this->_get_selected_supplier_ids_str();
		 $data['supplier_table'] = $this->_supplier_table();
		 respond_success($this->load->view('customer/core_requests/core_request_dlg', $data, TRUE));
	 }


	 function edit_supplier_request($id="") {
		 $data = get_page_data();
		 $data['supplier_request'] = ($id != '') ? $this->supplier_requests->get_by_pk($id) : null;

		 if (is_null($data['supplier_request']) ) {
			 return respond_error('Invalid supplier request identifier.');
		 }

		 $this->form_validation->set_rules('status_id', 'status', $this->config->item('supplier_request_status_id_rules'));
		 $this->form_validation->set_rules('price', 'price', $this->config->item('supplier_request_price_rules'));
		 $this->form_validation->set_rules('tracking_number', 'tracking number', $this->config->item('supplier_request_tracking_number_rules'));
		 $this->form_validation->set_rules('courier', 'courier', $this->config->item('supplier_request_courier_rules'));


		 try {
			 if ($this->form_validation->run()) { // validation ok
				 $values = array();
				 $values['status_id'] = $this->input->post('status_id');
				 $values['price'] = $this->input->post('price');

				 $values['tracking_number'] = $this->input->post('tracking_number');
				 $values['courier'] = $this->input->post('courier');


				 $this->supplier_requests->update($id, $values);
				 $data['message'] = 'Supplier request updated successfully.';
				 set_flash_message($data['message']);
				 respond_success();
			 }
		 } catch (exception $excep) {
			 $data['errors'][] = $excep->getMessage();
		 }

		respond_success($this->load->view('customer/core_requests/supplier_request_dlg', $data, TRUE));
	 }


	 function delete_supplier_request() {
		 $data = get_page_data();

		 $id = $this->input->post('id');
		 $data['supplier_request'] = ($id != '') ? $this->supplier_requests->get_by_pk($id) : null;

		 if (is_null($data['supplier_request']) ) {
			 return respond_error('Invalid supplier request identifier.');
		 }

		  $core_request_id = $data['supplier_request']->core_request_id;


		 if (!$this->supplier_requests->delete(
			 $id
		 )) {
			 return  respond_error('Error while deleting the supplier request.');
		 }

		 $this->_clean_up_core_request($core_request_id);

		 set_flash_message('Supplier supplier request deleted successfully.');

		 return respond_success();
	 }

	 function _clean_up_core_request($core_request_id) {
		 $has_supplier_requests = $this->supplier_requests->get_has_supplier_requests($core_request_id);
		 if(!$has_supplier_requests) {
			 $core_request = $this->core_requests->get_by_pk($core_request_id);
			 if($core_request && $core_request->file_name) {
				 delete_core_request_attachment($core_request->id, $core_request->file_name);
			 }
			  $this->core_requests->delete($core_request_id);

		 }
	 }



	 function get_supplier_table($page=0) {
		 return  respond_success($this->_supplier_table($page));
	 }
	 function toggle_supplier_selection() {
		$selected_supplier_ids = $this->_get_selected_supplier_ids();
 		$supplier_id = $this->input->post('supplier_id');
		if($supplier_id) {
			if(!in_array($supplier_id, $selected_supplier_ids)) {
				$selected_supplier_ids[] = $supplier_id;
			}
			else {
				$selected_supplier_ids = array_diff($selected_supplier_ids, array($supplier_id));
			}
			$this->_set_selected_supplier_ids($selected_supplier_ids);
		}

 		return respond_success($this->_get_selected_supplier_ids_str());
 	}

	 function _supplier_table($page = 0) {
		 $data = array();
		 $data['page'] = $page; //starts from 0
		 $data['selected_supplier_ids'] = $this->_get_selected_supplier_ids();
		 $item_per_page = 10;
		 $total_rows = $this->suppliers->count_records();
		 $n_pages = intval($total_rows/$item_per_page);
		 $data['has_prev'] = $n_pages > 1 && $page > 0;
		 $data['has_next'] =  ($page+1) < $n_pages;

		 $data['suppliers'] = $this->suppliers->list_records($data['page']*$item_per_page, $item_per_page, 'first_name', 'asc');

		 return $this->load->view('customer/core_requests/supplier_table', $data, TRUE);

	 }
	 function _get_selected_supplier_ids_str() {
		 return  $this->session->userdata('selected_supplier_ids');

	 }
	 function _get_selected_supplier_ids() {
		 $selected_supplier_ids = array();
		 $selected_supplier_ids_str =  $this->_get_selected_supplier_ids_str();
		 if($selected_supplier_ids_str) {
			 $selected_supplier_ids = @explode("|", $selected_supplier_ids_str);
		 }
		 return $selected_supplier_ids;
	 }
	 function _set_selected_supplier_ids($selected_supplier_ids) {
		 $selected_supplier_ids_str =  empty($selected_supplier_ids) ? "": @implode("|", $selected_supplier_ids);
		 $this->session->set_userdata('selected_supplier_ids',$selected_supplier_ids_str);
	 }


	 private	function _do_upload($core_request_id) {
		 if(!$core_request_id ) {
			 return;
		 }



		 $errors = array();
		 if(!isset($_FILES['attachment']) || $_FILES['attachment']['size'] <= 0) {
			 $errors[] = "Invalid file or the file is empty.";
			 return $errors;
		 }


		 $message = validate_core_request_upload('attachment');

		 if($message) {
			 $errors[] = $message;

			 return $errors;
		 }

		 $src_folder =  dirname($_FILES['attachment']['tmp_name']).DIRECTORY_SEPARATOR;
		 $src_name = basename($_FILES['attachment']['tmp_name']);
		 $dest_folder = get_core_request_attachment_folder($core_request_id);



		 //$ext = pathinfo($_FILES['attachment']['name'],PATHINFO_EXTENSION);

		 $dest_file_name = $_FILES['attachment']['name']; //strtolower($core_request_id.".$ext") ;

		 $ret = upload_core_request_attachment($src_folder, $src_name, $dest_folder, $dest_file_name);




		 if($ret) {
			 $errors[] = $ret;
			 return $errors;
		 }

		 $this->core_requests->update($core_request_id, array('file_name'=>$dest_file_name));


		 return $errors;

	 }

 }

/* End of file Ajax_core_request.php */
