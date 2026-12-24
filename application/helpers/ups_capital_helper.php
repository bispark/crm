<?php

/*
* Created on March 06, 2026
*
* www.bispark.com
*
*/

function ups_capital_get_insurance_quote_status_assoc() {
  $ci = & get_instance();
  $ci->load->model('insurance_quotes');
  return array (
    Insurance_quotes :: STATUS_UNCONFIRMED => 'Unconfirmed',
    Insurance_quotes :: STATUS_CONFIRMED => 'Confirmed',
    Insurance_quotes :: STATUS_VOID => 'Void'

  );
}

function ups_capital_get_insurance_quote_status_label($status_id) {
  $status_assoc = ups_capital_get_insurance_quote_status_assoc();
  if(isset($status_assoc[$status_id])) {
    return $status_assoc[$status_id];
  }
  return "";
  /*
  $ci = & get_instance();
  $ci->load->model('insurance_quotes');
  $label = "";
  switch ($status_id) {
  case Insurance_quotes :: STATUS_UNCONFIRMED:
  $label = 'Unconfirmed';
  break;

  case Insurance_quotes :: STATUS_CONFIRMED:
  $label = 'Confirmed';
  break;

  case Insurance_quotes :: STATUS_VOID:
  $label = 'Void';
  break;



  default:
  break;
}
return $label;
*/
}

//e.g., 05.03.2026 21:07:05
function ups_capital_dmyhis_to_ts($str) {
  $hour = 0; $minute = 0; $second = 0; $month = 0; $day =0; $year = 0;
  if(!$str) {
    return 0;
  }
  $arr = @explode(" ", $str);
  if(count($arr) > 0 && $arr[0]) {
    $date_tokens = @explode(".", $arr[0]);
    $day = count($date_tokens) > 0 ? intval($date_tokens[0]) : 0;
    $month = count($date_tokens) > 1 ? intval($date_tokens[1]) : 0;
    $year = count($date_tokens) > 2 ? intval($date_tokens[2]) : 0;
  }
  if(count($arr) > 1 && $arr[1]) {
    $time_tokens = @explode(":", $arr[1]);
    $hour=  count($time_tokens) > 0 ? intval($time_tokens[0]) : 0;
    $minute =  count($time_tokens) > 1 ? intval($time_tokens[1]): 0;
    $second =  count($time_tokens) > 2 ? intval($time_tokens[2]): 0;
  }



  // throw new Exception('convert_mysql_ymdhist_to_ts '. print_r(array($hour, $minute, $second, $month, $day, $year), true));
  if($month > 0 && $day > 0 && $year > 0) {
    return mktime($hour, $minute, $second, $month, $day, $year);
  }
}

function ups_capital_create_quotes_for_shipments() {
  $ci = & get_instance();
  $ci->load->model('insurance_quotes');
  $ci->load->model('items');
  $ci->load->model('shipments');



  $latest_quote_ts = $ci->insurance_quotes->get_latest_api_ts();



  $ins_items = $ci->items->list_ins_items_created_after_ts($latest_quote_ts);
  logi("ups_capital_create_quotes_for_shipments - INS items count: ".count($ins_items));

  foreach ($ins_items as $ins_item) {
    $insured_value = floatval(str_replace("INS-", "", $ins_item->part_number));
    $order_id = $ins_item->order_id;

    $shipments = $ci->shipments->list_records_by_order_id($order_id);

    foreach($shipments as $shipment) {

      if(!$ci->insurance_quotes->get_is_tracking_number_exists($shipment->tracking_number)) {
        ups_capital_create_insurance_quote( $shipment, $insured_value);
      }

    }
  }

  $shipments = $ci->shipments->list_records_created_after_ts($latest_quote_ts);

  logi("ups_capital_create_quotes_for_shipments - shipments: ".count($shipments));

  foreach($shipments as $shipment) {

    if(!$ci->insurance_quotes->get_is_tracking_number_exists($shipment->tracking_number)) {

      $ins_item = $ci->items->get_ins_item_by_order_id($shipment->order_id);
      if(!is_null($ins_item)) {
        $insured_value = floatval(str_replace("INS-", "", $ins_item->part_number));
        ups_capital_create_insurance_quote( $shipment, $insured_value);

      }

    }

  }
}



