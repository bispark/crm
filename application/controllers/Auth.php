<?php
/*
* Created on May 22, 2014
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');



class Auth extends Base_Controller {
	function __construct() {
		parent :: __construct();

		$this->load->library('form_validation');
		$this->load->library('user_validation');
		$this->load->library('auth_util');
		$this->load->model('users');

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}
	function index($arg='') {
		$params = array_keys($this->input->get());
		if(empty(	$params)) {
			$this->login($arg);
			return;
		}

		$this->load->helper('shorty');
		$url = shorty_get_url_decoded($params[0]);

		redirect($url, 'refresh');

	}
	function login($arg='') {


		if (get_is_logged_in()) { // logged in

			my_redirect();

		}


		$data = get_page_data();

		$this->form_validation->set_rules('email', 'email', $this->config->item('login_email_rules'));
		$this->form_validation->set_rules('password', 'password', 'trim|required');





		if ( $this->form_validation->run()) { // validation ok
			if ($this->auth_util->login($this->form_validation->set_value('email'), $this->form_validation->set_value('password'))) { // success

				return my_redirect();

			} else {
				$errors = $this->auth_util->get_error_message();



				foreach ($errors as $k => $v) {
					$data['errors'][] =$v;
				}

			}


		}

		$data['show_nav'] = false;
		$data['show_footer'] = false;




		$data['js_files'] = array (

		);


		$data['page'] = $this->load->view('auth/login_block', $data, true);


		$this->_load($data);
	}

	function logout() {
		$this->auth_util->logout();

		redirect('auth/login');

	}

	function forgot_password() {
		$data = get_page_data();

		if ($this->auth_util->get_is_logged_in()) { // logged in
			redirect('/');

		}

		$this->form_validation->set_rules('email', 'Email', $this->config->item('forgot_email_rules'));
		$this->form_validation->set_rules('captcha', 'security code', 'trim|required|callback_check_captcha');

		if ($this->form_validation->run()) { // validation ok
			$arr = $this->auth_util->forgot_password($this->input->post('email'));

			if (!is_null($arr)) {

				$user = $this->users->get_by_pk($arr['user_id']);
				$data['first_name'] = $user->first_name;
				$data['last_name'] = $user->last_name;

				$data['user_id'] = $arr['user_id'];
				$data['new_pass_key'] = $arr['new_pass_key'];
				$data['email'] = $arr['email'];

				// Send email with password activation link
				$this->send_auth_mail('forgot_password', 'Forgot password?', $data['email'], $data);

				set_flash_message('Email with instructions to reset password has been sent.');
				redirect('/');

			} else {
				$errors = $this->auth_util->get_error_message();

				foreach ($errors as $k => $v) {
					$data['errors'][] =$v;
				}

			}

		}

		$data['show_nav'] = false;
		$data['show_footer'] = false;


		$data['captcha_html'] = $this->create_captcha_image();

		$data['page'] = $this->load->view('auth/forgot_password', $data, true);

		$this->_load($data);

	}

	function reset_password() {
		$data = get_page_data();
		if (get_is_logged_in()) {
			$this->auth_util->logout();
		}

		$user_id = $this->uri->segment(3);
		$new_pass_key = $this->uri->segment(4);



		if (!$this->auth_util->can_reset_password($user_id, $new_pass_key)) {
			set_flash_message('Your password reset key has expired.');
			redirect('/');

		}
		$this->form_validation->set_rules('password', 'new password', $this->config->item('reset_password_rules'));
		$this->form_validation->set_rules('confirm_password', 'confirm new password', $this->config->item('reset_confirm_password_rules'));


		try {
			if ($this->form_validation->run()) { // validation ok

				$arr = $this->auth_util->reset_password($user_id, $new_pass_key, $this->input->post('password'));

				if (!is_null($arr)) { // success

					$user = $this->users->get_by_pk($arr['user_id']);
					$data['first_name'] = $user->first_name;
					$data['last_name'] = $user->last_name;

					$data['user_id'] = $arr['user_id'];
					$data['new_password'] = $arr['new_password'];
					$data['email'] = $arr['email'];

					// Send email with new password
					$this->send_auth_mail('reset_password', 'Reset password', $data['email'], $data);

					set_flash_message('Your password has been reset, please login using just changed password.');
					redirect('/');

					exit ();

				}
				throw new Exception('Password could not be reset, please try again later.');

			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}



		$data['show_nav'] = false;
		$data['show_footer'] = false;

		$data['page'] = $this->load->view('auth/reset_password', $data, true);

		$this->_load($data);

	}
	function unsubscribed($entity_type="", $entity_id="") {
		$this->load->helper('subscription');

		$data = get_page_data();


		$data['show_nav'] = false;
		$data['show_footer'] = false;
		$data['unsubscriber_email'] = ($entity_type && $entity_id) ? $this->_get_entity_email($entity_type, $entity_id) : "";

		if(!$data['unsubscriber_email']) {
			redirect($this->config->item('cvelectronics_url'));
		}

		if ($this->input->server('REQUEST_METHOD') === 'POST') {

			if($this->input->post("pause_subscription") ) {

				$subscription_resume_date_ymd = date('Y-m-d', (time() + (3 * 30*24*60*60)));
				pause_unsubscribed($data['unsubscriber_email'], $subscription_resume_date_ymd);
				redirect($this->config->item('cvelectronics_url'));
			}
		}


		$this->form_validation->set_rules('other_email', 'Email', $this->config->item('unsubscribed_other_email_rules'));
	  $this->form_validation->set_rules('other_name', 'Name', $this->config->item('unsubscribed_other_name_rules'));

		if ($this->form_validation->run()) { // validation ok
			$data['other_email'] = $this->input->post('other_email');
			$data['other_name'] = $this->input->post('other_name');
			try  {
				set_contacts_for_unsubscribed($data['unsubscriber_email'], $data['other_name'], $data['other_email']);
				$to_email =  $this->config->item('unsubscriber_details_email');
				$this->send_auth_mail('unsubscribed', 'Unsubscriber shared a contact', $to_email, $data);
			}
			catch (exception $excep) {
  			loge("auth/unsubscribed: error  ".$excep->getMessage());
  		}


		//	$entity_id = $this->session->userdata('unsubscribe_entity_id');
		//	$entity_type = $this->session->userdata('unsubscribe_entity_type');


			redirect($this->config->item('cvelectronics_url'));


		}

		$data['vendor_css_files'] = array('boxicons/css/boxicons.min');


		$data['options_block'] = $this->load->view('auth/unsubscribe/post_unsubscribe/options_block', $data, true);
		$data['parts_block'] = $this->load->view('auth/unsubscribe/post_unsubscribe/parts_block', $data, true);
		$data['header_block'] = $this->load->view('auth/unsubscribe/post_unsubscribe/header_block', $data, true);
		$data['footer_block'] = $this->load->view('auth/unsubscribe/post_unsubscribe/footer_block', $data, true);
	  $data['page'] = $this->load->view('auth/unsubscribe/post_unsubscribe/main', $data, true);

		$this->_load($data);
	}

	function unsubscribe($token="") {
		$this->load->helper('mailchimp');
		$this->load->helper('subscription');

		$data = get_page_data();



		if($token) {
			$arr = decode_str($token);
			$entity_type = isset($arr['type']) ? $arr['type'] : '';
			$entity_id = isset($arr['number']) ? $arr['number'] : '';
			if($entity_id && $entity_type) {
				$this->session->set_userdata('unsubscribe_entity_type', $entity_type);
				$this->session->set_userdata('unsubscribe_entity_id', $entity_id);
			}

		}

 //debug
 /*
		if(!$token) {
			resume_subscriptions_paused_till_today();
			$entity_type =  'c';
			$entity_id =  '1039';
			if($entity_id && $entity_type) {
				$this->session->set_userdata('unsubscribe_entity_type', $entity_type);
				$this->session->set_userdata('unsubscribe_entity_id', $entity_id);
			}

		}*/

		$this->form_validation->set_rules('email', 'Email', $this->config->item('unsubscribe_email_rules'));
		$this->form_validation->set_rules('captcha', 'security code', 'trim|required|callback_check_captcha');


		if ($this->form_validation->run()) { // validation ok
			$input_email = $this->input->post('email');

			$entity_id = $this->session->userdata('unsubscribe_entity_id');
			$entity_type = $this->session->userdata('unsubscribe_entity_type');
			$session_email = $this->_get_entity_email($entity_type, $entity_id);


			/*if($entity_type == "c") {
				$session_email = $this->customers->get_email($entity_id);
			}
			else if($entity_type == "e") {
				$session_email = $this->enquiries->get_email($entity_id);
			}
			else if($entity_type == "a") {
				$session_email = $this->contacts->get_email($entity_id);
			}*/



			if(!$session_email || $input_email != $session_email) {
				$data['errors'][] = "Incomplete or invalid  subscriber details.";
			}

			else if(in_array($input_email, $this->config->item('exclude_from_unsubscription'))) {
				$data['errors'][] = "This account can not be unsubscribed.";
			}
			else if(get_is_email_unsubscribed($input_email)) {
				$data['errors'][] = "This account is already unsubscribed.";
			}

			else {
				set_unsubscribed($input_email);

				if($entity_type == "c") {
					$set_unsubscribed = true;
					$mc_resp = export_customer_to_mc($entity_id, $set_unsubscribed);
					if(!$mc_resp || !isset($mc_resp->status)) {
						logi("Auth unsubscribe: invalid response from export_customer_to_mc - $entity_id");
					}
				}
				//clear
				$this->session->set_userdata('unsubscribe_entity_type', "");
				$this->session->set_userdata('unsubscribe_entity_id', "");
				set_flash_message("The email $input_email has been removed from the subscription list.");
				//redirect('/');
				redirect('auth/unsubscribed/'.$entity_type.'/'.$entity_id);

			}

		}

		$data['show_nav'] = false;
		$data['show_footer'] = false;

		$data['captcha_html'] = $this->create_captcha_image();



		$data['page'] = $this->load->view('auth/unsubscribe/unsubscribe_request_page', $data, true);

		$this->_load($data);

	}

	private function _get_entity_email($entity_type, $entity_id) {
		$this->load->model('customers');
		$this->load->model('enquiries');
		$this->load->model('contacts');

		$entity_email = "";
		if($entity_type == "c") {
			$entity_email = $this->customers->get_email($entity_id);
		}
		else if($entity_type == "e") {
			$entity_email = $this->enquiries->get_email($entity_id);
		}
		else if($entity_type == "a") {
			$entity_email = $this->contacts->get_email($entity_id);
		}
		return $entity_email;
	}

	private function create_captcha_image() {
		$this->load->helper('captcha');

		$cap = create_captcha(array (
			'img_path' => $this->config->item('captcha_path'),
			'img_url' => $this->config->item('captcha_url'),
			'font_path' => $this->config->item('captcha_fonts_path'),
			'font_size' => $this->config->item('captcha_font_size'),
			'img_width' => $this->config->item('captcha_width'),
			'img_height' => $this->config->item('captcha_height'),
			'show_grid' => $this->config->item('captcha_grid'),
			'expiration' => $this->config->item('captcha_expire'),
			'word_length' => $this->config->item('word_length')


		));


		$this->session->set_userdata('captcha_word', $cap['word']);
		$this->session->set_userdata('captcha_time', $cap['time']);

		return $cap['image'];
	}

	//need to be public as this is a callback
	public function check_captcha($code) {

		$time = $this->session->userdata('captcha_time');
		$word = $this->session->userdata('captcha_word');

		//clear
		$this->session->set_userdata('captcha_word', '');
		$this->session->set_userdata('captcha_time', '');

		list ($usec, $sec) = explode(" ", microtime());
		$now = ((float) $usec + (float) $sec);

		if ($time) {
			if (($now - $time) > $this->config->item('captcha_expire')) {
				$this->form_validation->set_message('check_captcha', 'the security code is expired, please try again.');
				return FALSE;

			}
		}

		if (($this->config->item('captcha_case_sensitive') AND $code != $word) OR strtolower($code) != strtolower($word)) {
			$this->form_validation->set_message('check_captcha', 'the security code  inputted was incorrect.');

			return FALSE;
		}

		return TRUE;
	}

	private function send_auth_mail($type, $subject, $to_email, $data) {

		$data['site_name'] = $this->config->item('application_name');
		$data['email'] = $to_email;

		$message = $this->load->view('email/' . $type . '-html', $data, TRUE);



		$from_email = $this->config->item('webmaster_email');
		$from_name = $data['site_name'];

		$reply_to_email =$this->config->item('webmaster_email');
		$reply_to_name = $data['site_name'];

	//	var_dump("$from_email, $reply_to_email, $to_email, $subject, $message");
	//	exit();
		return @send_mail($from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $message, 'html');
	}


	private function emit_image($file_path) {
		$parts = pathinfo($file_path);
		$content_type = isset ($parts['extension']) ? $parts['extension'] : 'png';
		$base_name = $parts['basename'];

		if (file_exists($file_path)) {
			header("Cache-Control: public");
			header("Content-Description: File Transfer");
			header('Content-disposition: attachment; filename=' . $base_name);
			header("Content-type: image/$content_type");
			header("Content-Transfer-Encoding: binary");
			header('Content-Length: ' . filesize($file_path));
			$file = fopen($file_path, "r");
			while (!feof($file)) {
				echo fread($file, 8192);
			}
			fclose($file);
		}
	}


	function captcha($image_name = '') {

		if (!$image_name) {
			exit ();
		}
		$file_path = CAPTCHA_PATH.$image_name;
		$this->emit_image($file_path);
		exit();
	}


	//e.g 1.png
	function avatar($user_id_with_image_extension = '') {

		$this->load->model('users');

		$arr = @explode(".", $user_id_with_image_extension);

		$user_id = count($arr) > 0 ? $arr[0] : '';

		if (!$user_id) {
			exit ();
		}

		$avatar = $this->users->get_avatar ($user_id);


		if ($avatar) {
			$file_path = get_profile_image_path($avatar);

			$this->emit_image($file_path);
		}

		return;
	}


	function sm($attachment_id="") {
		if (!$attachment_id ) {
			exit ();
		}
		$this->load->model('short_message_attachments');

		$short_message_attachment = $this->short_message_attachments->get_by_pk ($attachment_id);

		if ($short_message_attachment) {
			$file_path = get_sm_attachment_path($short_message_attachment);
			if($file_path) {
				$this->emit_image($file_path);
			}

		}

		return;
	}


	function product($part_number = '') {
		//check_non_engineer_logged_in (false);
		$this->load->model('products');
		if (!$part_number) {
			exit ();
		}
		$file_name = $this->products->get_image ($part_number);

		if ($file_name) {
			$file_path = get_product_image_path($file_name);

			$this->emit_image($file_path);
		}

		return;
	}
	function product_large($part_number = '') {
		//check_non_engineer_logged_in (false);
		$this->load->model('products');
		if (!$part_number) {
			exit ();
		}
		$file_name = $this->products->get_image ($part_number);


	$file_name_large = get_large_file_name($file_name);

	$img_file_name = $file_name_large ? $file_name_large: $file_name;


	if ($img_file_name) {
		$file_path = get_product_image_path($img_file_name);
		if(!file_exists($file_path)) {
			$file_path = get_product_image_path($file_name); //small image
		}

		$this->emit_image($file_path);
	}

	return;
}

