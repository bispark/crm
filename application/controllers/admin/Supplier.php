<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on January 08, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Supplier extends Base_Controller {


	function __construct()
	{
		parent::__construct();
		check_admin();
		$this->load->model('suppliers');


	}


	function index() {

		$data =get_page_data();
		$data['selected_mi'] = 'supplier';

		$data['sort_col'] = 'first_name';
		$data['sort_order'] = 'desc';

		$page = 1;

		$uris = array('admin', 'supplier', 'index', 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('supplier_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('supplier_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('supplier_sort_col');
		$sort_order = $this->session->userdata('supplier_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}


	 $offset = $page - 1;

		$data['records'] = $this->suppliers->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);




		$total_rows = $this->suppliers->count_records();

		$pagination_link_db = site_url().implode('/', $uris) . "/";

		$data['from_record'] = $offset*$items_per_page + 1;
		$data['to_record'] = $data['from_record'] + count($data['records']) -1;


		$data['current_page'] = $page;
		$data['items_per_page'] = $items_per_page;
		$data['total_rows'] = $total_rows;

		$data['num_display_entries'] = 3;
		$data['pagination_link_db'] = $pagination_link_db;





		$data['pagination_block'] = $this->load->view('pagination_block', $data, true);



		$data['script_block'] = $this->load->view('admin/supplier/script', array(), true);
		$data['page'] = $this->load->view('admin/supplier/list_suppliers', $data, true);


		$this->_load($data);

	}




}
/* End of file supplier.php */
