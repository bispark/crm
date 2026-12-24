<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on March 06, 2024
*
* Bispark Software Services
* www.bispark.com
*/

class Ajax_vehicle_data extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');

		$this->load->model('vehicle_details');
		$this->load->model('customers');
		$this->load->model('enquiries');
		$this->load->model('products');
		$this->load->model('notes');
		$this->load->model('enquiry_notes');
		$this->load->model('settings');
		$this->load->helper('template');
		$this->load->helper('campaign');
		$this->load->helper('reg_data');
		$this->load->helper('short_campaign');



		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;
	}


	function send_data() {

		$content = $this->input->post('content');
		if(!$content) {
			return respond_error("Something failed, content is empty.");
		}
		$content = nl2br($content);

		$from_email = $this->config->item('webmaster_email');
		$from_name =  $this->config->item('application_name');



		$reply_to_email =$this->config->item('webmaster_email');
		$reply_to_name = $this->config->item('application_name');

		$to_email = $this->config->item('vehicle_data_email');
		if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
			$to_email = get_email();
		}

		$subject = $this->config->item('vehicle_data_email_subject');



		$type = 'html';

		//var_dump("$from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $content, $type");

		logi("send_data: $from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $content ");

		$ret =  @send_mail($from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $content, $type);
		logi("send_data: status $ret");
		if($ret != "success") {
			return respond_error("Something failed, could not send message.");
		}

		respond_success();
	}

	function reg_followup () {
		$this->load->model('excluded_parts');
		$this->load->model('message_templates');
		$data = get_page_data();

		$data['followup_option'] = $this->input->post('followup_option');
		if(!$data['followup_option']) {
			$data['followup_option'] = Vehicle_details::REG_FOLLOWUP_BY_CUSTOMER_ID;
		}

		$this->form_validation->set_rules('all_products', 'all products', "trim|numeric");
		$data['all_products'] = $this->input->post('all_products') ? VALUE_YES : VALUE_NO;


		$data['popular_part_numbers'] = array();

		$popular_part_numbers_str = $this->input->post('popular_part_numbers');
		$data['popular_products'] = array();
		if($popular_part_numbers_str) {
			$data['popular_part_numbers'] = array_filter(@explode(",", $popular_part_numbers_str));
			if(!empty($data['popular_part_numbers'])) {
				$part_numbers= $data['popular_part_numbers'];
				$category=""; $subcategory=""; $search_text="";
				$excluded_part_numbers = array();
				$cols = array('name', 'part_number');
				$data['popular_products'] = $this->products->list_records( 0, '', 'name', 'asc', $part_numbers, $category, $subcategory, $search_text,$excluded_part_numbers, $cols);
			}
		}

		$data['extended_products'] = array();
		if($data['all_products'] == VALUE_YES) {
			$part_numbers=array(); $category=""; $subcategory=""; $search_text="";
			$excluded_part_numbers = $this->excluded_parts->list_part_numbers();
			$cols = array('name', 'part_number');

			$data['extended_products'] = $this->products->list_records( 0, '', 'name',  'asc', $part_numbers, $category, $subcategory, $search_text, $excluded_part_numbers, $cols);
		}



		if($data['followup_option'] == Vehicle_details::REG_FOLLOWUP_BY_CUSTOMER_ID) {
			$this->form_validation->set_rules('customer_id', 'customer number', $this->config->item('reg_followup_customer_id_rules'));
		}
		else {
			$this->form_validation->set_rules('contact_name', 'contact name', $this->config->item('reg_followup_contact_name_rules'));
			$this->form_validation->set_rules('company', 'company', $this->config->item('reg_followup_company_rules'));
			$this->form_validation->set_rules('phone', 'phone', $this->config->item('reg_followup_phone_rules'));
			$this->form_validation->set_rules('email', 'email', $this->config->item('reg_followup_email_rules'));
		}

		$this->form_validation->set_rules('reg_followup_vrm', 'vrm', 'trim');

		$this->form_validation->set_rules('reg_followup_euro_status', 'euro status', 'trim');





		$data['reg_followup_action'] = $this->input->post('reg_followup_action');
		if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL ||
		$data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS ||
		$data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP
	) {
		$this->form_validation->set_rules('comments', 'enquiry', $this->config->item('reg_followup_comments_rules'));
		//	 $this->form_validation->set_rules('message_template_id', 'message template', $this->config->item('reg_followup_message_template_id_rules'));
		$this->form_validation->set_rules('part_number', 'part number', $this->config->item('reg_followup_part_number_rules'));

	}

	if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL ) {
		$this->form_validation->set_rules('message_template_id_email', 'message template', $this->config->item('reg_followup_message_template_id_rules'));

	}
	else if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS ) {
		$this->form_validation->set_rules('message_template_id_mms', 'message template', $this->config->item('reg_followup_message_template_id_rules'));

	}
	else  if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP ) {
		$this->form_validation->set_rules('message_template_id_whatsapp', 'message template', $this->config->item('reg_followup_message_template_id_rules'));

	}



	//	respond_error("OYEE ".$data['reg_followup_action']);


	$data['reg_followup_part_number'] = $this->input->post('part_number');
	$data['reg_followup_vrm'] = $this->input->post('reg_followup_vrm');
	$data['reg_followup_make'] = $this->input->post('reg_followup_make');
	$data['reg_followup_model'] = $this->input->post('reg_followup_model');
	$data['reg_followup_year'] = $this->input->post('reg_followup_year');
	$data['reg_followup_euro_status'] = $this->input->post('reg_followup_euro_status');




	$data['selected_message_template_id'] = 0;
	if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL ) {
		$data['selected_message_template_id'] = $this->input->post('message_template_id_email');
	}
	else if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS ) {
		$data['selected_message_template_id'] = $this->input->post('message_template_id_mms');
	}
	else  if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP ) {
		$data['selected_message_template_id'] = $this->input->post('message_template_id_whatsapp');
	}

	$this->settings->set_value(Settings::REG_FOLLOWUP_TEMPLATE_ID, $data['selected_message_template_id']);


	// $data['category_template_assoc'] = get_category_template_assoc();
	$data['category_template_assoc_email'] = get_category_template_assoc(MESSAGE_TYPE_EMAIL);
	$data['category_template_assoc_mms'] = get_category_template_assoc(MESSAGE_TYPE_MMS);
	$data['category_template_assoc_whatsapp'] = get_category_template_assoc(MESSAGE_TYPE_WHATSAPP);


	try {
		if ($this->form_validation->run()) { // validation ok

			$message_template_id = $data['selected_message_template_id'];
			$part_number = $this->input->post('part_number');
			$comments = $this->input->post('comments');




			if($data['followup_option'] == Vehicle_details::REG_FOLLOWUP_BY_CUSTOMER_ID) {
				$customer_id = $this->input->post('customer_id');
				if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL) {

					//$this->_create_followup_campaign( $message_template_id,  $customer_id, "", $comments, $part_number,  $data );
					reg_data_create_followup_campaign( $message_template_id,  $customer_id, "", $comments, $part_number,  $data );
				}
				else if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS || $data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP) {
					$message_type_id = ($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS) ? MESSAGE_TYPE_MMS : MESSAGE_TYPE_WHATSAPP;
					// $this->_create_followup_short_campaign($message_type_id , $message_template_id,  $customer_id, "", $comments, $part_number,  $data );
					reg_data_create_followup_short_campaign($message_type_id , $message_template_id,  $customer_id, "", $comments, $part_number,  $data );
				}




				else if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_NA) {


					reg_data_create_customer_note($customer_id, "Reg Followup: No action required.", "N/A");
				}
				else if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_COMPLETE) {

					reg_data_create_customer_note($customer_id, "Reg Followup: Complete.", "Complete");
				}
			}
			else if($data['followup_option'] == Vehicle_details::REG_FOLLOWUP_BY_LEAD_INFO) {

				$values = array();
				$values['contact_name'] = $this->input->post('contact_name');
				$values['company'] = $this->input->post('company');
				$values['phone'] = $this->input->post('phone');
				$values['email'] = $this->input->post('email');

				$enquiry_id = "";
				$enquiry = $this->enquiries->get_by_email($values['email'], array('id'));
				if(!is_null($enquiry)) {
					$enquiry_id = $enquiry->id;
					$this->enquiries->update($enquiry_id, $values);
				}
				else {
					$enquiry_id = $this->enquiries->create($values);
					if(is_null($enquiry_id)) {
						throw new Exception ("Error while creating enquiry.");
					}
				}
				if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL) {
					// $this->_create_followup_campaign( $message_template_id,  "", $enquiry_id, $comments, $part_number,   $data );
					reg_data_create_followup_campaign( $message_template_id,  "", $enquiry_id, $comments, $part_number,   $data );
				}
				else if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS || $data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP) {
					$message_type_id = ($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_SEND_MMS) ? MESSAGE_TYPE_MMS : MESSAGE_TYPE_WHATSAPP;

					//$this->_create_followup_short_campaign($message_type_id, $message_template_id,  "", $enquiry_id, $comments, $part_number,   $data );
					reg_data_create_followup_short_campaign($message_type_id, $message_template_id,  "", $enquiry_id, $comments, $part_number,   $data );
				}



				else if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_NA) {

					reg_data_create_enquiry_note($enquiry_id, "Reg Followup: No action required.", "N/A");
				}
				else if($data['reg_followup_action'] == Vehicle_details::REG_FOLLOWUP_COMPLETE) {


					reg_data_create_enquiry_note($enquiry_id, "Reg Followup: Complete.", "Complete");
				}
			}

			//respond_error($customer_id);
			set_flash_message($data['message']);
			respond_success();
		}
	} catch (exception $excep) {
		$data['errors'][] = $excep->getMessage();

	}

	$data['unique_email'] = generate_unique_email();
	respond_success($this->load->view('vehicle_data/reg_followup_dlg', $data, TRUE));

}

}

/* End of file Ajax_vehicle_data.php */
