<?php
/*
 * Created on July 13, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');

class Dashboard extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();
	}


	public function index()
	{
    $this->load->model('customers');
    $this->load->model('enquiries');
    $this->load->model('campaigns');
    $this->load->model('campaign_messages');
    $this->load->model('notes');
    $this->load->model('users');
    $this->load->model('orders');
    $this->load->model('shipments');
    $this->load->model('items');
    $this->load->model('catalog_requests');
    $this->load->model('api_stats');
    $this->load->model('call_plus_forms');
    $this->load->model('call_logs');
    $this->load->model('fixably_notes');
    $this->load->model('collection_request_stats');

		$data =get_page_data();
    $data['selected_mi'] = 'admin-dashboard';

    $data['show_nav_search_bar'] = false;



    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('dashboard_date', "");
      }
      else {
        $dashboard_date = $this->input->post("dashboard_date");
        $this->session->set_userdata('dashboard_date', $dashboard_date? trim($dashboard_date): '');

      }

    }
    $data['dashboard_date'] = $this->session->userdata('dashboard_date');




    $data['uk_collections'] = $this->orders->count_by_status_id(array($this->config->item('uk_collection_id')));
    $data['international_collections'] = $this->orders->count_by_status_id(array($this->config->item('international_collection_id')));


    $status_ids = array($this->config->item('uk_collection_id'), $this->config->item('international_collection_id'));

    $data['out_for_delivery'] = $this->orders->count_collection_trackings($status_ids,  "out_for_delivery",  array(), "");




    $day_seconds = 24*60*60;
    $now_ts = $data['dashboard_date'] ? strtotime($data['dashboard_date']) : time();
    $now_ymd = date('Y-m-d', $now_ts);
    $tomorrow_ts = strtotime('tomorrow', $now_ts);

    $wn = date('w', $tomorrow_ts);
    $working_tomorrow_ts = $tomorrow_ts;
    if($wn == 6) { //sat
      $working_tomorrow_ts = $working_tomorrow_ts + (2 * $day_seconds);
    }
    if($wn == 0) { //Sun
      $working_tomorrow_ts = $working_tomorrow_ts + (1* $day_seconds);
    }



/*
       var_dump(date('y-m-d H:i:s', strtotime('midnight', $now_ts)));
       var_dump(date('y-m-d H:i:s', strtotime('tomorrow', $now_ts)));
       var_dump(date('Y-m-d H:i:s', strtotime('monday this week', $now_ts)));

*/



    $day_start_ts = strtotime('midnight', $now_ts);
    $day_end_ts = $tomorrow_ts - 1;

    $week_start_ts = strtotime('monday this week', $now_ts);
    $week_end_ts = strtotime('sunday this week', $now_ts);

    $day_seconds_minus_1 = $day_seconds - 1;

    $week_end_ts = $week_end_ts + $day_seconds_minus_1;



    //month
    $month_start_ymd = date ('Y-m-01', $now_ts);
    $month_end_ymd = date ('Y-m-t', $now_ts);

    $month_start_ts = strtotime($month_start_ymd);
    $month_end_ts = strtotime($month_end_ymd);

    $month_end_ts = $month_end_ts + $day_seconds_minus_1;

    $criteria = "use_stannp = ".VALUE_YES;
    $data['catalog_requests_sent_today_stannp'] = $this->catalog_requests->count_sent($day_start_ts, $day_end_ts, $criteria);
    $data['catalog_requests_sent_yesterday_stannp'] = $this->catalog_requests->count_sent($day_start_ts - $day_seconds , $day_end_ts - $day_seconds, $criteria);
    $data['catalog_requests_sent_this_week_stannp'] = $this->catalog_requests->count_sent($week_start_ts, $week_end_ts, $criteria);

    $criteria = "use_stannp = ".VALUE_NO;
    $data['catalog_requests_sent_today_non_stannp'] = $this->catalog_requests->count_sent($day_start_ts, $day_end_ts, $criteria);
    $data['catalog_requests_sent_yesterday_non_stannp'] = $this->catalog_requests->count_sent($day_start_ts - $day_seconds , $day_end_ts - $day_seconds, $criteria);
    $data['catalog_requests_sent_this_week_non_stannp'] = $this->catalog_requests->count_sent($week_start_ts, $week_end_ts, $criteria);

