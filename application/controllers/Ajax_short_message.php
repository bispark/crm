<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on October 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_short_message extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_non_engineer_logged_in(true);
		 $this->load->library('form_validation');
		 $this->load->library('user_validation');
		 $this->load->library('auth_util');
		 $this->load->model('customers');
		 $this->load->model('enquiries');
		 $this->load->model('contacts');
		 $this->load->model('short_campaigns');
		 $this->load->model('short_messages');
		 $this->load->model('short_message_attachments');
		 $this->load->model('short_campaign_messages');

		 $this->load->model('customer_short_messages');
		 $this->load->model('enquiry_short_messages');
		 $this->load->model('contact_short_messages');
		 $this->load->model('message_templates');
		 $this->load->helper('template');
		 $this->load->helper('short_campaign');


		 $error_delimiters = get_error_delimiters();
		 $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		 //do not change this, object pointed to  form_obj is used by form_error helper!
		 $this->form_validation = $this->user_validation;

	 }

	 function load_template($message_type_id,  $template_id, $compose_to_phone="NONE") {
		 $data = get_page_data();
		 $entity_id = "";
		 $entity_type = "";
		 $data['compose_to_phone'] =  decode_phone($compose_to_phone);
		 $data["message_type_id"] = $message_type_id;

		 if($data['compose_to_phone']) {
			 $entity_id = $this->customers->get_customer_id_by_phone_approx($data['compose_to_phone']);
			 if($entity_id) {
				 $entity_type = "customer";
			 }

			 if(!$entity_id) {
				 $entity_id = $this->enquiries->get_enquiry_id_by_phone_approx($data['compose_to_phone']);
				 if($entity_id) {
					 $entity_type = "enquiry";
				 }
			 }


			 if(!$entity_id) {
				 $entity_id = $this->contacts->get_contact_id_by_phone_approx($data['compose_to_phone']);
				 if($entity_id) {
					 $entity_type = "contact";
				 }
			 }


		 }

		 $data = $this->_extract_entity_data ($data, $entity_type,  $entity_id);
		 $data['show_scheduler'] = true;

		 $data["message_template"] = $this->message_templates->get_by_pk($template_id);


		 if(is_null($data["message_template"])) {
			 return $this->edit($data["message_type_id"], MESSAGE_STATUS_DRAFT, $compose_to_phone);
		 }

		 $data['short_message'] =  null;
		 $data['short_campaign'] = null;
		 $data['edit_action'] = false;
		 $data['status_id'] = MESSAGE_STATUS_DRAFT;

		 $data['short_message_attachments'] = array();

		 $data['upload_block'] = $this->load->view('short_message/upload_block', array('short_message_attachments' => $data['short_message_attachments'], 'edit_action' => false), TRUE);
		 respond_success($this->load->view('short_message/messages_dlg', $data, TRUE));
	 }


	 function edit($message_type_id = MESSAGE_TYPE_MMS , $status_id= MESSAGE_STATUS_DRAFT,$compose_to_phone = 'NONE', $id = '') {
		 $data = get_page_data();
		 $entity_id = "";
		 $entity_type = "";
		 $data['short_campaign'] = null;
		 $data['edit_action'] = false;




		 $data['compose_to_phone'] =  decode_phone($compose_to_phone);
		 if($data['compose_to_phone'] != 'NONE') {
			 $id = '';
		 }
		 $data["message_type_id"] = $message_type_id;

		 $data['show_scheduler'] = true;

		 $data['short_message'] = $id ?  $this->short_messages->get_by_pk($id) : null;



		 if($data['short_message']) {
			 $data['edit_action'] = true;
			 $short_campaign_id = $this->short_campaign_messages->get_short_campaign_id_by_short_message_id($data['short_message']->id);


			 $data['short_campaign'] = $short_campaign_id ? $this->short_campaigns->get_by_pk($short_campaign_id) : null;
			 /*if(is_null($data['short_campaign'] )) {
			 respond_error("Invalid campaign, no dataset found.");
		 }*/
		 if($data['short_campaign'] && $data['short_campaign']->type_id != CAMPAIGN_TYPE_ONE_ONE) {
			 $data['show_scheduler'] = false;
		 }
	 }




	 $this->form_validation->set_rules('content', 'content', $this->config->item('short_message_content_rules'));

	 $to_phone_rules = $this->config->item('short_message_to_phone_rules');
	 if($data['compose_to_phone'] == 'NONE') {
		 $to_phone_rules = 'trim|required';
	 }





	 $this->form_validation->set_rules('to_phone', 'phone', $to_phone_rules);
	 $this->form_validation->set_rules('from_name', 'sender name', $this->config->item('short_message_from_name_rules'));

	 $this->form_validation->set_rules('is_scheduled', 'scheduled', "trim|numeric");
	 $this->form_validation->set_rules('schedule_date', 'schedule date', $this->config->item('short_message_schedule_date_rules'));



	 try {
		 if ($this->form_validation->run()) { // validation ok


			 $values = array ();

			 $values['content'] = $this->input->post('content', false);

			 $values['to_phone'] = $this->input->post('to_phone');




			 $entity_id = get_customer_id_by_phone($values['to_phone']);
			 if($entity_id) {
				 $entity_type = 'customer';
			 }

			 if(!$entity_id) {
				 $entity_id = get_enquiry_id_by_phone($values['to_phone']);
				 if($entity_id) {
					 $entity_type = 'enquiry';
				 }
			 }

			 if(!$entity_id) {
				 $entity_id = get_contact_id_by_phone($values['to_phone']);
				 if($entity_id) {
					 $entity_type = 'contact';
				 }
			 }

			 if(!$entity_id || !$entity_type) {

				 throw new Exception ("Invalid message, no customer, enquiry or contact dataset found.");
			 }

			 $data = $this->_extract_entity_data ($data, $entity_type,  $entity_id);

			 /*

			 $values['content'] =  get_variables_substituted($values['content'], $data['first_name'], $data['last_name'], $data['company']);
			 if($entity_type == 'customer') {
			 $values['content'] =  get_product_term_vehicle_make_substituted($values['content'], $data['customer']->id);
		 }
		 */

		 if($message_type_id == MESSAGE_TYPE_WHATSAPP && get_is_twilio_template($values['content'])) {
			 $to_email = "";
			 $sender_id = "";
			 $key_val_assoc = array();
			 $customer_id = ($entity_type == 'customer') ?  $data['customer']->id : '';
			 $content_variables = get_template_variables_and_values($data['first_name'], $data['last_name'], $data['company'],$to_email, $sender_id, $key_val_assoc, $customer_id);
			 $values['content_variables'] = !empty($content_variables) ? json_encode($content_variables) : "";

		 }
		 else {
			 $values['content_variables'] = json_encode(array());
			 $values['content'] =  get_variables_substituted($values['content'], $data['first_name'], $data['last_name'], $data['company']);
			 if($entity_type == 'customer') {
				 $values['content'] =  get_product_term_vehicle_make_substituted($values['content'], $data['customer']->id);
			 }
		 }





		 $values['status_id'] = $status_id;
		 $values['to_name'] = $data['first_name']." ".$data['last_name'];


		 $from_name = $this->input->post('from_name');
		 //$values['from_phone'] =  ($message_type_id == MESSAGE_TYPE_MMS) ?
		// $this->config->item('default_short_message_sender_phone') : $this->config->item('default_whatsapp_sender_phone');

		$values['from_phone'] =  ($message_type_id == MESSAGE_TYPE_MMS) ?
	  $this->config->item('short_code_phone') : $this->config->item('default_whatsapp_sender_phone');


		 $is_scheduled = $this->input->post('is_scheduled') ? VALUE_YES : VALUE_NO;

		 $schedule_date = $this->input->post('schedule_date');
		 $schedule_hour = $this->input->post('schedule_hour');




		 $short_message_id = $id;
		 if (!$data['edit_action']) {

			 $values['message_type_id'] = $message_type_id;

			 $short_message_id = $this->short_messages->create($values);
			 if(!$short_message_id) {
				 throw new Exception ("Error while creating message");
			 }
			 $short_campaign_id = get_one_one_short_campaign_id(get_user_id(), get_first_name(),$from_name,  $values['from_phone'], $is_scheduled, $schedule_date, $schedule_hour);
			 $this->short_campaign_messages->create_if_not_exists($short_campaign_id, $short_message_id);

			 if($entity_type == 'customer') {
				 $this->customer_short_messages->create_if_not_exists($entity_id, $short_message_id);
			 }
			 else if($entity_type == 'enquiry') {
				 $this->enquiry_short_messages->create_if_not_exists($entity_id, $short_message_id);
			 }

			 else if($entity_type == 'contact') {
				 $this->contact_short_messages->create_if_not_exists($entity_id, $short_message_id);
			 }





			 // ??? $this->short_messages->update($short_message_id, array('content' => $values['content'] ));

			 $data['message'] = 'Message added successfully.';
		 }
		 else {
			 if($data['short_campaign']->type_id == CAMPAIGN_TYPE_ONE_ONE) {
				 $this->short_campaigns->update($data['short_campaign']->id, array('from_name' => $from_name, 'schedule_date'=>$is_scheduled ? $schedule_date: '', 'schedule_hour'=>$is_scheduled? $schedule_hour: 0));
			 }

			 $this->short_messages->update($id, $values);
			 $data['message'] = 'Message updated successfully.';
		 }

		 $upload_errors = $this->_do_upload($short_message_id);
		 if(!empty($upload_errors)) {
			 $data['message'] = $data['message']. " <br/>image upload errors: ". implode("<br/>", $upload_errors);

		 }





		 set_flash_message($data['message']);


		 respond_success();

	 }
 } catch (exception $excep) {
	 $data['errors'][] = $excep->getMessage();
 }

 $data['short_message_attachments'] = $data['short_message'] ?  $this->short_message_attachments->list_records($data['short_message']->id) : array();
 $data['upload_block'] = $this->load->view('short_message/upload_block', array('short_message_attachments' => $data['short_message_attachments'], 'edit_action' => $data['edit_action']), TRUE);

 respond_success($this->load->view('short_message/messages_dlg', $data, TRUE));
}


