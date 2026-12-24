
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
	$ci->load->helper("fixably");
	$ci->load->library("pdf_util");

	$order_id = '20000108';
	/*$repair_request_folder = get_repair_request_attachment_folder($order_id);

	if (!file_exists($repair_request_folder)) {
		mkdir($repair_request_folder, 0770, true);
	}*/

	$temp_dir = sys_get_temp_dir();
	$temp_directory_path = $temp_dir.DIRECTORY_SEPARATOR.$order_id;
	if (!is_dir($temp_directory_path)) {
     // Attempt to create the directory
     if (!mkdir($temp_directory_path, 0755, true)) {
			 throw new Exception ("Error while creating temporary directory $directory_path ");
		 }
	 }






	$html = file_get_contents("/Users/mhegde/Documents/hegde/workspace/crm/scripts/t/sample.html");
	$temp_pdf_file_path = $temp_directory_path.DIRECTORY_SEPARATOR. "repair_request_form.pdf";
	var_dump($temp_pdf_file_path);

  $ci->pdf_util->to_pdf($html, $temp_pdf_file_path);

	$final_file_path_pdf = "/Users/mhegde/Documents/hegde/workspace/crm/scripts/t/downloaded_document.pdf";
	$ci->pdf_util->to_pdf($html, $final_file_path_pdf);

	//$key = fixbaly_upload_file($temp_pdf_file_path);
	//var_dump($key);

	var_dump(fixably_attach_order_file($order_id, $temp_pdf_file_path));

	/*
	$pdf = file_get_contents($temp_pdf_file_path);


	file_put_contents($final_file_path_pdf, $pdf);
	*/


} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
