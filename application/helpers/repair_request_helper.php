<?php
/*
* Created on March 28, 2026
*
* Bispark Software Services
* www.bispark.com
*/

function register_repair_request ($order_id) {
  	$ci = & get_instance();
    $ci->load->model('repair_requests');
    $ci->load->model('customers');
    $ci->load->model('orders');

    $customer_id = $ci->orders->get_customer_id($order_id);
    if(!$customer_id) {
      throw new Exception ("register_repair_request: Invalid order, no customer ID found.");
    }
    $customer = $ci->customers->get_by_pk($customer_id);
    if(!$customer) {
      throw new Exception ("register_repair_request: No customer dataset found.");
    }
    $repair_request = $ci->repair_requests->get_by_order_id($order_id, array('id'));
    if(!is_null($repair_request)) {
      return $repair_request->id;
    }
    $values = array();
    $values['order_id'] = $order_id;
    $values['uid'] = uniqid();
    $values['user_id'] = get_user_id();

    $values['status_id'] = Repair_requests::PENDING;

    $repair_request_id = $ci->repair_requests->create($values);

    if(is_null($repair_request_id)) {
      throw new Exception ("register_repair_request: Error while registering repair request: $order_id.");
    }
    return $repair_request_id;
}


function repair_request_get_insurance_type_label ($insurance_type_id) {
  $ci = & get_instance();
  $ci->load->model("repair_requests");
  $label = "";
  if($insurance_type_id == Repair_requests::INSURANCE_TYPE_500) {
    $label = 'Parcel Insured on Collection and Delivery up to £500.00. Customer Charge -- £11.75';
  }
  else if($insurance_type_id == Repair_requests::INSURANCE_TYPE_1000) {
    $label = 'Parcel Insured on Collection and Delivery up to £1000.00. Customer Charge -- £23.50';
  }
  return $label;
}

function repair_request_download_pdf ($file_url, $cont, $pdf_name, $size=0) {
	$content = $cont ? $cont : file_get_contents($file_url);

	if ($content === FALSE) {
		throw new Exception('No file found.');
	}
	if(!$size) {
		$size = strlen($content);
	}


	header("Cache-Control: public");
	header("Content-Description: File Transfer");
	header('Content-disposition: attachment; filename=' . $pdf_name);
	header("Content-type: application/pdf");
	header("Content-Transfer-Encoding: binary");
	header('Content-Length: ' . $size);
	echo $content;
}

function repair_request_add_insurance_line_items ($order_id, $insurance_type_id) {
  $ci = & get_instance();
  $ci->load->model("repair_requests");
  $ci->load->helper("fixably");

  $values = array();

  if($insurance_type_id == Repair_requests::INSURANCE_TYPE_500) {
    $values =  $ci->config->item('INS_500');
  }
  else if($insurance_type_id == Repair_requests::INSURANCE_TYPE_1000) {
    $values =  $ci->config->item('INS_1000');
  }
  if(empty($values)) {
    throw new Exception("Invalid INS types");
  }
  fixably_add_order_line($order_id, $values['product_id'], 1,  $values['price_range'],$values['price'], $values['VAT']);
  refresh_orders($order_id);
}



function repair_request_send_ups_label_mail($sender_id, $order_id, $label_download_url, $tracking_number, $preferred_email="") {
  $ci = & get_instance();
  $ci->load->model("orders");
  $ci->load->model('users');
  $ci->load->model('settings');
  $ci->load->model('campaign_messages');
  $ci->load->helper('campaign');


  $o = $ci->orders->get_by_pk($order_id, array('customer_id', 'internal_reference'));
  $customer_id = $o->customer_id;
  $internal_reference = $o->internal_reference;

  $message_template_id = $ci->settings->get_value(Settings::REPAIR_REQUEST_UPS_LABEL_SENDER_TEMPLATE_ID);
  if(!$message_template_id) {
    throw new Exception("No UPS label sender template found.");
  }




  $sender = $ci->users->get_by_pk($sender_id);

  $from_name =   $sender->first_name;
  $from_email = $sender->email;
  $is_scheduled = false;
  $schedule_date = date('Y-m-d');
  $schedule_hour = get_default_schedule_hour();
  $campaign_id = get_one_one_campaign_id($sender_id, $sender->first_name, $from_name,  $from_email, $is_scheduled, $schedule_date, $schedule_hour);

  $enquiry_ids= array();
  $key_val_assoc = array('[[internal_reference]]'=> $internal_reference,
  '[[tracking_number]]' => $tracking_number,
  '[[order_number]]' => $order_id
);
  $attachment_location =  $label_download_url;
  $ret = create_campaign_message($campaign_id, $message_template_id, array($customer_id), $enquiry_ids, $sender_id, $key_val_assoc, $attachment_location);

  if(!empty($ret['invalid_email_errors']) || !empty($ret['invalid_customer_ids']) ) {
    $error_message = 'Something failed: '.@implode(", ", array_merge($ret['invalid_email_errors'], $ret['invalid_customer_ids']));

    loge("repair_request_send_ups_label_mail ".$error_message);
    throw new Exception($error_message);

  }
  if(count($ret['campaign_message_id_assoc']) <= 0) {
    $error_message = "Something failed: could not send the UPS label email.";
    throw new Exception($error_message);
  }
  $arr = $ret['campaign_message_id_assoc'][0];
  $campaign_message_id = $arr['campaign_message_id'];
  if($preferred_email) {
    $ci->campaign_messages->update($campaign_message_id, array('to_email' => $preferred_email));
  }
  return $campaign_message_id;

}

