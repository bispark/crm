<?php
/*
 * Created on June 15, 2023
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
	$ci->load->model("orders");
	$ci->load->model("fixably_notes");
	$ci->load->model("users");
	$ci->load->helper("workflow");



$order_id =  20032083; //20031888;
$order = $ci->orders->get_by_pk($order_id);

//$day_secs = 24*60*60;
//$time_elapsed_seconds = get_time_elapsed_net_seconds($order->inside_ts, time());
//$order->time_elapsed_days = intval($time_elapsed_seconds/$day_secs);
//$order->received_time_weightage = _workflow_get_received_time_weightage($order->time_elapsed_days);

echo "last order note ".print_r($ci->fixably_notes->get_latest_order_note_by_customer($order->id), true)."\n";

$sales_note = $ci->fixably_notes->get_latest_order_note_by_team_id($order->id, Users::TEAM_SALES);
echo "last sales note ".print_r($sales_note, true)."\n";

$note_elapsed_seconds = get_time_elapsed_net_seconds($sales_note->api_ts, time());
echo "Net Note elapsed seconds ".$note_elapsed_seconds . "\n";
echo "Net Note elapsed days ".$note_elapsed_seconds/(24*60*60) . "\n";

echo "service type ".$order->service_type. "\n";

$score = workflow_get_priority_score($order);

echo "Order: ".$order_id. "\n";

echo "Time received weightage: ".$order->received_time_weightage . " (".$order->time_elapsed_days." days)\n";
echo "Repair/warranty weightage: ".$order->repair_warranty_weightage . "\n";

echo "Note weightage: ".$order->note_weightage . " (".$order->note_elapsed_days. " days) \n";

echo "Score: $score \n";

}catch (Exception $e) {
		echo $e->getMessage();
		var_dump( 'CRON - Error '.$e->getMessage());
}
