<?php


/*
* Created on July 10, 2023
*
* www.bispark.com
*
*/

function refresh_customers ($id="", $api_ts=0) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $customer_ids = array();
  if($id) {
    $ret = fetch_customers('',  0, 1, $id, false);
    $customer_ids = array_merge($customer_ids, $ret->customer_ids) ;
    logi( "refresh_customers  ended: $id");

  }
  else {
    $api_ts_latest = $api_ts > 0 ? $api_ts : $ci->customers->get_latest_api_ts();

    $ymd_from= date("Y-m-d", $api_ts_latest);




    $items_per_page =  25;
    $ret = fetch_customers( $ymd_from, 0, $items_per_page, "", false);

    $customer_ids = array_merge($customer_ids, $ret->customer_ids) ;


    $n_pages = ceil($ret->total_items/$items_per_page);

    for($page = 1; $page < $n_pages; $page++) {
      $offset = $page*$items_per_page;
      $ret = fetch_customers($ymd_from,  $offset, $items_per_page, "", false);
      $customer_ids = array_merge($customer_ids, $ret->customer_ids) ;

    }
    logi( "refresh_customers  ended: $ymd_from $ret->total_items");


  }
  return $customer_ids;

}

function refresh_orders ($id="", $api_ts=0) {
  $ci = & get_instance();
  $ci->load->model('orders');
  $total_items = 0;
  if($id) {

    $total_items = fetch_orders('',  0, 1, $id, false);
    logi( "refresh_orders  ended: $id");
  }
  else {
    $api_ts_latest = $api_ts > 0 ? $api_ts : $ci->orders->get_latest_api_ts();
    $ymd_from= date("Y-m-d", $api_ts_latest);



    $items_per_page =  25;
    $total_items = fetch_orders($ymd_from,  0, $items_per_page, "", false);



    $n_pages = ceil($total_items/$items_per_page);


    for($page = 1; $page < $n_pages; $page++) {
      $offset = $page*$items_per_page;
      fetch_orders($ymd_from,  $offset, $items_per_page, "", false);
    }

    logi( "refresh_orders  ended: $ymd_from $total_items");

  }
  return $total_items;

}

function refresh_invoices ($id="", $api_ts=0) {
  $ci = & get_instance();
  $ci->load->model('invoices');
  $total_items = 0;
  if($id) {
    $total_items = fetch_invoices('',  0, 1,$id);
    logi( "refresh_invoices  ended: $id");
  }
  else {
    $api_ts_latest = $api_ts > 0 ? $api_ts : $ci->invoices->get_latest_api_ts();
    $ymd_from= date("Y-m-d", $api_ts_latest);


    $items_per_page =  25;
    $total_items = fetch_invoices($ymd_from,  0, $items_per_page);



    $n_pages = ceil($total_items/$items_per_page);


    for($page = 1; $page < $n_pages; $page++) {
      $offset = $page*$items_per_page;
      fetch_invoices($ymd_from,  $offset, $items_per_page);
    }

    logi( "refresh_invoices  ended: $ymd_from $total_items");
  }
  return $total_items;

}

function refresh_parts ($id="", $api_ts=0) {
  $ci = & get_instance();
  $ci->load->model('parts');
  $total_items = 0;

  if($id) {
    $total_items = fetch_parts('',  0, 1,$id);
    logi( "refresh_parts  ended: $id");
  }
  else {
    $api_ts_latest = $api_ts > 0 ? $api_ts : $ci->parts->get_latest_api_ts();
    $ymd_from= date("Y-m-d", $api_ts_latest);


    $items_per_page =  25;
    $total_items = fetch_parts($ymd_from,  0, $items_per_page);



    $n_pages = ceil($total_items/$items_per_page);


    for($page = 1; $page < $n_pages; $page++) {
      $offset = $page*$items_per_page;
      fetch_parts($ymd_from,  $offset, $items_per_page);
    }

    logi( "refresh_parts  ended: $ymd_from $total_items");
  }
  return $total_items;

}

function refresh_dates($customer_id="") {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->helper('mailchimp');

  logi( "refresh_dates  started.");
  $cols = array("id", "account_ts","account_review_ts", "next_contact_ts", "account_type", "email");
  //$criteria= 'next_contact_date = "" OR   next_contact_date = "0000-00-00 00:00:00"';
  $criteria = $customer_id? " id = '$customer_id' " : "";
  $customers = $ci->customers->list_records(0, '', '', '', "", "", "", $cols, $criteria);

  foreach ($customers as $customer) {

    $values = array();

    if($customer->account_review_ts <= 0) {
      $account_review_ts =   _get_account_review_ts($customer);
      if($account_review_ts > 0) {
        $values['account_review_ts'] = $account_review_ts;
      }
    }
    /*test if($customer->id == "1030") {
    $values['account_review_ts'] = time();
  }*/

  $contact_date_ts =   _get_next_contact_ts($customer);
  if($contact_date_ts > 0) {
    $values['next_contact_ts'] = $contact_date_ts;
  }
  if(!empty($values)) {

    $ci->customers->update($customer->id, $values);
    if(isset($values['account_review_ts'])) {

      try {
        $mc_resp = export_customer_to_mc($customer->id);
        if(!$mc_resp || !isset($mc_resp->status)) {
          logi("refresh_dates: invalid response from export_customer_to_mc");
        }
        else {
          update_unsubscription_status_from_mc_response($customer->email, $mc_resp);
        }



      }
      catch (Exception $e) {
        loge("Error in refresh_dates: ".$e->getMessage());
      }


    }

  }


}

logi( "refresh_dates  ended.");
}



function refresh_custom_fields() {
  $ci = & get_instance();
  $ci->load->model('settings');
  $ci->load->model('custom_fields');

  logi( "refresh_custom_fields  started.");

  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $ws_url = get_fixably_api_url()."custom-fields";
  $n_fields = 0;

  try {

    $resp = json_decode( curl($ws_url, $headers));

    if(!$resp || !isset($resp->users) || !$resp->users->fields) {
      throw new Exception ("refresh_custom_fields - Something failed, no results returned.");
    }


    foreach($resp->users->fields as $field) {
      /*if(in_array ($field->name, array("Mercedes Fleet", "Scania Fleet", "Volvo Fleet", "DAF Fleet", "MAN Fleet", "Iveco Fleet", "Renault Fleet"))) {
      $fleets[$field->name] = $field->multiValues;

    }*/
    //var_dump($field);
    //  continue;


    if(str_contains($field->canonicalName, Custom_fields :: FLEET_NAME_PREFIX) ||
    ($field->canonicalName == Custom_fields :: NAME_ACCOUNT_TYPE) ||
    ($field->canonicalName == Custom_fields :: NAME_CUSTOMER_TYPE) ||
    ($field->canonicalName == Custom_fields :: NAME_LEAD)
  ) {
    $ci->custom_fields->set_value($field->canonicalName,$field->name, serialize($field->multiValues) );
    $n_fields++;
  }

}

}
catch (Exception $e) {
  loge("Error in refresh_custom_fields: ".$e->getMessage());
}

logi( "refresh_custom_fields  ended, total $n_fields fields refreshed.");

return $n_fields;


}




