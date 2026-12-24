<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on June 12, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_workflow extends CI_Controller {

	function __construct() {
		parent :: __construct();
		check_logged_in(true);

		$this->load->model('orders');
		$this->load->model('settings');
		$this->load->helper('workflow');
		$this->load->helper('fixably');

	}

	function refresh_all_open_orders() {
		check_non_engineer_logged_in(true);
		if(!workflow_get_is_refresh_all_open_orders_scheduled()) {
				workflow_set_refresh_all_open_orders_scheduled();
				respond_success("Open orders refresh  will start soon.");
		}

		$job_status_val = $this->settings->get_value(Settings::CRON_1_1_STATUS);
		if( $job_status_val == Settings::JOB_INPROGRESS) {
			respond_success("Open orders refresh is in-progress.");
		}

		respond_success("Open orders refresh is already scheduled.");


	}

	function pause_resume_job() {
		$order_id = $this->input->post('order_id');
		if(!$order_id) {
			 return respond_error("Invalid job number.");
		}
		$action_name = $this->input->post('action_name');
		if(!$action_name) {
			 return respond_error("Invalid action  name.");
		}

		$custom_fields = array();
		if($action_name == 'pause_engineer') {
			$custom_fields["1st-technician-paused"] = true;
		}
		else if($action_name == 'pause_engineer2') {
			$custom_fields["2nd-technician-paused"] = true;
		}
		else if($action_name == 'resume_engineer') {
			$custom_fields["1st-technician-paused"] = false;
		}
		else if($action_name == 'resume_engineer2') {
			$custom_fields["2nd-technician-paused"] = false;
		}


		try {
			fixably_update_order($order_id, array(), $custom_fields);
		  refresh_orders($order_id);
		}
		catch (Exception $e) {
			loge("Error pause_resume_job:  ".$e->getMessage());
			return respond_error("Something failed, could not update job status.");
		}


		respond_success();

	}



	function set_job_location() {
		check_non_engineer_logged_in(true);
		if(!get_allow_goods_inward() == VALUE_YES) {
			return  respond_error('Sorry, you are not authorized to set job location.');
		}
		$order_id = $this->input->post('order_id');
		$job_location = $this->input->post('job_location');
		try {
			$this->orders->update($order_id, array('job_location' => $job_location));
			return respond_success();
		}
		catch (Exception $excep) {
 		 return  respond_error('Error while setting job location: '.$excep->getMessage());

 	 }
	}

	function set_is_summary_block_collapsed() {

		$flag = $this->input->post('is_summary_block_collapsed');
		workflow_set_is_summary_block_collpased($flag);
		return respond_success(workflow_get_is_summary_block_collpased());

	}

	function set_is_engineers_list_block_collapsed() {

		$flag = $this->input->post('is_engineers_list_block_collapsed');
		workflow_set_is_engineers_list_block_collapsed($flag);
		return respond_success(workflow_get_is_engineers_list_block_collapsed());

	}
}

/* End of file Ajax_workflow.php */
