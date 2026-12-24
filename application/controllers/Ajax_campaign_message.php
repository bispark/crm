<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on February 14, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_campaign_message extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_non_engineer_logged_in(true);
		 $this->load->library('form_validation');
		 $this->load->library('user_validation');
		 $this->load->library('auth_util');
		 $this->load->model('campaigns');
		 $this->load->model('campaign_messages');
		 $this->load->model('customer_messages');
		 $this->load->helper('campaign');


		 $error_delimiters = get_error_delimiters();
		 $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		 //do not change this, object pointed to  form_obj is used by form_error helper!
		 $this->form_validation = $this->user_validation;

	 }


	 function edit_emails($campaign_id="") {
		 $data = get_page_data();


		 $data['campaign'] = $campaign_id ?  $this->campaigns->get_by_pk($campaign_id) : null;
		 if(is_null($data['campaign'])) {
			 $data['errors'][] = "Invalid campaign or not such campaign exists.";
		 }

		 if($data['campaign']) {
			 $this->form_validation->set_rules('emails', 'emails', $this->config->item('campaign_emails_rules'));
			 try {
				 if ($this->form_validation->run()) {
					 $emails_str = $this->input->post('emails');

					 $emails = get_campaign_recipient_emails($emails_str);
					 $ret = get_campaign_recipient_user_ids($emails);
					 $arr = create_or_update_campaign_messages($data['campaign']->id,$data['campaign']->message_template_id,  $ret['customer_ids'], $ret['enquiry_ids']);
					 set_flash_message($data['message']. " ".@implode("<br>", $arr['invalid_email_errors']));

					 respond_success();
				 }

			 }
			 catch (exception $excep) {
				 $data['errors'][] = $excep->getMessage();
			 }
		 }
		 $data['emails'] = $this->input->post('emails');
		 respond_success($this->load->view('campaign/messages/campaign_email_dlg', $data, TRUE));
	 }

	 function delete() {
		 $data = get_page_data();
		 $id = $this->input->post('id');
		 $campaign_message = ($id != '') ? $this->campaign_messages->get_by_pk($id) : null;

		 if (is_null($campaign_message) || !get_can_delete_campaign_message($campaign_message->status_id) ) {
			 return respond_error('Invalid dataset identifier or can not delete this message.');
		 }
		 $customer_id = $this->customer_messages->get_customer_id_by_message_id($id);
		 if($customer_id) {
			 clear_customer_welcome_email_status($campaign_message->campaign_id, $customer_id);
		 }



		 if (!$this->campaign_messages->delete(
			 $id
		 )) {
			 return  respond_error('Error while deleting the campaign message.');
		 }

		 set_flash_message('Campaign message deleted successfully.');
		 return respond_success();
	 }




 }

/* End of file Ajax_campaign_message.php */
