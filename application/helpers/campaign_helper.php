<?php
/*
* Created on February 16, 2024
*
* www.bispark.com
*
*/


function get_campaign_recipient_emails ($emails_str) {
  return $emails_str ? array_filter(preg_split( '/(,|\n|\s)/', $emails_str)) : array();
}
function get_campaign_recipient_user_ids ($emails) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('enquiries');

  $customer_ids = array();
  $enquiry_ids = array();

  foreach ($emails as $email) {
    $customer = $ci->customers->get_by_email($email, array('id'));
    if(!is_null($customer)) {
      $customer_ids[] = $customer->id;
    }
    else {
      $enquiry = $ci->enquiries->get_by_email($email, array('id'));
      if(!is_null($enquiry)) {
        $enquiry_ids[] = $enquiry->id;
      }

    }
  }
  return array ('customer_ids'=>$customer_ids, 'enquiry_ids' =>$enquiry_ids);
}

function get_unsubscribe_link($to_email = "") {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('enquiries');
  $ci->load->model('contacts');
  if($to_email) {
    $entity_id = $ci->customers->get_customer_id($to_email);
    $entity_type = "c";
    if(!$entity_id) {
      $entity_id = $ci->enquiries->get_enquiry_id($to_email);
      $entity_type = "e";
    }
    if(!$entity_id) {
      $entity_id = $ci->contacts->create_if_not_exists($to_email);
      $entity_type = "a";
    }
    if($entity_id) {
      $arg = encode_number($entity_type, $entity_id) ;
      return '<a target="_blank" href="'.site_url('auth/unsubscribe/'.$arg).'">Unsubscribe</a>';
    }
  }
  return '';
}

function append_campaign_tracker ($message_id, $cont) {
  return $cont." "._get_campaign_tracker_link($message_id);
}
function remove_campaign_tracker ($message_id, $cont) {
  $link =  _get_campaign_tracker_link($message_id);
  return str_replace($link, '', $cont);
}
function create_welcome_campaign ($message_template_id, $sender_id="") {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->model('campaigns');

  $values = array();
  $values['user_id'] = get_user_id();

  $date_str = date('Y-m-d H:i:s');

  $values['name'] = "Welcome Email - $date_str";
  $values['note'] = "";
  $values['schedule_date'] = date('Y-m-d');
  $values['schedule_hour'] = get_default_schedule_hour();
  $values['message_template_id'] = $message_template_id;

  $values['from_name'] = ucwords_null(get_first_name(). " ".get_last_name());
  $values['from_email'] = get_email();
  /*
  $values['reply_to_name'] = $ci->config->item('campaign_reply_name');
  $values['reply_to_email'] = $ci->config->item('campaign_reply_email');
  */

  $values['reply_to_name'] =   $values['from_name'];
  $values['reply_to_email'] =   $values['from_email'];
  if($sender_id) {
    $sender = $ci->users->get_by_pk($sender_id);
    $values['from_name'] = ucwords_null($sender->first_name. " ".($sender->last_name ? $sender->last_name : ''));
    $values['from_email'] = $sender->email;
    $values['reply_to_name'] =   $values['from_name'];
    $values['reply_to_email'] =   $values['from_email'];

  }

  $values['type_id'] = CAMPAIGN_TYPE_WELCOME;
  $campaign_id = $ci->campaigns->create($values);
  return $campaign_id;
}


function create_lapsed_campaign ($message_template_id, $schedule_ymd="", $schedule_hr="", $stage="",  $sender_id="", $campaign_type=CAMPAIGN_TYPE_LAPSED_CUSTOMER) {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->model('campaigns');
  $values = array();
  $values['user_id'] = get_user_id();

  $date_str = date('Y-m-d H:i:s');

  $values['name'] = "";
  if($campaign_type == CAMPAIGN_TYPE_LAPSED_CUSTOMER) {
    $values['name'] = "Lapsed Customer ($stage) Email - $date_str";
  }
  else if($campaign_type == CAMPAIGN_TYPE_LAPSED_ENQUIRY) {
    $values['name'] = "Lapsed Enquiry  Email - $date_str";
  }
  else if($campaign_type == CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER) {
    $values['name'] = "Auto Lapsed Customer  - $date_str";
  }


  $values['note'] = "";
  $values['schedule_date'] =  $schedule_ymd ?  $schedule_ymd : date('Y-m-d');
  $values['schedule_hour'] = $schedule_hr? $schedule_hr : get_default_schedule_hour($campaign_type);
  $values['message_template_id'] = $message_template_id;

  $values['from_name'] = ucwords_null(get_first_name(). " ".get_last_name());
  $values['from_email'] = get_email();
  /*
  $values['reply_to_name'] = $ci->config->item('campaign_reply_name');
  $values['reply_to_email'] = $ci->config->item('campaign_reply_email');
  */

  $values['reply_to_name'] =   $values['from_name'];
  $values['reply_to_email'] =   $values['from_email'];
  if($sender_id) {
    $sender = $ci->users->get_by_pk($sender_id);
    $values['from_name'] = ucwords_null($sender->first_name. " ".($sender->last_name ? $sender->last_name : ''));
    $values['from_email'] = $sender->email;
    $values['reply_to_name'] =   $values['from_name'];
    $values['reply_to_email'] =   $values['from_email'];

  }

  $values['type_id'] = $campaign_type;
  $campaign_id = $ci->campaigns->create($values);
  return $campaign_id;
}

