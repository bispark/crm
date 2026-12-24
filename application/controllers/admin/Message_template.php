<?php
/*
 * Created on July 20, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Message_template extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		//check_admin();
    check_non_engineer_logged_in();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('message_templates');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{
    //get_can_delete_message_template is defined in template helper
    $this->load->helper('template');

    $data =get_page_data();
    $data['selected_mi'] = 'message_template';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';

    if ($this->input->server('REQUEST_METHOD') === 'POST') {


      if($this->input->post("clear")) {
        $this->session->set_userdata('message_template_filter_category', "");
      }
      else {
        $filter_category = $this->input->post("filter_category");
        $this->session->set_userdata('message_template_filter_category', $filter_category);
      }

    }
    $data["filter_category"] = $this->session->userdata('message_template_filter_category');

    $data['categories'] = array_filter($this->message_templates->list_categories()) ;



    $page = 1;

		$uris = array('admin', 'message_template', 'index', 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('message_template_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('message_template_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('message_template_sort_col');
		$sort_order = $this->session->userdata('message_template_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}



		$data['records'] = $this->message_templates->list_records( $data['sort_col'], $data['sort_order'], $data["filter_category"]);
		$data['total_rows'] = $this->message_templates->count_records($data["filter_category"]);

    $data['script_block'] = $this->load->view('admin/message_template/script', array(), true);
		$data['page'] = $this->load->view('admin/message_template/list_message_templates', $data, true);


		$this->_load($data);
	}

}
