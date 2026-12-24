<?php
/*
* Created on May 31, 2026
*
* www.bispark.com
*
*/


function line_item_analysis_compute_variance($values) {
  if(empty($values)) {
    return 0;
  }
  if(count($values) ==  1) {
    return $values[0];
  }
  $variance = 0;
  //looping till n-1 th items
  for ($i = 0; $i < count($values) - 1; $i++) {
    $variance = $variance + $values[$i] -  $values[$i+1];
  }
  return $variance;
}


function line_item_analysis_part_group_analysis ($part_group_id,   $vehicle_types) {
  $ci = & get_instance();
  $ci->load->model('parts');
  $ci->load->model('items');
  $ci->load->model('excluded_parts');

  $part_numbers = $ci->parts->list_part_numbers_by_primary_group_id($part_group_id);



  $closed_years = $ci->config->item('line_item_analysis_order_closed_years');

  $excluded_part_numbers = $ci->excluded_parts->list_part_numbers();
  $closed_year_reg_year_records = array();

  foreach ($closed_years as $closed_year) {
    $closed_year_records = $ci->items->list_items_for_analysis_grouped_by_reg_year_for_order_closed_year($closed_year, $vehicle_types, $part_numbers, $excluded_part_numbers);
    $summary = new StdClass;
    $summary->year_totals = array_column($closed_year_records, 'year_total');
    $summary->variance = line_item_analysis_compute_variance($summary->year_totals);
    $summary->part_total = array_sum($summary->year_totals);
    $summary->significant_range = array();

    $summary->highest_quantity = 0;
    $summary->highest_quantity_year = "";

    foreach ($closed_year_records as $record) {

      $record->year_percentage = 0.0;
      if($summary->part_total > 0) {
        $record->year_percentage = number_format($record->year_total*100/$summary->part_total, 2) ;
        if($record->year_percentage > 10) {
          $summary->significant_range[] = $record->reg_data_year;
        }
      }

      if($record->year_total > $summary->highest_quantity) {
        $summary->highest_quantity = $record->year_total;
        $summary->highest_quantity_year = $record->reg_data_year;
      }
    }


    $closed_year_reg_year_records[] = array( 'order_closed_year' => $closed_year, 'closed_year_records' =>$closed_year_records, 'summary' => $summary);

  }
  return array('closed_year_reg_year_records' => $closed_year_reg_year_records, 'part_numbers' => $part_numbers);

}
