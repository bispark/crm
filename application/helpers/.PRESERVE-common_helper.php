<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 20, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 function get_is_logged_in() {
	 $ci = & get_instance();
	 $ci->load->library('auth_util');

	 return $ci->auth_util->get_is_logged_in();
 }

/*
 function my_redirect() {
	 $ci = & get_instance();

	 if(get_is_logged_in()) {
		 $cusomer_id = get_view_customer_id();
		 //clear
		 set_view_customer_id("");
		 $url = $cusomer_id ? 'customer/view/'.$cusomer_id: 'dashboard';
		 redirect($url);
	 }
	 else {
		 redirect('auth/login');
	 }
	 exit ();
 }
 */

 function my_redirect() {
	 $ci = & get_instance();

	 //if not logged-in
	 $url = 'auth/login';

	 if(get_is_logged_in()) {
		 if(get_is_engineer()) {
			 $url = 'admin/workflow/index';
		 }
		 else {
			 $cusomer_id = get_view_customer_id();
			 //clear
			 set_view_customer_id("");
			 $url = $cusomer_id ? 'customer/view/'.$cusomer_id: 'dashboard';
		 }

	 }
	 redirect($url);
	 exit ();
 }

 function invalid_credentials($ajax) {
	 $ci = & get_instance();

	 $msg =  "You are not authorized.";
	 set_flash_message($msg);
	 if ($ajax) {
		 $ci->load->helper('script');
		 //echo 'authenticate';
		 respond_authenticate();
		 exit ();
	 }

	 if (get_is_logged_in()) {
		 $ci->auth_util->logout();
	 }
	 redirect('/', 'location');
	 exit ();
 }
 function check_logged_in($ajax = false) {
	 $ci = & get_instance();

	 if (!get_is_logged_in()) {
		 invalid_credentials($ajax);

	 }
 }

 function check_non_engineer_logged_in($ajax = false, $exempted_roles = array()) {
	 $ci = & get_instance();

	 if (!get_is_logged_in() ) {
		 invalid_credentials($ajax);

	 }

	 if ( get_is_engineer()) {
		 if(!empty($exempted_roles)) {
			 if(!in_array(get_role(), $exempted_roles)) {
				 invalid_credentials($ajax);
			 }
		 }

	 }
 }
 function check_admin($ajax = false) {
	 $ci = & get_instance();

	 if (get_is_non_admin_user()) {
		 invalid_credentials($ajax);
	 }
 }

 function check_manager_or_admin($ajax = false) {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 if(get_role() != Users :: ADMIN_ROLE && get_role() != Users :: MANAGER_ROLE) {
		 invalid_credentials($ajax);
	 }


 }

 function check_agent_or_admin($ajax = false) {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 if(get_role() != Users :: ADMIN_ROLE && get_role() != Users :: AGENT_ROLE) {
		 invalid_credentials($ajax);
	 }


 }

 function check_agent_or_manager_or_admin($ajax = false) {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 if(get_role() != Users :: ADMIN_ROLE && get_role() != Users :: AGENT_ROLE && get_role() != Users :: MANAGER_ROLE) {
		 invalid_credentials($ajax);
	 }

 }

 function check_private_user($ajax = false) {

	 if (!get_is_non_admin_user()) {
		 invalid_credentials($ajax);
	 }
 }

 function get_is_admin() {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 return get_role() == Users :: ADMIN_ROLE;

 }
 function get_is_manager() {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 return get_role() == Users :: MANAGER_ROLE;

 }
 function get_is_agent() {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 return get_role() == Users :: AGENT_ROLE;
 }

 function get_is_engineer() {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 return in_array(get_role(), array( Users :: ENGINEER_ROLE, Users:: SENIOR_ENGINEER_ROLE));
 }

 function get_is_senior_engineer() {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 return get_role() ==  Users:: SENIOR_ENGINEER_ROLE;
 }

 function get_is_non_engineer($exempted_roles = array()) {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 if(!empty($exempted_roles)) {
		 if(in_array(get_role(), $exempted_roles)) {
			 return true;
		 }
	 }

	 return !in_array(get_role(), array( Users :: ENGINEER_ROLE, Users:: SENIOR_ENGINEER_ROLE));

	 //return get_role() != Users :: ENGINEER_ROLE;
 }


 function get_role_label ($role_id) {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 if($role_id == Users :: ADMIN_ROLE) {
		 return "Administrator";
	 }
	 if($role_id == Users :: MANAGER_ROLE) {
		 return "Manager";
	 }
	 if($role_id == Users :: AGENT_ROLE) {
		 return "Agent";

	 }
	 if($role_id == Users :: ENGINEER_ROLE) {
		 return "Engineer";
	 }

	 if($role_id == Users :: SENIOR_ENGINEER_ROLE) {
		 return "Senior Engineer";
	 }
	 return "";
 }

 function get_team_label ($role_id) {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 if($role_id == Users :: TEAM_GENERAL) {
		 return "General";
	 }
	 if($role_id == Users :: TEAM_ENGINEER) {
		 return "Engineering";
	 }
	 if($role_id == Users :: TEAM_SALES) {
		 return "Sales";

	 }
	 if($role_id == Users :: TEAM_DISPATCH) {
		 return "Dispatch";
	 }
	 return "";
 }

 function get_is_non_admin_user() {
	 return !get_is_admin();
 }
 function get_first_name() {
	 $ci = & get_instance();
	 $ci->load->library('auth_util');

	 return $ci->auth_util->get_first_name();
 }
 function get_last_name() {
	 $ci = & get_instance();
	 $ci->load->library('auth_util');

	 return $ci->auth_util->get_last_name();
 }


 function get_email() {
	 $ci = & get_instance();
	 $ci->load->library('auth_util');

	 return $ci->auth_util->get_email();
 }
 function get_role() {
 	$ci = & get_instance();
 	$ci->load->library('auth_util');

 	return $ci->auth_util->get_role();
 }

 function get_allow_cloudtalk_popup() {
 	$ci = & get_instance();
 	$ci->load->library('auth_util');

 	return $ci->auth_util->get_allow_cloudtalk_popup();
 }

 function get_allow_call_plus() {
 	$ci = & get_instance();
 	$ci->load->library('auth_util');

 	return $ci->auth_util->get_allow_call_plus();
 }
 function get_allow_im_popup() {
  $ci = & get_instance();
  $ci->load->library('auth_util');

  return $ci->auth_util->get_allow_im();
 }

 function get_allow_goods_inward() {
	$ci = & get_instance();
	$ci->load->library('auth_util');

	return $ci->auth_util->get_allow_goods_inward();
 }

 function get_redirect_im_alert() {
  $ci = & get_instance();
  $ci->load->library('auth_util');

  return $ci->auth_util->get_redirect_im_alert();
 }


 function get_user_id() {

	 $ci = & get_instance();
	 $ci->load->library('auth_util');

	 return $ci->auth_util->get_user_id();
 }





 function get_page_data() {
	 $data =  array (
		 'message' => '',
		 'errors' => array (),
		 'show_nav' => true,
		 'show_footer' => true,
		 'selected_mi' => ''
	 );

	 return $data;
 }
 function get_csrf_token () {
		 $ci = & get_instance();
		 $csrf_token =   bin2hex(random_bytes(32));
		 $ci->session->set_userdata('cve_csrf_token', $csrf_token);
		 return $csrf_token;
 }

 function validate_submission($submitted_token="") {
	 $ci = & get_instance();
	 $csrf_token =   $ci->session->userdata('cve_csrf_token');
	 if($submitted_token) {
		 return $submitted_token == $csrf_token;
	 }
	 return false;


 }

 function get_admin_user() {
	 $ci = & get_instance();
	 $ci->load->model('users');
	 $admin_emails = $ci->config->item('admin_emails');
	 if(!empty($admin_emails)) {
		 return $ci->users->get_by_email($admin_emails[0]);
	 }
	 return NULL;

 }


