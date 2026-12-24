<?php
/*
* Created on November 10, 2025
*
* www.bispark.com
*
*/

function call_plus_get_modifiable_fleets() {
	return array('mercedes-fleet', 'volvo-fleet', 'man-fleet','scania-fleet', 'iveco-fleet', 'renault-fleet', 'daf-fleet');

}

function call_plus_get_callback_note_call_summary_pattern() {
	return "Call Summary#";
}
function get_is_field_modified($call_plus_form, $fld_name, $keep_checked = true) {

	if(is_null($call_plus_form)) {
		return $keep_checked;
	}

	if($fld_name != 'note') {
		if($call_plus_form->is_pending == VALUE_YES) {
		 return	$keep_checked;
		}
	}


		$fields_modified =  @explode(",", $call_plus_form->fields_modified);
		if(!is_array($fields_modified )) {
			$fields_modified = array($fields_modified);
		}

		return in_array($fld_name, $fields_modified);
}

function set_load_fixably_order_id($order_id) {
	$ci = & get_instance();
	$ci->session->set_userdata('LOAD_FIXABLY_ORDER_ID', $order_id);
}
function get_load_fixably_order_id() {
	$ci = & get_instance();
	return $ci->session->userdata('LOAD_FIXABLY_ORDER_ID');
}

function set_load_fixably_customer_id($customer_id) {
	$ci = & get_instance();
	$ci->session->set_userdata('LOAD_FIXABLY_CUSTOMER_ID', $customer_id);
}
function get_load_fixably_customer_id() {
	$ci = & get_instance();
	return $ci->session->userdata('LOAD_FIXABLY_CUSTOMER_ID');
}


function get_customer_call_plus_details_except_phone ($customer) {
	$details = array();

	$details['address1'] = get_customer_address_line($customer);
	$details['city'] = get_customer_city($customer);
	$details['state'] = get_customer_state($customer);
	$details['postcode'] = get_customer_zip($customer);
	$details['country'] = get_customer_country($customer);



	$details['customer_type'] = $customer->customer_type;
	$details['account_type'] =  $customer->account_type;

	$leads_arr = $leads = array_map('trim', @explode(",", $customer->lead));
	$details['lead'] = !empty($leads_arr) ? serialize($leads_arr) : '';

	$details['welcome_box_sent'] =  $customer->welcome_box_sent;
	$details['welcome_pack_sent'] =  $customer->welcome_pack_sent;

	$brand_names = get_fleet_brand_names();
	$customer_fleets = array();
	foreach ($brand_names as $brand) {
		$customer_fleets[$brand] = get_brand_fleets($customer, $brand);
	}
	$details['fleets'] = serialize($customer_fleets);


	return $details;
}

function get_enquiry_call_plus_details ($enquiry) {
	$details = array();
	$details['address1'] = ($enquiry->address) ? $enquiry->address : '';
	$details['address2'] = '';
	$details['city'] = '';
	$details['state'] = '';
	$details['postcode'] = ($enquiry->postcode) ? $enquiry->postcode : '';
	$details['country'] = ($enquiry->country) ? $enquiry->country : '';


	$leads_arr = $leads = @explode(",", $enquiry->lead);
	$details['lead'] = !empty($leads_arr) ? serialize($leads_arr) : '';


	$brand_names = get_fleet_brand_names();
	$enquiry_fleets = array();
	$interests = @explode(",", $enquiry->interest);

	if(!empty($interests)) {
		foreach ($brand_names as $brand) {
			foreach ($interests as $interest) {
				$lcase_interest = strtolower($interest);
				if(str_contains($lcase_interest, strtolower($brand))) {
					if(!isset($enquiry_fleets[$brand])) {
						$enquiry_fleets[$brand] = array();
					}
					$enquiry_fleets[$brand][] = $interest;
				}

			}
		}
	}



	$details['fleets'] = serialize($enquiry_fleets);


	return $details;
}

function  get_submitted_form_call_uuid_by_note_id($note_id) {
	$ci = & get_instance();
	$ci->load->model('call_logs');
	$call_id = $ci->call_logs->get_call_id_by_note_id($note_id);
	return $call_id ? get_submitted_form_call_uuid($call_id) : null;
}



function get_submitted_form_call_uuid ($call_id) {
	$ci = & get_instance();
	$ci->load->model('call_plus_forms');
	return $ci->call_plus_forms->get_closed_form_call_uuid_by_call_id($call_id);
}

