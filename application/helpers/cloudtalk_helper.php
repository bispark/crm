<?php

/*
* Created on July 13, 2023
*
* www.bispark.com
*
*/



function cloudtalk_update_call_plus_form_call_id($call_uuid, $call_id) {
  $ci = & get_instance();
  $ci->load->model('call_plus_forms');
  $call_plus_form = $ci->call_plus_forms->get_by_call_uuid($call_uuid);
  if(!is_null($call_plus_form)) {
    $ci->call_plus_forms->update($call_plus_form->id, array('call_id' => $call_id));
    logi("cloudtalk_update_call_plus_form_call_id -  UUID: $call_uuid , call ID:$call_id , call_plus_form ID:".$call_plus_form->id);
  }
  else {
    logi("cloudtalk_update_call_plus_form_call_id - no call plus form found.");
  }

}

function update_callback_notes_with_call_summary() {
  $ci = & get_instance();
  $ci->load->model('notes');
  $ci->load->model('enquiry_notes');
  $ci->load->helper('call_plus');
  logi("update_callback_notes_with_call_summary started");

  $pattern = call_plus_get_callback_note_call_summary_pattern();
  //pattern = Call Summary#

  $customer_notes_with_call_summary_link = $ci->notes->list_notes_matching_text($pattern);
  logi("update_callback_notes_with_call_summary: ".count($customer_notes_with_call_summary_link). " customer notes found.");
  foreach ($customer_notes_with_call_summary_link as $note) {
    $call_summary = _get_call_summary_for_notes($note, $pattern);
    if($call_summary) {
      $ci->notes->update($note->id, array('text' => $call_summary));
      logi("update_callback_notes_with_call_summary: customer note ID $note->id, $call_summary");
    }
  }

  $enquiry_notes_with_call_summary_link = $ci->enquiry_notes->list_notes_matching_text($pattern);
  logi("update_callback_notes_with_call_summary: ".count($enquiry_notes_with_call_summary_link). " enquiry notes found.");
  foreach ($enquiry_notes_with_call_summary_link as $enquiry_note) {
    $call_summary = _get_call_summary_for_notes($enquiry_note, $pattern);
    if($call_summary) {
      $ci->enquiry_notes->update($enquiry_note->id, array('text' => $call_summary));
      logi("update_callback_notes_with_call_summary: enquiry note ID $enquiry_note->id, $call_summary");
    }
  }

  logi("update_callback_notes_with_call_summary ended");
}

function _get_call_summary_for_notes($note, $pattern) {
  $ci = & get_instance();
  $ci->load->model('call_plus_forms');
  $ci->load->model('call_logs');

  //$pattern.$call_uuid:
  //Call plus ~ Call Summary#1784823062: ...
  $tokens = @explode($pattern, $note->text);

  if(count($tokens) <=  1) {
    return;
  }
  //1784823062: ....
  $arr = @explode(":", $tokens[1]);
  if(count($arr) <=  1) {
    return;
  }
  //1784823062
  $call_uuid = $arr[0];

  if(!$call_uuid) {
    return;
  }
  $call_id = $ci->call_plus_forms->get_call_id_by_uuid($call_uuid);


  if(!$call_id) {
    return;
  }

  $call_log =  $ci->call_logs->get_by_pk($call_id);

  $summary = "";
  if($call_log && $call_log->summary) {
    $summary =  $call_log->contact_phone. " ~ ".$call_log->summary;
  }
  return $summary;
}

function update_cloudtalk_contact ($customer_id) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $customer = $ci->customers->get_by_pk($customer_id);

  if(!$customer || !$customer->phone) {
    return;
  }


  $contact_id = "";
  $contact_id = find_cloudtalk_contact($customer->phone);


  $edit_action = $contact_id ? true : false;



  $contact_values = array();
  if($customer->first_name || $customer->last_name) {
    $contact_values["name"] = $customer->first_name. " ".$customer->last_name;
  }




  if($customer->company) {
    $contact_values["company"] = $customer->company;
  }

  if(!$edit_action && !isset($contact_values["name"])) {
    $contact_values["name"] = $customer->company;
  }



  if($customer->email) {
    $contact_values["ContactEmail"][] = array('email'=>$customer->email);

  }


  //phone already exists
