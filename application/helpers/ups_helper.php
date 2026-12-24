<?php

/*
* Created on February 04, 2026
*
* www.bispark.com
*
*/

function ups_get_access_token() {
  $ci = & get_instance();
  $ci->load->model('settings');

  $credentials = base64_encode($ci->settings->get_value(Settings::UPS_CLIENT_ID) . ":" . $ci->settings->get_value(Settings::UPS_CLIENT_SECRET));

  // Set the POST data for the token request
  $post_data = http_build_query([
    'grant_type' => 'client_credentials'
  ]);


  $headers = array(
    "Authorization: Basic " . $credentials,
    "Content-Type: application/x-www-form-urlencoded",
    "x-merge-tag: cve-crm-".ENVIRONMENT
  );
  $url = $ci->config->item('ups_api_url')."security/v1/oauth/token";

  $response = curl($url,$headers, $post_data) ;
  if(!$response) {
    throw new Exception ("ups_get_access_token: something failed, no response.");
  }
  $response_data = json_decode($response, true);
  if(!isset($response_data['access_token']) || !$response_data['access_token']) {
    throw new Exception ("ups_get_access_token: error generating token: ".print_r($response_data, true));
  }
  return $response_data['access_token'];

}

function ups_create_pickup($token, $pickup_date_ymd, $earliest_collection_time_hr_min,  $latest_collection_time_hr_min, $n_packages, $total_weight, $collection_reference, $service_type, $address_details, $special_instruction) {
  $ci = & get_instance();
  $ci->load->model('settings');
  $post_data = array();

  $shipper = array(
    "Account" => array(
      "AccountNumber" => $ci->settings->get_value(Settings::UPS_ACCOUNT_NUMBER),
      "AccountCountryCode" => $ci->config->item('ups_account_country_code')
    )
  );

  $pickup_date_info =  array(
    "CloseTime" => str_replace(":", "", $latest_collection_time_hr_min),
    "ReadyTime" => str_replace(":", "", $earliest_collection_time_hr_min),
    "PickupDate" => str_replace("-", "", $pickup_date_ymd)
  );

  $service_and_qty = array(
    "ServiceCode" => "".str_pad($service_type,3,"0",STR_PAD_LEFT),
    "Quantity" =>  $n_packages,
    "DestinationCountryCode" => isset($address_details['country']) ? $address_details['country'] : 'UK',
    "ContainerCode" => "01"
  );

  $weight = array(
    "Weight" => $total_weight,
    "UnitOfMeasurement" => "Kgs"
  );

  $pickup_address = array("ResidentialIndicator" => "N");
  if(isset($address_details['company']) && $address_details['company']) {
    $pickup_address['CompanyName'] = $address_details['company'];
  }
  if(isset($address_details['contact_name']) && $address_details['contact_name']) {
    $pickup_address['ContactName'] = $address_details['contact_name'];
  }
  if(isset($address_details['address_line']) && $address_details['address_line']) {
    $pickup_address['AddressLine'] = $address_details['address_line'];
  }
  if(isset($address_details['city']) && $address_details['city']) {
    $pickup_address['City'] = $address_details['city'];
  }
  if(isset($address_details['state']) && $address_details['state']) {
    $pickup_address['StateProvince'] = $address_details['state'];
  }
  if(isset($address_details['postcode']) && $address_details['postcode']) {
    $pickup_address['PostalCode'] = $address_details['postcode'];
  }
  if(isset($address_details['country']) && $address_details['country']) {
    $pickup_address['CountryCode'] = $address_details['country'];
  }
  if(isset($address_details['phone']) && $address_details['phone']) {
    $pickup_address['Phone'] = array('Number' => $address_details['phone']);
  }

  $post_data['PickupCreationRequest'] = array(
    "RatePickupIndicator" => "N",
    'Shipper' =>$shipper,
    'PickupDateInfo' => $pickup_date_info,
    'PickupAddress' => $pickup_address,
    "AlternateAddressIndicator" => "N",
    'PickupPiece' => array($service_and_qty),
    "TotalWeight"=>$weight,
    "OverweightIndicator" => "N",
    "PaymentMethod" => "01",
    "SpecialInstruction" => $special_instruction,
    "ReferenceNumber" => $collection_reference
  );


  $headers = array(
    "Authorization: Bearer $token",
    "Content-Type: application/json",
    "transId: string",
    "transactionSrc: cve-crm-".ENVIRONMENT
  );

  $url = $ci->config->item('ups_api_url') .'api/pickupcreation/'. $ci->config->item('ups_api_version') . "/pickup";
  logi('ups_create_pickup: POST DATA '.print_r($post_data, true));
  $response = curl($url,$headers, json_encode($post_data)) ;
  if(!$response) {
    throw new Exception ("ups_create_pickup: error during  pickup creation: no API response. ");
  }
  $response_data = json_decode($response, true);
  logi('ups_create_pickup: response '.print_r($response_data, true));

  if(isset($response_data['PickupCreationResponse']) &&
  isset($response_data['PickupCreationResponse']['Response']) &&
  isset($response_data['PickupCreationResponse']['Response']['ResponseStatus']) &&
  isset($response_data['PickupCreationResponse']['Response']['ResponseStatus']['Description'])) {
    if($response_data['PickupCreationResponse']['Response']['ResponseStatus']['Description'] == "Success") {
      return $response_data['PickupCreationResponse']['PRN'];
    }

  }
  if(isset($response_data['response']) && isset($response_data['response']['errors'])) {
    $errors = array();
    foreach ($response_data['response']['errors'] as $error) {
      $errors[] = $error['message'];
    }
    $error_message = @implode(", ", $errors);
    throw new Exception ($error_message);
  }
  return '';
}

