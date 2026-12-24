<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 17, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_leadinfo extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('customers');
		$this->load->model('leadinfo_details');
		$this->load->helper('stannp');

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}

	function edit_customer($id="") {
		$data = get_page_data();
		$data['leadinfo'] =  $id ? $this->leadinfo_details->get_by_pk($id) : null;

		//can not be moved to try block as the dialog template expects non-null leadinfo
		if(is_null($data['leadinfo'])) {
				respond_error("Something failed, lead details can not be found.");
		}


  	$this->form_validation->set_rules('leadinfo_customer_id', 'lead customer id', $this->config->item('leadinfo_details_customer_id_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$leadinfo_customer_id = $this->input->post('leadinfo_customer_id');


				if($leadinfo_customer_id) {
					if(!$this->customers->get_is_id_exists($leadinfo_customer_id) ) {
						throw new Exception("Invalid customer number.");
					}


				}


				$this->leadinfo_details->update($data['leadinfo']->id, array('customer_id' => $leadinfo_customer_id));
				$word = $leadinfo_customer_id ? 'updated' : 'cleared';
				set_flash_message("Leadinfo customer number $word successfully.");

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('website_visitor_leadinfo/leadinfo_customer_id_dlg', $data, TRUE));
	}


	function edit_catalog_note($id="") {
		$data = get_page_data();
		$data['leadinfo'] =  $id ? $this->leadinfo_details->get_by_pk($id) : null;

		//can not be moved to try block as the dialog template expects non-null leadinfo
		if(is_null($data['leadinfo'])) {
				respond_error("Something failed, lead details found.");
		}

		$data['templates'] = stannp_list_templates();


  	$this->form_validation->set_rules('catalog_note', 'catalog_note', $this->config->item('leadinfo_details_catalog_note_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$catalog_note = $this->input->post('catalog_note');

				$this->leadinfo_details->update($data['leadinfo']->id, array('catalog_note' => $catalog_note ));
				$word = $catalog_note ? 'updated' : 'cleared';
				set_flash_message("Leadinfo catalog note $word successfully.");

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('website_visitor_leadinfo/leadinfo_catalog_note_dlg', $data, TRUE));
	}


 function delete() {
	 $id = $this->input->post('id');
	 $leadinfo = ($id != '') ? $this->leadinfo_details->get_by_pk($id) : null;

	 if (is_null($leadinfo) ) {
		 return respond_error('Invalid dataset identifier.');
	 }



	 $this->leadinfo_details->delete($id);


	 set_flash_message('Lead record deleted successfully.');

	 return respond_success();
 }



 function toggle_potential() {

	 $id = $this->input->post('leadinfo_id');
	 $value = $this->leadinfo_details->get_is_potential_value($id);
	 $new_value = $value ==  VALUE_YES ? VALUE_NO : VALUE_YES;
	 $this->leadinfo_details->update ($id, array("is_potential" => $new_value));


	 return respond_success($new_value == VALUE_YES ? 'Yes': 'No');
 }


 function delete_selected() {
	 $this->load->helper('automated');
	 $key = $this->input->post('key');

	 $selected_entity_ids = get_selected_entity_ids($key);

	 foreach ($selected_entity_ids  as $id) {
		 $this->leadinfo_details->delete($id);
	 }


	 clear_selected_entity_ids($key);

  if(!empty($selected_entity_ids)) {
		set_flash_message('Leadinfo records deleted successfully.');
	}


	 return respond_success();
 }


 function edit_leadinfo($id="") {
	 $data = get_page_data();
	 $data['leadinfo'] =  $id ? $this->leadinfo_details->get_by_pk($id) : null;
	 if(is_null($data['leadinfo'])) {
			 respond_error("Something failed, lead details can not be found.");
	 }

	 $data['edit_action'] = true;

	 $is_completed = $this->input->post('is_completed');
	 $leadinfo_agent_action_rules = $this->config->item('leadinfo_details_agent_action_rules');
	 if ($is_completed == VALUE_YES) {
		 $leadinfo_agent_action_rules = $leadinfo_agent_action_rules.'|required';
	 }


	 $this->form_validation->set_rules('customer_id', 'customer id', $this->config->item('leadinfo_details_customer_id_rules'));
	 $this->form_validation->set_rules('postcode', 'postcode', $this->config->item('leadinfo_details_postcode_rules'));
	 $this->form_validation->set_rules('address', 'address', $this->config->item('leadinfo_details_address_rules'));
	 $this->form_validation->set_rules('agent_action', 'agent action', $leadinfo_agent_action_rules);
	 $this->form_validation->set_rules('contact_name', 'contact name', $this->config->item('leadinfo_details_contact_name_rules'));
	 $this->form_validation->set_rules('job_title', 'job title', $this->config->item('leadinfo_details_job_title_rules'));

  $this->form_validation->set_rules('has_linkedin_profile', 'linkedin profile', "trim|numeric");


	 try {
		 if ($this->form_validation->run()) { // validation ok
			 $leadinfo_customer_id = $this->input->post('customer_id');

			 if($leadinfo_customer_id) {
				 if(!$this->customers->get_is_id_exists($leadinfo_customer_id) ) {
					 	throw new Exception ("Invalid customer number.");
				 }


			 }
			 $values = array();
			 $values['customer_id'] = $leadinfo_customer_id;
			 $values['postcode'] = $this->input->post('postcode');
			 $values['address1'] = $this->input->post('address');
			 $values['agent_action'] = $this->input->post('agent_action');
			 $values['contact_name'] = $this->input->post('contact_name');
			 $values['job_title'] = $this->input->post('job_title');
			 $values['is_completed'] = $is_completed;
			 $values['has_linkedin_profile'] = $this->input->post('has_linkedin_profile');



			 $this->leadinfo_details->update($data['leadinfo']->id, $values);
			 set_flash_message("Leadinfo updated successfully.");

			 respond_success();

		 }
	 } catch (exception $excep) {
		 $data['errors'][] = $excep->getMessage();
	 }
	 respond_success($this->load->view('leadinfo/leadinfo_details_dlg', $data, TRUE));
 }


}


/* End of file Ajax_leadinfo.php */
