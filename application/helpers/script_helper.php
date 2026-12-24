<?php


/*
* Created on November 20, 2023
*
* Bispark Software Services
* www.bispark.com
*/

function stylesheet($filename) {

	return '<link type="text/css" href="' . RESOURCES_URL . 'css/' . $filename . '.css" rel="stylesheet">' . "\n";

}


function javascript($filename) {

	return '<script  src="' . RESOURCES_URL . 'js/' . $filename . '.js"></script>' . "\n";

}

function emit_json($json_encoded) {
	header('Access-Control-Allow-Origin: *');
	header('content-type: application/json; charset=utf-8');

	if (isset ($_GET['callback'])) {
		echo $_GET['callback'] . '(' . $json_encoded . ')';
	} else {
		echo $json_encoded;
	}
	exit ();
}

function get_error_delimiters() {
	return array (
		'<span >',
		'</span>'
	);
}
function error_box($id, $text) {
	return '<div id="' .
	$id . '" class="crm-field-error">' . $text . '</div>';
}
function info_box($id, $text) {
	return '<div class="crm-field-info-text" id="' .
	$id . '">' . $text . '</div>';
}

function set_flash_message($msg, $is_error = false) {
	$ci = & get_instance();
	$ci->session->set_userdata('flash_message', $msg);
	if($is_error) {
		$ci->session->set_userdata('flash_message_type', 'error');
	}
	return true;
}

function show_flash_message($flash_the_message = true) {
	$ci = & get_instance();

	$flash_message = $ci->session->userdata('flash_message');
	$message_type = $ci->session->userdata('flash_message_type');

	if ($flash_message && $flash_message != '') {
		if($message_type && $message_type == 'error') {
			_show_flash_danger ($flash_message);
		}
		else {
				_show_flash_info ($flash_message, $flash_the_message);
		}
		set_flash_message(''); //clear
		$ci->session->set_userdata('flash_message_type', '');
		return true;
	}
	return false;
}
function _show_flash_info ($msg, $flash_the_message = true) {
	$flash_message_cls = $flash_the_message? 'flash_message' : '';
	echo '<div class="alert alert-info alert-dismissible fade '.$flash_message_cls.' show mt-3" role="alert">'.
	'<i class="bi bi-info-circle me-1"></i>&nbsp;'.
	$msg.
	'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'.
	'</div>';
}

function _show_flash_danger ($msg) {
	echo '<div class="alert alert-danger alert-dismissible  show mt-3" role="alert">'.
	'<i class="bi bi-exclamation-triangle me-1"></i>&nbsp;'.
	$msg.
	'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'.
	'</div>';

}


function show_info($message = "", $mb_top ="") {

	if ($message) {

		echo '<div class="alert alert-info alert-dismissible '.$mb_top.' fade show" role="alert">'
		.'<i class="bi bi-exclamation-octagon me-1"></i>&nbsp;'
		.$message
		.'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'.
		'</div>';

		return true;
	}
	return false;
}


function show_errors($errors_arg = array ()) {

	$errors = array ();
	if (!empty ($errors_arg)) {
		foreach ($errors_arg as $error) {
			$error = trim($error);
			if ($error) {
				$errors[] = $error;
			}
		}
	}
	if ( !empty ($errors)) {
		$error_message = @implode(', ', $errors) ;

		echo '<div class="alert alert-danger alert-dismissible  fade show" role="alert">'
		.'<i class="bi bi-exclamation-triangle me-1"></i>&nbsp;'
		.$error_message
		.'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'.
		'</div>';

		return true;
	}
	return false;
}

function respond_xml($status, $msg, $msg2="") {
	header('Content-type: text/xml');

	/*echo "<?xml version=\"1.0\" encoding=\"UTF-8\" ?><response><status>ok</status><message>1234567890</message></response>"; */

	echo "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>";
	echo "<response>";
	echo "<status>";
	echo $status;
	echo "</status>";
	echo "<message><![CDATA[" . $msg . "]]></message>"; //The "]]>" that marks the end of the CDATA section cannot contain spaces or line breaks.

	if($msg2) {
		echo "<message2><![CDATA[" . $msg2 . "]]></message2>";
	}
	echo "</response>";
	exit ();
}

function respond_authenticate($msg = '') {
	respond_xml('authenticate', $msg);
}
function respond_error($msg) {
	respond_xml('error', $msg);
}
function respond_success($msg = '') {
	respond_xml('ok', $msg);
}

function respond_redirect($url) {
	respond_xml('redirect', $url);
}

function respond_export_and_reload($export_url) {
	respond_xml('export_and_reload', $export_url);
}

function respond_success_multiple($msg1, $msg2) {
	respond_xml('ok', $msg1, $msg2);
}

function set_left_navigation_collapsed ($flag) {
	$ci = & get_instance();
	$ci->session->set_userdata('is_nav_collapsed', $flag);
}

function get_all_spaces_removed($str) {
	return preg_replace('/\s+/u', '', $str);
}

function get_exclude_this_item($item) {
	$ci = & get_instance();
	foreach ($ci->config->item('order_item_exclude_patterns') as $pattern) {
		if(str_contains(strtolower($item->name),$pattern)
		||  (isset($item->code) && str_contains(strtolower($item->code),$pattern))
		|| (isset($item->part_number) && str_contains(strtolower($item->part_number),$pattern))
		) {
		 return true;
		}
	}
	return false;
}

function get_lead_contact_formatted ($vq_lead) {
	$lines = array();
	if($vq_lead->phone) {
		$lines[] = $vq_lead->phone;
	}
	if($vq_lead->email) {
		$lines[] = $vq_lead->email;
	}

	return empty($lines)? '' :  @implode("<br>", 	$lines);
}

/* lead = vq_lead or leadinfo_deails record */
function get_lead_address_formatted ($lead) {
	$address = array();
	if(isset($lead->address) && $lead->address)   {
		$address[] = ucwords($lead->address);
	}
	else if(isset($lead->address1) && $lead->address1)   {
		$address[] = ucwords($lead->address1);
	}
	$line = array();
	if($lead->city) {
		$line[] = ucwords($lead->city);
	}
	if($lead->state) {
		$line[] = ucwords($lead->state);
	}
	if(!empty($line)) {
		$address[] = @implode(", ", $line);
	}
	if($lead->country) {
		$address[] = ucwords($lead->country);
	}
	return @implode("<br> ", 	$address);
}

function get_customer_address_lines ($customer) {
	$lines = array();
	if(isset($customer->shipping_address1) && $customer->shipping_address1) {
		$lines[] = $customer->shipping_address1;
	}
	if(isset($customer->shipping_address2) && $customer->shipping_address2) {
		$lines[] = $customer->shipping_address2;
	}
	if(isset($customer->shipping_address3) && $customer->shipping_address3) {
		$lines[] = $customer->shipping_address3;
	}
	if(empty($lines)) {

		if(isset($customer->billing_address1) && $customer->billing_address1) {
			$lines[] = $customer->billing_address1;
		}
		if(isset($customer->billing_address2) && $customer->billing_address2) {
			$lines[] = $customer->billing_address2;
		}
		if(isset($customer->billing_address3) && $customer->billing_address3) {
			$lines[] = $customer->billing_address3;
		}

	}
	return $lines;
}


function get_customer_address_line ($customer) {
	$first_line = array();
	if(isset($customer->shipping_address1) && $customer->shipping_address1) {
		$first_line[] = $customer->shipping_address1;
	}
	if(isset($customer->shipping_address2) && $customer->shipping_address2) {
		$first_line[] = $customer->shipping_address2;
	}
	if(isset($customer->shipping_address3) && $customer->shipping_address3) {
		$first_line[] = $customer->shipping_address3;
	}
	if(empty($first_line)) {

		if(isset($customer->billing_address1) && $customer->billing_address1) {
			$first_line[] = $customer->billing_address1;
		}
		if(isset($customer->billing_address2) && $customer->billing_address2) {
			$first_line[] = $customer->billing_address2;
		}
		if(isset($customer->billing_address3) && $customer->billing_address3) {
			$first_line[] = $customer->billing_address3;
		}

	}
	return @implode(", ", 	$first_line);
}

function get_customer_address_formatted($customer) {
	$address = array();

	$first_line = array();
	if(isset($customer->shipping_address1) && $customer->shipping_address1) {
		$first_line[] = $customer->shipping_address1;
	}
	if(isset($customer->shipping_address2) && $customer->shipping_address2) {
		$first_line[] = $customer->shipping_address2;
	}
	if(isset($customer->shipping_address3) && $customer->shipping_address3) {
		$first_line[] = $customer->shipping_address3;
	}

	$address[] = @implode( ", ", $first_line);

	$second_line = array();

	if(isset($customer->shipping_city) && $customer->shipping_city) {
		$second_line[] = $customer->shipping_city;
	}
	if(isset($customer->shipping_state) && $customer->shipping_state) {
		$second_line[] = $customer->shipping_state;
	}
	if(isset($customer->shipping_zip) && $customer->shipping_zip) {
		$second_line[] = $customer->shipping_zip;
	}
	if(isset($customer->shipping_country) && $customer->shipping_country) {
		$second_line[] = $customer->shipping_country;
	}

	$address[] = @implode( ", ", $second_line);

	return @implode("<br>", 	$address);
}

function get_customer_country($customer) {
	if(isset($customer->shipping_country)  && $customer->shipping_country) {
		return  $customer->shipping_country;
	}
	if(isset($customer->billing_country)  && $customer->billing_country) {
		return  $customer->billing_country;
	}
	return '';
}
function get_customer_zip($customer) {
	if(isset($customer->shipping_zip)  && $customer->shipping_zip) {
		return  $customer->shipping_zip;
	}
	if(isset($customer->billing_zip)  && $customer->billing_zip) {
		return  $customer->billing_zip;
	}
	return '';
}

function get_customer_city($customer) {
	if(isset($customer->shipping_city)  && $customer->shipping_city) {
		return  $customer->shipping_city;
	}
	if(isset($customer->billing_city)  && $customer->billing_city) {
		return  $customer->billing_city;
	}
	return '';
}
function get_customer_state($customer) {
	if(isset($customer->shipping_state)  && $customer->shipping_state) {
		return  $customer->shipping_state;
	}
	if(isset($customer->billing_state)  && $customer->billing_state) {
		return  $customer->billing_state;
	}
	return '';
}


function get_part_group_type_label ($type_id) {
	$ci = & get_instance();
	$ci->load->model('part_groups');
	if($type_id == Part_groups :: TYPE_PRIMARY) {
		return "Primary";
	}
	if($type_id == Part_groups :: TYPE_SECONDARY) {
		return "Secondary";
	}
	return "";
}

function get_collection_type_label ($status_id) {
	$ci = & get_instance();
	if($status_id == $ci->config->item('uk_collection_id')) {
		return "UK";
	}
	if($status_id == $ci->config->item('international_collection_id')) {
		return "International";
	}
	return "";
}
function get_parcel_status_label ($tag) {
	$label= !is_null($tag) ? $tag : '';
	switch (strtolower($label)) {
		case "inforeceived":
		case "info_received":
		$label = "Information Received";
		break;

		case "intransit":
		case "in_transit":
		$label = "In Transit";
		break;

		case "outfordelivery":
		case "out_for_delivery":
		$label = "Out for Delivery";
		break;

		case "attemptfail":
		case "attempt_failed":
		case "failed_attempt":

		$label = "Attempt Failed";
		break;

		case "availableforpickup":
		case "available_for_pickup":
		$label = "Available for Pickup";
		break;

		case "exception":
		$label = "Exception";
		break;

		default:
		break;
	}
	return ucwords_null($label);
}

