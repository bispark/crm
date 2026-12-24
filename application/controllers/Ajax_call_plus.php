<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on October 29, 2025
*
* Bispark Software Services
* www.bispark.com
*/

class Ajax_call_plus extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_agent_or_manager_or_admin(true);
		$this->load->model('customers');
		$this->load->model('call_plus_forms');
		$this->load->helper('call_plus');
	}

	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$call_plus_form= ($id != '') ? $this->call_plus_forms->get_by_pk($id) : null;

		if (is_null($call_plus_form) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->call_plus_forms->delete(
			$id
		)) {
			return  respond_error('Error while deleting the Call plus form.');
		}

		set_flash_message('Call plus form deleted successfully.');
		return respond_success();
	}

	function update_call_plus_form() {
		$customer_id = $this->input->post('customer_id');
		$call_uuid = $this->input->post('call_uuid');
		$customer = null;
		try {
			$call_plus_form = $call_uuid ? $this->call_plus_forms->get_by_call_uuid($call_uuid) : null;

			if (is_null($call_plus_form) ) {
				return respond_error('Invalid call plus form identifier.');
			}
			//all coulmns in the entity are required!
			$customer = $this->customers->get_by_pk($customer_id);

			if (is_null($customer) ) {
				return respond_error('Invalid customer identifier.');
			}
			$details = get_customer_call_plus_details_except_phone($customer);
			$details['email'] = $customer->email;
			$details['job_title'] = $customer->job_title;
			//$details['contact_name'] = ucwords_null($customer->first_name. " ".$customer->last_name);
			$details['first_name'] = ucwords_null($customer->first_name);
			$details['last_name'] = ucwords_null($customer->last_name);
			$details['company'] = ucwords_null($customer->company);

			$called_phone = $call_plus_form->phone;
			$details['phone'] = $called_phone;
			if($customer->phone != $called_phone) { //customer has only one nmuber
				$details['phone'] = $customer->phone ;
				$details['phone2'] = $called_phone;
			}
			/*
			 if($customer->phone2 ) {

				 if($customer->phone2 == $called_phone ) {
					  $details['phone'] = $customer->phone ;
 					  $details['phone2'] = $called_phone ;
				 }
				 else {
 					 $details['phone2'] = $customer->phone2;
				 }
			 }
			 */



			$this->call_plus_forms->update($call_plus_form->id, $details);

		} catch (exception $excep) {
			$error_message = "Error while updating call plus from: ".$excep->getMessage();
			return respond_error($error_message);
		}
		set_flash_message('Call plus form updated with customer details ~ '.$customer->company);
		return respond_success();
	}

	function search_customer() {
		$data = get_page_data();
		$term = $this->input->post('term');

		$data['call_uuid'] = $this->input->post('call_uuid');

		if(!$term) {
			return  respond_error('Input a search term to find customers.');
		}
		$data['customers'] = array();
		try {
			$from_ts="";
			$to_ts="";
			$cols = array(); //array('id', 'company', 'first_name', 'last_name', 'email', 'phone', 'phone2');
			$criteria= "";
			$skip_excludes = false;
			$data['customers'] = $this->customers->list_records(0, 10,  'company', 'desc', $term, $from_ts, $to_ts, $cols, $criteria, $skip_excludes);

		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}


		respond_success($this->load->view('call_plus/customer_search/customer_list_view', $data, TRUE));
	}


	//////////////////////////



	function clear_reg_data() {
		$data = get_page_data();
		$search_text = "";
		$make = "";
		$model = "";
		$year = "";
		respond_success(json_encode(get_reg_data_block($data, $search_text, $make, $model, $year)));
	}

	//$reg_number = "YA66XKW";
	// $vin_number = "WDB96342320077581"; //WBA3Y32080D458721// NLTRJTK7R01000036
	//make - MERCEDES-BENZ, year 2016
	function search_reg_data() {
		$data = get_page_data();
		$search_text = $this->input->post('search_text');
		$make = $this->input->post('make');
		$model = $this->input->post('model');
		$year = $this->input->post('year');

		if(!$search_text && !$make && !$model && !$year) {
			return  respond_error('Input a search term - registration number or chassis number.');
		}
		$data['link_taget'] = "_blank";

		respond_success(json_encode(get_reg_data_block($data, $search_text, $make, $model, $year)));
	}

}

/* End of file Ajax_call_plus.php */
