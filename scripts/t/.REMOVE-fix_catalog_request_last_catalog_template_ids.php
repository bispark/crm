<?php
/*
* Created on April 5, 2026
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
	$ci->load->model("catalog_flow_templates");
	$ci->load->model("customers");

	$criteria =" last_catalog_flow_template_id > 0 ";
	$records = $ci->customers->list_records( 0, '', 'created', 'desc', "", "", "", array('id', 'last_catalog_flow_template_id'), $criteria, true);

	echo "****Total customers: ".count($records). " ****  \n";
	foreach ($records as $record) {
		//echo "Customer ID: ".$record->id. ", last_catalog_flow_template_id: ". $record->last_catalog_flow_template_id. "\n";

		if($record->last_catalog_flow_template_id) {
			$last_catalog_template_id = $record->last_catalog_flow_template_id;

			$catalog_flow_templates = $ci->catalog_flow_templates->TMP_list_records_by_catalog_template_id($last_catalog_template_id);
			if(count($catalog_flow_templates) > 1) {
				echo "more than 1 templates $last_catalog_template_id\n";
			}
			if(empty($catalog_flow_templates)) {
			//	echo "NO catalog flow template found for the template: $last_catalog_template_id\n";
				continue;
			}
			$catalog_flow_template = $catalog_flow_templates[0];
			echo "customer ID: $record->id catalog_flow_template ID $catalog_flow_template->id\n";

			$ci->customers->update($record->id,
				array('last_catalog_flow_template_id' => $catalog_flow_template->id)
			);
		}


	}


//	var_dump(" sujmmary get_by_phone_approx" .  $ci->call_logs->get_by_phone_approx("123", "4413 94647 177"));


}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}
