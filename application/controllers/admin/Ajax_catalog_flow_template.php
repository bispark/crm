<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_catalog_flow_template extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('catalog_flows');
		$this->load->model('catalog_flow_templates');
		$this->load->model('catalog_templates');



		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($catalog_flow_id, $id = '') {
		$data = get_page_data();

		$data['catalog_flow'] = $catalog_flow_id ?  $this->catalog_flows->get_by_pk($catalog_flow_id) : null;

		if(!$data['catalog_flow']) {
				throw new Exception ("Invalid catalogue flow identifier.");
		}
		$data['catalog_flow_id'] = $catalog_flow_id;


		$data['catalog_flow_template'] = $id ?  $this->catalog_flow_templates->get_by_pk($id) : null;

		$data['edit_action'] = $data['catalog_flow_template'] ?  true : false;




		$this->form_validation->set_rules('priority', 'priority', $this->config->item('catalog_flow_template_priority_rules'));
		$this->form_validation->set_rules('catalog_template_id', 'catalogue template', $this->config->item('catalog_flow_template_catalog_template_id_rules'));

		$data['selected_catalog_template_id'] = $this->input->post('catalog_template_id');

		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['priority'] = $this->input->post('priority');
				$values['catalog_flow_id'] = $catalog_flow_id;

				$values['catalog_template_id'] = $this->input->post('catalog_template_id');



				if (!$data['edit_action']) {

					$ret = $this->catalog_flow_templates->create($values);
					if(!$ret) {
						throw new Exception ("Error while creating Catalogue flow template");
					}
					$data['message'] = 'Catalogue flow template created successfully.';
				}
				else {
					$this->catalog_flow_templates->update($id, $values);
					$data['message'] = 'Catalogue flow template updated successfully.';
				}


				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		$data['catalog_templates'] = $this->catalog_templates->list_records();
		respond_success($this->load->view('admin/catalog_flow/template/template_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['catalog_flow_template'] = ($id != '') ? $this->catalog_flow_templates->get_by_pk($id) : null;

		if (is_null($data['catalog_flow_template']) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->catalog_flow_templates->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the Catalogue flow template.');
		}

		set_flash_message('Catalogue flow template deleted successfully.');
		return respond_success();
	}


}

/* End of file ajax_catalog_flow_template.php */
