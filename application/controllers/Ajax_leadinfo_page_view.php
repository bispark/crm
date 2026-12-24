<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 21, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_leadinfo_page_view extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('leadinfo_page_views');

	}
	function toggle_page_view_review() {

		$page_view_id = $this->input->post('id');
		$page_view =  $this->leadinfo_page_views->get_by_pk($page_view_id);
		$value = $page_view->is_reviewed;
		$new_value = $value ==  VALUE_YES ? VALUE_NO : VALUE_YES;
		$this->leadinfo_page_views->update ($page_view_id, array("is_reviewed" => $new_value));


		return respond_success();
	}

 function delete() {
	 $data = get_page_data();



	 $id = $this->input->post('id');
	 $page_view = ($id != '') ? $this->leadinfo_page_views->get_by_pk($id) : null;

	 if (is_null($page_view) ) {
		 return respond_error('Invalid dataset identifier.');
	 }

	 $this->leadinfo_page_views->delete($id);


	 set_flash_message('Page view deleted successfully.');



	 return respond_success();
 }

}


/* End of file Ajax_leadinfo_page_view.php */
