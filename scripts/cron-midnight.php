<?php
/*
 * Created on September 07, 2026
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
   $ci->load->helper('ups_capital');
   $ci->load->helper('part_analysis');

   $message = "";

   $job_status_val = $ci->settings->get_value(Settings::CRON_24_1_STATUS);

   if( $job_status_val == Settings::JOB_INPROGRESS) {
     $start_ts_value =  $ci->settings->get_value(Settings::CRON_24_1_START_TS);
     $t_lapsed =  time() - $start_ts_value;
     if($t_lapsed <= 24*60*60)  { //48 hours
       logi("CRON 24_1:  in-progress.");
       return;
     }
     else {
       logi("CRON 24_1:  restarted after 2 days wait.");
     }


   }

   $ci->settings->set_value(Settings::CRON_24_1_STATUS, Settings:: JOB_INPROGRESS);
   $t1 = time();
   $ci->settings->set_value(Settings::CRON_24_1_START_TS, $t1);

   logi( "CRON 24_1 - started.");


   try {

     try {
        ups_capital_confirm_all_unconfirmed_quotes();
     }
     catch  (Exception $e) {

       loge( 'CRON 5 ups_capital_confirm_all_unconfirmed_quotes - '.$e->getMessage());

     }

     logi( "CRON 24_1 - part_analysis_refresh_service_type_summary (part analysis by month) started.");
     part_analysis_refresh_service_type_summary();
     logi( "CRON 24_1 - part_analysis_refresh_service_type_summary (part analysis by month) ended.");





     $message = get_cron_end_message_formated("Status: Success ", time() - $t1);
     logi( "CRON 24_1 - $message.");


   } catch (Exception $e) {
     $message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
     loge( 'CRON 24_1 - '.$message);

   }

   $ci->settings->set_value(Settings::CRON_24_1_STATUS, Settings:: JOB_NONE);
   $ci->settings->set_value(Settings::CRON_24_1_START_TS, 0);
   $ci->settings->set_value(Settings::CRON_24_1_LAST_MESSAGE, $message);
   logi( "CRON 24_1 - ended.");
 }
