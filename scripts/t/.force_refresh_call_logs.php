<?php
/*
* Created on February 26, 2026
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
	$ci->load->model("call_logs");
	$ci->load->helper("cloudtalk");
	$records = $ci->call_logs->list_ids();
	$n =0;

	foreach ($records as $record) {
		//force refresh
		refresh_call_log_by_id($record->id);
		echo("Refreshed call log: ". $record->id);
		echo "\n";
		$n++;

	}
	echo "Refreshed $n call logs\n";


//	var_dump(" sujmmary get_by_phone_approx" .  $ci->call_logs->get_by_phone_approx("123", "4413 94647 177"));


}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}
