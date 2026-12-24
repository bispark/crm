<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on August 03, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_vq_lead extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('customers');
		$this->load->model('vq_leads');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}

	function edit_customer($id="") {
		$data = get_page_data();
		$data['vq_lead'] =  $id ? $this->vq_leads->get_by_pk($id) : null;

		//can not be moved to try block as the dialog template expects non-null vq_lead
		if(is_null($data['vq_lead'])) {
				respond_error("Something failed, lead details can not be found.");
		}


  	$this->form_validation->set_rules('vq_lead_customer_id', 'lead customer id', $this->config->item('vq_lead_customer_id_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$vq_lead_customer_id = $this->input->post('vq_lead_customer_id');


				if($vq_lead_customer_id) {
					if(!$this->customers->get_is_id_exists($vq_lead_customer_id) ) {
						throw new Exception("Invalid customer number.");
					}
					//if($this->vq_leads->get_is_customer_id_exists($vq_lead_customer_id) && $vq_lead_customer_id != $data['vq_lead']->customer_id) {
					//	throw new Exception("Customer Number $vq_lead_customer_id is already assigned to another lead.");
				//	}

				}


				$this->vq_leads->update($data['vq_lead']->id, array('customer_id' => $vq_lead_customer_id));
				$word = $vq_lead_customer_id ? 'updated' : 'cleared';
				set_flash_message("Lead customer number $word successfully.");

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('website_visitor_vq/vq_lead_customer_id_dlg', $data, TRUE));
	}


 function delete() {
	 $id = $this->input->post('id');
	 $vq_lead = ($id != '') ? $this->vq_leads->get_by_pk($id) : null;

	 if (is_null($vq_lead) ) {
		 return respond_error('Invalid dataset identifier.');
	 }



	 $this->vq_leads->update($id, array('is_deleted'=>VALUE_YES));
	 //clean up
	 $max_api_ts = $this->vq_leads->get_latest_api_ts();
	 $this->vq_leads->delete_by_api_ts($max_api_ts);


	 set_flash_message('Lead record deleted successfully.');

	 return respond_success();
 }



 function toggle_potential() {

	 $id = $this->input->post('vq_lead_id');
	 $value = $this->vq_leads->get_is_potential_value($id);
	 $new_value = $value ==  VALUE_YES ? VALUE_NO : VALUE_YES;
	 $this->vq_leads->update ($id, array("is_potential" => $new_value));


	 return respond_success($new_value == VALUE_YES ? 'Yes': 'No');
 }


 function delete_selected() {
	 $this->load->helper('automated');
	 $key = $this->input->post('key');

	 $selected_entity_ids = get_selected_entity_ids($key);

	 foreach ($selected_entity_ids  as $id) {
		 $this->vq_leads->update($id, array('is_deleted'=>VALUE_YES));
	 }

	 //clean up
	 $max_api_ts = $this->vq_leads->get_latest_api_ts();
	 $this->vq_leads->delete_by_api_ts($max_api_ts);

	 clear_selected_entity_ids($key);

  if(!empty($selected_entity_ids)) {
		set_flash_message('Lead records deleted successfully.');
	}


	 return respond_success();
 }


 function edit_vq_lead($id="") {
	 $data = get_page_data();
	 $data['vq_lead'] =  $id ? $this->vq_leads->get_by_pk($id) : null;
	 if(is_null($data['vq_lead'])) {
			 respond_error("Something failed, lead details can not be found.");
	 }

	 $data['edit_action'] = true;

	 $is_completed = $this->input->post('is_completed');
	 $vq_lead_agent_action_rules = $this->config->item('vq_lead_agent_action_rules');
	 if ($is_completed == VALUE_YES) {
		 $vq_lead_agent_action_rules = $vq_lead_agent_action_rules.'|required';
	 }


	 $this->form_validation->set_rules('customer_id', 'customer id', $this->config->item('vq_lead_customer_id_rules'));
	 $this->form_validation->set_rules('postcode', 'postcode', $this->config->item('vq_lead_postcode_rules'));
	 $this->form_validation->set_rules('address', 'address', $this->config->item('vq_lead_address_rules'));
	 $this->form_validation->set_rules('agent_action', 'agent action', $vq_lead_agent_action_rules);
	 $this->form_validation->set_rules('contact_name', 'contact name', $this->config->item('vq_lead_contact_name_rules'));
	 $this->form_validation->set_rules('job_title', 'job title', $this->config->item('vq_lead_job_title_rules'));

	 $this->form_validation->set_rules('has_linkedin_profile', 'linkedin profile', "trim|numeric");



	 try {
		 if ($this->form_validation->run()) { // validation ok
			 $vq_lead_customer_id = $this->input->post('customer_id');

			 if($vq_lead_customer_id) {
				 if(!$this->customers->get_is_id_exists($vq_lead_customer_id) ) {
					 	throw new Exception ("Invalid customer number.");
				 }
				// if($this->vq_leads->get_is_customer_id_exists($vq_lead_customer_id) && $vq_lead_customer_id != $data['vq_lead']->customer_id) {
					 //	throw new Exception ("Customer Number $vq_lead_customer_id is already assigned to another lead.");
				 //}

			 }
			 $values = array();
			 $values['customer_id'] = $vq_lead_customer_id;
			 $values['postcode'] = $this->input->post('postcode');
			 $values['address'] = $this->input->post('address');
			 $values['agent_action'] = $this->input->post('agent_action');
			 $values['contact_name'] = $this->input->post('contact_name');
			 $values['job_title'] = $this->input->post('job_title');
			 $values['has_linkedin_profile'] = $this->input->post('has_linkedin_profile');
			 $values['is_completed'] = $is_completed;



			 $this->vq_leads->update($data['vq_lead']->id, $values);
			 set_flash_message("VQ lead updated successfully.");

			 respond_success();

		 }
	 } catch (exception $excep) {
		 $data['errors'][] = $excep->getMessage();
	 }
	 respond_success($this->load->view('vq_lead/vq_lead_dlg', $data, TRUE));
 }


}


/* End of file Ajax_vq_lead.php */
