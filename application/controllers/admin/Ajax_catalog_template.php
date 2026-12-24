<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 21, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_catalog_template extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);

		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('catalog_templates');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['catalog_template'] = $id ?  $this->catalog_templates->get_by_pk($id) : null;
		if(is_null(	$data['catalog_template'])) {
			return respond_error('Invalid dataset, no such category template found.');
		}


		$this->form_validation->set_rules('vehicle_make_id', 'vehicle make', 'trim');



		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['vehicle_make_id'] = $this->input->post('vehicle_make_id');
				$this->catalog_templates->update($id, $values);
				$data['message'] = 'Catalogue template updated successfully.';



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/catalog_template/catalog_template_dlg', $data, TRUE));
	}


		function delete() {
			$data = get_page_data();



			$id = $this->input->post('id');
			$data['catalog_template'] = ($id != '') ? $this->catalog_templates->get_by_pk($id) : null;

			if (is_null($data['catalog_template']) ) {
				return respond_error('Invalid dataset identifier.');
			}


			if (!$this->catalog_templates->delete(
					 $id
				)) {
				return  respond_error('Error while deleting the Catalogue template.');
			}

			set_flash_message('Catalogue template records deleted successfully.');
			return respond_success();
		}



}

/* End of file ajax_catalog_template.php */
