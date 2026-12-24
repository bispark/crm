<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on August 04, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_session_page extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('session_pages');

	}
	function toggle_activity_review() {

		$page_id = $this->input->post('id');
		$session_page =  $this->session_pages->get_by_pk($page_id);
		$value = $session_page->is_reviewed;
		$new_value = $value ==  VALUE_YES ? VALUE_NO : VALUE_YES;
		$this->session_pages->update ($page_id, array("is_reviewed" => $new_value));


		return respond_success();
	}

 function delete() {
	 $data = get_page_data();



	 $id = $this->input->post('id');
	 $data['session_page'] = ($id != '') ? $this->session_pages->get_by_pk($id) : null;

	 if (is_null($data['session_page']) ) {
		 return respond_error('Invalid dataset identifier.');
	 }

	 $this->session_pages->delete($id);


	 set_flash_message('Session page deleted successfully.');



	 return respond_success();
 }

}


/* End of file Ajax_session_page.php */
