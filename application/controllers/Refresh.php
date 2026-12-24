<?php
/*
* Created on July 10, 2023
*
* Bispark Software Services
* www.bispark.com
*/

if (!defined('BASEPATH'))
exit ('No direct script access allowed');



class Refresh extends Base_Controller {

  function __construct()
  {
    parent::__construct();

  }
  function index() {
    //if (ENVIRONMENT == 'production') {
    //  exit();
    //  }
    logi( "webhook Fixably - called.");
    try {
      $header_arr = $this->input->request_headers();
      logi ("headers: ".print_r($header_arr, true));
      if(!isset($header_arr["Token"]) || $header_arr["Token"] != $this->config->item('fixably_webhook_secret')) {
        logi("Unauthorized access - Rejected");
        return respond_error("Unauthorized");
      }
      $body_arr = json_decode($this->input->raw_input_stream, true);
      logi ("BODY : ".print_r($body_arr, true));

      $entity_id = isset($body_arr['id']) ? $body_arr['id'] : '';
      $order_id = isset($body_arr['orderId']) ? $body_arr['orderId'] : '';


      if (!$entity_id) {
        loge("webhook Fixably - entity_id.");
        return respond_error("");
      }
      $action_name = $body_arr['action'];
      $entity_type = strtolower($header_arr["Payload-Type"]);

      $this->load->model('webhook_actions');
      $ret = $this->webhook_actions->create(array('action_name'=>$action_name, 'entity_type' =>$entity_type,'entity_id' =>$entity_id, 'order_id' =>$order_id));
      if(!$ret) {
        loge("webhook Fixably - did not create webhook_actions.");
      }
      logi( "webhook Fixably - ended.");
      respond_success();

    }
    catch (Exception $e) {
      loge( 'webhook Fixably - Error '.$e->getMessage());
      respond_error("refresh error");
    }

  }

  function ship24() {
    $this->load->helper('ship24');

    logi( "webhook Ship24 - called.");

    try {
      $header_arr = $this->input->request_headers();
      logi ("headers: ".print_r($header_arr, true));
      if(!isset($header_arr["Authorization"]) || $header_arr["Authorization"] != 'Bearer '.$this->config->item('ship24_webhook_secret')) {
        logi("Unautorized access - Rejected");
        return respond_error("Unauthorized");
      }
      $body_arr = json_decode($this->input->raw_input_stream, true);
      logi ("ship24 BODY : ".print_r($body_arr, true));

      if(isset($body_arr['trackings'])) {
        foreach ($body_arr['trackings'] as $k=>$o)  {
          update_tracking_events($o);
        }

      }



    }
    catch (Exception $e) {
      loge( 'webhook Ship24 - Error '.$e->getMessage());
      respond_error("refresh error");
    }
    logi( "webhook Ship24 - ended.");
    respond_success();

  }

  function mailchimp() {
    $this->load->model('unsubscriptions');
    $this->load->helper('subscription');

    logi( "webhook mailchimp - called.");

    try {

      if ($this->input->server('REQUEST_METHOD') === 'POST') {
        $type = $this->input->post('type', TRUE);
        $data = $this->input->post('data', TRUE);
        if(isset($data['merges']) && isset($data['merges']['EMAIL']) && $data['merges']['EMAIL']) {
          $email = $data['merges']['EMAIL'];
          $is_unsubscribed = get_is_email_unsubscribed($email);
          if($type == "subscribe") {
            if($is_unsubscribed) {
                $this->unsubscriptions->delete_by_email($email);
            }
          }
          else { //unsubscribe
            if (!$is_unsubscribed ) {
              $this->unsubscriptions->create(array('email'=>$email));
            }

          }
          logi ("$type :  {$data['merges']['EMAIL']}");

        }

      }

    }
    catch (Exception $e) {
      loge( 'webhook mailchimp - Error '.$e->getMessage());
      respond_error("refresh error");
    }
    logi( "webhook mailchimp - ended.");
    respond_success();
  }

