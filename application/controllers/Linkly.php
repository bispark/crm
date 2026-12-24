<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on June 26, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Linkly extends Base_Controller {


	 function __construct()
	 {
		 parent::__construct();
		 check_non_engineer_logged_in();
		 $this->load->model('linkly_stats');
		 $this->load->helper('linkly');


	 }


	 function index() {

		 $data =get_page_data();
		 $data['selected_mi'] = 'linkly';

		 if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {
         $this->session->set_userdata('linkly_search_text', "");
       }
       else {
         $search_text = $this->input->post("search_text");
         $this->session->set_userdata('linkly_search_text', $search_text? trim($search_text): '');
       }

     }

     $data["search_text"] = $this->session->userdata('linkly_search_text');


		 $data['sort_col'] = 'name';
		 $data['sort_order'] = 'asc';

		 $page = 1;

		 $uris = array( 'linkly', 'index', 'page');
		 $items_per_page = get_table_rows_per_page();

		 $get = $this->uri->uri_to_assoc(3);
		 if (isset ($get['page']) && !empty ($get['page'])) {
			 $page = $get['page'];
		 }

		 if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			 $this->session->set_userdata('linkly_sort_col', $get['sort_col']);
		 }
		 if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			 $this->session->set_userdata('linkly_sort_order', $get['sort_order']);
		 }


		 $sort_col = $this->session->userdata('linkly_sort_col');
		 $sort_order = $this->session->userdata('linkly_sort_order');

		 if ($sort_col) {
			 $data['sort_col'] = $sort_col;
		 }
		 if ($sort_order) {
			 $data['sort_order'] = $sort_order;
		 }

		 try {
			 linkly_refresh_links();
		 }
		 catch (Exception $e) {
			 loge($e->getMessage());
		 }
		 $offset = $page - 1;
		 $data['records'] = $this->linkly_stats->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $data["search_text"]);
		 $total_rows = $this->linkly_stats->count_records($data["search_text"]);

		 $data['click_summmary'] = $this->linkly_stats->get_click_summary($data["search_text"]);

		 $pagination_link_db = site_url().implode('/', $uris) . "/";

		 $data['from_record'] = $offset*$items_per_page + 1;
		 $data['to_record'] = $data['from_record'] + count($data['records']) -1;


		 $data['current_page'] = $page;
		 $data['items_per_page'] = $items_per_page;
		 $data['total_rows'] = $total_rows;

		 $data['num_display_entries'] = 3;
		 $data['pagination_link_db'] = $pagination_link_db;





		 $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



		 $data['search_block'] = $this->load->view('linkly/search_block', $data, true);
		 $data['page'] = $this->load->view('linkly/list_links', $data, true);


		 $this->_load($data);

	 }




 }
/* End of file linkly.php */
