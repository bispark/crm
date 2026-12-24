<?php
/*
 * Created on October 22, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Core_product_group extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');
    $this->load->model('core_product_groups');

	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'core_product_group';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';

    $uris = array('admin', 'core_product_group', 'index', 'page');

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('core_product_group_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('core_product_group_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('core_product_group_sort_col');
		$sort_order = $this->session->userdata('core_product_group_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}



		$data['records'] = $this->core_product_groups->list_records( $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = $this->core_product_groups->count_records();

    $data['script_block'] = $this->load->view('admin/core_product_group/script', array(), true);
		$data['page'] = $this->load->view('admin/core_product_group/list_core_product_groups', $data, true);


		$this->_load($data);
	}


}
