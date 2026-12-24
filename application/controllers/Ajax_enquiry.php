<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on January 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_enquiry extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('enquiries');
		$this->load->model('users');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($enquiry_id) {
		$data = get_page_data();
		$data['enquiry_id'] = $enquiry_id;
		$data['enquiry'] =  $this->enquiries->get_by_pk($enquiry_id);
		if(is_null($data['enquiry'])) {
				respond_error("Something failed, enquiry details can not be found.");
		}
		$data['edit_action'] = true;


		$is_completed = $this->input->post('is_completed');
		$enquiry_agent_action_rules = $this->config->item('enquiry_agent_action_rules');
		if ($is_completed == VALUE_YES) {
			$enquiry_agent_action_rules = $enquiry_agent_action_rules.'|required';
		}





		$this->form_validation->set_rules('has_linkedin_profile', 'linkedin profile', "trim|numeric");
		$this->form_validation->set_rules('postcode', 'postcode', $this->config->item('enquiry_postcode_rules'));
		$this->form_validation->set_rules('address', 'address', $this->config->item('enquiry_address_rules'));
		$this->form_validation->set_rules('agent_action', 'agent action', $enquiry_agent_action_rules);
		$this->form_validation->set_rules('customer_id', 'customer number', $this->config->item('enquiry_customer_id_rules'));
		$this->form_validation->set_rules('user_id', 'agent', "trim|numeric");


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['postcode'] = $this->input->post('postcode');
				$values['address'] = $this->input->post('address');
				$values['customer_id'] = $this->input->post('customer_id');
				$values['agent_action'] = $this->input->post('agent_action');




				$values['has_linkedin_profile'] = $this->input->post('has_linkedin_profile');
				$values['is_completed'] = $is_completed;

				$user_id =  $this->input->post('user_id');

				$values['user_id'] = $user_id ? $user_id : 0;


				$this->enquiries->update($enquiry_id, $values);

				$data['message'] = 'Enquiry details updated successfully.';



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		$only_active = true;
		$exclude_name = "mailchimp";
		$data['users'] = $this->users->list_records(0, '', 'first_name','asc', $exclude_name, $only_active);
		respond_success($this->load->view('enquiry/enquiry_dlg', $data, TRUE));
	}

	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$enquiry = ($id != '') ? $this->enquiries->get_by_pk($id) : null;

		if (is_null($enquiry) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->enquiries->delete(
			$id
		)) {
			return  respond_error('Error while deleting the enquiry.');
		}

		set_flash_message('Enquiry deleted successfully.');
		return respond_success();
	}

	function search_enquiry() {
		$data = get_page_data();
		$term = $this->input->post('term');
		if(!$term) {
				return  respond_error('Input a search term to find  enquiry.');
		}
		$data['enquiries'] = array();
		try {

			$data['enquiries'] = $this->enquiries->search_by_term($term);

		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}


		respond_success($this->load->view('vehicle_data/enquiry_search_list_view', $data, TRUE));
	}


 function get_enquiry_details() {
	 $details = array();
	 $address_id = $this->input->post('enquiry_id');
	 if(!$enquiry_id) {
			 return  respond_error('Invalid address identifier or the address identifier is blank.');
	 }
	 try {

		 $details = loqate_retrieve_address($enquiry_id);

	 } catch (exception $excep) {
		 return  respond_error('Error while retrieving the enquiry: '.$excep->getMessage());

	 }
	 respond_success(json_encode($details));

 }

 function set_enquiry_completion_status_filter() {

 	$completion_status_filter = $this->input->post('completion_status_filter');
 $this->session->set_userdata(Enquiries::SELECTED_COMPLETION_STATUS_FILTER_KEY, $completion_status_filter);

 	return respond_success();
 }



}

/* End of file Ajax_enquiry.php */
