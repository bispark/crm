<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on October 23, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Core_product extends Base_Controller {


	 function __construct()
	 {
		 parent::__construct();
		 check_logged_in();

		 $this->load->model('core_products');
		 $this->load->model('core_product_groups');
		 $this->load->helper('core_product');

	 }


	 function index() {

		 $data =get_page_data();
		 $data['selected_mi'] = 'core_product';

		 $data['sort_col'] = 'core_products.id';
		 $data['sort_order'] = 'desc';

		 $data['filter_core_product_group_id'] = '';

     if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {

         $this->session->set_userdata('core_product_filter_core_product_group_id', "");

       }
       else {
       $filter_core_product_group_id = $this->input->post("filter_core_product_group_id");
       $this->session->set_userdata('core_product_filter_core_product_group_id', $filter_core_product_group_id);

     	}
     }

		 $filter_core_product_group_id = $this->session->userdata('core_product_filter_core_product_group_id');

     if ($filter_core_product_group_id) {
       $data['filter_core_product_group_id'] = $filter_core_product_group_id;
     }

		 $data['session_key_show_completed'] = 'core_product_filter_show_completed';

		 $filter_show_completed = $this->session->userdata($data['session_key_show_completed']);
		 if(!$filter_show_completed) {
			 $filter_show_completed = VALUE_NO;
			 $this->session->set_userdata($data['session_key_show_completed'], $filter_show_completed);
		 }
		 $data['show_completed'] = $filter_show_completed;



		 $page = 1;

		 $uris = array( 'core_product', 'index', 'page');
		 $items_per_page = get_table_rows_per_page();

		 $get = $this->uri->uri_to_assoc(3);
		 if (isset ($get['page']) && !empty ($get['page'])) {
			 $page = $get['page'];
		 }

		 if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			 $this->session->set_userdata('core_product_sort_col', $get['sort_col']);
		 }
		 if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			 $this->session->set_userdata('core_product_sort_order', $get['sort_order']);
		 }


		 $sort_col = $this->session->userdata('core_product_sort_col');
		 $sort_order = $this->session->userdata('core_product_sort_order');

		 if ($sort_col) {
			 $data['sort_col'] = $sort_col;
		 }
		 if ($sort_order) {
			 $data['sort_order'] = $sort_order;
		 }

		 $criteria =" is_temporary <> ".VALUE_YES;
		 $spares_shipment_id = "";
		 $offset = $page - 1;

		 $data['records'] = $this->core_products->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $filter_core_product_group_id, $filter_show_completed,$spares_shipment_id, $criteria);




		 $total_rows = $this->core_products->count_records($filter_core_product_group_id, $filter_show_completed, $spares_shipment_id, $criteria);

		 $pagination_link_db = site_url().implode('/', $uris) . "/";

		 $data['from_record'] = $offset*$items_per_page + 1;
		 $data['to_record'] = $data['from_record'] + count($data['records']) -1;


		 $data['current_page'] = $page;
		 $data['items_per_page'] = $items_per_page;
		 $data['total_rows'] = $total_rows;

		 $data['num_display_entries'] = 3;
		 $data['pagination_link_db'] = $pagination_link_db;





		 $data['pagination_block'] = $this->load->view('pagination_block', $data, true);

		 $data['core_product_groups'] = $this->core_product_groups->list_records('name', 'asc');



		 $data['script_block'] = $this->load->view('core_product/script', array(), true);

		 $data['filter_block'] = $this->load->view('core_product/filter_block', $data, true);
		 $data['page'] = $this->load->view('core_product/list_core_products', $data, true);


		 $this->_load($data);

	 }



 }
/* End of file Core_product.php */
