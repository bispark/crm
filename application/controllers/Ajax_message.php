<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on July 11, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_message extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_non_engineer_logged_in(true);
		 $this->load->library('form_validation');
		 $this->load->library('user_validation');
		 $this->load->library('auth_util');
		 $this->load->model('customers');
		 $this->load->model('enquiries');
		 $this->load->model('campaigns');
		 $this->load->model('campaign_messages');
		 $this->load->model('customer_messages');
		 $this->load->model('enquiry_messages');
		 $this->load->model('message_templates');
		 $this->load->helper('template');
		 $this->load->helper('campaign');


		 $error_delimiters = get_error_delimiters();
		 $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		 //do not change this, object pointed to  form_obj is used by form_error helper!
		 $this->form_validation = $this->user_validation;

	 }

	 function load_template($entity_type, $entity_id, $template_id) {
		 $data = get_page_data();
		 $data = $this->_extract_entity_data ($data, $entity_type,  $entity_id);
		 $data['show_scheduler'] = true;
		 /*$data['customer_id'] = $customer_id;
		 $data['customer'] = $customer_id ?  $this->customers->get_by_pk($customer_id) : null;
		 if(is_null($data['customer'] )) {
			 respond_error("Invalid customer identifier, no dataset found.");
		 }*/
		 $data["message_template"] = $this->message_templates->get_by_pk($template_id);

		 if(is_null($data["message_template"])) {
			 return $this->edit(1, $data['customer']->id);
		 }

		 $data['campaign_message'] =  null;
		 $data['campaign'] = null;
		 $data['edit_action'] = false;
		 $data['status_id'] = 1;

		 $to_email = "";
		 if($data['customer']) {
		   $to_email = $data['customer']->email;
		 }
		 else if($data['enquiry']) {
		   $to_email = $data['enquiry']->email;
		 }
/*
		 if($data["message_template"]) {
			 $data["message_template"]->subject  =  get_variables_substituted($data["message_template"]->subject, $data['first_name'], $data['last_name'], $data['company'], $to_email);
			 if($entity_type == 'customer') {
				 $data["message_template"]->subject  = get_product_term_vehicle_make_substituted ($data["message_template"]->subject, $data['customer']->id);

			 }

			 $data["message_template"]->content  =  get_variables_substituted($data["message_template"]->content,  $data['first_name'], $data['last_name'], $data['company'], $to_email);
			 if($entity_type == 'customer') {
			 	$data["message_template"]->content  =  get_product_term_vehicle_make_substituted($data["message_template"]->content, $data['customer']->id);
			 }
		 }
		 */




		 respond_success($this->load->view('customer/messages/messages_dlg', $data, TRUE));
	 }


	 function edit($status_id,  $entity_type, $entity_id, $id = '') {
		 $data = get_page_data();
		 $data = $this->_extract_entity_data ($data, $entity_type,  $entity_id);


		 $data['campaign_message'] = $id ?  $this->campaign_messages->get_by_pk($id) : null;

		 $data['campaign'] = null;
		 $data['edit_action'] = false;

		 $data['show_scheduler'] = true;

		 if($data['campaign_message']) {
			 $data['edit_action'] = true;
			 $data['campaign'] = $this->campaigns->get_by_pk($data['campaign_message']->campaign_id);
			 if(is_null($data['campaign'] )) {
				 respond_error("Invalid campaign, no dataset found.");
			 }
			 if($data['campaign']->type_id != CAMPAIGN_TYPE_ONE_ONE) {
				 $data['show_scheduler'] = false;
			 }
		 }






		 $this->form_validation->set_rules('subject', 'subject', $this->config->item('message_subject_rules'));
		 $this->form_validation->set_rules('content', 'content', $this->config->item('message_content_rules'));
		 $this->form_validation->set_rules('to_email', 'email', $this->config->item('message_email_rules'));
		 $this->form_validation->set_rules('from_email', 'email', $this->config->item('message_from_email_rules'));
		 $this->form_validation->set_rules('from_name', 'name', $this->config->item('message_from_name_rules'));

		 $this->form_validation->set_rules('is_scheduled', 'scheduled', "trim|numeric");
		 $this->form_validation->set_rules('schedule_date', 'schedule date', $this->config->item('message_schedule_date_rules'));



		 try {
			 if ($this->form_validation->run()) { // validation ok

				 $values = array ();
				 $cont = $this->input->post('content', false);
				 $to_email = $this->input->post('to_email');
				 $values['content'] =  get_product_substituted($cont);
				 $values['content'] =  get_multiple_email_blocks_substituted($values['content'], true);
				 $values['content'] =  get_multiple_email_blocks_substituted($values['content'], false);

				 $values['content'] =  get_variables_substituted($values['content'], $data['first_name'], $data['last_name'], $data['company'], $to_email);
				 if($entity_type == 'customer') {
					 $values['content'] =  get_product_term_vehicle_make_substituted($values['content'], $data['customer']->id);
			 	 }



				 $values['subject'] = $this->input->post('subject');

				 $values['subject'] =  get_variables_substituted($values['subject'], $data['first_name'], $data['last_name'], $data['company'], $to_email);
				 if($entity_type == 'customer') {
					 $values['subject'] =  get_product_term_vehicle_make_substituted($values['subject'], $data['customer']->id);
				 }


				 $values['status_id'] = $status_id;
				 $values['to_name'] = $data['first_name']." ".$data['last_name'];
				 $values['to_email'] = $to_email;


				 $from_name = $this->input->post('from_name');
				 $from_email = $this->input->post('from_email');

				 $is_scheduled = $this->input->post('is_scheduled') ? VALUE_YES : VALUE_NO;

				 $schedule_date = $this->input->post('schedule_date');
				 $schedule_hour = $this->input->post('schedule_hour');




				 $campaign_message_id = $id;
				 if (!$data['edit_action']) {
					 $values['campaign_id'] = get_one_one_campaign_id(get_user_id(), get_first_name(),$from_name,  $from_email, $is_scheduled, $schedule_date, $schedule_hour);





					 $campaign_message_id = $this->campaign_messages->create($values);
					 if($entity_type == 'customer') {
						 $this->customer_messages->create_if_not_exists($entity_id, $campaign_message_id);
					 }
					 else if($entity_type == 'enquiry') {
						 $this->enquiry_messages->create_if_not_exists($entity_id, $campaign_message_id);
					 }



					 if(!$campaign_message_id) {
						 throw new Exception ("Error while creating message");
					 }
					 $values['content'] = append_campaign_tracker($campaign_message_id, $values['content']);
					 $this->campaign_messages->update($campaign_message_id, array('content' => $values['content'] ));

					 $data['message'] = 'Message added successfully.';
				 }
				 else {
					 if($data['campaign']->type_id == CAMPAIGN_TYPE_ONE_ONE) {
						 $this->campaigns->update($data['campaign']->id, array('schedule_date'=>$is_scheduled ? $schedule_date: '', 'schedule_hour'=>$is_scheduled? $schedule_hour: 0));
					 }

					 $this->campaign_messages->update($id, $values);
					 $data['message'] = 'Message updated successfully.';
				 }


				 set_flash_message($data['message']);

				 respond_success();

			 }
		 } catch (exception $excep) {
			 $data['errors'][] = $excep->getMessage();
		 }

		 respond_success($this->load->view('customer/messages/messages_dlg', $data, TRUE));
	 }


	 function delete() {
		 $data = get_page_data();
		 $id = $this->input->post('id');
		 $campaign_message = ($id != '') ? $this->campaign_messages->get_by_pk($id) : null;

		 if (is_null($campaign_message) ) {
			 return respond_error('Invalid dataset identifier.');
		 }
		 //if($campaign_message->user_id != get_user_id()) {
		 //	respond_error('You can not delete this message.');
		 //	}
		 $customer_id = $this->customer_messages->get_customer_id_by_message_id($id);
		 if($customer_id) {
			 	 clear_customer_welcome_email_status($campaign_message->campaign_id, $customer_id);
		 }


		 if (!$this->campaign_messages->delete(
			 $id
		 )) {
			 return  respond_error('Error while deleting the message.');
		 }

		 set_flash_message('Message deleted successfully.');
		 return respond_success();
	 }

	 function _extract_entity_data ($data, $entity_type,  $entity_id) {
		 $data['customer'] = null;
		 $data['enquiry'] = null;

		 $data['first_name'] ="";
		 $data['last_name'] ="";
		 $data['company'] = "";


		 if($entity_type == 'customer') {
				$data['customer'] = $entity_id ?  $this->customers->get_by_pk($entity_id) : null;
	 		  if(is_null($data['customer'] )) {
	 			 respond_error("Invalid customer identifier, no dataset found.");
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

		 return $data;
	 }


 }

/* End of file ajax_message.php */
