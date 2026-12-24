<?php
/*
 * Created on October 06, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Chatgpt_prompt_template extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->model('chatgpt_prompt_templates');
	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'chatgpt_prompt_template';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'desc';

    $page = 1;

		$uris = array('admin', 'chatgpt_prompt_template', 'index','page');

		$get = $this->uri->uri_to_assoc(4);
  

		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('chatgpt_prompt_template_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('chatgpt_prompt_template_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('chatgpt_prompt_template_sort_col');
		$sort_order = $this->session->userdata('chatgpt_prompt_template_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}



		$data['records'] = $this->chatgpt_prompt_templates->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->chatgpt_prompt_templates->count_records();

    $data['script_block'] = $this->load->view('admin/chatgpt_prompt_template/script', array(), true);
		$data['page'] = $this->load->view('admin/chatgpt_prompt_template/list_chatgpt_prompt_templates', $data, true);


		$this->_load($data);
	}



}
