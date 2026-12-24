<?php
/*
 * Created on June 13, 2026
 *
 * www.bispark.com
 *
 */

function workflow_set_is_summary_block_collpased($flag) {
    $ci = & get_instance();
    $ci->session->set_userdata('admin_workflow_is_summary_block_collapsed',$flag);
}
function workflow_get_is_summary_block_collpased() {
    $ci = & get_instance();
    return $ci->session->userdata('admin_workflow_is_summary_block_collapsed');
}



function workflow_set_is_engineers_list_block_collapsed($flag) {
    $ci = & get_instance();
    $ci->session->set_userdata('admin_workflow_is_engineers_list_block_collapsed',$flag);
}
function workflow_get_is_engineers_list_block_collapsed() {
    $ci = & get_instance();
    return $ci->session->userdata('admin_workflow_is_engineers_list_block_collapsed');
}

function workflow_get_is_refresh_all_open_orders_scheduled() {
  $ci = & get_instance();
  $ci->load->model('settings');
  $refresh_all_open_orders_scheduled = $ci->settings->get_value(Settings::REFRESH_ALL_OPEN_ORDERS_SCHEDULED);
  return ($refresh_all_open_orders_scheduled && $refresh_all_open_orders_scheduled == VALUE_YES);
}
function workflow_set_refresh_all_open_orders_scheduled() {
  $ci = & get_instance();
  $ci->load->model('settings');
  $ci->settings->set_value(Settings::REFRESH_ALL_OPEN_ORDERS_SCHEDULED, VALUE_YES);
}
function workflow_set_refresh_all_open_orders_not_scheduled() {
  $ci = & get_instance();
  $ci->load->model('settings');
  $ci->settings->set_value(Settings::REFRESH_ALL_OPEN_ORDERS_SCHEDULED, VALUE_NO);
}

function workflow_refresh_all_open_orders() {
  logi("workflow_refresh_all_open_orders: started .");
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('settings');
  $ci->load->helper('fixably');
  $ci->load->helper('engineering');

  try {
    $criteria = "";
    $customer_id ="";
    $status_names = ""; //get_order_status_names();
    $open_order_ids = $ci->orders->list_open_order_ids($customer_id, $status_names, $criteria);
    foreach ($open_order_ids as $order_id) {
      refresh_orders($order_id);
    }
    $ci->settings->set_value(Settings::REFRESH_ALL_OPEN_ORDERS_TS, time());

  } catch (Exception $e) {
      loge("workflow_refresh_all_open_orders: Error in  refresh_all_open_orders : ".$e->getMessage());
  }



  logi("workflow_refresh_all_open_orders: completed successfully.");

}

function workflow_get_expanded_note_ids() {
  $ci = & get_instance();
  $expanded_note_ids_str = $ci->session->userdata('workflow_expanded_note_ids');
  $expanded_note_ids = array();
  if($expanded_note_ids_str) {
    $expanded_note_ids = @explode(",", $expanded_note_ids_str);
  }
  return $expanded_note_ids;
}

function workflow_get_is_expanded_note_id($note_id) {
  $expanded_note_ids = workflow_get_expanded_note_ids();
  return in_array($note_id, $expanded_note_ids);
}


function workflow_toggle_expanded_note_id($note_id) {
  $ci = & get_instance();
  $expanded_note_ids = workflow_get_expanded_note_ids();
  if(in_array($note_id, $expanded_note_ids)) {
    $expanded_note_ids = array_diff($expanded_note_ids, array($note_id));
  }
  else {
      $expanded_note_ids[] = $note_id;
  }
  $ci->session->set_userdata('workflow_expanded_note_ids', @implode(",", $expanded_note_ids));

}

function workflow_update_product_skills ($completed_order_id) {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('items');
  $ci->load->model('user_skills');

  $order = $ci->orders->get_by_pk($completed_order_id, array('engineer_id', 'engineer2_id'));
  $user_ids = array();
  if($order->engineer_id) {
    $user_ids[] = $order->engineer_id;
  }
  if($order->engineer2_id) {
    $user_ids[] = $order->engineer2_id;
  }
  if(empty($user_ids)) {
    return;
  }
  $exclude_items = $ci->config->item("order_item_exclude_patterns");
  $exclude_items[] = "priority";

  $items = $ci->items->list_order_part_numbers_name_and_quantity($completed_order_id,  $exclude_items);
  foreach ($items as $item) {
    foreach ($user_ids as $user_id) {
      if(!$ci->user_skills->get_is_user_id_part_number_exists($user_id, $item->part_number))
        if(!$ci->user_skills->create(array('user_id' => $user_id, 'part_number_or_pattern' => $item->part_number))) {
          loge("workflow_update_product_skills: error while creating product skill");
        }
      }
    }
}
function workflow_get_recommended_next_job($user_id, $sorted_unassigned_orders) {
  $ci = & get_instance();
  $ci->load->model('user_skills');

  $user_part_numbers_patterns = $ci->user_skills->list_user_part_numbers_or_pattern($user_id);
  foreach ($sorted_unassigned_orders as $order) {
    foreach ($order->part_numbers as $order_part_number) {
      if (_workflow_get_is_user_skill_matches_part_number($user_part_numbers_patterns, $order_part_number)) {
        return $order;
      }
    }
  }
  return null;
}

