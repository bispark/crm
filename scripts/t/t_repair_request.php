
<?php


if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) . '/../../index.php';
ob_end_clean();


try {
	$ci = & get_instance();
	$ci->load->model("repair_requests");
	$ci->load->helper("repair_request");
//  repair_request_add_insurance_line_items(20028248, Repair_requests::INSURANCE_TYPE_1000);
$o = new StdClass;
$o->chassis_number ="";
$o->make ="mk";
$o->model ="mdl";
$o->reg_number ="rn";
$o->order_id ="20000011";

repair_request_fixably_update_vehicle_details($o);

} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
