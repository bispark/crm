<?php


/*
* Created on March 27, 2026
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');



class Repair_request extends Base_Controller {
	function __construct() {
		parent :: __construct();

		$this->load->model('orders');
		$this->load->model('customers');
		$this->load->model('repair_requests');
		$this->load->model('shipments');
		//	$this->load->model('vehicle_details');
		$this->load->helper('repair_request');
		$this->load->helper('fixably');
		$this->load->helper('ups');

		$this->load->library('form_validation');
		$this->load->library('user_validation');

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}

	//http://localhost/~mhegde/crm/repair_request/index/69cf418000b77
	function index($uid="", $form_type_id="") {
		$data = get_page_data();
		$data['repair_request'] = $uid ? $this->repair_requests->get_by_uid($uid) : null;
		if(is_null($data['repair_request'])) {
			$is_error = true;
			set_flash_message("No repair request form found.", $is_error);
			redirect('repair_request/error');
		}


		if(repair_request_get_is_link_expired($uid)) {
			set_flash_message("The Repair Request Form link is expired.", true);
			redirect('repair_request/error');
		}

		if($data['repair_request']->status_id == Repair_requests:: COMPLETED) {
			set_flash_message("Repair Request Form is already completed & submitted.");
			redirect("repair_request/ups_label/$uid");

		}

		$data['show_nav'] = false;
		$data['show_footer'] = false;

		$data['_header_block'] = $this->load->view('repair_request/_header_block', $data, true);
		$data['_footer_block'] = $this->load->view('repair_request/_footer_block', $data, true);

		if($form_type_id) {
			$this->repair_requests->update($data['repair_request']->id, array('form_type_id' => $form_type_id));
			$data['repair_request']->form_type_id = $form_type_id;
		}

		if($data['repair_request']->form_type_id == Repair_requests:: FORM_TYPE_NONE) {
			$data = $this->_get_form_type_options_data($data);
		}
		else {

			if($data['repair_request']->t_c_accepted == VALUE_NO) {
				set_flash_message('Please accept Terms and Conditions before submitting the form.', true);
				redirect('repair_request/index/'.$data['repair_request']->uid.'/'.Repair_requests:: FORM_TYPE_NONE);
			}

			if($data['repair_request']->form_type_id == Repair_requests:: FORM_TYPE_OFFLINE || $data['repair_request']->form_type_id == Repair_requests::FORM_TYPE_ALREADY_COMPLETED) {
				$data = $this->_get_form_offline_data($data);
			}
			else if($data['repair_request']->form_type_id == Repair_requests:: FORM_TYPE_ONLINE) {
				$data = $this->_get_form_online_data($data);
			}
		}




		$this->_load($data);

	}


	function _get_form_type_options_data($data) {
		$data['script_block'] = $this->load->view('repair_request/form_capture/script', array(), true);
		$data['page'] = $this->load->view('repair_request/form_capture/options_page', $data, true);
		return $data;
	}
	function _get_form_offline_data($data) {
		if ($this->input->server('REQUEST_METHOD') === 'POST') {

			if($this->input->post("offline_form_upload") ) {



				if(!validate_submission($this->input->post('cve_token'))) {
					loge("_get_form_offline_data : invalid csrf token ");
					set_flash_message("Something failed, unauthorized access.", true);
					redirect('repair_request/error');

				}




			/*	$accept_t_and_c = $this->input->post('accept_t_and_c');
				if(!$accept_t_and_c) {
					set_flash_message('Please accept Terms and Conditions.', true);
					redirect('repair_request/index/'.$data['repair_request']->uid.'/'.$data['repair_request']->form_type_id);
				}*/

				$repair_form_in_parcel = $this->input->post('repair_form_in_parcel');
				if($data['repair_request']->form_type_id == Repair_requests::FORM_TYPE_ALREADY_COMPLETED){
					$repair_form_in_parcel = true;
				}
				$completed_form_uploaded = VALUE_NO;

				$upload_errors_diagnostics_image = $this->_validate_diagnostics_image($data);
				if(!empty($upload_errors_diagnostics_image)) {
					$data['message'] = $data['message']. " File upload errors: ". implode("<br/>", $upload_errors_diagnostics_image);
					set_flash_message($data['message'], true);
					redirect('repair_request/index/'.$data['repair_request']->uid.'/'.$data['repair_request']->form_type_id);
				}

				$upload_errors_completed_form = $this->_validate_completed_form($data, $repair_form_in_parcel);

				if(!empty($upload_errors_completed_form)) {
					$data['message'] = $data['message']. " File upload errors: ". implode("<br/>", $upload_errors_completed_form);
					set_flash_message($data['message'], true);
					redirect('repair_request/index/'.$data['repair_request']->uid.'/'.$data['repair_request']->form_type_id);
				}


				try {
					if($this->_do_upload_completed_form_to_fixably($data)) {
						repair_request_create_notes($data['repair_request']);
						$completed_form_uploaded = VALUE_YES;
					}

					$is_form_already_completed = ($data['repair_request']->form_type_id == Repair_requests::FORM_TYPE_ALREADY_COMPLETED) ? VALUE_YES: VALUE_NO;


					$this->repair_requests->update($data['repair_request']->id, array(
						'status_id' => Repair_requests::COMPLETED,
					//	't_c_accepted' => VALUE_YES,
					//	't_c_accept_ts' => time(),
						'completed_form_uploaded' => $completed_form_uploaded,
						'is_form_already_completed' => $is_form_already_completed
					));
					if($is_form_already_completed  == VALUE_YES) {
						$data['repair_request']->is_form_already_completed = VALUE_YES;
						repair_request_create_notes($data['repair_request']);
					}

					//upload diagnostics image
					$this->_do_upload_diagnostics_image_to_fixably($data);


					$this->_schedule_ups_label_mail ($data);

					redirect ('repair_request/ups_label/'.$data['repair_request']->uid);

				}
				catch (Exception $e) {
					loge("Repair_request: index - ".$e->getMessage());
					set_flash_message("Something failed while uploading the form.", true);
					redirect('repair_request/error');

				}



			}


		}

		$data['action_name'] = 'offline_form_upload';
		$data['script_block'] = $this->load->view('repair_request/form_capture/script', array(), true);

		$data['next_button_id'] = "submit_offline";
		//$data['t_and_c_button_card'] = $this->load->view('repair_request/form_capture/t_and_c_button_card',  $data, true);
		$data['next_and_back_button_card'] = $this->load->view('repair_request/form_capture/next_and_back_button_card',  $data, true);

		$data['diagnostics_upload_block'] =  $this->load->view('repair_request/form_capture/diagnostics_upload_block',  $data, true);
		$data['csrf_token'] = get_csrf_token();
		$data['page'] = $this->load->view('repair_request/form_capture/download_and_upload_page', $data, true);
		return $data;
	}

	function _get_form_online_data($data) {
		$customer_id = $this->orders->get_customer_id($data['repair_request']->order_id);
		$customer = $this->customers->get_by_pk($customer_id);

		$data['repair_request']->contact_name = ucwords_null($customer->first_name. " ".$customer->last_name);
		$data['repair_request']->company = $customer->company;
		$data['repair_request']->address1 = $customer->shipping_address1 ? $customer->shipping_address1 : $customer->billing_address1;
		$data['repair_request']->address2 = $customer->shipping_address2 ? $customer->shipping_address2 : $customer->billing_address2;

		$data['repair_request']->postcode = get_customer_zip($customer);
		$data['repair_request']->state = get_customer_state($customer);
		$data['repair_request']->country = get_customer_country($customer);

		$data['repair_request']->email = $customer->email;
		$data['repair_request']->phone = $customer->phone;



		$order = $this->orders->get_by_pk($data['repair_request']->order_id, array('make', 'model', 'chassis_number', 'reg_number', 'customer_reference'));
		$data['repair_request']->make = $order->make;
		$data['repair_request']->model = $order->model;
		$data['repair_request']->reg_number = $order->reg_number;
		$data['repair_request']->chassis_number = $order->chassis_number;
		$data['repair_request']->customer_reference = $order->customer_reference;




		$this->form_validation->set_rules('contact_name', 'contact name', $this->config->item('repair_request_contact_name_rules'));
		$this->form_validation->set_rules('company', 'company', $this->config->item('repair_request_company_rules'));
		$this->form_validation->set_rules('address1', 'address (line 1)', $this->config->item('repair_request_address1_rules'));
		$this->form_validation->set_rules('address2', 'address (line 2)', $this->config->item('repair_request_address2_rules'));
		$this->form_validation->set_rules('state', 'state', $this->config->item('repair_request_state_rules'));
		$this->form_validation->set_rules('country', 'country', $this->config->item('repair_request_country_rules'));
		$this->form_validation->set_rules('postcode', 'postcode', $this->config->item('repair_request_postcode_rules'));
		$this->form_validation->set_rules('cve_order_reference', 'cve order reference', $this->config->item('repair_request_cve_order_reference_rules'));
		$this->form_validation->set_rules('customer_reference', 'customer reference', $this->config->item('repair_request_customer_reference_rules'));
  	$this->form_validation->set_rules('phone', 'phone', $this->config->item('repair_request_phone_rules'));
		$this->form_validation->set_rules('email', 'email', $this->config->item('repair_request_email_rules'));
		$this->form_validation->set_rules('make', 'make', $this->config->item('repair_request_make_rules'));
		$this->form_validation->set_rules('model', 'model', $this->config->item('repair_request_model_rules'));
		$this->form_validation->set_rules('reg_number', 'registration number', $this->config->item('repair_request_reg_number_rules'));
		$this->form_validation->set_rules('chassis_number', 'chassis number', $this->config->item('repair_request_chassis_number_rules'));
		$this->form_validation->set_rules('fault_description', 'fault description', $this->config->item('repair_request_fault_description_rules'));
		$this->form_validation->set_rules('repair_description', 'repair description', $this->config->item('repair_request_repair_description_rules'));

		$this->form_validation->set_rules('is_vehicle_diagnostices_attached', 'vehicle diagnostices attached', 'trim');
		$this->form_validation->set_rules('is_billing_collection_address_same', 'billing address same as collection address', 'trim');
		$this->form_validation->set_rules('is_return_collection_address_same', 'return address same as  collection address', 'trim');

		//$this->form_validation->set_rules('accept_t_and_c', 'accept Terms & Conditions', 'trim|required');

		if ($this->input->server('REQUEST_METHOD') === 'POST') {
			if(!validate_submission($this->input->post('cve_token'))) {
				loge("_get_form_online_data : invalid csrf token ");
				set_flash_message("Something failed, unauthorized access.");
				redirect('repair_request/error');

			}

			if($data['repair_request']->t_c_accepted == VALUE_NO) {
				set_flash_message('Please accept Terms and Conditions before submitting the form.', true);
				redirect('repair_request/index/'.$data['repair_request']->uid.'/'.Repair_requests:: FORM_TYPE_NONE);
			}

		/*	$accept_t_and_c = $this->input->post('accept_t_and_c');
			if(!$accept_t_and_c) {
				set_flash_message('Please accept Terms and Conditions before submitting the form.', true);
				redirect('repair_request/index/'.$data['repair_request']->uid.'/'.$data['repair_request']->form_type_id);
			}*/

			if ($this->form_validation->run()) { // validation ok
				$repair_request_values = array();
				$repair_request_values['contact_name'] = $this->input->post('contact_name');
				$repair_request_values['company'] = $this->input->post('company');
				$repair_request_values['address1'] = $this->input->post('address1');
				$repair_request_values['address2'] = $this->input->post('address2');
				$repair_request_values['state'] = $this->input->post('state');
				$repair_request_values['country'] = $this->input->post('country');
				$repair_request_values['postcode'] = $this->input->post('postcode');
				$repair_request_values['cve_order_reference'] = $this->input->post('cve_order_reference');
				$repair_request_values['customer_reference'] = $this->input->post('customer_reference');
				$repair_request_values['phone'] = $this->input->post('phone');
				$repair_request_values['email'] = $this->input->post('email');
				$repair_request_values['make'] = $this->input->post('make');
				$repair_request_values['model'] = $this->input->post('model');
				$repair_request_values['reg_number'] = $this->input->post('reg_number');
				$repair_request_values['chassis_number'] = $this->input->post('chassis_number');
				$repair_request_values['fault_description'] = $this->input->post('fault_description');
				$repair_request_values['repair_description'] = $this->input->post('repair_description');

				$repair_request_values['is_vehicle_diagnostices_attached'] = $this->input->post('is_vehicle_diagnostices_attached') == 1 ? VALUE_YES : VALUE_NO;
				$repair_request_values['is_billing_collection_address_same'] = $this->input->post('is_billing_collection_address_same') == 1 ? VALUE_YES : VALUE_NO;
				$repair_request_values['is_return_collection_address_same'] = $this->input->post('is_return_collection_address_same') == 1 ? VALUE_YES : VALUE_NO;

				$data['repair_request_values'] = $repair_request_values;
				try {
					$upload_errors_diagnostics_image = $this->_validate_diagnostics_image($data);
					if(!empty($upload_errors_diagnostics_image)) {
						throw new Exception(" File upload errors: ". implode("<br/>", $upload_errors_diagnostics_image) );

					}


					$html_cont = $this->load->view('repair_request/pdf_template',  $data, true);
					$temp_pdf_file_path = get_temp_file_path($data['repair_request']->order_id, "repair-request-form.pdf");


					$this->load->library('pdf_util');
					$this->pdf_util->to_pdf($html_cont, $temp_pdf_file_path);
					fixably_attach_order_file($data['repair_request']->order_id, $temp_pdf_file_path);
					$this->repair_requests->update($data['repair_request']->id, array(
						'status_id' => Repair_requests::COMPLETED,
					//	't_c_accepted' => VALUE_YES, 't_c_accept_ts' => time(),
						'completed_form_uploaded' => VALUE_YES
					));
					repair_request_create_notes($data['repair_request']);
					repair_request_fixably_update_order_details($data['repair_request']->order_id, $repair_request_values);

					$this->_do_upload_diagnostics_image_to_fixably($data);
					$this->_schedule_ups_label_mail ($data);

					redirect('repair_request/ups_label/'.$data['repair_request']->uid);
				}
				catch (Exception $e) {
					loge("Repair_request: index - ".$e->getMessage(). " ".print_r( $repair_request_values, true));
					set_flash_message("Something failed while completing the form.", true);
					redirect('repair_request/error');

				}
			} //end of run
		}



		$data['action_name'] = 'online_form_submit';
		$data['script_block'] = $this->load->view('repair_request/form_capture/script', array(), true);

		$data['customer_details_block'] = $this->load->view('repair_request/form_capture/customer_details_block', $data, true);
		$data['vehicle_details_block'] = $this->load->view('repair_request/form_capture/vehicle_details_block', $data, true);
		$data['diagnostics_upload_block'] =  $this->load->view('repair_request/form_capture/diagnostics_upload_block',  $data, true);

		$data['next_button_id'] = "submit_online";
		//$data['t_and_c_button_card'] = $this->load->view('repair_request/form_capture/t_and_c_button_card',  $data, true);
		$data['next_and_back_button_card'] = $this->load->view('repair_request/form_capture/next_and_back_button_card',  $data, true);

		$data['confirm_dialog'] = $this->load->view('repair_request/form_capture/confirm_dialog',  $data, true);
		$data['csrf_token'] = get_csrf_token();
		$data['page'] = $this->load->view('repair_request/form_capture/online_form_page', $data, true);
		return $data;
	}

	function ups_label($uid="") {
		$data = get_page_data();
		$data['repair_request'] = $uid ? $this->repair_requests->get_by_uid($uid) : null;

		if(is_null($data['repair_request'])) {
			$is_error = true;
			set_flash_message("No repair request form found.", $is_error);
			redirect('repair_request/error');
		}
		if(repair_request_get_is_link_expired($uid)) {
			set_flash_message("The Repair Request Form link is expired.", true);
			redirect('repair_request/error');
		}

		if($data['repair_request']->status_id != Repair_requests:: COMPLETED) {
			set_flash_message("Repair request form is pending completion.");
			redirect('repair_request/index/'.$uid);
		}
		$data['internal_reference'] = $this->orders->get_internal_reference($data['repair_request']->order_id);
		$data['tracking_number'] =  $this->shipments->get_tracking_number_by_order_id($data['repair_request']->order_id);


		if ($this->input->server('REQUEST_METHOD') === 'POST') {

			if($this->input->post("insure_collection") ) {
				$insurance_type_id = $this->input->post('insurance_type_id');
				if(!$insurance_type_id) {
					set_flash_message("Please select one of the parcel insurance options.");
					redirect('repair_request/ups_label/'.$uid);
				}
				try {
					repair_request_add_insurance_line_items($data['repair_request']->order_id, $insurance_type_id);
					$this->repair_requests->update($data['repair_request']->id, array('insurance_type_id' => $insurance_type_id));

					set_flash_message(repair_request_get_insurance_type_label($insurance_type_id));
					redirect ('repair_request/ups_label/'.$uid);
				}
				catch(Exception $e) {
					loge("Repair_request: ups_label - ".$e->getMessage(). " ".print_r( $repair_request_values, true));
					$is_error = true;
					set_flash_message("Something failed while registering the insurance.", $is_error);
					redirect('repair_request/ups_label/'.$uid);
				}


			}

		}

		$data['show_nav'] = false;
		$data['show_footer'] = false;

		$data['_header_block'] = $this->load->view('repair_request/_header_block', $data, true);
		$data['_footer_block'] = $this->load->view('repair_request/_footer_block', $data, true);
		$data['insurance_options_block'] = $this->load->view('repair_request/insurance_options_block', $data, true);

		$data['page'] = $this->load->view('repair_request/ups_label_page', $data, true);

		$this->_load($data);
	}




	function download_ups_label($tracking_number="", $who="") {

		$file_url = "";
		$size = 0;

		try {
			if(!$tracking_number) {
				set_flash_message("No tracking number found.");
				redirect('repair_request/error');
			}

			$order_id = $this->shipments->get_order_id_by_tracking_number($tracking_number);
			$order = $this->orders->get_by_pk($order_id, array('is_closed', 'status_id'));
			if($order->is_closed != VALUE_NO) {
				set_flash_message("UPS label not found / access restricted...");
				redirect('repair_request/error');
			}
			/*
			if(!$this->orders->get_is_order_open($order_id)) {
				set_flash_message("UPS label not found / access restricted...");
				redirect('repair_request/error');
			}
			*/

			$content = ($order->status_id == $this->config->item('uk_collection_id') ) ? ups_get_label($tracking_number) : fixably_get_shipment_label($order_id, $tracking_number);
			$size = strlen($content);



			if($who && $who == 'customer') {

				$repair_request = $this->repair_requests->get_by_order_id($order_id, array('id'));
				$this->repair_requests->update( $repair_request->id,
				array('ups_label_downloaded' => VALUE_YES, 'ups_label_download_ts' => time())
			);
		}
		repair_request_download_pdf("",$content, 'ups-label-'.$tracking_number.'.pdf', $size);

	}
	catch(exception $excep) {
		loge('Repair_request: download_ups_label - '.$excep->getMessage());
		set_flash_message("Something failed: ".$excep->getMessage());
		redirect('repair_request/error');
	}


}