/*  if(!$edit_action && $customer->phone) {
    $valid_number = filter_var($customer->phone, FILTER_SANITIZE_NUMBER_INT);
    $contact_values["ContactNumber"][] = array('public_number'=>$valid_number);

  }*/
  if($customer->phone) {
      $valid_number = filter_var($customer->phone, FILTER_SANITIZE_NUMBER_INT);
      $contact_values["ContactNumber"][] = array('public_number'=>$valid_number);

    }
  if( $customer->phone2) {
    $valid_number = filter_var($customer->phone2, FILTER_SANITIZE_NUMBER_INT);
    $contact_values["ContactNumber"][] = array('public_number'=>$valid_number);
  }

  $address_lines = array();
  if($customer->shipping_address1) {
    $address_lines[] = $customer->shipping_address1;
  }
  if($customer->shipping_address2) {
    $address_lines[] = $customer->shipping_address2;
  }
  if($customer->shipping_address3) {
    $address_lines[] = $customer->shipping_address3;
  }

  if(!empty($address_lines)) {
    $contact_values["address"] = @implode(", ", 	$address_lines);
  }
  if($customer->shipping_city) {
    $contact_values["city"] = $customer->shipping_city;

  }
  if($customer->shipping_state) {
    $contact_values["state"] = $customer->shipping_state;
  }
  if($customer->shipping_zip) {
    $contact_values["zip"] = $customer->shipping_zip;
  }
  if($customer->shipping_country) {
    $contact_values["country"] = $customer->shipping_country;
  }

  $contact_values["ContactAttribute"][] = array(
    "attribute_id" => $ci->config->item('cloudtalk_custom_attribute_id'),
    "title"=> "customer",
    "value"=> $ci->config->item('cloudtalk_customer_view_url').$customer->id
  );


  $auth = base64_encode($ci->config->item('cloudtalk_api_key_id') . ":" . $ci->config->item('cloudtalk_api_key_secret'));
  $headers = ['Authorization: Basic '.$auth, 'Accept: application/json', 'Content-Type: application/json', 'Cache-Control: no-cache'];



  if($contact_id) {
    $ws_url = $ci->config->item('cloudtalk_api_url')."contacts/edit/".$contact_id.".json";

    $resp = json_decode( curl($ws_url, $headers, json_encode($contact_values)));
    if(!$resp || !$resp->responseData || $resp->responseData->status != 200) {
      loge("############################################");
      loge("Error while updating contact ". ($resp ? json_encode($resp) : ''));
      loge("############################################");


    }
    else {

      logi("Updated contact:".print_r($contact_values, true));
    }


  }
  else {
    $ws_url = $ci->config->item('cloudtalk_api_url')."contacts/add.json";

    $resp = json_decode( curl($ws_url, $headers, json_encode($contact_values), true));
    if(!$resp || !$resp->responseData || $resp->responseData->status != 201) {
      loge("############################################");
      loge("Error while adding contact ".json_encode($resp));
      loge("############################################");

    }
    else {
      logi("Added contact:".print_r($contact_values, true));
    }


  }

}

function find_cloudtalk_contact($contact_number) {
  $ci = & get_instance();
  $auth = base64_encode($ci->config->item('cloudtalk_api_key_id') . ":" . $ci->config->item('cloudtalk_api_key_secret'));
  $headers = ['Authorization: Basic '.$auth, 'Accept: application/json'];


  $ws_url = $ci->config->item('cloudtalk_api_url')."contacts/index.json";
  $query_string = 'keyword='. urlencode($contact_number).'&limit=1';

  $resp = json_decode( curl($ws_url.'?'.$query_string, $headers));

  $contact_id = "";
  if($resp && isset($resp->responseData)) {
    foreach ( $resp->responseData->data as $elem) {
      if(isset($elem->Contact->id)) {
        $contact_id  = $elem->Contact->id;
      }
    }
  }


  return $contact_id;
}

