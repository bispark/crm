<?php
/*
 * Created on June 04, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Message_content extends Base_Controller {

	function __construct()
	{
		parent::__construct();
    check_non_engineer_logged_in();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('message_contents');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'message_content';
    $data['sort_col'] = 'created';
		$data['sort_order'] = 'desc';

    if ($this->input->server('REQUEST_METHOD') === 'POST') {


      if($this->input->post("clear")) {
        $this->session->set_userdata('message_content_filter_category', "");
      }
      else {
        $filter_category = $this->input->post("filter_category");
        $this->session->set_userdata('message_content_filter_category', $filter_category);
      }

    }
    $data["filter_category"] = $this->session->userdata('message_content_filter_category');

    $data['categories'] = array_filter($this->message_contents->list_categories()) ;



    $page = 1;

		$uris = array( 'message_content', 'index', 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(3);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('message_content_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('message_content_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('message_content_sort_col');
		$sort_order = $this->session->userdata('message_content_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}



		$data['records'] = $this->message_contents->list_records( $data['sort_col'], $data['sort_order'], $data["filter_category"]);
		$data['total_rows'] = $this->message_contents->count_records($data["filter_category"]);

    $data['script_block'] = $this->load->view('message_content/script', array(), true);
		$data['page'] = $this->load->view('message_content/list_message_contents', $data, true);


		$this->_load($data);
	}

}
