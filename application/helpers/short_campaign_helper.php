<?php
/*
* Created on October 25, 2024
*
* www.bispark.com
*
*/


function get_customer_id_by_phone ($phone) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $id = $ci->customers->get_customer_id_by_phone($phone);
  if(is_null($id)) {
    $id =  $ci->customers->get_customer_id_by_phone_approx($phone);
  }
  return $id;

}
function get_enquiry_id_by_phone ($phone) {
  $ci = & get_instance();
  $ci->load->model('enquiries');
  $id = $ci->enquiries->get_enquiry_id_by_phone($phone);
  if(is_null($id)) {
    $id =  $ci->enquiries->get_enquiry_id_by_phone_approx($phone);
  }
  return $id;

}


function get_contact_id_by_phone ($phone) {
  $ci = & get_instance();
  $ci->load->model('contacts');
  $id = $ci->contacts->get_contact_id_by_phone($phone);
  if(is_null($id)) {
    $id =  $ci->contacts->get_contact_id_by_phone_approx($phone);
  }
  return $id;

}

function get_one_one_short_campaign_id($user_id, $user_first_name,  $from_name,  $from_phone, $is_scheduled, $schedule_date, $schedule_hour) {

  $ci = & get_instance();
  $ci->load->model('short_campaigns');
  $ci->load->helper('template');

  $values = array();
  $values['from_phone'] = $from_phone;
  $values['from_name'] = $from_name;

  if(!$values['from_phone'] ) {
    //should be based on message_type_id
    $values['from_phone'] = $ci->config->item('default_short_message_sender_phone');
  }
  if(!$values['from_name']) {
    $values['from_name'] =  $ci->config->item('default_short_message_sender_name');
  }


  $values['message_template_id'] = get_excluded_message_template_id();
  $values['status_id'] = MESSAGE_STATUS_PENDING;
  if($is_scheduled) {
    $values['schedule_hour'] = $schedule_hour;
    $values['schedule_date'] = $schedule_date;
  }

  $short_campaign_id = $ci->short_campaigns->get_one_one_campaign_id ($user_id, $values['from_phone'],$values['from_name'], $values['status_id'], $schedule_hour,  $schedule_date);



  if(is_null($short_campaign_id)) {
    $values['user_id'] = $user_id;
    $values['type_id'] = CAMPAIGN_TYPE_ONE_ONE;

    $values['name'] = 'one-2-one-short | '. $user_first_name;
    $short_campaign_id = $ci->short_campaigns->create($values);
  }
  //else {
  //  $ci->short_campaigns->update($short_campaign_id, $values);

//  }
  return $short_campaign_id;
}


function get_welcome_short_campaign_id ($message_type_id, $message_template_id, $sender_id="") {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->model('short_campaigns');

  $values = array();

  $values['message_template_id'] = $message_template_id;
  $values['status_id'] = MESSAGE_STATUS_PENDING;
  $values['user_id'] = get_user_id();
  $values['type_id'] = CAMPAIGN_TYPE_WELCOME;

  $date_str = date('Y-m-d H:i:s');
  $values['name'] = "Welcome Short Message - $date_str";



  $values['from_phone'] =  ($message_type_id == MESSAGE_TYPE_MMS) ?
   $ci->config->item('short_code_phone') : $ci->config->item('default_whatsapp_sender_phone');
  /*
  $values['from_phone'] =  ($message_type_id == MESSAGE_TYPE_MMS) ?
   $ci->config->item('default_short_message_sender_phone') : $ci->config->item('default_whatsapp_sender_phone');
*/


  $values['from_name'] = get_first_name();
  $values['note'] = "";

  if($sender_id) {
    $sender = $ci->users->get_by_pk($sender_id);
    $values['from_name'] = ucwords_null($sender->first_name. " ".($sender->last_name ? $sender->last_name : ''));

  }


  $values['schedule_date'] = date('Y-m-d');
  $values['schedule_hour'] = get_default_schedule_hour();

  $short_campaign_id = $ci->short_campaigns->create ($values);
  if(!$short_campaign_id) {
    throw new Exception ("Error while creating welcome campaign.");
  }
  return $short_campaign_id;
}


