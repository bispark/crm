<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 07, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_insurance_quote extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_manager_or_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('insurance_quotes');
		$this->load->helper('ups_capital');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}



	function confirm_quote() {
		$id = $this->input->post('id');
		$action = $this->input->post('action');

		$insurance_quote = ($id != '') ? $this->insurance_quotes->get_by_pk($id) : null;

		if (is_null($insurance_quote) ) {
			return respond_error('Invalid dataset identifier.');
		}
		if($action == "CONFIRMED") {
			if ( $insurance_quote->status_id != Insurance_quotes :: STATUS_UNCONFIRMED) {
				return respond_error('Only unconfirmed quotes can be confirmed.');
			}
		}
		else if($action == "VOID") {
			if ( $insurance_quote->status_id == Insurance_quotes :: STATUS_VOID) {
				return respond_error('Only unconfirmed & confirmed quotes can be voided.');
			}
		}
		try {
			$access_token = ups_capital_get_access_token();
			$ret = ups_capital_confirm_shipment($access_token, $insurance_quote->bill_of_landing_number, $insurance_quote->quote_id, $action);

			if($ret && isset($ret['status']) && $ret['status']) {
				$new_status_id = 0;
				if($ret['status'] == "VOID") {
					$new_status_id = Insurance_quotes :: STATUS_VOID;
					$this->insurance_quotes->update ($id, array("premium_amount"=> 0.0, "gross_premium_amount" => 0.0, "tax" => 0.0, "status_id" => $new_status_id));
				}
				else if($ret['status'] == "CONFIRMED") {
					$new_status_id = Insurance_quotes :: STATUS_CONFIRMED;
					$this->insurance_quotes->update ($id, array("status_id" => $new_status_id));
				}
				set_flash_message("Insurance quote updated successfully");
			}

		} catch (Exception $e) {
			respond_error($e->getMessage());
		}


		return respond_success();

	}

	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['insurance_quote'] = $id ? $this->insurance_quotes->get_by_pk($id) : null;

		if (is_null($data['insurance_quote']) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if($data['insurance_quote']->status_id != Insurance_quotes :: STATUS_UNCONFIRMED) {
			return respond_error('You can only delete an unconfirmed quote.');
		}


		if (!$this->insurance_quotes->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the quote.');
		}

		set_flash_message('Quote records deleted successfully.');
		return respond_success();
	}

	function confirm_all_unconfirmed() {
		$data = get_page_data();

		$messages = ups_capital_confirm_all_unconfirmed_quotes();
		if(empty($messages)) {
			set_flash_message('Quotes confirmed successfully.');
			return respond_success();

		}
		$error_message = "Something failed:\n".@implode("\n", $messages);
		respond_error($error_message);

	}


}

/* End of file Ajax_insurance_quote.php */
