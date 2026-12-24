<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on July 10, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_message_template extends CI_Controller {

	function __construct() {
		parent :: __construct();

		//check_admin(true);
		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('message_templates');
		$this->load->helper('template');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['message_template'] = $id ?  $this->message_templates->get_by_pk($id) : null;

		$data['edit_action'] = $data['message_template'] ?  true : false;

		$data['categories'] = array_filter($this->message_templates->list_categories()) ;
		$data['category_info'] = empty($data['categories']) ? '' : "Other categories: ".@implode(", ", $data['categories']);



		$name_rules = $data['edit_action'] ? 'message_template_edit_name_rules' : 'message_template_name_rules';
		$this->form_validation->set_rules('name', 'name', $this->config->item($name_rules));
		$this->form_validation->set_rules('subject', 'subject', $this->config->item('message_template_subject_rules'));
		$this->form_validation->set_rules('content', 'content', $this->config->item('message_template_content_rules'));
		$this->form_validation->set_rules('category', 'category', $this->config->item('message_template_category_rules'));
		$this->form_validation->set_rules('reference', 'reference', $this->config->item('message_template_reference_rules'));
		$this->form_validation->set_rules('type_id', 'type', 'trim');
		$this->form_validation->set_rules('vehicle_make_id', 'vehicle make', 'trim');
		$this->form_validation->set_rules('context_id', 'context', 'trim');
		$this->form_validation->set_rules('call_plus_type_id', 'call plus type', 'trim');


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['name'] = $this->input->post('name');
				$values['subject'] = $this->input->post('subject');
				$values['content'] = $this->input->post('content');
				$values['category'] = $this->input->post('category');
				$values['reference'] = $this->input->post('reference');
				$values['type_id'] = $this->input->post('type_id');
				$values['vehicle_make_id'] = $this->input->post('vehicle_make_id');
				$values['context_id'] = $this->input->post('context_id');
				$values['call_plus_type_id'] = $this->input->post('call_plus_type_id');




				if (!$data['edit_action']) {

					$ret = $this->message_templates->create($values);


					if(!$ret) {
						throw new Exception ("Error while creating message_template");
					}


					$data['message'] = 'Message template created successfully.';
				}
				else {

					$this->message_templates->update($id, $values);
					$data['message'] = 'Message template updated successfully.';
				}






				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/message_template/message_template_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['message_template'] = ($id != '') ? $this->message_templates->get_by_pk($id) : null;

		if (is_null($data['message_template']) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->message_templates->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the message_template.');
		}

		set_flash_message('Message template deleted successfully.');



		return respond_success();
	}


}

/* End of file ajax_message_template.php */