function _get_call_summary ($call_id) {
  $ci = & get_instance();
  $user_name = $ci->config->item('cloudtalk_api_key_id');
  $password = $ci->config->item('cloudtalk_api_key_secret');

  $ws_url = $ci->config->item('cloudtalk_ai_api_url')."ai/calls/$call_id/summary";

  $resp = json_decode( curl($ws_url, array(), array(),false, $user_name,  $password));


  $summary = $resp && isset($resp->summary) ? $resp->summary : "";
  //  $summary = trim($summary);
  if(!$summary) {
    loge ("_get_call_summary: response not set or summary is blank - $call_id ");
    //var_dump("_get_call_summary: response not set or summary is blank - $call_id ");
  }

  return   $summary;
}


function refresh_call_logs ($api_ts=0) {
  $ci = & get_instance();
  $ci->load->model('call_logs');
  $api_ts_latest = $api_ts > 0 ? $api_ts : $ci->call_logs->get_latest_api_ts();


  //$ymd_his_from= date("Y-m-d H:i:s", $api_ts_latest);
  //$ymd_his_to= date("Y-m-d H:i:s", time());

//iso format
  $api_ts_latest = $api_ts_latest - 1 *60 * 60; //1 hour back
  $ymd_his_from= date("c", $api_ts_latest);
  $ymd_his_to= date("c", time());


  $page_number =  1;
  $limit = 25;
  $resp = _fetch_call_logs($ymd_his_from, $ymd_his_to, $limit,  $page_number);


  $n_pages = $resp->responseData->pageCount;
  //var_dump($ymd_his_from . " = ". "  $ymd_his_to = ".$n_pages);

  $n_logs = _update_call_logs($resp);
  for ($page_number = 2; $page_number <= $n_pages; $page_number++) {
    $resp = _fetch_call_logs($ymd_his_from, $ymd_his_to, $limit, $page_number);
    $n_logs = $n_logs + _update_call_logs($resp);
  }

  update_callback_notes_with_call_summary();

  return $n_logs;
}

function refresh_call_log_by_id ($call_id) {
  $ci = & get_instance();
  try {
    $resp = _fetch_call_logs("", "", "",  1, $call_id);


    $force_refresh = true;
    _update_call_logs($resp, $force_refresh);
  }
  catch (Exception $e) {
  	loge($e->getMessage()) ;

  }


}

function get_summary_highlight_color($ts, $customer_id, $phone="") {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('notes');
  $ci->load->model('catalog_requests');

  if($phone) {
    if($ci->catalog_requests->count_by_phone_approx($phone) > 0) {
      return $ci->config->item('purple_color');
    }
  }




  $ts_from = $ts - 48*60*60;
  $open_order_count = $customer_id ? $ci->orders->count_open_customer_orders_from_ts($customer_id, $ts_from) : 0;
  if($open_order_count > 0) {
    return $ci->config->item('green_color');
  }




$callback_required = VALUE_YES;
$notes_count = $customer_id ? $ci->notes->count_records($callback_required, $customer_id) : 0;



if($notes_count <= 0) {
  return $ci->config->item('orange_color');
}


return $ci->config->item('blue_color');
}

function get_tags_highlight_color( $tags_arr_arg) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $tags_arr_arg = array_map('trim', $tags_arr_arg);



  $call_logs_highlight_tags_positive = array();
  $call_logs_highlight_tags_str_positive = $ci->settings->get_value(Settings::CALL_LOGS_HIGHLIGHT_TAGS_POSITIVE);
  if($call_logs_highlight_tags_str_positive) {
    $call_logs_highlight_tags_positive = @explode(",", $call_logs_highlight_tags_str_positive);
  }

  $call_logs_highlight_tags_negative = array();
  $call_logs_highlight_tags_str_negative = $ci->settings->get_value(Settings::CALL_LOGS_HIGHLIGHT_TAGS_NEGATIVE);
  if($call_logs_highlight_tags_str_negative) {
    $call_logs_highlight_tags_negative = @explode(",", $call_logs_highlight_tags_str_negative);
  }