function fetch_customers( $from_ymd,  $offset, $limit, $id="", $debug = false) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('settings');
  $ci->load->model('users');
  $ci->load->helper('mailchimp');
  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];
  $ws_url = "";
  $resp = new stdClass();
  if($id) {
    $ws_url = get_fixably_api_url()."customers/".$id."?expand=customFields";
    $o = json_decode( curl($ws_url, $headers));
    $resp->items = isset($o->id) ? array($o) : array();
    $resp->totalItems = count($resp->items);

  }
  else {
    $col = "updatedAt";
    $to_ymd = date('Y-m-d', time()+24*60*60);
    $q = "q=$col:[$from_ymd,$to_ymd]";
    $ws_url = get_fixably_api_url()."customers?offset=".$offset."&limit=".$limit."&expand=items&".$q;
    $resp = json_decode( curl($ws_url, $headers));
  }




  if(!$resp) {
    throw new Exception ("Something failed, no results returned.");
  }
  if(isset($resp->status) && isset($resp->message)) {
    throw new Exception ("Error, ".$resp->message);
  }

  if($debug) {
    var_dump($resp);
    exit();
  }


  $customer_ids = array();

  foreach ($resp->items as $item) {

    $values = array();
    $values["id"] = $item->id;
    if(!$item->firstName && !$item->company ) {
      logi("Fixably - no customer first name, company ".print_r($item, true));
      continue;
    }
    $values["first_name"] = $item->firstName;
    $values["last_name"] = $item->lastName;
    $values["email"] = $item->email;
    $values["company"] = $item->company;
    $values["phone"] = $item->phone;


    if (isset($item->billingAddress)) {
      $values["billing_address1"] = isset($item->billingAddress->address1)? $item->billingAddress->address1: "";
      $values["billing_address2"] = isset($item->billingAddress->address2)? $item->billingAddress->address2: "";
      $values["billing_zip"] = isset($item->billingAddress->zip)? $item->billingAddress->zip: "";
      $values["billing_city"] = isset($item->billingAddress->city)? $item->billingAddress->city: "";
      $values["billing_state"] = isset($item->billingAddress->state)? $item->billingAddress->state: "";
      $values["billing_country"] = isset($item->billingAddress->country)? $item->billingAddress->country: "";
    }
    if (isset($item->shippingAddress)) {
      $values["shipping_address1"] = isset($item->shippingAddress->address1)? $item->shippingAddress->address1: "";
      $values["shipping_address2"] = isset($item->shippingAddress->address2)? $item->shippingAddress->address2: "";
      $values["shipping_zip"] = isset($item->shippingAddress->zip)? $item->shippingAddress->zip: "";
      $values["shipping_city"] = isset($item->shippingAddress->city)? $item->shippingAddress->city: "";
      $values["shipping_state"] = isset($item->shippingAddress->state)? $item->shippingAddress->state: "";
      $values["shipping_country"] = isset($item->shippingAddress->country)? $item->shippingAddress->country: "";
    }

    $values["account_ts"] = strtotime($item->createdAt);
    $values["api_ts"] = strtotime($item->updatedAt);

    if(isset($item->customFields)) {

      if(isset($item->customFields->{"welcome-box-sent"})) {
        $values["welcome_box_sent"] = $item->customFields->{"welcome-box-sent"} ? VALUE_YES : VALUE_NO;
      }
      if(isset($item->customFields->{"welcome-pack-sent"})) {
        $values["welcome_pack_sent"] = $item->customFields->{"welcome-pack-sent"} ? VALUE_YES : VALUE_NO;
      }


      if(isset($item->customFields->{"customer-type"})) {
        $arr = $item->customFields->{"customer-type"};
        $values["customer_type"] = !empty($arr)  ? $arr[0] : "";
      }



      if(isset($item->customFields->lead)) {

        $arr = $item->customFields->lead;
        if(empty($arr)) {
          $values["lead"] = "";
        }
        else {
          $values["lead"] = is_array($arr) && !empty($arr)  ? @implode(", ", $arr) : $arr;
          $values["lead"] = str_replace(array("[", "]", '"'), '', $values["lead"]);
        }
        // $values["lead"] = !empty($arr)  ? $arr[0] : "";

      }
      //



      if(isset($item->customFields->{"internal-a-c-type"})) {
        $arr = $item->customFields->{"internal-a-c-type"};
        $values["account_type"] = !empty($arr)  ? $arr[0] : "";
      }

      if(isset($item->customFields->{"mercedes-fleet"})) {
        $arr = $item->customFields->{"mercedes-fleet"};
        //$values["mercedes"] = is_array($arr) && !empty($arr)  ? @implode(", ", $arr) : $arr;
        $values["mercedes"] = _get_custom_fleet_values($arr);



      }
      if(isset($item->customFields->{"volvo-fleet"})) {
        $arr = $item->customFields->{"volvo-fleet"};

        //$values["volvo"] = is_array($arr) && !empty($arr)  ? @implode(", ", $arr) : $arr;
        $values["volvo"] = _get_custom_fleet_values($arr);
      }
      if(isset($item->customFields->{"daf-fleet"})) {
        $arr = $item->customFields->{"daf-fleet"};

        //$values["daf"] = is_array($arr) && !empty($arr)  ? @implode(", ", $arr) : $arr;
        $values["daf"] = _get_custom_fleet_values($arr);
      }
      if(isset($item->customFields->{"man-fleet"})) {
        $arr = $item->customFields->{"man-fleet"};
        //  $values["man"] = is_array($arr) && !empty($arr)  ? @implode(", ", $arr) : $arr;
        $values["man"] = _get_custom_fleet_values($arr);
      }
      if(isset($item->customFields->{"iveco-fleet"})) {
        $arr = $item->customFields->{"iveco-fleet"};
        //$values["iveco"] = is_array($arr) && !empty($arr)  ? @implode(", ", $arr) : $arr;
        $values["iveco"] = _get_custom_fleet_values($arr);

      }
      if(isset($item->customFields->{"renault-fleet"})) {
        $arr = $item->customFields->{"renault-fleet"};
        //$values["renault"] = is_array($arr) && !empty($arr)  ? @implode(", ", $arr) : $arr;
        $values["renault"] = _get_custom_fleet_values($arr);


      }
      if(isset($item->customFields->{"scania-fleet"})) {
        $arr = $item->customFields->{"scania-fleet"};
        //$values["scania"] = is_array($arr) && !empty($arr)  ?@implode(", ", $arr) : $arr;
        $values["scania"] = _get_custom_fleet_values($arr);
      }

      if(isset($item->customFields->{"job-title"})) {
        $values["job_title"] = $item->customFields->{"job-title"};

      }

      if(isset($item->customFields->{"created-by"})) {
        $created_by_name = $item->customFields->{"created-by"};
        if($created_by_name) {
          $values["created_user_id"] = get_crm_user_id($created_by_name,"","", Users :: AGENT_ROLE);
        }

      }
    }
    //$customer = $ci->customers->get_by_pk($values["id"]);
    $is_customer_id_exists = $ci->customers->get_is_id_exists($values["id"]);
    $customer_id = false;
    if (!$is_customer_id_exists) {
      //here it does not return id
      //$customer_id = $ci->customers->create($values);
      $ci->customers->create($values);
      $customer_id = $values["id"];
      $customer_ids[] = $customer_id;
    }
    else {
      $customer_id = $values["id"];
      $ci->customers->update($customer_id, $values);
      $customer_ids[] = $customer_id;

    }
    if($customer_id) {
      try {
        $mc_resp = export_customer_to_mc($customer_id);
        if(!$mc_resp || !isset($mc_resp->status)) {
          logi("fetch_customers: invalid response from export_customer_to_mc");
        }
        else {
          update_unsubscription_status_from_mc_response($values["email"], $mc_resp);
        }

      }
      catch (Exception $e) {
        loge("Error in fetch_customers: ".$e->getMessage());
      }
    }
  }
  $ret_o = new StdClass;
  $ret_o->customer_ids = $customer_ids;
  $ret_o->total_items = intval($resp->totalItems);
  return $ret_o;
}