  function leadinfo () {
    $this->load->helper('leadinfo');
    logi( "webhook leadinfo - called.");

    try {

      $body_arr_assoc = json_decode($this->input->raw_input_stream, true);
     logi("leadinfo body_arr: ".print_r(  $body_arr_assoc, true));
      if(!$body_arr_assoc || count($body_arr_assoc) < 1) {
        loge("leadinfo body_arr is empty ");
        throw new Exception('leadinfo body_arr is empty.');
      }

      update_leadinfo_details($body_arr_assoc);



    }
    catch (Exception $e) {
      loge( 'webhook leadinfo - Error '.$e->getMessage());
      respond_error("refresh error");
    }
    logi( "webhook leadinfo - ended.");
    respond_success();

  }

  function cloudtalk () {
    $this->load->model('live_calls');
    $this->load->helper('cloudtalk');
    logi( "webhook cloudtalk - called.");

    try {

      $header_arr = $this->input->request_headers();
      logi ("headers: ".print_r($header_arr, true));
      if(!isset($header_arr["token"]) || $header_arr["token"] != $this->config->item('cloudtalk_webhook_secret')) {
        logi("Unautorized access - Rejected");
        return respond_error("Unauthorized");
      }



      $body_assoc = json_decode($this->input->raw_input_stream, true);
      logi("cloudtalk body_assoc: ".print_r(  $body_assoc, true));

      $direction = isset($body_assoc['direction']) ? $body_assoc['direction'] : '';
      if($direction == 'outgoing') {
        loge("webhook cloudtalk - outgoing calls are of no interest.");
        return;
      }

      $values = array();

      $values['call_uuid'] = isset($body_assoc['call_uuid']) ? $body_assoc['call_uuid'] : '';
      $values['phone'] = isset($body_assoc['phone']) ? $body_assoc['phone'] : '';
      $values['event'] = isset($body_assoc['event']) ? $body_assoc['event'] : '';

      if (!$values['phone'] || !$values['event'] || !$values['call_uuid']) {
        loge("webhook cloudtalk - phone or event name or call_uuid missing: ".$values['phone']  ."|". $values['event']."|". $values['call_uuid']);
        return respond_error("");
      }





      if(isset($body_assoc['agent_first_name']) && $body_assoc['agent_first_name']) {
        $values['agent_first_name'] = $body_assoc['agent_first_name'];
      }
      if(isset($body_assoc['agent_last_name']) && $body_assoc['agent_last_name']) {
        $values['agent_last_name'] = $body_assoc['agent_last_name'];
      }
      if(isset($body_assoc['agent_email']) && $body_assoc['agent_email']) {
        $values['agent_email'] = $body_assoc['agent_email'];
      }



      if(isset($body_assoc['call_id']) && $body_assoc['call_id']) {
          $values['call_id'] = $body_assoc['call_id'];
      /*call id comes only during call_end event */
        cloudtalk_update_call_plus_form_call_id($body_assoc['call_uuid'], $body_assoc['call_id']);
      }

      $live_call = $this->live_calls->get_by_call_uuid($values['call_uuid']);

      if(is_null($live_call)) {
        $ret = $this->live_calls->create($values);
        if(!$ret) {
          logi("webhook cloudtalk : error while creating live call ".print_r(  $values, true));
        }

      }
      else {
        $this->live_calls->update($live_call->id, $values);
      }

    }
    catch (Exception $e) {
      loge( 'webhook cloudtalk - Error '.$e->getMessage());
      respond_error("refresh error");
    }
    logi( "webhook cloudtalk - ended.");
    respond_success();

  }