/*
    $call_type_id_counts = $this->call_plus_forms->count_call_types($now_ymd);
    $data['collection_repair'] = 0;
    $data['collection_warranty'] = 0;
    $data['enquiry_12v'] = 0;
    $data['enquiry_24v'] = 0;
    $data['current_job'] = 0;
    $data['missed_opportunity'] = 0;
    $data['other'] = 0;
    $data['customer_drop_off'] = 0;
    $data['chasing_credit'] = 0;



    foreach ($call_type_id_counts as $o) {
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_COLLECTION_REPAIR) {
        $data['collection_repair'] = $o->call_type_count;
        continue;
      }
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_COLLECTION_WARRANTY) {
        $data['collection_warranty'] = $o->call_type_count;
        continue;
      }
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_ENQUIRY_12V) {
        $data['enquiry_12v'] = $o->call_type_count;
        continue;
      }
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_ENQUIRY_24V) {
        $data['enquiry_24v'] = $o->call_type_count;
        continue;
      }
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_CURRENT_JOB) {
        $data['current_job'] = $o->call_type_count;
        continue;
      }
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_MISSED_OPPORTUNITY) {
        $data['missed_opportunity'] = $o->call_type_count;
        continue;
      }
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_OTHER) {
        $data['other'] = $o->call_type_count;
        continue;
      }
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_CUSTOMER_DROP_OFF) {
        $data['customer_drop_off'] = $o->call_type_count;
        continue;
      }
      if($o->call_type_id == Call_plus_forms::CALL_TYPE_CHASING_CREDIT) {
        $data['chasing_credit'] = $o->call_type_count;
        continue;
      }
    }

 */

    $data['customer_created_user_name_and_counts'] = $this->customers->count_created_user_name_and_counts($now_ymd);
    $data['collection_request_count'] = $this->collection_request_stats->count_by_date($now_ymd);
    $data['enquiry_form_count'] = $this->enquiries->count_by_data_source_id(Enquiries::DATA_SOURCE_FORMINATOR,  $now_ymd);



    $arr = $this->_get_agent_phone_calls_stats_assoc($day_start_ts, $day_end_ts);//$day_start_ts, $day_end_ts

    $data['agent_phone_calls_stats_assoc'] = $arr['agent_phone_calls_stats_assoc'];
    $data['total_agent_phone_calls_stats'] = $arr['total_agent_phone_calls_stats'];
    //var_dump($data['agent_phone_calls_stats_assoc']);

    $data['total_calls_today'] = array_sum(array_column($data['agent_phone_calls_stats_assoc'], 'total_calls'));
    $total_call_duration_today = array_sum(array_column($data['agent_phone_calls_stats_assoc'], 'total_duration'));
    $data['average_call_duration_today'] = get_hms_formatted(0);
    if($data['total_calls_today'] > 0) {
      $data['average_call_duration_today'] = get_hms_formatted($total_call_duration_today/$data['total_calls_today']);
    }


    $ret = $this->_get_call_plus_agent_action_item_stats_assoc($now_ymd); //$now_ymd

    $data['call_plus_agent_action_items_stats_assoc'] = $ret['call_plus_agent_stats_assoc'];
    $data['call_plus_agent_total_action_items_stats'] = $ret['call_plus_agent_total_stats'];

    $call_plus_user_id_catalog_request_count_assoc = $ret['call_plus_user_id_catalog_request_count_assoc'];

    $arr = $this->_get_call_plus_agent_call_type_stats_assoc($now_ymd);
    $data['call_plus_agent_call_type_stats_assoc'] = $arr['call_plus_agent_stats_assoc'];
    $data['total_call_type_count_assoc'] = $arr['total_call_type_count_assoc'];

    $arr = $this->_get_fixably_agent_stats_assoc($day_start_ts, $day_end_ts);
    $data['fixably_agent_stats_assoc']  = $arr['fixably_agent_stats_assoc'];
    $data['total_fixably_agent_stats'] = $arr['total_fixably_agent_stats'];

    $data['proactive_agent_stats_assoc'] = $this->_get_proactive_agent_stats_assoc($now_ymd, $call_plus_user_id_catalog_request_count_assoc); //$now_ymd

