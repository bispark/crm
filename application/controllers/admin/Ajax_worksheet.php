<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_worksheet extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);

		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('worksheets');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	function delete() {
		$data = get_page_data();


		$id = $this->input->post('id');
		$data['worksheet'] = ($id != '') ? $this->worksheets->get_by_pk($id) : null;

		if (is_null($data['worksheet']) ) {
			return respond_error('Invalid dataset identifier.');
		}




		if (!$this->worksheets->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the worksheet.');
		}

		set_flash_message('Worksheet  deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_worksheet.php */