  function forminator () {
    $this->load->model('enquiries');
    $this->load->model('collection_request_stats');
    logi( "webhook forminator - called.");
    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      $body_arr = json_decode($this->input->raw_input_stream, true);
      logi ("forminator BODY : ".print_r($body_arr, true));

      if(!isset($body_arr["api_key"]) || $body_arr["api_key"] != $this->config->item('forminator_api_key')) {
        logi("Unautorized access - Rejected");
        return respond_error("Unauthorized");
      }
      if(isset($body_arr["form_id"]) && $body_arr["form_id"] == $this->config->item('forminator_collection_form_id')) {
        logi("webhook forminator - collection request");
        $ret = $this->collection_request_stats->create();
         if(!$ret) {
             logi("webhook forminator - collection request: could not create stat.");
         }
      }
      else {
        logi("webhook forminator - enquiry form");
        $values = array();
        $values['data_source_id'] = Enquiries::DATA_SOURCE_FORMINATOR;
        $values['api_ts'] = isset($body_arr['api_ts']) ? $body_arr['api_ts'] : 0;
        $values['contact_name'] = isset($body_arr['contact_name']) ? $body_arr['contact_name']: '';
        $values['company'] = isset($body_arr['company']) ? $body_arr['company'] : '';
        $values['job_title'] = isset($body_arr['job_title']) ? $body_arr['job_title'] : '';
        $values['vrm'] = isset($body_arr['vrm']) ? $body_arr['vrm'] : '';

        $values['country'] = isset($body_arr['country']) && isset($body_arr['country']['country']) ? $body_arr['country']['country'] : '';
        $values['interest'] = isset($body_arr['interest']) ? @implode(",", $body_arr['interest']) :'';
        $values['email'] = isset($body_arr['email']) ? $body_arr['email'] : '';
        $values['phone'] = isset($body_arr['phone']) ? $body_arr['phone'] : '';
        $values['industry'] = isset($body_arr['industry']) ? @implode(",", $body_arr['industry']) : '';
        $values['message'] = isset($body_arr['message']) ? $body_arr['message'] : '';
        $is_duplicate = $this->enquiries->get_is_duplicate($values);


        $id = '';
        if(!$is_duplicate) {
          $id = $this->enquiries->create($values);
        }
        if(!$id) {
          loge( "webhook forminator - duplicate or error while importing values .".print_r($values, true));
        }


      }


    }
    logi( "webhook forminator - ended.");
    respond_success();

  }


  function twilio () {
    $this->load->library("twilio_util");
    $this->load->helper("twilio");
    logi( "webhook twilio - called.");
    $arr = array();
    if ($this->input->server('REQUEST_METHOD') === 'POST') {

      logi("raw_input_stream " . $this->input->raw_input_stream);

      parse_str($this->input->raw_input_stream, $arr);
      logi("raw_input_stream " . print_r($arr, true));
      if(empty($arr) || !isset($arr['SmsSid'])) {
        logi( "ERROR webhook twilio - parsed arr ".print_r($arr, true));
      }
      else {
        $o = new StdClass;
         $o->direction = 'inbound';
         $o->status = $arr['SmsStatus'];
         $o->sid = $arr['SmsSid'];
         $o->content = $arr['Body'];
         $o->api_ts = time();
         $o->from = $arr['From'];
         $o->to = $arr['To'];
         $o->media_urls = isset($arr['MediaUrl0']) ? array($arr['MediaUrl0']) : array();
     		 $o->media_files = $this->twilio_util->extract_media_files($o->sid);
         $called_from_webservice = true;
         create_short_message_from_twilio_record($o, $called_from_webservice);
      }

      $this->twilio_util->incoming_message();
    }

  }

  function tawlkto () {
      $this->load->helper('im');
    logi( "webhook tawlkto - called.");

    $arr = array();
    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      $payload = $this->input->raw_input_stream;
      $body_arr = json_decode($payload, true);
      logi ("payload : ".print_r($payload, true));

      if (!$this->_verify_tawlkto_signature($payload, $this->input->server('HTTP_X_TAWK_SIGNATURE'))) {
          logi ("verification failed");
      }
      else  {
        logi ("BODY : ".print_r($body_arr, true));
        $tawlk_icon_url = IMAGE_URL."tawlkto.png";

        $message = im_encode_html_image("<a href=\"https://dashboard.tawk.to/#/inbox\" target=\"tawlktoinbox\"> <img src=\"$tawlk_icon_url\" width=\"120px\" /> </a>");


        im_post_to_group ("service chat", $message);
      }



    }

    logi( "webhook tawlkto - ended.");
    respond_success();
  }


function _verify_tawlkto_signature ($body, $signature) {
    $this->load->model('settings');
    $webhook_secret = $this->settings->get_value(Settings::TAWLKTO_WEBHOOK_SECRET);
    $digest = hash_hmac('sha1', $body, $webhook_secret);
    return $signature === $digest ;
}

}