function get_link_obj($sort_col, $sort_order, $col_name) {
	$link_obj = new StdClass;
	$link_obj->next_order = "asc";
	$link_obj->img = "";
	if ($sort_col == $col_name) {
		if ($sort_order == 'asc') {
			$link_obj->next_order = "desc";
			$link_obj->img = '<i class="bi bi-caret-up"></i>';
		} else
		if ($sort_order == 'desc') {
			$link_obj->next_order = "asc";
			$link_obj->img = '	<i class="bi bi-caret-down"></i>';
		}
	}
	return $link_obj;
}

function count_pending_callbacks () {
	$ci = & get_instance();
	$ci->load->model('notes');
	$ci->load->model('enquiry_notes');
	$callback_required = VALUE_YES;
	$pending_customer_callback_count = $ci->notes->count_records(  $callback_required);
	$pending_cenquiry_callback_count = $ci->enquiry_notes->count_records(  $callback_required);
	return $pending_customer_callback_count + $pending_cenquiry_callback_count;
}

function get_user_notes ( $limit, $user_id="") {
	$ci = & get_instance();
	$ci->load->model('notes');
	$ci->load->model('enquiry_notes');
	$ci->load->model('marketing_lead_notes');
	$ci->load->model('vq_lead_notes');

	$callback_required = VALUE_YES;

	$limit = $limit ? $limit : $ci->config->item("dashboard_notes_list_size");

	$assoc = array();
	$criteria_customer = $user_id ? "notes.user_id = '$user_id'" : "";
	$criteria_enquiry = $user_id ? "enquiry_notes.user_id = '$user_id'" : "";
	$criteria_marketing = $user_id ? "marketing_lead_notes.user_id = '$user_id'" : "";
	$criteria_vq = $user_id ? "vq_lead_notes.user_id = '$user_id'" : "";


	$assoc['customer'] = $ci->notes->list_records( 0,  $limit, 'created', 'desc', $callback_required, "", $criteria_customer);
	$notes_count = count($assoc['customer']);


	$assoc['enquiry'] = array();
	$assoc['marketing_lead'] = array();
	$assoc['vq_lead'] = array();
	if($notes_count < $limit) {

		$assoc['enquiry'] = $ci->enquiry_notes->list_records( 0,  $limit - $notes_count, 'created', 'desc', $callback_required, "", $criteria_enquiry);
	 	$notes_count = $notes_count + count($assoc['enquiry']);
	}
	if($notes_count < $limit) {
		$assoc['marketing_lead'] = $ci->marketing_lead_notes->list_records( 0, $limit - $notes_count, 'created', 'desc', $callback_required, "", $criteria_marketing);
		$notes_count = $notes_count + count($assoc['marketing_lead']);
	}
	if($notes_count < $limit) {
		$assoc['vq_lead'] = $ci->vq_lead_notes->list_records( 0,  $limit - $notes_count, 'created', 'desc', $callback_required, "", $criteria_vq);
	  $notes_count = $notes_count + count($assoc['vq_lead']);
	}

	$all_notes_count = $ci->notes->count_records(  $callback_required, "", $criteria_customer) +
	$ci->enquiry_notes->count_records(  $callback_required, "", $criteria_enquiry) +
	$ci->marketing_lead_notes->count_records(  $callback_required, "", $criteria_marketing) +
	$ci->vq_lead_notes->count_records(  $callback_required, "", $criteria_vq);

	return array('notes' => $assoc, 'all_notes_count' => $all_notes_count);
}


function get_notes_list($data) {
	$ci = & get_instance();
	$ci->load->model('notes');
	$ci->load->model('enquiry_notes');
	$ci->load->model('marketing_lead_notes');
	$ci->load->model('vq_lead_notes');

	$data['customer_view_url'] = get_customer_view_url();
	$dashboard_notes_list_size= $ci->config->item("dashboard_notes_list_size");


	$assoc= get_user_notes ( $dashboard_notes_list_size);
	$data['notes'] = $assoc['notes'];
	$data['all_notes_count'] = $assoc['all_notes_count'];


	$data['has_more_notes'] = false; // $all_notes_count > $dashboard_notes_list_size;
	return $ci->load->view('admin/dashboard/notes_list', $data, TRUE);
}

/*
function get_latest_note($customer_id) {
	$ci = & get_instance();
	$ci->load->model('notes');
	$data['notes'] = $ci->notes->list_records( 0,  1, 'created', 'desc', VALUE_YES, $customer_id);

	return $ci->load->view('customer/info/note_card', $data, TRUE);
}
*/


//thanks to https://stackoverflow.com/questions/13666857/convert-mysql-datetime-to-php-unixtime
/*
function convert_mysql_ymdhis_to_ts ($ymdhis_str) {
	$hour = 0; $minute = 0; $second = 0; $month = 0; $day =0; $year = 0;
	//testing
	// $ymdhis_str = "2020-07-17 05:34:00";
	// $ymdhis_str=null;

	$date= ''; $time = '';
	$arr = @explode(' ', $ymdhis_str);
	if(count($arr) == 2) {
		$date= $arr[0]; $time = $arr[1];
	}

	if($date) {
		$arr = @explode('-', $date);
		if(count($arr) == 3) {
			$year= $arr[0]; $month = $arr[1]; $day = $arr[2];
		}
	}
	if($time) {
		$arr = @explode(':', $time);
		if(count($arr) == 3) {
			$hour= $arr[0]; $minute = $arr[1]; $second = $arr[2];
		}
	}
	// throw new Exception('convert_mysql_ymdhist_to_ts '. print_r(array($hour, $minute, $second, $month, $day, $year), true));
	if($month > 0 && $day > 0 && $year > 0) {
		return mktime($hour, $minute, $second, $month, $day, $year);
	}

	return 0;

} */

function is_valid_ymdhis ($ymd_his) {
	return $ymd_his && strpos($ymd_his, '0000-') === false && strpos($ymd_his, '1970-') === false && strpos($ymd_his, '1969-') === false;
}

function get_date_formatted_dmy($ymd_his) {

	if (is_valid_ymdhis ($ymd_his)) {
		return date('d/m/Y', strtotime($ymd_his));
	}
	return '';
}
function get_date_formatted_ymd($ymd_his) {

	if (is_valid_ymdhis ($ymd_his)) {
		return date('Y-m-d', strtotime($ymd_his));
	}
	return '';
}
function fix_ts_1970_NOT_USED ($ts) {

	if(date('Y', $ts) <= 1970) {
		return 0;
	}
	return $ts;
}




function is_ts_overdue($ts) {
	$today_ymd = date("Y-m-d 00:00:00");

	if ($ts > 0) {
		//return time() > $contact_ts;
		return strtotime($today_ymd) > $ts;

	}
	return false;
}

function get_show_review_section($account_type) {
	$o = get_customer_grade($account_type);

	return in_array($o->label, array('PLATINUM', 'GOLD', 'SILVER'));

}

function get_customer_grade_category_label($grade_type='') {
	$ci = & get_instance();
	$ci ->load->model('customers');
	if($grade_type == Customers::NON_BRONZE_NON_COPPER_GRADE) {
		return "Non Bronze, Non Copper";
	}
	else if($grade_type == Customers:: BRONZE_GRADE) {
		return "Bronze";
	}
	else if($grade_type == Customers:: COPPER_GRADE) {
		return "Copper";
	}
	return "";
}

function get_customer_country_type_label($country_type='') {
	$ci = & get_instance();
	$ci ->load->model('customers');
	if($country_type == Customers::COUNTRY_UK) {
		return "UK";
	}
	else if($country_type == Customers:: COUNTRY_NON_UK) {
		return "ROW";
	}

	return "";
}

function get_customer_grade($account_type) {
	$o = new StdClass;
	$o->label = "";
	$o->color = "";
	if($account_type) {
		if(str_starts_with($account_type, "PLATINUM")) {
			$o->label = "PLATINUM";
			$o->color = "#FF4500";
		}
		elseif( str_starts_with($account_type, "GOLD")) {
			$o->label = "GOLD";
			$o->color = "#FF8C00";

		}
		elseif( str_starts_with($account_type, "SILVER")) {
			$o->label = "SILVER";
			$o->color = "#808080";

		}
		elseif( str_starts_with($account_type, "BRONZE")) {
			$o->label = "BRONZE";
			$o->color = "#A0522D";

		}
		elseif( str_starts_with($account_type, "COPPER")) {
			$o->label = "COPPER";
			$o->color = "#E9967A";
		}
	}
	return $o;

}

function get_lead_icon($lead) {

	if($lead) {
		$lead = strtolower($lead);
		if(str_starts_with($lead, "word")) {
			return "leads/wom-70.png";
		}
		if( str_starts_with($lead, "facebook")) {
			return "leads/facebook-70.png";
		}
		if( str_starts_with($lead, "web")) {
			return "leads/website-70.png";
		}
		if( str_starts_with($lead, "cat")) {
			return "leads/catalogue-70.png";
		}
		if( str_starts_with($lead, "linkedin")) {
			return "leads/linkedin-70.png";
		}
		if( str_starts_with($lead, "other")) {
			return "leads/other-70.png";
		}

	}
	//return "leads/other-70x70.png";
	return "leads/other-70.png";
}
function get_is_lead_type_other ($lead) {
	$lead_types = array("facebook", "linkedin", "web", "cat", "word");
	foreach ($lead_types as $lead_type) {
			if(str_starts_with(strtolower($lead), $lead_type)) {
				return false;
			}
	}
	return true;
}

function get_customer_type_icon($type) {

	if($type) {
		$type = strtolower($type);
		if(str_starts_with($type, "bus")) {
			return "customer_types/bus_and_coach-100.png";
		}
		if( str_starts_with($type, "haulage")) {
			return "customer_types/haulage-100.png";
		}
		if( str_starts_with($type, "commercial")) {
			return "customer_types/commercial_repairer-100.png";
		}
		if( str_starts_with($type, "plant")) {
			return "customer_types/plant-100.png";
		}
		if( str_starts_with($type, "vehicle")) {
			return "customer_types/vehicle_manufacturer-100.png";
		}
		if( str_starts_with($type, "municipal")) {
			return "customer_types/municipal-100.png";
		}
		if( str_starts_with($type, "inter")) {
			return "customer_types/international-100.png";
		}
		if( str_starts_with($type, "lease")) {
			return "customer_types/leasing-100.png";
		}
		if( str_starts_with($type, "factor")) {
			return "customer_types/factor-100.png";
		}
		if( str_starts_with($type, "other")) {
			return "customer_types/other-100.png";
		}
	}
	return "";
}
function get_fleet_brand_names() {
	$ci = & get_instance();
	$fleet_rankings = get_fleet_rankings(); //$ci->config->item('fleet_rankings');
	return array_keys($fleet_rankings);
}

function get_brand_fleets($customer, $brand) {
	$fleets = array();
	$brand_lcase = strtolower($brand);

	if(isset($customer->$brand_lcase) && $customer->$brand_lcase) {
		$fleets = @explode(",", $customer->$brand_lcase);
	}
	return 	$fleets;
}

