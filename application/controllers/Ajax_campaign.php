<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on February 14, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_campaign extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_non_engineer_logged_in(true);
		 $this->load->library('form_validation');
		 $this->load->library('user_validation');
		 $this->load->library('auth_util');
		 $this->load->model('users');
		 $this->load->model('campaigns');
		 $this->load->model('campaign_messages');
		 $this->load->model('customers');
		 $this->load->model('message_templates');
		 $this->load->helper('campaign');



		 $error_delimiters = get_error_delimiters();
		 $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		 //do not change this, object pointed to  form_obj is used by form_error helper!
		 $this->form_validation = $this->user_validation;

	 }


	 function edit($id = '') {
		 $data = get_page_data();


		 $data['campaign'] = $id ?  $this->campaigns->get_by_pk($id) : null;




		 $data['edit_action'] = $data['campaign'] ?  true : false;

		 $data['emails'] = $data['edit_action']? @implode(",", $this->campaign_messages->list_recipient_emails($id)): $this->input->post('emails');

		 $data['selected_sender_id'] = $this->session->userdata('campaign_sender_id');
		 if(!$data['selected_sender_id']) {
			 $data['selected_sender_id'] = get_user_id();
		 }


		 $this->form_validation->set_rules('note', 'notes', $this->config->item('campaign_note_rules'));
		 $this->form_validation->set_rules('name', 'name', $this->config->item('campaign_name_rules'));
		 $this->form_validation->set_rules('emails', 'emails', $this->config->item('campaign_emails_rules'));
		 $this->form_validation->set_rules('schedule_date', 'schedule date', $this->config->item('campaign_schedule_date_rules'));
		 $this->form_validation->set_rules('message_template_id', 'Email template', $this->config->item('campaign_message_template_id_rules'));
		 $this->form_validation->set_rules('sender_id', 'Sender', 'trim');

		 $selected_sender_id = $this->input->post('sender_id');

		 if($selected_sender_id) {
			 $this->session->set_userdata('campaign_sender_id', $selected_sender_id);
			 $data['selected_sender_id'] = $selected_sender_id;
		 }




		 try {
			 if ($this->form_validation->run()) { // validation ok

				 $values = array ();




				 $values['user_id'] = $data['selected_sender_id'];
				 

				 $values['name'] = $this->input->post('name');
				 $values['note'] = $this->input->post('note');
				 $values['schedule_date'] = $this->input->post('schedule_date');
				 $values['schedule_hour'] = $this->input->post('schedule_hour');
				 $values['message_template_id'] = $this->input->post('message_template_id');

				 $values['from_name'] = ucwords_null(get_first_name(). " ".get_last_name());
				 $values['from_email'] = get_email();
				 /*
				 $values['reply_to_name'] = $this->config->item('campaign_reply_name');
				 $values['reply_to_email'] = $this->config->item('campaign_reply_email');*/

				 $values['reply_to_name'] =   $values['from_name'];
				 $values['reply_to_email'] =   $values['from_email'];


				 $invalid_email_errors = array();


				 $campaign_id = $id;
				 if (!$data['edit_action']) {
					 $values['type_id'] = CAMPAIGN_TYPE_GENERAL;
					 $ret = $this->campaigns->create($values);
					 if(!$ret) {
						 throw new Exception ("Error while creating campaign");
					 }
					 $campaign_id  = $ret;

					 $data['message'] = 'Campaign created successfully.';

				 }
				 else {

					 $this->campaigns->update($campaign_id, $values);
					 $data['message'] = 'Campaign updated successfully.';
				 }
				 //create campaign messages

				 $emails_str = $this->input->post('emails');
				 $emails = get_campaign_recipient_emails($emails_str);
				 $ret = get_campaign_recipient_user_ids($emails);
				 $arr = create_or_update_campaign_messages($campaign_id,$values['message_template_id'], $ret['customer_ids'], $ret['enquiry_ids']);



				 set_flash_message($data['message']. " ".@implode("<br>", $arr['invalid_email_errors']));

				 respond_success();

			 }
		 } catch (exception $excep) {
			 $data['errors'][] = $excep->getMessage();
		 }


		 $data['users'] = $this->users->list_campaign_senders();
		 $data["message_templates"] = $this->message_templates->list_records('name', 'asc', "", array(), MESSAGE_TYPE_EMAIL);
		 respond_success($this->load->view('campaign/campaign_dlg', $data, TRUE));
	 }

	 function delete() {
		 $data = get_page_data();
		 $id = $this->input->post('id');
		 $campaign = ($id != '') ? $this->campaigns->get_by_pk($id) : null;

		 if (is_null($campaign) ) {
			 return respond_error('Invalid dataset identifier.');
		 }
		 before_delete_campaigns($campaign);


		 if (!$this->campaigns->delete(
			 $id
		 )) {
			 return  respond_error('Error while deleting the campaign.');
		 }

		 set_flash_message('Campaign deleted successfully.');
		 return respond_success();
	 }



 }

 /* End of file Ajax_campaign.php */
