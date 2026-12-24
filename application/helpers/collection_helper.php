<?php
/*
 * Created on February 10, 2026
 *
 * www.bispark.com
 *
 */


 function collection_get_collection_block_data ($data) {
   $ci = & get_instance();
   $ci->load->model('orders');
   $ci->load->model('items');
   $ci->load->model('fixably_notes');
   $ci->load->model('catalog_requests');
   $ci->load->model('repair_requests');


   $sort_col = $ci->session->userdata('collections_sort_col');
   $sort_order = $ci->session->userdata('collections_sort_order');

   $data['sort_col'] = $ci->session->userdata('collections_sort_col');
   $data['sort_order'] = $ci->session->userdata('collections_sort_order');

   $page =  $ci->session->userdata('collections_current_page');;


   $data["filter_search_text"] = $ci->session->userdata('collections_filter_search_text');
   $data["filter_tracking_tag"] = $ci->session->userdata('collections_filter_tracking_tag');

   $filter_status_names_comma_separated = $ci->session->userdata('collections_filter_status_names_comma_separated');
   $data["filter_status_names"] = $filter_status_names_comma_separated ? @explode(",", $filter_status_names_comma_separated) : array();


   $data["filter_internal_reference"] = $ci->session->userdata('collections_filter_internal_reference');

   $uris = array('collections', 'index', 'page');
   $items_per_page = get_table_rows_per_page();


   $offset = $page - 1;
   $status_ids = array($ci->config->item('uk_collection_id'), $ci->config->item('international_collection_id'));


   $data["tracking_tags"] = $ci->orders->get_tracking_tag_count_assoc($status_ids);
   $data["status_names"] = $ci->orders->get_status_name_count_assoc($status_ids);
   $data["internal_references"] = array_filter($ci->orders->get_internal_references($status_ids));


   //$data["all_count"] = array_sum(array_values($data["tracking_tags"]));

   $filter_tracking_tag =  $data["filter_tracking_tag"] == 'all' ? '': $data["filter_tracking_tag"];

   $filter_status_names =  $data["filter_status_names"];
   if (($key = array_search('all', $filter_status_names)) !== false) {
      unset($filter_status_names[$key]);
   }




   $filter_internal_reference =  $data["filter_internal_reference"] == 'all' ? '': $data["filter_internal_reference"];

   $data['records'] = $ci->orders->list_collection_trackings($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $status_ids, $filter_tracking_tag, $filter_status_names, $filter_internal_reference, $data["filter_search_text"]);


   foreach ( $data['records'] as $record) {

     $record->issue_note = $ci->fixably_notes->get_first_issue($record->order_id);
     $o = get_customer_score_by_customer_id($record->customer_id);
     $record->customer_score = $o->score;
     if($o->traffic_light) {
       $record->traffic_light = "signals/{$o->traffic_light}-60.png";
     }

     $record->catalog_reference_90 = "";
     if($record->customer_id) {
       $ts_from = time() - (90 * $ci->config->item('days_to_ts_factor'));
       $catalog_requests = array_filter ($ci->catalog_requests->list_internal_references_and_sent_ts($record->customer_id, $ts_from));

       $catalog_reference_90_arr = array();
       foreach ($catalog_requests as $catalog_request) {
         $internal_reference = $catalog_request->internal_reference ? $catalog_request->internal_reference : $catalog_request->template_name;
         $days = $catalog_request->sent_ts > 0 ? intval( (time() - $catalog_request->sent_ts) / $ci->config->item('days_to_ts_factor')) : 0;
         $internal_reference .= " ($days)";
         $catalog_reference_90_arr[]  = $internal_reference;
       }
       if(!empty($catalog_reference_90_arr)) {
         $record->catalog_reference_90 = @implode(", ", $catalog_reference_90_arr);
       }



     }
     $record->resend_ups_label = false;
     $repair_request_campaign_message = $ci->repair_requests->get_campaign_message_by_order_id($record->order_id);
     if(!is_null($repair_request_campaign_message)) {
       $record->resend_ups_label = true;
     }

     $leaflets = $ci->items->get_leaflets_by_order_id($record->order_id);
     $record->leaflets = @implode(", ", $leaflets);

   }

   $total_rows = $ci->orders->count_collection_trackings($status_ids, $filter_tracking_tag, $filter_status_names, $filter_internal_reference, $data["filter_search_text"]);


   $pagination_link_db = site_url().implode('/', $uris) . "/";

   $data['from_record'] = $offset*$items_per_page + 1;
   $data['to_record'] = $data['from_record'] + count($data['records']) -1;

   $data['current_page'] = $page;
   $data['items_per_page'] = $items_per_page;
   $data['total_rows'] = $total_rows;

   $data['num_display_entries'] = 3;
   $data['pagination_link_db'] = $pagination_link_db;

   $data['pagination_block'] = $ci->load->view('pagination_block', $data, true);
   return $data;
 }