function workflow_get_unassiged_orders_and_priority_score() {
  $ci = & get_instance();
  $ci->load->model('users');
  $ci->load->model('orders');
  $ci->load->model('items');
  $ci->load->model('fixably_notes');
  $ci->load->helper('engineering');

  $unassigned_orders = $ci->orders->list_open_orders_pending_assignment(array('id', 'inside_ts', 'service_type', 'latest_fixably_note_ts'));

  $day_secs = 24*60*60;
  foreach ($unassigned_orders as $order) {
  /*  $time_elapsed_seconds = get_time_elapsed_net_seconds($order->inside_ts, time());
    $order->time_elapsed_days = intval($time_elapsed_seconds/$day_secs);
    $order->received_time_weightage = _workflow_get_received_time_weightage($order->time_elapsed_days);

    $order->repair_warranty_weightage = 0;
    if(str_starts_with (strtolower($order->service_type), 'warranty')) {
      $order->repair_warranty_weightage = 100;
    }

    $order->sales_note_weightage = 0;

    $fixably_note = $ci->fixably_notes->get_latest_order_note_by_team_id($order->id, Users::TEAM_SALES);

    $order->sales_note_elapsed_days = 0;
    if($fixably_note) {
      $sales_note_elapsed_seconds = get_time_elapsed_net_seconds($fixably_note->api_ts, time());
      $order->sales_note_elapsed_days = round($sales_note_elapsed_seconds/$day_secs);
      $order->sales_note_weightage = _workflow_get_note_weightage($order->sales_note_elapsed_days);
    }
    $order->priority_score = $order->received_time_weightage * 0.6 + $order->repair_warranty_weightage * 0.2 + $order->sales_note_weightage * 0.2;

    */

    $order->priority_score = workflow_get_priority_score($order);

    //items
    $order = get_part_details_updated($order);
    $order->notes = $ci->fixably_notes->list_notes_for_order($order->id, array(), 1);
  }
  return $unassigned_orders;
}

function workflow_get_priority_score ($order) {
  $ci = & get_instance();
  $ci->load->model('fixably_notes');
  $ci->load->model('settings');


  $day_secs = 24*60*60;
  $time_elapsed_seconds = get_time_elapsed_net_seconds($order->inside_ts, time());
  $order->time_elapsed_days = intval($time_elapsed_seconds/$day_secs);
  $order->received_time_weightage = _workflow_get_received_time_weightage($order->time_elapsed_days);

  $order->repair_warranty_weightage = 0;
  if(str_starts_with (strtolower($order->service_type), 'warranty')) {
    $order->repair_warranty_weightage = 100;
  }
  else if(isset($order->warranty_reference_1) && $order->warranty_reference_1) {
    $order->repair_warranty_weightage = 100;
  }
  else if(isset($order->warranty_reference_2) && $order->warranty_reference_2) {
    $order->repair_warranty_weightage = 100;
  }

  $note_elapsed_seconds = 0;
  $fixably_note_customer = $ci->fixably_notes->get_latest_order_note_by_customer($order->id);
  if($fixably_note_customer) {
    $note_elapsed_seconds = get_time_elapsed_net_seconds($fixably_note_customer->api_ts, time());
  }
  else {
    $fixably_note_sales = $ci->fixably_notes->get_latest_order_note_by_team_id($order->id, Users::TEAM_SALES);
    if($fixably_note_sales) {
      $note_elapsed_seconds = get_time_elapsed_net_seconds($fixably_note_sales->api_ts, time());
    }
  }

  $order->note_elapsed_days = round($note_elapsed_seconds/$day_secs);
  $order->note_weightage = _workflow_get_note_weightage($order->note_elapsed_days);

/*
  $order->sales_note_weightage = 0;

  $fixably_note_sales = $ci->fixably_notes->get_latest_order_note_by_team_id($order->id, Users::TEAM_SALES);

  $order->sales_note_elapsed_days = 0;
  if($fixably_note_sales) {
    $sales_note_elapsed_seconds = get_time_elapsed_net_seconds($fixably_note_sales->api_ts, time());
    $order->sales_note_elapsed_days = round($sales_note_elapsed_seconds/$day_secs);
    $order->sales_note_weightage = _workflow_get_sales_note_weightage($order->sales_note_elapsed_days);
  }

  return $order->received_time_weightage * 0.6 + $order->repair_warranty_weightage * 0.2 + $order->sales_note_weightage * 0.2;
 */




 return ($order->received_time_weightage * intval($ci->settings->get_value(Settings::WEIGHTAGE_ORDER_TIME_RECEIVED))/100) +
 ($order->repair_warranty_weightage * intval($ci->settings->get_value(Settings::WEIGHTAGE_SERVICE_TYPE))/100) +
  ($order->note_weightage * intval($ci->settings->get_value(Settings::WEIGHTAGE_SALES_NOTE_TIME))/100);

}

function _workflow_get_note_weightage($working_days) {
  $weightage = 0;
	switch (true) {
    case ($working_days < 0.5):
		$weightage = 0;
		break;

		case ($working_days >= 0.5 && $working_days < 1):
		$weightage = 17;
		break;

		case ($working_days == 1):
		$weightage = 33;
		break;

    case ($working_days == 2):
    $weightage = 66;
    break;

    case ($working_days >= 3):
    $weightage = 100;
    break;

		default:
		break;
	}
	return $weightage;

}

function _workflow_get_received_time_weightage($working_days) {
  $weightage = 0;
	switch ($working_days) {
    case 0:
		$weightage = 0;
		break;

		case 1:
		$weightage = 20;
		break;

		case 2:
		$weightage = 40;
		break;

    case 3:
    $weightage = 60;
    break;

    case 4:
    $weightage = 80;
    break;

    case 5:
    $weightage = 100;
    break;

		default:
    $weightage = 100;
		break;
	}
	return $weightage;
}
function _workflow_get_is_user_skill_matches_part_number($skills, $order_part_number) {
  foreach ($skills as $part_numbers_pattern) {
    $part_numbers_pattern = str_replace('*', '', $part_numbers_pattern);
    if(str_starts_with($order_part_number, $part_numbers_pattern)) {
      return true;
    }
  }
  return false;
}
