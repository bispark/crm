<?php
/*
* Created on July 15, 2026
*
* www.bispark.com
*
*/

function order_upload_extract_from_emails () {
  $ci = & get_instance();
	$ci->load->library("google_api");
  $ci->load->model('order_files');

  $max_api_ts = $ci->order_files->get_latest_api_ts(Order_files :: UPLOAD_BY_EMAIL);


	$file_paths_and_ts_size = $ci->google_api->extract_attachments($max_api_ts+1, 20);

  foreach ($file_paths_and_ts_size as $o) {
    $file_path = $o['file'];
    $ts = $o['ts'];
    $file_size = $o['size'];

    $file_name = basename($file_path);

    $arr = order_upload_verify_file ($file_name, $file_size);
    if(isset($arr['error']) && $arr['error']) {
      loge("order_upload_extract_from_emails: $file_name ~ ".$arr['error']);
      continue;
    }

    if(!isset($arr['order_id']) || !$arr['order_id']) {
        loge("order_upload_extract_from_emails: $file_name  - no order ID extracted.");
        continue;
    }
    try {

      $success_file_name = order_upload_create($arr['order_id'], $file_name, $file_path, Order_files:: UPLOAD_BY_EMAIL, $ts);
      if($success_file_name) {
        logi("order_upload_extract_from_emails: $file_path  - uploaded successfully.");
      }
      else {
        loge("order_upload_extract_from_emails, something failed: $file_path  - NOT uploaded.");
      }
    }
    catch (exception $excep) {
      loge("order_upload_extract_from_emails, something failed: ".$excep->getMessage());
      continue;
    }

  }

}

function order_upload_create($order_id, $uploaded_file_name, $tmp_upload_path, $upload_method, $ts = 0) {
  $ci = & get_instance();
  $ci->load->model('order_files');
  $ci->load->helper('fixably');

  $extn = pathinfo($uploaded_file_name,PATHINFO_EXTENSION);
  $uploaded_file_name_without_extension =  str_replace(".$extn", "", $uploaded_file_name);
  $n_matches = $ci->order_files->count_by_order_id_file_name_match_without_extension($order_id, $uploaded_file_name_without_extension);
  //duplicate file
  if($n_matches > 0) {
    $uploaded_file_name = "$uploaded_file_name_without_extension-$n_matches.$extn";
  }



  $tmp_original_path = get_temp_file_path($order_id, preg_replace('/\s+/', '-', $uploaded_file_name));
  rename($tmp_upload_path, $tmp_original_path);
  //loge(file_get_contents($tmp_upload_path));
  $is_public = false;
  fixably_attach_order_file($order_id, $tmp_original_path, $is_public);

  $values = array();
  $values['file_name'] = $uploaded_file_name;
  $values['format'] = $extn;
  $values['upload_method'] = $upload_method;
  $values['order_id'] = $order_id;

  $values['api_ts'] = $ts > 0 ? $ts : time();

  if(!$ci->order_files->create($values)) {
    throw new Exception ("Error while creating order file dataset ~ $uploaded_file_name, upload_method: $upload_method");
  }

  return $uploaded_file_name;

}

function order_upload_verify_file ($uploaded_file_name, $file_size) {
  $ci = & get_instance();
  $ci->load->model('orders');
  $ci->load->model('order_files');
  $ci->load->helper('upload');

  $ext = pathinfo($uploaded_file_name,PATHINFO_EXTENSION);


  $arr = @explode("-", $uploaded_file_name);
  $is_valid_order = false;
  $order_id ="";

  if(isset($arr[0]) && is_numeric($arr[0])) {
    $order_id = (int)$arr[0];
    if($ci->orders->get_is_id_exists($order_id)) {
      $is_valid_order = true;
    }
  }
  if (!$is_valid_order) {
    return array('order_id' => $order_id, 'error' => "No valid order number found in the file name - $uploaded_file_name.");

  }

  //if($ci->order_files->count_by_order_id_file_name($order_id, $uploaded_file_name) > 0 ) {
  //  return array('order_id' => $order_id, 'error' => "File -  $uploaded_file_name already uploaded to the order: $order_id.");
  //}


  $error = validate_order_file_upload($uploaded_file_name, $ext, $file_size);

  return array('order_id' => $order_id, 'error' =>$error);

}
