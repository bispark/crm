<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 22, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 #[\AllowDynamicProperties]
class Auth_util {
	private $errors = array ();
	private $salt = "$1$2$3";

	function __construct() {
		$this->ci = & get_instance();

		$this->ci->load->model('users');

	}

	function login($email, $password) {

		if ((strlen($email) > 0) AND (strlen($password) > 0)) {

			if (!is_null($user = $this->ci->users->get_by_email($email))) { // login ok



				if ($this->check_password($password, $user->password)) { // password ok

					 if($user->is_active == VALUE_YES) {
						 $this->update_session_data($user);

						 $this->ci->users->update($user->id, array (
							 'last_ip' => $this->ci->input->ip_address(),
							 'last_login_ts' => time()
						 ));

						 return TRUE;

					 }
					 else {
	 					$this->errors['login'] = 'The account is not active.';
	 				}



				}
				else {
					$this->errors['login'] = 'Incorrect login; email id or password is incorrect!';
				}

			} else {

				$this->errors['login'] = 'Incorrect login; email id or password is incorrect!';
			}
		}

		return FALSE;
	}


	function logout() {
		$this->ci->session->set_userdata(array (
			'user_id' => '',
			'email' => '',
			'first_name' => '',
			'last_name' => '',
			'role' => '',
			'allow_cloudtalk_popup' => '',
			'allow_im' => '',
			'allow_goods_inward' => '',
			'allow_call_plus' => '',
			'redirect_im_alert' => ''
		));
		$this->ci->session->sess_destroy();
	}

	function update_session_data($user) {

		$this->ci->session->set_userdata(array (
			'user_id' => $user->id,
			'email' => $user->email,
			'first_name' => $user->first_name,
			'last_name' => $user->last_name,
			'role' => $user->role,
			'allow_cloudtalk_popup' => $user->allow_cloudtalk_popup,
			'allow_call_plus' => $user->allow_call_plus,
			'allow_im' => $user->allow_im,
			'allow_goods_inward' => $user->allow_goods_inward,
			'redirect_im_alert' => $user->redirect_im_alert
		));

	}

	function get_is_logged_in() {
		if ($this->ci->session->userdata('user_id') != '') {

				return TRUE;
		}
		return FALSE;
	}

	function get_user_id() {
		return $this->ci->session->userdata('user_id');
	}

	function get_role() {
		return $this->ci->session->userdata('role');
	}
	function get_allow_cloudtalk_popup() {
		return $this->ci->session->userdata('allow_cloudtalk_popup');
	}
	function get_allow_im() {
		return $this->ci->session->userdata('allow_im');
	}
	function get_allow_goods_inward() {
		return $this->ci->session->userdata('allow_goods_inward');
	}
	function get_allow_call_plus() {
		return $this->ci->session->userdata('allow_call_plus');
	}
	function get_redirect_im_alert() {
		return $this->ci->session->userdata('redirect_im_alert');
	}

	function set_redirect_im_alert($flag) {
		$user_id = get_user_id();
		$this->ci->users->update($user_id, array('redirect_im_alert' => $flag));
		$this->update_session_data($this->ci->users->get_by_pk($user_id));
	}






	function get_email() {
		return $this->ci->session->userdata('email');
	}
	function get_first_name() {
		return $this->ci->session->userdata('first_name');
	}
	function get_last_name() {
		return $this->ci->session->userdata('last_name');
	}

	function create_user($email, $password,  $profile) {
		if ($this->ci->users->get_is_email_exists($email)) {
			$this->errors['email'] = 'The email address is already in use.';

		} else {

			$crypted_password = crypt($password, $this->salt);

			$data = array (
				'password' => $crypted_password,
				'email' => $email,
				'first_name' => isset ($profile['first_name']) ? $profile['first_name'] : '',
				'last_name' => isset ($profile['last_name']) ? $profile['last_name'] : '',
				'role' => isset ($profile['role']) ? $profile['role'] : Users:: AGENT_ROLE,

				'last_ip' => $this->ci->input->ip_address(),


			);
			if(isset ($profile['allow_cloudtalk_popup'])) {
				$data['allow_cloudtalk_popup'] = $profile['allow_cloudtalk_popup'];
			}
			if(isset ($profile['allow_call_plus'])) {
				$data['allow_call_plus'] = $profile['allow_call_plus'];
			}
			if(isset ($profile['allow_im'])) {
				$data['allow_im'] = $profile['allow_im'];
			}
			if(isset ($profile['allow_goods_inward'])) {
				$data['allow_goods_inward'] = $profile['allow_goods_inward'];
			}
			if(isset ($profile['redirect_im_alert'])) {
				$data['redirect_im_alert'] = $profile['redirect_im_alert'];
			}



			$id = $this->ci->users->create($data);
			if (!is_null($id)) {


				$data['user_id'] = $id;
				$data['password'] = $password;

				unset ($data['last_ip']);
				return $data;
			}
		}
		return NULL;
	}

