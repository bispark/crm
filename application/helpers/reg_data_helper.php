<?php
/*
* Created on April 11, 2024
*
* Bispark Software Services
* www.bispark.com
*/

function get_make_model_year_by_part_number ($part_number) {
  $ci = & get_instance();
  $ci->load->model('items');
  $mmy_records = $ci->items->list_make_model_year_by_part_number($part_number);
  $ret =  array('make'=> '', 'model'=> '', 'year'=> '');

  $n_parts = count($mmy_records);
  if($n_parts == 1){

    $ret['make'] = $mmy_records[0]->make;
    $ret['model'] = $mmy_records[0]->model;
    $ret['year'] = $mmy_records[0]->year;
  }
  else if($n_parts > 1) {
    $ret['make'] = "Multiple";
    $ret['model'] = "Multiple";
    $ret['year'] = "Multiple";
  }
  return $ret;
}


function get_vehicle_data ($obj, $keys,  $len = 0, $is_date = false, $is_styled=true) {
  //$keys = array('VehicleRegistration', 'Co2Emissions');
  $o = isset($obj->{$keys[0]}) ? $obj->{$keys[0]} : null;
  for ($i = 1; $i < count($keys); $i++) {
    if (is_null($o)) {
      break;
    }
    $key = $keys[$i];
    $o = isset($o->{$key}) ? $o->{$key} : null;

  }
  $str =  is_null($o) ? "": $o;
  if($str && $is_date) {
    $str = date('d/m/Y', strtotime($str));
  }
  else {
    $str =  ($len > 0 && strlen($str) > $len) ? substr($str, strlen($str) - $len, $len): $str;
  }
  return $is_styled ? '<span class="text-muted">'.$str.'</span>': $str;
}

function reg_lookup ($search_key, $search_text, $update_api_stats= true) {
  $ci = & get_instance();
  $ci->load->model('api_stats');
  $session_key = $search_key."~".$search_text;
  $api_resp = $ci->session->userdata($session_key);
  if(!$api_resp) {
    $api_key = $ci->config->item('uk_vehicle_data_api_key');
    $url = $ci->config->item('uk_vehicle_data_url')."%s?v=2&api_nullitems=1&%s=%s&auth_apikey=%s";
    $url = sprintf($url, "VehicleData", $search_key, $search_text, $api_key);
    $api_resp = curl($url);
    $ci->session->set_userdata($session_key, $api_resp);
    if($update_api_stats) {
      register_api_stat(Api_stats::TYPE_REG_LOOKUP);
    }

  }


  return json_decode($api_resp);
}

function extract_vehicle_data_values_from_reg_lookup_response ($resp) {
  $len = 0;
  $is_date = false;
  $is_styled=false;
  $values = array();
  if($resp && isset($resp->Response) && isset($resp->Response->StatusCode) && $resp->Response->StatusCode == 'Success')  {
    $values['make'] = get_vehicle_data($resp->Response->DataItems, array('VehicleRegistration', 'Make'), $len, $is_date, $is_styled);
    $values['model'] = get_vehicle_data($resp->Response->DataItems, array('VehicleRegistration', 'Model'), $len, $is_date, $is_styled);
    $values['year'] = get_vehicle_data($resp->Response->DataItems, array('VehicleRegistration', 'YearOfManufacture'), $len, $is_date, $is_styled);
    $values['vrm'] = get_vehicle_data($resp->Response->DataItems, array('VehicleRegistration', 'Vrm'), $len, $is_date, $is_styled);
    $values['vin'] = get_vehicle_data($resp->Response->DataItems, array('VehicleRegistration', 'Vin'), $len, $is_date, $is_styled);
    $values['class'] = get_vehicle_data($resp->Response->DataItems, array('VehicleRegistration',  'VehicleClass'), $len, $is_date, $is_styled);
  }
  return $values;
}
//returns error vrm or vin
function update_vehicle_details($hours_since=24) {
  $ci = & get_instance();
  $ci->load->model('vehicle_details');
  $ci->load->model('items');
  $cols = array('id', 'vin', 'vrm', 'attempts');
  $errors = array();
  $vehicle_details = $ci->vehicle_details->list_recent_modified_records_pending_update($hours_since, $cols);

  foreach ($vehicle_details as $vehicle_detail) {
    $search_key = "";
    $search_text = "";
    if($vehicle_detail->vrm) {
      $search_key = 'key_VRM';
      $search_text = $vehicle_detail->vrm;
    }
    else if($vehicle_detail->vin) {
      $search_key = 'key_VIN';
      $search_text = $vehicle_detail->vin;
    }

    if(!$search_key || !$search_text) {
      continue;
    }
    $update_api_stats = false;
    $resp = reg_lookup ($search_key, $search_text, $update_api_stats);
    logi("update_vehicle_details:  $search_key, $search_text, $update_api_stats ". print_r($resp, true));
    $values = extract_vehicle_data_values_from_reg_lookup_response ($resp);


  if(!empty($values)) {
    $ci->vehicle_details->update($vehicle_detail->id, $values);
     if(isset($values['vrm']) && $values['vrm']) {
       $vrm_values = is_array($values['vrm']) ? $values['vrm'] : array($values['vrm']);
       $part_numbers = $ci->items->get_part_numbers_by_vrm ($vrm_values);
       foreach ($part_numbers as $part_number) {
         update_parts_summary($part_number);
       }
     }

  }
  else {
    $attempts = $vehicle_detail->attempts + 1;
    $ci->vehicle_details->update($vehicle_detail->id, array('attempts' => $attempts));
    $errors[] = "$search_key, $search_text";
  }
}

return $errors;
}


