<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 09, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_fleet_detail extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('fleet_details');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($fleet_detail_id) {
		$data = get_page_data();
		$data['fleet_detail_id'] = $fleet_detail_id;
		$data['fleet_detail'] =  $this->fleet_details->get_by_pk($fleet_detail_id);
		if(is_null($data['fleet_detail'])) {
				respond_error("Something failed, fleet info  can not be found.");
		}
		$data['edit_action'] = true;




		$this->form_validation->set_rules('has_linkedin_profile', 'linkedin profile', "trim|numeric");
		$this->form_validation->set_rules('customer_id', 'customer number', $this->config->item('fleet_detail_customer_id_rules'));
		$this->form_validation->set_rules('approach', 'approach', $this->config->item('fleet_detail_approach_rules'));
		$this->form_validation->set_rules('approach_date', 'approach date', $this->config->item('fleet_detail_approach_date_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();


				$values['customer_id'] = $this->input->post('customer_id');
				$values['has_linkedin_profile'] = $this->input->post('has_linkedin_profile');
				$values['approach'] = $this->input->post('approach');
				$values['approach_date'] = $this->input->post('approach_date');

				$this->fleet_details->update($fleet_detail_id, $values);

				$data['message'] = 'Fleet info updated successfully.';



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		$data['approach_names'] = array('Catalogue', 'Email', 'Linkedin','Phone', 'SMS');

		respond_success($this->load->view('fleet_detail/fleet_detail_dlg', $data, TRUE));
	}

	function edit_approach() {
		$data = get_page_data();




		$this->form_validation->set_rules('haulier', 'haulier', $this->config->item('fleet_detail_haulier_rules'));

		$this->form_validation->set_rules('approach', 'approach', $this->config->item('fleet_detail_approach_rules'));
		$this->form_validation->set_rules('approach_date', 'approach date', $this->config->item('fleet_detail_approach_date_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok

				$haulier = $this->input->post('haulier');
				if(!$haulier) {
					throw new Exception ("Haulier to match is required.");
				}

				$values = array ();


				$values['approach'] = $this->input->post('approach');

				if($this->input->post('approach_date')) {
					$values['approach_date'] = $this->input->post('approach_date');
				}

				$this->fleet_details->update_by_matching_haulier($haulier, $values);

				$data['message'] = 'Fleet info updated successfully.';



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		$data['approach_names'] = array('Catalogue', 'Email', 'Linkedin','Phone', 'SMS');

	  $data['hauliers'] = $this->fleet_details->get_hauliers();

		respond_success($this->load->view('fleet_detail/approach_edit_dlg', $data, TRUE));
	}

	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$fleet_detail = ($id != '') ? $this->fleet_details->get_by_pk($id) : null;

		if (is_null($fleet_detail) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->fleet_details->delete(
			$id
		)) {
			return  respond_error('Error while deleting the fleet info.');
		}

		set_flash_message('Fleet info deleted successfully.');
		return respond_success();
	}


}

/* End of file Ajax_fleet_detail.php */
