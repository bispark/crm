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

run();

function run () {
	$ci = & get_instance();
	$ci->load->model("settings");
	//$ci->load->helper("vq");
	$ci->load->helper("mailchimp");
	$message = "";

	$job_status_val = $ci->settings->get_value(Settings::CRON_15_STATUS);

	if( $job_status_val == Settings::JOB_INPROGRESS) {

		$start_ts_value =  $ci->settings->get_value(Settings::CRON_15_START_TS);
		$t_lapsed =  time() - $start_ts_value;
		if($t_lapsed <= 3*60*60)  { //3 hour
			logi("CRON 15:  in-progress.");
			return;
		}
		else {
			logi("CRON 15:  restarted after 3 hours wait.");
		}

	}

	$ci->settings->set_value(Settings::CRON_15_STATUS, Settings:: JOB_INPROGRESS);
	$t1 = time();
	$ci->settings->set_value(Settings::CRON_15_START_TS, $t1);

	logi( "CRON 15 - started.");

	try {

		///////////////
		if (ENVIRONMENT == 'production') {
			/*logi( "CRON 15 - refresh_call_logs  started.");
			$ci->load->helper("cloudtalk");
			$n_logs = refresh_call_logs();
			logi( "CRON 15 - refresh_call_logs  ended: $n_logs logs created");*/
		}
		///////////////



	//	refresh_leads();

		refresh_campaign_notes();




		$message = get_cron_end_message_formated("Status: Success ", time() - $t1);
		logi( "CRON 15 - $message.");


	} catch (Exception $e) {
		$message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
		loge( 'CRON 15 - '.$message);
	}

	$ci->settings->set_value(Settings::CRON_15_STATUS, Settings:: JOB_NONE);
	$ci->settings->set_value(Settings::CRON_15_START_TS, 0);
	$ci->settings->set_value(Settings::CRON_15_LAST_MESSAGE, $message);
	logi( "CRON 15 - ended.");
}
