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
	 $ci->load->helper("fixably");




$notes = $ci->fixably_notes->tmp_list(20029559);
foreach ($notes as $note) {
	var_dump(utc_to_london_formatted_dmyhi($note->api_ts));
}
//1779286985

}catch (Exception $e) {
		echo $e->getMessage();
		var_dump( 'CRON - Error '.$e->getMessage());

}
