<?php

/*
* Created on Auguest 18, 2023
*
* www.bispark.com
*
*/

function ship24_get_outbound_courier_code_and_name($tracking_number) {
  $ret = array("code" => "ups", "name" => "UPS");
  if(!str_starts_with($tracking_number, '1Z7YV')) {
    $ret["code"] = 'fedex';
    $ret["name"] = 'FedEx';
  }
  return $ret;
}

function register_tracking ($tracking_number,  $destination_postcode = "", $is_royal_mail = VALUE_NO,  $courier_code="", $courier_name="", $proof_of_delivery_required = VALUE_NO) {

  $ci = & get_instance();
  $ci->load->model('trackings');

  logi( "register_tracking: $tracking_number");

  $headers = ['Authorization: Bearer '.$ci->config->item('ship24_api_key'), 'Content-Type: application/json; charset=utf-8'];
  $ws_url = $ci->config->item('ship24_api_url')."trackers";

  $tracker_args = array(
    'trackingNumber'=>$tracking_number
  );
  if($destination_postcode) {
    $destination_postcode = preg_replace('/\s+/', '', $destination_postcode);
    $tracker_args['destinationPostCode'] = $destination_postcode;
  }
  if($is_royal_mail == VALUE_YES) {
    $tracker_args['courierCode'] = array('gb-post');
    $tracker_args['courierName'] ='Royal Mail';
  }
  else {
    if($courier_code) {
      $tracker_args['courierCode'] = array($courier_code);
    }
    if($courier_name) {
      $tracker_args['courierName'] = $courier_name;
    }
  }
  if($proof_of_delivery_required == VALUE_YES) {
    //$tracker_args['settings']['podRetrieval'] = true;
    $tracker_args['settings'] = array('podRetrieval' => true);
  //  $tracker_args['podRetrieval'] = true;
  }

  logi("TRACKER Args: ". print_r($tracker_args, true));

  $data_string =  json_encode($tracker_args);



  $resp = json_decode( curl($ws_url, $headers, $data_string));

  if(!$resp || !isset($resp->data->tracker->isSubscribed) || !$resp->data->tracker->isSubscribed) {
    throw new Exception ("register_tracking: Something failed, $data_string -  no results returned: $tracking_number. ". print_r($resp, true));
  }

  logi( "register_tracking end. RESPONSE:  ".print_r($resp, true));

}

function refresh_tracking ($tracking_number) {

  $ci = & get_instance();
  $ci->load->model('trackings');

  logi( "refresh_tracking: $tracking_number");

  $headers = ['Authorization: Bearer '.$ci->config->item('ship24_api_key'), 'Content-Type: application/json; charset=utf-8'];
  $ws_url = $ci->config->item('ship24_api_url')."trackers/search/$tracking_number/results";



  $resp_as_arr = json_decode( curl($ws_url, $headers), true);
  //logi( "refresh_tracking:". print_r($resp_as_arr, true));


  if(isset($resp_as_arr['data'] )) {
    foreach ($resp_as_arr['data'] as $trackings) {
      foreach ( $trackings as  $o)  {
        update_tracking_events($o);


      }
    }
  }
  logi( "refresh_tracking:  ".print_r($resp_as_arr, true));
}


