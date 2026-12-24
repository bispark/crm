<?php
/*
* Created on February 26, 2026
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
	$ci->load->model("users");
	$ci->load->model("fixably_notes");

	$records = $ci->fixably_notes->tmp_list_created_user_ids();
	$n =0;
	foreach ($records as $fnote) {
		if(!$fnote->created_by_user_id) {
			continue;
		}
		echo "deleting user id : $fnote->created_by_user_id \n";
		$ret = $ci->users->tmp_delete($fnote->created_by_user_id, '2026-06-07');
		if($ret) {
			echo "deleted user id : $fnote->created_by_user_id \n";

		}
		else {
			echo "no user $fnote->created_by_user_id deleted \n";
		}

		$ci->fixably_notes->update($fnote->id, array('created_by_user_id' => 0));
		

	}



//	var_dump(" sujmmary get_by_phone_approx" .  $ci->call_logs->get_by_phone_approx("123", "4413 94647 177"));


}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}