function get_brand_and_fleets($customer) {
	$ci = & get_instance();
	$ci ->load->model('items');


	$assoc = array();
	$all_lower = array();
	if($customer->mercedes) {
		$assoc[] = array("brand"=> "Mercedes", "fleet"=>$customer->mercedes);
		$all_lower[] = "mercedes";
	}
	if($customer->man) {
		$assoc[] = array("brand"=> "MAN", "fleet"=>$customer->man);
		$all_lower[] = "man";
	}
	if($customer->volvo) {
		$assoc[] = array("brand"=> "Volvo", "fleet"=>$customer->volvo);
		$all_lower[] = "volvo";
	}
	if($customer->daf) {
		$assoc[] = array("brand"=> "DAF", "fleet"=>$customer->daf);
		$all_lower[] =  "daf";
	}
	if($customer->renault) {
		$assoc[] = array("brand"=> "Renault", "fleet"=>$customer->renault);
		$all_lower[] =  "renault";
	}
	if($customer->iveco) {
		$assoc[] = array("brand"=> "Iveco", "fleet"=>$customer->iveco);
		$all_lower[] =  "iveco";
	}
	if($customer->scania) {
		$assoc[] = array("brand"=> "Scania", "fleet"=>$customer->scania);
		$all_lower[] ="scania";
	}

	/*$item_vehicle_types = array('man', 'DAF', 'volvo', 'scania', 'Mercedes', 'Iveco', 'RENAULT');*/

	$item_vehicle_types = $ci->items->get_customer_vehicle_types($customer->id);
	foreach ($item_vehicle_types as $item_vehicle_type) {
		$vehicle_type = strtolower($item_vehicle_type);
		if($vehicle_type && !in_array ($vehicle_type, $all_lower)) {
			$brand = ($vehicle_type == 'man' || $vehicle_type == 'daf') ? strtoupper($vehicle_type): ucfirst($vehicle_type);
			$assoc[] = array("brand"=> $brand, "fleet"=>$item_vehicle_type);
		}
	}
	return $assoc;
}

function get_customer_fleets($customer) {
	$ci = & get_instance();
	$ci ->load->model('items');

	$strs = array();
	$all_lower = array();
	if(!$customer) {
		return $strs;
	}
	if($customer->mercedes) {
		$strs[] = "Mercedes";
		$all_lower[] = "mercedes";
	}
	if($customer->man) {
		$strs[] = "Man";
		$all_lower[] = "man";
	}
	if($customer->volvo) {
		$strs[] = "Volvo";
		$all_lower[] = "volvo";
	}
	if($customer->daf) {
		$strs[] =  "DAF";
		$all_lower[] =  "daf";
	}
	if($customer->renault) {
		$strs[] =  "Renault";
		$all_lower[] =  "renault";
	}
	if($customer->iveco) {
		$strs[] =  "Iveco";
		$all_lower[] =  "iveco";
	}
	if($customer->scania) {
		$strs[] ="Scania";
		$all_lower[] ="scania";
	}

	/*$item_vehicle_types = array('man', 'DAF', 'volvo', 'scania', 'Mercedes', 'Iveco', 'RENAULT');*/

	$item_vehicle_types = $ci->items->get_customer_vehicle_types($customer->id);

	foreach ($item_vehicle_types as $item_vehicle_type) {
		$vehicle_type = strtolower($item_vehicle_type);
		if($vehicle_type && !in_array ($vehicle_type, $all_lower)) {
			$strs[] = $item_vehicle_type;
		}
	}
	return $strs;
}

function get_fleet_rank ($vehicle_type) {
		$ci = & get_instance();
		$fleet_rankings = get_fleet_rankings();// $ci->config->item('fleet_rankings');

		foreach ($fleet_rankings as $key=>$rank) {
			if(strcasecmp($vehicle_type, $key) == 0) {
				return $rank;
			}
		}
		return 1000;
}
function get_customer_vehicle_type_and_product_term ($customer_id, $for_latest_order = false) {
	$ci = & get_instance();
	$ci ->load->model('orders');
	$ci ->load->model('items');
	$ret = array('vehicle_type'=>"", 'product_term'=>"");
	$order_id = "";

	if($for_latest_order) {
	 $order = 	$ci->orders->get_latest_closed_order($customer_id, array('id'));
	 if(!is_null($order)) {
		 $order_id = $order->id;
	 }
	}

	$records = $ci->items->list_vehicle_types_and_product_terms ($customer_id, $order_id);
	$vehicle_types = array();
	$product_terms = array();

	foreach ($records as $record) {
		if($record->vehicle_type) {
			$vehicle_types[] = $record->vehicle_type;
		}
		if($record->product_term) {
			$product_terms[] = $record->product_term;
		}
	}
	if(!empty($vehicle_types)) {
		$ret["vehicle_type" ] = count($vehicle_types) > 1 ? "multiple":$vehicle_types[0];
	}
	if(!empty($product_terms)) {
		$ret["product_term" ] = count($product_terms) > 1 ? "multiple":$product_terms[0];
	}

	return $ret;
}

function get_customer_vehicle_type ($customer_id) {
	$ci = & get_instance();
	$ci ->load->model('items');
	$vehicle_types = $ci->items->get_customer_vehicle_types ($customer_id);

	$vehicle_types = array_filter($vehicle_types);
	if(empty($vehicle_types)) {
		return "";
	}
	return count($vehicle_types) > 1 ? "Multiple":$vehicle_types[0];
}
function get_customer_product_term ($customer_id) {
	$ci = & get_instance();
	$ci ->load->model('items');
	$product_terms = $ci->items->get_customer_product_terms ($customer_id);

	$product_terms = array_filter($product_terms);
	if(empty($product_terms)) {
		return "";
	}
	return count($product_terms) > 1 ? "Multiple":$product_terms[0];
}


function get_spends_assoc ($items, $customer_id) {
	$assoc = array(
		"Mercedes" => 0, "Man" => 0, "Volvo" => 0, "DAF" => 0, "Renault" => 0, "Iveco" => 0, "Scania" => 0
	);


		foreach($items as $line_item) {
			if(!isset($line_item->vehicle_type) || $line_item->customer_id != $customer_id) {
				continue;
			}


			$vehicle_type = strtolower($line_item->vehicle_type);
			foreach ($assoc as $brand=>$spend) {
				if(str_starts_with($vehicle_type, strtolower($brand))) {
					$assoc[$brand] = $spend + $line_item->total_price;
					break;
				}
			}

	}

	$ret = array();

	foreach ($assoc as $brand=>$spend) {
		if($spend > 0) {
			$ret[$brand] = $spend;
		}
	}
	return $ret;
}


function get_usage_assoc($items, $customer_id) {
	$brand_assoc = array(
		"Mercedes" => array(), "Man" => array(), "Volvo" => array(), "DAF" => array(), "Renault" => array(), "Iveco" => array(), "Scania" => array()
	);

	$brand_category_totals_assoc = array();
	$brand_totals_assoc = array();
	$brand_spends = array();



		foreach($items as $line_item) {
/*|| !isset($line_item->category)*/
			if(!isset($line_item->vehicle_type)  || !isset($line_item->part_number)
		|| $line_item->customer_id != $customer_id) {
				continue;
			}
			$vehicle_type = strtolower($line_item->vehicle_type);


			foreach ($brand_assoc as $brand=>$category_assoc) {
				if(!str_starts_with($vehicle_type, strtolower($brand))) {
					continue;
				}
				//spends
				if(!isset($brand_spends[$brand])) {
					$brand_spends[$brand] = 0.0;
				}
				$brand_spends[$brand] += $line_item->total_price;

				$category = $line_item->category;
				if(!$category) {
					$category = $line_item->fixably_item_category;
				}
				if(!$category) {
					$category = "unclassified";
				}

				if(!isset($category_assoc[$category])) {
					$category_assoc[$category] =   array();
				}

				$product_assoc = $category_assoc[$category];
				if(!isset($product_assoc[$line_item->part_number])) {
					$product_assoc[$line_item->part_number] = 0;
				}
				$product_assoc[$line_item->part_number] +=  $line_item->quantity;

				$brand_category_totals_key = $brand.$category;
				if(!isset($brand_category_totals_assoc[$brand_category_totals_key])) {
					$brand_category_totals_assoc[$brand_category_totals_key] = 0;
				}
				$brand_category_totals_assoc[$brand_category_totals_key] += $line_item->quantity;


				if(!isset($brand_totals_assoc[$brand])) {
					$brand_totals_assoc[$brand] = 0;
				}
				$brand_totals_assoc[$brand] += $line_item->quantity;

				$category_assoc[$category] =   $product_assoc;
				$brand_assoc[$brand] = $category_assoc;


		}
	}


	$ret = array();

	foreach ($brand_assoc as $brand=>$arr) {
		if(!empty($arr)) {
			$ret[$brand] = $arr;
		}
	}
	return array ("brand_assoc" => $ret, "brand_category_totals_assoc" => $brand_category_totals_assoc,	"brand_totals_assoc" => $brand_totals_assoc, "brand_spends"=>$brand_spends);
}



function get_fleet_rankings () {
	$ci = & get_instance();
	$ci->load->model('settings');
	$str = $ci->settings->get_value(Settings::FLEET_RANKINGS);

	$fleet_rankings = $str? unserialize($str) : array();

	if(empty($fleet_rankings)) {
		$fleet_rankings = $ci->config->item('fleet_rankings');
	}


	return $fleet_rankings;
}

function get_grade_margins () {
	$ci = & get_instance();
	$ci->load->model('settings');
	$keyval_arr = @explode(",", $ci->settings->get_value(Settings::CONTACT_DATE_MARGINS));

	$grade_margins = Settings::GRADE_CONTACT_MARGINS;
	foreach ($keyval_arr as $keyval_str) {
		$key_vals = @explode(":", $keyval_str);
		if(count($key_vals) > 1) {
			$grade_margins[$key_vals[0]] = $key_vals[1];
		}
	}
	return $grade_margins;
}

function get_table_rows_per_page()  {
	$ci = & get_instance();
	$ci->load->model('settings');
	$table_rows_per_page = $ci->settings->get_value(Settings::DATA_TABLE_ROWS_PER_PAGE);

	return $table_rows_per_page ? $table_rows_per_page : $ci->config->item('table_rows_page');

}




function get_order_view_url() {
	$ci = & get_instance();
	$api_url = $ci->config->item('fixably_api_url');
	return $api_url."en/orders/";
}
function get_customer_view_url() {
	$ci = & get_instance();
		$api_url = $ci->config->item('fixably_api_url');
	return $api_url."en/users/customers/";
}

function set_view_customer_id ($customer_id="") {
	$ci = & get_instance();
	$ci->session->set_userdata("VIEW_CUSTOMER_ID", $customer_id);
}
function get_view_customer_id () {
	$ci = & get_instance();
	return $ci->session->userdata("VIEW_CUSTOMER_ID");
}

function get_short_message_outbox_status_ids( ) {
	$ci = & get_instance();
	$ci->load->model('short_messages');
	return array(MESSAGE_STATUS_PROCESSING, MESSAGE_STATUS_PENDING, MESSAGE_STATUS_QUEUED, MESSAGE_STATUS_ERROR);
}

function get_message_template_type_label($type_id) {

	$label = "";
	if($type_id == MESSAGE_TYPE_EMAIL) {
		$label = "Email";
	}
	else if($type_id == MESSAGE_TYPE_MMS) {
		$label = "MMS";
	}

	else if($type_id == MESSAGE_TYPE_WHATSAPP) {
		$label = "WhatsApp";
	}
	return $label;

}


function get_short_message_status_label($status_id ) {
	$ci = & get_instance();
	$ci->load->model('short_messages');
	$label = "";
	switch ($status_id) {
		case MESSAGE_STATUS_DRAFT:
		$label = '<span class="badge bg-secondary">Draft</span>';
		break;

		case MESSAGE_STATUS_PENDING:
		$label = '<span class="badge bg-secondary">Scheduled</span>';
		break;

		case MESSAGE_STATUS_PROCESSING:
		$label = '<span class="badge bg-warning">Processing</span>';
		break;

		case MESSAGE_STATUS_SENT:
		$label = '<span class="badge bg-success">Sent</span>';
		break;

		case MESSAGE_STATUS_ERROR:
		$label = '<span class="badge bg-danger">Error</span>';
		break;

		case MESSAGE_STATUS_NEVER_SEND:
		$label = '<span class="badge bg-primary">Not Required</span>';
		break;

		case MESSAGE_STATUS_RECEIVED:
		$label = '<span class="badge bg-success">Inbox</span>';
		break;

		case MESSAGE_STATUS_QUEUED:
		$label = '<span class="badge bg-info">Queued</span>';
		break;




		default:
		break;
	}
	return $label;
}

