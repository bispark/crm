<?php
/*
* Created on July 01, 2026
*
* Bispark Software Services
* www.bispark.com
*/



if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) . '/../../index.php';
ob_end_clean();


try {

	$ci = & get_instance();

	$ci->load->model('customers');
	$ci->load->model('catalog_requests');
	$ci->load->model('catalog_flow_templates');

	$ci->load->helper('catalog');
	$ci->load->helper('fixably');

  //refresh_orders(20000047);
	//register_leaflet_requests();
	//send_leaflet_requests();



//20030132 - 3416
/*
	$customer = $ci->customers->get_by_pk(3416);

	$ci->customers->update($customer->id,  array('last_catalog_flow_template_id' => 1));
	var_dump(date('Y-m-d', $customer->last_catalog_flow_catalog_ts));
	$customer = $ci->customers->get_by_pk(3416);
	$next_catalog_flow_template = get_next_catalog_flow_template_TMP($customer);
	var_dump($next_catalog_flow_template);
*/

//	fix_missing_customer_last_catalog_flow_template_id($ci);

	$customer = $ci->customers->get_by_pk(3764);
	$next_catalog_flow_template = get_next_catalog_flow_template($customer);
	var_dump($next_catalog_flow_template);


}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}

function fix_missing_customer_last_catalog_flow_template_id ($ci) {
	$cols = array('id', 'last_catalog_flow_template_id', 'last_catalog_flow_catalog_ts');
	$skip_excludes = true;
	$criteria = " last_catalog_flow_template_id ='0' AND last_catalog_flow_catalog_ts <> '0'";
	$customers = $ci->customers->list_records(0, '',  'created',  'desc',"", "", "", $cols, $criteria, $skip_excludes);
	var_dump(count($customers));
	foreach ($customers as $customer) {
		$o = $ci->catalog_requests->get_latest_sent_record($customer->id);
		//var_dump($o->template_id);
		$catalog_flow_id="";
		$criteria = "catalog_template_id = '{$o->template_id}'";
		$catalog_flow_templates = $ci->catalog_flow_templates->list_records(0, '', 'priority',  'asc', $catalog_flow_id, $criteria);
		if(count($catalog_flow_templates) == 1) {
			$catalog_flow_template_id =$catalog_flow_templates[0]->id;
			//var_dump($catalog_flow_template_id);
			$ci->customers->update($customer->id, array('last_catalog_flow_template_id' => $catalog_flow_template_id));

		}
	}
}