function get_followup_short_campaign_id ($message_type_id, $message_template_id,  $part_number, $note = "") {
  $ci = & get_instance();
  $ci->load->model('short_campaigns');

  $values = array();
  $values['message_template_id'] = $message_template_id;
  $values['status_id'] = MESSAGE_STATUS_PENDING;
  $values['user_id'] = get_user_id();
  $values['type_id'] = CAMPAIGN_TYPE_FOLLOWUP;

  $values['name'] = "follow-up: ".$part_number;
  $values['note'] = $note;


  $values['from_phone'] =  ($message_type_id == MESSAGE_TYPE_MMS) ?
   $ci->config->item('short_code_phone') : $ci->config->item('default_whatsapp_sender_phone');


/*
   $values['from_phone'] =  ($message_type_id == MESSAGE_TYPE_MMS) ?
    $ci->config->item('default_short_message_sender_phone') : $ci->config->item('default_whatsapp_sender_phone');
*/

  $values['from_name'] = get_first_name();

  $short_campaign_id = $ci->short_campaigns->create ($values);
  if(!$short_campaign_id) {
    throw new Exception ("Error while creating followup campaign.");
  }
  return $short_campaign_id;
}

function create_short_campaign_message ($message_type_id, $short_campaign_id, $message_template_id, $customer_id, $enquiry_id, $key_val_assoc) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('enquiries');
  $ci->load->model('message_templates');
  $ci->load->model('short_messages');
  $ci->load->model('short_campaign_messages');
  $ci->load->model('customer_short_messages');
  $ci->load->model('enquiry_short_messages');

  $ci->load->helper('template');

  $values = array();

  $values['message_type_id'] = $message_type_id;

  $values['from_phone'] =  ($message_type_id == MESSAGE_TYPE_MMS) ?
   $ci->config->item('short_code_phone') : $ci->config->item('default_whatsapp_sender_phone');

/*
   $values['from_phone'] =  ($message_type_id == MESSAGE_TYPE_MMS) ?
    $ci->config->item('default_short_message_sender_phone') : $ci->config->item('default_whatsapp_sender_phone');

*/



  $values['to_phone'] = '';
  $values['to_name'] = '';
  $receiver_first_name = "";
  $receiver_last_name = "";
  $receiver_company = "";
  $entity_type = '';

  if($customer_id) {
    $entity_type = 'customer';
    $customer = $ci->customers->get_by_pk($customer_id, array('phone', 'first_name', 'last_name', 'company'));
    $values['to_phone'] = $customer->phone;
    $values['to_name'] = $customer->first_name;
    $receiver_first_name = $customer->first_name;
    $receiver_last_name = $customer->last_name;
    $receiver_company = $customer->company;
  }
  else if($enquiry_id) {
    $entity_type = 'enquiry';
    $enquiry = $ci->enquiries->get_by_pk($enquiry_id, array('phone', 'contact_name',  'company'));
    $values['to_phone'] = $enquiry->phone;
    $values['to_name'] = $enquiry->contact_name;
    $receiver_first_name = $enquiry->contact_name;
    $receiver_company = $enquiry->company;
  }
  if(!$entity_type) {
    throw new Exception ("Error while creating message, invalid customer/enquiry details.");
  }

  if(!$values['to_phone']) {
    throw new Exception ("Error while creating message, phone number missing.");
  }
  $values['status_id'] = MESSAGE_STATUS_PENDING;


  $message_template = $ci->message_templates->get_by_pk($message_template_id);


  $to_email=""; //keep this blank to avoid inserting unsubscribe link
  $sender_id="";



  if($message_type_id == MESSAGE_TYPE_WHATSAPP && get_is_twilio_template($message_template->content)) {
       $content_variables = get_template_variables_and_values($receiver_first_name, $receiver_last_name, $receiver_company,$to_email, $sender_id, $key_val_assoc,$customer_id);
       $values['content_variables'] = json_encode($content_variables);
       $values['content'] = $message_template->content;
  }
  else {
    $values['content_variables'] = json_encode(array());
    $values['content'] =  get_variables_substituted( $message_template->content, $receiver_first_name, $receiver_last_name, $receiver_company,$to_email, $sender_id, $key_val_assoc);
    if($entity_type == 'customer') {
       $values['content'] =  get_product_term_vehicle_make_substituted($values['content'], $customer_id);
     }
  }




  $short_message_id = $ci->short_messages->create($values);

  if(is_null($short_message_id)) {
    throw new Exception ("Error while creating message.");
  }

  $ci->short_campaign_messages->create_if_not_exists($short_campaign_id, $short_message_id);

  if($entity_type == 'customer') {
    $ci->customer_short_messages->create_if_not_exists($customer_id, $short_message_id);
  }
  else if($entity_type == 'enquiry') {
    $ci->enquiry_short_messages->create_if_not_exists($enquiry_id, $short_message_id);
  }

}

