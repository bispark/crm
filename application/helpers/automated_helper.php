<?php
/*
* Created on February 24, 2024
*
* Bispark Software Services
* www.bispark.com
*/

function automated_get_lapsed_enquiry_country_filter() {
  $ci = & get_instance();
  return  $ci->session->userdata('automated_lapsed_enquiry_country_filter');
}
function automated_set_lapsed_enquiry_country_filter($country) {
  $ci = & get_instance();
  return  $ci->session->set_userdata('automated_lapsed_enquiry_country_filter', $country);
}

function get_selected_entity_ids_str($key="") {
  $ci = & get_instance();
  return  $ci->session->userdata('automated_selected_entity_ids'.$key);
}
function get_selected_entity_ids($key="") {
  $selected_entity_ids = array();
  $selected_entity_ids_str =  get_selected_entity_ids_str($key);
  if($selected_entity_ids_str) {
    $selected_entity_ids = @explode("|", $selected_entity_ids_str);
  }
  return $selected_entity_ids;
}
function set_selected_entity_ids($selected_entity_ids, $key="") {
  $ci = & get_instance();
  $selected_entity_ids_str =  empty($selected_entity_ids) ? "": @implode("|", $selected_entity_ids);
  $ci->session->set_userdata('automated_selected_entity_ids'.$key, $selected_entity_ids_str);
}
function clear_selected_entity_ids($key="") {
  $ci = & get_instance();
  $ci->session->set_userdata('automated_selected_entity_ids'.$key,"");
}

function migrate_customers_to_welcome_mail_not_required() {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('customers');
  $ci->load->model('campaign_messages');

  $ts_before_60_days =  time() - (60 * $ci->config->item('days_to_ts_factor'));


  $message_status_array = array( MESSAGE_STATUS_NONE);
  $welcome_stage_zero_customers_only = true;
  $customer_ids = $ci->orders->list_oldest_closed_order_customer_ids($ts_before_60_days, $message_status_array,  $welcome_stage_zero_customers_only);
  //var_dump($customer_ids);
  //exit();
  foreach ($customer_ids as $customer_id) {
    $ci->customers->update($customer_id, array(
      'welcome_email_status' => MESSAGE_STATUS_NEVER_SEND,
      'welcome_email_ts' => time(),
      'welcome_mms_status' => MESSAGE_STATUS_NEVER_SEND,
      'welcome_mms_ts' => time(),

    ));
  }

  return count($customer_ids);

}

function migrate_customers_to_welcome_stage_1() {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('customers');
  $ci->load->model('campaign_messages');

  $closed_ts_before_7_days= time() - (7 * $ci->config->item('days_to_ts_factor'));
  $message_status_array= array(MESSAGE_STATUS_NONE,  MESSAGE_STATUS_ERROR);
  $welcome_stage_zero_customers_only = true;
  //IMP: we use the oldest order date, as ther welcome mail is supposed to be once after first order
  $customer_ids = $ci->orders->list_oldest_closed_order_customer_ids($closed_ts_before_7_days, $message_status_array, $welcome_stage_zero_customers_only);


  foreach ($customer_ids as $customer_id) {
    $ci->customers->update($customer_id, array(
      'welcome_stage' => Customers::WELCOME_STAGE_1,
      'welcome_stage_ts' => time(),
      'welcome_email_status'=>MESSAGE_STATUS_NONE,
      'welcome_mms_status'=>MESSAGE_STATUS_NONE,
    ));
  }


  return count($customer_ids);

}
function migrate_customers_to_welcome_stage_2() {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('customers');
  $ci->load->model('campaign_messages');

  $ts_before_7_days = time() -  (7 * $ci->config->item('days_to_ts_factor'));
  $message_status_array= array(MESSAGE_STATUS_SENT,  MESSAGE_STATUS_NEVER_SEND);

  $customer_ids = $ci->customers->list_welcome_stage_1_customers_by_email_status($ts_before_7_days, $message_status_array);


  foreach ($customer_ids as $customer_id) {
    $ci->customers->update($customer_id, array('welcome_stage' => Customers::WELCOME_STAGE_2, 'welcome_stage_ts' => time(), 'welcome_email_status'=>MESSAGE_STATUS_NONE, 'welcome_mms_status'=>MESSAGE_STATUS_NONE));
  }

  return count($customer_ids);

}