	function get_error_message() {
		return $this->errors;
	}

	function update_user($user_id, $email, $profile, $password='') {
		$user = $this->ci->users->get_by_pk($user_id);
		$current_user_email = ($user && $user->email == $email);

		if ($current_user_email || (!$current_user_email && !$this->ci->users->get_is_email_exists($email))) {
	$data = array (

				'email' => $email,
				'last_ip' => $this->ci->input->ip_address(),


			);

			if(isset ($profile['first_name'])) {
				$data['first_name'] = $profile['first_name'];
			}
			if(isset ($profile['last_name'])) {
				$data['last_name'] = $profile['last_name'];
			}

			if(isset ($profile['role'])) {
				$data['role'] = $profile['role'];
			}

			if(isset ($profile['allow_cloudtalk_popup'])) {
				$data['allow_cloudtalk_popup'] = $profile['allow_cloudtalk_popup'];
			}
			if(isset ($profile['allow_call_plus'])) {
				$data['allow_call_plus'] = $profile['allow_call_plus'];
			}
			if(isset ($profile['allow_im'])) {
				$data['allow_im'] = $profile['allow_im'];
			}
			if(isset ($profile['allow_goods_inward'])) {
				$data['allow_goods_inward'] = $profile['allow_goods_inward'];
			}
			if(isset ($profile['redirect_im_alert'])) {
				$data['redirect_im_alert'] = $profile['redirect_im_alert'];
			}



			if($password) {
				$data['password'] = crypt($password, $this->salt);
			}

			$this->ci->users->update($user->id, $data);
			if (get_user_id() == $user_id) { //if for logged in user (self)
				$this->update_session_data($this->ci->users->get_by_pk($user_id));
			}

			return true;

		}
		return NULL;
	}
	function forgot_password($email) {

		if (strlen($email) > 0) {
			$user = $this->ci->users->get_by_email($email);
			if (!is_null($user)) {

				$data = array(
					'user_id'		=> $user->id,
					'email'			=> $user->email,
					'new_pass_key'	=> md5(rand().microtime()),
				);

				$this->ci->users->set_password_key($user->id, $data['new_pass_key']);
				return $data;

			} else {
				$this->errors['email'] = 'No such account exists.';
			}
		}
		return NULL;
	}

	function can_reset_password($user_id, $new_pass_key)
	{
		if ((strlen($user_id) > 0) AND (strlen($new_pass_key) > 0)) {
			return $this->ci->users->can_reset_password(
				$user_id,
				$new_pass_key,
				$this->ci->config->item('forgot_password_expire'));
		}
		return FALSE;
	}
	function reset_password($user_id, $new_pass_key, $new_password)
	{

		if ((strlen($user_id) > 0) AND (strlen($new_pass_key) > 0) AND (strlen($new_password) > 0)) {

			if (!is_null($user = $this->ci->users->get_by_pk($user_id))) {

				$crypted_password = crypt($new_password,  $this->salt);

				if ($this->ci->users->reset_password(
						$user_id,
						$crypted_password,
						$new_pass_key,
						$this->ci->config->item('forgot_password_expire'))) {	// success


					return array(
						'user_id'		=> $user_id,
						'email'			=> $user->email,
						'new_password'	=> $new_password,
					);
				}
			}
		}
		return NULL;
	}

	private function check_password($password, $crypted) {
		return crypt($password, $crypted) == $crypted;

	}



}

/* End of file Auth_util.php */
