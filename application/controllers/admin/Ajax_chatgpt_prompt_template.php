<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on October 6, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_chatgpt_prompt_template extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);

		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('chatgpt_prompt_templates');



		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['chatgpt_prompt_template'] = $id ?  $this->chatgpt_prompt_templates->get_by_pk($id) : null;

		$data['edit_action'] = $data['chatgpt_prompt_template'] ?  true : false;




		$name_rules = $data['edit_action'] ? 'chatgpt_prompt_template_edit_name_rules' : 'chatgpt_prompt_template_name_rules';
		$this->form_validation->set_rules('name', 'name', $this->config->item($name_rules));
		$this->form_validation->set_rules('content', 'content', $this->config->item('chatgpt_prompt_template_content_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['name'] = $this->input->post('name');
				$values['content'] = $this->input->post('content');



				if (!$data['edit_action']) {

					$ret = $this->chatgpt_prompt_templates->create($values);


					if(!$ret) {
						throw new Exception ("Error while creating ChatGPT prompt template");
					}


					$data['message'] = 'ChatGPT prompt template created successfully.';
				}
				else {

					$this->chatgpt_prompt_templates->update($id, $values);
					$data['message'] = 'ChatGPT prompt template updated successfully.';
				}






				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/chatgpt_prompt_template/chatgpt_prompt_template_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['chatgpt_prompt_template'] = ($id != '') ? $this->chatgpt_prompt_templates->get_by_pk($id) : null;

		if (is_null($data['chatgpt_prompt_template']) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->chatgpt_prompt_templates->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the ChatGPT prompt template.');
		}

		set_flash_message('ChatGPT prompt template deleted successfully.');



		return respond_success();
	}


}

/* End of file ajax_chatgpt_prompt_template.php */
