<?php
/*
 * Created on March 16, 2026
 *
 * www.bispark.com
 *
 */


function get_last_catalog_request_tab_type () {
  $ci = & get_instance();
  return $ci->session->userdata('catalog_request_selected_tab_type');
}
function set_last_catalog_request_tab_type ($tab_type) {
  $ci = & get_instance();
  return $ci->session->set_userdata('catalog_request_selected_tab_type', $tab_type);
}


function get_next_catalog_flow_template($customer) {
  $ci = & get_instance();
  $ci->load->model('catalog_flows');
  $ci->load->model('catalog_flow_templates');
  $ci->load->model('message_templates');

  $catalog_flow_id = '';
  $current_priority = 0;


  $catalog_flow_template = $customer->last_catalog_flow_template_id ? $ci->catalog_flow_templates->get_by_pk($customer->last_catalog_flow_template_id) : null;


  if($catalog_flow_template) {
    $catalog_flow_id = $catalog_flow_template->catalog_flow_id;
    $current_priority = $catalog_flow_template->priority;
  }
  else {
    $catalog_flow = $ci->catalog_flows->get_default();
    if($catalog_flow) {
      $catalog_flow_id = $catalog_flow->id;
      $current_priority = 0;
    }


  }
  $next_priority_template = get_next_priority_catalog_template($catalog_flow_id, $current_priority, $customer);



  if(is_null($next_priority_template)) {
   $next_priority_template = get_next_priority_catalog_template($catalog_flow_id, -1, $customer);

  }

  //respond_error("Something failed, customer dataset can not be found.".print_r($catalog_flow_id, true));

  return $next_priority_template;
}
function get_next_priority_catalog_template($catalog_flow_id, $current_priority, $customer) {
  $ci = & get_instance();
  $ci->load->model('catalog_flow_templates');
  $ci->load->model('message_templates');

  $criteria = "priority > $current_priority";
  $records = $ci->catalog_flow_templates->list_records(0, '', 'priority', 'asc', $catalog_flow_id, $criteria);


  $customer_fleets = get_customer_fleets($customer);


  foreach ($records as $next_catalog_flow_template) {

    if($next_catalog_flow_template->template_vehicle_make_id == VEHICLE_MAKE_ANY) {
      return $next_catalog_flow_template;
    }
    if($next_catalog_flow_template->template_vehicle_make_id == VEHICLE_MAKE_MERCEDES) {

      if(in_array("Mercedes", $customer_fleets)) {
        return $next_catalog_flow_template;
      }
    }
    if($next_catalog_flow_template->template_vehicle_make_id == VEHICLE_MAKE_DAF) {


      if(in_array("DAF", $customer_fleets)) {
        return  $next_catalog_flow_template;
      }

    }
    if($next_catalog_flow_template->template_vehicle_make_id == VEHICLE_MAKE_MAN) {
      if(in_array("MAN", $customer_fleets)) {
        return  $next_catalog_flow_template;
      }
    }
    if($next_catalog_flow_template->template_vehicle_make_id == VEHICLE_MAKE_SCANIA) {
      if(in_array("Scania", $customer_fleets)) {
        return  $next_catalog_flow_template;
      }
    }
    if($next_catalog_flow_template->template_vehicle_make_id == VEHICLE_MAKE_VOLVO) {
      if(in_array("Volvo", $customer_fleets)) {
        return  $next_catalog_flow_template;
      }
    }
    if($next_catalog_flow_template->template_vehicle_make_id == VEHICLE_MAKE_IVECO) {
      if(in_array("Iveco", $customer_fleets)) {
        return  $next_catalog_flow_template;
      }
    }
    if($next_catalog_flow_template->template_vehicle_make_id == VEHICLE_MAKE_RENAULT) {
      if(in_array("Renault", $customer_fleets)) {
      return  $next_catalog_flow_template;
      }
    }


  }
  return null;
}

function get_effective_catalog_flow_template ($customer) {
  $ci = & get_instance();
  $ci->load->model('catalog_flow_templates');
  $effective_catalog_flow_template = null;
  if($customer->catalog_flow_template_id) {
    $effective_catalog_flow_template = $ci->catalog_flow_templates->get_by_pk_message_template_joined($customer->catalog_flow_template_id);
  }
  else {
    $effective_catalog_flow_template = get_next_catalog_flow_template($customer);
  }
  return $effective_catalog_flow_template;
}


