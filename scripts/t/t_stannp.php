
<?php


if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) . '/../../index.php';
ob_end_clean();


try {
/*


curl "https://api-eu1.stannp.com/v1/letters/create" \
-u {API_KEY}: \
-d "test=1" \
-d "file=https://www.stannp.com/assets/samples/letter-heading.pdf" \
-d "recipient[title]=Mr" \
-d "recipient[firstname]=John" \
-d "recipient[lastname]=Smith" \
-d "recipient[address1]=123 Sample Street" \
-d "recipient[address2]=Sampleland" \
-d "recipient[town]=Sampletown" \
-d "recipient[postcode]=AB12 3CD" \
-d "recipient[country]=GB" \
-d "tags=used.for.reporting" \
-d "addons=first_class"
*/

/*
curl "https://api-eu1.stannp.com/v1/templates/list" \
-u {API_KEY}: \
*/


	$ci = & get_instance();
	$ci->load->model("catalog_requests");
	$ci->load->helper("stannp");

	//var_dump(stannp_list_templates());
	$catalog_request = $ci->catalog_requests->get_by_pk(7);
	$catalog_request->template_id = 624361;
	var_dump(stannp_create_request($catalog_request));

/*
	$headers = [ 'Accept: application/json'];

	$api_key = "7e013ed4c427d2902490fdfb";
	//$ws_url = "https://api-eu1.stannp.com/v1/groups/list?api_key=$api_key";
//	$ws_url = "https://api-eu1.stannp.com/v1/templates/list?api_key=$api_key";
	//template id = 624361

	$ws_url = "https://api-eu1.stannp.com/v1/letters/create";

	$post_arr = array(
		"api_key"=>$api_key,
		"test" => 1,
		"template" => "624361",
		"recipient[title]"=> "Mr",
		 "recipient[firstname]" => "Man",
		 "recipient[lastname]" => "Smith",
		 "recipient[address1]" => "Unit 1 McGregors Way",
		 "recipient[address2]" => "Turnoaks Business Park",
		 "recipient[country]" => "GB",
		"recipient[postcode]" => "S40 2WB",
		"tags" => "testing"

);*/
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

} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