function create_customer_short_campaign_note($short_campaign, $short_message, $send_ts) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('short_campaigns');
  $ci->load->model('notes');




  logi( "create_customer_short_campaign_note  called. campaign_recipient ".$short_message->to_phone);


  $values = array();
  $values['callback_required'] =  VALUE_NO;
  $values['welcome_call'] = VALUE_NO;
  $values['lapsed_call'] =  VALUE_NO;
  $values['marketing_call'] = VALUE_NO;
  $values['cloudtalk_call'] = VALUE_NO;
  $values['note_type'] = 	Notes::TYPE_NONE;



  if( $short_campaign->type_id == CAMPAIGN_TYPE_FOLLOWUP ) {
    $values['callback_required'] =  VALUE_YES;
  }
  else {
  //these notes will become a alert in customer overview screen
    $values['marketing_call'] = VALUE_YES;
    $values['marketing_call_ts'] = 	$send_ts;
    $values['note_type'] = 	Notes::TYPE_CAMPAIGN;
  }


  $values['customer_id'] = $short_message->customer_id;
  $values['user_id'] = $short_campaign->user_id;



  $values['text'] =  $short_campaign->name;
  if($short_campaign->note) {
    $values['text'] = $values['text']. ' - '.$short_campaign->note.". ";
  }
  $values['text'] = $values['text']." Sent @".utc_to_london_formatted_dmyhi($send_ts);


  $note_id = $ci->notes->create($values);
  if($values['note_type'] != 	Notes::TYPE_CAMPAIGN) {
    $ci->customers->update($short_message->customer_id, array('latest_note_ts'=>time()));
  }
  logi( "create_customer_short_campaign_note, note added.  note ID:  $note_id  ".print_r($values, true));

}

function create_enquiry_short_campaign_note($short_campaign, $short_message, $send_ts) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('enquiry_notes');

  logi( "create_enquiry_short_campaign_note  called. campaign_recipient ".$short_message->to_phone);


  $values = array();
  $values['callback_required'] =  VALUE_YES;
  $values['enquiry_id'] = $short_message->enquiry_id;
  $values['user_id'] = $short_campaign->user_id;



  $values['text'] =  $short_campaign->name; /*$campaign_message->subject;*/
  if($short_campaign->note) {
    $values['text'] = $values['text']. ' - '.$short_campaign->note.". ";
  }
  $values['text'] = $values['text']." Sent @".utc_to_london_formatted_dmyhi($send_ts);


  $note_id = $ci->enquiry_notes->create($values);

  logi( "create_enquiry_short_campaign_note, note added.  note ID:  $note_id  ".print_r($values, true));

}



