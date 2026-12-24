<?php
/*
* Created on March 08, 2026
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
	$ci->load->model("call_plus_forms");
	$records = $ci->call_plus_forms->list_tmp();
	foreach ($records as $record) {
		$names = @explode(" ", $record->contact_name);
		if($record->first_name) {
			continue;
		}
		$values = array();
		$values['first_name'] = count($names) > 0 ? $names[0] : '';
		$values['last_name'] = count($names) > 1 ? $names[1] : '';
		$ci->call_plus_forms->update($record->id, $values);
		echo "updated ".$record->id. "\n";
	}


}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}