function create_campaign_message($campaign_id, $message_template_id, $customer_ids=array(), $enquiry_ids=array(), $sender_id="", $key_val_assoc = array(), $attachment_location="") {
  $force_create = true;
  return create_or_update_campaign_messages($campaign_id, $message_template_id, $customer_ids, $enquiry_ids, $sender_id, $key_val_assoc, $attachment_location, $force_create);
}

/*NOTE: will overwrite if we use this one-one-campaign  */
function create_or_update_campaign_messages($campaign_id, $message_template_id, $customer_ids=array(), $enquiry_ids=array(), $sender_id="", $key_val_assoc = array(), $attachment_location="", $force_create = false) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('enquiries');
  $ci->load->model('campaigns');
  $ci->load->model('campaign_messages');
  $ci->load->model('customer_messages');
  $ci->load->model('enquiry_messages');
  $ci->load->model('message_templates');
  $ci->load->helper('template');
  $ci->load->helper('subscription');

  $message_template = $ci->message_templates->get_by_pk($message_template_id);

  $invalid_email_errors = array();
  $invalid_customer_ids = array();
  $campaign_message_id_assoc = array();

  $CUSTOMER = 1; $ENQUIRY = 2;

  $id_assoc = array();
  foreach ($customer_ids as $id) {
    $customer = $ci->customers->get_by_pk($id, array('id', 'first_name', 'last_name', 'company', 'email'));
    if(is_null($customer)) {
      $invalid_email_errors[] = "Customer with ID# $id not found.";
      $invalid_customer_ids[] = $id;
      continue;
    }
    if(!$customer->email) {
      $invalid_email_errors[] = "No email address defined for the customer with ID# $id.";
      $invalid_customer_ids[] = $id;
      continue;
    }
    $is_unsubscribed = get_is_email_unsubscribed($customer->email);
    if($is_unsubscribed) {
      $invalid_email_errors[] = $customer->email." is unsubscribed.";
      $invalid_customer_ids[] = $customer->id;
      continue;

    }

    $id_assoc[] = array('type' => $CUSTOMER,  'entity' =>  $customer);
  }
  foreach ($enquiry_ids as $id) {
    $enquiry = $ci->enquiries->get_by_pk($id, array('id', 'contact_name',  'company', 'email'));
    if(is_null($enquiry)) {
      $invalid_email_errors[] = "Enquiry with ID# $id not found.";
      $invalid_customer_ids[] = $id;
      continue;
    }

    if(!$enquiry->email) {
      $invalid_email_errors[] = "No email address defined for the enquiry with ID# $id";
      $invalid_customer_ids[] = $id;
      continue;
    }


    $is_unsubscribed = get_is_email_unsubscribed($enquiry->email);
    if($is_unsubscribed) {
      $invalid_email_errors[] = $enquiry->email. " is unsubscribed.";
      $invalid_customer_ids[] = $id;
      continue;
    }
    $id_assoc[] = array( 'type' => $ENQUIRY, 'entity'=>$enquiry);
  }

  foreach ($id_assoc as $o) {


    $values_cm = array();
    $values_cm['campaign_id'] = $campaign_id;

    $values_cm['to_email'] = $o['entity']->email;
    $values_cm['to_name'] = "";

    $receiver_first_name = "";
    $receiver_last_name = "";
    $receiver_company = "";

    if ($o['type'] == $CUSTOMER) {
      $values_cm['to_name'] = ucwords_null( ($o['entity']->first_name ? $o['entity']->first_name: ''). " ". ($o['entity']->last_name ? $o['entity']->last_name : ''));
      $receiver_first_name = $o['entity']->first_name;
      $receiver_last_name = $o['entity']->last_name;
      $receiver_company = $o['entity']->company;
    }
    else if ($o['type'] == $ENQUIRY) {
      $values_cm['to_name'] = ucwords_null( $o['entity']->contact_name ? $o['entity']->contact_name: '');
      //$arr = @explode (" ", $o['entity']->contact_name);
      //$receiver_first_name = count($arr) >= 1 ? $arr[0] : $o['entity']->contact_name;
      //$receiver_last_name = count($arr) >= 2? $arr[1] : '';
      $receiver_first_name = $o['entity']->contact_name;
      $receiver_last_name = "";
      $receiver_company = $o['entity']->company;
    }



    $values_cm['subject'] = get_variables_substituted($message_template->subject,  $receiver_first_name, $receiver_last_name, $receiver_company,  $values_cm['to_email'], $sender_id, $key_val_assoc);
    if ($o['type'] == $CUSTOMER) {
        $values_cm['subject'] = get_product_term_vehicle_make_substituted($values_cm['subject'], $o['entity']->id);
    }

    $values_cm['attachment_location'] = $attachment_location;


    $values_cm['content'] =  get_product_substituted($message_template->content);
    $values_cm['content'] =  get_multiple_email_blocks_substituted($values_cm['content'], true);
    $values_cm['content'] =  get_multiple_email_blocks_substituted($values_cm['content'], false);

    $values_cm['content'] =  get_variables_substituted($values_cm['content'], $receiver_first_name, $receiver_last_name, $receiver_company, $values_cm['to_email'], $sender_id, $key_val_assoc);
    if ($o['type'] == $CUSTOMER) {
      $values_cm['content'] =  get_product_term_vehicle_make_substituted($values_cm['content'], $o['entity']->id);
    }

    $campaign_status_id = $ci->campaigns->get_status_id( $campaign_id);
    if($campaign_status_id != MESSAGE_STATUS_PENDING) {
      $invalid_email_errors[] = "Campaign status is invalid.";
      $invalid_customer_ids[] = $o['entity']->id;
      continue;
    }

    $campaign_message_id = "";
    if(!$force_create) {
      $campaign_message_id = $ci->campaign_messages->get_id_by_campaign_id_email($campaign_id, $o['entity']->email);
    }


    if($campaign_message_id) { //edit action
      $ci->campaign_messages->update($campaign_message_id, $values_cm);
    }
    else {
      $campaign_message_id = $ci->campaign_messages->create($values_cm);
      if ($o['type'] == $CUSTOMER) {
        $ci->customer_messages->create_if_not_exists($o['entity']->id, $campaign_message_id);
      }
      else if ($o['type'] == $ENQUIRY) {
        $ci->enquiry_messages->create_if_not_exists($o['entity']->id, $campaign_message_id);
      }

    }


    if($campaign_message_id) {
      if ($o['type'] == $CUSTOMER) {
          $campaign_message_id_assoc[] = array('campaign_message_id' => $campaign_message_id, 'customer_id' => $o['entity']->id);
      }

      $values_cm['content'] = append_campaign_tracker($campaign_message_id, $values_cm['content']);
      $ci->campaign_messages->update($campaign_message_id, array('content' => $values_cm['content'] ));
    }
  }
  return array('campaign_message_id_assoc'=> $campaign_message_id_assoc, 'invalid_email_errors' => $invalid_email_errors, 'invalid_customer_ids' => $invalid_customer_ids);
}