function repair_request_fixably_update_order_details($order_id, $repair_request_values) {
  $ci = & get_instance();
  $ci->load->helper('fixably');

  $custom_fields = array();
  $custom_fields['chassis-no'] = $repair_request_values['chassis_number'];
  $custom_fields['reg-no'] = $repair_request_values['reg_number'];
  $custom_fields['make'] = $repair_request_values['make'];
  $custom_fields['model'] = $repair_request_values['model'];


  $field_val_assoc = array('reference' =>  $repair_request_values['customer_reference']);


  fixably_update_order($order_id, $field_val_assoc, $custom_fields);
  refresh_orders($order_id);

}

function repair_request_get_allowed_diagnostics_attachment_types() {
  $ci = & get_instance();
  $allowed_types = array();
  foreach ($ci->config->item('report_request_allowed_diagnostics_attachment_extensions') as $extn_type) {
    $allowed_types[] = 'image/'.$extn_type;
  }
  return @implode(", ", $allowed_types);
}

function repair_request_get_is_link_expired ($uid) {
  $ci = & get_instance();
  $ci->load->model('repair_requests');
  $repair_request_sent_ts = $ci->repair_requests->get_campaign_message_sent_ts($uid);
  //$repair_request_sent_ts =  123;
  if($repair_request_sent_ts > 0) {
    $time_elapsed_ts = time() - $repair_request_sent_ts;
    if($time_elapsed_ts > $ci->config->item('repair_request_link_expiry_seconds')) {
      return true;
    }
  }
  return false;
}

function repair_request_create_notes($repair_request) {

  _create_fixably_issue_note($repair_request);
//  _create_form_completed_note($repair_request);

}

function _create_fixably_issue_note($repair_request) {
  $ci = & get_instance();
  $ci->load->helper("fixably");

  $text = 'Repair Form Uploaded';
  if($repair_request->is_form_already_completed == VALUE_YES) {
    $text = "Repair Request Form already completed.";
  }

  fixably_create_order_note($repair_request->order_id, $text, 'INTERNAL');
}

function _create_form_completed_note($repair_request) {
  $ci = & get_instance();
  $ci->load->model("notes");
  $ci->load->model("orders");

  $customer_id = $ci->orders->get_customer_id($repair_request->order_id);

  $values = array();
  $values['note_type'] = 	Notes::TYPE_NONE;
  $values['callback_required'] =  VALUE_YES;
  $values['lapsed_call'] =  VALUE_NO;
  $values['welcome_call'] = VALUE_NO;
  $values['marketing_call'] = VALUE_NO;
  $values['cloudtalk_call'] = VALUE_NO;


  $values['customer_id'] = $customer_id;
  $values['user_id'] = $repair_request->user_id;

  $values['callback_result_text'] = "";
  $ts = time();
  $values['callback_result_ts'] =$ts;

  $text = "uploaded Report Request Form @".utc_to_london_formatted_dmyhi($ts);

  if($repair_request->is_form_already_completed == VALUE_YES) {
    $text = "Repair Request Form already completed.";
  }


  $values['text'] = $text;
  $note_id = $ci->notes->create($values);
  if(is_null($note_id)) {
    throw new Exception ("Error while creating repair request customer note.");
  }
}

function repair_requests_get_collection_block($data, $uris, $status_ids = array(), $customer_id="") {
  $ci = & get_instance();

  $ci->load->model('shipments');
  $ci->load->model('repair_requests');
  $ci->load->model('campaign_messages');

  $data['sort_col'] = 'orders.id';
  $data['sort_order'] = 'desc';



 $page = 1;

  $get = $ci->uri->uri_to_assoc(count($uris));
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }
  $items_per_page =  get_table_rows_per_page();

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $ci->session->set_userdata('cusotmer_collections_sort_col', $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $ci->session->set_userdata('cusotmer_collections_sort_order', $get['sort_order']);
  }


  $sort_col = $ci->session->userdata('cusotmer_collections_sort_col');
  $sort_order = $ci->session->userdata('cusotmer_collections_sort_order');

  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }



  //$status_ids = array($ci->config->item('uk_collection_id'), $ci->config->item('international_collection_id'));
  $offset = $page - 1;

  $data['records'] = $ci->shipments->list_order_collections($offset*$items_per_page, $items_per_page, $data['sort_col'],$data['sort_order'],$customer_id, $status_ids );

  foreach ($data['records'] as $record) {
    $summary = $ci->campaign_messages->get_summary_by_custom_key_value(Repair_requests::CAMPAIGN_MESSAGE_CUSTOM_KEY, $record->repair_request_id);
    $record->total_open_count = $summary ? $summary->total_open_count : 0;
    $record->latest_sent_ts = $summary ? $summary->latest_sent_ts : 0;

    $record->request_form_sent = ($record->message_status_id  == MESSAGE_STATUS_SENT || $record->total_open_count > 0) ? 'Yes' : 'No';
  }


  $data['total_rows'] = $ci->shipments->count_order_collections($customer_id, $status_ids);
  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $ci->load->view('pagination_block', $data, true);




  $data['script_block'] = $ci->load->view('collections/repair_request/script_send_repair_request', array(), true);
  return $data;
}
