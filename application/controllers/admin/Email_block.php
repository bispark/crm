<?php
/*
 * Created on November 29, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Email_block extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		//check_admin();
    check_non_engineer_logged_in();
    $this->load->model('email_blocks');

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'email_block';

		$data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';

		$page = 1;

		$uris = array('admin', 'email_block', 'index', 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('email_block_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('email_block_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('email_block_sort_col');
		$sort_order = $this->session->userdata('email_block_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}


	 $offset = $page - 1;

		$data['records'] = $this->email_blocks->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);




		$total_rows = $this->email_blocks->count_records();

		$pagination_link_db = site_url().implode('/', $uris) . "/";

    $data['from_record'] = $offset*$items_per_page + 1;
    $data['to_record'] = $data['from_record'] + count($data['records']) -1;

		$data['current_page'] = $page;
		$data['items_per_page'] = $items_per_page;
		$data['total_rows'] = $total_rows;

		$data['num_display_entries'] = 3;
		$data['pagination_link_db'] = $pagination_link_db;



		$data['css_files'] = array (
			//'pagination',
		);

		$data['js_files'] = array (

		);

    $data['script_block'] = $this->load->view('admin/email_block/script', array(), true);
		$data['pagination_block'] = $this->load->view('pagination_block', $data, true);
		$data['page'] = $this->load->view('admin/email_block/list_email_blocks', $data, true);


		$this->_load($data);
	}
}