function create_customer_campaign_note($campaign_message, $send_ts) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('campaigns');
  $ci->load->model('notes');
  //$ci->load->model('customer_messages');




  logi( "create_customer_campaign_note  called. campaign_recipient ".$campaign_message->to_email);

  $campaign = $ci->campaigns->get_by_pk($campaign_message->campaign_id, array('user_id', 'type_id', 'name', 'note'));

  $values = array();
  $values['callback_required'] =  VALUE_NO;
  $values['welcome_call'] = VALUE_NO;
  $values['lapsed_call'] =  VALUE_NO;
  $values['marketing_call'] = VALUE_NO;
  $values['cloudtalk_call'] = VALUE_NO;
  $values['note_type'] = 	Notes::TYPE_NONE;

  if( $campaign->type_id == CAMPAIGN_TYPE_WELCOME ) {
    $values['welcome_call'] = VALUE_YES;
    $values['welcome_call_ts'] = 	$send_ts;
  }
  else if( $campaign->type_id == CAMPAIGN_TYPE_LAPSED_CUSTOMER ) {
    $values['lapsed_call'] = VALUE_YES;
    $values['lapsed_call_ts'] = 	$send_ts;
  }

  else if( $campaign->type_id == CAMPAIGN_TYPE_FOLLOWUP  ) {
    $values['callback_required'] =  VALUE_YES;
  }
  else {
  //these notes will become a alert in customer overview screen
    $values['marketing_call'] = VALUE_YES;
    $values['marketing_call_ts'] = 	$send_ts;
    $values['note_type'] = 	Notes::TYPE_CAMPAIGN;
  }

  //$customer_id = $ci->customer_messages->get_customer_id_by_message_id($campaign_message->id);
  $values['customer_id'] = $campaign_message->customer_id;
  $values['user_id'] = $campaign->user_id;



  $values['text'] =  $campaign->name; /*$campaign_message->subject;*/
  if($campaign->note) {
    $values['text'] = $values['text']. ' - '.$campaign->note.". ";
  }
  $values['text'] = $values['text']." Sent @".utc_to_london_formatted_dmyhi($send_ts);


  $note_id = $ci->notes->create($values);
  if($values['note_type'] != 	Notes::TYPE_CAMPAIGN) {
    $ci->customers->update($campaign_message->customer_id, array('latest_note_ts'=>time()));
  }
  logi( "create_customer_campaign_note, note added.  note ID:  $note_id  ".print_r($values, true));

}