//var_dump(  $data['proactive_agent_stats_assoc']);
//exit();




    $only_opened = false;
    $data['messages_sent_today'] = $this->campaign_messages->count_sent_messages($day_start_ts, $day_end_ts, $only_opened);
    $data['messages_sent_yesterday'] = $this->campaign_messages->count_sent_messages($day_start_ts - $day_seconds , $day_end_ts - $day_seconds, $only_opened);
    $data['messages_sent_this_week'] = $this->campaign_messages->count_sent_messages($week_start_ts, $week_end_ts, $only_opened);

    $data['messages_scheduled_today'] = $this->campaign_messages->count_scheduled_messages($now_ymd);


    $scheduled_camapign_ids = $this->campaigns->list_scheduled_campaign_ids_by_date(date('Y-m-d', $working_tomorrow_ts));
    $data['messages_sending_tomorrow'] = empty($scheduled_camapign_ids) ? 0 :  $this->campaign_messages->count_messages_by_campaign_ids($scheduled_camapign_ids);


    $only_opened = true;
    $messages_opened_today = $this->campaign_messages->count_sent_messages($day_start_ts, $day_end_ts, $only_opened);
    $messages_opened_yesterday = $this->campaign_messages->count_sent_messages($day_start_ts - $day_seconds , $day_end_ts - $day_seconds, $only_opened);
    $messages_opened_this_week = $this->campaign_messages->count_sent_messages($week_start_ts, $week_end_ts, $only_opened);

    $data['percent_opened_today'] = $data['messages_sent_today'] > 0 ? 100* ($messages_opened_today/$data['messages_sent_today']) : 0;
    $data['percent_opened_yesterday'] = $data['messages_sent_yesterday'] > 0 ? 100* ($messages_opened_yesterday/$data['messages_sent_yesterday']) : 0;
    $data['percent_opened_this_week'] = $data['messages_sent_this_week'] > 0 ? 100* ($messages_opened_this_week/$data['messages_sent_this_week']) : 0;

    $data['day_start_ts'] = $day_start_ts;
    $data['day_end_ts'] = $day_end_ts;
    $o = $this->items->get_goods_in_by_ts ($day_start_ts, $day_end_ts, $this->config->item("order_item_exclude_patterns"));
    $data['goods_in'] = $o['total_value'];
    $o =  $this->items->get_goods_out_by_ts ($day_start_ts, $day_end_ts, "", $this->config->item("order_item_exclude_patterns"));
    $data['goods_out'] =  $o['total_value'];
    $o = $this->items->get_goods_out_by_ts ($week_start_ts, $week_end_ts, "", $this->config->item("order_item_exclude_patterns"));
    $data['goods_out_this_week'] =  $o['total_value'];

    //mailchimp notes are of type Notes::TYPE_CAMPAIGN - exclude these notes
    $note_types=array(Notes::TYPE_NONE);

    $callback_required_only=true;
    $callback_yes_campaigns = array(CAMPAIGN_TYPE_FOLLOWUP);

    //these are callback yes notes posted by reg followup messages
    $callback_yes_message_count_today = $this->campaign_messages->count_sent_messages_by_ts_campaign_types($day_start_ts, $day_end_ts, $callback_yes_campaigns);
    $callback_notes_today = $this->notes->count_by_ts($day_start_ts, $day_end_ts, $note_types, $callback_required_only);

    $data['callback_notes_today']  = 0;
    if($callback_notes_today >= 0 && $callback_yes_message_count_today >= 0 && $callback_notes_today >= $callback_yes_message_count_today) {
      $data['callback_notes_today'] = $callback_notes_today -   $callback_yes_message_count_today;
    }

    $callback_yes_message_count_this_week = $this->campaign_messages->count_sent_messages_by_ts_campaign_types($week_start_ts, $week_end_ts, $callback_yes_campaigns);
    $callback_notes_this_week = $this->notes->count_by_ts($week_start_ts, $week_end_ts, $note_types, $callback_required_only);

    $data['callback_notes_this_week'] = 0;
    if($callback_notes_this_week >= 0 && $callback_yes_message_count_this_week >= 0 && $callback_notes_this_week >= $callback_yes_message_count_this_week) {
      $data['callback_notes_this_week'] = $callback_notes_this_week - $callback_yes_message_count_this_week;

    }

    $callback_required_only=false;
    $callback_any_campaigns = array(CAMPAIGN_TYPE_FOLLOWUP, CAMPAIGN_TYPE_WELCOME, CAMPAIGN_TYPE_LAPSED_CUSTOMER);

    $callback_any_message_count_today = $this->campaign_messages->count_sent_messages_by_ts_campaign_types($day_start_ts, $day_end_ts, $callback_any_campaigns);
    $all_notes_today = $this->notes->count_by_ts($day_start_ts, $day_end_ts, $note_types, $callback_required_only);

    $data['all_notes_today'] = 0;
    if($all_notes_today >= 0 && $callback_any_message_count_today >= 0 && $all_notes_today >=  $callback_any_message_count_today) {
      $data['all_notes_today'] = $all_notes_today - $callback_any_message_count_today;

    }

    $callback_any_message_count_this_week = $this->campaign_messages->count_sent_messages_by_ts_campaign_types($week_start_ts, $week_end_ts, $callback_any_campaigns);
    $all_notes_this_week = $this->notes->count_by_ts($week_start_ts, $week_end_ts, $note_types, $callback_required_only);

    $data['all_notes_this_week'] = 0;
    if($all_notes_this_week >= 0 && $callback_any_message_count_this_week >= 0 && $all_notes_this_week >= $callback_any_message_count_this_week) {
      $data['all_notes_this_week'] = $all_notes_this_week - $callback_any_message_count_this_week;

    }

    $data['reg_lookups_today'] = $this->api_stats->count_by_date(Api_stats::TYPE_REG_LOOKUP, $now_ymd, $now_ymd);
    $data['reg_lookups_this_week'] = $this->api_stats->count_by_date(Api_stats::TYPE_REG_LOOKUP, date('Y-m-d', $week_start_ts), date('Y-m-d', $week_end_ts));

