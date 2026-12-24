<?php
/*
* Created on September 04, 2026
*
* www.bispark.com
*
*/

function fleet_addition_register_by_line_item($item_id) {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('orders');
  $ci->load->model('customers');
  $ci->load->model('fleet_additions');

  $item = $ci->items->get_by_pk($item_id);

  if(is_null($item)) {
    logi('fleet_addition_register_by_line_item - invalid item ID');
    return;
  }

  $customer_id = $ci->orders->get_customer_id($item->order_id);


  $added_vehicle_type = "";

  $required_fields = array('mercedes', 'man', 'volvo', 'daf', 'scania', 'iveco', 'renault');
  $customer = $customer_id ?  $ci->customers->get_by_pk($customer_id, $required_fields) : null;
  if(is_null($customer)) {
    logi("fleet_addition_register_by_line_item: no customer, not adding vehicle type.");
    return;
  }

  $fleet_addition = $ci->fleet_additions->get_by_item_id($item_id);
  if($fleet_addition && $customer) {
    $prev_added_vehicle_types = @explode(",", $fleet_addition->added_vehicle_types);
    foreach ($prev_added_vehicle_types as $prev_vehicle_type) {
      if($customer->{$prev_vehicle_type}) {
        $customer->{$prev_vehicle_type} = "";
      }
    }
  }




  $item_vehicle_type = strtolower($item->vehicle_type);
  if($item_vehicle_type == 'mercedes' && !$customer->mercedes) {
    $added_vehicle_type = 'mercedes';
  }
  else if($item_vehicle_type == 'man' && !$customer->man) {
    $added_vehicle_type = 'man';
  }
  else if($item_vehicle_type == 'volvo' && !$customer->volvo) {
    $added_vehicle_type = 'volvo';
  }
  else if($item_vehicle_type == 'daf' && !$customer->daf) {
    $added_vehicle_type = 'daf';
  }
  else if($item_vehicle_type == 'scania' && !$customer->scania) {
    $added_vehicle_type = 'scania';
  }
  else if($item_vehicle_type == 'iveco' && !$customer->iveco) {
    $added_vehicle_type = 'iveco';
  }
  else if($item_vehicle_type == 'renault' && !$customer->renault) {
    $added_vehicle_type = 'renault';
  }



  if(!$added_vehicle_type) {
    return;
  }
  $fa_values = array();
  $fa_values['item_id'] = $item_id;
  $fa_values['customer_id'] = $customer_id;
  $fa_values['added_vehicle_types'] = $added_vehicle_type;
  if(is_null($fleet_addition)) {
    $ci->fleet_additions->create($fa_values);
  }
  else {
    $ci->fleet_additions->update($fleet_addition->id, $fa_values);
  }




}


function fleet_addition_register_by_call_plus($call_uuid, $customer_id, $custom_selected_fleets, $fields_modified) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('fleet_additions');

  $added_vehicle_types = array();
  $required_fields = array('mercedes', 'man', 'volvo', 'daf', 'scania', 'iveco', 'renault');
  $o_customer = $customer_id ?  $ci->customers->get_by_pk($customer_id, $required_fields) : null;
  if(is_null($o_customer)) {
    logi("fleet_addition_register_by_call_plus: no customer, not adding vehicle type.");
    return;
  }

  $fleet_addition = $call_uuid?  $ci->fleet_additions->get_by_call_uuid($call_uuid) : null;
  /*
  $fields_modified_now = $modified_fields;
  if($call_plus_form) {
  $fields_modified_before =  @explode(",", $call_plus_form->fields_modified);
  $fields_modified = array_unique(array_merge($fields_modified_now, $fields_modified_before));
}
*/



  if($fleet_addition && $o_customer) {
    $prev_added_vehicle_types = @explode(",", $fleet_addition->added_vehicle_types);
    foreach ($prev_added_vehicle_types as $prev_vehicle_type) {
      if($o_customer->{$prev_vehicle_type}) {
        $o_customer->{$prev_vehicle_type} = "";
      }
    }
  }


  $fields_modified_str = @implode(",", $fields_modified);
  if(!$o_customer || (!$o_customer->mercedes && str_contains($fields_modified_str, 'mercedes'))) {
    if(isset($custom_selected_fleets['mercedes-fleet']) && count($custom_selected_fleets['mercedes-fleet']) > 0) {
      $added_vehicle_types[] = 'mercedes';
    }

  }
  if(!$o_customer || (!$o_customer->man && str_contains($fields_modified_str, 'man'))) {
    if(isset($custom_selected_fleets['man-fleet']) && count($custom_selected_fleets['man-fleet']) > 0) {
      $added_vehicle_types[] = 'man';
    }
  }
  if(!$o_customer || (!$o_customer->volvo && str_contains($fields_modified_str, 'volvo'))) {
    if(isset($custom_selected_fleets['volvo-fleet']) && count($custom_selected_fleets['volvo-fleet']) > 0) {
      $added_vehicle_types[] = 'volvo';
    }
  }
  if(!$o_customer || (!$o_customer->daf && str_contains($fields_modified_str, 'daf'))) {
    if(isset($custom_selected_fleets['daf-fleet']) && count($custom_selected_fleets['daf-fleet']) > 0) {
      $added_vehicle_types[] = 'daf';
    }
  }
  if(!$o_customer || (!$o_customer->scania && str_contains($fields_modified_str, 'scania'))) {
    if(isset($custom_selected_fleets['scania-fleet']) && count($custom_selected_fleets['scania-fleet']) > 0) {
      $added_vehicle_types[] = 'scania';
    }
  }
  if(!$o_customer || (!$o_customer->iveco && str_contains($fields_modified_str, 'iveco'))) {
    if(isset($custom_selected_fleets['iveco-fleet']) && count($custom_selected_fleets['iveco-fleet']) > 0) {
      $added_vehicle_types[] = 'iveco';
    }
  }
  if(!$o_customer || (!$o_customer->renault && str_contains($fields_modified_str, 'renault'))) {
    if(isset($custom_selected_fleets['renault-fleet']) && count($custom_selected_fleets['renault-fleet']) > 0) {
      $added_vehicle_types[] = 'renault';
    }
  }
  if(empty($added_vehicle_types)) {
    return;
  }
  $fa_values = array();
  $fa_values['call_uuid'] = $call_uuid;
  $fa_values['customer_id'] = $customer_id;
  $fa_values['added_vehicle_types'] = @implode(",", $added_vehicle_types);

  if(is_null($fleet_addition)) {
    $fa_values['user_id'] = get_user_id();
    $ci->fleet_additions->create($fa_values);
  }
  else {
    $ci->fleet_additions->update($fleet_addition->id, $fa_values);
  }


}
