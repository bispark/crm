<?php
/*
* Created on Nov 10, 2023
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
	$ci->load->helper('mailchimp');

	_export_to_mailichimp($ci);

	//$since_ts = 0;
	//refresh_mc_campaigns($since_ts);


} catch (Exception $e) {
	echo $e->getMessage();
	loge('error', 'bulk refresh- Error '.$e->getMessage());
}


function _export_to_mailichimp ($ci) {
	$ci->load->model('customers');


	logi( "_export_to_mailichimp - started.");

	$skip_excludes = true;
//	$customers =  $ci->customers->list_records(0, '','created',  'desc', "", "", "", array('id', 'email'), "",  $skip_excludes);

	//$criteria= " (email='MATTHEW@MOTRUCKS.CO.UK') OR (email='dan.fab@drafab.co.uk')";
	$criteria= "";
	$customers =  $ci->customers->list_records(0, '','created',  'desc', "", "", "", array('id', 'email'), $criteria,  $skip_excludes);
;
	foreach ($customers as $customer) {
		if(!$customer->email) {
			continue;
		}
		//in dev and sandbox, only questionbang/tvapp/trackthrough/bisparkdev are exported */
		if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
			if (!str_starts_with($customer->email, 'questionbang') &&
			!str_starts_with($customer->email, 'tvapp') &&
			!str_starts_with($customer->email, 'trackthrough') &&
			$customer->email != 'bisparkdev@gmail.com'
		) {
			/*skip  contacts from export */
			echo "Skipping $customer->email \n";
			continue;

		}


	}

	logi("_export_to_mailichimp: ".$customer->email);
	try {
		echo "_export_to_mailichimp: ".$customer->email."\n";
		$mc_resp= export_customer_to_mc($customer->id);
		if(!$mc_resp || !isset($mc_resp->status)) {
    	echo "_export_to_mailichimp: invalid response \n";
    }
		else {
			update_unsubscription_status_from_mc_response($customer->email, $mc_resp);
		}


	}
	catch (Exception $e) {
		echo $e->getMessage();

	}
}
logi( "bulk mailchimp import - ended.");
}
