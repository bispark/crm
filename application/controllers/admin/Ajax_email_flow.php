<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 27, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_email_flow extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('email_flows');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['email_flow'] = $id ?  $this->email_flows->get_by_pk($id) : null;

		$data['edit_action'] = $data['email_flow'] ?  true : false;




		$this->form_validation->set_rules('name', 'name', $this->config->item('email_flow_name_rules'));
		$this->form_validation->set_rules('description', 'description', $this->config->item('email_flow_description_rules'));
		$this->form_validation->set_rules('is_default', 'default', 'trim');


		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['name'] = $this->input->post('name');

				$values['description'] = $this->input->post('description');

				$values['is_default'] = $this->input->post('is_default') ? VALUE_YES : VALUE_NO;

				if($values['is_default'] == VALUE_YES) {
					$this->email_flows->clear_defaults();
				}



				if (!$data['edit_action']) {

					$id = $this->email_flows->create($values);
					if(!$id) {
						throw new Exception ("Error while creating Email flow");
					}
					$data['message'] = 'Email flow created successfully.';
				}
				else {
					$this->email_flows->update($id, $values);
					$data['message'] = 'Email flow updated successfully.';
				}

				if($this->email_flows->count_defaults() <= 0) {
					$this->email_flows->update($id, array('is_default' => VALUE_YES));
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/email_flow/email_flow_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['email_flow'] = ($id != '') ? $this->email_flows->get_by_pk($id) : null;

		if (is_null($data['email_flow']) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->email_flows->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the Email flow.');
		}

		set_flash_message('Email flow records deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_email_flow.php */
