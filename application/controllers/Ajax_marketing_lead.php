<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on January 28, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_marketing_lead extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('marketing_leads');
		$this->load->model('import_logs');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($marketing_lead_id) {
		$data = get_page_data();
		$data['marketing_lead_id'] = $marketing_lead_id;
		$data['marketing_lead'] =  $this->marketing_leads->get_by_pk($marketing_lead_id);
		if(is_null($data['marketing_lead'])) {
				respond_error("Something failed, marketing lead details can not be found.");
		}
		$data['edit_action'] = true;




		$this->form_validation->set_rules('has_linkedin_profile', 'linkedin profile', "trim|numeric");
		$this->form_validation->set_rules('is_completed', 'completed', "trim|numeric");

		$is_completed = $this->input->post('is_completed');
		$marketing_lead_agent_action_rules = $this->config->item('marketing_lead_agent_action_rules');
		if ($is_completed == VALUE_YES) {
			$marketing_lead_agent_action_rules = $marketing_lead_agent_action_rules.'|required';
		}

		$this->form_validation->set_rules('email', 'email', $this->config->item('marketing_lead_email_rules'));
		$this->form_validation->set_rules('phone', 'phone', $this->config->item('marketing_lead_phone_rules'));
		$this->form_validation->set_rules('contact_name', 'contact name', $this->config->item('marketing_lead_contact_name_rules'));
		$this->form_validation->set_rules('job_title', 'job title', $this->config->item('marketing_lead_job_title_rules'));

		$this->form_validation->set_rules('agent_action', 'agent action', $marketing_lead_agent_action_rules);
		$this->form_validation->set_rules('customer_id', 'customer number', $this->config->item('marketing_lead_customer_id_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['email'] = $this->input->post('email');
				$values['phone'] = $this->input->post('phone');
				$values['contact_name'] = $this->input->post('contact_name');
				$values['job_title'] = $this->input->post('job_title');
				$values['customer_id'] = $this->input->post('customer_id');
				$values['agent_action'] = $this->input->post('agent_action');




				$values['has_linkedin_profile'] = $this->input->post('has_linkedin_profile');
				$values['is_completed'] = $is_completed;


				$this->marketing_leads->update($marketing_lead_id, $values);

				$data['message'] = 'Marketing lead details updated successfully.';



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('marketing_lead/marketing_lead_dlg', $data, TRUE));
	}

	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$marketing_lead = ($id != '') ? $this->marketing_leads->get_by_pk($id) : null;

		if (is_null($marketing_lead) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->marketing_leads->delete(
			$id
		)) {
			return  respond_error('Error while deleting the marketing_lead.');
		}

		set_flash_message('Marketing lead deleted successfully.');
		return respond_success();
	}

	function delete_import_log() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$import_log = ($id != '') ? $this->import_logs->get_by_pk($id) : null;

		if (is_null($import_log) ) {
			return respond_error('Invalid dataset identifier.');
		}
		$file_path = get_crm_temp_folder().$import_log->file_name;


		if (!$this->import_logs->delete(
			$id
		)) {
			return  respond_error('Error while deleting the import log.');
		}



		if (file_exists($file_path)) {
			@unlink($file_path);
		}

		set_flash_message('Import log  deleted successfully.');
		return respond_success();
	}



}

/* End of file Ajax_marketing_lead.php */