$call_logs_highlight_tags_positive = array_map('trim', $call_logs_highlight_tags_positive);
$call_logs_highlight_tags_negative = array_map('trim', $call_logs_highlight_tags_negative);

$has_tag_positive = false;
$has_tag_negative = false;


foreach ($tags_arr_arg as $tag) {
  if(in_array($tag, $call_logs_highlight_tags_positive)) {
    $has_tag_positive = true;

  }

  if(in_array($tag, $call_logs_highlight_tags_negative)) {
    $has_tag_negative = true;

  }
}

if($has_tag_negative) {
  return $ci->config->item('red_color');
}

if($has_tag_positive) {

  return $ci->config->item('blue_color');
}

  return '';

}



function _fetch_call_logs($ymd_his_from, $ymd_his_to, $limit,  $page_number = 1, $call_id ="") {
  $ci = & get_instance();

  $user_name = $ci->config->item('cloudtalk_api_key_id');
  $password = $ci->config->item('cloudtalk_api_key_secret');

  $ws_url = $ci->config->item('cloudtalk_api_url')."calls/index.json";
  $query_string = "";
  if($call_id) {
    $query_string = "call_id=$call_id";
  }
  else {
    $query_string = "date_from=".urlencode($ymd_his_from)."&date_to=".urlencode($ymd_his_to)."&limit=$limit&page=$page_number";

  }


  $resp = json_decode( curl($ws_url.'?'.$query_string, array(), array(),false, $user_name,  $password));



  if(!$resp || !isset($resp->responseData)) {
    throw new Exception ("Error fetching call history: $query_string ");

  }

  //  var_dump($resp);
  //  exit();
  return $resp;


}
function _update_call_logs($resp, $force_refresh = false) {
  $ci = & get_instance();
  $ci->load->model('call_logs');
  $ci->load->model('users');
  $n_logs = 0;

  foreach ( $resp->responseData->data as $elem) {

    $values = array();
    if(!isset($elem->Cdr) || !isset($elem->Cdr->id)) {
      loge ("_update_call_logs: Invalid call log (CDR). ".print_r($elem, true));
      continue;
    }
    $values["id"]  = $elem->Cdr->id;

    if(!$force_refresh ) {
      if($ci->call_logs->get_is_id_exists($values["id"])) {
        loge ("_update_call_logs: Call log already exists. ID: ". $values["id"]);
        continue;
      }
    }
    if(isset($elem->Cdr->type)) {
      $values["type"] = $elem->Cdr->type;
    }


//IMP talking_time =  waiting_time + wrapup_time + (ended_at - started_at)
    $values["api_ts"]  = strtotime($elem->Cdr->started_at);
    $values["talking_time"]  = $elem->Cdr->talking_time;
    $values["waiting_time"]  = $elem->Cdr->waiting_time;
    $values["wrapup_time"]  = $elem->Cdr->wrapup_time;
    $values["contact_phone"] = $elem->Cdr->public_external;
    $values["contact_name"] = "";
    if(isset($elem->Contact->name)) {
      $values["contact_name"]  = $elem->Contact->name;
    }

    $customer_id = _get_customer_id(  $values["contact_phone"], $values["contact_name"]);
    if($customer_id) {
      $values['customer_id'] = $customer_id;
    }

    $agent_first_name = "";
    $agent_last_name = "";
    $agent_email = "";
    $agent_full_name = "";


    if(isset($elem->Agent->fullname)) {
      $agent_full_name  = $elem->Agent->fullname;
    }

    if(isset($elem->Agent->firstname)) {
      $agent_first_name  = $elem->Agent->firstname;
    }
    if(isset($elem->Agent->lastname)) {
      $agent_last_name  = $elem->Agent->lastname;
    }
    if(isset($elem->Agent->email)) {
      $agent_email  = $elem->Agent->email;
    }

    $values["user_id"] = get_crm_user_id($agent_first_name, $agent_last_name, $agent_email, Users::AGENT_ROLE);
    if(!$values["user_id"]) {
      loge ("_update_call_logs: Invalid agent details: $agent_first_name, $agent_last_name, $agent_email ");
      continue;
    }



    //if(isset($elem->Contact->contact_numbers) && count($elem->Contact->contact_numbers) > 0) {
    //  $contact_number  = $elem->Contact->contact_numbers[0];
    //}
    $tags = "";
    if(isset($elem->Tags)) {
      $values["tags"]  = @implode(", ", array_column($elem->Tags, "name"));
      $tags = $values["tags"];
    }

    $values["summary"]  = _get_call_summary($values["id"]);

    if(!$ci->call_logs->get_is_id_exists($values["id"])) {
      //NOTE: insert id not returned as we have supplied a custom id $values["id"]
      $ci->call_logs->create($values);
      logi("_update_call_logs: created call_log, ID = ".$values["id"]);
      if($customer_id) {
        $note_id =   _create_cloudtalk_note($values["api_ts"], $values["user_id"], $customer_id, $values["summary"], $agent_full_name, $tags);

        if($note_id) {
          $ci->call_logs->update($values["id"], array('note_id' => $note_id));
        }
      }

    }
    else {
      $note_id = $ci->call_logs->get_note_id($values["id"]);
      $ci->call_logs->update($values["id"], $values);
      if($note_id) {
        _update_cloudtalk_note($note_id, $values["summary"], $agent_full_name, $tags);
      }

    }




    $n_logs++;
  }
  return $n_logs;

}

