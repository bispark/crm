<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 15, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_contact extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in();
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('contacts');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function add_new_contact_with_phone($phone) {
		$id = '';
		$phone = str_replace( "plus", '+',$phone);
		return $this->edit($id, $phone);
	}
	function edit($id = '', $default_phone='') {
		$data = get_page_data();

		$data['contact'] = $id ?  $this->contacts->get_by_pk($id) : null;

		$data['edit_action'] = $data['contact'] ?  true : false;

		$data['default_phone'] = $default_phone;




		$this->form_validation->set_rules('email', 'email', $this->config->item('contact_email_rules'));
		$this->form_validation->set_rules('first_name', 'first name', $this->config->item('contact_first_name_rules'));
		$this->form_validation->set_rules('last_name', 'last name', $this->config->item('contact_last_name_rules'));
		$this->form_validation->set_rules('company', 'company', $this->config->item('contact_company_rules'));
		$this->form_validation->set_rules('phone', 'phone', $this->config->item('contact_phone_rules'));

		$this->form_validation->set_rules('address1', 'address (1)', $this->config->item('contact_address1_rules'));
		$this->form_validation->set_rules('address2', 'address (2)', $this->config->item('contact_address2_rules'));
		$this->form_validation->set_rules('city', 'city', $this->config->item('contact_city_rules'));

		$this->form_validation->set_rules('state', 'state', $this->config->item('contact_state_rules'));
		$this->form_validation->set_rules('postcode', 'postcode', $this->config->item('contact_postcode_rules'));
		$this->form_validation->set_rules('country', 'country', $this->config->item('contact_country_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['email'] = $this->input->post('email');
				$values['first_name'] = $this->input->post('first_name');
				$values['last_name'] = $this->input->post('last_name');
				$values['company'] = $this->input->post('company');
				$values['phone'] = $this->input->post('phone');

				$values['address1'] = $this->input->post('address1');
				$values['address2'] = $this->input->post('address2');
				$values['city'] = $this->input->post('city');

				$values['state'] = $this->input->post('state');
				$values['postcode'] = $this->input->post('postcode');
				$values['country'] = $this->input->post('country');

				if(!$data['edit_action']) {
						$values['can_delete'] = VALUE_YES;
				}

				if($data['contact'] && $data['contact']->can_delete == VALUE_NO) {
					$values['email'] = $data['contact']->email;
				}







				if (!$data['edit_action']) {

					$ret = $this->contacts->create($values);
					if(!$ret) {
						throw new Exception ("Error while creating contact");
					}
					$data['message'] = 'Contact created successfully.';
				}
				else {
					$this->contacts->update($id, $values);
					$data['message'] = 'Contact updated successfully.';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		$data['col_lg'] = "col-lg-12";
		$data['id_prefix'] = 'contact';
		$data['included_script'] = $this->load->view('address_search/script_address_search', $data, true);
		$data['search_block'] = $this->load->view('address_search/search_block', $data, TRUE);
		respond_success($this->load->view('contact/contact_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();


		$id = $this->input->post('id');
		$data['contact'] = ($id != '') ? $this->contacts->get_by_pk($id) : null;

		if (is_null($data['contact']) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if ($data['contact']->can_delete == VALUE_NO ) {
			return respond_error('Can not delete this record.');
		}


		if (!$this->contacts->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the contact.');
		}

		set_flash_message('Contact  deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_contact.php */