function email_block($name = '') {
	//check_non_engineer_logged_in (false);
	$this->load->model('email_blocks');
	if (!$name) {
		exit ();
	}
	$file_name = $this->email_blocks->get_image ($name);

	if ($file_name) {
		$file_path = get_email_block_image_path($file_name);

		$this->emit_image($file_path);
	}

	return;
}

function im_image($file_name = '') {
	check_logged_in (false);

	if ($file_name) {
		$file_path = get_im_attachment_path($file_name);

		$this->emit_image($file_path);
	}

	return;
}

function im_file($id = '', $index=0) {
	check_logged_in (false);
	$this->load->model('internal_messages');
	$this->load->helper('im');

	$im = $id ? $this->internal_messages->get_by_pk($id) : null;
	$original_file_names_comma_separated = $im ? $im->original_file_names: '';
	if (!$original_file_names_comma_separated) {
		exit ();
	}

	if(!im_get_can_download_file($im->user_id, $im->to_user_id, $im->to_group_id)) {
		exit ();
	}

	$original_file_names_array = @explode(",", $original_file_names_comma_separated);


	$encoded_file_name = im_get_file_name_from_original( $original_file_names_array, $id, $index);
	if(!$encoded_file_name) {
		exit ();
	}
	$file_path = get_im_attachment_path($encoded_file_name);
	if($file_path) {
		$parts = pathinfo($file_path);
		$content_type = isset ($parts['extension']) ? $parts['extension'] : '';
		$base_name = $parts['basename'];

		if (file_exists($file_path)) {
			header("Cache-Control: public");
			header("Content-Description: File Transfer");
			header('Content-disposition: attachment; filename=' . $original_file_names_array[$index]);
			header("Content-type: application/$content_type");
			header("Content-Transfer-Encoding: binary");
			header('Content-Length: ' . filesize($file_path));
			$file = fopen($file_path, "r");
			while (!feof($file)) {
				echo fread($file, 8192);
			}
			fclose($file);
		}




	}

	return;
}