function create_enquiry_campaign_note($campaign_message, $send_ts) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('campaigns');
  $ci->load->model('enquiry_notes');

  logi( "create_enquiry_campaign_note  called. campaign_recipient ".$campaign_message->to_email);

  $campaign = $ci->campaigns->get_by_pk($campaign_message->campaign_id, array('user_id', 'type_id', 'name', 'note'));

  $values = array();
  $values['callback_required'] =  VALUE_YES;
  $values['enquiry_id'] = $campaign_message->enquiry_id;
  $values['user_id'] = $campaign->user_id;



  $values['text'] =  $campaign->name; /*$campaign_message->subject;*/
  if($campaign->note) {
    $values['text'] = $values['text']. ' - '.$campaign->note.". ";
  }
  $values['text'] = $values['text']." Sent @".utc_to_london_formatted_dmyhi($send_ts);


  $note_id = $ci->enquiry_notes->create($values);

  logi( "create_enquiry_campaign_note, note added.  note ID:  $note_id  ".print_r($values, true));

}

function get_one_one_campaign_id($user_id, $user_first_name,  $from_name,  $from_email, $is_scheduled, $schedule_date, $schedule_hour) {

  $ci = & get_instance();
  $ci->load->model('campaigns');
  $ci->load->helper('template');

  $values = array();
  $values['from_email'] = $from_email;
  $values['from_name'] = $from_name;

  if(!$values['from_email'] ) {
    $values['from_email'] = $ci->config->item('webmaster_email');
  }
  if(!$values['from_name']) {
    $values['from_name'] =  $ci->config->item('application_name');
  }


  $values['reply_to_name'] = get_first_name(). " ".get_last_name();
  $values['reply_to_email'] = get_email();

  $values['message_template_id'] = get_excluded_message_template_id();
  $values['status_id'] = MESSAGE_STATUS_PENDING;
  if($is_scheduled) {
    $values['schedule_hour'] = $schedule_hour;
    $values['schedule_date'] = $schedule_date;
  }

  $campaign_id = $ci->campaigns->get_one_one_campaign_id ($user_id, $values['from_email']);



  if(is_null($campaign_id)) {
    $values['user_id'] = $user_id;
    $values['type_id'] = CAMPAIGN_TYPE_ONE_ONE;

    $values['name'] = 'one-2-one | '. $user_first_name;
    $campaign_id = $ci->campaigns->create($values);
  }
  else {
    $ci->campaigns->update($campaign_id, $values);

  }
  return $campaign_id;
}

