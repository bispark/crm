<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on March 30, 2026
*
* Bispark Software Services
* www.bispark.com
*/

class Ajax_repair_request extends CI_Controller {

	function __construct() {
		parent :: __construct();


		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('repair_requests');
		$this->load->model('orders');
		$this->load->model('customers');
		$this->load->model('campaign_messages');
		$this->load->model('message_templates');
		$this->load->model('shipments');
		$this->load->model('settings');
		$this->load->helper('campaign');
		$this->load->helper('repair_request');
		$this->load->helper('fixably');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	function set_t_and_c_acceptance() {
		$data = get_page_data();
		$is_t_and_c_accepted = $this->input->post('is_t_and_c_accepted');
		$uid = $this->input->post('uid');
		$repair_request= $uid ? $this->repair_requests->get_by_uid($uid) : null;
		if(is_null($repair_request)) {
			$is_error = true;
			set_flash_message("set_t_and_c_acceptance: No repair request form found.", $is_error);
			respond_error('Something failed: No repair request form found.');
		}
		$t_c_accepted = $is_t_and_c_accepted == 'true' ? VALUE_YES : VALUE_NO;
		$t_c_accept_ts = $is_t_and_c_accepted == 'true' ? time() : 0;
		$this->repair_requests->update($repair_request->id, array(
			't_c_accepted' => $t_c_accepted,
			't_c_accept_ts' => $t_c_accept_ts
		));


		return respond_success("is_t_and_c_accepted $is_t_and_c_accepted");
	}


	function send_repair_request_form($order_id="") {
		check_non_engineer_logged_in(true);
		$data = get_page_data();
		$data['order_id'] =$order_id;

		$repair_request = ($order_id != '') ? $this->repair_requests->get_by_order_id($order_id) : null;


		if (is_null($repair_request) ) {
			$id = register_repair_request($order_id);
			$repair_request = $this->repair_requests->get_by_pk($id);
			if (is_null($repair_request) ) {
				return respond_error("Something failed: could not register repair request form for order id: $order_id");
			}
		}
		$data['repair_request'] = $repair_request;
		$customer_id = $this->orders->get_customer_id($repair_request->order_id);
		$data['default_customer_email'] = $this->customers->get_email($customer_id);

		$message_template_id = $this->settings->get_value(Settings::REPAIR_REQUEST_FORM_SENDER_TEMPLATE_ID);
		if(!$message_template_id) {
			return respond_error("No form sender template found.");
		}



		$this->form_validation->set_rules('email', 'email', $this->config->item('send_repair_request_email_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$email = $this->input->post('email');

				$key_val_assoc = array();

				$link_url = site_url('repair_request/index/'.$repair_request->uid);
				$key_val_assoc['[[repair_request_form_link]]'] = '<a target="_blank" href="'.$link_url.'">'.$link_url.'</a>';

				$tracking_number = $this->shipments->get_tracking_number_by_order_id($order_id);
				$key_val_assoc['[[tracking_number]]'] = $tracking_number;
				$key_val_assoc['[[order_number]]']  = $order_id;

				$ret = $this->_create_repair_request_email($customer_id, $message_template_id, $key_val_assoc);

				//array('campaign_message_id_assoc'=> $campaign_message_id_assoc, 'invalid_email_errors' => $invalid_email_errors, 'invalid_customer_ids' => $invalid_customer_ids);

				if(!empty($ret['invalid_email_errors']) || !empty($ret['invalid_customer_ids']) ) {
					$error_message = 'Something failed: '.@implode(", ", array_merge($ret['invalid_email_errors'], $ret['invalid_customer_ids']));

					loge("send_repair_request_form ".$error_message);
					return respond_error($error_message);
				}
				if(count($ret['campaign_message_id_assoc']) <= 0) {
					return respond_error("Something failed: could not send the repair request form.");
				}
				$arr = $ret['campaign_message_id_assoc'][0];
				$campaign_message_id = $arr['campaign_message_id'];

				$custom_values = array( 'custom_key' => Repair_requests::CAMPAIGN_MESSAGE_CUSTOM_KEY, 'custom_value' => $repair_request->id);
				if($email) {
					$custom_values['to_email'] = $email;
					//	$this->campaign_messages->update($campaign_message_id, array('to_email' => $email));
				}
				$this->campaign_messages->update($campaign_message_id, $custom_values);

				$this->repair_requests->update($repair_request->id, array('campaign_message_id' => $campaign_message_id, 'preferred_email'=>$email));
				set_flash_message('Repair request form scheduled for sending.');
				try {


						fixably_upload_ups_label_to_fixably($order_id, $tracking_number);
						logi("send_repair_request_form: UPS label for $order_id, uploaded to Fixably.");
				} catch (exception $excep) {
						loge("send_repair_request_form: Error while uploading UPS label for $order_id: ".$excep->getMessage());
				}


				return respond_success();



			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}


		respond_success($this->load->view('collections/repair_request/send_repair_request_dlg', $data, TRUE));
	}


	function _create_repair_request_email($customer_id, $message_template_id, $key_val_assoc = array()) {
		$from_name = get_first_name();
		$from_email = get_email();
		$is_scheduled = false;
		$schedule_date = date('Y-m-d');
		$schedule_hour = get_default_schedule_hour();
		$campaign_id = get_one_one_campaign_id(get_user_id(), get_first_name(),$from_name,  $from_email, $is_scheduled, $schedule_date, $schedule_hour);

		$enquiry_ids= array();
		$sender_id = "";
		return create_campaign_message($campaign_id, $message_template_id, array($customer_id), $enquiry_ids, $sender_id, $key_val_assoc);
	}





}

/* End of file ajax_repair_request.php */
