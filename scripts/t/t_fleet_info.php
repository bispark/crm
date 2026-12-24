<?php
/*
* Created on May 29, 2026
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
	$ci->load->model('items');

	$make="mercedes";
	$year = 2014;

//array( 2026, 2025, 2024, 2023);


	//$x = fleet_detail_find_significant_range_parts(2026, $make, $year);
	//var_dump($x);

	$primary_groups = $ci->items->list_primary_groups_by_vehicle_type_reg_year_for_analysis ($make, $year);

var_dump($primary_groups);


}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}
