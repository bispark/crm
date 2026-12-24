<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 28, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_product extends CI_Controller {

	function __construct() {
		parent :: __construct();

		//check_admin(true);
		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('products');
		$this->load->model('parts');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['product'] = $id ?  $this->products->get_by_pk($id) : null;

		$data['edit_action'] = $data['product'] ?  true : false;

		$arr = $data['product'] ? get_product_sequence_and_vehicle_type_message($data['product']->part_number) : array();
		$data['sequence_hint'] = isset($arr['sequence_hint']) ? $arr['sequence_hint'] : '';
		$data['vehicle_type'] = isset($arr['vehicle_type']) ? $arr['vehicle_type'] : '';




		$this->form_validation->set_rules('name', 'name', $this->config->item('product_name_rules'));
		$this->form_validation->set_rules('description', 'description', $this->config->item('product_description_rules'));

		$this->form_validation->set_rules('part_number', 'part number', $data['edit_action'] ? $this->config->item('product_edit_part_number_rules') : $this->config->item('product_part_number_rules'));

		$this->form_validation->set_rules('url', 'url', $this->config->item('product_url_rules'));

		$this->form_validation->set_rules('sequence', 'sequence', $this->config->item('product_sequence_rules'));
		$this->form_validation->set_rules('price', 'price', $this->config->item('product_price_rules'));

		$this->form_validation->set_rules('is_exchange', 'exchange', "trim|numeric");
		$this->form_validation->set_rules('is_repair', 'repair', "trim|numeric");
		$this->form_validation->set_rules('is_new', 'new', "trim|numeric");
		$this->form_validation->set_rules('is_recomended', 'recommend', "trim|numeric");



		$this->form_validation->set_rules('faults', 'faults', $this->config->item('product_faults_rules'));
		$this->form_validation->set_rules('additional_services', 'additional services', $this->config->item('product_additional_services_rules'));
		$this->form_validation->set_rules('services', 'services', $this->config->item('product_services_rules'));
		$this->form_validation->set_rules('category', 'category', $this->config->item('product_category_rules'));
		$this->form_validation->set_rules('subcategory', 'subcategory', $this->config->item('product_subcategory_rules'));

		$this->form_validation->set_rules('oem_part_numbers', 'OEM part numbers', $this->config->item('product_oem_part_numbers_rules'));
		$this->form_validation->set_rules('equivalent_part_numbers', 'Equivalent part numbers', $this->config->item('product_equivalent_part_numbers_rules'));

		$this->form_validation->set_rules('tags', 'tags', $this->config->item('product_tags_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['name'] = $this->input->post('name');
				$values['description'] = $this->input->post('description', false);

				$values['part_number'] = $this->input->post('part_number');

				$values['url'] = $this->input->post('url');
				$values['sequence'] = $this->input->post('sequence');
				$values['price'] = $this->input->post('price');
				$values['category'] = $this->input->post('category');
				$values['subcategory'] = $this->input->post('subcategory');
				$values['oem_part_numbers'] = $this->input->post('oem_part_numbers');
				$values['equivalent_part_numbers'] = $this->input->post('equivalent_part_numbers');

				$values['tags'] = $this->input->post('tags');


				$values['is_repair'] = $this->input->post('is_repair') ? VALUE_YES : VALUE_NO;
				$values['is_exchange'] = $this->input->post('is_exchange') ? VALUE_YES : VALUE_NO;
				$values['is_new'] = $this->input->post('is_new') ? VALUE_YES : VALUE_NO;
				$values['is_recomended'] = $this->input->post('is_recomended') ? VALUE_YES : VALUE_NO;

				$values['faults'] = $this->input->post('faults', false);
				$values['additional_services'] = $this->input->post('additional_services', false);
				$values['services'] = $this->input->post('services', false);





				$product_id = $id;
				if (!$data['edit_action']) {

					$ret = $this->products->create($values);


					if(!$ret) {
						throw new Exception ("Error while creating product");
					}
					$product_id  = $ret;

					$data['message'] = 'Product created successfully.';
				}
				else {

					$this->products->update($product_id, $values);
					$data['message'] = 'Product updated successfully.';
				}


				$upload_errors = $this->_do_upload($product_id);
				if(!empty($upload_errors)) {
					$data['message'] = $data['message']. " <br/>image upload errors: ". implode("<br/>", $upload_errors);

				}





				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/product/product_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['product'] = ($id != '') ? $this->products->get_by_pk($id) : null;

		if (is_null($data['product']) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->products->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the product.');
		}
		delete_product_image($data['product']->image);

		set_flash_message('Product deleted successfully.');



		return respond_success();
	}



	function get_product_sequence_and_vehicle_type() {
		$part_number = $this->input->post('part_number');
		$arr = get_product_sequence_and_vehicle_type_message($part_number);

		return respond_success(json_encode($arr));
	}


	private	function _do_upload($product_id) {
 		if(!$product_id ) {
 			return;
 		}



 		 $errors = array();
 			if(!isset($_FILES['product_image']) || $_FILES['product_image']['size'] <= 0) {
 				return $errors;
 			}


 			$message = validate_image_upload('product_image');

 			if($message) {
 				$errors[] = $message;

 				return $errors;
 			}

 			$src_folder =  dirname($_FILES['product_image']['tmp_name']).DIRECTORY_SEPARATOR;
 			$src_name = basename($_FILES['product_image']['tmp_name']);
 			$dest_folder = get_product_image_folder();



 			$ext = pathinfo($_FILES['product_image']['name'],PATHINFO_EXTENSION);




		  $dest_file_name = strtolower($product_id.".$ext") ;
			$dest_file_name_large = strtolower($product_id."_large.$ext") ;



 			$ret = resize_image($this->config->item("product_image_width"),$this->config->item("product_image_height"),$src_folder, $src_name, $dest_folder, $dest_file_name);
			$ret2 = resize_image($this->config->item("product_image_width_large"),$this->config->item("product_image_height_large"),$src_folder, $src_name, $dest_folder, $dest_file_name_large);




 			if($ret) {
 				$errors[] = $ret;
 				return $errors;
 			}

 			$this->products->update($product_id, array('image'=>$dest_file_name));


 		return $errors;

 	}


}

/* End of file ajax_product.php */
