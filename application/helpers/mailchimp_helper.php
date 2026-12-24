<?php


/*
* Created on Nov 10, 2023
*
* www.bispark.com
*
*/
/*
function refresh_mc_campaigns ( $api_ts=0) {
$ci = & get_instance();
$ci->load->model('mc_campaigns');

logi( "refresh_mc_campaigns  started: ".date('d/m/Y h:i:s', $api_ts));

$send_ts_from = $api_ts > 0 ? $api_ts : $ci->mc_campaigns->get_latest_api_ts();


$resp = fetch_mc_campaigns($send_ts_from);

if(!$resp || !isset($resp->campaigns)) {
throw new Exception ("Something failed, error while fetching mailchimp campaigns : ".print_r($resp, true));
}

$total_items = 0;

foreach ($resp->campaigns as $campaign) {
$values = array();
$values['campaign_id'] = $campaign->campaign_id;
$values['title'] = $campaign->title;
$values['api_ts'] = strtotime($campaign->send_time);

$o = $ci->mc_campaigns->get_by_campaign_id($values['campaign_id']);
$id = false;
if(is_null($o)) {
$id = $ci->mc_campaigns->create($values);
}
else {
$ci->mc_campaigns->update_by_campaign_id($o->id, $values);
$id = $o->id;
}

if($id) {
$total_items++;
}
}



logi( "refresh_mc_campaigns  ended: $total_items");

return $total_items;

}
*/

function fetch_mc_campaigns ($offset, $count, $sort_col, $sort_order, $send_ts_from = 0, $send_ts_to=0) {
  $ci = & get_instance();


  $api_url = $ci->config->item('mailchimp_api_url')."campaigns";
  $args = "status=sent&fields=campaigns.settings.title,campaigns.settings.subject_line,campaigns.id,campaigns.send_time,total_items&offset=$offset&count=$count";

  //$args = "status=sent&offset=$offset&count=$count";

  if($send_ts_from > 0) {
    $since_send_time = date("c", $send_ts_from);
    $args .= "&since_send_time=$since_send_time";
  }

  if($send_ts_to > 0) {
    $before_send_time = date("c", $send_ts_to);
    $args .= "&before_send_time=$before_send_time";
  }

  if($sort_col) {
    $args .= "&sort_field=$sort_col";
  }

  if($sort_order) {
    $args .= "&sort_dir=$sort_order";
  }
  $ws_url = $api_url."?".$args;
  $api_label = $ci->config->item('mailchimp_api_label');
  $api_key = $ci->config->item('mailchimp_api_key');
  $header= array();
  $data= array();
  $is_put = false;

  return json_decode(curl($ws_url, $header, $data, $is_put, $api_label, $api_key));
}

function fetch_mc_campaign_sent_to ($campaign_id, $offset, $count) {

  $ci = & get_instance();


  $api_url = $ci->config->item('mailchimp_api_url')."reports/$campaign_id/sent-to";
  $args = "count=$count&offset=$offset&fields=sent_to.email_address,sent_to.open_count,total_items";


  $ws_url = $api_url."?".$args;
  $api_label = $ci->config->item('mailchimp_api_label');
  $api_key = $ci->config->item('mailchimp_api_key');
  $header= array();
  $data= array();
  $is_put = false;

  return json_decode(curl($ws_url, $header, $data, $is_put, $api_label, $api_key));


}



function get_mc_campaign_info ($campaign_id) {

  $ci = & get_instance();


  $api_url = $ci->config->item('mailchimp_api_url')."campaigns/$campaign_id";
  $args = "fields=settings.title, settings.subject_line";


  $ws_url = $api_url."?".$args;
  $api_label = $ci->config->item('mailchimp_api_label');
  $api_key = $ci->config->item('mailchimp_api_key');
  $header= array();
  $data= array();
  $is_put = false;

  return json_decode(curl($ws_url, $header, $data, $is_put, $api_label, $api_key));


}