function core_request_attachment($id = '') {
	check_non_engineer_logged_in (false);
	$this->load->model('core_requests');
	$file_name = $this->core_requests->get_file_name($id);
	if (!$file_name) {
		exit ();
	}

	if ($file_name) {
		$file_path = get_core_request_attachment_path($id, $file_name);
		if($file_path) {
			$parts = pathinfo($file_path);
			$content_type = isset ($parts['extension']) ? $parts['extension'] : '';
			$base_name = $parts['basename'];

			if (file_exists($file_path)) {
				header("Cache-Control: public");
				header("Content-Description: File Transfer");
				header('Content-disposition: attachment; filename=' . $base_name);
				header("Content-type: application/$content_type");
				header("Content-Transfer-Encoding: binary");
				header('Content-Length: ' . filesize($file_path));
				$file = fopen($file_path, "r");
				while (!feof($file)) {
					echo fread($file, 8192);
				}
				fclose($file);
			}

		}


	}

	return;
}
function file_put_content() {
	$ret = array('status'=>'success', 'error_message' => '');

	$dest_file_path = $this->input->post('dest_file_path');
	$dest_file_path = str_replace("\0", "", $dest_file_path);

	$media_content = $this->input->post('media_content');

	$dest_folder = dirname($dest_file_path);
	if (!file_exists($dest_folder)) {
		if(!@mkdir($dest_folder, 0770, true)) {
			$ret['status'] = "error";
			$ret['error_message'] = "Could not create $dest_folder";
		}
	}




	@file_put_contents($dest_file_path, $media_content);
	emit_json(json_encode($ret));
}