function fetch_orders( $from_ymd,  $offset, $limit, $id="", $debug=false) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('orders');
  $ci->load->model('items');
  $ci->load->model('fixably_notes');
  $ci->load->model('settings');
  $ci->load->model('inprogress_time_slots');
  $ci->load->model('users');
  $ci->load->helper('reg_data');
  $ci->load->helper('engineering');
  $ci->load->helper('workflow');
  $ci->load->helper('fleet_addition');





  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];

  $ws_url = "";
  $resp = new stdClass();
  if($id) {
    $ws_url = get_fixably_api_url()."orders/".$id.'?expand=status,orderedBy,lines(items(product)),shipments,queue,items(notes(createdBy)),handledBy';

    $o = json_decode( curl($ws_url, $headers));
    $resp->items = isset($o->id) ? array($o) : array();
    $resp->totalItems = count($resp->items);
  }
  else {
    $to_ymd = date('Y-m-d', time()+24*60*60);
    $q =  "q=updatedAt:[$from_ymd,$to_ymd]";


    //  $expand = "expand=items(customer),items(shipments))";
    $expand = "expand=items(status),items(orderedBy),items(lines(items(product))),items(shipments),items(queue),items(notes(createdBy)),items(handledBy)";
    $ws_url = get_fixably_api_url()."orders?offset=".$offset."&limit=".$limit."&$expand&".$q;
    $resp = json_decode( curl($ws_url, $headers));


  }

  if($debug) {
    var_dump($resp);
    exit();
  }


  if(!$resp) {
    throw new Exception ("Fixably fetch_orders: Something failed, no results returned. ".$ws_url);
  }
  if(isset($resp->status) && isset($resp->message)) {
    throw new Exception ("Fixably fetch_orders: Error, $ws_url ".$resp->message);
  }


  foreach ($resp->items as $resp_item) {
    /*if($resp_item->id != 20000076) {
    continue;
  }
  var_dump($resp_item);
  exit();*/
  if (!isset($resp_item->customer) || !isset($resp_item->customer->href) || !$resp_item->customer->href) {
    logi("Fixably - no customer details in the response.");
    continue;
  }



  $is_job_completed = false;
  $current_status_name = "";
  $current_time = time();
  $engineer_inprogress = false;
  $engineer2_inprogress = false;

  $values = array();
  $values["id"] = $resp_item->id;
  /*if($values['id'] == '20000008') {
  var_dump($resp_item);
  exit();
}*/


if ($resp_item->orderedBy &&  isset($resp_item->orderedBy->firstName)) {
  $ordered_by_first_name =  $resp_item->orderedBy->firstName;
  $ordered_by_last_name = isset($resp_item->orderedBy->lastName) ? $resp_item->orderedBy->lastName : '';
  $ordered_by_email = isset($resp_item->orderedBy->email) ? $resp_item->orderedBy->email : '';

  $ordered_by_user_id = $ci->users->get_id_by_first_name_last_name_email($ordered_by_first_name, $ordered_by_last_name, $ordered_by_email);

  if($ordered_by_user_id) {
    $values["ordered_by_user_id"] = $ordered_by_user_id;
  }


}

/*
if ($resp_item->handledBy &&  isset($resp_item->handledBy->firstName)) {
  $handler_first_name =  $resp_item->handledBy->firstName;
  $handler_last_name = isset($resp_item->handledBy->lastName) ? $resp_item->handledBy->lastName : '';
  $handler_email = isset($resp_item->handledBy->email) ? $resp_item->handledBy->email : '';
  $values["engineer_id"] = get_crm_user_id($handler_first_name, $handler_last_name, $handler_email, Users :: ENGINEER_ROLE);

}
else {
  $values["engineer_id"] = 0;
}
*/

if(isset($resp_item->customFields->{"1st-technician"}) && $resp_item->customFields->{"1st-technician"}) {
  $engineer_name = $resp_item->customFields->{"1st-technician"};

  if($engineer_name) {
    if(strtolower($engineer_name) == 'none') {
      $values["engineer_id"] = 0;
    }
    else {
      $arr = @explode(' ', $engineer_name);
      $engineer_first_name = count($arr) >= 1 ? $arr[0] : '';
      $engineer_last_name = count($arr) >= 2 ? $arr[1] : '';

      if($engineer_first_name) {
        $values["engineer_id"] = get_crm_user_id($engineer_first_name, $engineer_last_name, '', Users :: ENGINEER_ROLE);

      }
    }
  }
}
else { //technician name not set
  $values["engineer_id"] = 0;
}




//$values["customer_id"] = $resp_item->customer->id;
$values["customer_id"] = str_replace(get_fixably_api_url()."customers/", "", $resp_item->customer->href);


if(isset($resp_item->queue) && $resp_item->queue->name) {
  $values["queue_name"] = $resp_item->queue->name;
}


if(isset($resp_item->status) && $resp_item->status->id) {
  $values["status_name"] = $resp_item->status->name;
  $current_status_name = $values["status_name"];

  $values["status_id"] = $resp_item->status->id;
}
$values["is_closed"] = $resp_item->isClosed == true ? VALUE_YES:  VALUE_NO;
$values["is_draft"] =  $resp_item->isDraft == true ?  VALUE_YES:  VALUE_NO;
$values["is_inside"] =  $resp_item->isInside == true ?  VALUE_YES:  VALUE_NO;
if($resp_item->isInside == true) {
  $values["inside_ts"] = time() - $resp_item->currentInsideTime;
}
$values["order_ts"] = strtotime($resp_item->createdAt);
$values["api_ts"] = strtotime($resp_item->updatedAt);
$values["total_price0"] = $resp_item->total0;
$values["total_price"] = $resp_item->total;

$values["internal_reference"] = isset($resp_item->internalReference) ? $resp_item->internalReference : '';
$values["customer_reference"] = isset($resp_item->reference) ? $resp_item->reference : '';


//$values["make"] = $resp_item->isClosed == true ? VALUE_YES:  VALUE_NO;
$chassis_number = "";
$reg_number = "";

//var_dump($resp_item->customFields);
//exit();

if(isset($resp_item->customFields)) {


  if(isset($resp_item->customFields->{"service-type"})) {
    $arr = $resp_item->customFields->{"service-type"};
    $values["service_type"] = !empty($arr)  ? $arr[0] : "";
  }

  if(isset($resp_item->customFields->{"warranty-ref-1"})) {
    $values["warranty_reference_1"] = $resp_item->customFields->{"warranty-ref-1"};
  }
  if(isset($resp_item->customFields->{"warranty-ref-2"})) {
    $values["warranty_reference_2"] = $resp_item->customFields->{"warranty-ref-2"};
  }
  if(isset($resp_item->customFields->{"engineer-completed"})) {
    $is_job_completed = false;
    if($resp_item->customFields->{"engineer-completed"} == true) {
      $is_job_completed = true;
    }

  }

  if(isset($resp_item->customFields->{"2nd-technician"})) {
    $engineer2_name = $resp_item->customFields->{"2nd-technician"};
    if($engineer2_name) {
      if(strtolower($engineer2_name) == 'none') {
        $values["engineer2_id"] = 0;
      }
      else {
        $arr = @explode(' ', $engineer2_name);
        $engineer2_first_name = count($arr) >= 1 ? $arr[0] : '';
        $engineer2_last_name = count($arr) >= 2 ? $arr[1] : '';

        if($engineer2_first_name) {
          $values["engineer2_id"] = get_crm_user_id($engineer2_first_name, $engineer2_last_name, '', Users :: ENGINEER_ROLE);

        }
      }


    }

  }

  if(isset($resp_item->customFields->{"1st-technician-paused"}) ) {
    if($resp_item->customFields->{"1st-technician-paused"} == true || (isset($values["engineer_id"]) && $values["engineer_id"] <= 0)) {
      $engineer_inprogress = false;
      $values['engineer_inprogress'] = VALUE_NO;
    }
    else if(isset($values["engineer_id"]) && $values["engineer_id"] > 0){
      $engineer_inprogress = true;
      $values['engineer_inprogress'] = VALUE_YES;
    }

  }

  if(isset($resp_item->customFields->{"2nd-technician-paused"}) ) {
    if($resp_item->customFields->{"2nd-technician-paused"} == true || (isset($values["engineer2_id"]) && $values["engineer2_id"] <= 0)) {
      $engineer2_inprogress = false;
      $values['engineer2_inprogress'] = VALUE_NO;
    }
    else if(isset($values["engineer2_id"]) && $values["engineer2_id"] > 0) {
      $engineer2_inprogress = true;
      $values['engineer2_inprogress'] = VALUE_YES;
    }

  }




  if(isset($resp_item->customFields->{"chassis-no"})) {
    $values["chassis_number"] = $resp_item->customFields->{"chassis-no"};
    $chassis_number = $values["chassis_number"];
  }
  if(isset($resp_item->customFields->{"reg-no"})) {
    $values["reg_number"] = $resp_item->customFields->{"reg-no"};
    $reg_number = $values["reg_number"] ;

  }
  if(isset($resp_item->customFields->{"model"})) {
    $values["model"] = $resp_item->customFields->{"model"};
  }
  if(isset($resp_item->customFields->{"make"})) {
    $values["make"] = $resp_item->customFields->{"make"};
  }
  //if(isset($resp_item->customFields->{"year"})) {
  //  $values["year"] = $resp_item->customFields->{"year"};
  //  }

}

if( $reg_number) {
  logi("Fixably - chassis and reg numbers: $chassis_number, $reg_number ");
  //update_chassis_reg_numbers($chassis_number, $reg_number);
  $reg_number = preg_replace('/\s+/', '', $reg_number);
  $arr = @explode('/', $reg_number);
  if(count($arr) >= 1 && $arr[0]) {
    update_reg_number($arr[0]);
    $values["reg_number"] = $arr[0];
  }
  else {
    loge("Fixably - discarding reg number  $reg_number ");
  }


}




$order = $ci->orders->get_by_pk($values["id"], array('id', 'is_closed', 'job_assigned_ts', 'job_assigned2_ts', 'job_completion_ts', 'engineer_id', 'engineer2_id'));
$is_order_just_closed = false;

if (is_null($order)) {
  $has_customer= $ci->customers->get_is_id_exists($values["customer_id"]);
  if(!$has_customer) {

    refresh_customers($values["customer_id"]);
    $has_customer= $ci->customers->get_is_id_exists($values["customer_id"]);
    if(!$has_customer) {
      logi("********************************");
      logi("Fixably - unable to create order : ".$values["id"]);
      logi("Fixably - no such customer exists: ".$values["customer_id"]);
      //loge(print_r($resp_item, true));
      logi("================================");
      continue;
    }

  }


  if (engineering_get_is_inprogress_status($current_status_name)) {
    if(isset($values["engineer_id"]) && $values["engineer_id"] > 0 && $engineer_inprogress) {
      $values['job_assigned_ts'] = $current_time;
      _fixably_start_inprogress_engineer12_job($values["id"], $values["engineer_id"],  $current_time);
      logi("Fixably - job assigned (1)  ts - ".$values['job_assigned_ts']);

    }


    if(isset($values["engineer2_id"]) && $values["engineer2_id"] > 0 &&  $engineer2_inprogress) {
      $values['job_assigned2_ts'] = $current_time;
      _fixably_start_inprogress_engineer12_job($values["id"], $values["engineer2_id"],  $current_time);
      logi("Fixably - job assigned (2)  ts - ".$values['job_assigned2_ts']);
    }
  }





  if( $is_job_completed  ) {
    $values['job_completion_ts'] = $current_time;
    _fixably_end_inprogress_engineer12_job($values["id"], "", $current_time);
    logi("Fixably - job completed: ts - ". $values['job_completion_ts']);
  }
  $ci->orders->create($values);
}
else {
  //order just closed
  if($values['is_closed'] == VALUE_YES && $order->is_closed == VALUE_NO) {
    $values['closed_ts'] =  $values["api_ts"];
    $is_order_just_closed = true;


    //for welcome stage final to list records
    if($values["customer_id"]) {
      unset_customer_feedback_skip_till_next_order($values["customer_id"]);
    }
    logi("Fixably - order closed: ".$values['closed_ts']);
  }



  if( $order->job_assigned_ts <= 0  && engineering_get_is_inprogress_status($current_status_name)  &&  $engineer_inprogress) {
    $values['job_assigned_ts'] = $current_time;
    //IMP $values["engineer2_id"] always is set when engineer_inprogress
    _fixably_start_inprogress_engineer12_job($order->id, $values["engineer_id"],  $current_time);
    logi("Fixably - job assigned (1): ts - ".$values['job_assigned_ts']);
  }

  if( $order->job_assigned2_ts <= 0  && $order->engineer2_id > 0 && engineering_get_is_inprogress_status($current_status_name) && $engineer2_inprogress  ) {
    $values['job_assigned2_ts'] = $current_time;
    _fixably_start_inprogress_engineer12_job($order->id, $order->engineer2_id,  $current_time);
    logi("Fixably - job assigned (2): ts - ".$values['job_assigned2_ts']);
  }
  //if job completion status is not yet recorded
  if($order->job_completion_ts <= 0  && $is_job_completed ) {
    $values["job_completion_ts"] =  $current_time;
    _fixably_end_inprogress_engineer12_job($order->id, "", $current_time);
    logi("Fixably - job completed: ts - ".$values["job_completion_ts"]);
  }

 if(isset($values['engineer_id']) && $values['engineer_id'] > 0) {
   if($engineer_inprogress) {
    _fixably_start_inprogress_engineer12_job($order->id, $values['engineer_id'],  $current_time);
   }
   else { //paused
      _fixably_end_inprogress_engineer12_job($order->id,  $values['engineer_id'], $current_time);
   }

 }

 if(isset($values['engineer2_id']) && $values['engineer2_id'] > 0) {
   if($engineer2_inprogress) {
    _fixably_start_inprogress_engineer12_job($order->id, $values['engineer2_id'],  $current_time);
   }
   else { //paused
      _fixably_end_inprogress_engineer12_job($order->id, $values['engineer2_id'], $current_time);
   }

 }


  $ci->orders->update($order->id, $values);


  if (engineering_get_is_inprogress_status($current_status_name)) {
    $o = $ci->inprogress_time_slots->get_inprogress_record($order->id);
    if(is_null($o)) {
      $ci->inprogress_time_slots->create(array('order_id' => $order->id, 'start_ts'=>$current_time, 'end_ts' => 0));
    }

  }
  else {  //ended aka no-in-progress, end_inprogress_engineer12 is already taken care above
    $o = $ci->inprogress_time_slots->get_inprogress_record($order->id);
    if(!is_null($o)) {
      $ci->inprogress_time_slots->update($o->id, array('end_ts' => $current_time));
    }
  }

  //job is marked as complete
  if(isset($values["job_completion_ts"]) && $values["job_completion_ts"] > 0) {
    $o = $ci->inprogress_time_slots->get_inprogress_record($order->id);
    if(!is_null($o)) {
      $ci->inprogress_time_slots->update($o->id, array('end_ts' =>$values["job_completion_ts"]));
    }

    _fixably_end_inprogress_engineer12_job($order->id, "", $values["job_completion_ts"]);

  }

}

$order_id = $values["id"];
$order_status_id = isset($values["status_id"]) ? $values["status_id"] : null;
if($is_order_just_closed) {
  workflow_update_product_skills ($order_id);
}

if(isset($resp_item->shipments) && $resp_item->shipments  && isset($resp_item->shipments->items)) {
  foreach ($resp_item->shipments->items as $shipment_item) {

    _update_shipment($order_id, $shipment_item, $order_status_id);
  }
}


$latest_fixably_note_ts = 0;
if(isset($resp_item->notes) && isset($resp_item->notes->items) && count($resp_item->notes->items) > 0) {
  $latest_fixably_note_ts = _update_fixably_notes ($order_id, $resp_item->notes->items);
  $ci->orders->update($order_id, array('latest_fixably_note_ts' => $latest_fixably_note_ts));
}

//var_dump($resp_item->lines);
//exit();

if(!isset($resp_item->lines) || !$resp_item->lines  || !isset($resp_item->lines->items)) {
  logi("Fixably fetch_orders - no line items in the response. ". $order_id);
  continue;
}

foreach ($resp_item->lines->items as $line_item) {
  $arr = array();
  $arr["id"] = $line_item->id;
  $arr["order_id"] = $order_id;
  $arr["quantity"] = $line_item->quantity;
  $arr["total_price0"] = $line_item->total0;
  $arr["total_price"] = $line_item->total;



  if(isset($line_item->product)) {

    $arr["code"] = $line_item->product->code;
    $arr["part_number"] = $line_item->product->partNumber;
    if(strlen($arr["part_number"]) > 32) {
      $arr["part_number"] = substr($arr["part_number"], 0, 32);
    }
    $arr["name"] = $line_item->product->name;
    $arr["category"] = $line_item->product->categoryString;
    $arr["manufacturer"] = $line_item->product->manufacturer;
    $arr["product_created_ts"] = strtotime($line_item->product->createdAt) ;

    $product_data = array();
    $product_data['name'] = $arr["name"];
    $product_data['product_created_ts'] = $arr["product_created_ts"];



    if(isset($line_item->product->customFields) && $line_item->product->customFields) {
      if(isset($line_item->product->customFields->{"vehicle-type"})) {
        $arr["vehicle_type"] = $line_item->product->customFields->{"vehicle-type"};
        $product_data['vehicle_type'] = $arr["vehicle_type"];
      }
      if(isset($line_item->product->customFields->{"product-term"})) {
        $arr["product_term"] = $line_item->product->customFields->{"product-term"};
        $product_data['product_term'] = $arr["product_term"];
      }


    }

    $ci->items->update_by_part_number($arr["part_number"], $product_data);

  }



  $item = $ci->items->get_by_pk($arr["id"]);
  if (is_null($item)) {
    $ci->items->create($arr);
    fleet_addition_register_by_line_item($arr["id"]);

  }
  else {
    $ci->items->update($item->id, $arr);
  }



  update_parts_summary($arr["part_number"]);
}


}
return intval($resp->totalItems);
}

