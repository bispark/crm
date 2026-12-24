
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
	$ci->load->helper('automated');

  //_update_enquiry_customer_id_by_phone();
	_update_enquiry_customer_id_by_email();



} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
