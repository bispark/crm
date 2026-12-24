<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 17, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_auto_lapsed_catalog extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('settings');
		$this->load->model('customers');
		$this->load->model('catalog_flows');
		$this->load->model('catalog_flow_templates');
		$this->load->helper('automated');
		$this->load->helper('catalog');




		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

		$this->required_customer_fields = array('id', 'catalog_flow_template_id', 'last_catalog_flow_template_id', 'catalog_flow_schedule_date', 'last_catalog_flow_catalog_ts', 'mercedes', 'man', 'volvo', 'daf', 'scania', 'iveco', 'renault');

	}


	function edit_customer_catalog_flow($customer_id) {
		$data = get_page_data();
		$data['is_bulk_update'] = false;
		$data['customer_id'] = $customer_id;
		$data['customer'] =  $customer_id ? $this->customers->get_by_pk($customer_id, $this->required_customer_fields): null;

		if(is_null($data['customer'])) {
				respond_error("Something failed, customer dataset can not be found.");

		}

		$data['catalog_flow_template'] = null;
		$data['next_catalog_flow_template'] = null;
		//$data['selected_catalog_flow_id'] = $this->settings->get_value(Settings:: AUTO_LAPSED_CUSTOMER_catalog_FLOW_ID);
		$data['selected_catalog_flow_id'] = '';
		$data['next_schedule_ts'] = 0;

		if(!is_null($data['customer'])) {
			if($data['customer']->catalog_flow_template_id) {
				$data['catalog_flow_template'] = $this->catalog_flow_templates->get_by_pk($data['customer']->catalog_flow_template_id);
				$data['selected_catalog_flow_id'] =  !is_null($data['catalog_flow_template'])? $data['catalog_flow_template']->catalog_flow_id : '';
			}

		//	if($data['customer']->last_catalog_flow_template_id) {
				$data['next_catalog_flow_template'] = get_next_catalog_flow_template($data['customer']);
				//respond_error("Something failed, customer dataset can not be found.".print_r($data['customer'], true));
			//	}
			 $data['next_schedule_ts'] = get_next_schedule_ts_excluding_weekend($data['customer']->last_catalog_flow_catalog_ts);
		}

		$data = $this->_init_edit($data);

		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['catalog_flow_template_id'] = $this->input->post('catalog_flow_template_id');
				if($data['use_suggested_catalog_flow_template'] && !is_null($data['next_catalog_flow_template']) ) {
					$values['catalog_flow_template_id'] = $data['next_catalog_flow_template']->id;
				}



				$values['catalog_flow_schedule_date'] = $this->input->post('catalog_flow_schedule_date');
				if($data['use_suggested_schedule_date'] && $data['next_schedule_ts'] > 0) {
					$values['catalog_flow_schedule_date'] = date('Y-m-d', $data['next_schedule_ts']);
				}


				$this->customers->update($customer_id, $values);

				$data['message'] = 'Customer details updated successfully.';



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('auto_lapsed_catalog/customer_catalog_flow_dlg', $data, TRUE));
	}

	function edit_customer_catalog_flow_bulk($CBX_VALUE_KEY) {
		$data = get_page_data();
		$data['is_bulk_update'] = true;
		$data['customer_id'] = "";
		$data['customer'] =   null;


		$data['catalog_flow_template'] = null;
		$data['next_catalog_flow_template'] = null;
		//$data['selected_catalog_flow_id'] = $this->settings->get_value(Settings:: AUTO_LAPSED_CUSTOMER_catalog_FLOW_ID);
		$data['selected_catalog_flow_id'] = '';

		$data = $this->_init_edit($data);

		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['catalog_flow_template_id'] = $this->input->post('catalog_flow_template_id');


				$values['catalog_flow_schedule_date'] = $this->input->post('catalog_flow_schedule_date');

				$selected_customer_ids = get_selected_entity_ids($CBX_VALUE_KEY);

				$errors = array();

	      foreach ($selected_customer_ids as $customer_id) {
					try {
						if($data['use_suggested_catalog_flow_template'] || $data['use_suggested_schedule_date']) {
							$customer = $this->customers->get_by_pk($customer_id, $this->required_customer_fields);

							if($data['use_suggested_catalog_flow_template']) {
								$next_catalog_flow_template = get_next_catalog_flow_template($customer);
								if(is_null($next_catalog_flow_template)) {
									$errors[] = "Customer# $customer_id, no catalogue flow template suggested.";

								}
								else {
									$values['catalog_flow_template_id'] = $next_catalog_flow_template->id;
								}

							}

							if($data['use_suggested_schedule_date'] ) {
								$next_schedule_ts = get_next_schedule_ts_excluding_weekend($customer->last_catalog_flow_catalog_ts);
								$values['catalog_flow_schedule_date'] = date('Y-m-d', $next_schedule_ts);
							}
						}

						$this->customers->update($customer_id, $values);
					}
					catch (exception $excep) {
						$errors[] = $excep->getMessage();
					}

	      }
				$data['message'] = 'Customer details updated successfully.';
				if(!empty($errors)) {
					$data['message'] = $data['message'] . "<br>".@implode(", ", $errors);
				}

				set_flash_message($data['message']);

				respond_success();
			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('auto_lapsed_catalog/customer_catalog_flow_dlg', $data, TRUE));
	}

	function _init_edit($data) {
		$data['catalog_flows'] = $this->catalog_flows->list_records(0, '', 'name', 'asc');

		foreach ($data['catalog_flows'] as $catalog_flow) {
			$catalog_flow->templates = $this->catalog_flow_templates->list_records(0, '', 'priority', 'asc', $catalog_flow->id);
		}


		if(!$data['selected_catalog_flow_id'] ) {
			foreach ($data['catalog_flows'] as $catalog_flow) {
				if($catalog_flow->is_default == VALUE_YES) {
					$data['selected_catalog_flow_id'] = $catalog_flow->id;
				}
			}

		}

		$this->form_validation->set_rules('use_suggested_catalog_flow_template', 'user suggested catalogue flow template', 'trim|numeric');
		$this->form_validation->set_rules('use_suggested_schedule_date', 'use suggested schedule date', 'trim|numeric');


		$data['use_suggested_catalog_flow_template']= $this->input->post('use_suggested_catalog_flow_template');


		if (!$data['use_suggested_catalog_flow_template']) {
			$this->form_validation->set_rules('catalog_flow_id', 'catalogue flow', $this->config->item('auto_lapsed_catalog_flow_id_rules'));
			$this->form_validation->set_rules('catalog_flow_template_id', 'catalogue flow message template', $this->config->item('auto_lapsed_catalog_flow_template_id_rules'));

		}

		$data['use_suggested_schedule_date'] = $this->input->post('use_suggested_schedule_date');
		if(!$data['use_suggested_schedule_date']) {
			$this->form_validation->set_rules('catalog_flow_schedule_date', 'catalogue flow schedule date', $this->config->item('auto_lapsed_catalog_flow_schedule_date_rules'));
		}

  	return $data;
	}


	function toggle_customers_setting() {
		$this->load->model('settings');
		$settings_key = $this->input->post('settings_key');


		$value = $this->settings->get_value($settings_key);
		$new_value = ($value == VALUE_YES) ? VALUE_NO: VALUE_YES;

		$this->settings->set_value($settings_key, $new_value);
		return respond_success($new_value);
	}

}

/* End of file Ajax_auto_lapsed_catalog.php */