function fetch_invoices( $from_ymd,  $offset, $limit, $id="") {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('invoices');
  $ci->load->model('settings');


  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];

  $ws_url = "";
  $resp = new stdClass();
  if($id) {
    $ws_url = get_fixably_api_url()."invoices/".$id;
    $o = json_decode( curl($ws_url, $headers));
    $resp->items = isset($o->id) ? array($o) : array();
    $resp->totalItems = count($resp->items);
  }
  else {
    $expand = "expand=items"; //"expand=items(order)";


    $to_ymd = date('Y-m-d', time()+24*60*60);
    $q =  "q=created:[$from_ymd,$to_ymd]";

    $ws_url = get_fixably_api_url()."invoices?offset=".$offset."&limit=".$limit."&$expand&".$q;
    $resp = json_decode( curl($ws_url, $headers));

  }

  if(!$resp) {
    throw new Exception ("Something failed, no results returned.");
  }
  if(isset($resp->status) && isset($resp->message)) {
    throw new Exception ("Error, ".$resp->message);
  }


  foreach ($resp->items as $resp_item) {

    if (!isset($resp_item->order) || !isset($resp_item->order->href) || !$resp_item->order->href) {
      logi("Fixably - no order details in the response.");
      continue;
    }


    $values = array();
    $values["id"] = $resp_item->id;
    $values["api_ts"] = strtotime($resp_item->created);
    $values["paid_ts"] = $resp_item->paidDate? strtotime($resp_item->paidDate) : 0;

    $values["total_price"] = $resp_item->total;
    $values["total_price0"] = $resp_item->total0;

    $values["total_paid"] = $resp_item->totalPaid;
    $values["total_paid0"] = $resp_item->totalPaid0;

    $values["total_outstanding"] = $resp_item->totalOutstanding;
    $values["total_outstanding0"] = $resp_item->totalOutstanding0;



    $values["order_id"] = str_replace(get_fixably_api_url()."orders/", "", $resp_item->order->href);
    if(!$values["order_id"]) {
      logi("Fixably - no order details in the response.");
      continue;
    }




    $invoice = $ci->invoices->get_by_pk($values["id"]);


    if (is_null($invoice)) {
      $has_order= $ci->orders->get_is_id_exists($values["order_id"]);
      if(!$has_order) {
        refresh_orders($values["order_id"]);
        $has_order= $ci->orders->get_is_id_exists($values["order_id"]);
        if(!$has_order) {
          loge("Fixably - unable to create invoices : ".$values["id"]);
          loge("Fixably - no such order exists: ".$values["order_id"]);
          continue;
        }
      }
      $ci->invoices->create($values);
    }
    else {
      $ci->invoices->update($invoice->id, $values);
    }


  }
  return intval($resp->totalItems);
}




