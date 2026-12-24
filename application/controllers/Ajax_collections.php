<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on August 14, 2023
*
* Bispark Software Services
* www.bispark.com
*/

class Ajax_collections extends CI_Controller {

	function __construct() {
		parent :: __construct();
		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->helper('ship24');
		$this->load->model('orders');
		$this->load->model('customers');
		$this->load->model('shipments');
		$this->load->model('trackings');
		$this->load->model('parts');
		$this->load->model('core_product_groups');
		$this->load->model('core_products');
		$this->load->model('spares_shipments');
		$this->load->model('pickups');
		$this->load->helper('ups');
		$this->load->helper('fixably');
		$this->load->helper('collection');
		$this->load->helper('core_product');

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;


	}

	function get_collection_table_block () {
		$data = get_page_data();
		$data = collection_get_collection_block_data($data);
		respond_success($this->load->view('collections/collection_table_block', $data, true));
	}

	function refresh_recent_shipments() {
		try {
			$status_ids = array($this->config->item('uk_collection_id'), $this->config->item('international_collection_id'));

			$from_ts =  time() - 90*24*60*60;
			$tracking_numbers_collections = $this->shipments->list_non_delivered_tracking_numbers($from_ts, $status_ids);
			$tracking_numbers_spares = $this->spares_shipments->list_non_delivered_tracking_numbers();

			$tracking_numbers = array_unique(array_merge($tracking_numbers_collections, $tracking_numbers_spares));
			$tracking_count = count($tracking_numbers);
			foreach ($tracking_numbers as $tracking_number) {
				refresh_tracking($tracking_number);
			}
			set_flash_message("$tracking_count Tracking  statuses updated.");


		} catch (exception $excep) {
			respond_error($excep->getMessage());
		}
		respond_success('refresh');
	}

