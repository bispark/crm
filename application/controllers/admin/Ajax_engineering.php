<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on February 16, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_engineering extends CI_Controller {

	function __construct() {
		parent :: __construct();

	}


	function set_tab_selection() {
		$selected_job_type = $this->input->post('selected_job_type');
		$this->session->set_userdata('selected_job_type', $selected_job_type);
		return respond_success($selected_job_type);

	}
}

/* End of file Ajax_engineering.php */