function export_customer_to_mc ($customer_id, $set_unsubscribed = false) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $customer = $ci->customers->get_by_pk($customer_id);
  if(is_null($customer) ||  !$customer->email) {
    throw new Exception ("Something failed, no customer ($customer_id) found or email not set. ");
  }


  $subscriber_hash = md5(strtolower($customer->email));
  $account_type = get_customer_grade($customer->account_type);

  $api_url = $ci->config->item('mailchimp_api_url')."lists/".$ci->config->item('mailchimp_audience_id')."/members/$subscriber_hash";
  $ws_url = $api_url."?skip_merge_validation=true";
  $data_arr = array (
    "email_address"=>$customer->email,
  //  "status_if_new"=>"subscribed",
    //  "status"=>$customer->subscribed == VALUE_YES? "subscribed" : "unsubscribed",
    "merge_fields" => array(
      "FNAME"=>ucwords_null($customer->first_name),
      "LNAME"=>ucwords_null($customer->last_name),
      //"PHONE"=>$customer->phone,
      'COMPNAME'=>ucwords_null($customer->company),
      "GRADE" => $account_type->label,
      "MERCEDES"=> $customer->mercedes ? 'YES': 'NO',
      "MAN"=> $customer->man ? 'YES': 'NO',
      "VOLVO"=> $customer->volvo ? 'YES': 'NO',
      "DAF"=> $customer->daf ? 'YES': 'NO',
      "RENAULT"=> $customer->renault ? 'YES': 'NO',
      "IVECO"=> $customer->iveco ? 'YES': 'NO',
      "SCANIA"=> $customer->scania ? 'YES': 'NO',
      "TYPE" => $customer->customer_type, "LEAD"=>$customer->lead,
      'ACCOUNTREV'=> $customer->account_review_completed == VALUE_YES?  'YES': 'NO',
      "WELCOMED"=> $customer->welcome_call_completed == VALUE_YES?  'YES': 'NO',
      "ACTREVDATE" => $customer->account_review_ts > 0 ? date('d/m/Y', $customer->account_review_ts): 'NA',
      "WELCOMDATE" => $customer->welcome_call_ts > 0 ? date('d/m/Y', $customer->welcome_call_ts): 'NA')

    );
    if($set_unsubscribed) {
      $data_arr["status"] = "unsubscribed";
    }
    else {
      //$data_arr["status_if_new"] = "subscribed";
      $data_arr["status"] = "subscribed";
    }
    if($customer->phone) {
      $data_arr["merge_fields"]["PHONE"] = $customer->phone;
    }

    //loge ("LEN EMAIL {$customer->email} ".strlen($customer->email));
    //loge ("LEN PHONE {$customer->phone} ".strlen($customer->phone));


    $api_label = $ci->config->item('mailchimp_api_label');
    $api_key = $ci->config->item('mailchimp_api_key');
    $header= array();
    $is_put = true;



    $resp = json_decode(curl($ws_url, $header, json_encode($data_arr), $is_put, $api_label, $api_key));



    if(!$resp || !isset($resp->id)) {
      throw new Exception ("Something failed, error while importing mailchimp contact ($customer->email): ".print_r($resp, true));
    }

    return $resp;
  }


  function get_mc_insights ($email) {
    $ci = & get_instance();



    $subscriber_hash = md5(strtolower($email));

    $api_url = $ci->config->item('mailchimp_api_url')."lists/".$ci->config->item('mailchimp_audience_id')."/members/$subscriber_hash";
    $ws_url = $api_url;
    $api_label = $ci->config->item('mailchimp_api_label');
    $api_key = $ci->config->item('mailchimp_api_key');
    $header= array();
    $data= array();
    $is_put = false;

    $resp = json_decode(curl($ws_url, $header, $data, $is_put, $api_label, $api_key));

    if(!$resp || !isset($resp->id)) {
      throw new Exception ("Something failed, error while fetching insights ($email): ".print_r($resp, true));
    }

    return $resp;
  }

  function list_mc_open_activites($email, $offset=0, $per_page=1 ) {
    $ci = & get_instance();



    $subscriber_hash = md5(strtolower($email));

    //&activity_filters=open
    $api_url = $ci->config->item('mailchimp_api_url')."lists/".$ci->config->item('mailchimp_audience_id')."/members/$subscriber_hash/activity-feed";
    $ws_url = "$api_url?count=$per_page&offset=$offset&activity_filters=open,click,sent";

    $api_label = $ci->config->item('mailchimp_api_label');
    $api_key = $ci->config->item('mailchimp_api_key');
    $header= array();
    $data= array();
    $is_put = false;

    $resp = json_decode(curl($ws_url, $header, $data, $is_put, $api_label, $api_key));
    //var_dump($resp);
    //exit();

    if(!$resp || !isset($resp->list_id)) {
      throw new Exception ("Something failed, error while fetching list_mc_open_activites ($email): ".print_r($resp, true));
    }

    $o =  new StdClass;
    $o->open_activities = $resp->activity;
    $o->per_page = $per_page;
    $o->offset = $offset;

    return $o;

  }
  function update_unsubscription_status_from_mc_response ($email, $mc_resp) {
    $ci = & get_instance();
    $ci->load->helper('subscription');

    if(!$mc_resp || !isset($mc_resp->status)) {
      return false;
    }
    if($mc_resp->status == 'subscribed') {
      set_subscribed($email);
    }
    else {
      set_unsubscribed($email);
    }
    return true;

  }



  function refresh_campaign_notes ($send_ts = 0) {
    $ci = & get_instance();
    $ci->load->model('settings');
    logi( "refresh_campaign_notes  started: ");

    if($send_ts > 0) {
      $ci->settings->set_value(Settings::MAX_MC_CAMPAIGN_SEND_TS, $send_ts);
    }


    $offset = 0;
    $count = 1000;
    $sort_col = "send_time";
    $sort_order = "DESC";
    $send_ts_from = $ci->settings->get_value(Settings::MAX_MC_CAMPAIGN_SEND_TS);
    logi( "refresh_campaign_notes:  send_ts_from: ". utc_to_london_formatted_dmyhi( $send_ts_from));
    $mc_campaigns = fetch_mc_campaigns($offset, $count, $sort_col, $sort_order, $send_ts_from);

    logi( "refresh_campaign_notes:  fetch_mc_campaigns: ". print_r($mc_campaigns, true));



    $sent_to_items_per_page = 50;
    if(!$mc_campaigns || !isset($mc_campaigns->campaigns) || !$mc_campaigns->campaigns) {
      return 0;
    }
    foreach ($mc_campaigns->campaigns as $campaign) {

      $page = 0;
      $resp = fetch_mc_campaign_sent_to ($campaign->id, $page*$sent_to_items_per_page, $sent_to_items_per_page);
      if(!$resp || empty($resp->sent_to)) {
        logi( "refresh_campaign_notes  fetch_mc_campaign_sent_to:  page - $page ".print_r($resp, true));
        continue;
      }

      logi( "refresh_campaign_notes  fetch_mc_campaign_sent_to: Total emails".$resp->total_items);

      //removed@22.07.2026

    //  _create_mc_campaign_note($campaign, $resp->sent_to);

      $n_pages = ceil($resp->total_items/$sent_to_items_per_page);

      for($page = 1; $page < $n_pages; $page++) {

        $resp = fetch_mc_campaign_sent_to ($campaign->id, $page*$sent_to_items_per_page, $sent_to_items_per_page);
        if(!$resp || empty($resp->sent_to)) {
          logi( "refresh_campaign_notes  fetch_mc_campaign_sent_to:  page - $page ".print_r($resp, true));
          continue;
        }
        _create_mc_campaign_note($campaign, $resp->sent_to);

      }

    }

    if(!empty($mc_campaigns->campaigns)) {
      $max_mc_campaign_send_ts = strtotime($mc_campaigns->campaigns[0]->send_time);
      //var_dump(date("c", $max_mc_campaign_send_ts));
      $ci->settings->set_value(Settings::MAX_MC_CAMPAIGN_SEND_TS, $max_mc_campaign_send_ts);
      logi( "refresh_campaign_notes  set MAX_MC_CAMPAIGN_SEND_TS: ".$max_mc_campaign_send_ts);
    }

    logi( "refresh_campaign_notes  ended ");
    return count($mc_campaigns->campaigns);
  }

  function _create_mc_campaign_note($mc_campaign,  $campaign_recipients) {
    $ci = & get_instance();
    $ci->load->model('customers');
    $ci->load->model('notes');
    $ci->load->model('customer_campaign_notes');


    logi( "_create_mc_campaign_note  called. campaign_recipients ".print_r($campaign_recipients, true));
    foreach ($campaign_recipients as $recipient) {
      $customer = $ci->customers->get_by_email($recipient->email_address, array('id'));
      if(is_null($customer)) {
        logi( "_create_mc_campaign_note, no such customer ".$recipient->email_address);
        continue;
      }
      if($ci->customer_campaign_notes->get_is_campaign_note_exists($customer->id, $mc_campaign->id)) {
        logi( "_create_mc_campaign_note, NOTE already exists. Campaign: {$mc_campaign->settings->title} ".$recipient->email_address);
        continue;
      }


      $values = array();
      $values['callback_required'] =  VALUE_NO;
      $values['welcome_call'] =  VALUE_NO;
      $values['lapsed_call'] =  VALUE_NO;
      $values['marketing_call'] =  VALUE_YES;
      $values['customer_id'] = $customer->id;
      $values['note_type'] = 	Notes::TYPE_CAMPAIGN;
      $values['user_id'] = get_mailchimp_user_id();

      $send_ts = strtotime($mc_campaign->send_time);

      $values['text'] = $mc_campaign->settings->title ? $mc_campaign->settings->title: $mc_campaign->settings->subject_line;
      $values['text'] = $values['text']." Sent @".utc_to_london_formatted_dmyhi($send_ts);
      $values['marketing_call_ts'] = 	$send_ts;



      $note_id = $ci->notes->create($values);
      logi( "_create_mc_campaign_note, note added.  note ID:  $note_id  ".print_r($values, true));
      if($note_id) {
        $id = $ci->customer_campaign_notes->create(array('campaign_id'=>$mc_campaign->id, 'customer_id'=>$customer->id, 'note_id' =>$note_id ));
        logi( "_create_mc_campaign_note, customer_campaign_note ID:  $id");

      }
    }
  }
