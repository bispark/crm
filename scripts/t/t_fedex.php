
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
	$ci->load->helper('fedex');


$o = fedex_get_tracking_details("12345678");
var_dump($o);



} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}



/*
array(6) {
  ["code"]=>
  string(2) "HL"
  ["derivedCode"]=>
  string(2) "HL"
  ["statusByLocale"]=>
  string(16) "Ready for pickup"
  ["description"]=>
  string(16) "Ready for pickup"
  ["scanLocation"]=>
  array(5) {
    ["city"]=>
    string(9) "GREENWOOD"
    ["stateOrProvinceCode"]=>
    string(2) "IN"
    ["countryCode"]=>
    string(2) "US"
    ["residential"]=>
    bool(false)
    ["countryName"]=>
    string(13) "United States"
  }
  ["ancillaryDetails"]=>
  array(1) {
    [0]=>
    array(4) {
      ["reason"]=>
      string(4) "015A"
      ["reasonDescription"]=>
      string(64) "Package available for pickup at FedEx Office: 331 S STATE RD 135"
      ["action"]=>
      string(0) ""
      ["actionDescription"]=>
      string(0) ""
    }
  }
}
 */

 /*
 {
   "transactionId": "624deea6-b709-470c-8c39-4b5511281492",
   "customerTransactionId": "AnyCo_order123456789",
   "errors": [
     {
       "code": "TRACKING.TRACKINGNUMBER.EMPTY",
       "message": "Please provide tracking number."
     }
   ]
 }*/
