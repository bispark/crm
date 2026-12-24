<?php
/*
 * Created on February 15, 2024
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

   $job_status_val = $ci->settings->get_value(Settings::CRON_30_STATUS);

   if( $job_status_val == Settings::JOB_INPROGRESS) {

    $start_ts_value =  $ci->settings->get_value(Settings::CRON_30_START_TS);
 		$t_lapsed =  time() - $start_ts_value;
 		if($t_lapsed <= 4*60*60)  { //8 hours
 			logi("CRON 30:  in-progress.");
 			return;
 		}
 		else {
 			logi("CRON 30:  restarted after 4 hours wait.");
 		}

   }

   $ci->settings->set_value(Settings::CRON_30_STATUS, Settings:: JOB_INPROGRESS);
   $t1 = time();
   $ci->settings->set_value(Settings::CRON_30_START_TS, $t1);

   logi( "CRON 30 - started.");

   try {
     $is_short_message_type = true;
     if (is_working_hour_london($is_short_message_type)) {
       process_campaigns ($ci);
     }

     



     $message = get_cron_end_message_formated("Status: Success ", time() - $t1);
     logi( "CRON 30 - $message.");


   } catch (Exception $e) {
     $message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
     loge( 'CRON 30 - '.$message);

   }

   $ci->settings->set_value(Settings::CRON_30_STATUS, Settings:: JOB_NONE);
   $ci->settings->set_value(Settings::CRON_30_START_TS, 0);
   $ci->settings->set_value(Settings::CRON_30_LAST_MESSAGE, $message);
   logi( "CRON 30 - ended.");


 }

 function process_campaigns ($ci) {
   $ci->load->model("short_campaigns");
 	 $ci->load->helper("short_campaign");


   logi( "CRON 30 - process_campaigns  started.");

   $limit = 50;


  process_short_campaigns (MESSAGE_TYPE_MMS, array(CAMPAIGN_TYPE_WELCOME), $limit);
 	process_short_campaigns (MESSAGE_TYPE_WHATSAPP, array(CAMPAIGN_TYPE_WELCOME), $limit);


   logi( "CRON 30 - process_campaigns  ended.");
 }
