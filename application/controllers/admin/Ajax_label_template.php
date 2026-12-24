<?php
if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on December 19, 2025
*
* Bispark Software Services
* www.bispark.com
*/

class Ajax_label_template extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);

		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('label_templates');
		$this->load->model('parts');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

		$this->name_number_separator = "@||@";


	}
	function edit($id = '') {
		$data = get_page_data();

		$data['label_template'] = $id ?  $this->label_templates->get_by_pk($id) : null;

		$data['edit_action'] = $data['label_template'] ?  true : false;




		$name_rules = $data['edit_action'] ? 'label_template_edit_name_rules' : 'label_template_name_rules';
		$this->form_validation->set_rules('name', 'name', $this->config->item($name_rules));

		$part_number_rules = $data['edit_action'] ? 'label_template_edit_part_number_rules' : 'label_template_part_number_rules';
		$this->form_validation->set_rules('part_number', 'part number', $this->config->item($part_number_rules));

		$this->form_validation->set_rules('product_name', 'product name', $this->config->item('label_template_product_name_rules'));
		$this->form_validation->set_rules('qrcode_path', 'QR code path', $this->config->item('label_template_qrcode_path_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['name'] = $this->input->post('name');
				$values['part_number'] = $this->input->post('part_number');
				$values['product_name'] = $this->input->post('product_name');
				$values['qrcode_path'] = $this->input->post('qrcode_path');
				if (!$data['edit_action']) {
					$ret = $this->label_templates->create($values);

					if(!$ret) {
						throw new Exception ("Error while creating label template");
					}
					$data['message'] = 'Label template created successfully.';
				}
				else {
					$this->label_templates->update($id, $values);
					$data['message'] = 'Label template updated successfully.';

				}
				set_flash_message($data['message']);


				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		respond_success($this->load->view('admin/label_template/label_template_dlg', $data, TRUE));
	}

	function edit_bulk($id="") {
		$data = get_page_data();

		$data['label_template'] =  null;

		$data['edit_action'] = false;

		$this->form_validation->set_rules('name', 'name', $this->config->item('label_template_name_rules'));


		$this->form_validation->set_rules('part_number', 'part number', $this->config->item('label_template_part_number_bulk_rules'));

		$this->form_validation->set_rules('product_name_with_part_number[]', 'product name', $this->config->item('label_template_product_name_rules'));
		$this->form_validation->set_rules('qrcode_path', 'QR code path', $this->config->item('label_template_qrcode_path_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok
				$values = array ();
				$values['name'] = $this->input->post('name');

				$product_name_with_part_numbers = $this->input->post('product_name_with_part_number[]');
				if(empty($product_name_with_part_numbers)) {
					throw new Exception ("Something failed, product name is missing.");
				}
				$values['qrcode_path'] = $this->input->post('qrcode_path');


				$part_numbers_skipped = array();
				$label_template_names_modified = array();

				foreach ( $product_name_with_part_numbers as  $product_name_with_part_number) {

					$arr = @explode($this->name_number_separator, $product_name_with_part_number);
					if(empty($arr) || count($arr) < 2) {
						throw new Exception ("Something failed, product name is missing: ".  $product_name_with_part_number);
					}

					$values['product_name'] = $arr[0];
					$values['part_number'] = $arr[1];

					if($this->label_templates->get_is_part_number_exists($values['part_number'])) {
						//do not allow duplicate part number in add mode
						$part_numbers_skipped[] = $values['part_number'];
						continue;

					}
					$values['name'] = $this->input->post('name'). " ~ ".$values['part_number'];

					$ret = $this->label_templates->create($values);

					if(!$ret) {
						throw new Exception ("Error while creating label template");
					}
					$label_template_names_modified[] = $values['name'];
				}

				if(!empty($label_template_names_modified)) {
					$data['message'] = "Added ".@implode(", ", $label_template_names_modified). " successfully.";
				}

				if(!empty($part_numbers_skipped)) {
					$data['message'] .= "<br>Skipped - Label templates already exist for  part numbers: ".@implode(", ", $part_numbers_skipped). ".";
				}


				set_flash_message($data['message']);

				respond_success();
			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		$data['product_name_options_block'] =  '';
		respond_success($this->load->view('admin/label_template/bulk_label_template_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['label_template'] = ($id != '') ? $this->label_templates->get_by_pk($id) : null;

		if (is_null($data['label_template']) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->label_templates->delete(
			$id
		)) {
			return  respond_error('Error while deleting the label template.');
		}

		set_flash_message('Label template deleted successfully.');



		return respond_success();
	}

	function get_product_name() {
		$part_number = $this->input->post('part_number');
		if(!$part_number) {
			// loge("Ajax_label_template: get_product_name - Error  Something failed, part name identifier not found.");
			return respond_error("");
		}
		try {
			$part = $this->parts->get_by_part_number($part_number);
			if(is_null($part)) {
				throw new Exception ("Error - invalid part number: $part_number.");
			}

			respond_success($part->name);


		} catch (exception $excep) {
			//	loge("Ajax_label_template: get_product_name - Error  ".$excep->getMessage());
			respond_error("");
		}
		return respond_success();
	}


	function _get_product_name_options_block ($part_number_pattern) {
		$parts = $this->parts->get_by_part_number_pattern($part_number_pattern);
		return $this->load->view('admin/label_template/bulk_product_name_options', array('parts'=>$parts, 'name_number_separator' => $this->name_number_separator), TRUE);
	}

	function get_product_name_bulk() {
		$part_number_pattern = $this->input->post('part_number_pattern');
		$part_number_pattern = str_replace("*", "", $part_number_pattern);
		if(!$part_number_pattern) {
			return respond_success("");
		}
		try {

			respond_success($this->_get_product_name_options_block($part_number_pattern));
		} catch (exception $excep) {
			//	loge("Ajax_label_template: get_product_name_options - Error  ".$excep->getMessage());
			respond_success("");
		}
		return respond_success("");
	}

}

/* End of file ajax_label_template.php */