function get_crm_refresh_status_label($status_val ) {
	$ci = & get_instance();
	$ci->load->model('settings');
	$label = "";
	switch ($status_val) {
		case Settings :: JOB_NONE:
		$label = '';
		break;

		case Settings :: JOB_PENDING:
		$label = '<span class="badge bg-primary">Pending</span>';
		break;

		case Settings :: JOB_INPROGRESS:
		$label = '<span class="badge bg-warning">Processing</span>';
		break;



		default:
		break;
	}
	return $label;

}

function get_repair_request_status_label($status_id ) {
	$ci = & get_instance();
	$ci->load->model('repair_requests');
	$label = "";
	switch ($status_id) {
		case Repair_requests:: PENDING:
		$label = 'Pending Customer Submission';
		break;

		case Repair_requests:: COMPLETED:
		$label = 'Completed';
		break;



		default:
		break;
	}
	return $label;
}


function get_campaign_status_label($status_id ) {
	$ci = & get_instance();
	$ci->load->model('campaigns');
	$label = "";
	switch ($status_id) {
		case MESSAGE_STATUS_PENDING:
		$label = '<span class="badge bg-secondary">Pending</span>';
		break;

		case MESSAGE_STATUS_PROCESSING:
		$label = '<span class="badge bg-warning">Processing</span>';
		break;

		case MESSAGE_STATUS_COMPLETED:
		$label = '<span class="badge bg-success">Completed</span>';
		break;

		default:
		break;
	}
	return $label;
}

function get_campaign_message_status_label($status_id ) {
	$ci = & get_instance();
	$ci->load->model('campaign_messages');
	$label = "";
	switch ($status_id) {
		case MESSAGE_STATUS_DRAFT:
		$label = '<span class="badge bg-secondary">Draft</span>';
		break;

		case MESSAGE_STATUS_PENDING:
		$label = '<span class="badge bg-secondary">Scheduled</span>';
		break;

		case MESSAGE_STATUS_PROCESSING:
		$label = '<span class="badge bg-warning">Processing</span>';
		break;

		case MESSAGE_STATUS_SENT:
		$label = '<span class="badge bg-success">Sent</span>';
		break;

		case MESSAGE_STATUS_ERROR:
		$label = '<span class="badge bg-danger">Error</span>';
		break;

		case MESSAGE_STATUS_NEVER_SEND:
		$label = '<span class="badge bg-primary">Not Required</span>';
		break;




		default:
		break;
	}
	return $label;
}

function get_welcome_campaign_status_label($email_status_id, $mms_status_id ) {

	if($email_status_id == MESSAGE_STATUS_NONE && $mms_status_id == MESSAGE_STATUS_NONE) {
		return '<span class="badge bg-danger">WM Pending</span>';
	}

	if($email_status_id == MESSAGE_STATUS_PENDING || $mms_status_id == MESSAGE_STATUS_PENDING) {
		return '<span class="badge bg-secondary">WM Scheduled</span>';
	}

	if($email_status_id == MESSAGE_STATUS_PROCESSING || $mms_status_id == MESSAGE_STATUS_PROCESSING) {
		return '<span class="badge bg-warning">WM Processing</span>';
	}

	if($email_status_id == MESSAGE_STATUS_SENT || $mms_status_id == MESSAGE_STATUS_SENT) {
		return '<span class="badge bg-success">WM Sent</span>';
	}

	if($email_status_id == MESSAGE_STATUS_ERROR || $mms_status_id == MESSAGE_STATUS_ERROR) {
		return '<span class="badge bg-danger">WM Error</span>';
	}

	if($email_status_id == MESSAGE_STATUS_NEVER_SEND || $mms_status_id == MESSAGE_STATUS_NEVER_SEND) {
		return '<span class="badge bg-secondary">WM Not Required</span>';
	}

/*

$ci = & get_instance();
$ci->load->model('campaign_messages');
$label = "";
	switch ($status_id) {
		case MESSAGE_STATUS_NONE:
		$label = '<span class="badge bg-danger">WM Pending</span>';
		break;

		case MESSAGE_STATUS_PENDING:
		$label = '<span class="badge bg-secondary">WM Scheduled</span>';
		break;

		case MESSAGE_STATUS_PROCESSING:
		$label = '<span class="badge bg-warning">WM Processing</span>';
		break;

		case MESSAGE_STATUS_SENT:
		$label = '<span class="badge bg-success">WM Sent</span>';
		break;

		case MESSAGE_STATUS_ERROR:
		$label = '<span class="badge bg-danger">WM Error</span>';
		break;

		case MESSAGE_STATUS_NEVER_SEND:
		$label = '<span class="badge bg-secondary">WM Not Required</span>';
		break;

		default:
		break;
	}
	return $label;
	*/
}

function catalog_request_status_label($status_id, $formatted = true) {
	$ci = & get_instance();
	$label = "";
	switch ($status_id) {


		case MESSAGE_STATUS_PENDING:
		$label = $formatted ?  '<span class="badge bg-secondary">Pending</span>' : 'Pending';
		break;



		case MESSAGE_STATUS_SENT:
		$label = $formatted ? '<span class="badge bg-success">Submitted</span>' : 'Submitted';
		break;

		case MESSAGE_STATUS_ERROR:
		$label =  $formatted ? '<span class="badge bg-danger">Error</span>' : 'Error';
		break;






		default:
		break;
	}
	return $label;
}

function get_lapsed_bg_color($lapsed_stage) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$bg_color = "";
	if ($lapsed_stage == Customers::LAPSED_STAGE_1) {
		$bg_color = 'bg-info';
	}
	else
	if ($lapsed_stage == Customers::LAPSED_STAGE_2) {
		$bg_color = 'bg-warning';
	}
	if ($lapsed_stage == Customers::LAPSED_STAGE_3) {
		$bg_color = 'bg-secondary';
	}

	return $bg_color;
}
function get_welcome_stage_bg_color($welcome_stage) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$bg_color = "";
	if ($welcome_stage == Customers::WELCOME_STAGE_1) {
		$bg_color = 'bg-info';
	}
	else
	if ($welcome_stage ==  Customers::WELCOME_STAGE_2) {
		$bg_color = 'bg-warning';
	}

	else
	if ($welcome_stage ==  Customers::WELCOME_STAGE_3) {
		$bg_color = 'bg-secondary';
	}

	return $bg_color;
}



function get_lapsed_stage_label($lapsed_stage ) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$bg_color = get_lapsed_bg_color($lapsed_stage);
	return '<span class="badge '.$bg_color.'">Lapsed '.$lapsed_stage.'</span>';

}

function get_welcome_stage_label($welcome_stage ) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$bg_color = get_welcome_stage_bg_color($welcome_stage);
	return '<span class="badge '.$bg_color.'">WM '.$welcome_stage.'</span>';
}





function get_task_status_label($status_id ) {
	$ci = & get_instance();
	$ci->load->model('tasks');
	$label = "";
	switch ($status_id) {
		case Tasks::PENDING:
		$label = '<span class="badge bg-secondary">&nbsp;&nbsp;Pending&nbsp;&nbsp;</span>';
		break;

		case Tasks::INPROGRESS:
		$label = '<span class="badge bg-warning">In Progress</span>';
		break;

		case Tasks::COMPLETED:
		$label = '<span class="badge bg-success">Completed&nbsp;</span>';
		break;

		default:
		break;
	}
	return $label;

}

/*type_id is used only in the campaign screen, we do not allow editing followup type campaigns */
function get_can_edit_campaign($status_id, $type_id="") {
	$ci = & get_instance();
	$ci->load->model('campaigns');
	if($type_id && $type_id == CAMPAIGN_TYPE_FOLLOWUP) {
		return false;
	}
	return in_array($status_id, array(MESSAGE_STATUS_PENDING));
}
function get_can_delete_campaign($status_id) {
	$ci = & get_instance();
	$ci->load->model('campaigns');
	return in_array($status_id, array(MESSAGE_STATUS_PENDING));
}

function get_can_edit_campaign_message($status_id) {
	$ci = & get_instance();
	$ci->load->model('campaign_messages');
	return in_array($status_id, array( MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PENDING));
}

function get_can_delete_campaign_message($status_id) {
	$ci = & get_instance();
	$ci->load->model('campaign_messages');
	return in_array($status_id, array(MESSAGE_STATUS_DRAFT,MESSAGE_STATUS_ERROR,  MESSAGE_STATUS_PENDING));
}




function get_can_edit_short_message($status_id) {
	$ci = & get_instance();
	$ci->load->model('short_messages');
	return in_array($status_id, array( MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PENDING));
}

function get_can_delete_short_message($status_id) {
	$ci = & get_instance();
	$ci->load->model('short_messages');
	return in_array($status_id, array(MESSAGE_STATUS_DRAFT,MESSAGE_STATUS_ERROR,  MESSAGE_STATUS_PENDING));
}
function get_can_respond_short_message($to_phone, $status_id ) {
	$ci = & get_instance();
	$ci->load->model('short_messages');
	$ci->load->model('customers');
	$ci->load->model('enquiries');
	if (in_array($status_id, array(MESSAGE_STATUS_RECEIVED))) {
		/*if($ci->customers->get_is_phone_exists($to_phone)) {
			return true;
		}
		if($ci->enquiries->get_is_phone_exists($to_phone)) {
			return true;
		}*/


		if($ci->customers->get_is_phone_matching($to_phone)) {
			return true;
		}
		if($ci->enquiries->get_is_phone_matching($to_phone)) {
			return true;
		}
		//added on 15.05.2026
		return true;

	}

	return false;
}




function get_can_edit_task($task) {
	if(get_is_admin()) {
		return true;
	}

	if($task->is_reviewed == VALUE_NO) {
		if ($task->user_id == get_user_id()) {
			return true;
		}
	}
	return false;

}
function get_can_delete_task($task) {
	if(get_is_admin()) {
		return true;
	}

	if($task->is_reviewed == VALUE_NO) {
		if ($task->user_id == get_user_id() && $task->assigner_id == get_user_id()) {
			return true;
		}
	}
	return false;

}

function get_can_delete_supplier_request($status_id) {
	$ci = & get_instance();
	$ci->load->model('supplier_requests');
	return in_array($status_id, array(Supplier_requests::ERROR, Supplier_requests::DRAFT, Supplier_requests::PENDING));
}
function get_can_edit_supplier_request($status_id) {
	$ci = & get_instance();
	$ci->load->model('supplier_requests');
	return !in_array($status_id, array( Supplier_requests::DRAFT, Supplier_requests::PENDING, Supplier_requests::PROCESSING));
}


function get_supplier_request_statuses() {
	$ci = & get_instance();
	$ci->load->model('supplier_requests');
	return array(
		Supplier_requests::DRAFT => "Draft",
		Supplier_requests::PENDING => "Outbox",
		Supplier_requests::PROCESSING => "Processing",
		Supplier_requests::SENT => "Awaiting Supplier",
		Supplier_requests::ERROR => "Error",
		Supplier_requests::QUOTED_CUSTOMER => "Quoted Customer",
		Supplier_requests::ORDERED => "Ordered",
		Supplier_requests::ORDERED_FROM_ANOTHER => "Ordered from Another Supplier",
		Supplier_requests::NOT_REQURED => "Not Required"
);
}

function get_supplier_request_label($status_id ) {
	$label = "";
	$assoc = get_supplier_request_statuses();
	if(isset($assoc[$status_id])) {
		$label =  $assoc[$status_id];
	}
	return $label;


}
function get_hms_formatted($seconds) {
 $hours = floor($seconds / 3600);
 $minutes = floor(($seconds % 3600) / 60);
 $remaining_seconds = $seconds % 60;

 return sprintf('%02d:%02d:%02d', $hours, $minutes, $remaining_seconds);
}

