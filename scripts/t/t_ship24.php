<?php
/*
* Created on August 04, 2026
*
* Bispark Software Services
* www.bispark.com
*/



if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) .'/../../index.php';
ob_end_clean();


try {

	$ci = & get_instance();
	$ci->load->model('orders');
	$ci->load->helper('ship24');



$tracking_number = '6696095638';
$order_id= 20000016;

ship24_send_delivery_confirmation_mail($order_id, $tracking_number /*, "abc.pdf"*/);




//$file_url = 'https://s3.us-east-1.amazonaws.com/tracking-files-us.ship24.com/pod/pod-1Z7YV1776698108129-e6a50503-c656-4d90-82f9-da9ce5089ee8.pdf?X-Amz-Algorithm=AWS4-HMAC-SHA256&X-Amz-Content-Sha256=UNSIGNED-PAYLOAD&X-Amz-Credential=AKIAU524WRA3IWHFRJDP%2F20260819%2Fus-east-1%2Fs3%2Faws4_request&X-Amz-Date=20260819T130900Z&X-Amz-Expires=604800&X-Amz-Signature=ab13147d7c8cd18256598e2fe1c9b73657d5f05312b0f94f37d7e9c1fbbd5624&X-Amz-SignedHeaders=host&x-amz-checksum-mode=ENABLED&x-id=GetObject';
//$content_type = 'application/pdf';

//ship24_upload_pod_to_fixably($order_id, $tracking_number, $file_url, $content_type);



}catch (Exception $e) {
	echo $e->getMessage();
	var_dump('t - Error'.$e->getMessage());

}
