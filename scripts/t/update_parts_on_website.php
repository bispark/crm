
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
	$ci->load->model("parts");
	$ci->load->model("items");

	$items = $ci->items->TMP_list_records();
	$cnt = 0;
	$assoc = array();
	foreach ($items as $item) {
		if(isset($assoc[$item->part_number])) {
			continue;
		}
		$ci->parts->update_by_part_number($item->part_number, array('is_on_website' =>  $item->is_on_website));
		$assoc[$item->part_number] =  1;
		$cnt++;
	}
	echo "$cnt parts updated\n";

}
	catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
