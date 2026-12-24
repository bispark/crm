<?php
/*
* Created on April 10, 2026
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
	$ci->load->model('worksheets');
	$ci->load->model('worksheet_columns');
	$ci->load->helper('worksheet');

	$worksheet_name = "mydata3.xls";
	$data =  json_decode(gen_data_json(), true);
  worksheet_save_data($worksheet_name, $data);



	$ws_url = "http://localhost/~mhegde/crm/api01/save_worksheet";


	if(ENVIRONMENT == "sandbox") {
		$ws_url = "https://sandbox.cvelectronics.co.uk/api01/save_worksheet";
	}
//	api_test($ci, $ws_url, $worksheet_name, $data);



} catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}

function api_test($ci, $ws_url, $worksheet_name, $data) {

	$api_key = "abc123";
	$headers = ['apiKey: '.$api_key,  "Content-Type: application/json"];


	$values = array ();
	$values['data'] = $data;
	$values['workbookName'] = $worksheet_name;

	$values['savedBy'] = 'man';



	$resp =  curl($ws_url, $headers, json_encode($values)) ;

	var_dump($resp);

}

function gen_data_json() {
	$elems = "";
	for($i = 0; $i < 100; $i++) {
		$comma = ($i > 0) ? "," : "";
		$elems .= "$comma {
			\"ID0\": 10$i,
			\"ID\": 10$i,
			\"Name\": \"Alice $i\",
			\"Age\": 3$i,
			\"Department\": \"Engineering-$i\"
		}";


	}
	$json = '['.$elems.']';

	return $json;
}
