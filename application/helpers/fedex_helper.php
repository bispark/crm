<?php

/*
* Created on September 09, 2026
*
* www.bispark.com
*
*/



function fedex_get_access_token() {
  $ci = & get_instance();


  $post_data = http_build_query([
    'grant_type' => 'client_credentials',
		'client_id' => $ci->config->item('fedex_api_key'),
		'client_secret' =>  $ci->config->item('fedex_api_secret')
  ]);




  $headers = array(
    //"Authorization: Basic " . $credentials,
    "Content-Type: application/x-www-form-urlencoded",
  //  "x-merge-tag: cve-crm-".ENVIRONMENT
  );
  $url = $ci->config->item('fedex_api_url'). "oauth/token";

  $response = curl($url,$headers, $post_data) ;

  if(!$response) {
    throw new Exception ("fedex_get_access_token: something failed, no response.");
  }
  $response_data = json_decode($response, true);
  if(!isset($response_data['access_token']) || !$response_data['access_token']) {
    throw new Exception ("fedex_get_access_token: error generating token: ".print_r($response_data, true));
  }
  return $response_data['access_token'];

}

function fedex_get_tracking_details ($tracking_number) {
  $ci = & get_instance();
  $access_token = fedex_get_access_token();


  $headers = array(
  	"Authorization: Bearer $access_token",
  	"Content-Type: application/json",
  	"transId: string",
  	"x-customer-transaction-id: cve-crm-".ENVIRONMENT
  );



  $input = array("includeDetailedScans" => false,
  "trackingInfo" => array(array("trackingNumberInfo" => array("trackingNumber" => $tracking_number)))
  );

  $post_data = json_encode($input);

  $url = $ci->config->item('fedex_api_url').'track/v1/trackingnumbers';

  $response = curl($url,$headers, $post_data) ;
  //var_dump($response);

  $response_data = json_decode($response, true);

  logi('fedex_get_tracking_details: response '.print_r($response_data, true));

  if(isset($response_data['errors']) && count($response_data['errors']) > 0) {
    loge("fedex_get_tracking_details - error ".print_r($response_data['errors'][0], true));

    $error_message = isset($response_data['errors'][0]['message']) ? $response_data['errors'][0]['message'] : '';
    throw new Exception ("Error while fetching tracking details.  ".$error_message);
  }

  $description = "";
  $reason_description = "";
  $action_description = "";

  if(isset($response_data['output']) &&
  isset($response_data['output']['completeTrackResults']) && count($response_data['output']['completeTrackResults']) > 0)  {
  if(isset($response_data['output']['completeTrackResults'][0]['trackResults']) && count($response_data['output']['completeTrackResults'][0]['trackResults']) > 0) {
  	if(isset($response_data['output']['completeTrackResults'][0]['trackResults'][0]['latestStatusDetail'])) {
  		$o = $response_data['output']['completeTrackResults'][0]['trackResults'][0]['latestStatusDetail'];
  		$description = isset($o['description']) ? $o['description'] : "";

  		if(isset($o['ancillaryDetails']) && count($o['ancillaryDetails']) > 0) {
  			$reason_description = isset($o['ancillaryDetails'][0]['reasonDescription']) ? $o['ancillaryDetails'][0]['reasonDescription'] : '';
  			$action_description = isset($o['ancillaryDetails'][0]['actionDescription']) ? $o['ancillaryDetails'][0]['actionDescription'] : '';

  		}
  	}
  }

  }
  return array('description' => $description, 'reason_description' => $reason_description, 'action_description' => $action_description);

}