function migrate_customers_to_welcome_stage_3() {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('customers');


  $sort_col = '';
  $sort_order = '';
  $search_text = "";
  $from_ts="";
  $to_ts="";
  $cols = array('id');
  $skip_excludes = true;
  $closed_ts_before_7_days= time() - (7 * $ci->config->item('days_to_ts_factor'));

  //$criteria = " welcome_stage <> ".Customers::WELCOME_STAGE_1 . " AND  welcome_stage <> ".Customers::WELCOME_STAGE_3 ." AND total_closed >= '2' AND latest_order_closed_ts <= '$closed_ts_before_7_days' ";

  $criteria = " welcome_stage = ".Customers::WELCOME_STAGE_2 . " AND total_closed >= '2' AND latest_order_closed_ts <= '$closed_ts_before_7_days' ";


  $customers = $ci->customers->list_records(0, '', $sort_col, $sort_order, $search_text, $from_ts, $to_ts, $cols , $criteria, $skip_excludes);

  foreach ($customers as $customer) {
    $ci->customers->update($customer->id, array(
      'welcome_stage' => Customers::WELCOME_STAGE_3,
      'welcome_stage_ts' => time(),
      'welcome_email_status'=>MESSAGE_STATUS_NONE,
      'welcome_mms_status'=>MESSAGE_STATUS_NONE)
    );
  }


  return count($customers);

}


function update_customer_welcome_email_status ($customer_id, $campaign_message_status) {
  $ci = & get_instance();
  $ci->load->model('customers');

  $ci->customers->update($customer_id, array('welcome_email_status' => $campaign_message_status, 'welcome_email_ts' => time()));

}




function get_email_reference_90_days($sent_ts, $reference) {
  $durn = round((time() - $sent_ts)/(24*60*60));
  return $reference ? $reference . " ($durn)" : '';
}

function refresh_customer_ref_90_days () {
  $ci = & get_instance();
  $ci->load->model('campaign_messages');

  //as we want  it for everyone who  has been sent messages
  $ts_1_day= 0; //time() - (1 * $ci->config->item('days_to_ts_factor'));
  $customer_ids = $ci->campaign_messages->list_customer_ids_from_messages_sent($ts_1_day);

  foreach ($customer_ids as $customer_id) {
    update_customer_ref_90_days($customer_id);
  }
}

function update_customer_ref_90_days ($customer_id) {
  $ci = & get_instance();
  $ci->load->model("customers");
  $ci->load->model("campaign_messages");

  $o =  $ci->campaign_messages->get_latest_customer_sent_ts_mail_ref($customer_id);
  if($o) {
    $email_reference_90 = get_email_reference_90_days($o->sent_ts, $o->reference);
    $ci->customers->update($customer_id, array('email_reference_90'=>$email_reference_90));
  }

}

function refresh_enquiry_ref_90_days () {
  $ci = & get_instance();
  $ci->load->model('campaign_messages');

  //as we want  it for everyone who  has been sent messages
  $ts_1_day= 0; //time() - (1 * $ci->config->item('days_to_ts_factor'));
  $enquiry_ids = $ci->campaign_messages->list_enquiry_ids_from_messages_sent($ts_1_day);
  foreach ($enquiry_ids as $enquiry_id) {
    update_enquiriy_ref_90_days($enquiry_id);
  }
}

function update_enquiriy_ref_90_days($enquiriy_id) {
  $ci = & get_instance();
  $ci->load->model("enquiries");
  $ci->load->model("campaign_messages");

  $o =  $ci->campaign_messages->get_latest_enquiry_sent_ts_mail_ref($enquiriy_id);
  if($o) {
    $email_reference_90 = get_email_reference_90_days($o->sent_ts, $o->reference);
    $ci->enquiries->update($enquiriy_id, array('email_reference_90'=>$email_reference_90));
  }

}
function get_lapsed_duration_label($stage, $latest_order_closed_ts) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $label = "L".$stage;
  $durn_sec = 0;
  if($latest_order_closed_ts > 0) {
    $durn_sec = time() - $latest_order_closed_ts;
    if($stage ==   Customers::LAPSED_STAGE_1) {
      $durn_sec -= (30 * $ci->config->item('days_to_ts_factor'));
    }
    else if($stage ==   Customers::LAPSED_STAGE_2) {
      $durn_sec -= (60 * $ci->config->item('days_to_ts_factor'));
    }
    else if($stage ==   Customers::LAPSED_STAGE_3) {
      $durn_sec -= (90 * $ci->config->item('days_to_ts_factor'));
    }
  }
  $durn = round($durn_sec/24*60*60);
  if($stage == 1 && $durn >= 15) {
    $label .=".15";
  }
  if($stage == 3 && $durn >30) {
    $label .=".30+";
  }
  return $label;
}

function get_lapsed_stage($latest_order_closed_ts) {
  $ci = & get_instance();
  $ci->load->model('customers');

  $ts_30 = time() -  (30 * $ci->config->item('days_to_ts_factor'));
  $ts_60 = time() -  (60 * $ci->config->item('days_to_ts_factor'));
  $ts_90 = time() -  (90 * $ci->config->item('days_to_ts_factor'));
  $stage =0;
  if($latest_order_closed_ts <= $ts_30 && $latest_order_closed_ts > $ts_60 ) {
    $stage =   Customers::LAPSED_STAGE_1;
  }
  else if($latest_order_closed_ts <= $ts_60 && $latest_order_closed_ts > $ts_90 ) {
    $stage =   Customers::LAPSED_STAGE_2;
  }
  else if( $latest_order_closed_ts <= $ts_90 ) {
    $stage =   Customers::LAPSED_STAGE_3;
  }
  return $stage;
}