/*
    $ts_from = $now_ts - 30*$day_seconds;
    $ts_to = "";
    $all_time_order_customers_total = $this->orders->count_customers_by_closed_ts(0);

    $data['customer_stat_30'] = $this->orders->count_customers_by_closed_ts($ts_from, $ts_to);
    $data['customer_stat_30_percentage'] = $all_time_order_customers_total > 0 ? $data['customer_stat_30']*100/$all_time_order_customers_total: 0;

    $ts_from = $now_ts - 60*$day_seconds;
    $data['customer_stat_60'] = $this->orders->count_customers_by_closed_ts($ts_from, $ts_to);
    $data['customer_stat_60_percentage'] = $all_time_order_customers_total > 0 ? $data['customer_stat_60']*100/$all_time_order_customers_total: 0;

    $ts_from = $now_ts - 90*$day_seconds;
    $data['customer_stat_90'] = $this->orders->count_customers_by_closed_ts($ts_from, $ts_to);
    $data['customer_stat_90_percentage'] = $all_time_order_customers_total > 0 ? $data['customer_stat_90']*100/$all_time_order_customers_total: 0;

    $ts_from = $now_ts - 180*$day_seconds;
    $data['customer_stat_180'] = $this->orders->count_customers_by_closed_ts($ts_from, $ts_to);
    $data['customer_stat_180_percentage'] = $all_time_order_customers_total > 0 ? $data['customer_stat_180']*100/$all_time_order_customers_total: 0;

    $ts_from = 0; $ts_to = $now_ts - 180*$day_seconds;
    $data['customer_stat_over_180'] = $this->orders->count_customers_by_closed_ts($ts_from, $ts_to);
    $data['customer_stat_over_180_percentage'] = $all_time_order_customers_total > 0 ? $data['customer_stat_over_180']*100/$all_time_order_customers_total: 0;
*/

/*
    $data['product_stats'] = array();
    $product_categories = array('ECU', 'ICL', 'ADBLUE PUMP', 'TRANSMISSION');
    foreach ($product_categories as $product_category) {
      $o1 = $this->items->get_goods_out_by_ts ($week_start_ts, $week_end_ts, $product_category);
      $o2 = $this->items->get_goods_out_by_ts ($month_start_ts, $month_end_ts, $product_category);
      $data['product_stats'][$product_category] = array(
        'wtd_total_quantity'=> $o1['total_quantity'],
        'mtd_total_quantity'=> $o2['total_quantity']
      );
    }
*/


    $from_ymd =  date("Y-m")."-01"; //'1970-0-01'; //
    $to_ymd = date("Y-m-t");

    $from_ts = strtotime($from_ymd);
    $to_ts = strtotime($to_ymd);


/*
 $lead_assoc_original = $this->customers->get_counts_assoc("lead", $from_ts, $to_ts);
   $lead_assoc = array();
   foreach ($lead_assoc_original as $lead_comma_separated=>$count) {
     $leads = @explode(",", $lead_comma_separated);
     $leads = array_map('trim', $leads);
     foreach ($leads as $lead) {
       if(get_is_lead_type_other($lead)) {
         if(!isset($lead_assoc["others"])) {
           $lead_assoc["others"] = 0;
         }
         $lead_assoc["others"] += $count;
       }
       else {
         if(!isset($lead_assoc[$lead])) {
           $lead_assoc[$lead] = 0;
         }
         $lead_assoc[$lead] +=  $count;
       }

     }
   }
   $data["lead_assoc"] = $lead_assoc;
*/


  //  $data["customer_type_assoc"] = $this->customers->get_counts_assoc("customer_type", $from_ts, $to_ts );

  //  $data['notes_list'] = get_notes_list($data);


    $data['collection_block'] = $this->load->view('admin/dashboard/collection_block', $data, true);
    $data['inout_block'] = $this->load->view('admin/dashboard/inout_block', $data, true);
    $data['notes_block'] = $this->load->view('admin/dashboard/notes_block', $data, true);