function s($token = '') {
	$message_id ="";

	if($token) {
		$arr = decode_str($token);
		$entity_type = isset($arr['type']) ? $arr['type'] : '';
		$entity_id = isset($arr['number']) ? $arr['number'] : '';
		if($entity_id && $entity_type && $entity_type == 'm') {
			$message_id = $entity_id ;
		}

	}
	if($message_id) {
		$this->load->model('campaign_messages');
		$cnt = $this->campaign_messages->get_open_count($message_id);
		$this->campaign_messages->update($message_id, array('open_count' => $cnt+1));
	}
	$file_path = RESOURCES_PATH."img".DIRECTORY_SEPARATOR.'stat.png';

	$this->emit_image($file_path);

	return;
}

function pod($tracking_number = "", $file_name ="") {
	$this->load->model('trackings');
	$this->load->model('shipments');

	$tracking = $this->trackings->get_by_tracking_number($tracking_number);
	if(is_null($tracking)) {
		loge("auth/pod: no tracker found: $tracking_number");
		exit ();

	}
	if(!$tracking->pod_url) {
		loge("auth/pod: no POD URL found: $tracking_number");
		exit ();
	}



	// application/pdf
	$arr = $tracking->content_type ? @explode("/", $tracking->content_type) : array();
	$ext = "pdf";
	if(count($arr) > 1) {
		$ext = $arr[1];
	}

	$content = @file_get_contents($tracking->pod_url);

	if ($content === FALSE) {
		loge('auth/pod: No content found.'.$tracking_number);
		exit ();
	}


	if(!$file_name) {
		$order_id = $this->shipments->get_order_id_by_tracking_number($tracking_number);
		$file_name = "pod-$order_id-$tracking_number.$ext";
	}



	header("Cache-Control: public");
	header("Content-Description: File Transfer");
	header('Content-disposition: attachment; filename=' . $file_name);
	header("Content-type: application/$ext");
	header("Content-Transfer-Encoding: binary");
	header('Content-Length: ' . strlen($content));
	echo $content;
	return;
}