function process_short_campaigns ($message_type_id, $campaign_type_ids, $limit) {
  $ci = & get_instance();
  $ci->load->model("short_campaigns");
  $ci->load->model("short_messages");
  $ci->load->model("short_campaign_messages");
  $ci->load->library("twilio_util");
  $ci->load->helper('template');

  $short_campaign_id="";

 logi("process_short_campaigns: started");

  $processing_messages = $ci->short_messages->list_records( 0, '', 'created',  'asc', $message_type_id, $short_campaign_id, array(MESSAGE_STATUS_PROCESSING), $campaign_type_ids);



  foreach ($processing_messages as $short_message) {

    $elapsed_time_secs = time() - strtotime(mysql_date_to_utc($short_message->modified, $ci->config->item('MYSQL_TZ_OFFSET')));
    //10 minutes

    if($elapsed_time_secs > 10*60) {
      $ci->short_messages->update($short_message->id, array('status_id'=> MESSAGE_STATUS_ERROR, 'error'=> "Something failed, giving up after 10 minutes."));


      if($short_message->short_campaign_id) {
        _update_short_campaign_status_completed($short_message->message_type_id, $short_message->short_campaign_id);
      }
      if($short_message->type_id ==  CAMPAIGN_TYPE_WELCOME && $short_message->customer_id) {
        update_customer_welcome_mms_status($short_message->customer_id, MESSAGE_STATUS_ERROR);
      }

    }
  }

  $short_campaign_id="";
  $pending_messages = $ci->short_messages->list_records( 0, $limit, 'created',  'asc', $message_type_id, $short_campaign_id, array(MESSAGE_STATUS_PENDING), $campaign_type_ids);

//var_dump($pending_messages);
  foreach ($pending_messages as $short_message) {

    //$shedule_ts = strtotime($short_message->schedule_date ? $short_message->schedule_date : 0) + $short_message->schedule_hour * 60*60;

    $shedule_ts = get_ts_from_london_ymd_h($short_message->schedule_date, $short_message->schedule_hour);
    $now = time();
    if($shedule_ts > $now) {
      //var_dump("\n".$short_message->schedule_date);
      //var_dump($short_message->schedule_hour);
      // var_dump(date('d/m/Y H:i', $shedule_ts));
      continue;
    }

    //check once again (parallel/slow process issue, some other process might have changed the status to processing)
    if($ci->short_messages->get_status_id($short_message->id) != MESSAGE_STATUS_PENDING) {
      continue;
    }


    $ci->short_messages->update($short_message->id, array('status_id'=> MESSAGE_STATUS_PROCESSING));
    if($short_message->short_campaign_id) {
      $ci->short_campaigns->update($short_message->short_campaign_id, array('status_id'=> MESSAGE_STATUS_PROCESSING));
    }
    if($short_message->type_id ==  CAMPAIGN_TYPE_WELCOME && $short_message->customer_id) {

      update_customer_welcome_mms_status($short_message->customer_id, MESSAGE_STATUS_PROCESSING);

    }





    $from_phone = get_short_code_from_phone($short_message->from_phone);
    $from_name =  $short_message->from_name;
    $to_phone = $short_message->to_phone;
    $message = $short_message->content;
    $content_sid = "";

    $content_variables_json = $short_message->content_variables;

    if(get_is_twilio_template($short_message->content)) {
      $content_sid = $short_message->content;
    }
    //var_dump($content_variables_json);
  //  var_dump($content_sid);

    $media_urls =  get_short_message_media_urls($short_message);


//$media_urls = array();




    $ret = ($message_type_id == MESSAGE_TYPE_MMS) ?
    $ci->twilio_util->mms ($from_phone, $to_phone, $message, $media_urls):
    $ci->twilio_util->whatsapp ($from_phone, $to_phone, $message, $media_urls, $content_sid, $content_variables_json);


    if(!$ret->error) { //success

      try {
        $ci->db->reconnect();
        if(!$ci->db->conn_id) {
          $ci->load->database();
          logi( 'short_campaign_helper: load -> database');
        }
        else {
            logi( 'short_campaign_helper: reconnect success');
        }
      }
      catch (Exception $e) {
      		echo $e->getMessage();
      		loge( 'short_campaign_helper - Error in reconnect'.$e->getMessage());
      }



      $status = $ret->record->status == "sent" ? MESSAGE_STATUS_SENT : MESSAGE_STATUS_QUEUED;
      $ci->short_messages->update($short_message->id, array('status_id'=> $status, 'message_ts'=> ($ret->record->api_ts > 0 ? $ret->record->api_ts: time()),
      'sid' => $ret->record->sid,
      'content' => $ret->record->content,
      'api_ts' =>  $ret->record->api_ts));

      if($short_message->type_id ==  CAMPAIGN_TYPE_WELCOME) {
        if($status == MESSAGE_STATUS_SENT && $short_message->customer_id) {
          //queued is not recored as the status is already processing.
            update_customer_welcome_mms_status($short_message->customer_id, /*$status*/MESSAGE_STATUS_SENT);
        }
      }

      if($status == MESSAGE_STATUS_SENT) {
        //removed@22.07.2026
        /*$short_campaign = $ci->short_campaigns->get_by_pk($short_message->short_campaign_id);

        if($short_campaign->type_id !=  CAMPAIGN_TYPE_ONE_ONE) {
          if($short_message->customer_id) {
              create_customer_short_campaign_note($short_campaign, $short_message, time());
          }
          else if($short_message->enquiry_id) {
              create_enquiry_short_campaign_note($short_campaign, $short_message, time());
          }
        }*/

      }
    }
    else {
      loge('short_campaign_helper - Error while sending sms '.$ret->error);
      $ci->short_messages->update($short_message->id, array('status_id'=> MESSAGE_STATUS_ERROR, 'error'=>'Something failed.'.$ret->error));

    }
    if($short_message->short_campaign_id) {
      _update_short_campaign_status_completed($message_type_id, $short_message->short_campaign_id);

    }


  }

}