/*offset_str - when timestamp is inserted by the database - MODIFIED time (-7),  for created time +0 */
function mysql_date_to_utc($ymd_his, $offset_str="+0") {
	$ci = & get_instance();
	return $ymd_his. $offset_str;
}

// 1 -24
function utc_to_london_hour($utc_hr) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('UTC');
	$data_ymd = date('Y-m-d');
	$ts = strtotime("$data_ymd $utc_hr:0:0");

	date_default_timezone_set('Europe/London');
	$uk_hr =  date('H', $ts);
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}
	return $uk_hr;

}

// 1 -24
function london_to_utc_hour($uk_hr) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');
	$data_ymd = date('Y-m-d');
	$ts = strtotime("$data_ymd $uk_hr:0:0");

	date_default_timezone_set('UTC');
	$utc_hr =  date('H', $ts);
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}
	return $utc_hr;

}

function get_utc_hour_uk_label_assoc () {
	$assoc = array();
	for ($utc_hr = 1; $utc_hr <= 24; $utc_hr++) {
		$uk_hr = utc_to_london_hour($utc_hr);
		$label = ( $uk_hr > 12) ?  get_2_digit_format( $uk_hr - 12). " PM" : str_pad($uk_hr,2,"0",STR_PAD_LEFT). " AM";
		$assoc[$utc_hr] = $label;
	}
	return $assoc;
}

function strtotime_utc($formatted_date_time_str_utc) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('UTC');
	$ts = strtotime($formatted_date_time_str_utc);
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}
	return $ts;
}

//not used
function cet_to_utc_ts($formatted_date_time_str_cet) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/Berlin');
	$ts = strtotime($formatted_date_time_str_cet);


	if($default_tz) {
		date_default_timezone_set($default_tz);
	}
	return $ts;
}

function utc_to_london_formatted_dmyhi($ts) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London'); // 0 - 1 offset from UTC depending upon day light savings
	$ret = date('d/m/y, h:i A' , $ts);
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}

	return $ret;
}

function utc_to_london_formatted_dmy($ts) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London'); // 0 - 1 offset from UTC depending upon day light savings
	$ret = date('d/m/y' , $ts);
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}

	return $ret;
}

function utc_to_london_formatted_day_name_or_dmy($ts) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');
	$dmy = date('d/m/y', $ts);
	if($dmy == date('d/m/y')) {
		$dmy = 'Today';
	}
	else if($dmy == date('d/m/y',time() - (24 * 60 * 60))) {
		$dmy = 'Yesterday';
	}
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}
	return $dmy;

}
function utc_to_london_formatted_hi($ts) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London'); // 0 - 1 offset from UTC depending upon day light savings
	$ret = date('h:i A' , $ts);
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}

	return $ret;
}

function get_message_date_formatted_dmy_his($ymd_his) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London'); // 0 - 1 offset from UTC depending upon day light savings
	$ret = date('d/m/y, h:i A' , strtotime($ymd_his));
	if($default_tz) {
		date_default_timezone_set($default_tz);
	}

	return $ret;
}


function get_message_date_formatted($ymd_his) {
	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');

	if (is_valid_ymdhis ($ymd_his)) {

		$now_ymd = date("Y-m-d");

		if(str_starts_with($ymd_his, $now_ymd)) {
			$ret =  date("h:i A", strtotime($ymd_his));
			if($default_tz) {
				date_default_timezone_set($default_tz);
			}
			return $ret;
		}

		$now_y = date("Y-");
		if(str_starts_with($ymd_his, $now_y)) {
			$ret =  date("M d", strtotime($ymd_his));
			if($default_tz) {
				date_default_timezone_set($default_tz);
			}
			return $ret;
		}
		$ret =  date('d/m/Y', strtotime($ymd_his));
		if($default_tz) {
			date_default_timezone_set($default_tz);
		}
			return $ret;
	}

	return '';
}

function get_ts_from_london_ymd_h($ymd, $h) {

	$default_tz= date_default_timezone_get();
	date_default_timezone_set('Europe/London');
	$ts = strtotime("$ymd $h:00:00");

	if($default_tz) {
		date_default_timezone_set($default_tz);
	}

	return $ts;

}

function get_cron_end_message_formated ($str, $durn_secs) {
	 return $str ." <br> Ended: @".utc_to_london_formatted_dmyhi(time())." <br> Duration: ".$durn_secs." Seconds";
}

function unset_customer_feedback_skip_till_next_order ($customer_id) {
	$ci = & get_instance();
	$ci->load->model('customers');

	$values = array();

	//for welcome stage final to list records
	$values['feedback_obtainer'] = '';
	$values['feedback_date'] = null;

	$values['welcome_skip_till_next_order'] =  VALUE_NO;

	$ci->customers->update($customer_id, $values);
}

function update_customer_summary_values ($customer_id, $refresh_note_ts = false) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$ci->load->model('orders');
	$ci->load->model('items');
	$ci->load->model('notes');

	$values = array();

	$values['total_spend'] = $ci->items->get_customer_spend($customer_id);
	$values['total_closed']  =  $ci->orders->count_closed($customer_id);
	$values['latest_order_closed_ts']  =  $ci->orders->get_latest_order_closed_ts($customer_id);


	$values['performance_score'] = compute_customer_performance($customer_id);

	$o = get_customer_score_by_customer_id($customer_id);
	$values['delay_percent'] = $o->delay_percent;

	if($refresh_note_ts) {
		$max_note_ts = $ci->notes->get_latest_ts($customer_id);
		$values['latest_note_ts'] = $max_note_ts;
	}

	$ci->customers->update($customer_id, $values);


}
function update_customer_delay_percent($customer_id) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$o = get_customer_score_by_customer_id($customer_id);

	$ci->customers->update($customer_id, array('delay_percent' => $o->delay_percent));

}

function get_next_contact_report_criteria ($filter_ts, $report_type) {
	$criteria = $filter_ts > 0 ? "next_contact_ts >= '$filter_ts' AND next_contact_ts <> '0'" : " next_contact_ts <> '0'";

	if($report_type == 'calls') {
		$criteria_1 = " (account_type like '%BRONZE%' AND  total_closed > 3) ";
		$criteria_2 = " (account_type like '%GOLD%' OR  account_type like '%SILVER%')  ";

		$criteria_others = "   ($criteria_1 OR   $criteria_2 ) AND (shipping_country like 'GB' OR billing_country like 'GB')  ";
		$criteria  = "$criteria AND ($criteria_others)";
	}

	else if($report_type == 'emails') {
		$criteria_1 = " ( (account_type like '%BRONZE%' AND  total_closed >  3) AND (shipping_country not like 'GB' AND  billing_country not like 'GB') )";
		$criteria_2 = "  (account_type like '%BRONZE%' AND  total_closed <=  3)";
		$criteria_3 = " (account_type like '%COPPER%' ) ";
		$criteria_4 = " ( (account_type like '%GOLD%' OR account_type like '%SILVER%' )   AND (shipping_country not like 'GB' AND  billing_country not like 'GB')  )";
		$criteria_others = "   ($criteria_1 OR   $criteria_2 OR   $criteria_3 OR $criteria_4)  ";
		$criteria  = "$criteria AND ($criteria_others)";
	}

	else if($report_type == 'platinum') {
				$criteria  = "$criteria AND account_type like '%PLATINUM%' ";
	}
	return 	$criteria;
}
function loge ($message) {
	log_message('error', $message);
}
function logi ($message) {
	log_message('error', $message);
}
function ucwords_null($str)  {
	if($str) {
		return ucwords($str);
	}
	return "";
}
function ucfirst_null($str)  {
	if($str) {
		return ucfirst($str);
	}
	return "";
}
function get_service_types() {
	return array("Repair", "New", "BER / U/S", "Outright","Warranty", "No Fault Found", "Warranty - Accepted", "Warranty - Rejected", "N/A", "Exchange", "Credited");
}

function get_customer_score_by_customer_id($customer_id) {
	$ci = & get_instance();
	$ci->load->model('orders');
	$orders_with_service_types = $ci->orders->list_closed_dates_and_service_types($customer_id);
	return get_customer_score($orders_with_service_types);
}

function get_customer_score($orders) {
	$ret =  new StdClass;
  $ret->n_orders = count($orders);
  $ret->score_grade =  'C';
	if($ret->n_orders == 1) {
		$ret->score_grade =  'B';
	}
	else if($ret->n_orders > 1) {
		$ret->score_grade =  'A';
	}
	//$ret->score_grade = $ret->n_orders > 1 ? 'A': 'B';
  $seconds_in_day = 60*60*24;



  $ret->avg_days_per_order = 0;
  $ret->days_since_last_order = 0;
	$ret->delay_percent = 0;
	$ret->traffic_light = "green";
	$ret->traffic_light_color = "#008000";
	if($ret->score_grade == "B" || $ret->score_grade == "C") {
		$ret->traffic_light = "black";
		$ret->traffic_light_color = "#000000";
	}
  if($ret->n_orders > 0) {
    //$elapsed_days_in_between = round (($orders[0]->api_ts - end($orders)->api_ts)/$seconds_in_day);
		//30.04.2024
		$elapsed_days_in_between = round (($orders[0]->closed_ts - end($orders)->closed_ts)/$seconds_in_day);

    $ret->avg_days_per_order = round($elapsed_days_in_between/$ret->n_orders);
  	//  $ret->days_since_last_order = round((time()- $orders[0]->api_ts)/$seconds_in_day);
		//30.04.2024
		$ret->days_since_last_order =  round((time()- $orders[0]->closed_ts)/$seconds_in_day);

		//testing
		//$ret->avg_days_per_order = 10;
    //$ret->days_since_last_order = 11;


		$delay_days =  $ret->days_since_last_order - $ret->avg_days_per_order;
		$ret->delay_percent =  $ret->avg_days_per_order > 0 ? round($delay_days*100/$ret->avg_days_per_order): 0;

		$ret->traffic_light = "amber";
		$ret->traffic_light_color = "#FFBF00";

		if($ret->delay_percent < 9) {
			$ret->traffic_light = "green";
			$ret->traffic_light_color = "#008000";
			if($ret->score_grade == "B" ) {
				$ret->traffic_light = "black";
				$ret->traffic_light_color = "#000000";
			}
		}
		else
		if($ret->delay_percent > 11) {
			$ret->traffic_light = "red";
			$ret->traffic_light_color = "#ff0000";
		}
  }
  $ret->score = $ret->score_grade.$ret->avg_days_per_order.' ('.$ret->days_since_last_order.')';



	return $ret;

}

function compute_customer_performance ($customer_id) {
	$ci = & get_instance();
	$ci->load->model('orders');
	$service_types = $ci->orders->list_service_types($customer_id);
	$points = 0;
	$n_orders = 0;

	//var_dump($service_types);
	//exit();

	foreach ($service_types as $service_type) {
		$str = strtolower($service_type);
		if($str == "inspection charge") {
			$points += 2;
			$n_orders++;
		}
		else if(in_array($str, array("repair", "new", "outright", "exchange"))) {
				$points += 3;
				$n_orders++;
		}
		else if(str_ends_with($str, "rejected")) {
				$points += 3;
				$n_orders++;
		}
		else if(str_ends_with($str, "accepted")) {
				$points += 1;
				$n_orders++;
		}
		if(in_array($str, array("no fault found", "ber / u/s"))) {
				$points += 1;
				$n_orders++;
		}
	}


	$performance = $n_orders > 0 ? $points/$n_orders : 0;
	return  number_format($performance, 2);
}