function download_completed_form($uid) {
	check_non_engineer_logged_in();
	$repair_request = $this->repair_requests->get_by_uid($uid);
	if(is_null($repair_request)) {
		set_flash_message("No completed repair request form found.");
		redirect('customer');
	}
	$customer_id = $this->orders->get_customer_id($repair_request->order_id);
	if($repair_request->status_id == Repair_requests:: PENDING) {
		set_flash_message("Repair request form is pending completion.");
		redirect('customer/details/'.$customer_id.'/collections');
	}
	$file_url = "";
	$size = 0;

	try {
		$values = fetch_order_file($repair_request->order_id, "repair-request-form");

		if(empty($values) || !$values['url']) {
			set_flash_message("Something failed. No form location found.");
			redirect('customer/details/'.$customer_id.'/collections');
		}
		$file_url =  $values['url'];
		if(!$file_url) {
			set_flash_message("Something failed. No file found.");
			redirect('customer/details/'.$customer_id.'/collections');
		}
		$size = $values['size'];
	}
	catch(exception $excep) {
		set_flash_message("Something failed: ".$excep->getMessage());
		redirect('customer/details/'.$customer_id.'/collections');
	}

	try {
		$content = "";
		repair_request_download_pdf($file_url,$content, 'repair_request_form.pdf', $size);
	}
	catch(exception $excep) {
		set_flash_message("Something failed: ".$excep->getMessage());
		redirect('customer/details/'.$customer_id.'/collections');
	}

}

