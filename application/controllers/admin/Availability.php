<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on February 13, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Availability extends Base_Controller {


	function __construct()
	{
		parent::__construct();
		check_admin();
		$this->load->library('form_validation');
		$this->load->library('user_validation');

		$this->load->model('users');
		$this->load->model('availabilities');

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}


	function index($user_id="", $ts='') {
		$data =get_page_data();
		$data['selected_mi'] = 'availability';

		$data['user'] = $user_id ? $this->users->get_by_pk($user_id) : null;

		if(is_null($data['user'])) {
	      set_flash_message('Invalid user dataset.');
	      redirect('admin/user/index');
		}

		$data['ts'] = $ts ? $ts : time();

		$data['month_records'] = array();
		$data['month'] =   date('m', $data['ts']);

		$data['month_name']  = date('F', $data['ts']);
		$data['year']  = date('Y', $data['ts']);
		$data['n_days'] = cal_days_in_month(CAL_GREGORIAN, $data['month'], 	$data['year']);

		$data['next_year_ts'] = strtotime( ($data['year']+1). "-01-01");
		$data['prev_year_ts'] = strtotime( ($data['year']-1). "-01-01");

		$month_n = date('n', $data['ts']);
		$data['next_month_ts'] = strtotime('first day of +1 month', $data['ts']);
		$data['prev_month_ts'] = strtotime('first day of -1 month', $data['ts']);

		$include_date_ymd_from = $data['year']."-".$data['month']."-01";
		$include_date_ymd_to  = $data['year']."-".$data['month']."-".$data['n_days'];

		$availability_records = $this->availabilities->list_records (0, '', 'date', 'asc', $user_id, $include_date_ymd_from , $include_date_ymd_to );

		for ($d = 1; $d <= $data['n_days']; $d++) {

			$date_ymd = $data['year']."-".$data['month'] ."-".str_pad($d, 2, "0", STR_PAD_LEFT);
			$data['month_records']["$d"] = get_availability_details ($data['user'], $date_ymd, $availability_records);

		}


		$data['css_files'] = array('calendar');


		$data['standard_availability_block'] = $this->load->view('admin/availability/standard_availability_block', $data, true);
		$data['calendar_block'] = $this->load->view('admin/availability/calendar_block', $data, true);




		$data['script_block'] = $this->load->view('admin/availability/script', array(), true);
		$data['page'] = $this->load->view('admin/availability/list_availabilities', $data, true);


		$this->_load($data);

	}

	function update_standard_availability ($user_id = "") {
		$data =get_page_data();
		$data['selected_mi'] = 'availability';

		$data['user'] = $user_id ? $this->users->get_by_pk($user_id) : null;

		if(is_null($data['user'])) {
	      set_flash_message('Invalid user dataset.');
	      redirect('admin/user/index');
		}




		$this->form_validation->set_rules('hours', 'hours', $this->config->item('availability_hours_rules'));
		$this->form_validation->set_rules('week_day_1', 'monday', "trim|numeric");
		$this->form_validation->set_rules('week_day_2', 'tuesday', "trim|numeric");
		$this->form_validation->set_rules('week_day_3', 'wednesday', "trim|numeric");
		$this->form_validation->set_rules('week_day_4', 'thrusday', "trim|numeric");
		$this->form_validation->set_rules('week_day_5', 'friday', "trim|numeric");

		try {
			if ($this->form_validation->run()) { // validation ok


				$hours = $this->input->post('hours');
				$availability_days = array();
				for ($i = 1; $i <=5; $i++) {
					$val = $this->input->post('week_day_'.$i);
					if($val) {
						$availability_days[] = $val;
					}
				}


				$this->users->update($user_id, array ('availability_hours' => $hours, 'availability_days' => @implode(",", $availability_days)));



				set_flash_message("Updated standard availability for the user successfully.");
				redirect ('admin/availability/index/'.$user_id);



			}
		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
				//set_flash_message($excep->getMessage());
		}

		$this->index($user_id);

	}

	function list_engineers_available ($ts ="") {

		$data =get_page_data();
		$data['selected_mi'] = 'availability';

		$data['ts'] = $ts ? $ts : time();

		$data['sort_col'] = 'defined_availability_hours';
		$data['sort_order'] = 'desc';

		$page = 1;

		$uris = array('admin', 'availability', 'list_engineers_available', $ts, 'page');
		$items_per_page = 1000; //get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(5);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}


		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('availability_engineers_available_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('availability_engineers_available_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('availability_engineers_available_sort_col');
		$sort_order = $this->session->userdata('availability_engineers_available_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}


	 $offset = $page - 1;

	 $for_date_ymd = date('Y-m-d', $ts);
	// $week_day = date('w', $ts);
	 $exclude_emails = array($this->config->item('pseudo_mailchimp_account_email'));
	 $records = $this->users->list_engineer_roles_available($for_date_ymd, $offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $exclude_emails);
   $data['records'] = array();

   $data['total_availability_hours'] = 0;
	 foreach ($records as $record) {
			/*if($week_day == 0 || $week_day == 6) {
				$record->default_availability_hours = 0;
			}*/
			if(get_is_weekend_or_off_day($record->availability_days, $ts)) {
				$record->default_availability_hours = 0;
			}



			$record->availability_hours = $record->defined_availability_hours ? $record->defined_availability_hours : $record->default_availability_hours;

			$data['total_availability_hours'] += $record->availability_hours;
			if($record->availability_hours > 0) {
				$data['records'][] = $record;
			}

		}
		$total_rows = count($data['records']); //$this->users->count_engineers_available($for_date_ymd);

		$pagination_link_db = site_url().implode('/', $uris) . "/";

		$data['from_record'] = $offset*$items_per_page + 1;
		$data['to_record'] = $data['from_record'] + count($data['records']) -1;


		$data['current_page'] = $page;
		$data['items_per_page'] = $items_per_page;
		$data['total_rows'] = $total_rows;

		$data['num_display_entries'] = 3;
		$data['pagination_link_db'] = $pagination_link_db;


		$data['pagination_block'] = $this->load->view('pagination_block', $data, true);
		$data['page'] = $this->load->view('admin/availability/list_engineers_available', $data, true);


		$this->_load($data);

	}




}
/* End of file availability.php */