function get_performance_score_style($performance_score) {
	$ret =  new StdClass;

	if($performance_score >= 2.5) {
		$ret->light = "green";
		$ret->color = "#008000";
	}
	else if($performance_score >= 2) {
		$ret->light = "amber";
		$ret->color = "#FFBF00";
	}
	else {
		$ret->light = "red";
		$ret->color = "#ff0000";
	}


	return $ret;

}
/*
function get_customer_performance_and_style($customer_id) {

	$ret =  new StdClass;

	$ret->performance = compute_customer_performance($customer_id);

	if($ret->performance >= 2.5) {
		$ret->light = "green";
		$ret->color = "#008000";
	}
	else if($ret->performance >= 2) {
		$ret->light = "amber";
		$ret->color = "#FFBF00";
	}
	else {
		$ret->light = "red";
		$ret->color = "#ff0000";
	}


	return $ret;

}
*/
function get_score_badge($value, $color) {
	return '<span class="label label-default crm-fixed-width-label" style="color:white;background:'.$color.'">'.$value.'</span>';
}


function get_customer_linkedin_profile_href ($customer) {
	if($customer) {
		if($customer->company) {
			//var_dump("https://www.linkedin.com/search/results/all/?keywords=".str_replace(' ', '%20', $customer->company)."&origin=GLOBAL_SEARCH_HEADER");
			//exit();
			return "https://www.linkedin.com/search/results/all/?keywords=".rawurlencode($customer->company)."&origin=GLOBAL_SEARCH_HEADER";
		}

		return "https://www.linkedin.com/sales/search/people?query=(spellCorrectionEnabled%3Atrue%2Ckeywords%3A".$customer->first_name."%2520".$customer->last_name.")";

	}
 return "#";
}

function get_linkedin_profile_href($company, $contact_name) {
		if($company) {
			//var_dump("https://www.linkedin.com/search/results/all/?keywords=".str_replace(' ', '%20', $customer->company)."&origin=GLOBAL_SEARCH_HEADER");
			//exit();
			return "https://www.linkedin.com/search/results/all/?keywords=".rawurlencode($company)."&origin=GLOBAL_SEARCH_HEADER";
		}
		$arr = @explode(" ", $contact_name);
		$first_name = $contact_name;
		$last_name = "";
		if(count($arr) > 0) {
			$first_name = $arr[0];
		}
		if(count($arr) > 1) {
			$last_name = $arr[1];
		}
		return "https://www.linkedin.com/sales/search/people?query=(spellCorrectionEnabled%3Atrue%2Ckeywords%3A".$first_name."%2520".$last_name.")";

}


function get_2_digit_format($n) {
	return  str_pad($n,2,"0",STR_PAD_LEFT);
}
function get_contact_id_formatted($id) {
	return 'CN'.str_pad($id, 5, '0', STR_PAD_LEFT);
}
function get_contact_id_from_formatted($formatted_str) {
	$str = str_ireplace("CN", "", $formatted_str);
  return intval($str);
}

function get_enquiry_number_formatted($id) {
	return 'E'.str_pad($id, 5, '0', STR_PAD_LEFT);
}
function get_enquiry_id_from_formatted($formatted_str) {
	$str = str_ireplace("E", "", $formatted_str);
  return intval($str);
}
function get_marketing_lead_number_formatted($id) {
	return 'M'.str_pad($id, 5, '0', STR_PAD_LEFT);
}
function get_marketing_lead_id_from_formatted($formatted_str) {
	$str = str_ireplace("M", "", $formatted_str);
  return intval($str);
}

function get_vq_lead_number_formatted ($id) {
	return 'V'.str_pad($id, 5, '0', STR_PAD_LEFT);
}

function get_leadinfo_number_formatted ($id) {
	return 'L'.str_pad($id, 5, '0', STR_PAD_LEFT);
}


function count_new_potential_leads () {
	$ci = & get_instance();
	$ci->load->model('enquiries');
	$ci->load->model('vq_leads');
	$ci->load->model('leadinfo_details');
	$ci->load->model('marketing_leads');
	$values = array();

	 $exclude_completed = !get_is_admin();
	$values['new_enquiries_count'] = $ci->enquiries->count_new_potential_leads(get_is_admin() ? Enquiries::FILTER_ALL: Enquiries::FILTER_NOT_COMPLETED);
	$values['new_vq_leads_count'] = $ci->vq_leads->count_new_potential_leads($exclude_completed);
	$values['new_leadinfo_count'] = $ci->leadinfo_details->count_new_potential_leads($exclude_completed);
	$values['new_marketing_leads_count'] = $ci->marketing_leads->count_new_potential_leads($exclude_completed);
	$values['total_new_potential_count'] = $values['new_enquiries_count'] + $values['new_vq_leads_count'] + $values['new_marketing_leads_count'] + + $values['new_leadinfo_count'];

	return $values;
}

function count_pending_catalog_requests() {
	$ci = & get_instance();
	$ci->load->model('catalog_requests');
	return $ci->catalog_requests->count_pending_stannp_requests();
}

function count_pending_tasks() {
	$ci = & get_instance();
	$ci->load->model('tasks');
	$filter_user_id = get_is_admin() ? "": get_user_id();
	return $ci->tasks->count_pending_tasks($filter_user_id);
}


function count_pending_followup_request_conclusions() {
	$ci = & get_instance();
	$ci->load->model('followup_requests');
	return $ci->followup_requests->count_pending_conclusions();
}

function count_unread_short_messages($message_type) {
	$ci = & get_instance();
	$ci->load->model('short_messages');

	return $ci->short_messages->count_unread($message_type);
}

function count_unconfirmed_quotes() {
	$ci = & get_instance();
	$ci->load->model('insurance_quotes');

	return $ci->insurance_quotes->count_unconfirmed();
}



function count_pending_welcome_emails ($stage) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$ci->load->helper('automated');
	$criteria = get_welcome_stage_criteria($stage);

	return  $ci->customers->count_records("","", "",  $criteria);

}
function count_lapsed_customers($stage, $grade_type ='', $customer_country='') {
	$ci = & get_instance();
	$ci->load->model('customers');
	$ci->load->helper('automated');
	$criteria = get_lapsed_customer_criteria($stage, $grade_type, $customer_country);
	return $ci->customers->count_records("","", "",  $criteria);

}

function count_auto_lapsed_catalog_customers() {
	$ci = & get_instance();
	$ci->load->model('customers');
	$ci->load->model('settings');
	$ci->load->helper('automated');

	$customer_type = "";
	$show_uk_customers_only = $ci->settings->get_value(Settings::AUTO_LAPSED_CATALOG_SHOW_UK_CUSTOMERS_ONLY);
	$should_hide_customers_catalog_sent_before_7_days = $ci->settings->get_value(Settings::AUTO_LAPSED_CATALOG_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_CATALOG_IN_7_DAYS);


	$criteria = get_auto_lapsed_catalog_customer_criteria($customer_type, $should_hide_customers_catalog_sent_before_7_days, $show_uk_customers_only);
	return $ci->customers->count_records_autolapsed_catalog($criteria);

}

function count_auto_lapsed_customers($stage) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$ci->load->helper('automated');
	$criteria = get_auto_lapsed_customer_criteria($stage);
	return $ci->customers->count_records("","", "",  $criteria);

}
function count_auto_lapsed_scheduled_messages() {
	$ci = & get_instance();
	$ci->load->model('campaign_messages');

	$campaign_id="";
	$status_ids=array(MESSAGE_STATUS_DRAFT,MESSAGE_STATUS_ERROR,  MESSAGE_STATUS_PENDING);
	$campaign_type_ids=array(CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER);


	return $ci->campaign_messages->count_records( $campaign_id,  $status_ids, $campaign_type_ids);

}

function count_auto_lapsed_scheduled_catalog_requests() {
	$ci = & get_instance();
	$ci->load->model('catalog_requests');

	$search_text = "";
	$status_ids=array(MESSAGE_STATUS_PENDING, MESSAGE_STATUS_ERROR);
	$campaign_type_ids=array(CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER_CATALOG);
	$criteria = "catalog_requests.use_stannp = ".VALUE_YES." ";

	return $ci->catalog_requests->count_records( $search_text,  $status_ids, $campaign_type_ids, $criteria);

}

function count_lapsed_enquiries() {
	$ci = & get_instance();
	$ci->load->model('enquiries');
	$ci->load->helper('automated');
	$criteria = get_lapsed_enquiry_criteria();

	$before_next_stage_ts =  time() - (28 * $ci->config->item('days_to_ts_factor'));
	return $ci->enquiries->count_lapsed_records( $before_next_stage_ts, $criteria);
}




function get_scheduled_date_time_formatted ($schedule_date, $schedule_hour) {
	$his = $schedule_hour > 12 ? ($schedule_hour - 12). ' pm' :  $schedule_hour.' am';
	return get_date_formatted_dmy($schedule_date). ' @ '. $his;
}
function get_default_schedule_hour($campaign_type ='') {
	if($campaign_type && $campaign_type == CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER) {
		return 8; //8 AM
	}
	return date('H')+1;
}
function get_customer_badge ($customer_id , $welcome_stage, $welcome_email_status, $welcome_mms_status, $lapsed_stage) {

	 $badge = $welcome_stage > 0 ? get_welcome_stage_label($welcome_stage) : get_welcome_campaign_status_label($welcome_email_status, $welcome_mms_status);
	$badge .= "&nbsp;". get_lapsed_stage_label($lapsed_stage);

	$o = get_customer_score_by_customer_id($customer_id);
	if($o->traffic_light == "amber") {
		$badge .= "&nbsp;". '<span class="badge " style="background:'.$o->traffic_light_color.';">'.$o->score.'</span>';
	}
	return $badge;
}
function get_week_dates_formatted($year_week) {
	if(!$year_week || strlen($year_week) < 6){
		return '';
	}
	$year = substr($year_week, 0, 4);
	$week_number =  substr($year_week, 4);
	$date1 = date( "d/m/Y", strtotime($year."W".$week_number."1") ); // First day of week
	$date2 = date( "d/m/Y", strtotime($year."W".$week_number."7") ); // Last day of week
  return $date1 . " - " . $date2;
}

//thanks to AI
function get_dates_between($start_ymd, $end_ymd) {
    $start = new DateTime($start_ymd);
    $end = new DateTime($end_ymd);
    $interval = new DateInterval('P1D'); // P1D means a period of 1 Day

    // Include the end date in the results
    $period = new DatePeriod($start, $interval, $end, DatePeriod::INCLUDE_END_DATE);

    $dates = array();
    foreach ($period as $date) {
        $dates[] = $date->format('Y-m-d');
    }

    return $dates;
}

function has_linkedin_profile_to_label($has_linkedin_profile) {
	$label = "";
	if($has_linkedin_profile == VALUE_YES) {
		$label = "Yes";
	}
	else if($has_linkedin_profile == VALUE_NO) {
		$label = "No";
	}
	else if($has_linkedin_profile == VALUE_MAYBE) {
		$label = "Invited";
	}
 return $label;
}

function get_short_message_media_urls($short_message) {
	$ci = & get_instance();
	$ci->load->model('short_message_attachments');

	$media_urls = array();
	$short_message_attachments =  $ci->short_message_attachments->list_records($short_message->id);
	foreach ($short_message_attachments as $short_message_attachment) {
		$media_urls[] = get_sm_attachment_url( $short_message_attachment);
	}

	return $media_urls;
}

function decode_phone ($str) {
	//$str = "%28+91%299289033229";
  $str = str_replace ( array('%28', '%29'), array('(', ')'), $str);
  return urldecode($str);

}

function get_catalog_request_campaign_type_label($campaign_type_id) {
	if( $campaign_type_id == CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER_CATALOG) {
		return "Auto Lapsed Catalogue";
	}

	return "General";
}


function get_message_type_id_label ($message_type_id) {
	if( $message_type_id == MESSAGE_TYPE_MMS) {
		return "SMS";
	}
	if( $message_type_id == MESSAGE_TYPE_WHATSAPP) {
		return "WhatsApp";
	}
	return "Email";

}

function get_key_count_in_dashboard($assoc, $type_arg) {
 foreach ($assoc as $type => $count) {
	 if(str_starts_with(strtolower($type), $type_arg)) {
		 return $count;
	 }
 }
  return 0;
}



