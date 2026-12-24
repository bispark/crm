<?php
/*
* Created on October 30, 2024
*
* www.bispark.com
*
*/


function get_twilio_error_statuses() {
  return array('failed', 'undelivered', 'canceled');
}
function get_twilio_success_statuses() {
  return array('delivered', 'sent', 'partially_delivered', 'received', 'read');
}

/*
function refresh_twilio() {
refresh_twilio_messages ();
refresh_queued_messages();
}
*/

function refresh_queued_messages () {
  $ci = & get_instance();
  $ci->load->model('short_messages');
  $ci->load->model("short_campaigns");
  $ci->load->library("twilio_util");
  $ci->load->helper('short_campaign');

  logi( "refresh_queued_messages  started.");

  $sids = $ci->short_messages->list_queued_sids();
  if(!empty($sids)) {
    foreach ($sids as $sid) {
      logi( "refresh_queued_messages: $sid");
      $ret = $ci->twilio_util->find_by_sid($sid);
      if($ret->error) {
        logi( "ERROR - refresh_queued_messages: $sid ".$ret->error);
        continue;
      }
      $status = "";
      if(in_array ($ret->record->status, get_twilio_success_statuses()) ) {
        $ci->short_messages->update_by_sid($sid, array('status_id' => MESSAGE_STATUS_SENT, 'content'=>$ret->record->content));
        $status = MESSAGE_STATUS_SENT;
      }
      else if( in_array($ret->record->status, get_twilio_error_statuses()) ) {
        $ci->short_messages->update_by_sid($sid, array('status_id' => MESSAGE_STATUS_ERROR, 'error' => $ret->record->status, 'content'=>$ret->record->content ));
        $status = MESSAGE_STATUS_ERROR;
      }
      if(!$status || $status != MESSAGE_STATUS_SENT) {
        continue;
      }
      $short_message = $ci->short_messages->get_detailed_short_message($sid);

      if($short_message->type_id ==  CAMPAIGN_TYPE_WELCOME && $short_message->customer_id) {
        update_customer_welcome_mms_status($short_message->customer_id, MESSAGE_STATUS_SENT);
      }

      //removed@22.07.2026
      /*
      $short_campaign = $ci->short_campaigns->get_by_pk($short_message->short_campaign_id);
      if($short_campaign->type_id !=  CAMPAIGN_TYPE_ONE_ONE) {
        if($short_message->customer_id) {
          create_customer_short_campaign_note($short_campaign, $short_message, time());
        }
        else if($short_message->enquiry_id) {
          create_enquiry_short_campaign_note($short_campaign, $short_message, time());
        }
      }
      */
    }

  }
  logi( "refresh_queued_messages  ended.");

}

function refresh_twilio_messages ($api_ts=0, $called_from_webservice = true) {
  $ci = & get_instance();
  $ci->load->model('short_messages');
  $ci->load->library("twilio_util");
  logi( "refresh_twilio_messages  started.");

  $api_ts_latest = $api_ts > 0 ? $api_ts : $ci->short_messages->get_latest_api_ts(); //DO NOT USE +1
  $ymd_from = date('Y-m-d: H:i:s', $api_ts_latest);


  $limit = 0; //NO LIMIT
  $n_messages = 0;
  $ret = $ci->twilio_util->list_messages($api_ts_latest, $limit);

  if($ret->error) {
    throw new Exception($ret->error);
  }

  foreach ($ret->records  as $twilio_record) {
    create_short_message_from_twilio_record ($twilio_record, $called_from_webservice);
    //var_dump($twilio_record);
    $n_messages++;
  }

  logi( "refresh_twilio_messages  ended: $ymd_from #messages $n_messages");

  return $n_messages;

}

