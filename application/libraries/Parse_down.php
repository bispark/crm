<?php
require_once APPPATH.'vendor/erusev/parsedown/Parsedown.php';

if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on October 06, 2026
*
* Bispark Software Services
* www.bispark.com
*/

#[\AllowDynamicProperties]

class Parse_down {

	function __construct() {
		$this->ci = & get_instance();
		$this->parsedown = new parsedown();
		$this->parsedown->setSafeMode(true);


	}
	function to_html($markdown_text) {
		return $this->parsedown->text($markdown_text);

	}



}

/* End of file Parse_down.php */