function _update_cloudtalk_note($note_id, $summary, $agent_full_name, $tags) {
  $ci = & get_instance();
  $ci->load->model('notes');

  $note_text = _get_note_text( $summary, $agent_full_name, $tags);
  $ci->notes->update($note_id, array('text' => $note_text));
  logi( "_update_cloudtalk_note, note updated.  note ID:  $note_id : $note_text ");
}

function _create_cloudtalk_note($ts, $user_id, $customer_id, $summary, $agent_full_name, $tags) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('notes');



  $values = array();
  $values['created'] =   date('Y-m-d H:i:s', $ts);

  $values['callback_required'] =  VALUE_NO;
  $values['welcome_call'] = VALUE_NO;
  $values['lapsed_call'] =  VALUE_NO;
  $values['marketing_call'] = VALUE_NO;
  $values['cloudtalk_call'] = VALUE_YES;
  $values['note_type'] = 	Notes::TYPE_NONE;





  $values['customer_id'] = $customer_id;
  $values['user_id'] = $user_id;

  /*
  $values['text'] = $summary;
  if($agent_full_name) {
  $values['text'] .= " - $agent_full_name";
}
if($tags) {
$values['text'] .= "; $tags";
}
*/
$values['text'] = _get_note_text( $summary, $agent_full_name, $tags);



$note_id = $ci->notes->create($values);

logi( "_create_cloudtalk_note, note added.  note ID:  $note_id  ".print_r($values, true));
return $note_id;

}

function _get_note_text ($summary, $agent_full_name, $tags) {
  $text = $summary;
  if($agent_full_name) {
    $text .= " - $agent_full_name";
  }
  if($tags) {
    $text .= "; $tags";
  }
  return $text;
}


function _get_customer_id( $contact_number, $contact_name="") {
  $ci = & get_instance();
  $ci->load->model('customers');
  $customer_id = $ci->customers->get_customer_id_by_phone_approx($contact_number);
  if(!$customer_id && $contact_name) {
    $customer_id = $ci->customers->get_customer_id_by_name_approx($contact_name);
  }

  return $customer_id;

}