function get_lapsed_customer_criteria ($stage, $grade_type='', $customer_country='') {
  $ci = & get_instance();
  $ci->load->model('campaigns');
  $ci->load->model('campaign_messages');
  $ci->load->model('customers');
  $ci->load->model('unsubscriptions');


  $ts_14 = time() -  (14 * $ci->config->item('days_to_ts_factor'));

  $ts_30 = time() -  (30 * $ci->config->item('days_to_ts_factor'));
  $ts_60 = time() -  (60 * $ci->config->item('days_to_ts_factor'));
  $ts_90 = time() -  (90 * $ci->config->item('days_to_ts_factor'));

  $criteria= " skipped_ts = '0' ";
  if($customer_country == Customers:: COUNTRY_UK) {
    $criteria .= " AND (customers.billing_country  = 'GB' AND customers.shipping_country  = 'GB') ";
  }
  else if($customer_country == Customers:: COUNTRY_NON_UK) {
    $criteria .= " AND (customers.billing_country  <> 'GB'  OR customers.shipping_country  <> 'GB') ";
  }

  if($grade_type == Customers::NON_BRONZE_NON_COPPER_GRADE) {
    $criteria .= " AND (customers.account_type NOT LIKE 'BRONZE%')  AND (customers.account_type NOT LIKE 'COPPER%') ";
  }
  else if($grade_type == Customers::BRONZE_GRADE) {
    $criteria .= " AND customers.account_type  LIKE 'BRONZE%' ";
  }
  else if($grade_type == Customers::COPPER_GRADE) {
    $criteria .= " AND customers.account_type  LIKE 'COPPER%' ";
  }


  if($stage == Customers::LAPSED_STAGE_1) {
    $criteria .= " AND lapsed_email_ts < $ts_14 AND latest_order_closed_ts <= $ts_30 AND latest_order_closed_ts > $ts_60  ";
  }
  else if($stage == Customers::LAPSED_STAGE_2) {
    $criteria .= " AND lapsed_email_ts < $ts_14 AND latest_order_closed_ts <= $ts_60 AND latest_order_closed_ts > $ts_90 ";
  }
  else if($stage == Customers::LAPSED_STAGE_3) {
    $criteria .= " AND lapsed_email_ts < $ts_14 AND latest_order_closed_ts <= $ts_90 ";
  }

  $pending_customer_ids = $ci->campaign_messages->list_customer_ids_pending_campaign_types(array(CAMPAIGN_TYPE_LAPSED_CUSTOMER));

  $unsubscribed_customer_ids = $ci->unsubscriptions->list_unsubscribed_customer_ids();

  $exclude_customer_ids = array_unique(array_merge($pending_customer_ids, $unsubscribed_customer_ids));


  if(!empty($exclude_customer_ids)) {
    $exclude_customer_ids_str = "'".implode("','", $exclude_customer_ids)."'";
    $criteria .= " AND customers.id not IN ($exclude_customer_ids_str) ";
  }

  //exclude auto lapsed
  $criteria .= " AND (customer_type  not like 'vehicle%' AND  customer_type  not like 'municipal%' AND customer_type  not like 'commercial%' AND  customer_type  not like 'lease%' AND  customer_type not like 'haulage%' AND  customer_type not like 'factor%' OR  customers.performance_score < 2 ) ";

  //  $criteria .= " AND customers.performance_score < 2 ";



  return $criteria;
}

function get_auto_lapsed_customer_criteria ($stage) {
  $ci = & get_instance();
  $ci->load->model('campaigns');
  $ci->load->model('campaign_messages');
  $ci->load->model('customers');
  $ci->load->model('unsubscriptions');
  $ci->load->model('settings');



  $criteria= " auto_lapsed_skipped_ts = '0' ";

  /*if($stage == Customers::LAPSED_STAGE_1) {
  $criteria .= " AND lapsed_email_ts < $ts_14 AND latest_order_closed_ts <= $ts_30 AND latest_order_closed_ts > $ts_60  ";
}
else if($stage == Customers::LAPSED_STAGE_2) {
$criteria .= " AND lapsed_email_ts < $ts_14 AND latest_order_closed_ts <= $ts_60 AND latest_order_closed_ts > $ts_90 ";
}*/


$pending_customer_ids = $ci->campaign_messages->list_customer_ids_pending_campaign_types(array(CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER));

$unsubscribed_customer_ids = $ci->unsubscriptions->list_unsubscribed_customer_ids();

$hide_customer_ids = array();
$should_hide_customers = $ci->settings->get_value(Settings::LAPSED_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_EMAIL_IN_7_DAYS);

if($should_hide_customers == VALUE_YES) {
  $ts_7_day= time() - (7 * $ci->config->item('days_to_ts_factor'));
  $hide_customer_ids = $ci->campaign_messages->list_customer_ids_from_messages_sent($ts_7_day);

}




$exclude_customer_ids = array_unique(array_merge($pending_customer_ids, $unsubscribed_customer_ids, $hide_customer_ids));


if(!empty($exclude_customer_ids)) {
  $exclude_customer_ids_str = "'".implode("','", $exclude_customer_ids)."'";
  $criteria .= " AND customers.id not IN ($exclude_customer_ids_str) ";
}


$show_gb_customers_only = $ci->settings->get_value(Settings::LAPSED_CUSTOMER_SHOW_GB_CUSTOMERS_ONLY);

if($show_gb_customers_only == VALUE_YES) {
  $criteria .= " AND customers.shipping_country = 'GB' ";
}

$criteria .= " AND (customer_type like 'vehicle%' OR  customer_type like 'municipal%' OR customer_type like 'commercial%' OR  customer_type like 'lease%' OR customer_type like 'haulage%' OR customer_type like 'factor%') ";

$criteria .= " AND customers.performance_score >= 2 ";

return $criteria;
}