function ups_get_service_type_label($service_type_id) {
  $ci = & get_instance();
  $ci->load->model('pickups');
  	$label= "";
  	switch ($service_type_id) {
  		case Pickups::STANDARD_SERVICE:
  		$label = "UPS Standard";
  		break;

  		case Pickups::EXPRESS_SAVER_SERVICE:
  		$label = "UPS Express Saver";
  		break;

      case Pickups::EXPRESS_SERVICE:
  		$label = "UPS Express";
  		break;


  		default:
  		break;
  	}
  	return $label;

}

function ups_get_label ($tracking_number) {
  $ci = & get_instance();
  $ci->load->model('settings');

  $token = ups_get_access_token();
  $headers = array(
    "Authorization: Bearer $token",
    "Content-Type: application/json",
    "transId: string",
    "transactionSrc: cve-crm-".ENVIRONMENT
  );

  $request = array(
    "RequestOption" => "Non_Validate",
    "SubVersion" =>  1903,
    "TransactionReference" => array( "CustomerContext" => '', "TransactionIdentifier" =>'')
  );
  $label_spec = array(
    "HTTPUserAgent" =>"Mozilla/4.5",
    "LabelImageFormat" => array('Code' => 'PDF'),
  //  "LabelStockSize" => array("Height" => "6", "Width" => "4")
  );
  $translate = array(
    "LanguageCode" => "eng",
    "DialectCode" => "US",
    "Code" => "01"
  );
  $label_delivery = array( "LabelLinkIndicator" => "", "ResendEmailIndicator" => "");




  $post_data = array();
  $post_data["LabelRecoveryRequest"] = array(
   "Request" => $request,
   "LabelSpecification" => $label_spec,
   "Translate" => $translate,
   "LabelDelivery" => $label_delivery,
   "TrackingNumber" => $tracking_number
 );


  $url = $ci->config->item('ups_api_url') .'api/labels/'. $ci->config->item('ups_api_version') . "/recovery";
  logi('ups_get_label: POST DATA '.print_r($post_data, true));
  $response = curl($url,$headers, json_encode($post_data)) ;
  if(!$response) {
    throw new Exception ("ups_get_label: error during  label recovery: no API response ");
  }
  $response_data = json_decode($response, true);
  //logi('ups_get_label: response '.print_r($response_data, true));


  if(isset($response_data['LabelRecoveryResponse']) &&
  isset($response_data['LabelRecoveryResponse']['LabelResults']) &&
  isset($response_data['LabelRecoveryResponse']['LabelResults'][0]) &&
  isset($response_data['LabelRecoveryResponse']['LabelResults'][0]['LabelImage']) &&
  isset($response_data['LabelRecoveryResponse']['LabelResults'][0]['LabelImage']['GraphicImage'])) {

  return base64_decode($response_data['LabelRecoveryResponse']['LabelResults'][0]['LabelImage']['GraphicImage']);

  //return $response_data['LabelRecoveryResponse']['LabelResults'][0]['LabelImage']['GraphicImage'];

  }
  if(isset($response_data['response']) && isset($response_data['response']['errors'])) {
    $errors = array();
    foreach ($response_data['response']['errors'] as $error) {
      $errors[] = $error['message'];
    }
    $error_message = @implode(", ", $errors);
    throw new Exception ($error_message);
  }
  return '';

}
