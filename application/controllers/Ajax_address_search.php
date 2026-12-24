<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on August 01, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_address_search extends CI_Controller {

	function __construct() {
		parent :: __construct();


		check_non_engineer_logged_in();
		$this->load->helper('loqate');


	}

	function search_address() {
		$data = get_page_data();
		$term = $this->input->post('term');
		$data['id_prefix'] = $this->input->post('id_prefix');

		if(!$term) {
				return  respond_error('Input a search term to find address.');
		}
		$data['addresses'] = array();

		try {

			$data['addresses'] = loqate_find_addresses($term);

		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}


		respond_success($this->load->view('address_search/address_list_view', $data, TRUE));
	}


 function get_address_details() {
	 $details = array();
	 $address_id = $this->input->post('address_id');
	 if(!$address_id) {
			 return  respond_error('Invalid address identifier or the address identifier is blank.');
	 }
	 try {

		 $details = loqate_retrieve_address($address_id);

	 } catch (exception $excep) {
		 return  respond_error('Error while retrieving the address: '.$excep->getMessage());

	 }
	 respond_success(json_encode($details));

 }

}

/* End of file ajax_address_search.php */
