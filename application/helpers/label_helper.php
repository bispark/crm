<?php
/*
 * Created on January 13, 2026
 *
 * www.bispark.com
 *
 */
 function label_get_template_id_key($order_id) {
   return "label_template_ids_".$order_id;
 }

function label_get_order_label_template_ids($order_id) {
  $ci = & get_instance();
  $selected_template_ids = array();
  $selected_template_ids_str =  $ci->session->userdata(label_get_template_id_key($order_id),"");
  if($selected_template_ids_str) {
    $selected_template_ids = @explode("|", $selected_template_ids_str);
  }
  return $selected_template_ids;
}
function label_set_order_label_template_ids($order_id, $selected_template_ids) {
  $ci = & get_instance();
  $prev_template_ids = label_get_order_label_template_ids($order_id);
  $template_ids = array_unique(array_merge($prev_template_ids, $selected_template_ids));
  $template_ids_str =  empty($selected_template_ids) ? "": @implode("|", $template_ids);
  $ci->session->set_userdata(label_get_template_id_key($order_id), $template_ids_str);
}
function label_clear_order_label_template_ids($order_id) {
  $ci = & get_instance();
  $ci->session->set_userdata(label_get_template_id_key($order_id),"");
}
function label_get_matching_label_templates($order_id) {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('label_templates');

  $part_numbers = $ci->items->list_order_part_numbers($order_id);
  $order_part_numbers = array();
    $exclude_patterns = array_merge($ci->config->item('order_item_exclude_patterns'), array('CARND'));

  foreach ($part_numbers as $part_number) {
    $str = strtoupper($part_number);

    $exclude = false;
    foreach ($exclude_patterns as $exclude_pattern) {
      if(str_contains($str, strtoupper($exclude_pattern))) {
        $exclude = true;
        break;
      }
    }
    if(!$exclude) {
      $order_part_numbers[] = $part_number;
    }

  }


  $label_templates = array();
  /*if(!empty($order_part_numbers)) {
    $label_templates = $ci->label_templates->list_records('part_number', 'asc', $order_part_numbers);
  }*/
  foreach ($order_part_numbers as $part_number) {
    $label_template = $ci->label_templates->get_by_part_number($part_number);
    if(is_null($label_template)) {
      $label_template = label_get_default_label_template($part_number);
    }
    $label_templates[] = $label_template;
  }


  return $label_templates;
}



function label_get_is_default_label_template_id($id) {
  return str_starts_with(strval($id), "default_");
}
function label_get_part_number_from_default_label_templaet_id($default_label_template_id) {
  return str_replace("default_", "", $default_label_template_id);
}

function label_get_default_label_template ($part_number) {
  $ci = & get_instance();
  $ci->load->model('parts');
  $ci->load->model('settings');

  $label_template = new StdClass;
  $label_template->id = "default_".$part_number;
  $label_template->name = "Default ~ ".$part_number;
  $label_template->product_name = $ci->settings->get_value(Settings::DEFAULT_LABEL_TEMPLATE_PRODUCT_NAME);
  if($label_template->product_name == $ci->config->item('default_label_template_product_name')) {
    $label_template->product_name = $ci->parts->get_name_by_part_number($part_number);
  }
  $label_template->qrcode_path = $ci->settings->get_value(Settings::DEFAULT_LABEL_TEMPLATE_QRCODE_PATH);
  return $label_template;
}