function fetch_parts( $from_ymd,  $offset, $limit, $id="") {
  $ci = & get_instance();
  $ci->load->model('parts');
  $ci->load->model('settings');


  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];

  $ws_url = "";
  $resp = new stdClass();
  if($id) {
    $ws_url = get_fixably_api_url()."products/".$id;
    $o = json_decode( curl($ws_url, $headers));
    $resp->items = isset($o->id) ? array($o) : array();
    $resp->totalItems = count($resp->items);
  }
  else {

    $expand = "expand=items";
    $to_ymd = date('Y-m-d', time()+24*60*60);
    $q =  "q=createdAt:[$from_ymd,$to_ymd]";

    $ws_url = get_fixably_api_url()."products?offset=".$offset."&limit=".$limit."&$expand&".$q;
    $resp = json_decode( curl($ws_url, $headers));

  }


  if(!$resp) {
    throw new Exception ("fetch_parts - Something failed, no results returned.");
  }
  if(isset($resp->status) && isset($resp->message)) {
    throw new Exception ("fetch_parts - Error, ".$resp->message);
  }


  foreach ($resp->items as $resp_item) {
    if (!isset($resp_item->partNumber) || !$resp_item->partNumber) {
      logi("Fixably -fetch_parts no part number in the response.");
      continue;
    }




    $values = array();
    $values["id"] = $resp_item->id;
    $values["api_ts"] = strtotime($resp_item->updatedAt);
    //there some parts having descriptions as part number
    $values["part_number"] = substr($resp_item->partNumber, 0, 32);
    $values["code"] = $resp_item->code ? $resp_item->code : '';
    $values["name"] = $resp_item->name ? $resp_item->name : '';

    $values["category"] = $resp_item->categoryString ? $resp_item->categoryString : '';
    $values["manufacturer"] = $resp_item->manufacturer ? $resp_item->manufacturer : '';
    $values["product_created_ts"] = strtotime($resp_item->createdAt) ;




    $values["master_part_number"] = "";
    if(isset($resp_item->customFields->{"master-part"})) {
      $values["master_part_number"] =  $resp_item->customFields->{"master-part"};
    }
    if(isset($resp_item->customFields->{"vehicle-type"})) {
      $values["vehicle_type"] =  $resp_item->customFields->{"vehicle-type"};
    }


    if(isset($resp_item->customFields->{"product-term"})) {
      $values["product_term"] = $resp_item->customFields->{"product-term"};
    }


    $part = $ci->parts->get_by_pk($values["id"]);
    //$part = $ci->parts->get_by_part_number($values["part_number"]);



    if (is_null($part)) {

      $ci->parts->create($values);
    }
    else {
      $ci->parts->update($part->id, $values);
    }


  }
  return intval($resp->totalItems);
}

function _fixbaly_get_upload_file_end_point($file_name) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $is_put_method = false;
  $is_patch_method = false;
  $user_name = ""; $password = "";
  $ws_url = get_fixably_api_url()."files/upload"; //create, POST
  $values = array('filename' => $file_name);


  $post_arr = json_encode($values);

  $resp = json_decode( curl($ws_url, $headers, $post_arr, $is_put_method, $user_name, $password, $is_patch_method));



  if(!$resp) {
    $msg = "Something failed while uploading file: $file_name: no results returned.";
    loge("_fixbaly_get_upload_file_end_point - $msg");
    throw new Exception ($msg);
  }
  if(!isset($resp->key) || !isset($resp->url)) {
    $error_message = isset($resp->message) ? $resp->message : '';
    $msg = "_fixbaly_get_upload_file_end_point: no URL or KEY: $error_message";
    loge($msg. " - ".print_r($post_arr, true));
    throw new Exception ($msg);
  }
  return $resp;
}

function _fixably_upload_file_to_end_point($aws_url, $file_path) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $mime_type = mime_content_type($file_path);

  $headers = ["Content-Type: $mime_type", 'Content-Length:'.filesize($file_path)];

  $resp = json_decode(curl_put_file($aws_url, $headers, $file_path));

  /*
  var_dump($resp);
  exit();

  if(!$resp) {
  $msg = "Something failed while uploading file: $file_path: no results returned.";
  loge("_fixably_upload_file_to_end_point - $msg");
  throw new Exception ($msg);
}
if(!isset($resp->key) || !isset($resp->url)) {
$error_message = isset($resp->message) ? $resp->message : '';
$msg = "fixbaly_upload_file: no URL or KEY: $error_message";
loge($msg. " - ".print_r($post_arr, true));
throw new Exception ($msg);
}
return $resp->key; */

}

