<?php
/*
 * Created on October 17, 2026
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
   $ci->load->model("part_groups");
   $ci->load->helper('ups_capital');
   $ci->load->helper('part_analysis');

   $message = "";

   $job_status_val = $ci->settings->get_value(Settings::CRON_SUNDAY_STATUS);

   if( $job_status_val == Settings::JOB_INPROGRESS) {
     $start_ts_value =  $ci->settings->get_value(Settings::CRON_SUNDAY_START_TS);
     $t_lapsed =  time() - $start_ts_value;
     //lapsed won't work, the script is run once a week.
     if($t_lapsed <= 24*60*60)  { //48 hours
       logi("CRON CRON_SUNDAY:  in-progress.");
      return;
     }
     else {
       logi("CRON CRON_SUNDAY:  restarted after 2 days wait.");
     }


   }

   $ci->settings->set_value(Settings::CRON_SUNDAY_STATUS, Settings:: JOB_INPROGRESS);
   $t1 = time();
   $ci->settings->set_value(Settings::CRON_SUNDAY_START_TS, $t1);

   logi( "CRON CRON_SUNDAY - started.");


   try {



    //process_weekly_ai_analysis($ci, Part_groups::TYPE_PRIMARY);
    //process_weekly_ai_analysis($ci, Part_groups::TYPE_SECONDARY);

    $current_year = intval(date('Y'));
    logi( "CRON CRON_SUNDAY - part_analysis_generate_weekly_overall_ai_summary primary -  started.");
    part_analysis_generate_weekly_overall_ai_summary($current_year, Part_groups::TYPE_PRIMARY);
    logi( "CRON CRON_SUNDAY - part_analysis_generate_weekly_overall_ai_summary primary ended.");

    logi( "CRON CRON_SUNDAY - part_analysis_generate_weekly_overall_ai_summary secondary -  started.");
    part_analysis_generate_weekly_overall_ai_summary($current_year, Part_groups::TYPE_SECONDARY);
    logi( "CRON CRON_SUNDAY - part_analysis_generate_weekly_overall_ai_summary secondary ended.");


     $message = get_cron_end_message_formated("Status: Success ", time() - $t1);
     logi( "CRON CRON_SUNDAY - $message.");


   } catch (Exception $e) {
     $message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
     loge( 'CRON CRON_SUNDAY - '.$message);

   }

   $ci->settings->set_value(Settings::CRON_SUNDAY_STATUS, Settings:: JOB_NONE);
   $ci->settings->set_value(Settings::CRON_SUNDAY_START_TS, 0);
   $ci->settings->set_value(Settings::CRON_SUNDAY_LAST_MESSAGE, $message);
   logi( "CRON CRON_SUNDAY - ended.");
 }


 function process_weekly_ai_analysis ($ci, $part_group_type_id) {
 	$ci->load->model("items");
 	$ci->load->helper("part_analysis");
  logi( "CRON CRON_SUNDAY - process_weekly_ai_analysis ".get_part_group_type_label($part_group_type_id).":  started.");
  $service_types =  $ci->items->part_analysis_service_types();
  $current_year = intval(date('Y'));
  foreach ($service_types as $service_type) {
    logi( "CRON CRON_SUNDAY - process_weekly_ai_analysis ".get_part_group_type_label($part_group_type_id).": $service_type started.");
    try {
      part_analysis_generate_weekly_service_type_ai_summary($service_type, $current_year, $part_group_type_id);
    }
    catch (Exception $e) {
      loge( "CRON CRON_SUNDAY - Error process_weekly_ai_analysis ".get_part_group_type_label($part_group_type_id)." $service_type ".$e->getMessage());
    }

    logi( "CRON CRON_SUNDAY - process_weekly_ai_analysis ".get_part_group_type_label($part_group_type_id).": $service_type ended.");
  }
  logi( "CRON CRON_SUNDAY - process_weekly_ai_analysis ".get_part_group_type_label($part_group_type_id).":  ended.");
 }