function tracking($tracking_id ="") {
	$this->load->helper('fedex');
	$this->load->model('trackings');

	$data = get_page_data();
	$data['description'] = "";
	$data['reason_description'] = "";
	$data['action_description'] = "";
	$data['tracking_number'] = "";


	$data['tracking'] = $tracking_id ? $this->trackings->get_by_pk($tracking_id) : null;

	if(is_null($data['tracking'])) {
		$data['errors'][] = "Something failed or no such shipment found.";
	 }
	 else {


/*
		 try {
			 $o = fedex_get_tracking_details($data['tracking']->tracking_number);
			 if($o) {
				 $data['description'] = $o['description'];
				 $data['reason_description'] = $o['reason_description'];
				 $data['action_description'] = $o['action_description'];
			 }

		 }
		 catch (exception $excep) {
 			loge("auth/tracking: error  ".$excep->getMessage());
			$data['errors'][] = "Something failed, no status details found.";
 		}
		*/

	 }



	$data['show_nav'] = false;
	$data['show_footer'] = false;

/*
	$data['tracking_status_block'] = $this->load->view('auth/tracking-old/tracking_status_block', $data, true);
	$data['header_block'] = $this->load->view('auth/tracking-old/header_block', $data, true);
	$data['footer_block'] = $this->load->view('auth/tracking-old/footer_block', $data, true);
	$data['page'] = $this->load->view('auth/tracking-old/main', $data, true);
	*/
	$data['tracking_status_block'] = $this->load->view('auth/tracking/tracking_status_block', $data, true);
	$data['parts_block'] = $this->load->view('auth/tracking/parts_block', $data, true);
	$data['header_block'] = $this->load->view('auth/tracking/header_block', $data, true);
	$data['footer_block'] = $this->load->view('auth/tracking/footer_block', $data, true);
  $data['page'] = $this->load->view('auth/tracking/main', $data, true);

	$this->_load($data);


}

}

/* End of file auth.php */
/* Location: ./application/controllers/auth.php */
