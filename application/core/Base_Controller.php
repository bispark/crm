<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 23, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

/**
 * Base function Base_Controller extends the default controller
 **/

class Base_Controller extends CI_Controller {

	function __construct() {
		parent::__construct();
	}

	function _load($data = null) {

		if ($data == null) {
			$data = array ();
		}
		


		if (!isset ($data['page'])) {
			$data['page'] = $this->load->view('home/landing_page', $data, true);
		}
		if (isset ($data['show_nav']) && $data['show_nav']) {
			$data['left_nav'] = $this->load->view('left_nav', $data, true);
			$data['top_nav'] = $this->load->view('top_nav', $data, true);
		}


		if (!isset ($data['js_files'])) {
			$data['js_files'] = array ();
		}



		if (!isset ($data['css_files'])) {
			$data['css_files'] = array ();
		}



		$data['js_files'] = array_merge( array (
			'jquery/jquery.min',
			'util'

		), $data['js_files']);



		$master_template = 'master';
		$main_css = 'main';

		if(isset($data['main_css']) && $data['main_css']) {
			$main_css = $data['main_css'];
		}


		if(isset($data['master_template']) && $data['master_template']) {
			$master_template = $data['master_template'];
		}


		$main_css_arr = array($main_css);


		$data['css_files'] = array_merge($main_css_arr,  $data['css_files']);


		if (!isset ($data['heading'])) {
			$data['heading'] = 'CRM - CV Electronics';

		}
		if (!isset ($data['meta_description'])) {
			$data['meta_description'] = 'CRM by CV Electronics';
		}
		if (!isset ($data['meta_keyword'])) {
			$data['meta_keyword'] = 'CRM, CV Electronics ';
		}

		$data['is_nav_collapsed']  = $this->session->userdata('is_nav_collapsed') == 1;



		$this->load->vars($data);
		$this->load->view($master_template);
	}


}
/* End of file Base_Controller.php */