function update_reg_number($reg_number) {
  $ci = & get_instance();
  $ci->load->model('vehicle_details');
  if($reg_number) {
    if(!$ci->vehicle_details->get_is_vrm_exists($reg_number)) {
      $ci->vehicle_details->create(array( 'vrm'=>$reg_number));
    }

  }

}

function get_product_categories($make, $model, $year, $skip_excludes =false,  $excluded_part_numbers=array()) {
  $ci = & get_instance();
  $ci->load->model('vehicle_details');
  $ci->load->model('products');



  $vehicle_details = $ci->vehicle_details->get_vin_vrm_records(get_vehicle_make_variations($make), $model, $year);


  $reg_numbers =  array_filter(array_column($vehicle_details, 'vrm'));

  $chassis_numbers =  array_filter(array_column($vehicle_details, 'vin'));
   //var_dump(  $reg_numbers);
//exit();
//array(3) { [0]=> string(7) "YA66XKW" [1]=> string(7) "LK18USO" [2]=> string(7) "PO13UZP" }
//{ [0]=> string(7) "BU64HVF" [1]=> string(7) "AS11EEN" [2]=> string(7) "FJ18NUK" }

  $cat_subcats = array();
  if(!empty($chassis_numbers) || !empty($reg_numbers)) {
    $cat_subcats = $ci->products->list_categories_by_vin_vrm($chassis_numbers, $reg_numbers, $skip_excludes, $excluded_part_numbers);
  //  var_dump($cat_subcats);
  //  exit();
  }
  return $cat_subcats;

}
function get_vehicle_make_variations($make) {
  $makes = array();
  if($make) {
    if(str_starts_with(strtoupper($make), "MERCEDES")) {
      $makes = array('MERCEDES-BENZ', 'MERCEDES BENZ','MERCEDES', 'MERCEDES CVS' );
    }
    else if(str_starts_with(strtoupper($make), "RENAULT")) {
      $makes = array('RENAULT', 'RENAULT TRUCKS' );
    }
    else if(str_starts_with(strtoupper($make), "VDL")) {
      $makes = array('VDL', 'VDL BUS' );
    }
    else if(str_starts_with(strtoupper($make), "ISUZU")) {
      $makes = array('ISUZU', 'ISUZU TRUCKS' );
    }
    else if(str_starts_with(strtoupper($make), "IVECO")) {
      $makes = array('IVECO', 'IVECO-FORD' );
    }
    else if(str_starts_with(strtoupper($make), "DAF")) {
      $makes = array('DAF', 'DAF TRUCKS' );
    }
    else {
      $makes = array($make);
    }
  }
  return $makes;
}
function fix_empty_arg($arg) {
 return !$arg ? 'any' : $arg;
}

function update_parts_summary ($part_number, $parts_summary_data=array()) {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('parts_summary');

  $summary_fields = $parts_summary_data;

  $summary_fields['part_number'] = $part_number;
  $summary_fields['number_of_makes'] = $ci->items->count_vehicle_makes_having_part_number($part_number);
  $max_min_price_arr =  $ci->items->get_max_min_price0($part_number);
  $summary_fields['min_price0'] = $max_min_price_arr[0];
  $summary_fields['max_price0'] = $max_min_price_arr[1];

//var_dump($summary_fields);
  $parts_summary = $ci->parts_summary->get_by_part_number($part_number);
  if(is_null($parts_summary)) {
    $ci->parts_summary->create($summary_fields);
  }
  else {
    $ci->parts_summary->update($parts_summary->id, $summary_fields);
  }
}


