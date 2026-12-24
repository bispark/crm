<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on December 2u, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_part extends CI_Controller {

	function __construct() {
		parent :: __construct();

	}

	function set_is_on_website($arg="") {
		$this->load->model('parts');
		$part_number = $this->input->post('part_number');
		$is_on_website = $this->input->post('is_on_website');


		$this->parts->update_by_part_number ($part_number, array("is_on_website" => $is_on_website));


		return respond_success();

	}

}

/* End of file Ajax_part.php */