function ups_capital_get_access_token() {
  $ci = & get_instance();
  $ci->load->model('settings');

  $credentials = base64_encode($ci->settings->get_value(Settings::UPS_CAPITAL_CLIENT_ID) . ":" . $ci->settings->get_value(Settings::UPS_CAPITAL_CLIENT_SECRET));

  // Set the POST data for the token request
  $post_data = http_build_query([
    'grant_type' => 'client_credentials'
  ]);


  $headers = array(
    "Authorization: Basic " . $credentials,
    "Content-Type: application/x-www-form-urlencoded",
    "x-merge-tag: cve-crm-".ENVIRONMENT
  );
  $url = $ci->config->item('ups_capital_api_url')."security/v1/oauth/token";

  $response = curl($url,$headers, $post_data) ;
  if(!$response) {
    throw new Exception ("ups_capital_get_access_token: something failed, no response.");
  }
  $response_data = json_decode($response, true);
  if(!isset($response_data['access_token']) || !$response_data['access_token']) {
    throw new Exception ("ups_capital_get_access_token: error generating token: ".print_r($response_data, true));
  }
  return $response_data['access_token'];

}



function ups_capital_create_insurance_quote ($shipment, $insured_value_gbp) {
  $ci = & get_instance();
  $ci->load->model('insurance_quotes');

  $access_token = ups_capital_get_access_token();
  $quote = _ups_capital_get_unconfirmed_quote($access_token, $shipment, $insured_value_gbp);

  if(!$quote || !isset($quote['quoteId']) || !$quote['quoteId']) {
    throw new Exception("Error: ups_capital_create_insurance_quote, something failed, error while getting quote.");
  }
  $values = array();

  $values['order_id'] = $shipment->order_id;
  $values['quote_id'] = $quote['quoteId'];
  $values['tracking_number'] = $shipment->tracking_number;
  if(isset($quote["quoteInfo"])) {


    if(isset($quote["quoteInfo"]["shipmentInfo"])) {
      $si = $quote["quoteInfo"]["shipmentInfo"];
      //$values['shipper_name'] = $shipper_name;
      $values['consignee_name'] = isset($si['consigneeName'])? $si['consigneeName'] : "";
      $values['bill_of_landing_number'] = isset($si['bol'])? $si['bol'] : "";
      $values['shipped_ts'] = isset($si['shipDate'])? strtotime($si['shipDate']) : "";

    }

    if(isset($quote["quoteInfo"]["originAddress"])) {
      $oa = $quote["quoteInfo"]["originAddress"];
      $values['origin_address1'] = isset($oa['address1'])? $oa['address1'] : "";
      $values['origin_address2'] = isset($oa['address2'])? $oa['address2'] : "";
      $values['origin_city'] = isset($oa['city'])? $oa['city'] : "";
      $values['origin_state'] = isset($oa['state'])? $oa['state'] : "";
      $values['origin_country'] = isset($oa['countryCode'])? $oa['countryCode'] : "";
      $values['origin_postcode'] = isset($oa['postalCode'])? $oa['postalCode'] : "";
    }

    if(isset($quote["quoteInfo"]["destinationAddress"])) {
      $da = $quote["quoteInfo"]["destinationAddress"];
      $values['destination_address1'] = isset($da['address1'])? $da['address1'] : "";
      $values['destination_address2'] = isset($da['address2'])? $da['address2'] : "";
      $values['destination_city'] = isset($da['city'])? $da['city'] : "";
      $values['destination_state'] = isset($da['state'])? $da['state'] : "";
      $values['destination_country'] = isset($da['countryCode'])? $da['countryCode'] : "";
      $values['destination_postcode'] = isset($da['postalCode'])? $da['postalCode'] : "";
    }

    if(isset($quote["quoteInfo"]["shipperAddress"])) {
      $sa = $quote["quoteInfo"]["shipperAddress"];
      $values['shipper_address1'] = isset($sa['address1'])? $sa['address1'] : "";
      $values['shipper_address2'] = isset($sa['address2'])? $sa['address2'] : "";
      $values['shipper_city'] = isset($sa['city'])? $sa['city'] : "";
      $values['shipper_state'] = isset($sa['state'])? $sa['state'] : "";
      $values['shipper_country'] = isset($sa['countryCode'])? $sa['countryCode'] : "";
      $values['shipper_postcode'] = isset($sa['postalCode'])? $sa['postalCode'] : "";
    }
  }






  $values['quote_start_ts'] = isset($quote['quoteDateTime']) ? ups_capital_dmyhis_to_ts($quote['quoteDateTime'] ): '';
  $values['quote_end_ts'] = isset($quote['quoteValidTo']) ? ups_capital_dmyhis_to_ts($quote['quoteValidTo'] ): '';
  $values['reference_id'] = isset($quote['referenceFields']) ? $quote['referenceFields'] : '';
  $values['insured_value_gbp'] = $insured_value_gbp;
  $values['premium_amount'] = isset($quote['premiumAmount']) ? convert_european_to_float($quote['premiumAmount']) : 0;
  $values['gross_premium_amount'] = isset($quote['grossPremiumAmount']) ? convert_european_to_float($quote['grossPremiumAmount']) : 0;
  $values['tax'] = isset($quote['tax']) ? convert_european_to_float($quote['tax']) : 0;
  $values['status_id'] = Insurance_quotes :: STATUS_UNCONFIRMED;
  $values['created_ts'] = time();

  $ret = $ci->insurance_quotes->create($values);
  if(is_null($ret)) {
    throw new Exception("Error: _create_insurance_quote, something failed, error while creating dataset.");
  }

}