function create_customer_catalog_request_note($customer_id, $text, $user_id) {
  $ci = & get_instance();
  $ci->load->model('notes');



  $values = array();

  $values['callback_required'] =  VALUE_YES;
  $values['welcome_call'] = VALUE_NO;
  $values['lapsed_call'] =  VALUE_NO;
  $values['marketing_call'] = VALUE_NO;
  $values['cloudtalk_call'] = VALUE_NO;
  $values['note_type'] = 	Notes::TYPE_CAMPAIGN;





  $values['customer_id'] = $customer_id;
  $values['user_id'] = $user_id;


  $values['text'] = $text;



  $note_id = $ci->notes->create($values);

  logi( "create_customer_catalog_request_note, note added.  note ID:  $note_id  ".print_r($values, true));
  return $note_id;

}

function create_enquiry_catalog_request_note($enquiry_id, $text, $user_id) {
  $ci = & get_instance();
  $ci->load->model('enquiry_notes');

  $values = array();
  $values['callback_required'] =  VALUE_YES;

  $values['enquiry_id'] = $enquiry_id;
  $values['user_id'] = $user_id;


  $values['text'] = $text;
  $note_id = $ci->enquiry_notes->create($values);

  logi( "create_enquiry_catalog_request_note, note added.  note ID:  $note_id  ".print_r($values, true));
  return $note_id;
}

function create_marketing_lead_catalog_request_note($marketing_lead_id, $text, $user_id) {
  $ci = & get_instance();
  $ci->load->model('marketing_lead_notes');

  $values = array();
  $values['callback_required'] =  VALUE_YES;

  $values['marketing_lead_id'] = $marketing_lead_id;
  $values['user_id'] = $user_id;


  $values['text'] = $text;
  $note_id = $ci->marketing_lead_notes->create($values);

  logi( "create_marketing_lead_catalog_request_note, note added.  note ID:  $note_id  ".print_r($values, true));
  return $note_id;
}



function submit_catalog_requests ($catalog_request_ids, $user_id) {
  $ci = & get_instance();
  $ci->load->model('catalog_requests');
  $ci->load->helper('stannp');

  $errors = array();

  foreach ($catalog_request_ids as $catalog_request_id) {
    $catalog_request = $ci->catalog_requests->get_by_pk($catalog_request_id);
    if(is_null($catalog_request)) {
      continue;
    }
    try {
      $st = true;
      if($catalog_request->use_stannp == VALUE_YES) {
        $st = stannp_create_request($catalog_request);
      }

      if($st) {
        // throw new Exception("Error Processing Request");
        $sent_ts = time();
        $ci->catalog_requests->update($catalog_request->id, array('status_id'=> MESSAGE_STATUS_SENT, 'sent_ts' => $sent_ts));
        $note_text = "Template: ".$catalog_request->template_name;
        if($catalog_request->reason) {
          $note_text .= ", Reason: ".$catalog_request->reason;
        }
        $note_text .= ", Sent: ".utc_to_london_formatted_dmyhi($sent_ts);
        if($catalog_request->customer_id) {
          //removed@22.07.2026
          //create_customer_catalog_request_note($catalog_request->customer_id, $note_text, $user_id);
          $is_autolapsed = $catalog_request->campaign_type_id == CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER_CATALOG;

          if($is_autolapsed ) {
            _update_customer_auto_lapsed_catalog_timestamp($catalog_request->customer_id, $sent_ts);
          }


        }
        else if($catalog_request->enquiry_id) {
          //removed@22.07.2026
          //create_enquiry_catalog_request_note($catalog_request->enquiry_id, $note_text, $user_id);
        }
        else if($catalog_request->marketing_lead_id) {
          //removed@22.07.2026
          //create_marketing_lead_catalog_request_note($catalog_request->marketing_lead_id, $note_text, $user_id);
        }

      }
    }
    catch (exception $excep) {
      $ci->catalog_requests->update($catalog_request->id, array('status_id'=> MESSAGE_STATUS_ERROR, "error" => $excep->getMessage()));
      $errors[] = "[".$catalog_request->id."] ". $excep->getMessage();
    }

  }
  return $errors;

}

