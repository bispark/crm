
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
	$ci->load->model("settings");
	$ci->load->helper("ups_capital");

//	$credentials = base64_encode($ci->settings->get_value(Settings::UPS_CAPITAL_CLIENT_ID) . ":" . $ci->settings->get_value(Settings::UPS_CAPITAL_CLIENT_SECRET));


	$credentials = base64_encode("eA4ZjHkoTf4jQDVCw2TfiX9rS3OrGcrB7wdjmVRADYsYL94A:ADhj2GdMTVH7SOGKGGhPC5gcW75wyMoEKA1xGdOknpGcmWoOfjodsNzG00kjOG1j");

  // Set the POST data for the token request
  $post_data = http_build_query([
    'grant_type' => 'client_credentials'
  ]);


  $headers = array(
    "Authorization: Basic " . $credentials,
    "Content-Type: application/x-www-form-urlencoded",
    "x-merge-tag: cve-crm-production"
  );
  $url = "https://onlinetools.ups.com/ent-services/security/v1/oauth/token";

  $response = curl($url,$headers, $post_data) ;
var_dump($response);


} catch (Exception $e) {
	echo $e->getMessage();
	//var_dump( ' Error '.$e->getMessage());

}