function get_multiple_cemc_ids ($str) {
	return $str ? array_filter(preg_split( '/(,|\n|\s)/', $str)) : array();
}




function get_availability_status_label($status_id) {
	$ci = & get_instance();
 	$ci->load->model('availabilities');
 	$label = "";
 	switch ($status_id) {
 		case Availabilities::HOLIDAY:
 		$label = 'Holiday';
 		break;

 		case Availabilities::HOLIDAY_AM:
 		$label = 'Holiday AM';
 		break;

 		case Availabilities::HOLIDAY_PM:
 		$label = 'Holiday PM';
 		break;

		case Availabilities::PROJECT_WORK:
 		$label = 'Project Work';
 		break;

		case Availabilities::CWP_WORK:
 		$label = 'CWP Work';
 		break;

		case Availabilities::TRAINING:
 		$label = 'Training';
 		break;

		case Availabilities::SICK:
 		$label = 'Sick';
 		break;

		case Availabilities::R_AND_D:
 		$label = 'R & D';
 		break;

		case Availabilities::OTHER:
 		$label = 'Other';
 		break;

 		default:
 		break;
 	}
 	return $label;
}

function get_availability_status_color($status_id) {
	$ci = & get_instance();
 	$ci->load->model('availabilities');
 	$color = "secondary";
 	switch ($status_id) {
 		case Availabilities::HOLIDAY:
 		case Availabilities::HOLIDAY_AM:
 		case Availabilities::HOLIDAY_PM:
		case Availabilities::SICK:
 		$color = 'secondary';
 		break;

		case Availabilities::PROJECT_WORK:
 		case Availabilities::CWP_WORK:
 		$color = 'info';
 		break;


 		case Availabilities::TRAINING:
 		case Availabilities::R_AND_D:
 		case Availabilities::OTHER:
 		$color = 'warning';
 		break;



 		default:
 		break;
 	}
 	return $color;
}


function get_is_weekend ($ts) {
	$day_of_week = date('w', $ts);
	return ($day_of_week == 0 || $day_of_week == 6);
}
/*
function get_is_off_day ($user, $ts) {
	$day_of_week = date('w', $ts);
	$availability_days = array();
	if( $user->availability_days) {
	  $availability_days = @explode(",", $user->availability_days);
	}

	return !in_array($day_of_week, $availability_days);
}*/

function get_is_weekend_or_off_day ($availability_days_str, $ts) {
	$day_of_week = date('w', $ts);
	if($day_of_week == 0 || $day_of_week == 6) {
		return true;
	}
	$availability_days = array();
	if( $availability_days_str) {
	  $availability_days = @explode(",", $availability_days_str);
	}

	return !in_array($day_of_week, $availability_days);
}

function get_customer_phones($customer) {
	$phones = array();
	if($customer) {
		if($customer->phone) {
			$phones[] = $customer->phone;
		}
		if($customer->phone2) {
			$phones[] = $customer->phone2;
		}
	}

	return @implode(", ", $phones);
}

function get_truncated_text ($str, $max_length, $more=" ...") {
	$len = strlen($str);

	return ($len > $max_length) ? substr($str, 0, strpos(wordwrap($str, $max_length), "\n")). $more : $str;
}

function get_truncated_text_without_wordwrap ($str, $max_length, $more=" ...") {
	$len = strlen($str);

	return ($len > $max_length) ? substr(strip_tags($str), 0, $max_length)."&nbsp;". $more : $str;
}




function generate_unique_email() {
	return get_user_id()."-".time()."@cvelectronics.local";
}

function get_is_mock_email($email) {
	return $email && str_contains($email, "cvelectronics.local");
}
/*
function generate_unique_email_by_phone($phone) {
	return $phone ? $phone."@cvelectronics.local" : generate_unique_email();
}
*/

function _get_is_used_equivalent($part_number, $equivalent_patterns) {
	foreach ($equivalent_patterns as $equivalent_pattern) {
		$equivalent_pattern = str_replace("*", "", $equivalent_pattern);
		if (str_contains(strtolower($part_number), strtolower($equivalent_pattern))) {
	    return true;
		}
	}
	return false;
}
/*
function _get_part_numbers_and_used_part_numbers ($customer_id) {
	$ci = & get_instance();
	$ci->load->model('customers');
	$ci->load->model('items');

  $customer = $ci->customers->get_by_pk($customer_id);
  $vehicle_types = get_customer_fleets($customer);

  $part_numbers = array();
	$used_part_numbers = array();
	$equivalent_used_patterns = array();
  if( !empty($vehicle_types)) {
        $part_numbers =  $ci->items->get_part_numbers_by_vehicle_type( $vehicle_types);

				//used items
				$items = $ci->items->list_items_by_customer_id(array($customer_id));
				$used_part_numbers = array_column($items, 'part_number');

				if(!empty($used_part_numbers)) {
						$equivalent_part_numbers_comma_separated_arr = $ci->products->get_equivalent_part_numbers($used_part_numbers);
						foreach($equivalent_part_numbers_comma_separated_arr as $equivalent_part_numbers_comma_separated) {
							$arr = array_filter(@explode(",", $equivalent_part_numbers_comma_separated));
							$equivalent_used_patterns = array_merge($equivalent_used_patterns, $arr);
						}
				}


  }
 return array('part_numbers' => $part_numbers, 'used_part_numbers' => $used_part_numbers, 'equivalent_used_patterns' => $equivalent_used_patterns);

}
function get_never_used_product_subcategories ($customer_id) {
	$ci = & get_instance();
 	$ci->load->model('products');
	$ret = _get_part_numbers_and_used_part_numbers($customer_id);
	$unused_part_numbers = array_diff($ret['part_numbers'], $ret['used_part_numbers']);
	$unused_subcategory_urls = empty($unused_part_numbers) ? array() : $ci->products->list_subcategory_urls_by_part_numbers($unused_part_numbers);

	return $unused_subcategory_urls;
} */

function xxx_get_recommended_products_xxx ($customer_id) {
	$ci = & get_instance();
	$ci->load->model('customers');
 	$ci->load->model('products');
	$ci->load->model('items');



  $customer = $ci->customers->get_by_pk($customer_id);
  $vehicle_types = get_customer_fleets($customer);

  $part_numbers = array();
	$used_part_numbers = array();
	$equivalent_used_patterns = array();
  if( !empty($vehicle_types)) {
        $part_numbers =  $ci->items->get_part_numbers_by_vehicle_type( $vehicle_types);

				//used items
				$items = $ci->items->list_items_by_customer_id(array($customer_id));
				$used_part_numbers = array_column($items, 'part_number');

				if(!empty($used_part_numbers)) {
					//	$equivalent_part_numbers_comma_separated_arr = $ci->products->get_equivalent_part_numbers($used_part_numbers);
					//	$equivalent_part_numbers_comma_separated_arr = $ci->products->get_equivalent_part_numbers($part_numbers);
				//		var_dump($equivalent_part_numbers_comma_separated_arr);
					//	foreach($equivalent_part_numbers_comma_separated_arr as $equivalent_part_numbers_comma_separated) {
					//		$arr = array_filter(@explode(",", $equivalent_part_numbers_comma_separated));
						//	$equivalent_used_patterns = array_merge($equivalent_used_patterns, $arr);
					//	}
					foreach ($used_part_numbers as $used_part_number) {
						$used_equivalent_part_number = strlen($used_part_number) >= 5 ? substr($used_part_number, 0, 5): $used_part_number;
						$used_equivalent_part_number = trim($used_equivalent_part_number);
						if(!in_array($used_equivalent_part_number, $equivalent_used_patterns)) {
							$equivalent_used_patterns[] = $used_equivalent_part_number;
						}
					}
				}


  }

	$unused_part_numbers = array_diff(array_unique($part_numbers), array_unique($used_part_numbers));



$unused_part_numbers = array_diff(array_unique($part_numbers), array_unique($used_part_numbers));


$recommended_part_numbers = array();

foreach ($unused_part_numbers as $part_number) {
	if(!_get_is_used_equivalent($part_number, $equivalent_used_patterns)) {
		$recommended_part_numbers[] = $part_number;
	}
}

$products = empty($recommended_part_numbers) ? array() : $ci->products->list_records("","", "sequence", "asc", $recommended_part_numbers, $category, $subcategory, $search_text,  $excluded_part_numbers, $cols, $only_recommended);

$vehicle_type_product_assoc = array();
$n_recommendations = 0;
if(!empty($products)) {
//	usort($products, function($a, $b) { return $a->sequence - $b->sequence; });
	$part_vehicle_type_assoc = $ci->items->get_part_vehicle_type_assoc($unused_part_numbers);
	$fleet_rankings = get_fleet_rankings(); //$ci->config->item('fleet_rankings');
	foreach ($products  as $product) {
		$vehicle_type = $part_vehicle_type_assoc[$product->part_number];

		$product->fleet_rank = get_fleet_rank($vehicle_type);
		$product->vehicle_type = $vehicle_type;

	}
	usort($products, function($a, $b) { return $a->fleet_rank - $b->fleet_rank; });
	foreach ($products  as $product) {
		if(!$product->vehicle_type) {
			continue;
		}

		if(!isset($vehicle_type_product_assoc[$product->vehicle_type])) {
			$vehicle_type_product_assoc[$product->vehicle_type] = array();
		}
		//if(count($vehicle_type_product_assoc[$product->vehicle_type]) < $max_products_per_vehicle_type) {
		$o = new StdClass;
		$o->fleet_rank = $product->fleet_rank;
		$o->part_number = $product->part_number;
		$o->vehicle_type = $product->vehicle_type;
		$o->sequence = $product->sequence;
		$o->price = $product->price;
			$vehicle_type_product_assoc[$o->vehicle_type][] = $o;
		//}

	}
	foreach (array_keys($vehicle_type_product_assoc) as $vehicle_type){
		usort($vehicle_type_product_assoc[$vehicle_type], function($a, $b) {
			if($a->sequence == $b->sequence) {
				$b->price - $a->price;
			}
			return $a->sequence - $b->sequence;
		});
	}


	foreach (array_keys($vehicle_type_product_assoc) as $vehicle_type){
	//	$vehicle_type_product_assoc[$vehicle_type] = array_slice($vehicle_type_product_assoc[$vehicle_type], 0, 2);
		$n_recommendations = $n_recommendations + count($vehicle_type_product_assoc[$vehicle_type]);
	}

}

 var_dump(	$vehicle_type_product_assoc);
}



