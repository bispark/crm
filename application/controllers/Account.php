<?php

/*
 * Created on May 22, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

if (!defined('BASEPATH'))
	exit ('No direct script access allowed');



class Account extends Base_Controller {
	function __construct() {
		parent :: __construct();

		check_logged_in();

		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('users');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;
	}
	function index() {
			$data = get_page_data();
			$data['user'] = $this->users->get_by_pk(get_user_id());
			$data['selected_tab'] ="";
			$this->_display ($data);
	}

	function change_password() {
		$data = get_page_data();

		$data['user'] = $this->users->get_by_pk(get_user_id());


		$this->form_validation->set_rules('password', 'password', $this->config->item('account_password_rules')."|required");
		$this->form_validation->set_rules('confirm_password',  'confirm password', $this->config->item('account_confirm_password_rules')."|required");



		try {
			if ($this->form_validation->run()) { // validation ok
				$profile = array();

				$profile['first_name'] =$data['user']->first_name;
				$profile['last_name'] = $data['user']->last_name;
				$password = $this->input->post('password');



				if ($this->auth_util->update_user(get_user_id(), $data['user']->email,  $profile, $password)) {
						set_flash_message('Password changed successfully.');
						my_redirect();

				}


			$data['errors'][] = 'Error while updating the password.';

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}

		$data['selected_tab'] = "change_password";

		$this->_display ($data);
	}

	function change_profile() {
		$data = get_page_data();

		$data['user'] = $this->users->get_by_pk(get_user_id());

		$this->form_validation->set_rules('first_name', 'first_name', $this->config->item('account_first_name_rules'));
		$this->form_validation->set_rules('last_name', 'last name', $this->config->item('account_last_name_rules'));



		try {
			if ($this->form_validation->run()) { // validation ok
				$profile = array();

				$profile['first_name'] = $this->input->post('first_name');
				$profile['last_name'] = $this->input->post('last_name');




				if ($this->auth_util->update_user(get_user_id(), $data['user']->email,  $profile, '')) {
						set_flash_message('Profile updated successfully.');

						$upload_errors = $this->_do_upload(get_user_id());
						if(!empty($upload_errors)) {
							$data['message'] = $data['message']. " <br/>image upload errors: ". implode("<br/>", $upload_errors);
							set_flash_message($data['message']);
						}


						redirect('account');

				}


				$data['errors'][] = 'Error while updating profile';

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}



		$this->_display ($data);
	}

	function change_settings() {
		$data = get_page_data();

		$data['user'] = $this->users->get_by_pk(get_user_id());


		$this->form_validation->set_rules('allow_cloudtalk_popup', 'allow CloudTalk popup', 'trim');
		$this->form_validation->set_rules('allow_im', 'allow internal messaging', 'trim');
		$this->form_validation->set_rules('allow_goods_inward', 'allow goods inward', 'trim');
		$this->form_validation->set_rules('redirect_im_alert', 'Select sender when a message arrives', 'trim');
		$this->form_validation->set_rules('team_id', 'team', 'trim');

		try {
			if ($this->form_validation->run()) { // validation ok
				$profile = array();

				$profile['redirect_im_alert'] = $this->input->post('redirect_im_alert') ? VALUE_YES : VALUE_NO;

				if(get_is_admin()) {
					$profile['allow_cloudtalk_popup'] = $this->input->post('allow_cloudtalk_popup') ? VALUE_YES : VALUE_NO;
					$profile['allow_im'] = $this->input->post('allow_im') ? VALUE_YES : VALUE_NO;
					$profile['allow_goods_inward'] = $this->input->post('allow_goods_inward') ? VALUE_YES : VALUE_NO;
				}



				if ($this->auth_util->update_user(get_user_id(), $data['user']->email,  $profile, '')) {
					if(get_is_admin()) {
						$team_id = $this->input->post('team_id');
						$this->users->update(get_user_id(), array('team_id' => $team_id));

					}


						set_flash_message('Profile updated successfully.');
						redirect('account');
				}


				$data['errors'][] = 'Error while updating profile';

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}



		$this->_display ($data);
	}

 private	function _display ($data) {
	 $data['script_block'] = $this->load->view('account/script', array(), true);


		$data['profile_tab'] = $this->load->view('account/profile_tab', $data, true);
		$data['password_tab'] = $this->load->view('account/password_tab', $data, true);
		$data['settings_tab'] = $this->load->view('account/settings_tab', $data, true);
		$data['page'] = $this->load->view('account/edit', $data, true);

		$this->_load($data);
	}

	private	function _do_upload($user_id) {
 		if(!$user_id ) {
 			return;
 		}



 		 $errors = array();
 			if(!isset($_FILES['profile_image']) || $_FILES['profile_image']['size'] <= 0) {
 				return $errors;
 			}


 			$message = validate_image_upload('profile_image');

 			if($message) {
 				$errors[] = $message;

 				return $errors;
 			}

 			$src_folder =  dirname($_FILES['profile_image']['tmp_name']).DIRECTORY_SEPARATOR;
 			$src_name = basename($_FILES['profile_image']['tmp_name']);
 			$dest_folder = get_profile_image_folder();



 			$ext = pathinfo($_FILES['profile_image']['name'],PATHINFO_EXTENSION);




		  $dest_file_name = strtolower($user_id.".$ext") ;

 			$ret = resize_image($this->config->item("profile_image_width"),$this->config->item("profile_image_height"), $src_folder, $src_name, $dest_folder, $dest_file_name);



 			if($ret) {
 				$errors[] = $ret;
 				return $errors;
 			}

 			$this->users->update($user_id, array('avatar'=>$dest_file_name));
			reset_my_avatar();

 		return $errors;

 	}

}

/* End of file account.php */
