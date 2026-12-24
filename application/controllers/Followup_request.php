<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on September 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Followup_request extends Base_Controller {


	function __construct()
	{
		parent::__construct();

		$this->load->model('users');
		$exempted_roles = array(Users::SENIOR_ENGINEER_ROLE);
		check_non_engineer_logged_in(false, $exempted_roles);
		$this->load->model('followup_requests');


	}


	function index() {

		$data =get_page_data();
		$data['selected_mi'] = 'followup_request';

		$data['sort_col'] = 'created';
		$data['sort_order'] = 'desc';

		$page = 1;

		$uris = array( 'followup_request', 'index', 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(3);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('followup_request_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('followup_request_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('followup_request_sort_col');
		$sort_order = $this->session->userdata('followup_request_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}


	  $offset = $page - 1;

		$data['records'] = $this->followup_requests->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order']);




		$total_rows = $this->followup_requests->count_records();

		$pagination_link_db = site_url().implode('/', $uris) . "/";

		$data['from_record'] = $offset*$items_per_page + 1;
		$data['to_record'] = $data['from_record'] + count($data['records']) -1;


		$data['current_page'] = $page;
		$data['items_per_page'] = $items_per_page;
		$data['total_rows'] = $total_rows;

		$data['num_display_entries'] = 3;
		$data['pagination_link_db'] = $pagination_link_db;





		$data['pagination_block'] = $this->load->view('pagination_block', $data, true);



		$data['script_block'] = $this->load->view('followup_request/script', array(), true);
		$data['page'] = $this->load->view('followup_request/list_followup_requests', $data, true);


		$this->_load($data);

	}




}
/* End of file followup_request.php */