//attachments - file location
 function send_mail($from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $message, $type = 'plain', $attachment_file = '', $file2='') {
	 $ci = & get_instance();
	 $config = $ci->config->item('MAIL_CONFIG');



	 $config['charset'] = 'utf-8'; //'iso-8859-1';
	 $config['wordwrap'] = TRUE;
	 $config['mailtype'] = $type == 'plain' ? 'text' : 'html';
	// $config['send_multipart'] = FALSE;

	 $ci->load->library('email', $config);
	 $ci->email->clear(TRUE);
	 $ci->email->set_newline("\r\n");
   $ci->email->set_crlf("\r\n");
	 //
	 //https://www.codeigniter.com/user_guide/libraries/email.html


	 $ci->email->from($from_email,$from_name);
	 $ci->email->to($to_email);


	 $ci->email->reply_to($reply_to_email,$reply_to_name);
	 $ci->email->subject($subject);

/*

  try {
	 $doc = new DOMDocument();
 	 $doc->loadHTML($message);
 	 $image_tags = $doc->getElementsByTagName('img');

		foreach($image_tags as $tag) {
 			 $img_src=$tag->getAttribute('src');
			 $ci->email->attach($img_src);
			 $cid = $ci->email->attachment_cid($img_src);
			 $message = str_replace( $img_src,'cid:'.$cid, $message);

			//$message = str_replace( $img_src,'data:image/png;base64,'.base64_encode(file_get_contents($img_src)), $message);

			 //loge("MESSAGE ==================".$message);

 	 }

	}	catch (Exception $e) {
			loge( 'Error while extracting img '.$e->getMessage());

	} */


	 $ci->email->message($message);
 if ($attachment_file /*&& is_file($attachment_file) && file_exists($attachment_file)*/) {
		 $ci->email->attach($attachment_file);

	 }
 if ($file2 /*&& is_file($file2) && file_exists($file2)*/) {
		 $ci->email->attach($file2);
	 }
	 #loge("xxxxxxxxxxxxxxxx TYPE ".$type);
	 /*
	 $ci->email->from('crm@cvelectronics.co.uk',$from_name);
	 var_dump($ci->email->send());
	 print_r($ci->email->print_debugger()) ;
	 var_dump("$from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email");
	 exit();*/


	 $st = $ci->email->send();

	 if(!$st)  {
		 loge("Error while sending mail ($to_email): $st " .$ci->email->print_debugger());
		 return $ci->email->print_debugger();
	 }


	 return "success";


 }



