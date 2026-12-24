<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on July 17, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_order_file extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
	}


	function refresh_order_uploads() {
		$this->load->helper('order_upload');

		try {
			order_upload_extract_from_emails();

		} catch (Exception $e) {
				$msg = "Error in  refresh_order_uploads : ".$e->getMessage();
				loge($msg);
				respond_error($msg);
		}


		respond_success();

	}

}

/* End of file Ajax_order_file.php */
