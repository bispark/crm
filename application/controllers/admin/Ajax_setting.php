<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 28, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_setting extends CI_Controller {

	function __construct() {
		parent :: __construct();

		//check_manager_or_admin(true);
		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');

		$this->load->model('customers');
		$this->load->model('items');
		$this->load->model('excluded_parts');
		$this->load->model('parts_summary');
		$this->load->model('subcategory_urls');
		$this->load->model('shipments');
		$this->load->model('settings');

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	function toggle_customer_exclude() {
		check_manager_or_admin(true);
		$customer_id = $this->input->post('customer_id');
		$value = $this->customers->get_exclude_value($customer_id);
		$new_value = $value ==  VALUE_YES ? VALUE_NO : VALUE_YES;
		$this->customers->update ($customer_id, array("exclude" => $new_value));


		return respond_success();
	}

	function toggle_order_item_exclude() {
		check_manager_or_admin(true);
		$item_id = $this->input->post('item_id');
		$value = $this->items->get_exclude_value($item_id);
		$new_value = $value ==  VALUE_YES ? VALUE_NO : VALUE_YES;
		$this->items->update ($item_id, array("exclude" => $new_value));


		return respond_success();
	}

	function toggle_part_number_exclude() {
		check_manager_or_admin(true);
		$part_number = $this->input->post('part_number');
		if($this->excluded_parts->get_is_part_number_exists($part_number)) {
			$this->excluded_parts->delete_by_part_number($part_number);
		}
		else {
			$this->excluded_parts->create_if_not_exist ($part_number);
		}

		return respond_success();
	}

	function toggle_tracking_number_exclude() {
		check_manager_or_admin(true);
		$tracking_number = $this->input->post('tracking_number');
		$shipment = $this->shipments->get_by_tracking_number($tracking_number);
		if(!is_null($shipment)) {
			$new_value = $shipment->is_excluded == VALUE_YES ? VALUE_NO : VALUE_YES;
			$this->shipments->update ($shipment->id, array("is_excluded" => $new_value));
		}

		return respond_success();
	}

	function refresh_crm($time_in_hours=0, $refresh_type='all') {
		check_manager_or_admin(true);
		$this->load->helper('fixably');
		$this->load->helper('aftership');
		$this->load->helper('cloudtalk');
		$this->load->helper('vq');
		$this->load->helper('mailchimp');
		$this->load->helper('twilio');
		if( $time_in_hours < 0 || $time_in_hours > 120) {
				respond_error("Duration (hours) should be positive, can not exceed 120.");
		}

		$refresh_status_val = $this->settings->get_value(Settings::REFRESH_CRM_REQUEST_STATUS);
		if(!$refresh_status_val) {
			$refresh_status_val = Settings:: JOB_NONE;
		}

		if($refresh_status_val != Settings:: JOB_NONE) {
			$word = ($refresh_status_val == Settings:: JOB_PENDING)? 'pending.' : 'in progress.';
			respond_error("A refresh operation is $word");
		}


		$this->settings->set_value(Settings::REFRESH_CRM_REQUEST_HRS, $time_in_hours);
		$this->settings->set_value(Settings::REFRESH_CRM_REFRESH_TYPE, $refresh_type);

		$this->settings->set_value(Settings::REFRESH_CRM_REQUEST_STATUS, Settings:: JOB_PENDING);

		respond_success("CRM refresh ($refresh_type) will commence soon.");


	}

	function edit_parts_summary($id = '') {
		check_manager_or_admin(true);
		$data = get_page_data();

		$data['parts_summary'] = $id ?  $this->parts_summary->get_by_pk($id) : null;

		if(is_null($data['parts_summary'])) {
				respond_error ("No such parts found.");
		}




		$this->form_validation->set_rules('warranty_time', 'warranty time', $this->config->item('parts_summary_warranty_time_rules'));
		$this->form_validation->set_rules('repair_time', 'repair time', $this->config->item('parts_summary_repair_time_rules'));
		$this->form_validation->set_rules('never_use_default_time', 'never use default time', 'trim');



		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['warranty_time'] = $this->input->post('warranty_time');
				$values['repair_time'] = $this->input->post('repair_time');

				$never_use_default_time = $this->input->post('never_use_default_time');
				$values['never_use_default_time'] = ($never_use_default_time == 1) ? VALUE_YES: VALUE_NO;

				$this->parts_summary->update($id, $values);
				$data['message'] = 'Productive times updated successfully.';




				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/setting/parts_summary/parts_summary_dlg', $data, TRUE));
	}

	function edit_subcategory_url($id = '') {
		check_manager_or_admin(true);
		$data = get_page_data();

		$data['subcategory_url'] = $id ?  $this->subcategory_urls->get_by_pk($id) : null;

		if(is_null($data['subcategory_url'])) {
				respond_error ("No such subcategory found.");
		}




		$this->form_validation->set_rules('url', 'subcategory url', $this->config->item('subcategory_url_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['url'] = $this->input->post('url');

				$this->subcategory_urls->update($id, $values);
				$data['message'] = 'Subcategory URL updated successfully.';




				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/setting/subcategory_url/subcategory_url_dlg', $data, TRUE));
	}



	function refresh_order() {
		check_manager_or_admin(true);
		$this->load->model('orders');
		$this->load->helper('fixably');

		$order_id = $this->input->post('order_id');

		if( !$order_id ) {
				respond_error("refresh_order: Invalid order number.");
		}
		if(  !$this->orders->get_is_id_exists($order_id)) {
				respond_error("refresh_order: No such order exists: $order_id ");
		}

		try {
				refresh_orders($order_id);
		} catch (Exception $e) {
				$msg = "Error in  refresh_order $order_id: ".$e->getMessage();
				respond_error($msg);
		}


		respond_success("$order_id refreshed successfully.");


	}

	function toggle_expanded_note_id() {
		check_non_engineer_logged_in(true);
		$this->load->helper('workflow');
		$note_id = $this->input->post('note_id');
		if($note_id) {
			workflow_toggle_expanded_note_id($note_id);
		}

		return respond_success(@implode(",", workflow_get_expanded_note_ids()));

	}



}

/* End of file ajax_setting.php */