function schedule_catalog_request ($customer, $catalog_flow_template, $sender_user_id, $use_stannp = VALUE_YES) {
  $ci = & get_instance();
  $ci->load->model("catalog_requests");
  $values = array ();

  $values['campaign_type_id'] = CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER_CATALOG;

  $values['template_id'] = $catalog_flow_template->catalog_template_id;
  $values['template_name'] = $catalog_flow_template->template_name;
  $values['customer_id'] = $customer->id;

  //$values['name_prefix'] = $ci->input->post('name_prefix');
  $values['first_name'] = $customer->first_name;
  $values['last_name'] = $customer->last_name;
  $values['company'] = $customer->company;
  $customer_address_lines = get_customer_address_lines($customer);
  $values['address1'] = count($customer_address_lines) > 0 ? $customer_address_lines[0] : '';
  $values['address2'] = count($customer_address_lines) > 1 ? $customer_address_lines[1] : '';
  $values['city'] = get_customer_city($customer);

  $values['state'] = get_customer_state($customer);
  $values['postcode'] = get_customer_zip($customer);
  $values['country'] = get_customer_country($customer);
  $values['reason'] = "";
  $values['phone'] = $customer->phone;

  $values['is_first_class'] =  VALUE_NO;

  $values['user_id'] =   $sender_user_id;
  $values['use_stannp'] =  $use_stannp;

  $catalog_request_id = $ci->catalog_requests->create($values);

  if(is_null($catalog_request_id)) {
    throw new Exception("Something failed, could not create the catalogue request - customer#ID $customer->id.");

  }
  return $catalog_request_id;
}


function send_leaflets() {
  $ci = & get_instance();
  $ci->load->model("catalog_requests");
  $ci->load->model("orders");

  $catalog_requests = $ci->catalog_requests->list_leaflet_requests_pending();
  $admin_user = get_admin_user();

  foreach ($catalog_requests as $catalog_request) {
    $part_number = strtoupper(_get_leaflet_name_by_template_name($catalog_request->template_name));
    $closed_order_having_leaflet = $ci->orders->get_latest_closed_order_by_customer_id_part_number($catalog_request->customer_id, $part_number);
    if(!is_null($closed_order_having_leaflet)) {

      $errors = submit_catalog_requests(array($catalog_request->id), $admin_user->id);
      if(empty($errors)) {
        logi("send_leaflets: catalogue requests sent successfully. Closed Order# $closed_order_having_leaflet->id, Part# $part_number");
      }
      else {
        logi("send_leaflets: Error sending catalogue request - Order# $closed_order_having_leaflet->id, Part# $part_number: ".@implode(",", $errors));
      }

    }
  }
}
function register_leaflet_requests() {
  $ci = & get_instance();
  $ci->load->model("orders");
  $ci->load->model("customers");
  $ci->load->model("items");
  $ci->load->helper("automated");

  $cols = array('id', 'customer_id');
  $filter =  array('is_closed' => VALUE_NO, 'is_draft' => VALUE_NO);
  $open_orders = $ci->orders->list_records(0, '', 'order_ts',  'asc', $filter, $cols);

  foreach ($open_orders as $order) {

    if(in_array($order->id, $ci->config->item('order_id_excludes'))) {
     continue;
    }

    $n_leaflets = $ci->items->count_leaflets_by_order_id($order->id);

    if($n_leaflets > 0) {
      continue;
    }
/*
    $customer_type="";
    $show_uk_customers_only = false;
    $should_hide_customers_catalog_sent_before_7_days = false;
    $auto_lapsed_catalog_criteria = get_auto_lapsed_catalog_customer_criteria ($customer_type, $should_hide_customers_catalog_sent_before_7_days, $show_uk_customers_only);

    $is_auto_lapsed_catalog_customer = $ci->customers->get_is_auto_lapsed_catalog_customer($order->customer_id, $auto_lapsed_catalog_criteria);

    if(!$is_auto_lapsed_catalog_customer) {
      //logi("register_leaflet_requests: customer ID# $order->customer_id NOT an auto lapsed catalog customer.");
      continue;
    }
    */

    $customer = $ci->customers->get_by_pk($order->customer_id);
    if($customer->exclude == VALUE_YES) {
      logi("register_leaflet_requests: excluded customer: ".$customer->id);
      continue;
    }
    $next_catalog_flow_template = get_next_catalog_flow_template($customer);
    if(is_null($next_catalog_flow_template)) {
      loge("register_leaflet_requests: null next_catalog_flow_template");
      continue;
    }

    $leaflet_name = _get_leaflet_name_by_template_name($next_catalog_flow_template->template_name);
    if(!_register_leaflet_product($order->id, $leaflet_name)) {
      loge("register_leaflet_requests: error while registering the leaflet product ~ $leaflet_name.");
      continue;
    }

    $admin_user = get_admin_user();
    //$customer = $ci->customers->get_by_pk($order->customer_id);
    $use_stannp = VALUE_NO;
    $catalog_request_id = schedule_catalog_request ($customer, $next_catalog_flow_template, $admin_user->id, $use_stannp);
    if(is_null($catalog_request_id)) {
      loge("register_leaflet_requests: error while scheduling the catalog request.");
      continue;
    }
    //needed while updating last catalog flow template after sending
    $ci->customers->update($customer->id, array('catalog_flow_template_id' => $next_catalog_flow_template->id));
    logi("register_leaflet_requests: scheduled catalog request# $catalog_request_id, leaflet: $leaflet_name Order ID: $order->id, catalog_flow_template_id :{$next_catalog_flow_template->id} ");
  }


}

