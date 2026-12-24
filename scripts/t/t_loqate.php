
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
	$ci->load->helper("loqate");
/*
	$api_key = "DU15-CU67-HY16-YM29";
	$text = urlencode("S40 2WB");
	$countries="GB";
	$ws_url = "https://api.addressy.com/Capture/Interactive/Find/v1.20/json6.ws?Key=$api_key&Text=$text&Countries=$countries";

	//$o =  curl($ws_url);
	//var_dump(json_decode($o));

	$id = urlencode("GB|RM|A|51412879|ENG");
	$ws_url = "https://api.addressy.com/Capture/Interactive/Retrieve/v1.20/json6.ws?Key=$api_key&Id=$id";

	$o =  curl($ws_url);
	var_dump(json_decode($o));
	*/

/*object(stdClass)#39 (2) {
  ["success"]=>
  bool(false)
  ["error"]=>
  string(55) "Missing a parameter a file, pages or template parameter"
	*/
/*
	$o =  curl($ws_url, $headers, $post_arr);
	var_dump(json_decode($o));
*/

$addresses = loqate_find_addresses("S40 2WB");
//var_dump($addresses);

$o =  loqate_retrieve_address($addresses[0]->Id);
var_dump($o);

} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