	function edit_spares_shipment($id ="") {
		$data = get_page_data();
		$data['spares_shipment'] =  $id ? $this->spares_shipments->get_by_pk($id) : null;

		$data['edit_action'] = !is_null($data['spares_shipment']);




		$this->form_validation->set_rules('order_id', 'job number', $this->config->item('spares_shipment_order_id_rules'));
		$this->form_validation->set_rules('collection_type_id', 'collection type', $this->config->item('spares_shipment_collection_type_id_rules'));
		$this->form_validation->set_rules('company', 'company', $this->config->item('spares_shipment_company_rules'));
		$this->form_validation->set_rules('tracking_number', 'tracking number', $this->config->item('spares_shipment_tracking_number_rules'));
		$this->form_validation->set_rules('reference_date', 'reference date', $this->config->item('spares_shipment_reference_date_rules'));
		$this->form_validation->set_rules('is_royal_mail', 'royal mail', 'trim');


		try {
			if ($this->form_validation->run()) { // validation ok

				$values = array ();

				$values['order_id'] = $this->input->post('order_id');
				$values['collection_type_id'] = $this->input->post('collection_type_id');
				$values['company'] = $this->input->post('company');
				$values['tracking_number'] = $this->input->post('tracking_number');
				$values['reference_date'] = $this->input->post('reference_date');

				$values['is_completed'] = $this->input->post('is_completed');

				$values['is_royal_mail'] = VALUE_NO;
				if($this->input->post('is_royal_mail') == 1) {
					$values['is_royal_mail'] = VALUE_YES;
				}

				$spares_shipment_id = $id;
				if (!$data['edit_action']) {

					$note_txt = 'Unit / Part Ordered - '.site_url('collections/list_spares_shipments');

					if($values['order_id']) {
						$fixably_note_id = fixably_create_order_note($values['order_id'], $note_txt);
						if(!$fixably_note_id) {
							loge("edit_spares_shipment: error while creating job note.");
						}
					}
					$spares_shipment_id = $this->spares_shipments->create($values);

					if(!$spares_shipment_id) {
						throw new Exception ("Error while creating spares shipment.");
					}




					$data['message'] = 'spares shipment created successfully.';

				}
				else {

					$this->spares_shipments->update($data['spares_shipment']->id , $values);
					$data['message'] = 'spares shipment updated successfully.';
				}
				if($spares_shipment_id && $values['is_completed'] == VALUE_YES) {

						$core_product_group_id="";
						$is_completed='';
						$spare_shipment_parts = $this->core_products->list_records(0, '', 'created', 'desc', $core_product_group_id, $is_completed, $spares_shipment_id);
						foreach ($spare_shipment_parts as $core_product) {
							$this->core_products->update($core_product->id, array('is_temporary' =>VALUE_NO, 'is_completed' => $core_product->order_id ? VALUE_YES: VALUE_NO));
							if($core_product->order_id) {
								core_product_update_fixably($core_product->order_id);
							}



						}


				}


				if(/* $values['is_completed'] == VALUE_YES&&*/ $values['tracking_number'] && !$this->trackings->get_is_tracking_number_exists($values['tracking_number'])) {

					try {
						register_tracking($values['tracking_number'], $this->config->item('ship24_destination_postcode'), $values['is_royal_mail']);
					}
					catch (Exception $e) {
						loge($e->getMessage());
						//	throw new Exception ("Error while registering the tracking number.");

					}
				}
				else {
					logi("edit_spares_shipment: already tracked - ".$values['tracking_number']);
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
			$msg = "Something failed - ".$excep->getMessage();
			loge("edit_spares_shipment: ".$msg);
			respond_error($msg);
		}


		respond_success($this->load->view('collections/spares_shipment_dlg', $data, TRUE));
	}



	function delete_spares_shipment() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$spares_shipment = ($id != '') ? $this->spares_shipments->get_by_pk($id) : null;

		if (is_null($spares_shipment) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->spares_shipments->delete(
			$id
		)) {
			return  respond_error('Error while deleting the spares shipment.');
		}

		set_flash_message('Spares shipment deleted successfully.');
		return respond_success();
	}

	function edit_pickup_for_order_id($order_id="") {
		$this->order_id = $order_id;
		return $this->edit_pickup();
	}

	function edit_pickup($id ="") {
		$data = get_page_data();
		$data['pickup'] =  $id ? $this->pickups->get_by_pk($id) : null;

		$data['default_order_id'] = '';
		$data['default_collection_reference'] = '';

		$data['default_phone'] = '';
		$data['default_company'] = '';
		$data['default_contact_name'] = '';
		$data['default_address1'] = '';
		$data['default_address2'] = '';
		$data['default_country'] = 'GB';
		$data['default_state'] = '';
		$data['default_city'] = '';
		$data['default_postcode'] = '';

		if(isset($this->order_id) && $this->order_id) {
			$data['default_order_id'] = $this->order_id;
			$data['default_collection_reference'] = $this->order_id;
			$details = $this->_get_customer_details_for_order_id($this->order_id);

			$data['default_phone'] = $details['phone'];
			$data['default_company'] = $details['company'];
			$data['default_contact_name'] =$details['contact_name'];
			$data['default_address1'] = $details['address1'];
			$data['default_address2'] = $details['address2'];

			$data['default_country'] = $details['country'];
			$data['default_state'] = $details['state'];
			$data['default_city'] = $details['city'];
			$data['default_postcode'] = 	$details['postcode'];
		}

		$data['default_hr_earliest_utc'] = intval(date("H"));

		$data['default_hr_latest_utc'] = london_to_utc_hour(17);

		$data['default_min_earliest'] = round(date("i") / 5) * 5;
		$data['default_min_latest'] = 0;


		$data['edit_action'] = !is_null($data['pickup']);

		$this->form_validation->set_rules('order_id', 'job number', $this->config->item('pickup_order_id_rules'));
		$this->form_validation->set_rules('contact_name', 'contact name', $this->config->item('pickup_contact_name_rules'));
		$this->form_validation->set_rules('company', 'company', $this->config->item('pickup_company_rules'));
		$this->form_validation->set_rules('phone', 'phone', $this->config->item('pickup_phone_rules'));

		$this->form_validation->set_rules('address1', 'address (1)', $this->config->item('pickup_address1_rules'));
		$this->form_validation->set_rules('address2', 'address (2)', $this->config->item('pickup_address2_rules'));
		$this->form_validation->set_rules('city', 'city', $this->config->item('pickup_city_rules'));

		$this->form_validation->set_rules('state', 'state', $this->config->item('pickup_state_rules'));
		$this->form_validation->set_rules('postcode', 'postcode', $this->config->item('pickup_postcode_rules'));
		$this->form_validation->set_rules('country', 'country', $this->config->item('pickup_country_rules'));
		$this->form_validation->set_rules('n_packages', 'packages in collection', $this->config->item('pickup_n_packages_rules'));
		$this->form_validation->set_rules('weight_kg', 'weight (Kg)', $this->config->item('pickup_weight_kg_rules'));

		$this->form_validation->set_rules('pickup_date', 'pickup date', $this->config->item('pickup_pickup_date_rules'));
		$this->form_validation->set_rules('collection_reference', 'collection reference', $this->config->item('pickup_collection_reference_rules'));

		$this->form_validation->set_rules('hr_earliest', 'earliest hours', 'trim|numeric');
		$this->form_validation->set_rules('hr_latest', 'latest hours', 'trim|numeric');
		$this->form_validation->set_rules('min_earliest', 'earliest minutes', 'trim|numeric');
		$this->form_validation->set_rules('min_latest', 'latest_minutes', 'trim|numeric');

		$this->form_validation->set_rules('service_type_id', 'UPS service type', 'trim|numeric');


		try {
			if ($this->form_validation->run()) { // validation ok

				$values = array ();

				$values['order_id'] = $this->input->post('order_id');
				$values['contact_name'] = $this->input->post('contact_name');
				$values['phone'] = $this->input->post('phone');
				$values['company'] = $this->input->post('company');
				$values['address1'] = $this->input->post('address1');
				$values['address2'] = $this->input->post('address2');

				$values['city'] = $this->input->post('city');
				$values['state'] = $this->input->post('state');
				$values['postcode'] = $this->input->post('postcode');
				$values['country'] = $this->input->post('country');

				$values['n_packages'] = $this->input->post('n_packages');
				$values['weight_kg'] = $this->input->post('weight_kg');
				$values['pickup_date'] = $this->input->post('pickup_date');
				$values['hr_earliest'] = $this->input->post('hr_earliest');
				$values['hr_latest'] = $this->input->post('hr_latest');
				$values['min_earliest'] = $this->input->post('min_earliest');
				$values['min_latest'] = $this->input->post('min_latest');
				$values['collection_reference'] = $this->input->post('collection_reference');
				$values['service_type_id'] = $this->input->post('service_type_id');
				$values['special_instruction'] = $this->input->post('special_instruction');

				try {
					$token = ups_get_access_token();

					$earliest_collection_time_hr_min = get_2_digit_format($values['hr_earliest']).get_2_digit_format($values['min_earliest']);
					$latest_collection_time_hr_min = get_2_digit_format($values['hr_latest']).get_2_digit_format($values['min_latest']);
					$address_details = $values;
					$address_details['address_line'] = $values['address1']. " ".$values['address2'];
					$values['prn'] = ups_create_pickup($token, $values['pickup_date'], $earliest_collection_time_hr_min,  $latest_collection_time_hr_min, $values['n_packages'], $values['weight_kg'], $values['collection_reference'], $values['service_type_id'], $address_details, $values['special_instruction']);
					$values['error'] = "";
					if (!$data['edit_action']) {
						$ret = $this->pickups->create($values);
						if(!$ret) {
							throw new Exception ("Error while creating pickup.");
						}
					}
					else {
						$this->pickups->update($data['pickup']->id , $values);
					}
					$data['message'] = 'Pickup generated  successfully, PRN: '.$values['prn'];
					if($values['prn']) {
						$internal_reference = date('d.m.y', $values['pickup_date'] ? strtotime($values['pickup_date']) : time());
						$order_id = fixably_update_order($values['order_id'], array('internalReference'=>$internal_reference));
						if($order_id) {
							$this->orders->update($values['order_id'], array('collection_arranged' => VALUE_YES, 'internal_reference' => $internal_reference));
						}
					}
				}
				catch (Exception $e) {
					loge($e->getMessage());
					$values['error'] = $e->getMessage();

					throw new Exception ("Error while creating pickup: ".$e->getMessage());
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('collections/pickup_dlg', $data, TRUE));
	}

	function delete_pickup() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$pickup = ($id != '') ? $this->pickups->get_by_pk($id) : null;

		if (is_null($pickup) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->pickups->delete(
			$id
		)) {
			return  respond_error('Error while deleting the pickup.');
		}

		set_flash_message('Spares shipment deleted successfully.');
		return respond_success();
	}

	function edit_internal_reference($order_id ="") {
		$data = get_page_data();
		$data['order'] = $order_id ? $this->orders->get_by_pk($order_id, array('id', 'internal_reference')) : null;
		if(is_null($data['order'])) {
			respond_error("Invalid order number or no such order #$order_id exists.");
		}



		$this->form_validation->set_rules('internal_reference', 'internal reference', $this->config->item('collection_internal_reference_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok

					fixably_update_order($order_id, array('internalReference'=>$this->input->post('internal_reference')));
					refresh_orders($order_id);
					$data['message'] = 'Internal reference updated successfully.';

					set_flash_message($data['message']);

					respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
			$msg = "Something failed - ".$excep->getMessage();
			loge("edit_internal_reference: ".$msg);
			respond_error($msg);
		}
		respond_success($this->load->view('collections/internal_reference_dlg', $data, TRUE));
	}



	function get_address_details_for_order_id() {

		$order_id = $this->input->post('order_id');
		if(!$order_id) {
				return  respond_error('Invalid order identifier.');
		}
		$details = $this->_get_customer_details_for_order_id($order_id);

		respond_success(json_encode($details));
	}

	function toggle_collection_arranged() {
		$order_id = $this->input->post('order_id');
		if(!$order_id) {
				return  respond_error('Invalid order identifier.');
		}
		$is_collection_arranged = $this->orders->get_is_collection_arranged($order_id);


		$new_value = $is_collection_arranged ? VALUE_NO: VALUE_YES;

		$this->orders->update($order_id, array('collection_arranged'=> $new_value));
		return respond_success($new_value);
	}


	function edit_spares_shipment_part($spares_shipment_id="", $id="") {
		$data = get_page_data();

		$data['spares_shipment'] = $spares_shipment_id ? $this->spares_shipments->get_by_pk($spares_shipment_id): null;
		if(is_null($data['spares_shipment'] )) {
			respond_error("Invalid Core spares data identifier or no core such spares found. ");
		}
		$data['spares_shipment_id'] =$spares_shipment_id;

		$data['spares_shipment_part'] =  $id ? $this->core_products->get_by_pk($id) : null;

		$data['edit_action'] = !is_null($data['spares_shipment_part']);





		$this->form_validation->set_rules('part_code', 'CVE part code', $this->config->item('core_product_part_code_rules'));
		$this->form_validation->set_rules('core_product_group_id', 'core product group', $this->config->item('core_product_group_id_rules'));
		$this->form_validation->set_rules('purchase_condition_id', 'purchase condition', 'trim');



		if(	$data['edit_action']) {
			$this->form_validation->set_rules('order_id', 'job number', $this->config->item('core_product_order_id_rules'));
		}
		else {
			$this->form_validation->set_rules('quantity', 'quantity', $this->config->item('spares_shipment_part_quantity_rules'));

		}



		try {
			if ($this->form_validation->run()) { // validation ok

				$values = array ();
				$values['spares_shipment_id'] = $spares_shipment_id;
				$part_code = $this->input->post('part_code');
				$values['part_id'] = $this->parts->get_id_by_code($part_code);
				if(!$values['part_id']) {
					throw new Exception ("No such part code exists ~  $part_code ");
				}

				$values['core_product_group_id'] = $this->input->post('core_product_group_id');


				$values['purchase_condition_id'] = $this->input->post('purchase_condition_id');
				$quantity =  $this->input->post('quantity');

				$values['is_temporary'] = VALUE_YES;



				if (!$data['edit_action']) {
					$quantity = $this->input->post('quantity');
					for ($cnt = 0; $cnt < 	$quantity; $cnt++) {
							$ret = $this->core_products->create($values);
							if(!$ret) {
								throw new Exception ("Error while creating spares shipment.");
							}
					}




					$data['message'] = "Core spare part ($quantity) created successfully.";

				}
				else {
					$values['order_id'] =  $this->input->post('order_id');
					$this->core_products->update($data['spares_shipment_part']->id , $values);
					$data['message'] = 'Core spare part updated successfully.';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
			$msg = "Something failed - ".$excep->getMessage();
			loge("edit_spares_shipment_part: ".$msg);
			respond_error($msg);
		}
		 $data['core_product_groups'] = $this->core_product_groups->list_records('name', 'asc');

		respond_success($this->load->view('collections/spares_shipment_part/spares_shipment_part_dlg', $data, TRUE));

	}

	function delete_spares_shipment_part() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$spares_shipment_part = ($id != '') ? $this->core_products->get_by_pk($id) : null;

		if (is_null($spares_shipment_part) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->core_products->delete(
			$id
		)) {
			return  respond_error('Error while deleting the Core spare part.');
		}

		set_flash_message('Core spare part deleted successfully.');
		return respond_success();
	}



	private function _get_customer_details_for_order_id ($order_id) {
		$customer_id = $this->orders->get_customer_id($order_id);
		$customer = $customer_id ? $this->customers->get_by_pk($customer_id) : null;
		$details = array();
		$details['phone'] = $customer ? $customer->phone : '';
		$details['company'] = $customer ? $customer->company : '';
		$details['contact_name'] = $customer ? ucwords_null($customer->first_name. " ".$customer->last_name): '';
		$details['address1'] = $customer ? $customer->shipping_address1? $customer->shipping_address1 : $customer->billing_address1: '';
		$details['address2'] = $customer ? $customer->shipping_address2? $customer->shipping_address2 : $customer->billing_address2: '';

		$details['country'] = $customer ? get_customer_country($customer): '';
		$details['state'] = $customer ? get_customer_state($customer): '';
		$details['city'] = $customer ? get_customer_city($customer): '';
		$details['postcode'] = $customer ? get_customer_zip($customer): '';
		return $details;
	}


}

/* End of file ajax_collections.php */
