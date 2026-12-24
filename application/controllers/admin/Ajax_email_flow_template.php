<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 28, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_email_flow_template extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('email_flows');
		$this->load->model('email_flow_templates');
		$this->load->helper('template');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($email_flow_id, $id = '') {
		$data = get_page_data();

		$data['email_flow'] = $email_flow_id ?  $this->email_flows->get_by_pk($email_flow_id) : null;

		if(!$data['email_flow']) {
				throw new Exception ("Invalid email flow identifier.");
		}
		$data['email_flow_id'] = $email_flow_id;


		$data['email_flow_template'] = $id ?  $this->email_flow_templates->get_by_pk($id) : null;

		$data['edit_action'] = $data['email_flow_template'] ?  true : false;




		$this->form_validation->set_rules('priority', 'priority', $this->config->item('email_flow_template_priority_rules'));
		$this->form_validation->set_rules('message_template_id', 'message template', $this->config->item('email_flow_template_message_template_id_rules'));

		$data['selected_message_template_id'] = $this->input->post('message_template_id');

		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['priority'] = $this->input->post('priority');
				$values['email_flow_id'] = $email_flow_id;

				$values['message_template_id'] = $this->input->post('message_template_id');



				if (!$data['edit_action']) {

					$ret = $this->email_flow_templates->create($values);
					if(!$ret) {
						throw new Exception ("Error while creating Email flow template");
					}
					$data['message'] = 'Email flow template created successfully.';
				}
				else {
					$this->email_flow_templates->update($id, $values);
					$data['message'] = 'Email flow template updated successfully.';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		$data['context_template_assoc'] = get_context_template_assoc();
		respond_success($this->load->view('admin/email_flow/template/template_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['email_flow_template'] = ($id != '') ? $this->email_flow_templates->get_by_pk($id) : null;

		if (is_null($data['email_flow_template']) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->email_flow_templates->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the Email flow template.');
		}

		set_flash_message('Email flow template deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_email_flow_template.php */