function _ups_capital_get_unconfirmed_quote($access_token, $shipment, $insured_value_gbp) {
  $ci = & get_instance();
  $ci->load->model('settings');
  $ci->load->model('insurance_quotes');

  $origin_address =  array(
    "address1"=> $shipment->sender_address1,
    "address2"=> $shipment->sender_address2,
    "city"=> $shipment->sender_city,
    "state"=> $shipment->sender_state,
    "postalCode"=>$shipment->sender_zip,
    "countryCode"=> $shipment->sender_country,
  );
  $destination_address =  array(
    "address1"=> $shipment->recipient_address1,
    "address2"=> $shipment->recipient_address2,
    "city"=> $shipment->recipient_city,
    "state"=> $shipment->recipient_state,
    "postalCode"=>$shipment->recipient_zip,
    "countryCode"=> $shipment->recipient_country,
  );



  $shipper_address =  array(
    "address1"=> $ci->config->item('cve_address1'),
    "address2"=>$ci->config->item('cve_address2'),
    "city"=> $ci->config->item('cve_city'),
    "state"=> $ci->config->item('cve_state'),
    "postalCode"=> $ci->config->item('cve_postcode'),
    "countryCode"=> $ci->config->item('cve_country')
  );



  $quotes_count_for_order = $ci->insurance_quotes->count_by_order_id($shipment->order_id);
  $reference_id = $shipment->order_id."-". ($quotes_count_for_order+1);

  //OUTBOUND - delivery
  $consignee_name = $ci->config->item('cve_name');
  //INBOUND - collection
  if($quotes_count_for_order == 0) {
    $customer = $ci->orders->get_customer_details($shipment->order_id);
    $consignee_name = $customer->company ? ucwords_null($customer->company) : ucwords_null($customer->first_name. " ".$customer->last_name);
  }

  $shipped_ts =  (ENVIRONMENT == "production") ? $shipment->created_ts : time();

  $post_data = array(
    "partnerId" => $ci->settings->get_value(Settings::UPS_CAPITAL_PARTNER_ID),
    "locationId" => "1",
    "transactionID" => $shipment->id,
    "customerType" => "EU",
    "currency" => "GBP",
    "carrier" => "UPS",
    "shipDate" => date('d.m.Y', $shipped_ts),
    "bol" => $shipment->tracking_number,
    "insuredValue" =>  number_format($insured_value_gbp, 2, ".", ""),
    "commodityCode" => "400",
    "oversize" => "N",
    "usedGoods" => "N",
    "modeOfTransport" => Insurance_quotes :: TRANSPORT_AIR_MODE,
    "shipmentType" => Insurance_quotes :: SHIPMENT_TYPE_MAIL_OR_PARCEL_POST,
    "consigneeName" => $consignee_name,
    "originAddress" => $origin_address,
    "destinationAddress" => $destination_address,
    "shipperPrincipal" => $ci->config->item('cve_name'),
    "shipperAddress" => $shipper_address,

    "status"=> "UNCONFIRMED",
    "referenceFields" => $reference_id

  );
  //var_dump($post_data);
  //  exit();



  $headers = array(
    "Authorization: Bearer $access_token",
    "Content-Type: application/json",
    "x-merchant-id: cve-crm-".ENVIRONMENT
  );


  logi('_ups_capital_get_unconfirmed_quote: POST DATA '.print_r($post_data, true));
  $url = $ci->config->item('ups_capital_api_url')."capon-insurance/v2/quotes/euro";

  $response = curl($url,$headers, json_encode($post_data)) ;
  if(!$response) {
    throw new Exception ("_ups_capital_get_unconfirmed_quote: error during  quote creation: no API response ");
  }
  $response_data = json_decode($response, true);
  logi('_ups_capital_get_unconfirmed_quote: response '.print_r($response_data, true));



  if(isset($response_data['errors']) && !empty($response_data['errors'])) {
    $errors = array();
    foreach ($response_data['errors'] as $error) {
      $errors[] = $error['errorMessage'];
    }
    $error_message = @implode(", ", $errors);
    throw new Exception ("_ups_capital_get_unconfirmed_quote: ".$error_message);
  }
  return $response_data;
}

