<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on March 15, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Catalog_flow extends Base_Controller {


	function __construct()
	{
		parent::__construct();
		check_admin();
		$this->load->model('catalog_flows');


	}


	function index() {

		$data =get_page_data();
		$data['selected_mi'] = 'catalog_flow';

		$data['sort_col'] = 'name';
		$data['sort_order'] = 'desc';

		$page = 1;

		$uris = array('admin', 'catalog_flow', 'index', 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('catalog_flow_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('catalog_flow_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('catalog_flow_sort_col');
		$sort_order = $this->session->userdata('catalog_flow_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}


	 $offset = $page - 1;

		$data['records'] = $this->catalog_flows->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);




		$total_rows = $this->catalog_flows->count_records();

		$pagination_link_db = site_url().implode('/', $uris) . "/";

		$data['from_record'] = $offset*$items_per_page + 1;
		$data['to_record'] = $data['from_record'] + count($data['records']) -1;


		$data['current_page'] = $page;
		$data['items_per_page'] = $items_per_page;
		$data['total_rows'] = $total_rows;

		$data['num_display_entries'] = 3;
		$data['pagination_link_db'] = $pagination_link_db;





		$data['pagination_block'] = $this->load->view('pagination_block', $data, true);



		$data['script_block'] = $this->load->view('admin/catalog_flow/script', array(), true);
		$data['page'] = $this->load->view('admin/catalog_flow/list_catalog_flows', $data, true);


		$this->_load($data);

	}

	function templates($catalog_flow_id="") {
    $this->load->model('catalog_flow_templates');

    $data =get_page_data();
    $data['selected_mi'] = 'catalog_flow';
    $data['catalog_flow'] =  $catalog_flow_id ? $this->catalog_flows->get_by_pk($catalog_flow_id) : null;
    if(is_null($data['catalog_flow'])) {
      set_flash_message('Invalid catalog_flow dataset.');
      redirect('admin/catalog_flow/index');
    }


    $data['sort_col'] = 'priority';
    $data['sort_order'] = 'asc';



    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

      $this->session->set_userdata('catalog_flow_templates_sort_col', $get['sort_col']);
    }
    if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

      $this->session->set_userdata('catalog_flow_templates_sort_order', $get['sort_order']);
    }


    $sort_col = $this->session->userdata('catalog_flow_templates_sort_col');
    $sort_order = $this->session->userdata('catalog_flow_templates_sort_order');

    if ($sort_col) {
      $data['sort_col'] = $sort_col;
    }
    if ($sort_order) {
      $data['sort_order'] = $sort_order;
    }


    $data['records'] = $this->catalog_flow_templates->list_records(0, '', $data['sort_col'], $data['sort_order'], $catalog_flow_id);






    $data['script_block'] = $this->load->view('admin/catalog_flow/template/script', array(), true);
    $data['page'] = $this->load->view('admin/catalog_flow/template/list_templates', $data, true);
    $this->_load($data);
  }





}
/* End of file catalog_flow.php */