function update_tracking_events($o) {
  $ci = & get_instance();
  $ci->load->model('trackings');
  $ci->load->model('shipments');
  $ci->load->model('campaign_messages');

  //logi( "update_tracking_events started:  ". print_r($o, true));

  $signed_by = "";
  $received_by = "";
  $received_address = "";
  $service = "";

  if(isset($o['shipment']) && isset($o['shipment']['statusMilestone'])  && $o['shipment']['statusMilestone'] == 'delivered') {

      //logi ("EVENT LOGS: ".print_r($o['events'], true));

      if(isset($o['shipment']['delivery'])) {
        if(isset($o['shipment']['delivery']['signedBy'])) {
          $signed_by = $o['shipment']['delivery']['signedBy'];
          logi("update_tracking_events: signed by signed_by: $signed_by");
        }
        if(isset($o['shipment']['delivery']['service'])) {
          $service = $o['shipment']['delivery']['service'];
          logi("update_tracking_events: service: $service");
        }

      }



     if(isset($o['shipment']['recipient']) ) {
       if(isset($o['shipment']['recipient']['name']) && $o['shipment']['recipient']['name']) {
         $received_by =  $o['shipment']['recipient']['name'];
       }
       if(isset($o['shipment']['recipient']['address']) && $o['shipment']['recipient']['address']) {
         $received_address =  $o['shipment']['recipient']['address']. "\n". $o['shipment']['recipient']['postCode']. "\n";
         if(isset($o['shipment']['recipient']['postCode'])) {
           $received_address .= "\n".o['shipment']['recipient']['postCode'];
         }
         if(isset($o['shipment']['recipient']['city'])) {
           $received_address .= "\n".o['shipment']['recipient']['city'];
         }
       }


       logi("update_tracking_events: received_by: $received_by  address: $received_address");
     }
  }


  if(isset($o['events'])) {

    $estimated_delivery_ts = 0;
    $tracking_events = $o['events'];
    if(isset( $o['shipment']) && isset($o['shipment']['delivery']) && $o['shipment']['delivery']['estimatedDeliveryDate']) {

      if($o['shipment']['delivery']['estimatedDeliveryDate']) {
        $estimated_delivery_ts = strtotime($o['shipment']['delivery']['estimatedDeliveryDate']);
        //  var_dump($o['shipment']['delivery']['estimatedDeliveryDate']);
      }
    }

    $assoc = array();

    foreach ($tracking_events as $event) {
      $event['event_ts'] = strtotime($event['occurrenceDatetime']);
      $tracking_number = $event['trackingNumber'];

      if(!isset($assoc[$tracking_number])) {
        $assoc[$tracking_number] = $event;
      }
      if($event['event_ts'] > $assoc[$tracking_number]['event_ts']) {
        $assoc[$tracking_number] = $event;
      }
    }

    foreach ($assoc as $tracking_number => $event) {
      $values = array();
      $values['tracking_number'] = $event['trackingNumber'];
      $values['tag'] = $event['statusMilestone'];
      $values['api_ts'] = $event['event_ts'] ;
      $values['estimated_delivery_ts'] = $estimated_delivery_ts;

      if($values['tag'] == 'out_for_delivery') {
        $values['received_address'] =   $event['location'];
        logi( "update_tracking_events Location - out_for_delivery: ".$event['location']);
      }

      if($values['tag'] == 'delivered') {
        $is_cve_the_sender = $ci->shipments->get_is_cve_the_sender($tracking_number);
        if($is_cve_the_sender) {
          //for delivered parcels sent by CVE
          $values['delivery_ts'] = $event['event_ts'];
          if($signed_by) {
              $values['signed_by'] = $signed_by;
          }
          if($service) {
              $values['service'] = $service;
          }
          if($received_by) {
              $values['received_by'] = $received_by;
          }
          if($received_address) {
              $values['received_address'] = $received_address;
          }
          logi( "update_tracking_events DELIVERED, courier : ".$service);
        }
        else {
            logi('ship24_helper - not a CVE sender.');
        }
      }



      //var_dump($estimated_delivery_ts);
      //exit();
      $tracking = $ci->trackings->get_by_tracking_number($tracking_number);
      $st = false;
      if(is_null($tracking)) {
        $st = $ci->trackings->create($values);
        $tracking =$ci->trackings->get_by_tracking_number($tracking_number);
      }
      else   {
        if ($values['api_ts'] > $tracking->api_ts) {
          $st = $ci->trackings->update($tracking->id, $values);
        }
        else {
          $st = $ci->trackings->update($tracking->id, array('estimated_delivery_ts' => $estimated_delivery_ts));
        }
        $tracking =$ci->trackings->get_by_pk($tracking->id);

      }
      if($st) {
        logi( "update_tracking_events : ".print_r($values, true));
      }

 /////////EXTRA
      if($values['tag'] == 'delivered') {

        $is_cve_the_sender = $ci->shipments->get_is_cve_the_sender($tracking_number);

        $delivery_confirmation_message_count = $ci->campaign_messages->get_non_error_message_count_by_custom_key_value(Shipments::DELIVERY_CONFIRMATION_CAMPAIGN_MESSAGE_CUSTOM_KEY, $tracking_number);
        if($delivery_confirmation_message_count > 0 || !$is_cve_the_sender ) {
          //already sent
          logi("update_tracking_events - delivery_confirmation_message_count: $delivery_confirmation_message_count, is_cve_the_sender: $is_cve_the_sender");

        }
        $delay_sec = abs (time() -   $tracking->delivery_ts);
        $days_since_delivery = intval($delay_sec/ (24*60*60));
        if($days_since_delivery  >= 5) {
            logi("update_tracking_events: too old delivery date: $days_since_delivery Days");

        }

        if($is_cve_the_sender && $delivery_confirmation_message_count <= 0  && $days_since_delivery < 5) {
          $order_id = $ci->shipments->get_order_id_by_tracking_number($tracking_number);
          if($order_id) {
            $campaign_message_id = ship24_send_delivery_confirmation_mail($order_id, $tracking_number);

            if($campaign_message_id) {
              $custom_values = array( 'custom_key' => Shipments::DELIVERY_CONFIRMATION_CAMPAIGN_MESSAGE_CUSTOM_KEY, 'custom_value' => $tracking_number);
              $ci->campaign_messages->update($campaign_message_id, $custom_values);
            }

          }

        }
      }

      /////////END of extra

    }

  }



  if(isset($o['metadata']) && isset($o['metadata']['topic']) && $o['metadata']['topic'] == 'tracking/pod') {
    ship24_process_pod_events($o);
  }

  logi( "update_tracking_events ended.");
}