//CONFIRMED, VOID
function ups_capital_confirm_shipment($access_token, $bill_of_landing_number, $quote_id, $status) {
  $ci = & get_instance();
  $ci->load->model('settings');

  if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
    return array('status' => 'CONFIRMED');
  }

  $url = "https://onlinetoolsuat.ups.com/ent-services/capon-insurance/v2/coverages";


  $post_data = array(
    "partnerId" => $ci->settings->get_value(Settings::UPS_CAPITAL_PARTNER_ID),
    "bol" => $bill_of_landing_number,
    "quoteId" => $quote_id,
    "status" =>  $status,
  );

  $headers = array(
    "Authorization: Bearer $access_token",
    "Content-Type: application/json",
    "x-merchant-id: cve-crm-".ENVIRONMENT
  );


  logi('ups_capital_confirm_shipment: POST DATA '.print_r($post_data, true));
  $url = $ci->config->item('ups_capital_api_url')."capon-insurance/v2/coverages";

  $response = curl($url,$headers, json_encode($post_data)) ;
  if(!$response) {
    throw new Exception ("ups_capital_confirm_shipment: error during  confirm shipment: no API response ");
  }
  $response_data = json_decode($response, true);
  logi('ups_capital_confirm_shipment: response '.print_r($response_data, true));

  if(isset($response_data['errors']) && !empty($response_data['errors'])) {
    $errors = array();
    foreach ($response_data['errors'] as $error) {
      $errors[] = $error['errorMessage'];
    }
    $error_message = @implode(", ", $errors);
    throw new Exception ("ups_capital_confirm_shipment: ".$error_message);
  }

  return $response_data;

}

function ups_capital_confirm_all_unconfirmed_quotes() {
  $ci = & get_instance();
  $ci->load->model('settings');
  $ci->load->model('insurance_quotes');
  $messages = array();

  $unconfirmed_quotes = $ci->insurance_quotes->list_records(0, '', '', '', Insurance_quotes:: STATUS_UNCONFIRMED);

  if(empty($unconfirmed_quotes)) {
    logi('ups_capital_confirm_all_unconfirmed_quotes: no unconfirmed found. ');
    $messages[] = "No unconfirmed quotes found.";
    return $messages;
  }

  $access_token = ups_capital_get_access_token();
  $action = 'CONFIRMED';


  foreach ($unconfirmed_quotes as $insurance_quote) {
    $ret = ups_capital_confirm_shipment($access_token, $insurance_quote->bill_of_landing_number, $insurance_quote->quote_id, $action);
    if($ret && isset($ret['status']) && $ret['status'] && $ret['status'] == "CONFIRMED") {
      $ci->insurance_quotes->update ($insurance_quote->id, array("status_id" => Insurance_quotes :: STATUS_CONFIRMED));
      logi("ups_capital_confirm_all_unconfirmed_quotes: confirmed ID ".$insurance_quote->id);
      
    }
    else {
      loge("ups_capital_confirm_all_unconfirmed_quotes: ERROR - ".print_r($ret, true));
      $messages[] = "Error while confirming ~ ".$insurance_quote->quote_id;
    }


  }
  return $messages;
}