function get_can_view_call_plus_form ($call_plus_form) {
	if($call_plus_form->is_pending == VALUE_NO) {
		if ($call_plus_form->user_id == get_user_id() ||  get_is_admin() || get_is_manager()) {
			return true;
		}
	}
	return false;
}

function get_can_view_call_plus_form_by_uuid_user_id($uuid, $user_id) {
	$ci = & get_instance();
	$ci->load->model('call_plus_forms');
	if($ci->call_plus_forms->get_is_my_call_plus_form($uuid, $user_id) || get_is_admin() || get_is_manager()) {
		return true;
	}
	return false;
}

function get_can_edit_call_plus_form($call_plus_form) {

	if($call_plus_form->is_pending == VALUE_YES) {
		if ($call_plus_form->user_id == get_user_id()) {
			return true;
		}
	}
	return false;

}

function get_can_force_edit_call_plus_form($call_plus_form) {
	if(get_is_manager() || get_is_admin()) {
		//only  submitted forms can be force edited.
		if($call_plus_form->is_pending == VALUE_NO) { //submitted form
			return true;
		}
	}
	return false;
}

function get_can_delete_call_plus_form($call_plus_form) {

///*$call_plus_form->user_id == get_user_id() ||*/
	if($call_plus_form->is_pending == VALUE_YES) {
		if ( get_is_admin() || get_is_manager()) {
			return true;
		}
	}
	return false;

}