function get_auto_lapsed_catalog_customer_criteria ($customer_type="", $should_hide_customers_catalog_sent_before_7_days = false, $show_uk_customers_only = false) {
  $ci = & get_instance();
  $ci->load->model('catalog_requests');
  $ci->load->model('customers');
  $ci->load->model('settings');



  $criteria= " auto_lapsed_catalog_skipped_ts = '0' ";

  if($customer_type) {
    $criteria .= " AND (LOWER(customers.customer_type) = '". strtolower($customer_type). "') ";
  }



  $pending_customer_ids = $ci->catalog_requests->list_customer_ids_pending_campaign_types(array(CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER_CATALOG));



  $hide_customer_ids = array();
  //$should_hide_customers = $ci->settings->get_value(Settings::AUTO_LAPSED_CATALOG_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_CATALOG_IN_7_DAYS);


  if($should_hide_customers_catalog_sent_before_7_days == VALUE_YES) {
    $ts_7_day= time() - (7 * $ci->config->item('days_to_ts_factor'));
    $hide_customer_ids = $ci->catalog_requests->list_customer_ids_from_catalogs_sent($ts_7_day);

  }


  //  $show_uk_customers_only = $ci->settings->get_value(Settings::AUTO_LAPSED_CATALOG_SHOW_UK_CUSTOMERS_ONLY);
  if($show_uk_customers_only == VALUE_YES) {
    $criteria .= " AND (customers.shipping_country = 'GB' OR customers.billing_country = 'GB') ";
  }


  $exclude_customer_ids = array_unique(array_merge($pending_customer_ids,  $hide_customer_ids));


  if(!empty($exclude_customer_ids)) {
    $exclude_customer_ids_str = "'".implode("','", $exclude_customer_ids)."'";
    $criteria .= " AND customers.id not IN ($exclude_customer_ids_str) ";
  }


  //  $criteria .= " AND (customer_type like 'vehicle%' OR  customer_type like 'municipal%' OR customer_type like 'commercial%' OR  customer_type like 'lease%' OR customer_type like 'haulage%' OR customer_type like 'factor%') ";

  //  $criteria .= " AND (LOWER(account_type) like 'platinum%' OR  LOWER(account_type) like 'gold%' OR LOWER(account_type) like 'silver%' OR  LOWER(account_type) like 'bronze%' ) ";

  $criteria_1 = " ( (LOWER(account_type) like 'platinum%' OR  LOWER(account_type) like 'gold%') AND  (customer_type like 'municipal%' OR customer_type like 'haulage%') AND (total_spend > 5000 AND total_spend <= 10000) ) ";

  $criteria_2 = " (( LOWER(account_type) like 'silver%') AND  (customer_type like 'factor%' ) AND (total_spend > 1000 AND total_spend <= 5000) ) ";

  $criteria_3 = " (( LOWER(account_type) like 'bronze%')  AND (total_spend < 1000) ) ";

  $criteria_4 = " ((customer_type like 'lease%')  AND (total_spend > 10000) ) ";

  $criteria_5 = " ( customer_type like 'commercial%' OR customer_type like 'vehicle%') ";

  $criteria =  $criteria. " AND  ($criteria_1 OR $criteria_2 OR  $criteria_3 OR  $criteria_4 OR $criteria_5)";


  return $criteria;
}