function process_mail_campaign_types ($campaign_type_ids, $limit) {
  $ci = & get_instance();
  $ci->load->model("campaigns");
  $ci->load->model("campaign_messages");
  $ci->load->helper("automated");


  $campaign_id="";
  $customer_id="";


  $processing_messages = $ci->campaign_messages->list_records( 0, '', array('created'),  'asc', $campaign_id, array(MESSAGE_STATUS_PROCESSING), $campaign_type_ids);

  foreach ($processing_messages as $message) {
    $elapsed_time_secs = time() - strtotime(mysql_date_to_utc($message->modified, $ci->config->item('MYSQL_TZ_OFFSET')));
    //10 minutes

    if($elapsed_time_secs > 10*60) {
      $ci->campaign_messages->update($message->id, array('status_id'=> MESSAGE_STATUS_ERROR, 'error'=> "Something failed, giving up after 10 minutes."));
      _set_campaign_completed($message->campaign_id);

      if($message->type_id ==  CAMPAIGN_TYPE_WELCOME) {

        update_customer_welcome_email_status($message->customer_id, MESSAGE_STATUS_ERROR);
      }


    }
  }

  $pending_messages = $ci->campaign_messages->list_records( 0, $limit, array('schedule_date', 'schedule_hour'),  'asc', $campaign_id, array(MESSAGE_STATUS_PENDING), $campaign_type_ids);


  foreach ($pending_messages as $message) {

    //$shedule_ts = strtotime($message->schedule_date ? $message->schedule_date : 0) + $message->schedule_hour * 60*60;

    $shedule_ts = get_ts_from_london_ymd_h($message->schedule_date, $message->schedule_hour);

    //var_dump(date('Y-m-d H', $shedule_ts));

    $now = time();
    if($shedule_ts > $now) {
      //var_dump("\n".$message->schedule_date);
      //var_dump($message->schedule_hour);
      // var_dump(date('d/m/Y H:i', $shedule_ts));
      continue;
    }
    //check once again (parallel/slow process issue, some other process might have changed the status to processing)
    if($ci->campaign_messages->get_status_id($message->id) != MESSAGE_STATUS_PENDING) {
      continue;
    }

    $ci->campaign_messages->update($message->id, array('status_id'=> MESSAGE_STATUS_PROCESSING));
    $ci->campaigns->update($message->campaign_id, array('status_id'=> MESSAGE_STATUS_PROCESSING));

    if($message->type_id ==  CAMPAIGN_TYPE_WELCOME) {

      update_customer_welcome_email_status($message->customer_id, MESSAGE_STATUS_PROCESSING);

    }


    $from_email = $message->from_email;
    $from_name =  $message->from_name;



    $reply_to_email = $message->reply_to_email;
    $reply_to_name = $message->reply_to_name;

    $to_email = $message->to_email;

    $subject = $message->subject;
    $content = $message->content;
    $attachment_location = $message->attachment_location;

    $attachment_file = $attachment_location;
    /*try {
      if(is_url($attachment_location)) {
        $attachment_file = get_temp_attachment_file_path_from_url($attachment_location);
      }
    }
    catch (Exception $e) {
        loge( 'campaign_helper - Error while extracting attachment'.$e->getMessage());
    }*/

    //loge("process_campaigns_cont ".$content);


    $type = 'html';

    logi("campaign_helper: process_mail_campaign_types - FROM: $from_email, $from_name, SENDING mail to $to_email, subject: $subject,   attachment: $attachment_file");

    //var_dump("$from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $content, $type");

  //  $ret = "success";
  //if ( /*ENVIRONMENT != 'development'*/  ENVIRONMENT == 'production')  {
      $ret =  @send_mail($from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $content, $type, $attachment_file);

  //  }

    if($ret == "success") {
      logi("campaign_helper: process_mail_campaign_types - sent mail to $to_email");

 /* Method mysqli::ping() is deprecated since 8.4, because the reconnect feature has been removed in PHP 8.2 */
      /*try {
        $ci->db->reconnect();
        if(!$ci->db->conn_id) {
          $ci->load->database();
          logi( 'campaign_helper: process_mail_campaign_types - load -> database');
        }
        else {
            logi( 'campaign_helper: process_mail_campaign_types - reconnect success');
        }
      }
      catch (Exception $e) {
      		echo $e->getMessage();
      		loge( 'campaign_helper - Error in reconnect'.$e->getMessage());
      }*/




      $ci->campaign_messages->update($message->id, array('status_id'=> MESSAGE_STATUS_SENT, 'sent_ts'=>time()));

      if($message->customer_id) {
          update_customer_ref_90_days($message->customer_id);
      }

      if($message->type_id ==  CAMPAIGN_TYPE_WELCOME) {

        update_customer_welcome_email_status($message->customer_id, MESSAGE_STATUS_SENT);
      }
      if($message->type_id ==  CAMPAIGN_TYPE_LAPSED_CUSTOMER) {
        //we want to hide customers in the lapsed stage  after sending mails
        _update_customer_lapsed_email_timestamp($message->customer_id);
      }

      if($message->type_id ==  CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER) {
        //we want to hide customers in the lapsed stage  after sending mails
        _update_customer_auto_lapsed_email_timestamp($message->customer_id);
      }
      if($message->type_id ==  CAMPAIGN_TYPE_LAPSED_ENQUIRY) {
        //we want to retail eqnuiries in the lapsed stage even after sending mails
        _update_enquiry_lapsed_stage_timestamp($message->enquiry_id);
      }
      /* removed@22.07.2026
      if($message->type_id !=  CAMPAIGN_TYPE_ONE_ONE) {
        if($message->customer_id) {
            create_customer_campaign_note($message, time());
        }
        if($message->enquiry_id) {
            create_enquiry_campaign_note($message, time());
        }

      }
      */

    }
    else {
      loge("campaign_helper: process_mail_campaign_types -  ERROR sending mail to $to_email");
      $ci->campaign_messages->update($message->id, array('status_id'=> MESSAGE_STATUS_ERROR, 'error'=>'Something failed.'.$ret));

      if($message->type_id ==  CAMPAIGN_TYPE_WELCOME) {

        update_customer_welcome_email_status($message->customer_id, MESSAGE_STATUS_ERROR);
      }
    }
    _set_campaign_completed($message->campaign_id);

  }

}

