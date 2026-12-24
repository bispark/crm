<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on July 11, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_catalog_request extends CI_Controller {

	function __construct() {
		parent :: __construct();


		check_non_engineer_logged_in();
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('customers');
		$this->load->model('enquiries');
		$this->load->model('marketing_leads');
		$this->load->model('contacts');
		$this->load->model('catalog_requests');
		$this->load->model('catalog_request_reasons');
		$this->load->model('catalog_templates');
		$this->load->helper('stannp');
		$this->load->helper('catalog');



		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function add_new_catalog_request_with_customer_id($customer_id) {
		$id = '';
		return $this->edit_single($id, $customer_id);
	}

	function edit_single($id = '', $default_customer_id='') {
		$data = get_page_data();

		$data['is_single_catalog_request_type_tab'] = true;

		$data['catalog_request'] = $id ?  $this->catalog_requests->get_by_pk($id) : null;

		$data['edit_action'] = $data['catalog_request'] ?  true : false;

		$data['cemc_id'] = $default_customer_id;
		if($data['edit_action']) {
			if($data['catalog_request']->customer_id &&  $data['catalog_request']->customer_id > 0) {
				$data['cemc_id'] = $data['catalog_request']->customer_id;
			}
			else if($data['catalog_request']->enquiry_id &&  $data['catalog_request']->enquiry_id > 0) {
				$data['cemc_id'] = get_enquiry_number_formatted($data['catalog_request']->enquiry_id);
			}

			else if($data['catalog_request']->marketing_lead_id &&  $data['catalog_request']->marketing_lead_id > 0) {
				$data['cemc_id'] = get_marketing_lead_number_formatted($data['catalog_request']->marketing_lead_id);
			}
			else if($data['catalog_request']->contact_id &&  $data['catalog_request']->contact_id > 0) {
				$data['cemc_id'] = get_contact_id_formatted($data['catalog_request']->contact_id);
			}

		}
		$data['load_customer_details'] = $default_customer_id ? true : false;

		$data['templates'] = $this->catalog_templates->list_records(); //stannp_list_templates();
		if(empty($data['templates'])) {
			return respond_error("No Stannp templates found.");
		}

    $data['reasons'] = $this->catalog_request_reasons->list_names();

		$this->form_validation->set_rules('cemc_id', 'customer / enquiry / marketing lead / contact ID', 'trim');

		$this->form_validation->set_rules('name_prefix', 'title', $this->config->item('catalog_request_name_prefix_rules'));
		$this->form_validation->set_rules('first_name', 'first name', $this->config->item('catalog_request_first_name_rules'));
		$this->form_validation->set_rules('last_name', 'last name', $this->config->item('catalog_request_last_name_rules'));
		$this->form_validation->set_rules('company', 'company', $this->config->item('catalog_request_company_rules'));
		$this->form_validation->set_rules('address1', 'address (1)', $this->config->item('catalog_request_address1_rules'));
		$this->form_validation->set_rules('address2', 'address (2)', $this->config->item('catalog_request_address2_rules'));
		$this->form_validation->set_rules('city', 'city', $this->config->item('catalog_request_city_rules'));

		$this->form_validation->set_rules('state', 'state', $this->config->item('catalog_request_state_rules'));
		$this->form_validation->set_rules('postcode', 'postcode', $this->config->item('catalog_request_postcode_rules'));
		$this->form_validation->set_rules('country', 'country', $this->config->item('catalog_request_country_rules'));
		$this->form_validation->set_rules('reason', 'reason', $this->config->item('catalog_request_reason_rules'));
		$this->form_validation->set_rules('template_id[]', 'template ID', $this->config->item('catalog_request_template_id_rules'));

		$this->form_validation->set_rules('internal_reference', 'internal reference', $this->config->item('catalog_request_internal_reference_rules'));

		$this->form_validation->set_rules('is_first_class', 'first class', "trim|numeric");
		$this->form_validation->set_rules('phone', 'caller ID', $this->config->item('catalog_request_phone_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['name_prefix'] = $this->input->post('name_prefix');
				$values['first_name'] = $this->input->post('first_name');
				$values['last_name'] = $this->input->post('last_name');
				$values['company'] = $this->input->post('company');
				$values['address1'] = $this->input->post('address1');
				$values['address2'] = $this->input->post('address2');
				$values['city'] = $this->input->post('city');

				$values['state'] = $this->input->post('state');
				$values['postcode'] = $this->input->post('postcode');
				$values['country'] = $this->input->post('country');
				$values['reason'] = $this->input->post('reason');
				$values['phone'] = $this->input->post('phone');

				$values['campaign_type_id'] = CAMPAIGN_TYPE_GENERAL;

				$id_name_str_arr = $this->input->post('template_id');
				/*$arr = @explode("|", $id_name_str);
				if(count($arr) > 0) {
					$values['template_id'] = $arr[0];
				}
				if(count($arr) > 1) {
					$values['template_name'] = $arr[1];
				}*/


				$values['internal_reference'] = $this->input->post('internal_reference');
				$values['is_first_class'] = $this->input->post('is_first_class') ? VALUE_YES : VALUE_NO;

				$values['user_id'] = get_user_id();

				$values['customer_id'] = '';
				$values['enquiry_id'] = '';
				$values['marketing_lead_id'] = '';
				$values['contact_id'] = '';

				$cemc_id = $this->input->post('cemc_id');

				if ($this->customers->get_is_id_exists($cemc_id)) {
	 			 $values['customer_id'] = $cemc_id;
	 		 	}
				else {
					$enquiry_id = get_enquiry_id_from_formatted($cemc_id);
					if($this->enquiries->get_is_id_exists($enquiry_id)) {
						$values['enquiry_id'] = $enquiry_id;
					}
					else {
						$marketing_lead_id = get_marketing_lead_id_from_formatted($cemc_id);
						if($this->marketing_leads->get_is_id_exists($marketing_lead_id)) {
								$values['marketing_lead_id'] = $marketing_lead_id;
						}
						else {
							$contact_id = get_contact_id_from_formatted($cemc_id);
							if($this->contacts->get_is_id_exists($contact_id)) {
									$values['contact_id'] = $contact_id;
							}
						}

					}
				}



				if (!$data['edit_action']) {
					foreach ($id_name_str_arr as $id_name_str) {
						//return respond_error($id_name_str);
						$arr = @explode("|", $id_name_str);
						$values['template_id'] = count($arr) > 0 ?  $arr[0] : "";
						$values['template_name'] = count($arr) > 1 ?  $arr[1] :  "";
						if(!$values['template_name'] || !$values['template_id']) {
							continue;
						}
						$ret = $this->catalog_requests->create($values);
						if(!$ret) {
							throw new Exception ("Error while creating catalog request");
						}
					}


					$data['message'] = 'Catalogue request created successfully.';
				}
				else {

					foreach ($id_name_str_arr as $id_name_str) {
						//return respond_error($id_name_str);
						$arr = @explode("|", $id_name_str);
						$values['template_id'] = count($arr) > 0 ?  $arr[0] : "";
						$values['template_name'] = count($arr) > 1 ?  $arr[1] :  "";
						if(!$values['template_name'] || !$values['template_id']) {
							continue;
						}
						//only single template allowed during edit
						break;
					}
					$this->catalog_requests->update($id, $values);
					$data['message'] = 'Catalogue request updated successfully.';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		$data['col_lg'] = "col-lg-7";
		set_last_catalog_request_tab_type('single');

		$data['id_prefix'] = 'catalog_request';
		$data['included_script'] = $this->load->view('address_search/script_address_search', $data, true);
		$data['search_block'] = $this->load->view('address_search/search_block', $data, TRUE);
		$data['catalog_request_block'] = $this->load->view('catalog_request/single_catalog_request_block', $data, TRUE);

		$data['vendor_js_files'] = array(
			'bootstrap-5-multiselect/dist/js/bootstrap-multiselect.min',
		);
		$data['vendor_css_files'] = array(
			'bootstrap-5-multiselect/dist/css/bootstrap-multiselect.min'
		);

		respond_success($this->load->view('catalog_request/catalog_request_dlg', $data, TRUE));
	}

	function edit_multiple() {
		$data = get_page_data();

		$data['is_single_catalog_request_type_tab'] = false;

		$data['catalog_request'] =null;
		$data['edit_action'] =  false;
		$data['load_customer_details'] = false;



		$data['templates'] = $this->catalog_templates->list_records(); //stannp_list_templates();
		if(empty($data['templates'])) {
			return respond_error("No Stannp templates found.");
		}

    $data['reasons'] = $this->catalog_request_reasons->list_names();

		$this->form_validation->set_rules('cemc_ids', 'customer / enquiry / marketing lead / contact IDs', $this->config->item('catalog_request_multiple_cemc_id_rules'));

		$this->form_validation->set_rules('reason', 'reason', $this->config->item('catalog_request_reason_rules'));
		$this->form_validation->set_rules('template_id[]', 'template ID', $this->config->item('catalog_request_template_id_rules'));

		$this->form_validation->set_rules('is_first_class', 'first class', "trim|numeric");




		try {
			if ($this->form_validation->run()) { // validation ok
				$id_name_str_arr = $this->input->post('template_id');


				$cemc_ids = get_multiple_cemc_ids($this->input->post('cemc_ids'));
				$invalid_ids[] = array();
				foreach ($cemc_ids as $cemc_id) {
					$values =  $this->_get_entity_details_from_id($cemc_id);
					if(!$values['customer_id'] && !$values['enquiry_id'] && !$values['marketing_lead_id'] && !$values['contact_id']) {
						$invalid_ids[] = $cemc_id;
						continue;
					}



					$values['user_id'] = get_user_id();
					$values['is_first_class'] = $this->input->post('is_first_class') ? VALUE_YES : VALUE_NO;
					$values['reason'] = $this->input->post('reason');
					foreach ($id_name_str_arr as $id_name_str) {
						//return respond_error($id_name_str);
						$arr = @explode("|", $id_name_str);
						$template_id = count($arr) > 0 ?  $arr[0] : "";
						$template_name = count($arr) > 1 ?  $arr[1] :  "";
						if(!$template_name || !$template_id) {
							continue;
						}
						$values['template_name'] = $template_name;
						$values['template_id'] = $template_id;
						$ret = $this->catalog_requests->create($values);
						if(!$ret) {
							throw new Exception ("Error while creating catalog request");
						}
						$valid_ids[] =  $cemc_id;
					}



	 		 }
			 if(!empty($valid_ids)) {
				 $data['message'] = 'Catalogue request created successfully ~ '.@implode(", ", $valid_ids);
				 set_flash_message($data['message']);
 				 respond_success();
			 }
			 else if(!empty($invalid_ids)) {
				 throw new Exception ("Error while creating catalogue request, invalid IDs ~ ".@implode(", ", $invalid_ids));
			 }


			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		$data['col_lg'] = "col-lg-7";
	  set_last_catalog_request_tab_type('multiple');


		$data['catalog_request_block'] = $this->load->view('catalog_request/multiple_catalog_request_block', $data, TRUE);
		respond_success($this->load->view('catalog_request/catalog_request_dlg', $data, TRUE));
	}

	function get_entity_details () {
		$cemc_id = $this->input->post('cemc_id');

		$ret = $this->_get_entity_details_from_id($cemc_id);
		respond_success(json_encode($ret));

	}


	function delete() {
		$data = get_page_data();


		$id = $this->input->post('id');
		$data['catalog_request'] = ($id != '') ? $this->catalog_requests->get_by_pk($id) : null;

		if (is_null($data['catalog_request']) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if ($data['catalog_request']->status_id == MESSAGE_STATUS_SENT ) {
			return respond_error('Can not delete a record in sent status.');
		}


		if (!$this->catalog_requests->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the catalog_request.');
		}

		set_flash_message('Catalogue request deleted successfully.');
		return respond_success();
	}

	private function _get_entity_details_from_id($cemc_id) {
		if($cemc_id) {
			$customer = $this->customers->get_by_pk($cemc_id);
			if(!is_null($customer)) {
				return array(
					'customer_id' => $customer->id,
					'enquiry_id' => '',
					'marketing_lead_id' => '',
					'first_name' => $customer->first_name,
					'last_name' => $customer->last_name,
					'address1' => get_customer_address_line($customer),
					'address2' => '',
					'city' => get_customer_city($customer),
					'state' => get_customer_state($customer),
					'postcode' => get_customer_zip($customer),
					'country' => get_customer_country($customer),
					'company' => $customer->company
				);
			}
			$enquiry_id = get_enquiry_id_from_formatted($cemc_id);
			$enquiry = $this->enquiries->get_by_pk($enquiry_id);

			if(!is_null($enquiry)) {
				$names = $enquiry->contact_name ? @explode(" ", $enquiry->contact_name) : array();
				return array(
					'customer_id' => '',
					'enquiry_id' => $enquiry->id,
					'marketing_lead_id' => '',
					'first_name' => count($names) > 0 ? $names[0] : "",
					'last_name' => count($names) > 1 ? $names[1] : "",
					'address1' => $enquiry->address,
					'address2' => '',
					'city' => '',
					'state' => '',
					'postcode' => $enquiry->postcode,
					'country' => $enquiry->country,
					'company' => $enquiry->company
				);
			}

			$marketing_lead_id = get_marketing_lead_id_from_formatted($cemc_id);
			$marketing_lead = $this->marketing_leads->get_by_pk($marketing_lead_id);

			if(!is_null($marketing_lead)) {
				$names = $marketing_lead->contact_name ? @explode(" ", $marketing_lead->contact_name) : array();
				return array(
					'customer_id' => '',
					'enquiry_id' => '',
					'marketing_lead_id' => $marketing_lead->id,
					'first_name' => count($names) > 0 ? $names[0] : "",
					'last_name' => count($names) > 1 ? $names[1] : "",
					'address1' => $marketing_lead->address,
					'address2' => '',
					'city' => $marketing_lead->city,
					'state' => '',
					'postcode' => $marketing_lead->postcode,
					'country' => $marketing_lead->country,
					'company' => $marketing_lead->company
				);
			}

			$contact_id = get_contact_id_from_formatted($cemc_id);
			$contact = $this->contacts->get_by_pk($contact_id);

			if(!is_null($contact)) {

				return array(
					'customer_id' => '',
					'enquiry_id' => '',
					'marketing_lead_id' => '',
					'contact_id' => $contact->id,
					'first_name' => $contact->first_name,
					'last_name' => $contact->last_name,
					'address1' => $contact->address1,
					'address2' => $contact->address2,
					'city' => $contact->city,
					'state' => $contact->state,
					'postcode' => $contact->postcode,
					'country' => $contact->country,
					'company' => $contact->company
				);
			}



		}
		return array();
	}

	function toggle_hide_non_stannp_catalog_requests_setting() {
		$this->load->model('settings');

		$settings_key = Settings::CATALOG_REQUESTS_HIDE_NON_STANNP_REQUESTS;
		$value = $this->settings->get_value($settings_key);
		$new_value = ($value == VALUE_YES) ? VALUE_NO: VALUE_YES;

		$this->settings->set_value($settings_key, $new_value);
		return respond_success($new_value);
	}



}

/* End of file ajax_catalog_request.php */
