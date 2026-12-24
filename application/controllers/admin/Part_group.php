<?php
/*
 * Created on Septemebr 02, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Part_group extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();
    //check_manager_or_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('part_groups');

    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'part_group';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';

    $uris = array('admin', 'part_group', 'index', 'page');

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('part_group_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('part_group_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('part_group_sort_col');
		$sort_order = $this->session->userdata('part_group_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}



		$data['records'] = $this->part_groups->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->part_groups->count_records();

    $data['script_block'] = $this->load->view('admin/part_group/script', array(), true);
		$data['page'] = $this->load->view('admin/part_group/list_part_groups', $data, true);


		$this->_load($data);
	}

  function assign() {
    $this->load->model('parts');
    $this->load->helper('automated');

    $data =get_page_data();
    $data['selected_mi'] = 'assign_part_group';

    $data['sort_col'] = 'part_number';
    $data['sort_order'] = 'asc';

    $data['cbx_value_key'] = 'parts_assign_part_group';


    if ($this->input->server('REQUEST_METHOD') === 'POST') {
      if($this->input->post("clear")) {
        $this->session->set_userdata('assign_part_group_search_text', "");
      }
      else {
        $search_text = $this->input->post("search_text");
        $this->session->set_userdata('assign_part_group_search_text', trim($search_text));
      }

    }

    $data["search_text"] = $this->session->userdata('assign_part_group_search_text');



    $page = 1;

    $uris = array('admin', 'part_group', 'assign', 'page');
    $items_per_page = get_table_rows_per_page();

    $get = $this->uri->uri_to_assoc(4);
    if (isset ($get['page']) && !empty ($get['page'])) {
      $page = $get['page'];
    }

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('assign_part_group_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('assign_part_group_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('assign_part_group_sort_col');
    $sort_order = $this->session->userdata('assign_part_group_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }



    $offset = $page - 1;

    $data["records"] = $this->parts->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"]);

    $data['total_rows']= $this->parts->count_records($data["search_text"]);
    $data['items_per_page'] = $items_per_page;
    $pagination_link_db = site_url().implode('/', $uris) . "/";
    $data['current_page'] = $page;

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

    $data['num_display_entries'] = 3;
    $data['pagination_link_db'] = $pagination_link_db;
    $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



    $data['script_block'] = $this->load->view('admin/part_group/assign/script', array(), true);

    $data['search_block'] = $this->load->view('admin/part_group/assign/search_block', $data, true);
    $data['page'] = $this->load->view('admin/part_group/assign/list_assign_part_groups', $data, true);


    $this->_load($data);
  }



}