function error() {
	$data = get_page_data();
	$data['repair_request'] = null;
	$data['show_nav'] = false;
	$data['show_footer'] = false;
	$data['_header_block'] = $this->load->view('repair_request/_header_block', $data, true);
	$data['_footer_block'] = $this->load->view('repair_request/_footer_block', $data, true);
	$data['page'] = $this->load->view('repair_request/error_page', $data, true);

	$this->_load($data);


}
function download_offline_form ($uid="") {
	if(!$uid || !$this->repair_requests->get_is_uid_exists($uid)) {
		set_flash_message("No  repair request form found.");
		redirect('repair_request/error');
	}

	$file_url = site_url('resources/pdf/repair-request-form.pdf');
	try {
		$content = "";
		repair_request_download_pdf ($file_url, $content, 'repair-request-form.pdf');
	}
	catch(exception $excep) {
		set_flash_message("Something failed: ".$excep->getMessage());
		redirect('repair_request/error');
	}

}


private	function _validate_completed_form($data, $repair_form_in_parcel) {
	$errors = array();
	if(!isset($_FILES['completed_offline_form']) || $_FILES['completed_offline_form']['size'] <= 0) {
		if(!$repair_form_in_parcel) {
			$errors[] =  "No file selected.";
		}

		return $errors;
	}
	$original_file_name = $_FILES['completed_offline_form']['name'];
	$ext = pathinfo($_FILES['completed_offline_form']['name'],PATHINFO_EXTENSION);
	$file_size = $_FILES['completed_offline_form']['size'];

	$error = validate_report_request_form_attachment_upload($original_file_name, $ext, $file_size);
	if($error) {
		$errors =  array($error);
	}
	return $errors;
}

