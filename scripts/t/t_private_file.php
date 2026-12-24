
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
	$ci->load->library('encryption');
	$ci->load->model('private_files');

	$cont = file_get_contents(FCPATH."service-account.json");

// Encrypt and convert to base64 to safely store in VARCHAR/TEXT fields
 $encrypted_text = base64_encode($ci->encryption->encrypt($cont));
 $service_account_file = $ci->config->item('google_service_account_file_key');

 if(!$ci->private_files->get_is_file_name_exists($service_account_file)) {
	 $ci->private_files->create(array('file_name' => $service_account_file, 'file_data'  => $encrypted_text));
 }

} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