function ship24_process_pod_events($o) {
  $ci = & get_instance();
  $ci->load->model('trackings');
  $ci->load->model('shipments');
  $ci->load->model('campaign_messages');


  logi("ship24_process_pod_events POD: ".print_r($o, true));
  $tracking_number = "";
  $content_type = "";
  $download_url = "";
  if(isset($o['tracker']) && isset($o['tracker']['trackingNumber'])) {
    $tracking_number = $o['tracker']['trackingNumber'];
  }
  if(isset($o['data']) && isset($o['data']['content'])) {
    if(isset($o['data']['content']['type'])) {
      $content_type = $o['data']['content']['type'];
    }
    if(isset($o['data']['content']['downloadUrl'])) {
      $download_url = $o['data']['content']['downloadUrl'];
    }
  }


  logi("ship24_process_pod_events: tracking number - $tracking_number | $content_type | $download_url ");

  if(!$tracking_number || !$content_type || !$download_url) {
    logi("ship24_process_pod_events No valid tracking number or content type or download URL: $tracking_number, $content_type, $download_url ");
    return;
  }




  $is_cve_the_sender = $ci->shipments->get_is_cve_the_sender($tracking_number);
  if(!$is_cve_the_sender) {
    logi('ship24_process_pod_events - not a CVE sender.');
    return;
  }
  $delivery_confirmation_message_count = $ci->campaign_messages->get_non_error_message_count_by_custom_key_value(Shipments::DELIVERY_CONFIRMATION_CAMPAIGN_MESSAGE_CUSTOM_KEY, $tracking_number);
  if($delivery_confirmation_message_count > 0) {
    //already sent
    logi('ship24_process_pod_events - already sent.');
    return;
  }

  $tracking = $ci->trackings->get_by_tracking_number($tracking_number);
  if(is_null($tracking)) {
    throw new Exception("ship24_process_pod_events: no tracker found: $tracking_number");
  }

  $ci->trackings->update($tracking->id, array('content_type'=>$content_type, 'pod_url' => $download_url));
    logi("ship24_process_pod_events - added POD url to tracker -  $tracking_number.");


  $order_id = $ci->shipments->get_order_id_by_tracking_number($tracking_number);
  if(!$order_id) {
    logi("ship24_process_pod_events - Something failed: no Order ID found for $tracking_number.");
    return;
  }

  try {

    $arr = @explode("/", $content_type);
    $ext = "pdf";
    if(count($arr) > 1) {
      $ext = $arr[1];
    }
  $required_attachment_name = "pod-$order_id-$tracking_number.$ext";

/* PRESERVE
    $campaign_message_id = ship24_send_delivery_confirmation_mail($order_id, $tracking_number, $required_attachment_name);

    if($campaign_message_id) {
      $custom_values = array( 'custom_key' => Shipments::DELIVERY_CONFIRMATION_CAMPAIGN_MESSAGE_CUSTOM_KEY, 'custom_value' => $tracking_number);
      $ci->campaign_messages->update($campaign_message_id, $custom_values);
    }
*/

    ship24_upload_pod_to_fixably($order_id, $tracking_number, $download_url, $required_attachment_name);


  }
  catch (Exception $e) {
    loge( 'ship24_process_pod_events - Error while scheduling delivery confirmation mail'.$e->getMessage());
  }
}