function get_fixably_api_url() {
	$ci = & get_instance();
	$api_version = $ci->config->item('fixably_api_version');
	$api_url = $ci->config->item('fixably_api_url');
	return $api_url."api/v".$api_version."/";
}

function curl($url,$headers = array(), $post_arr = array (), $is_put_method = false, $user_name = "", $password = "", $is_patch_method = false) {

	$options = array (
		CURLOPT_COOKIESESSION => false,
		CURLOPT_RETURNTRANSFER => true, // return web page
		CURLOPT_FOLLOWLOCATION => true, // follow redirects
		CURLOPT_ENCODING => true, // handle all encodings
		CURLOPT_AUTOREFERER => true, // set referer on redirect
		CURLOPT_CONNECTTIMEOUT => 120, // timeout on connect
		CURLOPT_TIMEOUT => 120, // timeout on response

	);

	if(!empty($headers)) {
		$options[CURLOPT_HTTPHEADER] = $headers;
	}

	if($user_name && $password) {
		$options[CURLOPT_USERPWD] = "$user_name:$password";
	}




	if (!empty ($post_arr)) {
		if(!$is_put_method && !$is_patch_method) {
			$options[CURLOPT_POST] = 1; // its a post request
		}
		if($is_put_method) {
			$options[CURLOPT_CUSTOMREQUEST] = "PUT";
		}
		else if($is_patch_method) {
			$options[CURLOPT_CUSTOMREQUEST] = "PATCH";
		}

		$options[CURLOPT_POSTFIELDS] = $post_arr; // data for post request

	}


	$ch = curl_init($url);
	curl_setopt_array($ch, $options);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//	curl_setopt($ch, CURLOPT_VERBOSE, true);


	$response = curl_exec($ch);

	//$error = curl_error($ch);
	//var_dump($error);
	//exit();
	//you can safely remove calls to curl_close()
//	curl_close($ch);  no more required - php 8.5

	return  $response;
}

