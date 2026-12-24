<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on November 29, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_email_block extends CI_Controller {

	function __construct() {
		parent :: __construct();

		//check_admin(true);
		check_non_engineer_logged_in(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('email_blocks');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['email_block'] = $id ?  $this->email_blocks->get_by_pk($id) : null;

		$data['edit_action'] = $data['email_block'] ?  true : false;



		$name_rules = $data['edit_action'] ? $this->config->item('email_block_name_edit_rules') : $this->config->item('email_block_name_rules');

		$this->form_validation->set_rules('name', 'name', $name_rules);
		$this->form_validation->set_rules('url', 'url', $this->config->item('email_block_url_rules'));
		$this->form_validation->set_rules('image_width', 'image width', $this->config->item('email_block_image_width_rules'));
		$this->form_validation->set_rules('alignment', 'alignment', 'trim');
		$this->form_validation->set_rules('fit_to_device_width', 'fit to device width', 'trim');


		try {
			if ($this->form_validation->run()) { // validation ok



				$values = array ();

				$values['name'] = $this->input->post('name');
				$values['url'] = $this->input->post('url');
				$values['image_width'] = $this->input->post('image_width');

				if(!$values['image_width']) {
					$values['image_width'] = $this->config->item('email_block_image_width');
				}

				$values['alignment'] = $this->input->post('alignment');
				$values['fit_to_device_width'] = $this->input->post('fit_to_device_width') == 1 ? VALUE_YES: VALUE_NO;


				$email_block_id = $id;
				if (!$data['edit_action']) {

					$ret = $this->email_blocks->create($values);


					if(!$ret) {
						throw new Exception ("Error while creating Email block");
					}
					$email_block_id  = $ret;

					$data['message'] = 'Email block created successfully.';
				}
				else {

					$this->email_blocks->update($email_block_id, $values);
					$data['message'] = 'Email block updated successfully.';
				}


				$upload_errors = $this->_do_upload($email_block_id, $values['image_width']);
				if(!empty($upload_errors)) {
					$data['message'] = $data['message']. " <br/>image upload errors: ". implode("<br/>", $upload_errors);

				}





				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/email_block/email_block_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['email_block'] = ($id != '') ? $this->email_blocks->get_by_pk($id) : null;

		if (is_null($data['email_block']) ) {
			return respond_error('Invalid dataset identifier.');
		}



		if (!$this->email_blocks->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the Email block.');
		}
		delete_email_block_image($data['email_block']->image);

		set_flash_message('Email block deleted successfully.');



		return respond_success();
	}


	private	function _do_upload($email_block_id, $email_block_image_width) {
 		if(!$email_block_id ) {
 			return;
 		}



 		 $errors = array();
 			if(!isset($_FILES['email_block_image']) || $_FILES['email_block_image']['size'] <= 0) {
 				return $errors;
 			}


 			$message = validate_image_upload('email_block_image');

 			if($message) {
 				$errors[] = $message;

 				return $errors;
 			}

 			$src_folder =  dirname($_FILES['email_block_image']['tmp_name']).DIRECTORY_SEPARATOR;
 			$src_name = basename($_FILES['email_block_image']['tmp_name']);
 			$dest_folder = get_email_block_image_folder();



 			$ext = pathinfo($_FILES['email_block_image']['name'],PATHINFO_EXTENSION);




		  $dest_file_name = strtolower($email_block_id.".$ext") ;
			$dest_file_name_large = strtolower($email_block_id."_large.$ext") ;



 			$ret = resize_image($email_block_image_width,$this->config->item("email_block_image_height"),$src_folder, $src_name, $dest_folder, $dest_file_name);




 			if($ret) {
 				$errors[] = $ret;
 				return $errors;
 			}

 			$this->email_blocks->update($email_block_id, array('image'=>$dest_file_name));


 		return $errors;

 	}


}

/* End of file ajax_email_block.php */
