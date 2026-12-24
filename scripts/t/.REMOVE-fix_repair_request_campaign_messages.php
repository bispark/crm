<?php
/*
* Created on April 22, 2026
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
	$ci->load->model("repair_requests");
	$ci->load->model('campaign_messages');

	$records = $ci->repair_requests->TMP_list_records();
	foreach ($records as $record) {
		if($record->campaign_message_id) {
			$ci->campaign_messages->update($record->campaign_message_id, array('custom_key'=>'repair_request_id', 'custom_value'=>$record->id));
			echo "Fixed repair requests: ".$record->id. "\n";
		}
	}


//	var_dump(" sujmmary get_by_phone_approx" .  $ci->call_logs->get_by_phone_approx("123", "4413 94647 177"));


}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}
