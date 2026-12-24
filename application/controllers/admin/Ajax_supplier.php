<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on January 08, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_supplier extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('suppliers');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['supplier'] = $id ?  $this->suppliers->get_by_pk($id) : null;

		$data['edit_action'] = $data['supplier'] ?  true : false;




		$this->form_validation->set_rules('email', 'email', $this->config->item('supplier_email_rules'));
		$this->form_validation->set_rules('first_name', 'first_name', $this->config->item('supplier_first_name_rules'));
		$this->form_validation->set_rules('last_name', 'last name', $this->config->item('supplier_last_name_rules'));
		$this->form_validation->set_rules('company', 'company', $this->config->item('supplier_company_rules'));
		$this->form_validation->set_rules('note', 'note', $this->config->item('supplier_note_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['email'] = $this->input->post('email');
				$values['first_name'] = $this->input->post('first_name');
				$values['last_name'] = $this->input->post('last_name');
				$values['company'] = $this->input->post('company');
				$values['note'] = $this->input->post('note');



				if (!$data['edit_action']) {

					$ret = $this->suppliers->create($values);
					if(!$ret) {
						throw new Exception ("Error while creating supplier");
					}
					$data['message'] = 'Supplier created successfully.';
				}
				else {
					$this->suppliers->update($id, $values);
					$data['message'] = 'Supplier updated successfully.';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/supplier/supplier_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['supplier'] = ($id != '') ? $this->suppliers->get_by_pk($id) : null;

		if (is_null($data['supplier']) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->suppliers->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the supplier.');
		}

		set_flash_message('Supplier records deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_supplier.php */
