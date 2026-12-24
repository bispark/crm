<?php
/*
* Created on October 22, 2026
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
	$ci->load->model("core_product_groups");


	$assoc = array();
	$assoc['MEEC02'] = 'ACM';
	$assoc['MEEC03'] = 'MCM';
	$assoc['MEEC04'] = 'CPC';
	$assoc['WAEC11'] = 'Mercedes EBS';
	$assoc['DAEC07'] = 'DAF ECU';
	$assoc['SCEC29'] = 'Scania Black Grey';
	$assoc['MEEC08-TECU'] = 'TCM-TECU';
	$assoc['DAEC01'] = 'DAF VIC3-L';
	$assoc['Other'] = 'Generic Group';

	$n=0;

	foreach ($assoc as $name => $description) {
		if(!$ci->core_product_groups->get_is_name_exists($name)) {
			$ci->core_product_groups->create(array('name' => $name, 'description' => $description));
			$n++;
		}

	}
echo "created $n core product groups\n";

}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}