function fixably_attach_order_file($order_id, $file_path, $is_public = true) {

  $ci = & get_instance();
  $ci->load->model('settings');

  $file_name = basename($file_path);
  $resp = _fixbaly_get_upload_file_end_point($file_name);
  _fixably_upload_file_to_end_point($resp->url, $file_path);


  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $is_put_method = false;
  $is_patch_method = false;
  $user_name = ""; $password = "";
  $ws_url = get_fixably_api_url()."orders/$order_id/files/attach";

  $public = $is_public;
  $values = array('key' => $resp->key, 'public' => $public);


  $post_arr = json_encode($values);

  $resp = json_decode( curl($ws_url, $headers, $post_arr, $is_put_method, $user_name, $password, $is_patch_method));

  if(!$resp) {
    $msg = "Something failed while attaching a file ~ $order_id: no results returned.";
    loge("fixably_attach_order_file - $msg");
    throw new Exception ($msg);
  }
  if(!isset($resp->totalItems) || $resp->totalItems <= 0) {
    $msg = "Something failed while attaching a file ~ $order_id: no files attached.";
    loge("fixably_attach_order_file - $msg");
    throw new Exception ($msg);
  }
  return true;

}

function fetch_order_file($order_id,  $file_name, $debug = false) {
  $ci = & get_instance();
  $ci->load->model('settings');


  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];

  $expand = "expand=items";

  $q = "";
  if($file_name) {
    //this does not work
    //  $q = "&items.name:$file_name";
  }


  $ws_url = get_fixably_api_url()."orders/$order_id/files?expand=items".$q ;
  $resp = json_decode( curl($ws_url, $headers));

  if( $debug) {
    var_dump($resp);
    exit();
  }


  if(!$resp) {
    throw new Exception ("fetch_order_file - Something failed, no results returned.");
  }
  if(isset($resp->status) && isset($resp->message)) {
    throw new Exception ("fetch_order_file - Error, ".$resp->message);
  }
  usort($resp->items, function($a, $b) {
    return strtotime($b->createdAt) - strtotime($a->createdAt);
  });

  foreach ($resp->items as $resp_item) {
    if (!isset($resp_item->url) || !$resp_item->url) {
      logi("Fixably -fetch_order_file no file URL in the response.");
      continue;
    }

    if($file_name && str_contains(strtolower($resp_item->name), strtolower($file_name))) {
      $values = array();
      $values["id"] = $resp_item->id;
      $values["order_id"] = $order_id;

      $values["name"] = $resp_item->name ?  $resp_item->name : '';
      $values["url"] = $resp_item->url?  $resp_item->url : '';
      $values["size"] = $resp_item->size ? $resp_item->size : 0;
      $values["type"] = $resp_item->type ? $resp_item->type : '';
      $values["api_ts"] = strtotime($resp_item->createdAt);
      return $values;
    }
  }
  return null;
}

function fixably_get_shipment_label($order_id, $tracking_number) {

	$file_url = "";
  $values = fetch_order_file($order_id, "$tracking_number.pdf");

  if(empty($values) || !$values['url']) {
    $msg = "fixably_get_shipment_label: Something failed. No label location found.";
    loge($msg);
    throw new Exception($msg);
  }
  $file_url =  $values['url'];
  if(!$file_url) {
    $msg = "fixably_get_shipment_label: Something failed. No file found.";
    loge($msg);
    throw new Exception($msg);
  }

  return file_get_contents($file_url);

}

function fixably_upload_ups_label_to_fixably($order_id, $tracking_number) {
  $ci = & get_instance();
  $ci->load->helper("ups");
  $content = ups_get_label($tracking_number);
  $temp_pdf_file_path = get_temp_file_path($order_id, $tracking_number.".pdf");
  file_put_contents($temp_pdf_file_path, $content);
  fixably_attach_order_file($order_id, $temp_pdf_file_path);
}



//first name and last names are required
function fixably_create_or_update_customer($args, $custom_fields, $customer_id) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $is_put_method = false;
  $is_patch_method = false;
  $user_name = ""; $password = "";
  $ws_url = get_fixably_api_url()."customers"; //create, POST
  if($customer_id) {
    $is_patch_method = true;
    $ws_url = get_fixably_api_url()."customers/$customer_id"; //update, PATCH
  }
  $values = array();
  if(isset($args['first_name'])) {
    $values['firstName'] = $args['first_name'];
  }
  if(isset($args['last_name'])) {
    $values['lastName'] = $args['last_name'];
  }
  if(isset($args['contact_name'])) {
    $values['firstName'] = $args['contact_name'];
    $values['lastName'] =  $args['contact_name']; //last name is required
    $arr = @explode(" ",  $args['contact_name']);
    if(count($arr) > 1) {
      $values['firstName'] = $arr[0];
      $values['lastName'] = $arr[1];
    }
  }
  if(isset($args['company'])) {
    $values['company'] = $args['company'];
  }
  if(isset($args['phone'])) {
    $values['phone'] = $args['phone'];
  }
  if(isset($args['email'])) {
    $values['email'] = $args['email'];
  }

  if(isset($args['address1']) && (isset($args['city']) || isset($args['postcode']))) {
    $address = array(
      'address1' => $args['address1'] ? $args['address1']: '',
      'address2' => isset($args['address2'])  && $args['address2']? $args['address2']: '',
      'zip' => isset($args['postcode'])  && $args['postcode']? $args['postcode']: '',
      'city' => isset($args['city'])  && $args['city']? $args['city']: '',
      'state' => isset($args['state'])  && $args['state']? $args['state']: '',
      'country' => isset($args['country'])  && $args['country']? $args['country']: '',
    );

    $values['shippingAddress'] = $address;
    $values['billingAddress'] = $address;
  }



  if(!empty($custom_fields)) {
    $values['customFields'] = $custom_fields;

  }


  //$post_arr = json_encode(array("firstName" => $first_name, "lastName" => $last_name, "company"=>"My Comp ".time(), "phone"=>"55-0100", "email" => "abc@example2.com",
  //"customFields" => array('iveco-fleet' => array("Iveco E4 / E5 - 10 +", "Iveco E4/E5/E6 - Less Than 3"))
  //));

  $post_arr = json_encode($values);

  $resp = json_decode( curl($ws_url, $headers, $post_arr, $is_put_method, $user_name, $password, $is_patch_method));
  //var_dump($resp);
  //exit();

  $action_word = $customer_id ? "updating" : "registering";
  if(!$resp) {
    loge("fixably_create_or_update_customer - Something failed while $action_word customer: no results returned.");
    throw new Exception ("Something failed while $action_word customer: no results returned.");
  }
  if(!isset($resp->id)) {
    $error_message = isset($resp->message) ? $resp->message : '';
    loge("fixably_create_or_update_customer error while $action_word customer ~ no ID: $error_message ".print_r($post_arr, true));
    throw new Exception ("Error while $action_word customer ~ no ID: $error_message ");
  }
  return $resp->id;
}

/*
log-2025-11-26.php:ERROR - 2025-11-26 11:11:29 --> fixably_create_or_update_customer error while updating customer~ no ID: Requested resource was not found {"firstName":"Michael","lastName":"Kuhlmann","company":"C V Electronics Ltd","phone":"+447425149476","email":"mike@cvelectronics.co.uk","shippingAddress":{"address1":"Unit 1, McGregors Way","address2":"","zip":"S40 2WB","city":"Chesterfield","state":"Derbyshire","country":"GB"},"billingAddress":{"address1":"Unit 1, McGregors Way","address2":"","zip":"S40 2WB","city":"Chesterfield","state":"Derbyshire","country":"GB"},"customFields":{"job-title":"Tester","internal-a-c-type":["GOLD - Operator 50+ Vehicles Or Commercial Repairer - Multiple Sites"],"customer-type":["Commercial Repairer"],"lead":[],"welcome-box-sent":"0","welcome-pack-sent":"0"}

*/

function fixably_create_new_order($customer_id) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $is_put_method = false;
  $is_patch_method = false;
  $user_name = ""; $password = "";
  $ws_url = get_fixably_api_url()."orders"; //create, POST
  $values = array();
  $values['customer']['id'] = intval($customer_id);

  $post_arr = json_encode($values);

  $resp = json_decode( curl($ws_url, $headers, $post_arr, $is_put_method, $user_name, $password, $is_patch_method));




  if(!$resp) {
    $msg = "Something failed while creating the order: no results returned.";
    loge("fixably_create_new_order - $msg");
    throw new Exception ($msg);
  }
  if(!isset($resp->id)) {
    $error_message = isset($resp->message) ? $resp->message : '';
    $msg = "fixably_create_new_order error while creating the order ~ no ID: $error_message";
    loge($msg. " - ".print_r($post_arr, true));
    throw new Exception ($msg);
  }
  return $resp->id;
}

