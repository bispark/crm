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
	$ci->load->model("customers");
	$ci->load->helper("cloudtalk");

	/*

	$skip_excludes = false;
	$criteria = "customers.phone <> ''";
	$cols = array('id');
	$customers = $ci->customers->list_records( 0,  '', 'created',  'desc', "", "", "", $cols, $criteria, $skip_excludes);

	foreach ($customers as $customer) {
		update_cloudtalk_contact($customer->id);
	}*/

/*
	$api_ts = 0; //since 1970
	if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
		$api_ts = time() - 6 * 60 * 60;
	}*/
	$api_ts = time() - 7 * 24 * 60 * 60;
	refresh_call_logs($api_ts);


} catch (Exception $e) {
		echo $e->getMessage();

}
