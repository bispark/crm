<?php
/*
 * Created on June 15, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

define('CRON', TRUE);

if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) . '/../index.php';
ob_end_clean();


try {

	$ci = & get_instance();
	$ci->load->helper('fixably');
	$ci->load->helper('twilio');


	logi( "bulk refresh - started.");
	//refresh_all_customers_by_id($ci);

/*	$ts = time() - 7 * 24 * 60 * 60;
	refresh_customers("", $ts); //$ts = 1 for from 1970
	refresh_orders("", $ts); //  ("", 1)  to fetch from 1970
//$total_items = refresh_orders("", 1);
logi("BULK CRM REFRESH:  Refresh orders ended: $total_items");*/
//	refresh_invoices();
//	refresh_dates();
//	refresh_customer_summary_values($ci);

	//refresh_twilio_messages($ts);

$total_items =	refresh_parts("", 1);
var_dump($total_items);
//refresh_dates();

  logi( "bulk refresh - ended.");

} catch (Exception $e) {
		echo $e->getMessage();
		loge('error', 'bulk refresh- Error '.$e->getMessage());
}


function refresh_all_customers_by_id ($ci) {
	$ci->load->model('customers');
	$customers =  $ci->customers->list_records(0, '','created',  'desc', "", "", "", array('id'), "",  true);

	foreach ($customers as $customer) {
		refresh_customers($customer->id);
		echo "Refreshed: ".$customer->id. "\n";
	}

}

function refresh_customer_summary_values ($ci) {
	$ci->load->model('customers');
	$customers =  $ci->customers->list_records(0, '','created',  'desc', "", "", "", array('id'), "",  true);
	$refresh_note_ts = true;
	foreach ($customers as $customer) {
		update_customer_summary_values($customer->id, $refresh_note_ts);
	}

}
