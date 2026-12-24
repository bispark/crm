<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on February 06, 2025
*
* Bispark Software Services
* www.bispark.com
*/

class Ajax_call_log extends CI_Controller {

	function __construct() {
		parent :: __construct();
		check_logged_in(true);

		$this->load->model('call_logs');
		$this->load->model('live_calls');
		$this->load->model('user_live_calls');
		$this->load->model('call_plus_forms');
		$this->load->model('customers');
		$this->load->model('enquiries');
		$this->load->model('users');

		$this->load->helper('cloudtalk');
		$this->load->helper('call_plus');

	}

	function refresh() {
		$ids_str = $this->input->post('ids_str');
		$ids =  array_filter(array_map("trim", @explode(",",$ids_str)));

		if (!$ids || empty($ids) ) {
			return respond_error('No call logs to refresh.');
		}
		$ids = array_map("trim",$ids);
		$n_success = 0;
		try {
			foreach ($ids as $call_id) {
				refresh_call_log_by_id($call_id);
				$n_success++;
			}

			$str = $n_success > 1 ? 'logs' : 'log';
			set_flash_message("$n_success call $str updated.");

		} catch (exception $excep) {
			respond_error($excep->getMessage());
		}
		respond_success('refresh');
	}

	function delete() {
		$this->load->model('notes');
		$data = get_page_data();



		$id = $this->input->post('id');
		if(!$id || !$this->call_logs->get_is_id_exists($id)) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->call_logs->set_deleted(
			$id
		)) {
			return  respond_error('Error while deleting the call log.');
		}

		$note_id = $this->call_logs->get_note_id($id);

		if($note_id) {
			$this->notes->delete($note_id);
		}

		set_flash_message('Call log deleted successfully.');
		return respond_success();
	}

	function get_cloudtalk_notification () {
		try {
			//clean up ended calls
			$this->live_calls->cleanup();
			$started_call = $this->live_calls->get_latest_started();

			if($started_call) {
				$my_live_call = $this->user_live_calls->get_by_user_id_live_call_id(get_user_id(), $started_call->id);
				if(is_null($my_live_call)) {

					$values = array();
					$values['live_call_id'] = $started_call->id;
					$values['user_id'] = get_user_id();
				//	$values['is_calling_notified'] = VALUE_YES;
					$id = $this->user_live_calls->create($values);
					return $this->_respond_call_started($started_call);
				}
				else if($my_live_call->is_calling_notified == VALUE_NO) {
					return $this->_respond_call_started($started_call);
				}
			}


			$answered_call = $this->live_calls->get_latest_answered();
			if($answered_call) {

				if($this->_get_is_my_answered_call($answered_call)) {

					$my_live_call = $this->user_live_calls->get_by_user_id_live_call_id(get_user_id(), $answered_call->id);
					if(is_null($my_live_call)) {

						$values = array();
						$values['live_call_id'] = $answered_call->id;
						$values['user_id'] = get_user_id();
						$values['is_answering_notified'] = VALUE_YES;
						$id = $this->user_live_calls->create($values);

						return $this->_respond_call_answered($answered_call);
					}
					else if($my_live_call->is_answering_notified == VALUE_NO) {
					//	loge("found answered call ".$answered_call->call_uuid);
						$this->user_live_calls->update($my_live_call->id, array('is_answering_notified' => VALUE_YES));
					//	loge("fBEFORE RESP call 2");
						return $this->_respond_call_answered($answered_call);
					}


				}
			}
		}
		catch (exception $excep) {
			loge("get_cloudtalk_notification - user: ".get_email()." Error: ".$excep->getMessage());
		}

		respond_success(json_encode(array()));

	}

	function close_cloudtalk_notification() {
		$call_uuid = $this->input->post('call_uuid');
		$live_call_id = $this->live_calls->get_id_by_call_uuid($call_uuid);
		if($live_call_id) {
				$my_live_call = $this->user_live_calls->get_by_user_id_live_call_id(get_user_id(), $live_call_id);
				if(!is_null($my_live_call)) {
					$this->user_live_calls->update($my_live_call->id, array('is_calling_notified' => VALUE_YES));
				}
		}


		respond_success($call_uuid);
	}