function reg_data_create_customer_note($customer_id,  $text,  $callback_result_text) {
  $ci = & get_instance();
  $ci->load->model('notes');

  $values = array();
  $values['note_type'] = 	Notes::TYPE_NONE;
  $values['callback_required'] =  VALUE_NO;
  $values['lapsed_call'] =  VALUE_NO;
  $values['welcome_call'] = VALUE_NO;
  $values['marketing_call'] = VALUE_NO;
  $values['cloudtalk_call'] = VALUE_NO;


  $values['customer_id'] = $customer_id;
  $values['user_id'] = get_user_id();

  $values['callback_result_text'] = $callback_result_text;
  $values['callback_result_ts'] =time();
  $values['text'] = $text;
  $note_id = $ci->notes->create($values);
  if(is_null($note_id)) {
    throw new Exception ("Error while creating customer note.");
  }
}

function reg_data_create_enquiry_note($enquiry_id, $text, $callback_result_text) {
  $ci = & get_instance();
  $ci->load->model('enquiry_notes');

  $values = array();
  $values['callback_required'] =  VALUE_NO;

  $values['enquiry_id'] = $enquiry_id;
  $values['user_id'] = get_user_id();

  $values['callback_result_text'] = $callback_result_text;
  $values['callback_result_ts'] =time();
  $values['text'] = $text;
  $note_id = $ci->enquiry_notes->create($values);
  if(is_null($note_id)) {
    throw new Exception ("Error while creating enquiry note.");
  }
}

function reg_data_create_followup_campaign ($message_template_id, $customer_id, $enquiry_id, $comments, $part_number,$data) {
  $ci = & get_instance();
  $ci->load->model('campaigns');
  $ci->load->helper('campaign');

  $values = array();
  $values['user_id'] = get_user_id();

  $values['name'] = "follow-up: ".$part_number;
  $values['note'] = $comments;
  /*$values['schedule_date'] = date('Y-m-d');
  $values['schedule_hour'] = get_default_schedule_hour();*/
  $values['message_template_id'] = $message_template_id;

  $values['from_name'] = ucwords_null(get_first_name(). " ".get_last_name());
  $values['from_email'] = get_email();


  $values['reply_to_name'] =   $values['from_name'];
  $values['reply_to_email'] =   $values['from_email'];

  $values['type_id'] = CAMPAIGN_TYPE_FOLLOWUP;
  $campaign_id = $ci->campaigns->create($values);
  if(!$campaign_id) {
    throw new Exception ("Error while creating follow-up campaign.");
  }
  $enquiry_ids = $enquiry_id ? array($enquiry_id) : array();
  $customer_ids = $customer_id ? array($customer_id) : array();
  $sender_id="";

  $key_val_assoc = array();
  $key_val_assoc['[[reg_enquiry]]'] = $comments;
  $key_val_assoc['[[reg_product_block]]'] = _reg_data_get_reg_product_block($part_number, $data);

  $arr = create_or_update_campaign_messages($campaign_id, $message_template_id, $customer_ids, $enquiry_ids,$sender_id, $key_val_assoc);

  if(!empty($arr['invalid_email_errors'])) {
    throw new Exception ("Error while scheduling campaign message: ". print_r(@implode(", ", $arr['invalid_email_errors']), true));
  }
  return true;

}

function reg_data_create_followup_short_campaign ($message_type_id, $message_template_id, $customer_id, $enquiry_id, $comments, $part_number,$data) {
  $ci = & get_instance();
  $ci->load->helper('short_campaign');

  $is_short_message =  true;


  $key_val_assoc = array();
  $key_val_assoc['[[reg_enquiry]]'] = $comments;
  $key_val_assoc['[[reg_product_block]]'] = _reg_data_get_reg_product_block($part_number, $data, $is_short_message);

  $short_campaign_id = get_followup_short_campaign_id($message_type_id, $message_template_id, $part_number,  $comments);

  create_short_campaign_message ($message_type_id, $short_campaign_id, $message_template_id, $customer_id, $enquiry_id, $key_val_assoc);

}

function _reg_data_get_reg_product_block ($part_number, $data, $is_short_message = false) {
  $ci = & get_instance();
  $ci->load->model('products');

  $arr = array();
  $arr['product'] = $ci->products->get_by_part_number($part_number);
  if(is_null($arr['product'])) {
    return '';
  }
  $arr['vrm'] = $data['reg_followup_vrm'];
  $arr['make'] = $data['reg_followup_make'];
  $arr['model'] = $data['reg_followup_model'];
  if(!$arr['vrm'] && !$arr['make'] && !$arr['model'] ) {
    $values = get_make_model_year_by_part_number($part_number);
    if(strtolower($values['make']) != 'multiple' ) {
      $arr['make'] = $values['make'];
    }
    if(strtolower($values['model']) != 'multiple' ) {
      $arr['model'] = $values['model'];
    }
    //not required $arr['year'] = $values['year'];
  }

  $arr['euro_status'] = $data['reg_followup_euro_status'];
  $template_file = $is_short_message ? 'reg_product_block_short_message': 'reg_product_block';
  return $ci->load->view('vehicle_data/template/'.$template_file, $arr, TRUE);
}