function get_recommended_products ($customer_id, $max_products_per_vehicle_type=2) {
	$ci = & get_instance();
	$ci->load->model('customers');
 	$ci->load->model('products');
	$ci->load->model('items');



  $customer = $ci->customers->get_by_pk($customer_id);
  $vehicle_types = get_customer_fleets($customer);

  $part_numbers = array();
	$used_part_numbers = array();
	$equivalent_used_patterns = array();
  if( !empty($vehicle_types)) {
        $part_numbers =  $ci->items->get_part_numbers_by_vehicle_type( $vehicle_types);

				//used items
				$items = $ci->items->list_items_by_customer_id(array($customer_id));
				$used_part_numbers = array_column($items, 'part_number');

				if(!empty($used_part_numbers)) {

					foreach ($used_part_numbers as $used_part_number) {
						$used_equivalent_part_number = strlen($used_part_number) >= 5 ? substr($used_part_number, 0, 5): $used_part_number;
						$used_equivalent_part_number = trim($used_equivalent_part_number);
						if(!in_array($used_equivalent_part_number, $equivalent_used_patterns)) {
							$equivalent_used_patterns[] = $used_equivalent_part_number;
						}
					}

				}


  }


	//$ret = _get_part_numbers_and_used_part_numbers($customer_id);


//remove used parts
	$unused_part_numbers = array_diff(array_unique($part_numbers), array_unique($used_part_numbers));

	$recommended_part_numbers = array();
	//var_dump($used_part_numbers);
	//exit();
	foreach ($unused_part_numbers as $part_number) {
    if(!_get_is_used_equivalent($part_number, $equivalent_used_patterns)) {
			$recommended_part_numbers[] = $part_number;
		}
	}

/*	var_dump($used_part_numbers);
	var_dump($part_numbers );
	var_dump($equivalent_used_patterns );
	exit();*/

 	$category="";
 	$subcategory="";
 	$search_text="";
	$excluded_part_numbers=array();
	$cols=array();
	$only_recommended = true;


  $products = empty($recommended_part_numbers) ? array() : $ci->products->list_records("","", "sequence", "asc", $recommended_part_numbers, $category, $subcategory, $search_text,  $excluded_part_numbers, $cols, $only_recommended);

	$vehicle_type_product_assoc = array();
	$n_recommendations = 0;
  if(!empty($products)) {
	//	usort($products, function($a, $b) { return $a->sequence - $b->sequence; });
    $part_vehicle_type_assoc = $ci->items->get_part_vehicle_type_assoc($unused_part_numbers);
    $fleet_rankings = get_fleet_rankings(); //$ci->config->item('fleet_rankings');
    foreach ($products  as $product) {
      $vehicle_type = $part_vehicle_type_assoc[$product->part_number];

      $product->fleet_rank = get_fleet_rank($vehicle_type);
			$product->vehicle_type = $vehicle_type;

    }
    usort($products, function($a, $b) { return $a->fleet_rank - $b->fleet_rank; });
		foreach ($products  as $product) {
			if(!$product->vehicle_type) {
				continue;
			}

			if(!isset($vehicle_type_product_assoc[$product->vehicle_type])) {
				$vehicle_type_product_assoc[$product->vehicle_type] = array();
			}
			//if(count($vehicle_type_product_assoc[$product->vehicle_type]) < $max_products_per_vehicle_type) {
				$vehicle_type_product_assoc[$product->vehicle_type][] = $product;
			//}

    }
		foreach (array_keys($vehicle_type_product_assoc) as $vehicle_type){
			//usort($vehicle_type_product_assoc[$vehicle_type], function($a, $b) { return $a->sequence - $b->sequence; });
			usort($vehicle_type_product_assoc[$vehicle_type], function($a, $b) {
				if($a->sequence == $b->sequence) {
					$b->price - $a->price;
				}
				return $a->sequence - $b->sequence;
			});
		}


		foreach (array_keys($vehicle_type_product_assoc) as $vehicle_type){
			$vehicle_type_product_assoc[$vehicle_type] = array_slice($vehicle_type_product_assoc[$vehicle_type], 0, 2);
			$n_recommendations = $n_recommendations + count($vehicle_type_product_assoc[$vehicle_type]);
		}

  }

	$unused_subcategory_urls = empty($unused_part_numbers) ? array() : $ci->products->list_subcategory_urls_by_part_numbers($unused_part_numbers);

	return array ('n_recommendations' => $n_recommendations, 'vehicle_type_product_assoc' => $vehicle_type_product_assoc, 'unused_subcategory_urls' => $unused_subcategory_urls);
}

function get_product_sequence_and_vehicle_type_message($part_number) {
	$ci = & get_instance();
	$ci->load->model('products');
	$ci->load->model('parts');
	$message = "Sequence Hint ~ No vehicle make details found.";
	$vehicle_type = "";

	if ($part_number) {
		$vehicle_type = $ci->parts->get_vehicle_type_by_part_number($part_number);
		$max_sequence = $ci->products->get_max_sequence_by_vehicle_type($vehicle_type);
		if($vehicle_type) {
			$message = 	"Sequence Hint ~ Vehicle Make: $vehicle_type, Max. Sequence: $max_sequence";
		}
	}

	return array('sequence_hint' => $message, 'vehicle_type' =>$vehicle_type);
}

function get_google_search_link() {
	return  '<a target="_blank" href="https://www.google.com/search?q=SEARCH_PHONE">Google Lookup <i  class="bi bi-arrow-up-right-square"></i></a>';
}

function convert_european_to_float($number_string) {
    // Remove dots used as thousands separators
    $without_thousands_dots = str_replace('.', '', $number_string);

    // Replace the comma decimal separator with a dot
    $replace_comma_for_dot = str_replace(',', '.', $without_thousands_dots);

    // Convert the string to a float (PHP will automatically round if needed)
    $float_number = floatval($replace_comma_for_dot);

    return $float_number;
}


function get_vehicle_make_label_assoc () {

  return array (
    VEHICLE_MAKE_ANY => "Any",
    VEHICLE_MAKE_MERCEDES => "Mercedes",
    VEHICLE_MAKE_DAF => "DAF",
    VEHICLE_MAKE_MAN => "MAN",
    VEHICLE_MAKE_SCANIA => "Scania",
    VEHICLE_MAKE_VOLVO => "Volvo",
    VEHICLE_MAKE_IVECO => "IVECO",
    VEHICLE_MAKE_RENAULT => "Renault",
  );
}
function get_vehicle_makes () {
	return array("Mercedes", "DAF","MAN", "Scania", "Volvo", "IVECO", "Renault");
}

function get_vehicle_make_label ($vehicle_make_id) {

  $assoc = get_vehicle_make_label_assoc();

  return isset($assoc[$vehicle_make_id]) ? $assoc[$vehicle_make_id] : 'Any';

}
function get_content_type_thumbnail_url($contentt_type) {
	$contentt_type =  strtolower($contentt_type);
 if(str_starts_with($contentt_type, "image/")) {
	 return '';
 }
 if(str_starts_with($contentt_type, "video/")) {
	 return IMAGE_URL.'video-file-icon.png';
 }
 if(str_starts_with($contentt_type, "application/pdf")) {
	 return IMAGE_URL.'pdf-file-icon.png';
 }

 	return IMAGE_URL.'text-file-icon.png';
}

function safe_rawurlencode($str) {
	return rawurlencode(str_replace("/", "forward-slash", $str));
}
function safe_rawurldecode($str) {
	return str_replace("forward-slash", "/", rawurldecode($str));
}

//thanks to stackoverflow
//https://stackoverflow.com/questions/45010385/get-the-count-of-weekdays-and-weekends-from-give-two-dates-in-php
function get_number_of_weekend_days($ts_start, $ts_end) {

    $weekend_days = 0;
		$day_hrs = 60 * 60 * 24;

    for ($ts = $ts_start; $ts <= $ts_end; $ts = $ts + $day_hrs) {
        if (date("N", $ts) > 5) {
					$weekend_days += 1;
				}
    }
    return $weekend_days;
}


function seconds_to_days_hours_label ($secs) {
  $days = intval($secs/(24*60*60));
	$hrs = round ( ($secs - $days*24*60*60)/(60*60), 2);
//	return $days. " ". ($days > 1 ? 'Days': 'Day').", ".$hrs." ".($hrs > 1 ? 'Hours': 'Hour');
	return $days. " Days, ".$hrs." Hours";

}
function seconds_to_days_hours_minutes_label ($secs) {
  $days = intval($secs/(24*60*60));
	$hrs = intval ( ($secs - $days*24*60*60)/(60*60));
	$mins = intval ( ($secs - $days*24*60*60 - $hrs*60*60)/60, 2);
	$seconds = intval ( $secs - $days*24*60*60 - $hrs*60*60 - $mins*60);
//	return $days. " ". ($days > 1 ? 'Days': 'Day').", ".$hrs." ".($hrs > 1 ? 'Hours': 'Hour');
  $ret =  array();
	if($days > 0) {
		$s= $days > 1 ? "s": "";
		$ret[] = $days. " Day$s";
	}
	if($hrs > 0) {
		$s= $hrs > 1 ? "s": "";
		$ret[] = $hrs. " Hour$s";
	}
	if($mins > 0) {
		$s= $mins > 1 ? "s": "";
		$ret[] = $mins. " Minute$s";
	}
	if($seconds > 0) {
		$s= $seconds > 1 ? "s": "";
		$ret[] = $seconds. " Second$s";
	}
	return @implode(", ", $ret);

}
function get_time_elapsed_net_seconds ($ts_start, $ts_end) {
	$net_seconds = 0;
	$n_weekend_days = 0;
	if($ts_start > 0) {
		$n_weekend_days = get_number_of_weekend_days($ts_start, $ts_end);
		$net_seconds = $ts_end - $ts_start - ($n_weekend_days*24*60*60);
	}

	return $net_seconds;
}

function get_time_elapsed_dh ($ts_start, $ts_end) {
	/*$net_seconds = 0;
	$n_weekend_days = 0;
	if($ts_start > 0) {
		$n_weekend_days = get_number_of_weekend_days($ts_start, $ts_end);
		$net_seconds = $ts_end - $ts_start - ($n_weekend_days*24*60*60);
	}*/

	$net_seconds = get_time_elapsed_net_seconds($ts_start, $ts_end);

	return $net_seconds > 0 ? seconds_to_days_hours_label($net_seconds) : '';
}

function get_year_week_month_week_assoc($year, $month) {
  $first_day = strtotime("$year-$month-01");
  $last_day = strtotime("last day of $year-$month");

  $year_week_numbers = [];
  $current = $first_day;

  while ($current <= $last_day) {
      $year_week_numbers[] = (int)date('W', $current);
      // Advance to the next week (or last day if close to the end)
      $current = strtotime('+1 week', $current);
  }

  // Add the final day's week number just in case the loop stepped over it
  $year_week_numbers[] = (int)date('W', $last_day);

  $year_week_numbers = array_values(array_unique($year_week_numbers));

  $n = 1;
  $year_week_month_week_assoc = array();
  foreach ($year_week_numbers as $year_week_number) {
    $year_week_month_week_assoc[$year_week_number] = $n;
    $n++;
  }

  return $year_week_month_week_assoc;

}

function get_month_week_from_ts($ts) {
	$ym = date('Y-m', $ts);
	$arr = @explode("-", $ym);
	$yw_mw_assoc = get_year_week_month_week_assoc($arr[0], $arr[1]);

	$ts_year_week = date('W', $ts);
	if(isset($yw_mw_assoc[$ts_year_week])) {
		return $yw_mw_assoc[$ts_year_week];
	}
	return '';
}

function get_year_week_dates_assoc($year, $month, $ymd_format="d/m") {
  $first_day = strtotime("$year-$month-01");
  $last_day = strtotime("last day of $year-$month");

  $year_week_numbers = [];
  $current = $first_day;

  while ($current <= $last_day) {
      $year_week_numbers[] = (int)date('W', $current);
      // Advance to the next week (or last day if close to the end)
      $current = strtotime('+1 week', $current);
  }

  // Add the final day's week number just in case the loop stepped over it
  $year_week_numbers[] = (int)date('W', $last_day);

  $year_week_numbers = array_values(array_unique($year_week_numbers));


  $year_week_dates_assoc = array();
  foreach ($year_week_numbers as $year_week_number) {
    $o = new StdClass;
    $o->start_date =  date($ymd_format, strtotime("{$year}-W{$year_week_number}-1")); //Monday
    $o->end_date   = date($ymd_format, strtotime("{$year}-W{$year_week_number}-7")); // Sunday
    $year_week_dates_assoc[$year_week_number] = $o;
  }

  return $year_week_dates_assoc;

}


function get_note_team_prefix( $team_id, $created_by_user_id) {
  $ci = & get_instance();
  $ci->load->model('users');
	if($team_id == Users::TEAM_ENGINEER){
		return "E-";
	}
	if($team_id == Users::TEAM_SALES){
		return "S-";
	}
	if($team_id == Users::TEAM_DISPATCH){
		return "D-";
	}
	if(!$created_by_user_id) {
		return "C-";
	}
	return "";
}
