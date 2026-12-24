<?php
/*
 * Created on October 30, 2026
 *
 * www.bispark.com
 *
 */

function core_product_get_id_formatted($id,$order_id="") {
  $suffix = "-C";
  if($order_id) {
    $suffix = "-J";
  }
  return $id.$suffix;
}


function get_core_product_purchase_conditions_assoc () {
	$ci = & get_instance();
  $ci->load->model('core_products');
 return array(
	 Core_products::PURCHASE_CONDITION_NA => 'N/A',
 	 Core_products::PURCHASE_CONDITION_NEW => 'New',
	 Core_products::PURCHASE_CONDITION_USED_WORKING => 'Used-Working',
	Core_products::PURCHASE_CONDITION_USED_NON_WORKING => 'Used-Non Working'
	);
}

function get_core_product_purchase_conditions_label ($purchase_condition_id) {
	$ci = & get_instance();

	$core_product_purchase_conditions_assoc = get_core_product_purchase_conditions_assoc();
	return isset($core_product_purchase_conditions_assoc[$purchase_condition_id]) ? $core_product_purchase_conditions_assoc[$purchase_condition_id]: '';
}


function core_product_update_fixably($order_id) {
  $ci = & get_instance();
  $ci->load->helper('fixably');

  $text = 'Job Core Arrived';
  fixably_create_order_note($order_id, $text, 'INTERNAL');

  fixably_update_order($order_id, array('queue' => array('id' => $ci->config->item('eng_update_queue_id'))));

}