function get_lapsed_enquiry_criteria () {
  $ci = & get_instance();
  $ci->load->model('campaigns');
  $ci->load->model('campaign_messages');
  $ci->load->model('unsubscriptions');
  $ci->load->model('settings');



  $criteria= "";
  $hide_enquiries_having_email_address = $ci->settings->get_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_EMAIL_ADDRESS);
  if($hide_enquiries_having_email_address == VALUE_YES) {
    $and = trim($criteria) ? "AND" : "";
    $criteria .= " $and (enquiries.email = '') ";
  }

  $hide_enquiries_having_no_email_address = $ci->settings->get_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_NO_EMAIL_ADDRESS);
  if($hide_enquiries_having_no_email_address == VALUE_YES) {
    $and = trim($criteria) ? "AND" : "";
    $criteria .= " $and (enquiries.email <> '') ";
  }

  $hide_enquiries_linked_to_customers = $ci->settings->get_value(Settings::LAPSED_ENQUIRY_HIDE_ENQUIRIES_LINKED_TO_CUSTOMERS);
  if($hide_enquiries_linked_to_customers == VALUE_YES) {
    $and = trim($criteria) ? "AND" : "";
    $criteria .= " $and (enquiries.customer_id = 0) ";
  }


  $country_filter = automated_get_lapsed_enquiry_country_filter();
  if($country_filter) {
    $and = trim($criteria) ? "AND" : "";
    $criteria .= " $and (enquiries.country = '$country_filter') ";
  }


  $and = trim($criteria) ? "AND" : "";
  $criteria .= " $and (enquiries.exclude_from_lapsed = ".VALUE_NO.") ";


  $pending_enquiry_ids = $ci->campaign_messages->list_enquiry_ids_pending_campaign_types(array(CAMPAIGN_TYPE_LAPSED_ENQUIRY));
  $unsubscribed_enquiry_ids = $ci->unsubscriptions->list_unsubscribed_enquiry_ids();

  $exclude_enquiry_ids = array_unique(array_merge($pending_enquiry_ids, $unsubscribed_enquiry_ids));

  if(!empty($exclude_enquiry_ids)) {
    $exclude_enquiry_ids_str = "'".implode("','", $exclude_enquiry_ids)."'";
    $and = trim($criteria) ? "AND" : "";
    $criteria .= " $and enquiries.id not IN ($exclude_enquiry_ids_str)  ";
  }



  return $criteria;
}

function get_welcome_stage_criteria ($stage) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('campaigns');
  $ci->load->model('campaign_messages');
  $ci->load->model('short_campaign_messages');

  $criteria= " welcome_stage = '$stage' ";

  if($stage ==  Customers::WELCOME_STAGE_3) {
    $criteria .= " AND customers.welcome_skip_till_next_order = '".VALUE_NO."' ";
    $criteria .= " AND  (  customers.feedback_date = '0000-00-00 00:00:00' OR customers.feedback_date IS NULL ) ";

    $closed_ts_before_7_days= time() - (7 * $ci->config->item('days_to_ts_factor'));
    // 7 days after they have a closed order
    $criteria .= " AND (customers.latest_order_closed_ts <= '$closed_ts_before_7_days') ";


  }

  $pending_email_customer_ids = $ci->campaign_messages->list_customer_ids_pending_campaign_types(array(CAMPAIGN_TYPE_WELCOME));
  $pending_mms_customer_ids = $ci->short_campaign_messages->list_customer_ids_pending_campaign_types(array(CAMPAIGN_TYPE_WELCOME));

  $pending_customer_ids = array_merge($pending_email_customer_ids,  $pending_mms_customer_ids);

  if(!empty($pending_customer_ids)) {
    $pending_customer_ids_str = "'".implode("','", $pending_customer_ids)."'";
    $criteria .= " AND customers.id not IN ($pending_customer_ids_str) ";
  }
  if($stage !=  Customers::WELCOME_STAGE_3) {
    $status_str= "'".implode("','", array(MESSAGE_STATUS_NONE,  MESSAGE_STATUS_ERROR))."'";
    $criteria .= " AND customers.welcome_email_status  IN ($status_str)  AND customers.welcome_mms_status  IN ($status_str) ";
  }

  return $criteria;
}

