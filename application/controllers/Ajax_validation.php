<?php
/*
 * Created on May 21, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_validation extends CI_Controller {

	function __construct() {
		parent :: __construct();
	}

	function validate_input() {
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$field_name = $this->input->post('control_name');

		$field_label = $this->input->post('control_label');
		$field_rule = $this->input->post('control_rule');


		$this->user_validation->set_rules($field_name, $field_label, $field_rule);

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		if ($this->user_validation->run()) {
			echo "ok";
		} else {
			echo $this->user_validation->error($field_name);
		}
	}
}