function _set_campaign_completed( $campaign_id) {
  $ci = & get_instance();
  $ci->load->model("campaign_messages");
  $n_pending_processing = $ci->campaign_messages->count_records($campaign_id, array(MESSAGE_STATUS_DRAFT, MESSAGE_STATUS_PENDING, MESSAGE_STATUS_PROCESSING));

  if($n_pending_processing <= 0) {
    $ci->campaigns->update($campaign_id, array('status_id'=> MESSAGE_STATUS_COMPLETED));
  }
}


function _update_customer_lapsed_email_timestamp( $customer_id) {
  $ci = & get_instance();
  $ci->load->model("customers");
  $ci->customers->update($customer_id, array('lapsed_email_ts'=> time()));
}

function _update_customer_auto_lapsed_email_timestamp( $customer_id) {
  $ci = & get_instance();
  $ci->load->model("customers");

  $email_flow_template_id = $ci->customers->get_email_flow_template_id($customer_id);
  $ci->customers->update($customer_id, array('last_email_flow_email_ts'=> time(), 'last_email_flow_template_id' => $email_flow_template_id, 'email_flow_template_id' => 0,  'email_flow_schedule_date'=>null));
}
function _update_enquiry_lapsed_stage_timestamp( $enquiry_id) {
  $ci = & get_instance();
  $ci->load->model("enquiries");
  $ci->enquiries->update($enquiry_id, array('lapsed_stage_ts'=> time()));
}




function _get_campaign_tracker_link($message_id = "") {
  $arg = encode_number("m", $message_id);
  return '<img style="width:1px;height:1px;" alt="" src="'.site_url('auth/s/'.$arg).'"/>';
}

function before_delete_campaigns($campaign) {
  $ci = & get_instance();
  $ci->load->model("campaigns");
  $ci->load->model("campaign_messages");


  if($campaign->type_id != CAMPAIGN_TYPE_WELCOME) {
    return;
  }
  $customer_ids = $ci->campaign_messages->list_customer_ids($campaign->id);
  foreach ($customer_ids as $customer_id) {
    clear_customer_welcome_email_status($campaign->id, $customer_id, CAMPAIGN_TYPE_WELCOME);
  }
}
function clear_customer_welcome_email_status($campaign_id, $customer_id, $type_id='') {
  $ci = & get_instance();
  $ci->load->model("customers");
  $ci->load->model("campaigns");
  $ci->load->model("campaign_messages");

  if(!$type_id) {
      $type_id =  $ci->campaigns->get_type_id($campaign_id);
  }

//not required for lapsed emails as we do not store laped email status
  if($type_id == CAMPAIGN_TYPE_WELCOME) {
    $ci->customers->update($customer_id, array('welcome_email_status' => MESSAGE_STATUS_NONE, 'welcome_email_ts' => 0));
  }


}

function unset_skipped_campaigns() {
  $ci = & get_instance();
  $ci->load->model("customers");
  $ci->load->model("enquiries");
  $now = time();

  $ci->customers->unset_skipped_campaigns($now); //lapsed
  $ci->customers->unset_skipped_auto_lapsed_campaigns($now);
  $ci->enquiries->unset_skipped_campaigns($now);
}
