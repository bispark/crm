<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on June 04, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_message_content extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('message_contents');
		$this->load->library('auth_util');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['message_content'] = $id ?  $this->message_contents->get_by_pk($id) : null;

		$data['edit_action'] = $data['message_content'] ?  true : false;

		$data['categories'] = array_filter($this->message_contents->list_categories()) ;
		$other_categores = array();
		if($data['message_content']) {
			foreach ($data['categories'] as $category) {
				if($data['message_content']->category != $category) {
					$other_categores[] = $category;
				}
			}

		}
		if(empty($other_categores)) {
			$other_categores = array('None');
		}
		$data['category_info'] = empty($data['categories']) ? '' : "Other categories: ".@implode(", ", $other_categores);



		$this->form_validation->set_rules('text', 'text', $this->config->item('message_content_text_rules'));
		$this->form_validation->set_rules('category', 'category', $this->config->item('message_content_category_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();


				$values['text'] = $this->input->post('text');
				$values['category'] = $this->input->post('category');

				$values['user_id'] = get_user_id();




				if (!$data['edit_action']) {

					$ret = $this->message_contents->create($values);


					if(!$ret) {
						throw new Exception ("Error while creating message content");
					}


					$data['message'] = 'Message content created successfully.';
				}
				else {

					$this->message_contents->update($id, $values);
					$data['message'] = 'Message content updated successfully.';
				}






				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('message_content/message_content_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$data['message_content'] = ($id != '') ? $this->message_contents->get_by_pk($id) : null;

		if (is_null($data['message_content']) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->message_contents->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the message content.');
		}

		set_flash_message('Message content deleted successfully.');



		return respond_success();
	}

	function get_content() {
		$id = $this->input->post('id');
		$message_content = ($id != '') ? $this->message_contents->get_by_pk($id) : null;

		if (is_null($message_content) ) {
			return respond_error('Invalid dataset identifier.');
		}
		return respond_success($message_content->text);
	}


}

/* End of file ajax_message_content.php */
