<?php
require_once APPPATH.'vendor/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on March 31, 2026
*
* Bispark Software Services
* www.bispark.com
*/

#[\AllowDynamicProperties]




class Pdf_util {

	function __construct() {
		$this->ci = & get_instance();
		$options = new Options();
		$options->set('defaultFont', 'Courier');
		// Enable remote files (e.g., external stylesheets, images) if needed
		$options->set('isRemoteEnabled', true);
		$this->dompdf = new Dompdf($options);
	}
	function to_pdf($html, $file_path_pdf) {
		$this->dompdf->loadHtml($html);
	  $this->dompdf->setPaper('A4', 'portrait');
		$this->dompdf->render();
		$output = $this->dompdf->output();
		file_put_contents($file_path_pdf, $output);
	}

/*
	function ttt () {

		$this->to_pdf()
		// Load HTML content

		$this->dompdf->loadHtml($html);

		// (Optional) Setup the paper size and orientation
	//	$dompdf->setPaper('A4', 'landscape');

	  $this->dompdf->setPaper('A4', 'portrait');

		// Render the HTML as PDF
		$this->dompdf->render();


		$output = $this->dompdf->output();

		// Define the file path where the PDF will be saved
		// Use an absolute path for reliability (e.g., /var/www/html/pdfs/filename.pdf)
		$file_path = "/Users/mhegde/Documents/hegde/workspace/crm/scripts/t/downloaded_document.pdf";

		// Save the PDF content to a file
		file_put_contents($file_path, $output);
	}
	*/
}