function get_default_call_plus_instructions() {
  $blocks = array();

  $blocks[] = array('label' => 'CV Key Selling Points',
   'value' => '<ul class="list-group">

    <li class="list-group-item list-group-item-info">Free Collection</li>
    <li class="list-group-item list-group-item-info">24 Month Warranty</li>
    <li class="list-group-item list-group-item-info">Plug & Play</li>
    <li class="list-group-item list-group-item-info">Save Time, Money & Environment </li>

  </ul>');

  $blocks[] = array('label' => 'Must Asks',
'value' => '<ul class="list-group">

  <li class="list-group-item list-group-item-primary">Have you got a fault? Is it Intermittent / Permanent?</li>
  <li class="list-group-item list-group-item-primary">Reg. Number?, Year?, Vehicle?</li>
  <li class="list-group-item list-group-item-primary">Diagnostic?</li>
  <li class="list-group-item list-group-item-primary">Repair Form? </li>

</ul>');
$blocks[] = array('label' =>'', 'value'=>'');

return $blocks;

}
function get_call_type_id_name_assoc () {
	$ci = & get_instance();
	$ci->load->model('call_plus_forms');
	return array(
		Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR => 'Collection - Repair',
		Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY => 'Collection - Warranty',
		Call_plus_forms::CALL_TYPE_ENQUIRY_12V => 'Enquiry - 12V',
		Call_plus_forms::CALL_TYPE_ENQUIRY_24V => 'Enquiry - 24V',
		Call_plus_forms::CALL_TYPE_CURRENT_JOB => 'Current Job',
		Call_plus_forms::CALL_TYPE_PREVIOUS_JOB => 'Previous Job',
		Call_plus_forms::CALL_TYPE_TRANSFER => 'Transfer',
		Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY => 'Missed Opportunity',
		Call_plus_forms::CALL_TYPE_OTHER => 'Other',
		Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF => 'Customer Drop Off',
		Call_plus_forms::CALL_TYPE_CHASING_CREDIT => 'Chasing Credit',

	);
}

function get_call_type_label($call_type_id) {
	$assoc = get_call_type_id_name_assoc();
	return  isset($assoc[$call_type_id]) ? $assoc[$call_type_id] : '';

}

function _get_category_popular_parts($make="", $model="", $year="") {
	$ci = & get_instance();
	$ci->load->model('vehicle_details');
	$ci->load->model('items');
	$ci->load->model('excluded_parts');
	$ci->load->helper('reg_data');

	$product_categories = array();
	$cat_subcat_assoc = array();
	$category_popular_part_assoc = array();
	$part_number_product_assoc = array();

	$skip_excludes = true;
	$excluded_part_numbers = $ci->excluded_parts->list_part_numbers();



	$cats_subcats = get_product_categories($make, $model, $year, $skip_excludes, $excluded_part_numbers);

	$product_categories = array_unique(array_filter(array_column($cats_subcats, 'category')));

	foreach ($cats_subcats as $cats_subcat) {
		$cat = $cats_subcat->category;
		$subcat = $cats_subcat->subcategory;
		if(!isset($cat_subcat_assoc[$cat])) {
			$cat_subcat_assoc[$cat] = array();
		}
		$cat_subcat_assoc[$cat][] = $subcat;
	}

	if(!empty( $product_categories)) {
		foreach ($product_categories as $category) {
			$popular_item = $ci->items->get_part_with_max_count_by_category_make_model_year($category, get_vehicle_make_variations($make), $model, $year, $skip_excludes, $excluded_part_numbers);
			if(!is_null($popular_item)) {
				$category_popular_part_assoc[$category] = $popular_item;
				if(!isset($part_number_product_assoc[$popular_item->part_number])) {
					$part_number_product_assoc[$popular_item->part_number] = $ci->products->get_by_part_number($popular_item->part_number);
				}
			}
		}
	}

	$all_part_number_product_assoc = $ci->items->get_all_parts_by_make_model_year(get_vehicle_make_variations($make), $model, $year, $skip_excludes, $excluded_part_numbers);

	return array('product_categories' =>$product_categories, 'cat_subcat_assoc' => $cat_subcat_assoc,
	'category_popular_part_assoc' => $category_popular_part_assoc, 'part_number_product_assoc' => $part_number_product_assoc,
	'all_part_number_product_assoc' => $all_part_number_product_assoc);


}

function _get_extended_products () {
	$ci = & get_instance();
	$ci->load->model('products');
	$ci->load->model('excluded_parts');
	$part_numbers=array(); $category=""; $subcategory=""; $search_text="";
	$excluded_part_numbers = $ci->excluded_parts->list_part_numbers();
	$cols = array('name', 'part_number');
	return $ci->products->list_records( 0, '', 'name',  'asc', $part_numbers, $category, $subcategory, $search_text, $excluded_part_numbers, $cols);

}

function get_reg_data_block ($data, $search_text = "",  $make = "", $model = "", $year = "",
$reg_followup_action_id = "",
$reg_followup_comments="", $reg_followup_message_template_id = 0,
$reg_followup_part_number = "", $reg_followup_all_products=VALUE_NO)
{
	$ci = & get_instance();
	$ci->load->model('vehicle_details');
	$ci->load->model('settings');
	$ci->load->helper('reg_data');
	$ci->load->helper('template');

	$is_reg_lookup = true;

	$data["search_text"] = $search_text;
	if($data["search_text"]) {
		$data["search_text"] = preg_replace('/\s+/', '', $data["search_text"]);
	}
	if(!$reg_followup_action_id) {
		$reg_followup_action_id = Vehicle_details::REG_FOLLOWUP_NA;
	}



	$data['makes'] = array_filter($ci->vehicle_details->get_distinct_cols('make', 'asc'));
	$data['models'] = array_filter($ci->vehicle_details->get_distinct_cols('model', 'asc'));
	$data['years'] =  array_filter($ci->vehicle_details->get_distinct_cols('year', 'desc'));

	$data["reg_followup_filter_make"] = $make;
	$data["reg_followup_filter_model"]= $model;
	$data["reg_followup_filter_year"] = $year;

	$data['vehicle_data'] = array();
	$data['subtitle'] = "";
	$data['vehicle_details_id'] = null;

	$data['reg_followup_vrm'] = "";
	$data['reg_followup_make'] =  "";
	$data['reg_followup_model'] = "";
	$data['reg_followup_year'] = "";
	$data['reg_followup_euro_status'] = "";

	if($data["search_text"]) {
		$search_key = 'key_VRM';
		if( strlen($data["search_text"]) > 7) {
			$search_key = 'key_VIN';
		}

		$resp = reg_lookup($search_key, $data["search_text"]);

		if($resp && isset($resp->Response) && isset($resp->Response->StatusCode) && $resp->Response->StatusCode == 'Success') {
			$data['vehicle_data'] = $resp->Response->DataItems;

			$len = 0;
			$is_date = false;
			$is_styled=true;
			$make = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Make'), $len, $is_date, $is_styled);
			$model = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Model'), $len, $is_date, $is_styled);
			$year = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'YearOfManufacture'), $len, $is_date, $is_styled);
			$vrm = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Vrm'), $len, $is_date, $is_styled);
			$data['subtitle'] =  "<b>$vrm</b> - ".$year. " ".$make.", ".$model;

			$is_styled = false;
			$data['reg_followup_make'] = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Make'), $len, $is_date, $is_styled);
			$data['reg_followup_model'] = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Model'), $len, $is_date, $is_styled);
			$data['reg_followup_year'] = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'YearOfManufacture'), $len, $is_date, $is_styled);
			$data['reg_followup_vrm'] = get_vehicle_data($data['vehicle_data'], array('VehicleRegistration', 'Vrm'), $len, $is_date, $is_styled);
			$data['reg_followup_euro_status'] = get_vehicle_data($data['vehicle_data'], array('TechnicalDetails', 'General', 'EuroStatus'), $len, $is_date, $is_styled);



			$values = extract_vehicle_data_values_from_reg_lookup_response($resp);
			if(!empty($values)) {

				$record=  $ci->vehicle_details->get_by_vrm($values['vrm']);
				if(is_null($record)) {
					$data['vehicle_details_id'] =  $ci->vehicle_details->create($values);
				}
				else {
					$ci->vehicle_details->update($record->id, $values);
					$data['vehicle_details_id'] = $record->id;
				}

				//$ci->session->set_userdata('vehicle_data_make', $values['make']);
				//$ci->session->set_userdata('vehicle_data_model',  $values['model']);
				//$ci->session->set_userdata('vehicle_data_year',  $values['year']);

				$data["reg_followup_filter_make"] = $values['make'];
				$data["reg_followup_filter_model"] = $values['model'];
				$data["reg_followup_filter_year"] = $values['year'];

			}

		}

	}

	if(!$data["search_text"] && $data["reg_followup_filter_make"]) {
		$is_reg_lookup = false;
	}

	$arr = array();
	if($data["reg_followup_filter_make"]) {
		$arr = _get_category_popular_parts($data["reg_followup_filter_make"], $data["reg_followup_filter_model"], $data["reg_followup_filter_year"]);
	}

	$data['product_categories'] = isset($arr['product_categories']) ? $arr['product_categories']: array();
	$data['category_popular_part_assoc'] = isset($arr['category_popular_part_assoc']) ? $arr['category_popular_part_assoc']: array();
	$data['part_number_product_assoc'] = isset($arr['part_number_product_assoc']) ?$arr['part_number_product_assoc']: array();
	$data['cat_subcat_assoc'] = isset($arr['cat_subcat_assoc']) ? $arr['cat_subcat_assoc']: array();
	//for reg followup combo
	$data['all_part_number_product_assoc'] = isset($arr['all_part_number_product_assoc']) ?$arr['all_part_number_product_assoc']: array();

	$data['popular_products'] = array_values($data['all_part_number_product_assoc']);
	$data['popular_part_numbers'] =  array_column( $data['popular_products'], 'part_number');


	$data['reg_followup_all_products'] = $reg_followup_all_products;
	$data['reg_followup_part_number'] = $reg_followup_part_number;
	$data['reg_followup_action_id'] = $reg_followup_action_id;
	$data['reg_followup_comments'] = $reg_followup_comments;

	$data['extended_products'] = array();


	$data['extended_products'] = _get_extended_products();


	$data['reg_followup_message_template_id'] = $reg_followup_message_template_id? $reg_followup_message_template_id :  $ci->settings->get_value(Settings::REG_FOLLOWUP_TEMPLATE_ID);
	$data['category_template_assoc_email'] = get_category_template_assoc(MESSAGE_TYPE_EMAIL);
	$data['category_template_assoc_mms'] = get_category_template_assoc(MESSAGE_TYPE_MMS);
	$data['category_template_assoc_whatsapp'] = get_category_template_assoc(MESSAGE_TYPE_WHATSAPP);



	$make_model_year_filter_block = $ci->load->view('call_plus/vehicle_data/make_model_year_filter_block', $data, true);
	$action_capture_block = $ci->load->view('call_plus/vehicle_data/action_capture_block', $data, true);

	$reg_data_block = $is_reg_lookup ?
	$ci->load->view('call_plus/vehicle_data/reg_lookup_data_block', $data, true) :
	$ci->load->view('call_plus/vehicle_data/parts_data_block', $data, true);

	return array('make_model_year_filter_block' => $make_model_year_filter_block, 'reg_data_block'=>$reg_data_block, 'action_capture_block' => $action_capture_block);

}