//    $data['call_plus_call_types_block'] = $this->load->view('admin/dashboard/call_plus_call_types_block', $data, true);
    $data['new_accounts_block'] = $this->load->view('admin/dashboard/new_accounts_block', $data, true);
    $data['website_stats_block'] = $this->load->view('admin/dashboard/website_stats_block', $data, true);
    $data['agent_phone_calls_stats_block'] = $this->load->view('admin/dashboard/agent_phone_calls_stats_block', $data, true);
    $data['team_phone_stats_block'] = $this->load->view('admin/dashboard/team_phone_stats_block', $data, true);

    $data['agent_call_types_stats_block'] = $this->load->view('admin/dashboard/agent_call_types_stats_block', $data, true);
    $data['agent_action_items_stats_block'] = $this->load->view('admin/dashboard/agent_action_items_stats_block', $data, true);
    $data['agent_fixably_stats_block'] = $this->load->view('admin/dashboard/agent_fixably_stats_block', $data, true);
    $data['agent_proactive_stats_block'] = $this->load->view('admin/dashboard/agent_proactive_stats_block', $data, true);


    $data['catalog_request_block'] = $this->load->view('admin/dashboard/catalog_request_block', $data, true);
    $data['message_block'] = $this->load->view('admin/dashboard/message_block', $data, true);
  //  $data['customer_stats_block'] = $this->load->view('admin/dashboard/customer_stats_block', $data, true);
  //  $data['product_stats_block'] = $this->load->view('admin/dashboard/product_stats_block', $data, true);

    //$data['customer_types_block'] = $this->load->view('admin/dashboard/customer_types_block', $data, true);
  //  $data['leads_block'] = $this->load->view('admin/dashboard/leads_block', $data, true);

    $data['script_block'] = $this->load->view('admin/dashboard/script', array(), true);




		$data['page'] = $this->load->view('admin/dashboard/dashboard', $data, true);
		$this->_load($data);
	}
  function message_stats () {
    $this->load->model('campaign_messages');

    $data =get_page_data();
    $data['selected_mi'] = 'dashboard-message-stats';

    $data['sort_col'] = 'sent_date';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('admin',  'dashboard', 'message_stats', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('dashboard_message_stats_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('dashboard_message_stats_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('dashboard_message_stats_sort_col');
    $sort_order = $this->session->userdata('dashboard_message_stats_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;


  $data["records"] = $this->campaign_messages->list_message_stats_by_date($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);



  $data['total_rows']= $this->campaign_messages->count_message_stats_by_date();

  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['page'] = $this->load->view('admin/dashboard/historical/message_stats', $data, true);
  $this->_load($data);

  }

  function product_stats ($category="") {
    $this->load->model('items');

    $data =get_page_data();
    $data['selected_mi'] = 'dashboard-weekly-product-stats';

    if(!$category) {
      set_flash_message('Product category is missing.');
      redirect('admin/dashboard');
    }
    $data['category'] = $category;

    $data['sort_col'] = 'year_week';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('admin',  'dashboard', 'product_stats',$category, 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('dashboard_product_stats_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('dashboard_product_stats_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('dashboard_product_stats_sort_col');
    $sort_order = $this->session->userdata('dashboard_product_stats_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;


  $data["records"] = $this->items->list_weekly_product_stats($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $category);



  $data['total_rows']= $this->items->count_weekly_product_stats($category);


  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['page'] = $this->load->view('admin/dashboard/historical/product_stats', $data, true);
  $this->_load($data);

  }

  function customer_stats () {
    $this->load->model('orders');

    $data =get_page_data();
    $data['selected_mi'] = 'dashboard-weekly-customer-stats';


    $data['sort_col'] = 'year_week';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('admin',  'dashboard', 'customer_stats', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('dashboard_customer_stats_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('dashboard_customer_stats_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('dashboard_customer_stats_sort_col');
    $sort_order = $this->session->userdata('dashboard_customer_stats_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;


  $data["records"] = $this->orders->list_weekly_customer_stats($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);



  $data['total_rows']= $this->orders->count_weekly_customer_stats();


  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['page'] = $this->load->view('admin/dashboard/historical/customer_stats', $data, true);
  $this->_load($data);

  }

  function note_stats ($all_notes=VALUE_YES) {
    $this->load->model('notes');
    $this->load->model('campaigns');
    $this->load->model('campaign_messages');

    $data =get_page_data();
    $data['selected_mi'] = 'dashboard-note-stats';

    $data['sort_col'] = 'note_date';
    $data['sort_order'] = 'desc';

    $data['all_notes'] = $all_notes;


    $page = 1;

    $uris = array('admin',  'dashboard', 'note_stats',$all_notes, 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(5);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('dashboard_note_stats_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('dashboard_note_stats_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('dashboard_note_stats_sort_col');
    $sort_order = $this->session->userdata('dashboard_note_stats_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;

  $callback_required_only = $all_notes == VALUE_YES? false: true;
  $note_types=array(Notes::TYPE_NONE);

  $callback_campaigns =  $callback_required_only? array(CAMPAIGN_TYPE_FOLLOWUP) : array(CAMPAIGN_TYPE_FOLLOWUP, CAMPAIGN_TYPE_WELCOME, CAMPAIGN_TYPE_LAPSED_CUSTOMER);

  //these are callback yes notes posted by reg followup messages
  //$callback_message_count_today = $this->campaign_messages->count_sent_messages_by_ts_campaign_types($day_start_ts, $day_end_ts, $callback_yes_campaigns);


  $data["records"] = $this->notes->list_note_stats_by_date($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'],$note_types, $callback_required_only);
  foreach ($data["records"] as $record) {
    $now_ts = strtotime($record->note_date);
    $tomorrow_ts = strtotime('tomorrow', $now_ts);
    $day_start_ts = strtotime('midnight', $now_ts);
    $day_end_ts = $tomorrow_ts - 1;
    $callback_message_count = $this->campaign_messages->count_sent_messages_by_ts_campaign_types($day_start_ts, $day_end_ts, $callback_campaigns);
    $record->note_count = $record->note_count - $callback_message_count;
    //tested var_dump("$record->note_date = ".date('d/m/Y H:i:s', $day_start_ts). " = ".date('d/m/Y H:i:s', $day_end_ts). "<br>");
  }



  $data['total_rows']= $this->notes->count_note_stats_by_date($note_types, $callback_required_only);

  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['page'] = $this->load->view('admin/dashboard/historical/note_stats', $data, true);
  $this->_load($data);

  }

  function reg_lookup_stats () {
    $this->load->model('api_stats');

    $data =get_page_data();
    $data['selected_mi'] = 'dashboard-reg-lookup-stats';

    $data['sort_col'] = 'date';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('admin',  'dashboard', 'reg_lookup_stats', 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('dashboard_reg_lookup_stats_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('dashboard_reg_lookup_stats_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('dashboard_reg_lookup_stats_sort_col');
    $sort_order = $this->session->userdata('dashboard_reg_lookup_stats_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;

    $type_id = Api_stats::TYPE_REG_LOOKUP;

  $data["records"] = $this->api_stats->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $type_id);



  $data['total_rows']= $this->api_stats->count_records($type_id);

  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['page'] = $this->load->view('admin/dashboard/historical/reg_lookup_stats', $data, true);
  $this->_load($data);

  }

  function inout_items ($type="in", $ts_from = 0, $ts_to = 0) {
    $this->load->model('items');

    $data =get_page_data();
    $data['selected_mi'] = 'dashboard-inout-items';


    $data['type'] = $type;
    $data['ts_from'] = $ts_from;
    $data['ts_to'] = $ts_to;

    $data['sort_col'] = 'part_number';
    $data['sort_order'] = 'desc';

    $page = 1;

    $uris = array('admin',  'dashboard', 'inout_items',$type, $ts_from,$ts_to, 'page');
    $items_per_page = get_table_rows_per_page();
    $get = $this->uri->uri_to_assoc(7);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {
      $this->session->set_userdata('dashboard_inout_items_sort_col', $get['sort_col']);
    }

    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {
      $this->session->set_userdata('dashboard_inout_items_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('dashboard_inout_items_sort_col');
    $sort_order = $this->session->userdata('dashboard_inout_items_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }

    $offset = $page - 1;

    $data["records"] = array();
    $data['total_rows'] = 0;
    if($type == "in") {
      $data["records"] = $this->items->list_goods_in_by_ts($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $ts_from, $ts_to, $this->config->item("order_item_exclude_patterns"));
      $data['total_rows']= $this->items->count_goods_in_by_ts($ts_from, $ts_to, $this->config->item("order_item_exclude_patterns"));
    }
    else {
      $data["records"] = $this->items->list_goods_out_by_ts($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $ts_from, $ts_to, $this->config->item("order_item_exclude_patterns"));
      $data['total_rows']= $this->items->count_goods_out_by_ts($ts_from, $ts_to, $this->config->item("order_item_exclude_patterns"));

    }



  $data['items_per_page'] = $items_per_page;
  $pagination_link_db = site_url().implode('/', $uris) . "/";
  $data['current_page'] = $page;

  $data['from_record'] = $offset*$items_per_page + 1;
  $data['to_record'] = $data['from_record'] + count($data['records']) -1;

  $data['num_display_entries'] = 3;
  $data['pagination_link_db'] = $pagination_link_db;
  $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

  $data['page'] = $this->load->view('admin/dashboard/historical/inout_items', $data, true);
  $this->_load($data);

  }

function _get_call_plus_agent_action_item_stats_assoc ($date_ymd="") {
  $call_plus_caller_detail_stats = $this->call_plus_forms->get_agent_action_item_stats( array('phone', 'phone2','email', 'first_name', 'last_name', 'company',
  'job_title', 'lead', 'address1', 'address2', 'city', 'state', 'country', 'postcode'), $date_ymd);
  $call_plus_fleet_stats = $this->call_plus_forms->get_agent_action_item_stats( array('mercedes-fleet', 'volvo-fleet', 'man-fleet','scania-fleet', 'iveco-fleet', 'renault-fleet', 'daf-fleet'), $date_ymd);
  $call_plus_email_stats = $this->call_plus_forms->get_agent_action_item_stats( array('email_template_id', 'review_email_template_id', 'warranty_email_template_id', 'repair_email_template_id'), $date_ymd);
  $call_plus_sms_stats = $this->call_plus_forms->get_agent_action_item_stats( array('short_message_template_id'), $date_ymd);
  $call_plus_catalog_request_stats = $this->call_plus_forms->get_agent_action_item_stats( array('catalog_request'), $date_ymd);

  $call_plus_campaign_confirmed_stats = $this->call_plus_forms->get_agent_campaign_confirm_stats($date_ymd );


  $call_plus_user_id_catalog_request_count_assoc = array();
  $total_o = new StdClass;
  $total_o->title = "Total";
  $total_o->caller_detail_count = 0;
  $total_o->fleet_count = 0;
  $total_o->email_count = 0;
  $total_o->sms_count = 0;
  $total_o->catalog_request_count = 0;
  $total_o->campaign_confirmed_count = 0;
  $total_o->campaign_not_confirmed_count = 0;


  $call_plus_agent_stats_assoc = array();
  foreach ($call_plus_caller_detail_stats as $record) {
    if(!isset($call_plus_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $call_plus_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $call_plus_agent_stats_assoc[$record->user_id];
    $o->caller_detail_count = $record->action_item_count;
    $total_o->caller_detail_count += $record->action_item_count;
  }
  foreach ($call_plus_fleet_stats as $record) {
    if(!isset($call_plus_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $call_plus_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $call_plus_agent_stats_assoc[$record->user_id];
    $o->fleet_count = $record->action_item_count;
    $total_o->fleet_count += $record->action_item_count;
  }
  foreach ($call_plus_email_stats as $record) {
    if(!isset($call_plus_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $call_plus_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $call_plus_agent_stats_assoc[$record->user_id];
    $o->email_count = $record->action_item_count;
    $total_o->email_count += $record->action_item_count;
  }
  foreach ($call_plus_sms_stats as $record) {
    if(!isset($call_plus_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $call_plus_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $call_plus_agent_stats_assoc[$record->user_id];
    $o->sms_count = $record->action_item_count;
    $total_o->sms_count += $record->action_item_count;
  }
  foreach ($call_plus_catalog_request_stats as $record) {
    if(!isset($call_plus_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $call_plus_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $call_plus_agent_stats_assoc[$record->user_id];
    $o->catalog_request_count = $record->action_item_count;
    $total_o->catalog_request_count += $record->action_item_count;

    $call_plus_user_id_catalog_request_count_assoc[$record->user_id] =  $record->action_item_count;
  }
  foreach ($call_plus_campaign_confirmed_stats as $record) {
    if(!isset($call_plus_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $call_plus_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $call_plus_agent_stats_assoc[$record->user_id];
    $o->campaign_confirmed_count = $record->action_item_count;
    $total_o->campaign_confirmed_count += $record->action_item_count;
  }
  return array('call_plus_user_id_catalog_request_count_assoc' => $call_plus_user_id_catalog_request_count_assoc,
  'call_plus_agent_stats_assoc' => $call_plus_agent_stats_assoc, 'call_plus_agent_total_stats' => $total_o
);
}
function _get_call_plus_agent_call_type_stats_assoc($date_ymd="") {
    $call_plus_agent_stats_assoc = array();

    $total_call_type_count_assoc  = array();


    $call_types_stats_assoc = $this->call_plus_forms->get_agent_call_type_stats($date_ymd);
    foreach ($call_types_stats_assoc as $record) {
      if(!isset($call_plus_agent_stats_assoc[$record->user_id])) {
        $o = new StdClass;
        $o->full_name = $this->users->get_full_name($record->user_id);
        $callback_required_only = true;
        $customer_id = "";
        $criteria = " (DATE(notes.created) = '$date_ymd' AND notes.user_id='{$record->user_id}') ";
        $callback_required = VALUE_YES;
        $o->callback_yes_count = $this->notes->count_records($callback_required, $customer_id, $criteria);

        $o->call_type_stats = array();
        $call_plus_agent_stats_assoc[$record->user_id] = $o;
      }
      $o = $call_plus_agent_stats_assoc[$record->user_id];
      $o->call_type_stats[$record->call_type_id] = $record->call_type_count;

      if(!isset($total_call_type_count_assoc[$record->call_type_id])) {
        $total_call_type_count_assoc[$record->call_type_id] = 0;
      }
      $total_call_type_count_assoc[$record->call_type_id] += $record->call_type_count;
    }
    return array('call_plus_agent_stats_assoc' => $call_plus_agent_stats_assoc, 'total_call_type_count_assoc' => $total_call_type_count_assoc);
}

function _get_agent_phone_calls_stats_assoc($day_start_ts="", $day_end_ts="") {
    $agent_phone_calls_stats_assoc = array();

    $phone_call_stats = $this->call_logs->get_phone_call_stats($day_start_ts, $day_end_ts);
    $total_o = new StdClass;
    $total_o->title = "Total";
    $total_o->sum_total_calls  = 0;
    $total_o->sum_incoming = 0;
    $total_o->sum_outgoing = 0;
    $total_o->sum_total_duration = 0;

    foreach ($phone_call_stats as $record) {
      if(!isset($agent_phone_calls_stats_assoc[$record->user_id])) {
        $o = new StdClass;
        $o->full_name = trim($this->users->get_full_name($record->user_id));
        if(!$o->full_name) {
          continue;
        }

        $o->total_calls  = 0;
        $o->incoming = 0;
        $o->outgoing = 0;
        $o->total_duration = 0;
        $agent_phone_calls_stats_assoc[$record->user_id] = $o;

      }
      $o = $agent_phone_calls_stats_assoc[$record->user_id];
      $o->total_calls += $record->n_calls;
      $total_o->sum_total_calls +=$record->n_calls;

      if($record->direction == 'incoming') {
        $o->incoming += $record->n_calls;
        $total_o->sum_incoming += $record->n_calls;
      }
      else if($record->direction == 'outgoing') {
        $o->outgoing += $record->n_calls;
        $total_o->sum_outgoing += $record->n_calls;
      }
      $o->total_duration += $record->total_duration;
      $total_o->sum_total_duration += $record->total_duration;

    }


    return array('total_agent_phone_calls_stats' => $total_o, 'agent_phone_calls_stats_assoc' => $agent_phone_calls_stats_assoc);
}

function _get_fixably_agent_stats_assoc($day_start_ts="", $day_end_ts="") {
  $fixably_agent_stats_assoc = array();

  $total_o = new StdClass;
  $total_o->title = "Total";
  $total_o->sum_orders  = 0;
  $total_o->sum_email = 0;
  $total_o->sum_sms = 0;
  $total_o->sum_invoice = 0;

  $fixably_order_stats = $this->orders->get_agent_order_stats($day_start_ts,  $day_end_ts);
  $fixably_note_stats_email = $this->fixably_notes->get_agent_note_stats('email', $day_start_ts,  $day_end_ts);
  $fixably_note_stats_sms = $this->fixably_notes->get_agent_note_stats('sms', $day_start_ts,  $day_end_ts);
  $fixably_note_stats_invoice = $this->fixably_notes->get_agent_note_stats('invoice', $day_start_ts,  $day_end_ts);


  foreach ($fixably_order_stats as $record) {
    if(!isset($fixably_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $fixably_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $fixably_agent_stats_assoc[$record->user_id];
    $o->order_count = $record->order_count;
    $total_o->sum_orders  += $record->order_count;
  }

  foreach ($fixably_note_stats_email as $record) {
    if(!isset($fixably_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $fixably_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $fixably_agent_stats_assoc[$record->user_id];
    $o->email_count = $record->note_count;
    $total_o->sum_email  += $record->note_count;
  }

  foreach ($fixably_note_stats_sms as $record) {
    if(!isset($fixably_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $fixably_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $fixably_agent_stats_assoc[$record->user_id];
    $o->sms_count = $record->note_count;
    $total_o->sum_sms  += $record->note_count;
  }

  foreach ($fixably_note_stats_invoice as $record) {
    if(!isset($fixably_agent_stats_assoc[$record->user_id])) {
      $o = new StdClass;
      $o->full_name = $this->users->get_full_name($record->user_id);
      $fixably_agent_stats_assoc[$record->user_id] = $o;
    }
    $o = $fixably_agent_stats_assoc[$record->user_id];
    $o->invoice_count = $record->note_count;
    $total_o->sum_invoice  += $record->note_count;
  }

  return array ('fixably_agent_stats_assoc' => $fixably_agent_stats_assoc, 'total_fixably_agent_stats' => $total_o);
}

function _get_proactive_agent_stats_assoc($now_ymd, $call_plus_user_id_catalog_request_count_assoc) {
  //for testing
  //$now_ymd = "";
    $catalog_stats = $this->catalog_requests->get_agent_catalog_stats($now_ymd);

    foreach ($catalog_stats as $record) {
      //for testing
    //  $call_plus_user_id_catalog_request_count_assoc[$record->user_id] = 2;
      $record->call_plus_catalog_count = 0;
      $record->proactive_catalog_count = $record->catalog_count;
      if(isset($call_plus_user_id_catalog_request_count_assoc[$record->user_id])) {

        $record->call_plus_catalog_count = $call_plus_user_id_catalog_request_count_assoc[$record->user_id];
        if($record->call_plus_catalog_count <= $record->catalog_count) {
            $record->proactive_catalog_count = $record->catalog_count - $record->call_plus_catalog_count;
        }

      }
    }

    return $catalog_stats;

}


}
