<?php
/*
 * Created on April 25, 2026
 *
 * www.bispark.com
 *
 */



function chatgpt_get_response($prompt) {
		$ci = & get_instance();
		$ci->load->model('settings');

		$ret = "";
		$api_key = $ci->settings->get_value(Settings::OPENAI_API_KEY);



    $url = "https://api.openai.com/v1/chat/completions";
    $data = [
        "model" => "gpt-5.5",  // Or "gpt-5-turbo" depending on your plan
        "messages" => [
            ["role" => "user", "content" => $prompt]
        ],
        "temperature" => 1
    ];


    $headers  = array(
              'Content-Type: application/json',
              "Authorization: Bearer $api_key"
          );


	$options = array (
		CURLOPT_COOKIESESSION => false,
		CURLOPT_RETURNTRANSFER => true, // return web page
		CURLOPT_FOLLOWLOCATION => true, // follow redirects
		CURLOPT_ENCODING => true, // handle all encodings
		CURLOPT_AUTOREFERER => true, // set referer on redirect
		CURLOPT_CONNECTTIMEOUT => 120, // timeout on connect
		CURLOPT_TIMEOUT => 120, // timeout on response
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_SSL_VERIFYPEER => false
	);



  $options[CURLOPT_POST] = 1; // its a post request
  $options[CURLOPT_POSTFIELDS] = json_encode($data); // data for post request

//	return "some response for testing: ".time();


	$ch = curl_init($url);
	curl_setopt_array($ch, $options);

	$response = curl_exec($ch);
  if (curl_errno($ch)) {
		$log_message = "ai_get_response: $prompt => Error while fetching the concept.".curl_error($ch);
		loge($log_message);
		throw new Exception($log_message);
  } else {
      // Decode JSON
      $result = json_decode($response, true);
			logi($prompt. " => ".$response);
			if($result && isset($result['choices']) && !empty($result['choices'])) {
				if(isset($result['choices'][0]['message']) && isset($result['choices'][0]['message']['content'])) {
					$ret =  $result['choices'][0]['message']['content'];
				}
			}

  }
	//curl_close($ch); no more required
	return $ret;

}
