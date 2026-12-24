<?php
/*
 * Created on July 27, 2026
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
	$message = "";



	$job_status_val = $ci->settings->get_value(Settings::CRON_1_1_STATUS);

	if( $job_status_val == Settings::JOB_INPROGRESS) {
		$start_ts_value =  $ci->settings->get_value(Settings::CRON_1_1_START_TS);
		$t_lapsed =  time() - $start_ts_value;
		if($t_lapsed <= 10*60)  { //60 minutes
			logi("CRON 1-1:  in-progress.");
			return;
		}
		else {
			logi("CRON 1-1:  restarted after 10 minutes wait.");
		}


	}

	$ci->settings->set_value(Settings::CRON_1_1_STATUS, Settings:: JOB_INPROGRESS);
	$t1 = time();
	$ci->settings->set_value(Settings::CRON_1_1_START_TS, $t1);

	logi( "CRON 1-1 - started.");

	try {
		$ci->load->helper("workflow");
		if(workflow_get_is_refresh_all_open_orders_scheduled()) {
			workflow_refresh_all_open_orders();
			workflow_set_refresh_all_open_orders_not_scheduled();
		}


		$message = get_cron_end_message_formated("Status: Success ", time() - $t1);
		logi( "CRON 1-1 - $message.");

	} catch (Exception $e) {
		$message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
		loge( 'CRON 1-1 - '.$message);

	}

	$ci->settings->set_value(Settings::CRON_1_1_STATUS, Settings:: JOB_NONE);
	$ci->settings->set_value(Settings::CRON_1_1_START_TS, 0);
	$ci->settings->set_value(Settings::CRON_1_1_LAST_MESSAGE, $message);
	logi( "CRON 1-1 - ended.");

}