function ship24_send_delivery_confirmation_mail($order_id, $tracking_number, $required_attachment_name="") {
  $ci = & get_instance();
  $ci->load->model('trackings');
  $ci->load->model("orders");
  $ci->load->model("shipments");
  $ci->load->model('users');
  $ci->load->model('settings');
  $ci->load->helper('campaign');



  $tracking = $ci->trackings->get_by_tracking_number($tracking_number);
  if(is_null($tracking)) {
    throw new Exception("ship24_send_delivery_confirmation_mail: no tracker found: $tracking_number");

  }

//  $customer_id = $ci->orders->get_customer_id($order_id);

  $customer_id = 1030;
 if(ENVIRONMENT == "production") {
   $customer_id = 2488;
 }




  $message_template_id = $ci->settings->get_value(Settings::DELIVERY_CONFIRMATION_TEMPLATE_ID);
  if(!$message_template_id) {
    throw new Exception("ship24_send_delivery_confirmation_mail: No confirmation mail template found.");
  }



  $sender = get_next_agent_user();


  $from_name =   $sender->first_name;
  $from_email = $sender->email;
  $is_scheduled = false;
  $schedule_date = date('Y-m-d');
  $schedule_hour = get_default_schedule_hour();
  $campaign_id = get_one_one_campaign_id($sender->id, $sender->first_name, $from_name,  $from_email, $is_scheduled, $schedule_date, $schedule_hour);


/*
  $href_url = ""; //https://www.fedex.com/en-in/tracking.html
  $code_and_name = ship24_get_outbound_courier_code_and_name($tracking_number);
  if($code_and_name['code'] == 'ups') {
    $href_url = "https://www.ups.com/track?track=yes&trackNums=$tracking_number&loc=en_US&requester=ST/trackdetails";
  }
  else {
    $href_url = $ci->config->item('crm_base_url'). "auth/tracking/".$tracking->id;

  }
  */
  $href_url = $ci->config->item('crm_base_url'). "auth/tracking/".$tracking->id;
//  $tracking_href= $href_url ?  "<a href=\"$href_url\" target=\"_blank\">$tracking_number</a>" : $tracking_number;
  $tracking_href =  "<a href=\"$href_url\" target=\"_blank\">$tracking_number</a>";

  $enquiry_ids= array();
  $key_val_assoc = array(
    '[[delivery_date]]' => utc_to_london_formatted_dmy($tracking->delivery_ts),
    '[[delivery_time]]' => utc_to_london_formatted_hi($tracking->delivery_ts),
    '[[delivery_address]]' => $tracking->received_address,
    '[[signed_by]]' => $tracking->signed_by,
    '[[courier]]' => $tracking->service,
    '[[receiver_name]]' => $tracking->received_by,
    '[[tracking_number_hyperlinked]]' => $tracking_href,
    '[[tracking_number]]' => $tracking_number,
    '[[order_number]]' => $order_id

  );
//  var_dump($key_val_assoc);


  $attachment_location = "";
  if($required_attachment_name) {
    $attachment_location = $ci->config->item('crm_base_url').'auth/pod/'.$tracking_number.'/'.$required_attachment_name;

  }


  $ret = create_campaign_message($campaign_id, $message_template_id, array($customer_id), $enquiry_ids, $sender->id, $key_val_assoc, $attachment_location);

  if(!empty($ret['invalid_email_errors']) || !empty($ret['invalid_customer_ids']) ) {
    $error_message = 'ship24_send_delivery_confirmation_mail: Something failed: '.@implode(", ", array_merge($ret['invalid_email_errors'], $ret['invalid_customer_ids']));
    throw new Exception($error_message);

  }

  if(count($ret['campaign_message_id_assoc']) <= 0) {
    $error_message = "ship24_send_delivery_confirmation_mail: Something failed: could not send the  email.";
    throw new Exception($error_message);
  }
  $arr = $ret['campaign_message_id_assoc'][0];
  $campaign_message_id = $arr['campaign_message_id'];
  logi("ship24_send_delivery_confirmation_mail scheduled: attachment location = $attachment_location  $tracking_number  campaign message ID: $campaign_message_id.");
  return $campaign_message_id;
}

