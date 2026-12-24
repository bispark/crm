<?php
/*
* Created on May 09, 2026
*
* www.bispark.com
*
*/


function fleet_detail_get_data ($data, $uris, $customer_id="", $filter_hulier = "", $filter_make = "") {
  $ci = & get_instance();
  $ci->load->model('fleet_details');
  $ci->load->model('orders');
  $ci->load->model('items');
  $ci->load->helper('line_item_analysis');



  $page = 1;

  $items_per_page = get_table_rows_per_page();

  $get = $ci->uri->uri_to_assoc(3);
  if (isset ($get['page']) && !empty ($get['page'])) {
    $page = $get['page'];
  }

  if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

    $ci->session->set_userdata('fleet_detail_sort_col', $get['sort_col']);
  }
  if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

    $ci->session->set_userdata('fleet_detail_sort_order', $get['sort_order']);
  }


  $sort_col = $ci->session->userdata('fleet_detail_sort_col');
  $sort_order = $ci->session->userdata('fleet_detail_sort_order');


  if ($sort_col) {
    $data['sort_col'] = $sort_col;
  }
  if ($sort_order) {
    $data['sort_order'] = $sort_order;
  }


  $offset = $page - 1;

  $closed_years = $ci->config->item('line_item_analysis_order_closed_years');
  $data['records'] = $ci->fleet_details->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $customer_id, $filter_hulier, $filter_make);

  $assoc_significant_primary_groups = array();

  foreach ($data['records'] as $record) {
    $record->has_previous_order =  ($record->customer_id && $ci->orders->count_closed($record->customer_id, $record->reg_number) > 0) ? VALUE_YES: VALUE_NO;
    $record->product_codes_in_significant_range = array();
    $record->primary_group_names = array();
    $record->product_code_highest = array();
    if(!$record->make || !$record->year) {
      continue;
    }

    $_key = $record->make."=". $record->year;

    if(isset($assoc_significant_primary_groups[$_key])) {
      $record->primary_group_names = $assoc_significant_primary_groups[$_key];
    }
    else {
      $primary_groups = $ci->items->list_primary_groups_by_vehicle_type_reg_year_for_analysis ($record->make, $record->year);
      foreach ($primary_groups as $primary_group) {
        $ret = line_item_analysis_part_group_analysis ($primary_group->part_group_id,   array($record->make));
        $closed_year_reg_year_records = $ret['closed_year_reg_year_records'];

        if(_get_has_significant_range_for_year($record->year,   $closed_year_reg_year_records)) {
          $record->primary_group_names[] = $primary_group->part_group_name;
        }
      }

      $assoc_significant_primary_groups[$_key] = $record->primary_group_names;
    }






    /*
    if($record->make && $record->year) {
      foreach ($closed_years as $closed_year) {
        $summary = fleet_detail_find_significant_range_parts($closed_year, $record->make, $record->year);
        $record->product_codes_in_significant_range = array_merge($record->product_codes_in_significant_range, $summary->product_codes_in_significant_range);
        $record->primary_group_names = array_unique(array_merge($record->primary_group_names, $summary->primary_group_names));
        $record->product_code_highest[] =  $summary->product_code_highest;
      }

    }*/
  }
  $total_rows = $ci->fleet_details->count_records($customer_id,$filter_hulier,  $filter_make);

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

/*
function fleet_detail_find_significant_range_parts($closed_year, $make, $year) {
  $ci = & get_instance();
  $ci->load->model('items');
  $ci->load->model('parts');
  $ci->load->model('excluded_parts');

  $excluded_part_numbers = $ci->excluded_parts->list_part_numbers();

  $closed_year_records = $ci->items->list_items_for_analysis_grouped_by_part_number_for_order_closed_years(array($closed_year), $make, $year, $excluded_part_numbers);


  $year_totals = array_sum(array_column($closed_year_records, 'year_total'));
  $summary = new StdClass;

  $summary->product_codes_in_significant_range = array();
  $summary->primary_group_names = array();
  $summary->product_code_highest = "";

  $highest_year_percentage = 0;

  foreach ($closed_year_records as $record) {

    $record->year_percentage = 0.0;
    if($year_totals > 0) {

      $record->year_percentage = number_format($record->year_total*100/$year_totals, 2) ;
      if($record->year_percentage > 10) {
        $summary->product_codes_in_significant_range[] = $record->part_number." ($record->year_percentage %) ~ $closed_year";
        $primary_group_name = $ci->parts->get_primary_group_name($record->part_number);
        if($primary_group_name && !in_array( $primary_group_name, $summary->primary_group_names)) {
          $summary->primary_group_names[] = $primary_group_name;
        }
        if($record->year_percentage > $highest_year_percentage) {
          $highest_year_percentage = $record->year_percentage;
          $summary->product_code_highest = $record->part_number. " ~ $closed_year";
        }
        //if($record->year_percentage == $highest_year_percentage) {
          //$summary->product_code_highest = "";
        //}
      }
    }
  }
  return $summary;
}
*/
function _get_has_significant_range_for_year($reg_year, $closed_year_reg_year_records) {
  foreach ($closed_year_reg_year_records as $closed_year_reg_year_record) {
    $summary = $closed_year_reg_year_record['summary'];
   if(in_array($reg_year, $summary->significant_range)) {
     return true;
   }
  }
  return false;
}