function delete() {
	$data = get_page_data();
	$id = $this->input->post('id');
	$short_message = ($id != '') ? $this->short_messages->get_by_pk($id) : null;

	if (is_null($short_message) ) {
		return respond_error('Invalid dataset identifier.');
	}

	//won't be avaibale after deleting the message, hence extract them first.
	$customer_id = $this->customer_short_messages->get_customer_id_by_short_message_id($id);
	$short_campaign_id = $this->short_campaign_messages->get_short_campaign_id_by_short_message_id($id);

	//cleanup images
	$file_names = $this->short_message_attachments->list_file_names($id);
	foreach ($file_names as $file_name) {
		delete_sm_attachment($id, $file_name);
	}

	if (!$this->short_messages->delete(
		$id
	)) {
		return  respond_error('Error while deleting the message.');
	}



	if($customer_id) {
		clear_customer_welcome_mms_status($short_campaign_id, $customer_id);
	}


	set_flash_message('Message deleted successfully.');
	return respond_success();
}

function delete_short_message_attachment () {
	$data = get_page_data();
	$id = $this->input->post('id');

	$short_message_attachment = ($id != '') ? $this->short_message_attachments->get_by_pk($id) : null;

	if (is_null($short_message_attachment)) {
		return respond_error('Invalid dataset identifier.');
	}



	delete_sm_attachment($short_message_attachment->short_message_id, $short_message_attachment->file_name);
	$this->short_message_attachments->delete($id);

	$short_message_attachments = $this->short_message_attachments->list_records($short_message_attachment->short_message_id);
	$upload_block = $this->load->view('short_message/upload_block', array('short_message_attachments' => $short_message_attachments, 'edit_action' => true), TRUE);
	return respond_success($upload_block);


}

