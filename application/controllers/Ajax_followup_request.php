<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on September 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_followup_request extends CI_Controller {

	function __construct() {
		parent :: __construct();

		$this->load->model('users');
		$exempted_roles = array(Users::SENIOR_ENGINEER_ROLE);
		check_non_engineer_logged_in(true, $exempted_roles);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('followup_requests');

		$this->load->model('orders');
		$this->load->model('items');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['followup_request'] = $id ?  $this->followup_requests->get_by_pk($id) : null;

		$data['edit_action'] = $data['followup_request'] ?  true : false;

		$order_id =  $data['edit_action'] ? $data['followup_request']->order_id :  $this->input->post('order_id');
		$data = $this->_get_engineers_products ($data,  $order_id);




		$this->form_validation->set_rules('order_id', 'order', $this->config->item('followup_request_order_id_rules'));
		$this->form_validation->set_rules('part_number', 'part number', $this->config->item('followup_request_part_number_rules'));
		$this->form_validation->set_rules('engineer_id', 'engineer', $this->config->item('followup_request_engineer_id_rules'));
		$this->form_validation->set_rules('reason', 'reason', $this->config->item('followup_request_reason_rules'));
		$this->form_validation->set_rules('conclusion', 'conclusion', $this->config->item('followup_request_conclusion_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['order_id'] = $this->input->post('order_id');
				$values['part_number'] = $this->input->post('part_number');
				$values['engineer_id'] = $this->input->post('engineer_id');
				$values['reason'] = $this->input->post('reason');
				$values['conclusion'] = $this->input->post('conclusion');



				if (!$data['edit_action']) {

					$ret = $this->followup_requests->create($values);
					if(!$ret) {
						throw new Exception ("Error while creating followup request");
					}
					$data['message'] = 'Follow up request created successfully.';
				}
				else {
					$this->followup_requests->update($id, $values);
					$data['message'] = 'Follow up request updated successfully.';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		$data['engineer_product_select_block'] = $this->load->view('followup_request/engineer_product_select_block', $data, TRUE);
		respond_success($this->load->view('followup_request/followup_request_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['followup_request'] = ($id != '') ? $this->followup_requests->get_by_pk($id) : null;

		if (is_null($data['followup_request']) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->followup_requests->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the followup_request.');
		}

		set_flash_message('Follow up request records deleted successfully.');
		return respond_success();
	}
	function get_engineer_product_block () {
		$data = get_page_data();
		$order_id = $this->input->post('order_id');
		$data['followup_request'] = null;
		if(!$order_id) {
				return  respond_error('Input a valid order number.');
		}
		try {
			$data = $this->_get_engineers_products ($data, $order_id);

		} catch (exception $excep) {
			return  respond_error ("Something failed: ".$excep->getMessage());
		}


		respond_success($this->load->view('followup_request/engineer_product_select_block', $data, TRUE));
	}

	function _get_engineers_products ($data, $order_id) {
		$data['engineers'] = array();
		$data['items'] = array();

		//$data['followup_request'] = null;


		if($order_id) {
			$order = $this->orders->get_by_pk($order_id, array('engineer_id', 'engineer2_id'));
			if(!is_null($order)) {
				$data['engineers'] = $this->users->list_users(array($order->engineer_id, $order->engineer2_id), array('id', 'first_name', 'last_name'));
				$data['items'] =  $this->items->list_order_part_numbers_name_and_quantity($order_id,  $this->config->item("order_item_exclude_patterns"));
			}
		}
		return $data;
	}


}

/* End of file ajax_followup_request.php */