function curl_put_file($url,$headers, $file_path) {

	$options = array (
		CURLOPT_COOKIESESSION => false,
		CURLOPT_RETURNTRANSFER => true, // return web page
		CURLOPT_FOLLOWLOCATION => true, // follow redirects
		CURLOPT_ENCODING => true, // handle all encodings
		CURLOPT_AUTOREFERER => true, // set referer on redirect
		CURLOPT_CONNECTTIMEOUT => 120, // timeout on connect
		CURLOPT_TIMEOUT => 120, // timeout on response

	);

	if(!empty($headers)) {
		$options[CURLOPT_HTTPHEADER] = $headers;
	}
	$options[CURLOPT_CUSTOMREQUEST] = "PUT";
	$file_size = filesize($file_path);
	$stream = fopen($file_path, 'rb');

	$options[CURLOPT_INFILESIZE] = $file_size;
	$options[CURLOPT_INFILE] = $stream;
//	$options[CURLOPT_VERBOSE] = 1;
	$options[CURLOPT_UPLOAD] = 1;








	$ch = curl_init($url);
	curl_setopt_array($ch, $options);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);


	$response = curl_exec($ch);
	if($stream) {
		fclose($stream);
	}
	//$error = curl_error($ch);
	//var_dump($error);
	//exit();
	//curl_close($ch); no more required - php 8.5

	return  $response;
}


function curl_with_header($url,$headers = array(), $post_arr = array (), $is_put_method = false, $return_response_header =false) {

	$options = array (
		CURLOPT_COOKIESESSION => false,
		CURLOPT_RETURNTRANSFER => true, // return web page
		CURLOPT_FOLLOWLOCATION => true, // follow redirects
		CURLOPT_ENCODING => true, // handle all encodings
		CURLOPT_AUTOREFERER => true, // set referer on redirect
		CURLOPT_CONNECTTIMEOUT => 120, // timeout on connect
		CURLOPT_TIMEOUT => 120, // timeout on response

	);

	if(!empty($headers)) {
		$options[CURLOPT_HTTPHEADER] = $headers;
	}



	if (!empty ($post_arr)) {
		if(!$is_put_method) {
			$options[CURLOPT_POST] = 1; // its a post request
		}
		if($is_put_method) {
			$options[CURLOPT_CUSTOMREQUEST] = "PUT";
		}

		$options[CURLOPT_POSTFIELDS] = $post_arr; // data for post request

	}

	$ch = curl_init($url);
	curl_setopt_array($ch, $options);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

	$header_parser = new class {
		public $response_headers = array();
		public function extract($curl, $header_lines) {

			$len = strlen($header_lines);
			$header_lines_arr = @explode(':', $header_lines, 2);
			if (count($header_lines_arr) < 2)  { // ignore invalid headers
				return $len;
			}
			$this->response_headers[strtolower(trim($header_lines_arr[0]))] = trim($header_lines_arr[1]);
			return $len;
		}
	};

	if($return_response_header) {
		curl_setopt($ch, CURLOPT_HEADERFUNCTION,array($header_parser, 'extract'));

	}

	$response = curl_exec($ch);
	//curl_close($ch);  no more required - php 8.5

	return $return_response_header ? array ("body"=>$response, "header"=>$header_parser->response_headers) : $response;
}

function get_export_records_as_csv($col_names, $rows) {

	$out = '';
	$out = get_export_array($out, $col_names, ",", '"');

	foreach ($rows as $row) {
		$out = get_export_array($out, $row, ",", '"');
	}
	return $out;

}

function export_records($file_name, $col_names, $rows) {

	$out = get_export_records_as_csv($col_names, $rows);

	header('Content-type: application/csv');

	header("Content-Disposition: attachment; filename=\"$file_name\"");
	echo $out;
	exit ();

}



function get_export_array($out, $arr, $delim = ",", $enclosure = '"') {
	$n = 0;
	$arr_sz = count($arr);
	foreach ($arr as $col) {
		if ($n == ($arr_sz -1)) {
			$delim = "";
		}
		$out .= get_export_col($col, $delim, $enclosure);
		$n++;
	}
	return get_export_row($out);
}


function get_export_col($col, $delim = ",", $enclosure = '"') {
	if(is_null($col)) {
		$col = "";
	}

	return $enclosure . str_replace($enclosure, $enclosure . $enclosure, $col) . $enclosure . $delim;
}

