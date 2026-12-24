<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on February 01, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_missed_opportunity extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('missed_opportunities');
		$this->load->model('customers');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['missed_opportunity'] = $id ?  $this->missed_opportunities->get_by_pk($id) : null;

		$data['edit_action'] = $data['missed_opportunity'] ?  true : false;



		$this->form_validation->set_rules('customer_id', 'customer number', $this->config->item('missed_opportunity_customer_id_rules'));
		$this->form_validation->set_rules('part_description', 'part description', $this->config->item('missed_opportunity_part_description_rules'));
		$this->form_validation->set_rules('fault', 'fault', $this->config->item('missed_opportunity_fault_rules'));
		$this->form_validation->set_rules('company', 'company', $this->config->item('missed_opportunity_company_rules'));
		$this->form_validation->set_rules('vehicle', 'vehicle', $this->config->item('missed_opportunity_vehicle_rules'));
		$this->form_validation->set_rules('phone', 'phone', $this->config->item('missed_opportunity_phone_rules'));
		$this->form_validation->set_rules('contact_name', 'customer name', $this->config->item('missed_opportunity_contact_name_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['customer_id'] = $this->input->post('customer_id');

				$customer = $values['customer_id'] ? $this->customers->get_by_pk($values['customer_id']) : null;

				$values['part_description'] = $this->input->post('part_description', false);
				$values['fault'] = $this->input->post('fault');

				$values['company'] = $this->input->post('company');

				$values['vehicle'] = $this->input->post('vehicle');
				$values['phone'] = $this->input->post('phone');
				$values['contact_name'] = $this->input->post('contact_name');


				if($customer) {
					if(!$values['company']) {
						$values['company'] = $customer->company;
					}
					if(!$values['contact_name']) {
						$values['contact_name'] = $customer->first_name? $customer->first_name : '';
						if($customer->last_name) {
								$values['contact_name'] = $values['contact_name'] . " ".$customer->last_name;
						}
					
					}
					if(!$values['phone']) {
						$values['phone'] = $customer->phone;
					}

				}


				if (!$data['edit_action']) {
					$values['user_id'] = get_user_id();

					$ret = $this->missed_opportunities->create($values);


					if(!$ret) {
						throw new Exception ("Error while creating the opportunity");
					}


					$data['message'] = 'Opportunity created successfully.';
				}
				else {

					$this->missed_opportunities->update($id, $values);
					$data['message'] = 'Opportunity updated successfully.';
				}



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('missed_opportunity/missed_opportunity_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['missed_opportunity'] = ($id != '') ? $this->missed_opportunities->get_by_pk($id) : null;

		if (is_null($data['missed_opportunity']) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->missed_opportunities->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the opportunity.');
		}

		set_flash_message('Opportunity deleted successfully.');



		return respond_success();
	}




}

/* End of file ajax_missed_opportunity.php */
