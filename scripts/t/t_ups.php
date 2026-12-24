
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
	$ci->load->model("pickups");
	$ci->load->helper("ups");


  $ci->load->model('settings');

  $credentials = base64_encode($ci->settings->get_value(Settings::UPS_CLIENT_ID) . ":" . $ci->settings->get_value(Settings::UPS_CLIENT_SECRET));

  // Set the POST data for the token request
  $post_data = http_build_query([
    'grant_type' => 'client_credentials'
  ]);


  $headers = array(
    "Authorization: Basic " . $credentials,
    "Content-Type: application/x-www-form-urlencoded",
    "x-merge-tag: cve-crm-".ENVIRONMENT
  );
  $url = $ci->config->item('ups_api_url')."security/v1/oauth/token";

  $response = curl_testing($url,$headers, $post_data) ;

	var_dump($response);


} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}

function curl_testing($url,$headers = array(), $post_arr = array (), $is_put_method = false, $user_name = "", $password = "", $is_patch_method = false) {


	$options = array (
		CURLOPT_COOKIESESSION => false,
		CURLOPT_RETURNTRANSFER => true, // return web page
		CURLOPT_FOLLOWLOCATION => true, // follow redirects
		CURLOPT_ENCODING => true, // handle all encodings
		CURLOPT_AUTOREFERER => true, // set referer on redirect
		CURLOPT_CONNECTTIMEOUT => 120, // timeout on connect
		CURLOPT_TIMEOUT => 120, // timeout on response

	);

	if(!empty($headers)) {
		$options[CURLOPT_HTTPHEADER] = $headers;
	}

	if($user_name && $password) {
		$options[CURLOPT_USERPWD] = "$user_name:$password";
	}




	if (!empty ($post_arr)) {
		if(!$is_put_method && !$is_patch_method) {
			$options[CURLOPT_POST] = 1; // its a post request
		}
		if($is_put_method) {
			$options[CURLOPT_CUSTOMREQUEST] = "PUT";
		}
		else if($is_patch_method) {
			$options[CURLOPT_CUSTOMREQUEST] = "PATCH";
		}

		$options[CURLOPT_POSTFIELDS] = $post_arr; // data for post request

	}


	$ch = curl_init($url);
	curl_setopt_array($ch, $options);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_VERBOSE, true);


	$response = curl_exec($ch);


$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    // Network or cURL-level error (e.g., timeout, DNS failure)
    echo 'cURL Error: ' . curl_error($ch). "\n";
} elseif ($httpCode >= 400) {
    // HTTP error (e.g., 400, 404, 500) with response body intact
    echo "HTTP Error $httpCode: " . $response;
}

	//$error = curl_error($ch);
	//var_dump($error);
	//exit();
	//you can safely remove calls to curl_close()
//	curl_close($ch);  no more required - php 8.5

	return  $response;
}
