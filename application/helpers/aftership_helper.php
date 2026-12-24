<?php


/*
 * Created on July 30, 2023
 *
 * www.bispark.com
 *
 */

 function refresh_trackings ($tracking_number="", $api_ts=0) {
   $ci = & get_instance();
   $ci->load->model('trackings');
   $total_items =0;
   if($tracking_number) {
     $total_items = fetch_trackings('',  1, 1, $tracking_number);
     logi( "refresh_trackings  ended: $tracking_number");

   }
   else {
     $api_ts_latest = $api_ts > 0 ? $api_ts : $ci->trackings->get_latest_api_ts();
     $min_date= date("Y-m-d", $api_ts_latest);



     $items_per_page =  200;
     $total_items = fetch_trackings( $min_date, 1, $items_per_page);


     $n_pages = ceil($total_items/$items_per_page);

     for($page = 2; $page <= $n_pages; $page++) {
       $total_items = fetch_trackings($min_date,  $page, $items_per_page);

     }
     logi( "refresh_trackings  ended: $min_date $total_items");
   }
   return $total_items;

 }


 function fetch_trackings( $min_date,  $page, $limit, $tracking_number="") {
   $ci = & get_instance();
   $ci->load->model('trackings');



   $api_url = $ci->config->item('aftership_api_url')."trackings";
   $args = "fields=order_id,tracking_number,tag,last_updated_at";
   $ws_url = "";

   if($tracking_number) {
     $ws_url = $api_url."?$args&tracking_numbers=$tracking_number";
    // $ws_url ="https://api.aftership.com/v4/trackings/ups/$tracking_number";

   }
   else {

     $max_date = date("Y-m-d", time()+24*60*60);
     $ws_url = $api_url."?$args&page=$page&limit=$limit&updated_at_min=$min_date&updated_at_max=$max_date";

   }

   $headers = ['as-api-key:'.$ci->config->item('aftership_api_key'), 'Accept: application/json'];
   $resp = json_decode( curl($ws_url, $headers));



   if(!$resp || !isset($resp->meta) || !isset($resp->meta->code) || $resp->meta->code != 200) {
      throw new Exception ("Something failed, no results returned.");
   }


   foreach ($resp->data->trackings as $item) {
     $values = array();
     $values["tracking_number"] = $item->tracking_number;

     $values["tag"] = $item->tag;
     $values["api_ts"] = strtotime($item->last_updated_at);



     $tracking = $ci->trackings->get_by_tracking_number($values["tracking_number"]);
     if (is_null($tracking)) {
       $ci->trackings->create($values);

     }
     else {
       $ci->trackings->update($tracking->id, $values);
     }
   }

   return intval($resp->data->count);
 }
