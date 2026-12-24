<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on April 26, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_chatgpt extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('chatgpt_queries');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}

	function delete() {
		check_admin(true);

		$data = get_page_data();
		$id = $this->input->post('id');
		$data['chatgpt_query'] = ($id != '') ? $this->chatgpt_queries->get_by_pk($id) : null;

		if (is_null($data['chatgpt_query']) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->chatgpt_queries->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the ChatGPT query.');
		}

		set_flash_message('ChatGPT query deleted successfully.');



		return respond_success();
	}

	function get_response() {
		$id = $this->input->post('id');
		$chatgpt_query = ($id != '') ? $this->chatgpt_queries->get_by_pk($id) : null;

		if (is_null($chatgpt_query) ) {
			return respond_error('Invalid dataset identifier.');
		}
		return respond_success($chatgpt_query->response);
	}


}

/* End of file ajax_chatgpt.php */