function fixably_update_order($order_id, $field_val_assoc= array(), $custom_fields=array()) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $is_put_method = false;
  $is_patch_method = true;
  $user_name = ""; $password = "";
  $ws_url = get_fixably_api_url()."orders/$order_id"; //create, patch
  $values = array();
  foreach ($field_val_assoc as $fld=>$val) {
    //$values['internalReference'] = $internal_reference;
    $values[$fld] = $val;
  }

  if(!empty($custom_fields)) {
    $values['customFields'] = $custom_fields;

  }

  $post_arr = json_encode($values);


  $resp = json_decode( curl($ws_url, $headers, $post_arr, $is_put_method, $user_name, $password, $is_patch_method));



  if(!$resp) {
    $msg = "Something failed while updating the order: no results returned.";
    loge("fixably_update_order - $msg");
    throw new Exception ($msg);
  }
  if(!isset($resp->id)) {
    $error_message = isset($resp->message) ? $resp->message : '';
    $msg = "fixably_update_order error while updating the order: $error_message";
    loge($msg. " - ".print_r($post_arr, true));
    throw new Exception ($msg);
  }
  return $resp->id;

}
function fixably_create_order_note($order_id, $text, $type="INTERNAL") {
  $ci = & get_instance();
  $ci->load->model('settings');

  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $is_put_method = false;
  $is_patch_method = false;
  $user_name = ""; $password = "";
  $ws_url = get_fixably_api_url()."orders/$order_id/notes";


  $note = array('type' => $type, 'text' => $text);
  $values = array('notes' => array($note));


  $post_arr = json_encode($values);


  $resp = json_decode( curl($ws_url, $headers, $post_arr, $is_put_method, $user_name, $password, $is_patch_method));



  if(!$resp) {
    $msg = "Something failed while while creating the order note: no results returned.";
    loge("fixably_create_order_note - $msg");
    throw new Exception ($msg);
  }
  if(!isset($resp->notes) || empty($resp->notes)) {
    $error_message = isset($resp->message) ? $resp->message : '';
    $msg = "fixably_create_order_note error while creating the order note: $error_message";
    loge($msg. " - ".print_r($post_arr, true));
    throw new Exception ($msg);
  }
  return $resp->notes[0]->id;

}

function fixably_create_part($code, $part_number, $name, $description) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $is_put_method = false;
  $is_patch_method = false;
  $user_name = ""; $password = "";
  $ws_url = get_fixably_api_url()."products";


  $values = array();
  $values['code'] = $code;
  $values['partNumber'] = $part_number;
  $values['name'] = $name;
  $values['description'] = $description;



  $post_arr = json_encode($values);


  $resp = json_decode( curl($ws_url, $headers, $post_arr, $is_put_method, $user_name, $password, $is_patch_method));



  if(!$resp) {
    $msg = "Something failed while while creating the part/product : no results returned.";
    loge("fixably_create_part - $msg");
    throw new Exception ($msg);
  }
  if(!isset($resp->id) ) {
    $error_message = isset($resp->message) ? $resp->message : '';
    $msg = "fixably_create_part error while creating the part/product: $error_message";
    loge($msg. " - ".print_r($post_arr, true));
    throw new Exception ($msg);
  }
  return $resp->id;

}
/* NOT required, local parts database is always refreshed on Fixably product event */

function NOT_USED_fixably_fetch_part_by_part_number($part_number) {
  $ci = & get_instance();
  $ci->load->model('parts');
  $ci->load->model('settings');


  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];

  $expand = "expand=items";

  $q =  "q=partNumber:$part_number";
  $offset = 0;
  $limit = 1;

  $ws_url = get_fixably_api_url()."products?offset=".$offset."&limit=".$limit."&$expand&".$q;
  $resp = json_decode( curl($ws_url, $headers));
  if(!$resp) {
    throw new Exception ("fixably_fetch_part_by_part_number - Something failed, no results returned.");
  }
  if(isset($resp->status) && isset($resp->message)) {
    throw new Exception ("fixably_fetch_part_by_part_number - Error, ".$resp->message);
  }
  foreach ($resp->items as $resp_item) {
    if (!isset($resp_item->partNumber) || !$resp_item->partNumber) {
      logi("fixably_fetch_part_by_part_number no part number in the response.");
      continue;
    }




    $values = array();
    $values["id"] = $resp_item->id;
    $values["api_ts"] = strtotime($resp_item->updatedAt);
    //there some parts having descriptions as part number
    $values["part_number"] = substr($resp_item->partNumber, 0, 32);
    $values["code"] = $resp_item->code ? $resp_item->code : '';
    $values["name"] = $resp_item->name ? $resp_item->name : '';
    $values["master_part_number"] = "";
    if(isset($resp_item->customFields->{"master-part"})) {
      $values["master_part_number"] =  $resp_item->customFields->{"master-part"};
    }
    if(isset($resp_item->customFields->{"vehicle-type"})) {
      $values["vehicle_type"] =  $resp_item->customFields->{"vehicle-type"};
    }

    return $values;
  }
  return null;

}


function fixably_add_order_line($order_id, $product_id, $quantity, $price_range, $price, $vat) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];


  $is_put_method = false;
  $is_patch_method = false;
  $user_name = ""; $password = "";
  $ws_url = get_fixably_api_url()."orders/$order_id/lines";



  $values = array('product' => array('id' =>$product_id ), 'quantity' => $quantity, 'priceRange'=>$price_range, 'price' => $price, 'vat' => $vat);


  $post_arr = json_encode($values);


  $resp = json_decode( curl($ws_url, $headers, $post_arr, $is_put_method, $user_name, $password, $is_patch_method));

  //var_dump($resp);

  if(!$resp) {
    $msg = "Something failed while while creating the order line: no results returned.";
    loge("fixably_add_order_line - $msg");
    throw new Exception ($msg);
  }
  if(!isset($resp->id)) {
    $error_message = isset($resp->message) ? $resp->message : '';
    $msg = "fixably_add_order_line error while creating the order line: $error_message";
    loge($msg. " - ".print_r($post_arr, true));
    throw new Exception ($msg);
  }
  return $resp->id;

}


function fixably_get_end_user_details ($id) {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model("settings");


  $headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];

  //$ws_url = get_fixably_api_url()."orders/".$id;
  $ws_url = get_fixably_api_url()."orders/".$id."?expand=items";

  $resp = json_decode( curl($ws_url, $headers));


  if(!$resp) {
    throw new Exception ("Fixably fixably_get_end_user_details: Something failed, no results returned. ".$ws_url);
  }
  if(isset($resp->status) && isset($resp->message)) {

    throw new Exception ("Fixably fixably_get_end_user_details: Error, $ws_url ".$resp->message);
  }
  if(isset($resp->contact)) {
    $o = new StdClass;
    $o->contact_name =  isset($resp->contact->fullName)  ? $resp->contact->fullName : "";
    $o->company =  isset($resp->contact->company)  ? $resp->contact->company : "";
    $o->phone =  isset($resp->contact->phoneNumber)  ? $resp->contact->phoneNumber : "";
    $o->email =  isset($resp->contact->emailAddress)  ? $resp->contact->emailAddress : "";
    return $o;
  }
  return null;

}

