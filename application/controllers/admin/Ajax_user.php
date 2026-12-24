<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 28, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_user extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('users');


		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function edit($id = '') {
		$data = get_page_data();

		$data['user'] = $id ?  $this->users->get_by_pk($id) : null;

		$data['edit_action'] = $data['user'] ?  true : false;

		$exclude_name= "mailchimp";
		$only_active = true;
		$only_im_allowed = true;

		$data['im_receivers'] = $this->users->list_records(0, '', 'first_name', 'asc', $exclude_name, $only_active, $only_im_allowed);





		$this->form_validation->set_rules('email', 'email', $this->config->item('account_email_rules'));



		$this->form_validation->set_rules('password', 'password', $data['edit_action'] ? $this->config->item('account_password_rules') : $this->config->item('account_password_rules')."|required");





		$confirm_password_rules = $this->config->item('account_confirm_password_rules');
		if ($this->input->post('password')) {
			$confirm_password_rules = $confirm_password_rules . "|required";
		}
		$this->form_validation->set_rules('confirm_password', 'password', $confirm_password_rules);

		$this->form_validation->set_rules('first_name', 'first_name', $this->config->item('account_first_name_rules'));
		$this->form_validation->set_rules('last_name', 'last name', $this->config->item('account_last_name_rules'));
		$this->form_validation->set_rules('role', 'role', 'trim');
		$this->form_validation->set_rules('team_id', 'team', 'trim');
		$this->form_validation->set_rules('allow_cloudtalk_popup', 'allow CloudTalk popup', 'trim');
		$this->form_validation->set_rules('allow_im', 'allow internal messaging', 'trim');
		$this->form_validation->set_rules('allow_goods_inward', 'allow goods inward', 'trim');
		$this->form_validation->set_rules('allowed_im_receiver_ids[]', 'allowed internal message receivers', 'trim');


		try {
			if ($this->form_validation->run()) { // validation ok



				$profile = array ();

				$profile['first_name'] = $this->input->post('first_name');
				$profile['last_name'] = $this->input->post('last_name');
				$profile['role'] = $this->input->post('role');


				if(get_is_admin()) {
					$profile['allow_cloudtalk_popup'] = $this->input->post('allow_cloudtalk_popup') ? VALUE_YES : VALUE_NO;
					$profile['allow_im'] = $this->input->post('allow_im') ? VALUE_YES : VALUE_NO;
					$profile['allow_goods_inward'] = $this->input->post('allow_goods_inward') ? VALUE_YES : VALUE_NO;
					$profile['allow_call_plus'] = $this->input->post('allow_call_plus') ? VALUE_YES : VALUE_NO;
				}




				$email = $this->input->post('email');
				$password = $this->input->post('password');


				if (!$data['edit_action']) {

					$ret = $this->auth_util->create_user($email, $password,  $profile);


					if(!$ret) {
						throw new Exception ("Error while creating account");
					}
					$id = $ret['user_id'];
					$data['message'] = 'Account created successfully.';
				}
				else {

					$this->auth_util->update_user($id, $email, $profile, $password);
					$data['message'] = 'Account updated successfully.';
				}

				$team_id = $this->input->post('team_id');

				$allowed_im_receiver_ids_arr = $this->input->post('allowed_im_receiver_ids');
				$allowed_im_receiver_ids_str = !empty($allowed_im_receiver_ids_arr) ? @implode(",", $allowed_im_receiver_ids_arr) : '';
				$this->users->update($id, array('team_id' => $team_id, 'allowed_im_receiver_ids' => $allowed_im_receiver_ids_str));

				set_flash_message($data['message']);

				respond_success();

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		respond_success($this->load->view('admin/user/user_dlg', $data, TRUE));
	}


	function delete() {
		$data = get_page_data();



		$id = $this->input->post('id');
		$data['user'] = ($id != '') ? $this->users->get_by_pk($id) : null;

		if (is_null($data['user']) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if ( $data['user']->role == Users :: ADMIN_ROLE) {
			return respond_error('Can not delete users with admin roles.');
		}



		if (!$this->users->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the user.');
		}
		delete_profile_image($data['user']->avatar);

		set_flash_message('User records deleted successfully.');



		return respond_success();
	}


	function toggle_status() {
		$id = $this->input->post('id');

		$user = ($id != '') ? $this->users->get_by_pk($id) : null;

		if (is_null($user) ) {
			return respond_error('Invalid dataset identifier.');
		}

		if ( $user->role == Users :: ADMIN_ROLE) {
			return respond_error('Can not modify users with admin roles.');
		}


 	  $new_status = $user->is_active ==  VALUE_YES ? VALUE_NO : VALUE_YES;
 	  $this->users->update ($id, array("is_active" => $new_status));

		return respond_success();

	}

	function toggle_hide_blocked_users_setting() {
		$this->load->model('settings');

		$settings_key = Settings::ADMIN_HIDE_BLOCKED_USERS;
		$value = $this->settings->get_value($settings_key);
		$new_value = ($value == VALUE_YES) ? VALUE_NO: VALUE_YES;

		$this->settings->set_value($settings_key, $new_value);
		return respond_success($new_value);
	}


}

/* End of file ajax_user.php */