/*
 private function _get_is_call_plus_allowed() {
	 $call_plus_users = $this->config->item('call_plus_users');
	 $my_email = strtolower(get_email());
	 if (in_array($my_email, array_map('strtolower', $call_plus_users))) {
        return true;
    }
		return false;
 }*/

	private function _get_is_my_answered_call ($call) {
		if($call->agent_first_name || $call->agent_last_name ||  $call->agent_email) {
			$agent_user_id = $this->users->get_id_by_first_name_last_name_email($call->agent_first_name, $call->agent_last_name, $call->agent_email);
			//it is the agents call session


			if ($agent_user_id && $agent_user_id == get_user_id()) {
				/*if($this->_get_is_call_plus_allowed()) {
					return true;
				}*/
				if(get_allow_call_plus()) {
					return true;
				}

			}

		}
		return false;
	}


	private function _respond_call_started($started_call) {
		$is_minimal = true;
		$details = array('phone'=>$started_call->phone);
		$customer_id = $this->_get_customer_id_by_phone($started_call->phone);
		if($customer_id) {
			$details = $this->_get_customer_details($customer_id, $started_call->phone, $is_minimal);
		}
		else {
			$enquiry_id = $this->_get_enquiry_id_by_phone($started_call->phone);
			if($enquiry_id) {
				$details = $this->_get_enquiry_details($enquiry_id, $started_call->phone, $is_minimal);
			}

		}

		$call_details = array_merge($details, array('call_uuid' => $started_call->call_uuid));
		respond_success(json_encode($call_details));

	}

	private function _respond_call_answered ($answered_call) {

		$call_plus_form = $this->call_plus_forms->get_by_call_uuid($answered_call->call_uuid);
		$details = array( 'phone'=>$answered_call->phone);

		if(is_null($call_plus_form)) {
			$is_minimal = false;
			$customer_id = $this->_get_customer_id_by_phone($answered_call->phone);
			if($customer_id) {
				$details = $this->_get_customer_details($customer_id, $answered_call->phone, $is_minimal);
			}
			else {
				$enquiry_id = $this->_get_enquiry_id_by_phone($answered_call->phone);
				if($enquiry_id) {
					$details = $this->_get_enquiry_details($enquiry_id, $answered_call->phone, $is_minimal);
				}

			}

			$values = array();
			$values['user_id'] = get_user_id();
			$values['call_uuid'] = $answered_call->call_uuid;
			$values['called_number'] = $answered_call->phone;
			$values = array_merge($values, $details);

			$values['is_new_customer'] =  (!isset($details['customer_id']) || !$details['customer_id']) ? VALUE_YES : VALUE_NO;
			$values['is_pending'] = VALUE_YES;

			$this->call_plus_forms->create($values);

		}
		logi("_respond_call_answered: launching call plus form for agent: ".get_email());
		respond_success(json_encode(
			array(
				'call_uuid' => $answered_call->call_uuid,
				'call_plus_url' => site_url('call_plus/edit/'.$answered_call->call_uuid)
			)
		));

	}

	private	 function _get_customer_details($customer_id, $called_phone, $is_minimal=true) {
		$customer = null;
		$cols = $is_minimal ? array('company', 'email','job_title','first_name','last_name') : array();
		if($customer_id) {
			$customer = $this->customers->get_by_pk($customer_id, $cols);
		}



		$basic = array();
		$basic['phone'] = $called_phone;
		$basic['customer_id'] = $customer_id ? $customer_id : 0;
		$basic['enquiry_id']  = 0;
		$basic['email'] = $customer && isset($customer->email)?  $customer->email : '';
		$basic['job_title'] = $customer && isset($customer->job_title)?  $customer->job_title : '';
		$basic['company'] = $customer && isset($customer->company)?  $customer->company : '';
	//	$basic['contact_name'] =$customer && isset($customer->first_name) ? ucwords_null($customer->first_name. " ".$customer->last_name): '';
		$basic['first_name'] =$customer && isset($customer->first_name) ? ucwords_null($customer->first_name): '';
		$basic['last_name'] =$customer && isset($customer->last_name) ? ucwords_null($customer->last_name): '';


		$additional = array();
		if(!$is_minimal && !is_null($customer)) {

			$additional = get_customer_call_plus_details_except_phone($customer);

			$additional['phone'] = $called_phone;
			if($customer->phone != $called_phone) { //customer has only one nmuber
				$additional['phone'] = $customer->phone ;
				$additional['phone2'] = $called_phone;
			}



		}


		return array_merge( $basic,  $additional);

	}

	private	 function _get_enquiry_details($enquiry_id, $phone, $is_minimal=true) {
		$enquiry = null;
		$cols = $is_minimal ? array('company', 'email','job_title','contact_name') : array();
		if($enquiry_id) {
			$enquiry = $this->enquiries->get_by_pk($enquiry_id, $cols);
		}



		$basic = array();
		$basic['phone'] = $phone;
		$basic['customer_id'] = 0;
		$basic['enquiry_id'] = $enquiry_id ? $enquiry_id : 0;
		$basic['email'] = $enquiry && isset($enquiry->email)?  $enquiry->email : '';
		if(get_is_mock_email($basic['email'])) {
			$basic['email'] = "";
		}
		$basic['job_title'] = $enquiry && isset($enquiry->job_title)?  $enquiry->job_title : '';
		$basic['company'] = $enquiry && isset($enquiry->company)?  $enquiry->company : '';
		//$basic['contact_name'] =$enquiry && isset($enquiry->contact_name) ? ucwords_null($enquiry->contact_name): '';
		$contact_name = $enquiry && isset($enquiry->contact_name) ? ucwords_null($enquiry->contact_name): '';
		$arr = @explode(" ", $contact_name);
		$basic['first_name'] = count($arr) > 0 ? $arr[0]: '';
		$basic['last_name'] = count($arr) > 1 ? $arr[1]: '';


		$additional = array();
		if(!$is_minimal && !is_null($enquiry)) {
			$additional = get_enquiry_call_plus_details($enquiry);
		}


		return array_merge( $basic,  $additional);

	}
	private function _get_customer_id_by_phone($phone) {
		return $this->customers->get_customer_id_by_phone_approx($phone);
	}
	private function _get_enquiry_id_by_phone($phone) {
		return $this->enquiries->get_enquiry_id_by_phone_approx($phone);
	}

}

/* End of file ajax_call_log.php */
