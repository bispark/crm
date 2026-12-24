<?php
/*
* Created on June 15, 2023
*
* Bispark Software Services
* www.bispark.com
*/



if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) . '/../../index.php';
ob_end_clean();


try {

	$ci = & get_instance();
	$ci->load->model('part_analysis_summary');
	$ci->load->model('part_groups');
	$ci->load->model('items');
	$ci->load->helper('part_analysis');

	//var_dump(get_month_week_from_ts(time() - 21*24*60*60));


//_part_analysis_refresh_warranty_timeframes();
//_part_analysis_refresh_service_type_quantities();
//part_analysis_refresh_summary();

//DO NOT RUN THIS IN PRODN _gen_part_analyis_by_month_data(2026, 10, 'Repair');

//part_analysis_refresh_service_type_summary();

/*
$refresh_past_years = true;
$n_records = part_analysis_refresh_service_type_summary($refresh_past_years);
var_dump("Refreshed $n_records");
*/

/*
$filter_service_type = "Repair";
$filter_year = 2026;
$filter_month = 1;


$records = $ci->items->list_primary_groups_parts_summary_by_week( $filter_service_type, $filter_year, $filter_month);
var_dump($records);

*/


//$service_type = "Repair";
//$year = 2026;
// part_analysis_generate_service_type_ai_summary($service_type, $year);


//part_analysis_generate_weekly_overall_ai_summary($year);

//var_dump(part_analysis_get_end_week_number_by_year_month(2026, 1));
//var_dump(part_analysis_get_end_week_number_by_year_month(2026, 2));


/*
$skip_excludes = true;
$primary_group_id = $ci->part_groups->get_group_id_by_name("MEEC27 - Mercedes CPC5");
//var_dump($primary_group_id);
$secondary_group_id = "";
$master_part_number = ""; // "MEEC04";
$service_type = "Warranty - Accepted";
$closed_ts = part_analysis_get_close_ts_values(Part_analysis_summary::TIME_PERIOD_THIS_MONTH);

//var_dump(date('d/m/Y', $closed_ts['from_closed_ts_prev']). " = ".date('d/m/Y', $closed_ts['to_closed_ts_prev']));
//$wtf = part_analysis_compute_warranty_timeframe($service_type, $closed_ts['from_closed_ts_prev'], $closed_ts['to_closed_ts_prev'], $skip_excludes, $master_part_number, $primary_group_id , $secondary_group_id );
//var_dump($wtf);


$grouped_column = 'parts.master_part_number';
$by_primary_group = true;
$by_secondary_group = false;
$pa = $ci->items->list_part_analysis( 0,  '',  '',  '',  "", $closed_ts['from_closed_ts_this'], $closed_ts['to_closed_ts_this'], $skip_excludes, $grouped_column, $by_primary_group, $by_secondary_group );
var_dump($pa);
*/

//$service_type = "Warranty - Rejected";
//$wtf = part_analysis_compute_warranty_timeframe($service_type, $closed_ts['from_closed_ts_this'], $closed_ts['to_closed_ts_this'], $skip_excludes, $master_part_number, $primary_group_id , $secondary_group_id );
//var_dump($wtf);
/*
20029060 | job completion -  1779265981
warranty ref  20022587 | job completion -  1747147862
timframe = 1779265981 - 1747147862

1779265981 = Wednesday, May 20, 2026
1747147862 =  Tuesday, May 13, 2025
*/
part_analysis_refresh_summary();
part_analysis_refresh_service_type_summary(true);
//_part_analysis_refresh_service_type_quantities();
//_part_analysis_refresh_warranty_timeframes();



}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}


function _gen_part_analyis_by_month_data ($year = 2026, $month = 10, $service_type="Repair") {
	echo "DO NOT RUN IN PRODUCTION";
	exit();
	if(ENVIRONMENT != 'sandbox' || ENVIRONMENT != 'development') {
			exit();
	}
	$ci = & get_instance();
	$ci->load->model('items');
	$ci->load->model('orders');
	$ci->load->model('parts');

	$part_group_names = array ("primary_1", "primary_2");
	$pgroup_ids = array();
	foreach ($part_group_names as $grp_name) {
		$part_group = $ci->part_groups->get_by_name($grp_name);
		if(is_null($part_group)) {
			 $pgroup_ids[] = $ci->part_groups->create(array('name' => $grp_name, 'type_id'=> Part_groups::TYPE_PRIMARY));
		}
		else {
			$pgroup_ids[] = $part_group->id;
		}
	}


	$items = $ci->items->list_records();
	$order_ids = array();
	$n = 1;
	$n_grps = count($pgroup_ids);
	foreach ($items as $item) {
		$item_pgroup_id = $pgroup_ids[$n%$n_grps];
		if($item->part_number) {
			$part = $ci->parts->get_by_part_number($item->part_number);
			if(is_null($part)) {
				$values = array();
				$values['id'] = $item->part_number;
				$values['part_number'] = $item->part_number;
				$values['code'] = $item->code;
				$values['vehicle_type'] = $item->vehicle_type;
				$values['name'] = $item->name;
				$values['primary_group_id'] = $item_pgroup_id;
				$max_id = $ci->parts->tmp_get_max_id();
				$values['id'] = $max_id + 1;
				$ci->parts->create($values);

			}
			else {

				$ci->parts->update($part->id, array('primary_group_id' => $item_pgroup_id));
			}
		}
		$n++;


		if(!in_array($item->order_id, $order_ids)) {
			$order_ids[] = $item->order_id;
			$day = $n%30 + 1;
			$hrs = $n%8 + 10;
			$closed_ts = strtotime("$year-$month-$day $hrs:00:00");
			$ci->orders->update($item->order_id, array('closed_ts' => $closed_ts, 'is_closed' => VALUE_YES, 'service_type' => $service_type));
		}

	}


}