function get_export_row($out) {
	$newline = "\n";
	$out .= $newline;
	return $out;
}

function get_mailchimp_user_id() {
	$ci = & get_instance();
	$ci->load->model('users');

	$pseudo_mailchimp_account_email = $ci->config->item('pseudo_mailchimp_account_email');
	$user = $ci->users->get_by_email($pseudo_mailchimp_account_email);
	$id = is_null($user) ? '' : $user->id;
	if (!$id) {
			$id = $ci->users->create(array(
			'email'=>$pseudo_mailchimp_account_email,
			'first_name' => 'Mailchimp',
			'last_name' => '',
			'password' => '2ykLKzAJUW/mNJmtct9TH0',
			'avatar' => 'mailchimp.png',
		));
	}
	return $id;

}

function download_sample_csv($folder_name, $file_name) {
	$file_cont = file_get_contents($folder_name.$file_name);

	header("Cache-Control: public");
	header("Content-Description: File Transfer");
	header('Content-disposition: attachment; filename=' . $file_name);
	header("Content-type: application/text");
	header("Content-Transfer-Encoding: binary");
	header('Content-Length: ' . strlen($file_cont));
	echo $file_cont;
	exit();

}

function _get_encode_consts () {
	$o = new StdClass;
	$o->offset = 4838473;
	$o->replace_from = array('+', '/', '=');
	$o->replace_to =  array('space1', 'space2', 'space3');
	return $o;
}
function encode_number($prefix_str, $number) {
	$o = _get_encode_consts();
	$val = $number + $o->offset;
	$str = "$prefix_str".$val;
	return  str_replace ($o->replace_from, $o->replace_to, base64_encode($str));
}
function decode_str($encoded) {
	$o = _get_encode_consts();
	$decoded =  base64_decode (str_replace ($o->replace_to, $o->replace_from, $encoded));
	$type = substr($decoded, 0, 1);
	$number = intval (substr($decoded, 1)) - $o->offset;
	return array('type' => $type, 'number' => $number);
}


function register_api_stat($type_id) {
	$ci = & get_instance();
	$ci->load->model('api_stats');
	$today = date('Y-m-d');
	$record = $ci->api_stats->get_by_type_and_date($type_id, $today);
	if(is_null($record)) {
		$id = $ci->api_stats->create(array('type_id'=>$type_id, 'date'=>$today, 'count'=>1));
	}
	else {
		$count = $record->count + 1;
		$ci->api_stats->update($record->id, array( 'count'=>$count));
	}

}



function get_crm_user_id($first_name, $last_name="", $email="", $role="") {
    $ci = & get_instance();
    $ci->load->model('users');
    $user_id = $ci->users->get_id_by_first_name_last_name_email($first_name, $last_name, $email);
    if(!$user_id) {
      $values = array();
      $values['email'] = $email ? $email: $first_name.'-'.time()."@cvelectronics.co.uk";
      $values['first_name'] = $first_name;
      $values['last_name'] = $last_name;
      $values['is_active'] = VALUE_NO;
      $values['last_ip'] = '127.1.1.1';
			$values['role'] = $role ? $role : Users :: AGENT_ROLE;
      $user_id = $ci->users->create($values);
    }
    return $user_id;
}

function is_working_hour_london ($is_short_message_type = false) {
	if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
		return true;
	}
	if($is_short_message_type) {
		return is_8_30_5_hour_london();
	}
 return is_9_30_5_hour_london();
}

function is_8_30_5_hour_london() {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');

	$now_h = intval(date("H"));
	$now_minutes = intval(date("i"));
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}

	$is_after_8_30 = $now_h >= 8 && $now_minutes >= 30 && $now_h < 9;
	$is_within_9_17 = ($now_h >= 9 && $now_h <= 17);
	return ($is_after_8_30 || $is_within_9_17);
}

function is_9_30_5_hour_london() {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');

	$now_h = intval(date("H"));
	$now_minutes = intval(date("i"));
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}
	//return ($now_h >= 9 && $now_h <= 17);