function _update_fixably_notes ($order_id, $note_items) {
  $ci = & get_instance();
  $ci->load->model('fixably_notes');
  $ci->load->model('users');
  $latest_fixably_note_ts = 0;
  foreach ($note_items as $note) {
    $note_created_ts = strtotime($note->createdAt);
    if($note_created_ts > $latest_fixably_note_ts ) {
      $latest_fixably_note_ts = $note_created_ts;
    }
    //if($note->type == 'ISSUE') {
    $attrs = array();
    $attrs['id'] = $note->id;
    $attrs['order_id'] = $order_id;
    $attrs['api_ts'] = $note_created_ts;
    $attrs['is_public'] = $note->visibility == 'HIDDEN' ? VALUE_NO : VALUE_YES;
    $attrs['type'] = $note->type;
    $attrs['text'] = $note->text;



    if(isset($note->createdBy) && $note->createdBy && $note->createdBy->firstName) {
      $created_by_first_name =  $note->createdBy->firstName;
      $created_by_last_name = isset($note->createdBy->lastName) ? $note->createdBy->lastName : '';
      $created_by_email = isset($note->createdBy->email) ? $note->createdBy->email : '';

      $created_by_user_id = $ci->users->get_id_by_first_name_last_name_email($created_by_first_name, $created_by_last_name, $created_by_email);

      if($created_by_user_id) {
        $attrs["created_by_user_id"] = $created_by_user_id;
      }

    }


    $fixably_note = $ci->fixably_notes->get_by_pk($attrs["id"]);

    if (is_null($fixably_note)) {
      $ci->fixably_notes->create($attrs);
    }
    else {
      $ci->fixably_notes->update($fixably_note->id, $attrs);
    }

    //}

  }
  return $latest_fixably_note_ts;
}

function _update_shipment($order_id, $shipment_item, $order_status_id) {
  $ci = & get_instance();
  $ci->load->model('shipments');
  $ci->load->helper('ship24');
  $ci->load->model('trackings');
  $ci->load->model('orders');
  //var_dump($order_id);
  //var_dump($shipment_item);
  if(!isset($shipment_item->trackingNumber) || !$shipment_item->trackingNumber) {
    loge("Fixbaly: _update_shipment: no tracking number for $order_id");
    //print ("Fixbaly: _update_shipment: no tracking number for $order_id");
    return;
  }

  $arr = array();
  $arr["id"] = $shipment_item->id;
  $arr["order_id"] = $order_id;
  $arr["tracking_number"] = $shipment_item->trackingNumber;
  $arr["status"] = $shipment_item->status ? $shipment_item->status : '';
  $arr["created_ts"] = $shipment_item->createdAt ? strtotime($shipment_item->createdAt) : 0;



  if(isset($shipment_item->senderAddress)) {
    $arr["sender_address1"] = isset($shipment_item->senderAddress->address1)? $shipment_item->senderAddress->address1: "";
    $arr["sender_address2"] = isset($shipment_item->senderAddress->address2)? $shipment_item->senderAddress->address2: "";
    $arr["sender_zip"] = isset($shipment_item->senderAddress->zip)? $shipment_item->senderAddress->zip: "";
    $arr["sender_city"] = isset($shipment_item->senderAddress->city)? $shipment_item->senderAddress->city: "";
    $arr["sender_state"] = isset($shipment_item->senderAddress->state)? $shipment_item->senderAddress->state: "";
    $arr["sender_country"] = isset($shipment_item->senderAddress->country)? $shipment_item->senderAddress->country: "";

  }
  if(isset($shipment_item->recipientAddress)) {
    $arr["recipient_address1"] = isset($shipment_item->recipientAddress->address1)? $shipment_item->recipientAddress->address1: "";
    $arr["recipient_address2"] = isset($shipment_item->recipientAddress->address2)? $shipment_item->recipientAddress->address2: "";
    $arr["recipient_zip"] = isset($shipment_item->recipientAddress->zip)? $shipment_item->recipientAddress->zip: "";
    $arr["recipient_city"] = isset($shipment_item->recipientAddress->city)? $shipment_item->recipientAddress->city: "";
    $arr["recipient_state"] = isset($shipment_item->recipientAddress->state)? $shipment_item->recipientAddress->state: "";
    $arr["recipient_country"] = isset($shipment_item->recipientAddress->country)? $shipment_item->recipientAddress->country: "";

  }




  $item = $ci->shipments->get_by_pk($arr["id"]);

  $is_label_uploaded = VALUE_NO;
  if (is_null($item)) {
    $ci->shipments->create($arr);
  }
  else {
    $is_label_uploaded =  $item->is_label_uploaded;
    $ci->shipments->update($item->id, $arr);
  }

  if($shipment_item->trackingNumber) {
    if($is_label_uploaded == VALUE_NO) {
      try {
        fixably_upload_ups_label_to_fixably($order_id, $shipment_item->trackingNumber);
        $ci->shipments->update($shipment_item->id, array('is_label_uploaded' => VALUE_YES));
      }
      catch (Exception $e) {
        loge($e->getMessage());
      }

    }




    $status_ids = array($ci->config->item('uk_collection_id'), $ci->config->item('international_collection_id'), $ci->config->item('shipped_id'));

    if(in_array($order_status_id, $status_ids) && !$ci->trackings->get_is_tracking_number_exists($shipment_item->trackingNumber)) {
      try {

        $is_royal_mail = VALUE_NO;
        $courier_code_and_name = ship24_get_outbound_courier_code_and_name($shipment_item->trackingNumber);
        $proof_of_delivery_required = VALUE_YES;
        $recipient_zip =  "";
        if(isset($shipment_item->recipientAddress) && isset($shipment_item->recipientAddress->zip)) {
          $recipient_zip = $shipment_item->recipientAddress->zip;
        }
        register_tracking($shipment_item->trackingNumber, $recipient_zip, $is_royal_mail, $courier_code_and_name['code'], $courier_code_and_name['name'], $proof_of_delivery_required);
      }
      catch (Exception $e) {
        loge($e->getMessage());
      }
    }
  }
}

function _fixably_start_inprogress_engineer12_job($order_id, $engineer12_id, $start_ts) {
  $ci = & get_instance();
  $ci->load->model('inprogress_engineer12_time_slots');
  $time_slot = $ci->inprogress_engineer12_time_slots->get_inprogress_record($order_id, $engineer12_id);
  if(is_null($time_slot)) {
    $ci->inprogress_engineer12_time_slots->create(array('order_id' => $order_id, 'engineer12_id' => $engineer12_id, 'start_ts'=>$start_ts));
  }

}
function _fixably_end_inprogress_engineer12_job($order_id, $engineer12_id, $end_ts) {
  $ci = & get_instance();
  $ci->load->model('inprogress_engineer12_time_slots');
  $ci->inprogress_engineer12_time_slots->update_inprogress_records($order_id, $engineer12_id, array('end_ts' => $end_ts));

  }

//tested
function _get_account_review_ts($customer) {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('invoices');
  $days_14_ts = time() - 14*24*60*60;
  $account_review_ts = 0;
  //var_dump( "acount_ts " . date("Y-m-d", $customer->account_ts));
  //var_dump("days_14_ts " .date("Y-m-d", $days_14_ts));
  //var_dump("during last 14 days? " .($customer->account_ts >= $days_14_ts ? "true": "false"));


  if($customer->account_ts >= $days_14_ts ) {

    $customer_order_ids = $ci->orders->get_order_ids($customer->id);
    if(!empty($customer_order_ids)) {
      $invoice_ts = $ci->invoices->get_latest_invoice_ts($customer_order_ids);
      if($invoice_ts > 0) {
        $account_review_ts =  $invoice_ts + 3*24*60*60;
      }

    }
  }
  return $account_review_ts;
}


//tested
function _get_next_contact_ts ($customer) {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('notes');
  $order_api_ts = $ci->orders->get_latest_order_closed_ts($customer->id);
  $notes_ts = $ci->notes->get_latest_ts($customer->id);

  $contact_date_ts = 0;

  if ($customer->account_type) {
    $o = get_customer_grade($customer->account_type);
    $grade_margin_secs = 0;

    if($o->label) {
      $grade_margins = get_grade_margins();
      if(isset($grade_margins[$o->label])) {
        $grade_margin_secs = $grade_margins[$o->label] * 24 * 60 * 60;
      }
    }


    //earliest

    $ts_max = $notes_ts > $order_api_ts ? $notes_ts  : $order_api_ts ;
    if($ts_max > 0) {
      $contact_date_ts = $ts_max  + $grade_margin_secs;
    }

  }

  return $contact_date_ts;
}

function _get_custom_fleet_values($arr) {
  $value = "";
  if(is_array($arr)) {
    if(!empty($arr)) {
      $value =   @implode(", ", $arr);
    }
  }
  else {
    $value  =  $arr;
  }
  return $value;
}
