<?php
/*
 * Created on August 02, 2023
 *
 * www.bispark.com
 *
 */

 function refresh_leads ( $api_ts=0) {
   $ci = & get_instance();
   $ci->load->model('vq_leads');
   $ci->load->model('lead_sessions');
   $ci->load->model('lead_contacts');

   logi( "refresh_leads  started");
   $data_views = fetch_data_views();
   $api_ts_latest_leads = $api_ts > 0 ? $api_ts : $ci->vq_leads->get_latest_api_ts()+1;
   $api_ts_latest_sessions = $api_ts > 0 ? $api_ts : $ci->lead_sessions->get_latest_api_ts()+1;

   $n_leads = 0;
   $n_sessions = 0;

   foreach ($data_views as $data_view) {
     $n_leads += fetch_leads($data_view->id, $api_ts_latest_leads);
     $lead_ids = fetch_lead_sessions($data_view->id, $api_ts_latest_sessions);
     //clean up
     $ci->vq_leads->delete_zero_page_counts();
     $n_sessions += count($lead_ids);
     foreach (array_unique($lead_ids) as $lead_id) {
       $is_lead_exists = $ci->vq_leads->get_is_lead_id_exists($lead_id);
       $is_contact_exists = $ci->lead_contacts->get_is_lead_id_exists($lead_id);
       if($is_lead_exists && !$is_contact_exists) {
         fetch_lead_contacts($lead_id);
       }
     }

   }
   $min_date_leads = date('d/m/Y H:i:s', $api_ts_latest_leads);
   $min_date_sessions = date('d/m/Y H:i:s', $api_ts_latest_sessions);
   logi( "refresh_leads  ended, leads: $min_date_leads - $n_leads, sessions: $min_date_sessions - $n_sessions");

   return array("n_leads" => $n_leads, "n_sessions" => $n_sessions);

 }


 function fetch_data_views() {
   $ci = & get_instance();

   $headers = ['Authorization: Token '.$ci->config->item('visitor_queue_api_token'), 'Accept: application/json'];
   $ws_url = $ci->config->item('visitor_queue_api_url')."ga_views";

   $resp = json_decode( curl($ws_url, $headers));
   if(is_null($resp)) {
     throw new Exception ("Something failed, error while fetching data views.");
   }
   //var_dump($resp);
   //exit();

   return $resp;
 }


 function fetch_leads($ga_view_id,  $min_ts) {
   $ci = & get_instance();
   $ci->load->model('vq_leads');


   $headers = ['Authorization: Token '.$ci->config->item('visitor_queue_api_token'), 'Accept: application/json'];
    $api_url = $ci->config->item('visitor_queue_api_url')."leads";
   $max_ts = time();
   $page = 0;
   $total_count = 0;
   while (true) {
     $page++;
     $ws_url = "$api_url?ga_view_id=$ga_view_id&page=$page&min_timestamp=$min_ts&max_timestamp=$max_ts";
     $resp =json_decode(curl($ws_url, $headers));
     if(is_null($resp)) {
       throw new Exception ("Something failed, error while fetching leads.");
     }
     if(empty($resp)) {
       break;
     }
     foreach ($resp as $lead) {
       $values = array();
       $values["id"] = $lead->id;
       $values["company"] = $lead->name ? $lead->name : '';
       $values["city"] = $lead->city ? $lead->city : '';
       $values["state"] = $lead->state ? $lead->state : '';
       $values["country"] = $lead->country ? $lead->country : '';
       $values["industry"] = $lead->industry ? @implode(", ", $lead->industry)  : '';
       $values["phone"] = $lead->phones ? @implode(", ", $lead->phones) : '';
       $values["email"] = $lead->emails ? @implode(", ", $lead->emails) : '';
       $values["address"] = $lead->headquarter_address ? $lead->headquarter_address : '';
       $values["size"] = $lead->approximate_employees ? $lead->approximate_employees : 0;
       $values["api_ts"] = strtotime($lead->last_visited_at);


       $vq_lead = $ci->vq_leads->get_by_pk($values["id"]);
       if (is_null($vq_lead)) {
         $ci->vq_leads->create($values);
       }
       else {
         $ci->vq_leads->update($vq_lead->id, $values);
       }
       $total_count++;

     }
   }
   logi( "fetch_leads  ended: ".$total_count);
   return $total_count;
 }

 function fetch_lead_contacts($lead_id) {
   $ci = & get_instance();
   $ci->load->model('lead_contacts');

   $headers = ['Authorization: Token '.$ci->config->item('visitor_queue_api_token'), 'Accept: application/json'];
   $api_url = $ci->config->item('visitor_queue_api_url')."contacts";

   $ws_url = "$api_url?lead_id=$lead_id";
   $resp =json_decode(curl($ws_url, $headers));
   if(is_null($resp)) {
     throw new Exception ("Something failed, error while fetching contacts.");
   }
   $total_count = 0;


   foreach ($resp as $contact) {
     if(!$contact->first_name || !$contact->phone_number || !$contact->position) {
       continue;
     }

     /* if(!$contact->email  && !$contact->linkedin && !$contact->twitter) {
       continue;
     }*/
     $values = array();
     $values["vq_lead_id"] = $lead_id;
     $values["first_name"] = $contact->first_name;
     $values["last_name"] = $contact->last_name ? $contact->last_name : '';
     $values["position"] = $contact->position ? $contact->position : '';
     $values["email"] = $contact->email ? $contact->email : '';
     $values["phone"] = $contact->phone_number ? $contact->phone_number : '';
     $values["linkedin"] = $contact->linkedin ? $contact->linkedin : '';
     $values["twitter"] = $contact->twitter ? $contact->twitter : '';

     $ci->lead_contacts->create($values);
     $total_count++;
   }
   logi( "fetch_contacts  ended: $total_count");
   return $total_count;
 }


  function fetch_lead_sessions($ga_view_id,  $min_ts) {
    $ci = & get_instance();
    $ci->load->model('vq_leads');
    $ci->load->model('lead_sessions');
    $ci->load->model('session_pages');
    $spam_check_site_seconds = 8;
    $spam_check_page_seconds = 4;

    $headers = ['Authorization: Token '.$ci->config->item('visitor_queue_api_token'), 'Accept: application/json'];
    $api_url = $ci->config->item('visitor_queue_api_url')."sessions";
    $max_ts = time();
    $page = 0;
    $lead_ids = array();
    while (true) {
      $page++;
      $ws_url = "$api_url?ga_view_id=$ga_view_id&page=$page&min_timestamp=$min_ts&max_timestamp=$max_ts";
      $resp =json_decode(curl($ws_url, $headers));
      if(is_null($resp)) {
        throw new Exception ("Something failed, error while fetching leads.");
      }
      if(empty($resp->data)) {
        break;
      }
      foreach ($resp->data as $session) {
        if(!$ci->vq_leads->get_is_lead_id_exists($session->lead_id)) {
          loge("Can not create lead session,  lead Id: $session->lead_id  does not exist.");
          continue;
        }
        if(!isset($session->visited_pages) || empty($session->visited_pages)) {
          continue;
        }
        $values = array();
        $values["duration"] = _get_duration_from_ms($session->time_spent);
        if($values["duration"] < $spam_check_site_seconds) {
          continue;
        }
        $values["id"] = $session->id;
        $values["vq_lead_id"] = $session->lead_id;
        $values["source"] = $session->source ;
        $values["api_ts"] = strtotime($session->visit_start_at);


        $lead_session = $ci->lead_sessions->get_by_pk($values["id"]);
        if (is_null($lead_session)) {
          $ci->lead_sessions->create($values);
        }
        else {
          $ci->lead_sessions->update($lead_session->id, $values);
        }



        $lead_ids[] = $values["vq_lead_id"];

         //skip if it is an update action
        if($lead_session) {
          continue;
        }
        foreach ($session->visited_pages as $visited_page) {
          #if(!str_starts_with($visited_page->path, "/product")) {
            #continue;
          #}
          $values = array();
          $values["duration"] = _get_duration_from_ms($visited_page->duration);
          if($values["duration"] < $spam_check_page_seconds) {
            continue;
          }
          $values["lead_session_id"] = $session->id;
          $values["path"] = $visited_page->path;

          $ci->session_pages->create($values);
        }
        //update page count in Vq_leads
        $page_count_old = $ci->vq_leads->get_page_count($session->lead_id);
        $new_page_count = $ci->session_pages->count_by_lead_session_id($session->id);
        $ci->vq_leads->update($session->lead_id, array ('page_count' => $page_count_old + $new_page_count));



      }
    }
    logi( "fetch_lead_sessions  ended: ".count($lead_ids));
    return $lead_ids;
  }



 function _get_duration_from_ms($h_m_s_str) {
   if(!$h_m_s_str) {
     return 0;
   }
   $has_hr = str_contains($h_m_s_str, 'h');
   $has_min = str_contains($h_m_s_str, 'm');
   $has_sec = str_contains($h_m_s_str, 's');

   $hr = 0;
   $min = 0;
   $secs = 0;

   if ($has_hr && $has_min && $has_sec) {
     $tokens_h = @explode("h", $h_m_s_str);
     if(count($tokens_h) > 1) {
       $hr = intval($tokens_h[0]);
       $tokens_m = @explode("m", $tokens_h[1]);
       if(count($tokens_m) > 1) {
         $min = intval($tokens_m[0]);
         $secs = intval(str_replace("s", "", $tokens_m[1]));
       }
     }
   }
   else if ( $has_min && $has_sec) {
     $tokens_m = @explode("m", $h_m_s_str);
     if(count($tokens_m) > 1) {
       $min = intval($tokens_m[0]);
       $secs = intval(str_replace("s", "", $tokens_m[1]));
     }
   }
   else if($has_hr ) {
     $hr = intval(str_replace("h", "", $h_m_s_str));
   }
   else if($has_min ) {
     $min = intval(str_replace("m", "", $h_m_s_str));
   }
   else if($has_sec) {
     $secs = intval(str_replace("s", "", $h_m_s_str));
   }
   return $hr*60 * 60 + $min*60 + $secs;
 }