private	function _validate_diagnostics_image($data) {
	$errors = array();
	if(!isset($_FILES['diagnostics_image']) || $_FILES['diagnostics_image']['size'] <= 0) {
		//not an error
		return $errors;
	}
	$original_file_name = $_FILES['diagnostics_image']['name'];
	$ext = pathinfo($_FILES['diagnostics_image']['name'],PATHINFO_EXTENSION);
	$file_size = $_FILES['diagnostics_image']['size'];

	$error = validate_report_request_diagnostics_attachment_upload($original_file_name, $ext, $file_size);
	if($error) {
		$errors =  array($error);
	}
	return $errors;
}

private	function _do_upload_completed_form_to_fixably($data) {

	if(isset($_FILES['completed_offline_form']) && $_FILES['completed_offline_form']['tmp_name']) {
		$temp_pdf_file_path = get_temp_file_path($data['repair_request']->order_id, "repair-request-form.pdf");
		rename($_FILES['completed_offline_form']['tmp_name'], $temp_pdf_file_path);

		fixably_attach_order_file($data['repair_request']->order_id, $temp_pdf_file_path);
		return true;
	}


	return false;
}

private	function _do_upload_diagnostics_image_to_fixably($data) {
	if(isset($_FILES['diagnostics_image']) && $_FILES['diagnostics_image']['tmp_name']) {
		$ext = pathinfo($_FILES['diagnostics_image']['name'],PATHINFO_EXTENSION);
		$temp_diagnostics_file_path = get_temp_file_path($data['repair_request']->order_id, "repair-request-diagnostics.$ext");

		rename($_FILES['diagnostics_image']['tmp_name'], $temp_diagnostics_file_path);

		fixably_attach_order_file($data['repair_request']->order_id, $temp_diagnostics_file_path);
		return true;
	}
	return false;
}

function _schedule_ups_label_mail ($data) {
	if($data['repair_request']->ups_label_mail_scheduled == VALUE_YES) {
		return;
	}
	$tracking_number = $this->shipments->get_tracking_number_by_order_id($data['repair_request']->order_id);

	//to make the URL looks like PDF location
	$required_attachment_name = 'ups-label-'.$tracking_number.'.pdf';
	$label_download_url = site_url('repair_request/download_ups_label/'.$tracking_number.'/'.$required_attachment_name);
	$camapign_message_id = repair_request_send_ups_label_mail($data['repair_request']->user_id, $data['repair_request']->order_id, $label_download_url, $tracking_number, $data['repair_request']->preferred_email);
	if($camapign_message_id) {
		$this->repair_requests->update( $data['repair_request']->id,
		array('ups_label_mail_scheduled' => VALUE_YES)
	);
	$data['repair_request']->ups_label_mail_scheduled = VALUE_YES;
}
}


}

/* End of file Repair_request.php */
/* Location: ./application/controllers/Repair_request.php */
