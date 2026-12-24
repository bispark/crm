<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 31, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_dashboard extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_non_engineer_logged_in(true);
		 $this->load->model('enquiries');
		 $this->load->model('notes');
		 $this->load->model('enquiry_notes');
		 $this->load->model('vq_lead_notes');
		 $this->load->model('marketing_lead_notes');

		 $this->load->library('form_validation');
     $this->load->library('user_validation');

     $error_delimiters = get_error_delimiters();
     $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

     //do not change this, object pointed to  form_obj is used by form_error helper!
     $this->form_validation = $this->user_validation;
	 }

	 function toggle_callback_required() {
		 $data = get_page_data();
		 $id = $this->input->post('id');
		 $note_type = $this->input->post('note_type');

		 $note = null;
		 if($id) {
			 if ($note_type == 'enquiry') {
				 $note = $this->enquiry_notes->get_by_pk($id);
			 }
			 else if ($note_type == 'marketing_lead') {
				 $note = $this->marketing_lead_notes->get_by_pk($id);
			 }
			 else if ($note_type == 'vq_lead') {
				 $note = $this->vq_lead_notes->get_by_pk($id);
			 }
			 else {
				 $note =	$this->notes->get_by_pk($id);
			 }
		 }


		 if (is_null($note) ) {
			 return respond_error('Invalid dataset identifier.');
		 }

		 $callback_required = $note->callback_required == VALUE_YES ? VALUE_NO : VALUE_YES;
		 $values = array('callback_required' => $callback_required);

		 if ($note_type == 'enquiry') {
			 $this->enquiry_notes->update($id, $values);
		 }
		 else if ($note_type == 'marketing_lead') {
			 $this->marketing_lead_notes->update($id, $values);
		 }
		 else if ($note_type == 'vq_lead') {
			 $this->vq_lead_notes->update($id, $values);

		 }
		 else {
			 $this->notes->update($id, $values);
		 }

		 //return respond_success();

		 respond_success(get_notes_list($data));
	 }


	 function edit_callback_note() {
		 $data = get_page_data();

		 $data['callback_note_option'] = $this->input->post('callback_note_option');
		 if(!$data['callback_note_option']) {
			 $data['callback_note_option'] = CALLBACK_NOTE_BY_CUSTOMER_ID;
		 }



		 if($data['callback_note_option'] ==CALLBACK_NOTE_BY_CUSTOMER_ID) {
			 $this->form_validation->set_rules('customer_id', 'customer number', $this->config->item('callback_note_customer_id_rules'));
		 }
		 else {
			 $this->form_validation->set_rules('contact_name', 'contact name', $this->config->item('callback_note_contact_name_rules'));
			 $this->form_validation->set_rules('company', 'company', $this->config->item('callback_note_company_rules'));
			 $this->form_validation->set_rules('phone', 'phone', $this->config->item('callback_note_phone_rules'));
			 $this->form_validation->set_rules('email', 'email', $this->config->item('callback_note_email_rules'));
		 }

		 $this->form_validation->set_rules('text', 'text', $this->config->item('callback_note_text_rules'));
		 $this->form_validation->set_rules('callback_required', 'callback required', "trim|numeric");


	 try {
		 if ($this->form_validation->run()) { // validation ok

			 $note_text = $this->input->post('text');
			 $callback_required = $this->input->post('callback_required') ? VALUE_YES : VALUE_NO;
			 $ret = null;

			 if($data['callback_note_option'] ==CALLBACK_NOTE_BY_CUSTOMER_ID) {
				 $customer_id = $this->input->post('customer_id');
				 $ret = $this->notes->create(array('user_id' => get_user_id(), 'customer_id' => $customer_id, 'text'=>$note_text, 'callback_required'=>$callback_required));
			 }
			 else {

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
				 $values['enquiry_id'] = $enquiry_id;
				 $values['user_id'] = get_user_id();

				 $ret = $this->enquiry_notes->create(array('user_id' => get_user_id(), 'enquiry_id' => $enquiry_id, 'text'=>$note_text, 'callback_required'=>$callback_required));

			 }

			 if(!$ret) {
				 throw new Exception ("Error while creating callback note");
			 }

			 $data['message'] = 'Callback note added successfully.';


			 set_flash_message($data['message']);
			 respond_success();
		 }
	 } catch (exception $excep) {
		 $data['errors'][] = $excep->getMessage();
	 }

	 respond_success($this->load->view('dashboard/notes/callback_note_dlg', $data, TRUE));
 }



 }

/* End of file ajax_dashboard.php */
