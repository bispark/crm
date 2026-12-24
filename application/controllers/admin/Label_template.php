<?php
/*
 * Created on December 20, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Label_template extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('label_templates');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'label_template';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';




    $page = 1;

		$uris = array('admin', 'label_template', 'index', 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('label_template_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('label_template_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('label_template_sort_col');
		$sort_order = $this->session->userdata('label_template_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}



		$data['records'] = $this->label_templates->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->label_templates->count_records();

    $data['script_block'] = $this->load->view('admin/label_template/script', array(), true);
		$data['page'] = $this->load->view('admin/label_template/list_label_templates', $data, true);


		$this->_load($data);
	}

}