function _get_leaflet_name_by_template_name ($template_name) {
 return strtoupper('L-'.$template_name);
}

function _register_leaflet_product ($order_id, $leaflet_name) {
  $ci = & get_instance();
  $ci->load->model("parts");
  $ci->load->helper("fixably");

  try{
    $part_number = strtoupper($leaflet_name);
    $product_id = "";
    $part = $ci->parts->get_by_part_number($part_number);


    if(is_null($part)) {
      $code = $leaflet_name;
      $name = $leaflet_name;
      $description = 'CVE Leaflet';
      $product_id = fixably_create_part($code, $part_number, $name, $description);

      refresh_parts($product_id);
    }
    else {
      $product_id = $part->id;
    }
    if(!$product_id) {
      throw new Exception("Could not find or add Fixably product ~ ".$leaflet_name);
    }
    $quantity = 1;
    $price =  '0.00';
    $vat = '0.00';
    $price_range = 'STOCK';
    $item_id = fixably_add_order_line($order_id, intval($product_id), $quantity, $price_range, $price, $vat);
    if(is_null($item_id)) {
      throw new Exception("Could not create line item ~ ".$leaflet_name);
    }
    //refesh local items
    refresh_orders($order_id);
  }
  catch (exception $excep) {
   loge("_register_leaflet_product: error while creating part/line item - $order_id ~ $part_number : " . $excep->getMessage());
   return false;
  }
  return true;
}

function _update_customer_auto_lapsed_catalog_timestamp( $customer_id, $sent_ts) {
  $ci = & get_instance();
  $ci->load->model("customers");

  $catalog_flow_template_id = $ci->customers->get_catalog_flow_template_id($customer_id);
  $ci->customers->update($customer_id, array('last_catalog_flow_catalog_ts'=> $sent_ts, 'last_catalog_flow_template_id' => $catalog_flow_template_id, 'catalog_flow_template_id' => 0,  'catalog_flow_schedule_date'=>null));
}


//used in reports and export
function catalog_update_customer_fleet_and_performance ($record) {
  $record->customer_fleets = array();
  $record->customer_score_badge = "";
  $record->performance_badge = "";
  if($record->customer_id) {
    $record->customer_fleets = get_customer_fleets($record);

    $o = get_customer_score_by_customer_id($record->customer_id);
    $record->customer_score_badge = $o->score;

    $o = get_performance_score_style($record->performance_score);
    $record->performance_badge = get_score_badge($record->performance_score, $o->color);

  }
  return $record;
}
