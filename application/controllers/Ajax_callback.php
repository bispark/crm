<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on July 29, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_callback extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->model('customers');
		$this->load->model('enquiries');
		$this->load->model('notes');
		$this->load->model('enquiry_notes');

		$this->load->library('form_validation');
		$this->load->library('user_validation');

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;


	}

	function edit_customer_or_enquiry_callback_note($tab_type="") {
		$data = get_page_data();
		$data['tab_type'] = $tab_type;

		$data['callback_note_option'] = $this->input->post('callback_note_option');
		if(!$data['callback_note_option']) {
			$data['callback_note_option'] = CALLBACK_NOTE_BY_CUSTOMER_ID;
		}



		if($data['callback_note_option'] ==CALLBACK_NOTE_BY_CUSTOMER_ID) {
			$this->form_validation->set_rules('customer_id', 'customer number', $this->config->item('callback_note_customer_id_rules'));
		}
		else {
			$this->form_validation->set_rules('enquiry_id', 'enquiry Id', $this->config->item('callback_note_enquiry_id_rules'));

		}

		$this->form_validation->set_rules('text', 'text', $this->config->item('callback_note_text_rules'));
		$this->form_validation->set_rules('callback_required', 'callback required', "trim|numeric");


	try {
		if ($this->form_validation->run()) { // validation ok

			$note_text = $this->input->post('text');
			$callback_required = $this->input->post('callback_required') ? VALUE_YES : VALUE_NO;
			$ret = null;

			if($data['callback_note_option'] ==CALLBACK_NOTE_BY_CUSTOMER_ID) {
				$customer_id = $this->input->post('customer_id');
				if(!$this->customers->get_is_id_exists($customer_id)) {
					throw new Exception ("Error while creating callback note ~ invalid  customer number: $customer_id.");
				}
				$ret = $this->notes->create(array('user_id' => get_user_id(), 'customer_id' => $customer_id, 'text'=>$note_text, 'callback_required'=>$callback_required));
			}
			else {

				$enquiry_id_str = $this->input->post('enquiry_id');
				$enquiry_id = get_enquiry_id_from_formatted($enquiry_id_str);
				if(!$this->enquiries->get_is_id_exists($enquiry_id)) {
					throw new Exception ("Error while creating callback note ~ invalid enquiry Id: $enquiry_id_str.");
				}
				$ret = $this->enquiry_notes->create(array('user_id' => get_user_id(), 'enquiry_id' => $enquiry_id, 'text'=>$note_text, 'callback_required'=>$callback_required));

			}

			if(!$ret) {
				throw new Exception ("Error while creating callback note");
			}

			$data['message'] = 'Callback note added successfully.';


			set_flash_message($data['message']);
			respond_success();
		}
	} catch (exception $excep) {
		$data['errors'][] = $excep->getMessage();
	}

	respond_success($this->load->view('callback/customer_or_enquiry_note_dlg', $data, TRUE));
}




	function toggle_callback_setting() {
		$settings_key = $this->input->post('settings_key');
		$settings_value = $this->session->userdata($settings_key);

		$new_value = !$settings_value || $settings_value == VALUE_NO ? VALUE_YES:  VALUE_NO;

		$this->session->set_userdata($settings_key, $new_value);

		return respond_success($new_value);
	}

}

/* End of file Ajax_callback.php */