function refresh_crm () {
  $ci = & get_instance();
  $ci->load->model('settings');
  $ci->load->helper('fixably');
  $ci->load->helper('aftership');
  $ci->load->helper('cloudtalk');
  //	$ci->load->helper('vq');
  $ci->load->helper('mailchimp');
  $ci->load->helper('twilio');
  $ci->load->helper('cloudtalk');
  $ci->load->helper('stannp');
  $ci->load->helper('part_analysis');



  $refresh_status_val = $ci->settings->get_value(Settings::REFRESH_CRM_REQUEST_STATUS);

  if( !$refresh_status_val || $refresh_status_val == Settings::JOB_NONE) {
    return;
  }
  $time_in_hours = $ci->settings->get_value(Settings::REFRESH_CRM_REQUEST_HRS);
  $refresh_type = $ci->settings->get_value(Settings::REFRESH_CRM_REFRESH_TYPE);

  if( $refresh_status_val == Settings::JOB_INPROGRESS) {
    logi("refresh_crm:  refresh  ($refresh_type) request is in-progress.");
    return;
  }



  if(!$time_in_hours || $time_in_hours <= 0) {
    logi("refresh_crm:  refresh ($refresh_type) request - invalid duration value: ".$time_in_hours);
    return;
  }

  $ci->settings->set_value(Settings::REFRESH_CRM_REQUEST_STATUS, Settings:: JOB_INPROGRESS);

  $message = "";

  try {
    $api_ts = time() - 	$time_in_hours * 60 * 60;

    $total_call_logs = 0;
    $total_custom_fields = 0;
    $total_catalog_templates = 0;
    $total_part_analysis_summary_records = 0;


    if($refresh_type == 'all' || $refresh_type == 'call_logs') {
      logi("refresh_crm:  refresh  ($refresh_type) refresh_call_logs started.");
      $total_call_logs = refresh_call_logs($api_ts);
      logi("refresh_crm:  refresh  ($refresh_type) refresh_call_logs ended.");
    }

    if($refresh_type == 'all' || $refresh_type == 'custom_fields') {
      logi("refresh_crm:  refresh  ($refresh_type) refresh_custom_fields started.");
      $total_custom_fields = refresh_custom_fields();
      logi("refresh_crm:  refresh  ($refresh_type) refresh_custom_fields ended.");
    }
    if($refresh_type == 'all' || $refresh_type == 'catalog_templates') {
      logi("refresh_crm:  refresh  ($refresh_type) stannp_refresh_catalog_templates started.");
      $total_catalog_templates = stannp_refresh_catalog_templates();
      logi("refresh_crm:  refresh  ($refresh_type) stannp_refresh_catalog_templates ended.");
    }
    if($refresh_type == 'all' || $refresh_type == 'part_analysis_summary') {
      logi("refresh_crm:  refresh  ($refresh_type) part_analysis_refresh_summary started.");
      $total_part_analysis_summary_records = part_analysis_refresh_summary();
      logi("refresh_crm:  refresh  ($refresh_type) part_analysis_refresh_summary ended.");
    }


    $customer_ids = array();
    $total_orders = 0;
    $total_invoices = 0;
    $total_parts = 0;
    $total_trackings = 0;
    $leads = array("n_leads" => 0, 'n_sessions' => 0);
    $total_campaigns = 0;
    $total_short_messages =0;

    if($refresh_type == 'all' || $refresh_type == 'customers') {
      logi("refresh_crm:  refresh  ($refresh_type) refresh_customers started.");
      $customer_ids = refresh_customers("", $api_ts);
      logi("refresh_crm:  refresh  ($refresh_type) refresh_customers ended.");

      if(!empty($customer_ids)) {
        logi("refresh_crm:  refresh  ($refresh_type) update_cloudtalk_contact started.");
        foreach ($customer_ids as $customer_id)  {
          if (ENVIRONMENT == 'production'  ) {
            update_cloudtalk_contact($customer_id);
          }
        }
        logi("refresh_crm:  refresh  ($refresh_type) update_cloudtalk_contact ended.");
      }

    }

    if($refresh_type == 'all' || $refresh_type == 'orders') {
      logi("refresh_crm:  refresh  ($refresh_type) refresh_orders started.");
      $total_orders = refresh_orders("", $api_ts);
      logi("refresh_crm:  refresh  ($refresh_type) refresh_orders ended.");

    }

    if($refresh_type == 'all' || $refresh_type == 'invoices') {
      logi("refresh_crm:  refresh  ($refresh_type) refresh_invoices started.");
      $total_invoices =  refresh_invoices("", $api_ts);
      logi("refresh_crm:  refresh  ($refresh_type) refresh_invoices ended.");
    }

    if($refresh_type == 'all' || $refresh_type == 'parts') {
      logi("refresh_crm:  refresh  ($refresh_type) refresh_parts started.");
      $total_parts =  refresh_parts("", $api_ts);
      logi("refresh_crm:  refresh  ($refresh_type) refresh_parts ended.");
    }

    if($refresh_type == 'all' || $refresh_type == 'customer_dates') {

      logi("refresh_crm:  refresh  ($refresh_type) refresh_dates started.");
      refresh_dates();
      logi("refresh_crm:  refresh  ($refresh_type) refresh_dates ended.");
    }





    if($refresh_type == 'all' || $refresh_type == 'twilio_messages') {
      $called_from_webservice = false;
      logi("refresh_crm:  refresh  ($refresh_type) refresh_twilio_messages started.");
      $total_short_messages = refresh_twilio_messages($api_ts, $called_from_webservice);
      logi("refresh_crm:  refresh  ($refresh_type) refresh_twilio_messages ended.");
    }

    if($refresh_type == 'all' || $refresh_type == 'mailchimp_campaign_notes') {

      if (ENVIRONMENT == 'production'  ) {
        //$total_trackings = refresh_trackings("", $api_ts);
      }

      //$leads = refresh_leads( $api_ts);
      logi("refresh_crm:  refresh  ($refresh_type) refresh_campaign_notes started.");
      $total_campaigns = refresh_campaign_notes($api_ts);
      logi("refresh_crm:  refresh  ($refresh_type) refresh_campaign_notes ended.");


    }



    $words = array();
    $words[] = count($customer_ids). " customer records";
    $words[] = "$total_orders order records";
    $words[] = "$total_invoices invoice records";
    $words[] = "$total_parts product/part records";
    $words[] = "$total_campaigns campaign records";
    $words[] = "$total_short_messages short messages";
    $words[] = "$total_call_logs call logs";
    $words[] = "$total_custom_fields custom fields";
    $words[] = "$total_catalog_templates catalogue templates";
    $words[] = "$total_part_analysis_summary_records part analysis summary records";
    $words[] = $leads["n_leads"]. " website leads";
    $words[] = $leads["n_sessions"]. " website sessions";


    $date_str = utc_to_london_formatted_dmyhi(time());
    $message = "Refresh CRM ($refresh_type): COMPLETED - $date_str <br> ".@implode(",<br>",$words). " updated.";

    logi($message);


  } catch (exception $excep) {
    $date_str = utc_to_london_formatted_dmyhi(time());
    $message = "Refresh CRM ($refresh_type): ERROR - $date_str ". $excep->getMessage();
    loge($message);
  }

  $ci->settings->set_value(Settings::REFRESH_CRM_REQUEST_STATUS, Settings:: JOB_NONE);
  $ci->settings->set_value(Settings::REFRESH_CRM_LAST_MESSAGE, $message);


}

