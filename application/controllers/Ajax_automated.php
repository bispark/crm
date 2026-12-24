<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on February 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Ajax_automated extends CI_Controller {

	 function __construct() {
		 parent :: __construct();

		 check_non_engineer_logged_in(true);
		 $this->load->library('form_validation');
		 $this->load->library('user_validation');

		 $error_delimiters = get_error_delimiters();
		 $this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		 //do not change this, object pointed to  form_obj is used by form_error helper!
		 $this->form_validation = $this->user_validation;

	 }

	 function unselect_all_entities() {
		 $this->load->helper('automated');
		 $key = $this->input->post('key');
		 set_selected_entity_ids(array(), $key);
		 return respond_success(get_selected_entity_ids_str($key));

	 }
	 



	 function select_all_entities() {
		 $this->load->helper('automated');

		 $entity_ids = $this->input->post('entity_ids');
		 $key = $this->input->post('key');

		 $selected_entity_ids = get_selected_entity_ids($key);

		if(!empty($entity_ids)) {
			foreach ($entity_ids as $entity_id) {
				if(!in_array($entity_id, $selected_entity_ids)) {
					$selected_entity_ids[] = $entity_id;
				}
				else {
					$selected_entity_ids = array_diff($selected_entity_ids, array($entity_id));
				}

			}

			set_selected_entity_ids($selected_entity_ids, $key);
		}

		return respond_success(get_selected_entity_ids_str($key));



	 }

	 function toggle_entity_selection() {
		 $this->load->helper('automated');

		 $entity_id = $this->input->post('entity_id');
		 $key = $this->input->post('key');

		 $selected_entity_ids = get_selected_entity_ids($key);

		 if($entity_id) {
			 if(!in_array($entity_id, $selected_entity_ids)) {
				 $selected_entity_ids[] = $entity_id;
			 }
			 else {
				 $selected_entity_ids = array_diff($selected_entity_ids, array($entity_id));
			 }
			 set_selected_entity_ids($selected_entity_ids, $key);
		 }

		 return respond_success(get_selected_entity_ids_str($key));
	 }

	 function toggle_column_show_hide_setting() {
		 $this->load->model('settings');

		 $settings_key = $this->input->post('settings_key');
		 $value = $this->settings->get_value($settings_key);
		 $new_value = ($value == VALUE_YES) ? VALUE_NO: VALUE_YES;

		 $this->settings->set_value($settings_key, $new_value);
		 return respond_success($new_value);
	 }

	 function toggle_hide_customers_setting() {
		 $this->load->model('settings');
		 $settings_key = $this->input->post('settings_key');
		 //$settings_key = Settings::LAPSED_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_EMAIL_IN_7_DAYS;
		 $value = $this->settings->get_value($settings_key);
		 $new_value = ($value == VALUE_YES) ? VALUE_NO: VALUE_YES;

		 $this->settings->set_value($settings_key, $new_value);
		 return respond_success($new_value);
	 }


	 function set_enquiries_country_filter() {
		 $this->load->helper('automated');
		$country_filter = $this->input->post('country_filter');

		automated_set_lapsed_enquiry_country_filter($country_filter);
		return respond_success();
	}


	 function toggle_hide_enquiries_having_email_address() {
		 $this->load->model('settings');

		 $settings_key = Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_EMAIL_ADDRESS;
		 $value = $this->settings->get_value($settings_key);
		 $new_value = ($value == VALUE_YES) ? VALUE_NO: VALUE_YES;

		 $this->settings->set_value($settings_key, $new_value);
		 return respond_success($new_value);
	 }

	 function toggle_hide_enquiries_having_no_email_address() {
		 $this->load->model('settings');

		 $settings_key = Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_NO_EMAIL_ADDRESS;
		 $value = $this->settings->get_value($settings_key);
		 $new_value = ($value == VALUE_YES) ? VALUE_NO: VALUE_YES;

		 $this->settings->set_value($settings_key, $new_value);
		 return respond_success($new_value);
	 }

	 function toggle_hide_enquiries_linked_to_customers() {
		 $this->load->model('settings');

		 $settings_key = Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_LINKED_TO_CUSTOMERS;
		 $value = $this->settings->get_value($settings_key);
		 $new_value = ($value == VALUE_YES) ? VALUE_NO: VALUE_YES;

		 $this->settings->set_value($settings_key, $new_value);
		 return respond_success($new_value);
	 }

	 function show_enquiry_message($id="") {
		 $data = get_page_data();
		 $data['enquiry'] = $id ?  $this->enquiries->get_by_pk($id) : null;
		 if(is_null($data['enquiry'])) {
			 respond_error("Invalid eqnuiry ID. No dataset found.");
		 }
		 respond_success($this->load->view('automated/enquiry_message_dlg', $data, TRUE));

	 }

	 function edit_lapsed_enquiry_note($enquiry_id) {
 		$data = get_page_data();
 		$data['enquiry_id'] = $enquiry_id;
 		$data['enquiry'] =  $this->enquiries->get_by_pk($enquiry_id);
 		if(is_null($data['enquiry'])) {
 				respond_error("Something failed, enquiry details can not be found.");
 		}
 		$data['edit_action'] = true;




 		$this->form_validation->set_rules('note', 'lapsed enquiry note', $this->config->item('automated_lapsed_enquiry_note_rules'));


 		try {
 			if ($this->form_validation->run()) { // validation ok



 				$values = array ();

 				$values['note'] = $this->input->post('note');

 				$this->enquiries->update($enquiry_id, $values);

 				$data['message'] = 'Enquiry note updated successfully.';



 				set_flash_message($data['message']);

 				respond_success();

 			}
 		} catch (exception $excep) {
 			$data['errors'][] = $excep->getMessage();
 		}


 		respond_success($this->load->view('automated/lapsed_enquiry_note_dlg', $data, TRUE));
 	}


 }

/* End of file Ajax_automated.php */
