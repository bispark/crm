<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on April 11, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 class Worksheet extends Base_Controller {


	 function __construct()
	 {
		 parent::__construct();
		 check_admin();
		 $this->load->model('worksheets');
		 $this->load->model('worksheet_columns');
		 $this->load->model('worksheet_cells');


	 }


	 function index() {

		 $data =get_page_data();
		 $data['selected_mi'] = 'worksheet';

		 $data['sort_col'] = 'modified';
		 $data['sort_order'] = 'desc';

		 $page = 1;

		 $uris = array( 'admin', 'worksheet', 'index', 'page');
		 $items_per_page = get_table_rows_per_page();

		 $get = $this->uri->uri_to_assoc(3);
		 if (isset ($get['page']) && !empty ($get['page'])) {
			 $page = $get['page'];
		 }

		 if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			 $this->session->set_userdata('worksheet_sort_col', $get['sort_col']);
		 }
		 if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			 $this->session->set_userdata('worksheet_sort_order', $get['sort_order']);
		 }


		 $sort_col = $this->session->userdata('worksheet_sort_col');
		 $sort_order = $this->session->userdata('worksheet_sort_order');

		 if ($sort_col) {
			 $data['sort_col'] = $sort_col;
		 }
		 if ($sort_order) {
			 $data['sort_order'] = $sort_order;
		 }


		 $offset = $page - 1;

		 $data['records'] = $this->worksheets->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);




		 $total_rows = $this->worksheets->count_records();

		 $pagination_link_db = site_url().implode('/', $uris) . "/";

		 $data['from_record'] = $offset*$items_per_page + 1;
		 $data['to_record'] = $data['from_record'] + count($data['records']) -1;


		 $data['current_page'] = $page;
		 $data['items_per_page'] = $items_per_page;
		 $data['total_rows'] = $total_rows;

		 $data['num_display_entries'] = 3;
		 $data['pagination_link_db'] = $pagination_link_db;





		 $data['pagination_block'] = $this->load->view('pagination_block', $data, true);



		 $data['script_block'] = $this->load->view('admin/worksheet/script', array(), true);
		 $data['page'] = $this->load->view('admin/worksheet/list_worksheets', $data, true);
		 $this->_load($data);
	 }

	 function list_data($worksheet_id="") {

		 $data =get_page_data();
		 $data['selected_mi'] = 'admin-worksheet';

		 $data['sort_col'] = 'row_index, sequence';
		 $data['sort_order'] = 'asc';

		 $data['worksheet'] = $worksheet_id? $this->worksheets->get_by_pk($worksheet_id): null;
		 if(is_null($data['worksheet'] )) {
			 set_flash_message('Invalid worksheet dataset.');
			 redirect('admin/worksheet/index');
		 }

		 $search_text_key = "worksheet_search_tex-$worksheet_id";

		 if ($this->input->server('REQUEST_METHOD') === 'POST') {
       if($this->input->post("clear")) {
         $this->session->set_userdata($search_text_key, "");
       }
       else {
         $search_text = $this->input->post("search_text");
         $this->session->set_userdata($search_text_key, $search_text? trim($search_text): '');
       }

     }

     $data["search_text"] = $this->session->userdata($search_text_key);

		 $data['worksheet_columns'] = $this->worksheet_columns->list_records($data['worksheet']->id);


		 $max_rows_index = $this->worksheet_cells->get_maximum_row_index($worksheet_id);
		 $data['records'] = array();
		 for($row_index = 1; $row_index <= $max_rows_index; $row_index++) {
			 $row_cell_values = array();
			 $matched_row = $data["search_text"] ? false: true;
			 for ($n = 0; $n < count($data['worksheet_columns']); $n++) {
				 $worksheet_column = $data['worksheet_columns'][$n];
				 $cell_value = $this->worksheet_cells->get_value($row_index, $worksheet_column->id);
				 $row_cell_values[] = $cell_value;
				 if($data["search_text"]) {
					 if (!$matched_row && stripos($cell_value, $data["search_text"]) !== false) {
						   $matched_row = true;
						}
				 }
			 }
			 if($matched_row) {
				 $data['records'][$row_index] = $row_cell_values;
			 }


		 }

		 $data['column_titles'] = array_column($data['worksheet_columns'], 'title');


		 $total_rows = $max_rows_index;
		 $data['total_rows'] = count($data['records']);


		 $data['search_block'] = $this->load->view('admin/worksheet/search_block', $data, true);
		 $data['page'] = $this->load->view('admin/worksheet/list_data', $data, true);
		 $this->_load($data);
	 }





 }
/* End of file Worksheet.php */