function get_next_schedule_ts_excluding_weekend($from_ts) {
  $ci = & get_instance();
  $ci->load->model('settings');


  $day_secs = 24*60*60;
  $ts = $from_ts;
  if($ts <= 0) {
    $ts = time();
    $week_day = date('w', $ts);

    if($week_day == 5) {
      $ts = $ts + 3*$day_secs;
    }
    else if($week_day == 6) {
      $ts = $ts + 2*$day_secs;
    }
    else  {
      $ts = $ts + $day_secs;
    }
    return $ts;

  }

  $ndays = $ci->settings->get_value(Settings::AUTO_LAPSED_SCHEDULE_INTERVAL);


  //$from_date = date('Y-m-d 00:00:01',  $from_ts);
  //$ts = strtotime($from_date);

  $n = 0;
  while($n < $ndays) {
    $ts = $ts + $day_secs;
    $week_day = date('w', $ts) ;
    if($week_day == 0 || $week_day == 6) {
      continue;
    }

    $n++;

  }

  $today_start_ts = strtotime('today');
  $end_of_yesterday_ts = $today_start_ts - 1;
  if ($ts < $today_start_ts) {
    $ts = time();
    $week_day = date('w', $ts);
    if($week_day == 0) {  //sunday
      $ts = $ts + $day_secs;
    }
    else if($week_day == 6) { //saturday
      $ts = $ts + 2*$day_secs;
    }

  }

  return $ts;
}

function get_next_email_flow_template($customer) {
  $ci = & get_instance();
  $ci->load->model('email_flows');
  $ci->load->model('email_flow_templates');
  $ci->load->model('message_templates');

  $email_flow_id = '';
  $current_priority = 0;


  $email_flow_template = $customer->last_email_flow_template_id ? $ci->email_flow_templates->get_by_pk($customer->last_email_flow_template_id) : null;


  if($email_flow_template) {
    $email_flow_id = $email_flow_template->email_flow_id;
    $current_priority = $email_flow_template->priority;
  }
  else {
    $email_flow = $ci->email_flows->get_default();
    $email_flow_id = $email_flow->id;
    $current_priority = 0;

  }
  $next_priority_template = get_next_priority_template($email_flow_id, $current_priority, $customer);



  if(is_null($next_priority_template)) {
    $next_priority_template = get_next_priority_template($email_flow_id, -1, $customer);

  }

  //respond_error("Something failed, customer dataset can not be found.".print_r($email_flow_id, true));

  return $next_priority_template;
}
function get_next_priority_template($email_flow_id, $current_priority, $customer) {
  $ci = & get_instance();
  $ci->load->model('email_flow_templates');
  $ci->load->model('message_templates');

  $criteria = "priority > $current_priority";
  $records = $ci->email_flow_templates->list_records(0, '', 'priority', 'asc', $email_flow_id, $criteria);


  $customer_fleets = get_customer_fleets($customer);


  foreach ($records as $next_email_flow_template) {

    if($next_email_flow_template->template_vehicle_make_id == VEHICLE_MAKE_ANY) {
      return $next_email_flow_template;
    }
    if($next_email_flow_template->template_vehicle_make_id == VEHICLE_MAKE_MERCEDES) {

      if(in_array("Mercedes", $customer_fleets)) {
        return $next_email_flow_template;
      }
    }
    if($next_email_flow_template->template_vehicle_make_id == VEHICLE_MAKE_DAF) {


      if(in_array("DAF", $customer_fleets)) {
        return  $next_email_flow_template;
      }

    }
    if($next_email_flow_template->template_vehicle_make_id == VEHICLE_MAKE_MAN) {
      if(in_array("MAN", $customer_fleets)) {
        return  $next_email_flow_template;
      }
    }
    if($next_email_flow_template->template_vehicle_make_id == VEHICLE_MAKE_SCANIA) {
      if(in_array("Scania", $customer_fleets)) {
        return  $next_email_flow_template;
      }
    }
    if($next_email_flow_template->template_vehicle_make_id == VEHICLE_MAKE_VOLVO) {
      if(in_array("Volvo", $customer_fleets)) {
        return  $next_email_flow_template;
      }
    }
    if($next_email_flow_template->template_vehicle_make_id == VEHICLE_MAKE_IVECO) {
      if(in_array("Iveco", $customer_fleets)) {
        return  $next_email_flow_template;
      }
    }
    if($next_email_flow_template->template_vehicle_make_id == VEHICLE_MAKE_RENAULT) {
      if(in_array("Renault", $customer_fleets)) {
        return  $next_email_flow_template;
      }
    }

  }
  return null;
}

