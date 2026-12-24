<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on October 22, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_core_product_group extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->model('core_product_groups');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['core_product_group'] = $id ?  $this->core_product_groups->get_by_pk($id) : null;

		$data['edit_action'] = $data['core_product_group'] ?  true : false;




		$this->form_validation->set_rules('name', 'name', $this->config->item('core_product_group_name_rules'));
		$this->form_validation->set_rules('description', 'description', $this->config->item('core_product_group_description_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();

				$values['name'] = $this->input->post('name');
				$values['description'] = $this->input->post('description');



				if (!$data['edit_action']) {

					$id = $this->core_product_groups->create($values);
					if(!$id) {
						throw new Exception ("Error while creating Core product group");
					}
					$data['message'] = 'Core product group created successfully.';
				}
				else {
					$this->core_product_groups->update($id, $values);
					$data['message'] = 'Core product group updated successfully.';
				}



				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/core_product_group/core_product_group_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['core_product_group'] = ($id != '') ? $this->core_product_groups->get_by_pk($id) : null;

		if (is_null($data['core_product_group']) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if (!$this->core_product_groups->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the Core product group.');
		}



		set_flash_message('Core product group records deleted successfully.');
		return respond_success();
	}



}

/* End of file ajax_core_product_group.php */