function _extract_entity_data ($data, $entity_type,  $entity_id) {
	$data['customer'] = null;
	$data['enquiry'] = null;
	$data['contact'] = null;

	$data['first_name'] ="";
	$data['last_name'] ="";
	$data['company'] = "";


	if($entity_type == 'customer') {
		$data['customer'] = $entity_id ?  $this->customers->get_by_pk($entity_id) : null;
		if(is_null($data['customer'] )) {
			respond_error("Invalid customer identifier, no dataset found. $entity_type $entity_id ");
		}
		$data['first_name'] = $data['customer']->first_name;
		$data['last_name'] = $data['customer']->last_name;
		$data['company'] = $data['customer']->company;
	}
	else if($entity_type == 'enquiry') {
		$data['enquiry'] = $entity_id ?  $this->enquiries->get_by_pk($entity_id) : null;
		if(is_null($data['enquiry'] )) {
			respond_error("Invalid enquiry identifier, no dataset found.");
		}
		$arr = @explode(" ", $data['enquiry']->contact_name);
		$data['first_name'] = count($arr) >= 1 ? $arr[0] : $data['enquiry']->contact_name;
		$data['last_name'] =  count($arr) >= 2 ? $arr[1] : "";
		$data['company'] = $data['enquiry']->company;
	}

	else if($entity_type == 'contact') {
		$data['contact'] = $entity_id ?  $this->contacts->get_by_pk($entity_id) : null;
		if(is_null($data['contact'] )) {
			respond_error("Invalid contact identifier, no dataset found.");
		}
		$data['first_name'] = $data['contact']->first_name;
		$data['last_name'] = $data['contact']->last_name;

		$data['company'] = $data['contact']->company;
	}


	return $data;
}

private	function _do_upload($short_message_id) {
	if(!$short_message_id ) {
		return;
	}

	$errors = array();

	for ($i = 0; $i <= 3; $i++) {
		$field_name = 'image_'.$i;

		if(!isset($_FILES[$field_name]) || $_FILES[$field_name]['size'] <= 0) {
			continue;
		}

		$message = validate_image_upload($field_name);

		if($message) {
			$errors[] = $message;

			continue;
		}

		$src_folder =  dirname($_FILES[$field_name]['tmp_name']).DIRECTORY_SEPARATOR;
		$src_name = basename($_FILES[$field_name]['tmp_name']);
		$dest_folder = get_sm_attachment_folder($short_message_id);



		$ext = pathinfo($_FILES[$field_name]['name'],PATHINFO_EXTENSION);

	//	$dest_file_name = strtolower($short_message_id."_$i".".$ext") ;
	  $dest_file_name =   htmlspecialchars(basename($_FILES[$field_name]["name"]));



		$ret = resize_image($this->config->item("sm_image_width"),$this->config->item("sm_image_height"),$src_folder, $src_name, $dest_folder, $dest_file_name);

		if($ret) {
			$errors[] = $ret;
			continue;
		}

		$this->short_message_attachments->create_if_not_exists($short_message_id, $dest_file_name, 'image/'.$ext);

	//	$this->short_messages->update($short_message_id, array($field_name=>$dest_file_name));

	}


	return $errors;
}


}

/* End of file ajax_short_message.php */