function get_effective_email_flow_template ($customer) {
  $ci = & get_instance();
  $ci->load->model('email_flow_templates');
  $effective_email_flow_template = null;
  if($customer->email_flow_template_id) {
    $effective_email_flow_template = $ci->email_flow_templates->get_by_pk_message_template_joined($customer->email_flow_template_id);
  }
  else {
    $effective_email_flow_template = get_next_email_flow_template($customer);
  }
  return $effective_email_flow_template;
}

function update_records_with_has_email_else_where ($record) {
  $ci = & get_instance();
  $ci->load->model('customers');
  $ci->load->model('contacts');
  $ci->load->model('marketing_leads');

  $record->has_email_else_where = false;
  if(isset($record->email) && $record->email) {
    if($ci->customers->get_is_email_exists($record->email)) {
      $record->has_email_else_where = true;
    }
    else if($ci->contacts->get_is_email_exists($record->email)) {
      $record->has_email_else_where = true;
    }
    else if($ci->marketing_leads->get_is_email_exists($record->email)) {
      $record->has_email_else_where = true;
    }
  }
  else if(isset($record->phone) && $record->phone) {
    if($ci->customers->get_is_email_exists_by_phone_approx($record->phone)) {
      $record->has_email_else_where = true;
    }
    else if($ci->contacts->get_is_email_exists_by_phone_approx($record->phone)) {
      $record->has_email_else_where = true;
    }
    else if($ci->marketing_leads->get_is_email_exists_by_phone_approx($record->phone)) {
      $record->has_email_else_where = true;
    }
  }
  return $record;
}


function automated_update_enquiry_customer_id() {
  _update_enquiry_customer_id_by_phone();
  _update_enquiry_customer_id_by_email();
}

function _update_enquiry_customer_id_by_phone() {
  $ci = & get_instance();
  $ci->load->model('enquiries');
  $ci->load->model('customers');

  $search_text="";
  $cols=array('enquiries.id', 'enquiries.phone');
  $criteria = " enquiries.phone <> '' AND enquiries.customer_id='' ";

  $enquiries_missing_customer_id = $ci->enquiries-> list_records(0, '', 'enquiries.api_ts', 'desc', $search_text, $cols, $criteria);

  foreach ($enquiries_missing_customer_id as $enquiry) {
    $customer_id = $ci->customers->get_customer_id_by_phone($enquiry->phone);
    if($customer_id) {
      logi(" _update_enquiry_customer_id_by_phone Enquiry  $enquiry->id  assigned to customer $customer_id ");
      $ci->enquiries->update( $enquiry->id, array('customer_id' => $customer_id));
    }
  }
}
function _update_enquiry_customer_id_by_email() {
  $ci = & get_instance();
  $ci->load->model('enquiries');
  $ci->load->model('customers');

  $search_text="";
  $cols=array('enquiries.id', 'enquiries.email');
  $criteria = " enquiries.email <> '' AND enquiries.customer_id='' ";

  $enquiries_missing_customer_id = $ci->enquiries-> list_records(0, '', 'enquiries.api_ts', 'desc', $search_text, $cols, $criteria);

  foreach ($enquiries_missing_customer_id as $enquiry) {
    $customer = $ci->customers->get_by_email($enquiry->email, array('id'));
    if($customer) {
      logi(" _update_enquiry_customer_id_by_email Enquiry  $enquiry->id  assigned to customer $customer->id ");
      $ci->enquiries->update( $enquiry->id, array('customer_id' => $customer->id));
    }
  }
}
