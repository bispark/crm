<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_catalog_flow extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('catalog_flows');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['catalog_flow'] = $id ?  $this->catalog_flows->get_by_pk($id) : null;

		$data['edit_action'] = $data['catalog_flow'] ?  true : false;




		$this->form_validation->set_rules('name', 'name', $this->config->item('catalog_flow_name_rules'));
		$this->form_validation->set_rules('description', 'description', $this->config->item('catalog_flow_description_rules'));
		$this->form_validation->set_rules('is_default', 'default', 'trim');


		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['name'] = $this->input->post('name');

				$values['description'] = $this->input->post('description');

				$values['is_default'] = $this->input->post('is_default') ? VALUE_YES : VALUE_NO;

				if($values['is_default'] == VALUE_YES) {
					$this->catalog_flows->clear_defaults();
				}



				if (!$data['edit_action']) {

					$id = $this->catalog_flows->create($values);
					if(!$id) {
						throw new Exception ("Error while creating Catalogue flow");
					}
					$data['message'] = 'Catalogue flow created successfully.';
				}
				else {
					$this->catalog_flows->update($id, $values);
					$data['message'] = 'Catalogue flow updated successfully.';
				}

				if($this->catalog_flows->count_defaults() <= 0) {
					$this->catalog_flows->update($id, array('is_default' => VALUE_YES));
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/catalog_flow/catalog_flow_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['catalog_flow'] = ($id != '') ? $this->catalog_flows->get_by_pk($id) : null;

		if (is_null($data['catalog_flow']) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->catalog_flows->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the Catalogue flow.');
		}

		set_flash_message('Catalogue flow records deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_catalog_flow.php */
