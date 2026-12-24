<?php
/*
 * Created on November 01, 2024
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

run();

function run () {
	$ci = & get_instance();
	$ci->load->model("settings");
	$ci->load->helper("automated");
	$ci->load->helper("ups_capital");
	$ci->load->helper("catalog");
	$ci->load->helper("order_upload");

	$message = "";

	$job_status_val = $ci->settings->get_value(Settings::CRON_5_STATUS);

	if( $job_status_val == Settings::JOB_INPROGRESS) {
		$start_ts_value =  $ci->settings->get_value(Settings::CRON_5_START_TS);
		$t_lapsed =  time() - $start_ts_value;
		if($t_lapsed <= 2*60*60)  { //2 hour
			logi("CRON 5:  in-progress.");
			return;
		}
		else {
			logi("CRON 5:  restarted after 2 hour wait.");
		}


	}

	$ci->settings->set_value(Settings::CRON_5_STATUS, Settings:: JOB_INPROGRESS);
	$t1 = time();
	$ci->settings->set_value(Settings::CRON_5_START_TS, $t1);

	try {
		logi( "CRON 5 - started.");

		if (ENVIRONMENT == 'production') {
			logi( "CRON 5 - refresh_call_logs  started.");
			$ci->load->helper("cloudtalk");
			$n_logs = refresh_call_logs();
			logi( "CRON 5 - refresh_call_logs  ended: $n_logs logs created");

			logi( "CRON 5 - create INS quotes  started.");
			try {
				ups_capital_create_quotes_for_shipments();
			}
			catch  (Exception $e) {

				loge( 'CRON 5 ups_capital_create_quotes_for_shipments - '.$e->getMessage());

			}

			logi( "CRON 5 - create INS quotes  ended.");
		}


		logi( "CRON 5 - send_leaflets  started.");
		send_leaflets();
		logi( "CRON 5 - send_leaflets  ended.");

		logi( "CRON 5 - register_leaflet_requests  started.");
		register_leaflet_requests();
		logi( "CRON 5 - register_leaflet_requests  ended.");


		logi( "CRON 5 - order_upload_extract_from_emails  started.");
		order_upload_extract_from_emails();
		logi( "CRON 5 - order_upload_extract_from_emails  ended.");


	  refresh_crm();


		$message = get_cron_end_message_formated("Status: Success ", time() - $t1);
		logi( "CRON 5 - $message.");


	} catch (Exception $e) {
		$message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
		loge( 'CRON 5 - '.$message);

	}

	$ci->settings->set_value(Settings::CRON_5_STATUS, Settings:: JOB_NONE);
	$ci->settings->set_value(Settings::CRON_5_START_TS, 0);
	$ci->settings->set_value(Settings::CRON_5_LAST_MESSAGE, $message);
	logi( "CRON 5 - ended.");
}
