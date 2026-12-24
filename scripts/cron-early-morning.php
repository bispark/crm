<?php
/*
 * Created on March 16, 2024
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
   $ci->load->helper('automated');
   $ci->load->helper('part_analysis');
   $ci->load->helper('subscription');
   $ci->load->helper('db_backup');

   $message = "";

   $job_status_val = $ci->settings->get_value(Settings::CRON_24_STATUS);

   if( $job_status_val == Settings::JOB_INPROGRESS) {
     $start_ts_value =  $ci->settings->get_value(Settings::CRON_24_START_TS);
     $t_lapsed =  time() - $start_ts_value;
     if($t_lapsed <= 48*60*60)  { //48 hours
       logi("CRON 24:  in-progress.");
       return;
     }
     else {
       logi("CRON 24:  restarted after 2 days wait.");
     }


   }

   $ci->settings->set_value(Settings::CRON_24_STATUS, Settings:: JOB_INPROGRESS);
   $t1 = time();
   $ci->settings->set_value(Settings::CRON_24_START_TS, $t1);

   logi( "CRON 24 - started.");


   try {


     refresh_customer_delay_percent($ci);
    refresh_customer_ref_90_days();
     refresh_enquiry_ref_90_days();
     refresh_vehicle_details($ci);

     resume_subscriptions_paused_till_today();

     logi( "CRON 24 - part_analysis_refresh_summary started.");
     part_analysis_refresh_summary();
     logi( "CRON 24 - part_analysis_refresh_summary ended.");


     logi( "CRON 24 - automated_update_enquiry_customer_id started.");
     automated_update_enquiry_customer_id();
     logi( "CRON 24 - automated_update_enquiry_customer_id ended.");

     logi( "CRON 24 - db backup started.");
     db_backup_run();
     logi( "CRON 24 - db_back ended.");



     cleanup($ci);

     $message = get_cron_end_message_formated("Status: Success ", time() - $t1);
     logi( "CRON 24 - $message.");


   } catch (Exception $e) {
     $message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
     loge( 'CRON 24 - '.$message);

   }

   $ci->settings->set_value(Settings::CRON_24_STATUS, Settings:: JOB_NONE);
   $ci->settings->set_value(Settings::CRON_24_START_TS, 0);
   $ci->settings->set_value(Settings::CRON_24_LAST_MESSAGE, $message);
   logi( "CRON 24 - ended.");
 }

 function refresh_customer_delay_percent ($ci) {
   $ci->load->model('customers');
   $ci->load->helper('automated');
   $customers =  $ci->customers->list_records(0, '','created',  'desc', "", "", "", array('id'), "",  true);
   foreach ($customers as $customer) {
     update_customer_delay_percent($customer->id);
   }
 }

 function refresh_vehicle_details($ci) {
   $ci->load->helper('reg_data');
   logi( "CRON 24 - refresh_vehicle_details started.");
   $errors = update_vehicle_details(24);

   if(!empty($errors)) {
     loge('CRON 24: Error while refreshing vehicle details: '. @implode(", ", $errors));
   }
   logi( "CRON 24 - refresh_vehicle_details ended.");
 }

 function cleanup($ci) {
   /*
   $now = date("H");
   if($now != 23) {
   return;
 }*/
 logi( "CRON - cleanup started.");

 $n_days = 15;
 $deleted_file_count = 0;
 $log_path    =  APPPATH . '../logs/';
 $files = opendir($log_path);
 while (($file = readdir($files)) !== false) {
   if(in_array($file, array('.', '..'))) {
     continue;
   }
   $file_path = $log_path.$file;
   if (filectime($file_path) <= time() - $n_days * 24 * 60 * 60) {
     unlink($file_path);
     $deleted_file_count++;
   }
 }
 closedir($files);

 if($deleted_file_count > 0) {
   logi( "cleanup - old log files ($deleted_file_count) removed .");
 }

 logi( "CRON - cleanup ended.");
}
