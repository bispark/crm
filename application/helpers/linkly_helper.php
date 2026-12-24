<?php
/*
 * Created on June 26, 2025
 *
 * www.bispark.com
 *
 */


 function linkly_refresh_links( ) {
   $ci = & get_instance();
   $ci->load->model("settings");
   $ci->load->model('linkly_stats');

   $last_refresh_ts =  intval($ci->settings->get_value(Settings::LINKLY_LAST_REFRESH_TS));

   $t_lapsed =  time() - $last_refresh_ts;
   if($t_lapsed <= 15*60)  { //60 minutes
     return;
   }

   $page = 1;
   $per_page = 1000;
   $sort_col = "name";
   $sort_order = 'asc';

   $api_key = $ci->config->item('linkly_api_key');
   $headers = [ 'Accept: application/json'];



   $ws_url = $ci->config->item('linkly_api_url').'workspace/'.$ci->config->item('linkly_workspace_id')."/list_links?page=$page&page_size=$per_page&api_key=$api_key&sort_by=$sort_col&sort_dir=$sort_order";
   $resp = json_decode( curl($ws_url, $headers));


 //var_dump($ws_url);
 //exit();

   if(!$resp) {
     throw new Exception ("linkly_fetch_links: Something failed, no results returned.");
   }
   if(isset($resp->error) && $resp->error) {
     throw new Exception ("linkly_fetch_links: error, ".$resp->error);
   }

   foreach ($resp->links as $link) {
     if(!$link->id) {
       continue;
     }
     $values = array();

     $values['name'] = $link->name;
     $values['clicks_today'] = $link->clicks_today;
     $values['clicks_previous_day'] = $link->clicks_previous_day;
     $values['clicks_thirty_days'] = $link->clicks_thirty_days;
     $values['clicks_total'] = $link->clicks_total;

     if(!$ci->linkly_stats->get_is_id_exists($link->id)) {
       $values['id'] = $link->id;
       $ci->linkly_stats->create($values);
     }
     else {
        $ci->linkly_stats->update($link->id, $values);
     }


   }

   $ci->settings->set_value(Settings::LINKLY_LAST_REFRESH_TS, time());
 }