function create_short_message_from_twilio_record ($twilio_record, $called_from_webservice = true) {
  $ci = & get_instance();
  $ci->load->model('short_messages');
  $ci->load->model('customers');
  $ci->load->model('enquiries');
  $ci->load->model('customer_short_messages');
  $ci->load->model('enquiry_short_messages');
  $ci->load->model('short_campaign_messages');
  $ci->load->helper('short_campaign');


  if(!$twilio_record || !isset($twilio_record->sid) || !$twilio_record->sid) {
    loge("create_short_message_from_twilio_record: invalid message, no SID defined");
    return;
  }


  $short_message = $ci->short_messages->get_by_sid($twilio_record->sid);
  if(!is_null($short_message)) {
    loge("create_short_message_from_twilio_record: message SID already exists");

    _create_or_update_short_message_attachment_record($short_message->id, $twilio_record, $called_from_webservice);
    return;
  }

  $is_inbound =  $twilio_record->direction == 'inbound';

  $values = array();
  $values['status_id'] = '';
  if($is_inbound) {
    $values['status_id'] = MESSAGE_STATUS_RECEIVED;
  }
  else if(in_array ($twilio_record->status, get_twilio_success_statuses()) ) {
    $values['status_id'] = MESSAGE_STATUS_SENT;
  }
  else if( in_array($twilio_record->status, get_twilio_error_statuses()) ) {
    $values['status_id'] = MESSAGE_STATUS_ERROR;
    $values['error'] = $twilio_record->status;
  }


  if(!$values['status_id']) {
    loge("create_short_message_from_twilio_record: message status is neither SENT/ERROR nor RECEIVED, discarding");
    return;
  }
  $values['sid'] = $twilio_record->sid;
  $values['content'] = $twilio_record->content;
  $values['message_ts'] = $twilio_record->api_ts;
  $values['api_ts'] = $twilio_record->api_ts;
  $values['message_type_id'] = MESSAGE_TYPE_MMS;
  if(str_starts_with($twilio_record->from, 'whatsapp:') || str_starts_with($twilio_record->to, 'whatsapp:')) {
    $values['message_type_id'] = MESSAGE_TYPE_WHATSAPP;
  }

  $values['from_phone'] = str_replace('whatsapp:','', $twilio_record->from);
  $values['to_phone'] = str_replace('whatsapp:','', $twilio_record->to);

  $values['is_read'] = $is_inbound ?  VALUE_NO : VALUE_YES;
  $short_message_id = $ci->short_messages->create($values);


  if(is_null($short_message_id )) {
    loge("create_short_message_from_twilio_record: error while inserting message.");
    return;
  }
  if($values['message_type_id'] == MESSAGE_TYPE_WHATSAPP) {
    $excluding_id = $short_message_id;
    $last_message_ts = $ci->short_messages->latest_message_ts_from_phone($values['from_phone'], $excluding_id);
    $time_lapsed = time() - $last_message_ts;
    if($time_lapsed >= 30) {
        _post_to_im($short_message_id);
    }

  }

  _create_or_update_short_message_attachment_record($short_message_id, $twilio_record, $called_from_webservice);



  $entity_phone = $is_inbound ? $values['from_phone'] : $values['to_phone'];

  $entity_id = get_customer_id_by_phone($entity_phone);
  if($entity_id) {
    $ci->customer_short_messages->create_if_not_exists($entity_id, $short_message_id);
  }
  else {
    $entity_id = get_enquiry_id_by_phone($entity_phone);
    if($entity_id) {
      $ci->enquiry_short_messages->create_if_not_exists($entity_id, $short_message_id);
    }

  }
  //for sent messages
  if(!$is_inbound) {
    $admin_user = get_admin_user();
    if(!$admin_user) {
      return;
    }
    //create sent messages
    $from_name = $admin_user->first_name;
    $schedule_date = date('Y-m-d', $twilio_record->api_ts);
    $schedule_hour = date('H', $twilio_record->api_ts);
    $short_campaign_id = get_one_one_short_campaign_id($admin_user->id, $admin_user->first_name, $from_name,  $values['from_phone'], false, $schedule_date, $schedule_hour);
    $ci->short_campaign_messages->create_if_not_exists($short_campaign_id, $short_message_id);
  }


}

function _create_or_update_short_message_attachment_record ($short_message_id, $twilio_record, $called_from_webservice = true) {
  $ci = & get_instance();
  $ci->load->model('short_message_attachments');

  foreach ($twilio_record->media_files as $media_file_o) {

    $dest_file_name =   $media_file_o['sid'].".".$media_file_o['file_extension'];
    $dest_folder = get_sm_attachment_folder($short_message_id);

    $dest_file_path = $dest_folder.$dest_file_name;
    $dest_file_path = str_replace("\0", "", $dest_file_path);

    try {

      if($called_from_webservice) {
        if (!file_exists($dest_folder)) {
          if(!@mkdir($dest_folder, 0770, true)) {
            throw new Exception("Could not create $dest_folder");
          }
        }
        @file_put_contents($dest_file_path, $media_file_o['media_content']);
      }
      else {
        _file_put_contents_ws ($dest_file_path, $media_file_o);
      }


    }
    catch (Exception $excep) {
      loge("_create_or_update_short_message_attachment_record: ".$excep->getMessage()) ;
    }


    if (!file_exists($dest_file_path) || !is_file($dest_file_path)) {
      loge("_create_or_update_short_message_attachment_record: could not create attachment file: $dest_file_path ");
      continue;
    }
    $short_message_attachment_id = $ci->short_message_attachments->create_if_not_exists($short_message_id, $dest_file_name, $media_file_o['content_type']);
    //if(str_starts_with($media_file_o['content_type']. 'image')) {
      //post_to_im ($short_message_attachment_id);
  //  }
  }
}

function _file_put_contents_ws ($dest_file_path, $media_file_o) {
  $ci = & get_instance();
  $ws_url = $ci->config->item('crm_base_url')."auth/file_put_content";
  $post_array = array('media_content' => $media_file_o['media_content'],  'dest_file_path' => $dest_file_path);

  $resp = json_decode(curl($ws_url, array(), $post_array));

  if(!$resp ) {
    throw new Exception( "Error while calling file_put_content web service: ".print_r($dest_file_path, true));
  }
  if($resp->status == "error") {
    throw new Exception( $resp->status->error_message);
  }

}

function _post_to_im ($short_message_id) {
  $ci = & get_instance();
  $ci->load->helper('im');
/*
  $whatsapp_icon_url = IMAGE_URL."whatsapp.png";
  $whatsapp_icon = "<img src=\"$whatsapp_icon_url\" width=\"60px\" />";
  $message = im_encode_html_image("$whatsapp_icon <img  style=\"width:300px;\" src=\"$thumbnail_url\" alt =\"whatsapp image\" />");
*/

  $href_url = site_url('short_message/view_message/'.$short_message_id);
  $whatsapp_icon_url = IMAGE_URL."whatsapp.png";
  $whatsapp_icon = "<img src=\"$whatsapp_icon_url\" width=\"60px\" />";
  $message = im_encode_html_image("$whatsapp_icon <a   href=\"$href_url\" alt =\"whatsapp message\" ><i  class=\"bi bi-arrow-up-right-square\"></i> </a>");


  im_post_to_group ("service chat", $message);

}
