<?php
/*
 * Created on June 15, 2023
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
	$ci->load->library("twilio_util");
	$ci->load->helper("twilio");
	$ci->load->model("short_messages");
	$ci->load->model("settings");

//var_dump($ci->twilio_util->find_by_sid("SMd7f3c73028d3646c536357a724ada92f"));


//https://api.twilio.com//2010-04-01/Accounts/ACb0eeba3d99d91aa8efef5b6132786681/Messages/SMd7f3c73028d3646c536357a724ada92f/Media.json
//https://www.twilio.com/docs/messaging/api/media-resource
//var_dump($ci->twilio_util->list_messages(0, 1000));


	//refresh_twilio();

	//var_dump($ci->short_messages->list_queued_sids());



//	$ci->twilio_util->mms();

//outbound-api, inbound
//var_dump($ci->twilio_util->list_messages(0, "outbound-api"));

//var_dump($ci->twilio_util->sms_test());
//var_dump($ci->twilio_util->whatsapp_test('+919480370980'));

//$ts_after = time() - 2 * 24 * 60 * 60;
//$ret = $ci->twilio_util->list_messages($ts_after);
//var_dump($ret );
//$called_from_webservice = false;
//refresh_twilio_messages($ts_after, $called_from_webservice);

$content_sid = "HXb67f76d19fdef6a5ce5a9bb99c4578e5";
$content_variables_json = json_encode(array("first_name" => "Man"));

//$content_sid = "HXbb8fc17b1ea0ffdbae14fd3abeb04422";
//$content_variables_json = json_encode(array("first_name" => "Man"));

$from_phone = "+447727806699";
$to_phone = "+919480370980"; //"+447929673283"; //
$media_urls = array();

$x = $ci->twilio_util->whatsapp ($from_phone, $to_phone, $content, $media_urls, $content_sid, $content_variables_json);
var_dump($x);


} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( 'Error '.$e->getMessage());

}

//SMd9627419fe5cc37c6052811bb40ebec7 - message

//MM2b702cb30ed64f407a1374e26dc57f22 photo
//MMd09f1d3d3e13a52ba09af4b0264c9fc4
//MMd2c3c0fe6423a1958195f98785c4a848 - photo