//	return ($now_minutes >= 30 && $now_h >= 9 && $now_h <= 17);

	$is_after_9_30 = $now_h >= 9 && $now_minutes >= 30 && $now_h < 10;
	$is_within_10_17 = ($now_h >= 10 && $now_h <= 17);
	return ($is_after_9_30 || $is_within_10_17);
}


function is_7_30_12_hour_london() {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');

	$now_h = intval(date("H"));
	$now_minutes = intval(date("i"));
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}

	$is_after_7_30 = $now_h >= 7 && $now_minutes >= 30 && $now_h < 8;
	$is_within_8_12 = ($now_h >= 8 && $now_h <= 12);
	return ($is_after_7_30 || $is_within_8_12);
}

function is_12_16_hour_london() {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');

	$now_h = intval(date("H"));

	if($default_tz) {
		date_default_timezone_set($default_tz);
	}


	return ( $now_h >= 12 &&  $now_h <= 16);
}




function is_8_13_hour_london () {
	if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
		return true;
	}
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');

	$now_h = intval(date("H"));
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}
	return ($now_h >= 8 && $now_h <= 13);
}


function get_availability_details ($user, $date_ymd, $availability_records) {
	$ci = & get_instance();
	$ci->load->model('availabilities');

	$o = new StdClass;


	$o->hrs = $user->availability_hours;
	$o->d_date = $date_ymd;
	$o->is_today =  $o->d_date == date('Y-m-d');
	$o->default_date_ts = strtotime($o->d_date);
	$o->week_day = date('w', $o->default_date_ts);
	$o->d = date('d', $o->default_date_ts);
	$o->is_holiday =  get_is_weekend_or_off_day($user->availability_days, $o->default_date_ts);
	if($o->is_holiday) {
		$o->hrs = 0;
	}
	$o->status_label = $o->is_holiday ? "Holiday" : "";
	$o->status_color = "secondary";
	$o->reason = "";

	$o->availability_id = null;
	foreach ($availability_records as $ar) {
		if($ar->date == $o->d_date) {
			$o->hrs = $ar->hours;
			$o->availability_id = $ar->id;
			$o->default_date_ts = strtotime($ar->date);

			$o->is_holiday =false;
			if($ar->status_id == Availabilities:: HOLIDAY || get_is_weekend_or_off_day($user->availability_days, $o->default_date_ts)) {
				$o->is_holiday = true;
			}
			$o->status_label = get_availability_status_label($ar->status_id);
			$o->status_color = get_availability_status_color($ar->status_id);
			if($ar->status_id == Availabilities:: OTHER) {
				$o->reason = $ar->reason;
			}
			break;
		}
	}
 return $o;

}



function decode_special_characters($str) {
	return  str_replace(array("BRACKETOPEN", "BRACKETCLOSE") , array("(", ")"),$str);
}

function get_temp_file_path ($folder_name, $file_name) {
  $temp_dir = sys_get_temp_dir();
  $temp_directory_path = $temp_dir.DIRECTORY_SEPARATOR.$folder_name;
  if (!is_dir($temp_directory_path)) {
    // Attempt to create the directory
    if (!mkdir($temp_directory_path, 0755, true)) {
      throw new Exception ("get_temp_file_path: Error while creating temporary directory $directory_path ");
    }
  }
  return $temp_directory_path.DIRECTORY_SEPARATOR. $file_name;
}

function get_next_agent_user() {
	$ci = & get_instance();
	$ci->load->model('settings');

	$current_agent_index = intval($ci->settings->get_value(Settings::CURRENT_AGENT_INDEX_VALUE));

	$next_agent_index = $current_agent_index + 1;
	$ci->settings->set_value(Settings::CURRENT_AGENT_INDEX_VALUE, $next_agent_index);


	$sender_agent_emails = $ci->config->item('sender_agent_emails');
	$next_agent_email =  "";

	if(!empty($sender_agent_emails)) {
		$i = $next_agent_index%count($sender_agent_emails);
		$next_agent_email = $sender_agent_emails[$i];
	}



	$next_agent = $next_agent_email? $ci->users->get_by_email($next_agent_email) : null;
	if(is_null($next_agent)) {
		$next_agent = get_admin_user();
	}
	return $next_agent;
}



/* End of file common_helper.php */