function update_customer_welcome_mms_status ($customer_id, $campaign_message_status) {
  $ci = & get_instance();
  $ci->load->model('customers');

  $ci->customers->update($customer_id, array('welcome_mms_status' => $campaign_message_status, 'welcome_mms_ts' => time()));

}



function _update_short_campaign_status_completed($message_type_id, $short_campaign_id) {
  $ci = & get_instance();
  $ci->load->model("short_messages");
  $ci->load->model("short_campaigns");


  if($short_campaign_id) {

    $n_pending_processing = $ci->short_messages->count_records($message_type_id, $short_campaign_id, array(MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PENDING, MESSAGE_STATUS_PROCESSING));

    if($n_pending_processing <= 0) {
      $ci->short_campaigns->update($short_campaign_id, array('status_id'=> MESSAGE_STATUS_COMPLETED));
    }

  }

}
function get_short_code_from_phone($from_phone) {
  $ci = & get_instance();
  if($from_phone ==  $ci->config->item('short_code_phone')) {
    return $ci->config->item('short_code_name');
  }
  return $from_phone;

}

function clear_customer_welcome_mms_status($short_campaign_id, $customer_id, $type_id='') {
  $ci = & get_instance();
  $ci->load->model("customers");
  $ci->load->model("short_campaigns");

  if(!$type_id && $short_campaign_id) {
      $type_id =  $ci->short_campaigns->get_type_id($short_campaign_id);
  }


//not required for lapsed emails as we do not store laped email status
  if($type_id == CAMPAIGN_TYPE_WELCOME) {
    $ci->customers->update($customer_id, array('welcome_mms_status' => MESSAGE_STATUS_NONE, 'welcome_mms_ts' => 0));
  }


}
