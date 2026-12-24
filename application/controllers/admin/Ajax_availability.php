<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on February 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_availability extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('availabilities');
		$this->load->model('users');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($user_id, $default_date_ts=0, $id = '') {
		$data = get_page_data();

		$data['user'] = $user_id ? $this->users->get_by_pk($user_id) : null;
		if(is_null($data['user'] )) {
			throw new Exception ("Invalid user identifier.");
		}



		$data['availability'] = $id ?  $this->availabilities->get_by_pk($id) : null;

		$data['default_date_ts'] = $data['availability'] ? strtotime($data['availability']->date): $default_date_ts;



		$data['edit_action'] = $data['availability'] ?  true : false;




	 	if(!$data['edit_action']) {
			$this->form_validation->set_rules('date', 'date', $this->config->item('availability_date_rules'));
		}


		$this->form_validation->set_rules('hours', 'hours', $this->config->item('availability_hours_rules'));
		$this->form_validation->set_rules('status_id', 'status', 'trim|numeric');

		$availability_reason_rules = $this->config->item('availability_reason_rules');
		$status_id = $this->input->post('status_id');
		if($status_id == Availabilities:: OTHER) {
			$availability_reason_rules = $availability_reason_rules."|required";
		}

		$this->form_validation->set_rules('reason', 'reason', $availability_reason_rules);


		try {
			if ($this->form_validation->run()) { // validation ok

				$hours = $this->input->post('hours');
				$status_id = $this->input->post('status_id');
				$reason = $this->input->post('reason');
				if($status_id == Availabilities:: HOLIDAY) {
					//$hours = 0;
				}
				if($status_id != Availabilities:: OTHER) {
					$reason = '';
				}

				if (!$data['edit_action']) {
					$date_ymd = date ('Y-m-d', strtotime($this->input->post('date')));

					$ret = $this->availabilities->create_or_update($user_id, $date_ymd,  $hours, $status_id, $reason);
					if(!$ret) {
						throw new Exception ("Error while creating availability");
					}
					$data['message'] = 'Availability created successfully.';
				}
				else {

					$this->availabilities->update($id, array('hours' => $hours, 'status_id' => $status_id,	'reason' => $reason));
					$data['message'] = 'Availability updated successfully. ';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/availability/availability_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['availability'] = ($id != '') ? $this->availabilities->get_by_pk($id) : null;

		if (is_null($data['availability']) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->availabilities->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the availability.');
		}

		set_flash_message('Availability records deleted successfully.');
		return respond_success();
	}


}

/* End of file Ajax_availability.php */