function ship24_upload_pod_to_fixably($order_id, $tracking_number, $file_url, $required_file_name) {
  $ci = & get_instance();
  $ci->load->helper('fixably');

  // application/pdf

  $content = @file_get_contents($file_url);

	if ($content === FALSE) {
		throw new Exception('ship24_upload_pod_to_fixably: No file/url found.');
	}
  $temp_pod_file_path = get_temp_file_path($tracking_number, $required_file_name);

  @file_put_contents($temp_pod_file_path, $content);
  fixably_attach_order_file($order_id, $temp_pod_file_path);
 logi("ship24_upload_pod_to_fixably: Done uploading to Fixably ~ temp_pod_file_path: $temp_pod_file_path, Download url: $file_url, required_file_name: $required_file_name");
}

/*

{
"data": {
"trackings": [
{
"tracker": {
"trackerId": "26148317-7502-d3ac-44a9-546d240ac0dd",
"trackingNumber": "9400115901047177598206",
"shipmentReference": "c6e4fef4-a816-b68f-4024-3b7e4c5a9f81",
"clientTrackerId": "3fa99515-3ca0-4901-85bb-056ee016799b",
"isSubscribed": true,
"isTracked": true,
"createdAt": "2021-03-10T05:13:00.000Z"
},
"shipment": {
"shipmentId": "f4f888d7-d140-423f-9a48-e0689d27e098",
"statusCode": "delivery_delivered",
"statusCategory": "delivery",
"statusMilestone": "delivered",
"originCountryCode": "US",
"destinationCountryCode": "CN",
"delivery": {
"estimatedDeliveryDate": "2021-03-04T18:00:00",
"courierEstimatedDeliveryDate": {
"from": "2021-03-04T17:00:00",
"to": "2021-03-04T18:00:00"
},
"service": null,
"signedBy": null
},
"trackingNumbers": [
{
"tn": "9400115901047177598206"
},
{
"tn": "9400111202544843610364"
}
],
"recipient": {
"name": null,
"address": null,
"postCode": "94901",
"city": null,
"subdivision": null
}
},
"events": [
{
"eventId": "ee8ebe96-4eae-4a91-9a99-8f3afa6a0f46",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400111202544843610364",
"status": "Delivered to the addressee",
"occurrenceDatetime": "2021-03-04T17:12:57",
"order": 9,
"location": "SAN RAFAEL, CA 94901",
"sourceCode": "usps-tracking",
"courierCode": "us-post",
"statusCode": "delivery_delivered",
"statusCategory": "delivery",
"statusMilestone": "delivered"
},
{
"eventId": "ee8ebe96-4eae-4a91-9a99-8f3afa6a00ja",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400111202544843610364",
"status": "Out for Delivery",
"occurrenceDatetime": "2021-03-04T10:12:57",
"order": 8,
"location": "SAN RAFAEL, CA 94901",
"sourceCode": "usps-tracking",
"courierCode": "us-post",
"statusCode": "delivery_out_for_delivery",
"statusCategory": "delivery",
"statusMilestone": "out_for_delivery"
},
{
"eventId": "ee8ebe96-4eae-4a91-9a99-8f3afa6a0765",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400111202544843610364",
"status": "Arrived at Hub, Your item arrived at the hub.",
"occurrenceDatetime": "2021-03-04T06:12:57",
"order": 7,
"location": "SAN RAFAEL, CA 94901",
"sourceCode": "usps-tracking",
"courierCode": "us-post",
"statusCode": null,
"statusCategory": null,
"statusMilestone": "in_transit"
},
{
"eventId": "ee8ebe96-4eae-4a91-9a99-8f3afa6a0f67",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400111202544843610364",
"status": "Processed Through Regional Facility",
"occurrenceDatetime": "2021-03-03T17:12:57",
"order": 6,
"location": "LOS ANGELES CA INTERNATIONAL DISTRIBUTION CENTER",
"sourceCode": "usps-tracking",
"courierCode": "us-post",
"statusCode": null,
"statusCategory": null,
"statusMilestone": "in_transit"
},
{
"eventId": "ee8ebe96-4eae-4a91-9a99-8f3afa6a0f24",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400111202544843610364",
"status": "Arrived at Regional Facility",
"occurrenceDatetime": "2021-03-03T15:38:57",
"order": 5,
"location": "LOS ANGELES CA INTERNATIONAL DISTRIBUTION CENTER",
"sourceCode": "usps-tracking",
"courierCode": "us-post",
"statusCode": null,
"statusCategory": null,
"statusMilestone": "in_transit"
},
{
"eventId": "5adff7f7-c370-4026-9ff5-2ff4156ff2ff",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400115901047177598206",
"status": "Flight Departure",
"occurrenceDatetime": "2021-03-02T23:24:50",
"order": 4,
"location": "Beijing airport",
"sourceCode": "china-post-tracking",
"courierCode": "cn-post",
"statusCode": null,
"statusCategory": null,
"statusMilestone": "in_transit"
},
{
"eventId": "918c20dc-9a9b-4588-bf62-ded9761d9621",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400115901047177598206",
"status": "Dispatched from Office of Exchange",
"occurrenceDatetime": "2021-03-02T22:23:41",
"order": 3,
"location": "Beijing",
"sourceCode": "china-post-tracking",
"courierCode": "cn-post",
"statusCode": null,
"statusCategory": null,
"statusMilestone": "in_transit"
},
{
"eventId": "b8dabe5f-1022-41c5-ad3a-8c8e4aacc965",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400115901047177598206",
"status": "Departure from Local Sorting Center",
"occurrenceDatetime": "2021-03-02T19:24:57",
"order": 2,
"location": "Beijing",
"sourceCode": "china-post-tracking",
"courierCode": "cn-post",
"statusCode": null,
"statusCategory": null,
"statusMilestone": "in_transit"
},
{
"eventId": "ee8ebe96-4eae-4a91-9a99-6f3afa6a0f45",
"trackingNumber": "9400111202544843610364",
"eventTrackingNumber": "9400115901047177598206",
"status": "Package Received",
"occurrenceDatetime": "2021-03-02T15:38:57",
"order": 1,
"location": "Beijing",
"sourceCode": "china-post-tracking",
"courierCode": "cn-post",
"statusCode": null,
"statusCategory": "transit",
"statusMilestone": "in_transit"
}
],
"statistics": {
"timestamps": {
"infoReceivedDatetime": "2021-03-02T15:38:57",
"inTransitDatetime": "2021-03-02T15:38:57",
"outForDeliveryDatetime": "2021-03-04T10:12:57",
"failedAttemptDatetime": null,
"availableForPickupDatetime": null,
"exceptionDatetime": null,
"deliveredDatetime": "2021-03-04T17:12:57"
}
}
}
]
}
}*/
