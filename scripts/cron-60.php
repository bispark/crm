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

   $job_status_val = $ci->settings->get_value(Settings::CRON_60_STATUS);

   if( $job_status_val == Settings::JOB_INPROGRESS) {

     $start_ts_value =  $ci->settings->get_value(Settings::CRON_60_START_TS);
     $t_lapsed =  time() - $start_ts_value;
     if($t_lapsed <= 8*60*60)  { //8 hours
       logi("CRON 60:  in-progress.");
       return;
     }
     else {
       logi("CRON 60:  restarted after 8 hours wait.");
     }

   }

   $ci->settings->set_value(Settings::CRON_60_STATUS, Settings:: JOB_INPROGRESS);
   $t1 = time();
   $ci->settings->set_value(Settings::CRON_60_START_TS, $t1);

   logi( "CRON 60 - started.");

   try {

     $is_short_message_type = false;
     if (is_working_hour_london($is_short_message_type)) {

       process_mail_campaigns ($ci);
     }
     if(is_8_13_hour_london()) {
       process_mail_campaigns_auto_lapsed ($ci);
     }

     process_tags($ci);


     $message = get_cron_end_message_formated("Status: Success ", time() - $t1);
     logi( "CRON 60 - $message.");


   } catch (Exception $e) {
     $message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
     loge( 'CRON 60 - '.$message);

   }

   $ci->settings->set_value(Settings::CRON_60_STATUS, Settings:: JOB_NONE);
   $ci->settings->set_value(Settings::CRON_60_START_TS, 0);
   $ci->settings->set_value(Settings::CRON_60_LAST_MESSAGE, $message);
   logi( "CRON 60 - ended.");


 }

 function process_mail_campaigns ($ci) {
   $ci->load->model("campaigns");
   $ci->load->helper("campaign");
   logi( "CRON 60 - process_mail_campaigns started.");
   unset_skipped_campaigns();
   logi( "CRON - process_mail_campaigns: unsetting skipped campaigns");
   $limit = 100;
   process_mail_campaign_types (array(CAMPAIGN_TYPE_GENERAL, CAMPAIGN_TYPE_WELCOME, CAMPAIGN_TYPE_LAPSED_CUSTOMER,  CAMPAIGN_TYPE_LAPSED_ENQUIRY), $limit);
   logi( "CRON 60 - process_mail_campaigns, general, welcome, lapsed customer/enquiry ended.");


 }

 function process_mail_campaigns_auto_lapsed ($ci) {
   $ci->load->model("campaigns");
   $ci->load->helper("campaign");
   logi( "CRON 60 - process_mail_campaigns_auto_lapsed started.");
   unset_skipped_campaigns();
   logi( "CRON - process_mail_campaigns_auto_lapsed: unsetting skipped campaigns");


   $limit =50;
   process_mail_campaign_types (array(CAMPAIGN_TYPE_AUTO_LAPSED_CUSTOMER), $limit);
   logi( "CRON 60 - process_mail_campaigns_auto_lapsed ended.");
 }


 function process_tags($ci) {
   $ci->load->helper('automated');
   logi( "CRON - process_tags started.");


   $n = migrate_customers_to_welcome_mail_not_required();
   logi( "CRON - process_tags: $n customers - welcome mail not required");

   $n = migrate_customers_to_welcome_stage_1();
   logi( "CRON - process_tags: $n customers moved to welcome stage 1");

   $n = migrate_customers_to_welcome_stage_2();
   logi( "CRON - process_tags: $n customers moved to welcome stage 2");

   $n = migrate_customers_to_welcome_stage_3();
   logi( "CRON - process_tags: $n customers moved to welcome stage 3");

   logi( "CRON - process_tags ended.");

 }
