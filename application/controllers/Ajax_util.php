<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on January 23, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_util extends CI_Controller {

	function __construct() {
		parent :: __construct();
		check_logged_in(true);

	}


	function toggle_nav($arg) {
		set_left_navigation_collapsed($arg);

		respond_success();


	}

	function add_holiday() {
		check_manager_or_admin(true);
		$this->load->model('holidays');

		$year =  $this->input->post('year');
		$month =  $this->input->post('month');
		if(!$year || !$month) {
				respond_error("Something failed: Year/month not defined.");
		}
		$dates = $this->input->post('dates');




		try {
			$this->holidays->delete_by_year_month($year, $month);
			if(!empty($dates)) {
				foreach (	$dates as $date_ymd) {
					$this->holidays->create_if_not_exits($date_ymd);
				}
			}


		} catch (Exception $e) {
				$msg = "Error in  add_holiday ".$e->getMessage();
				respond_error($msg);
		}


		respond_success();


	}


}

/* End of file Ajax_util.php */
